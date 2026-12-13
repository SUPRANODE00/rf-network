#!/usr/bin/env bash
# CAPSULECRAFT-AXIS-09 non-destructive overlay installer.
#
# Usage:
#   bash scripts/install-overlay.sh [target-repo]
#   (default target: $HOME/rf-network)
#
# Guarantees:
#   - target must be a Git repository
#   - refuses to modify a dirty working tree
#   - preserves existing files; filename collisions are skipped
#   - does not commit, push, or deploy anything
set -euo pipefail

TARGET="${1:-$HOME/rf-network}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SOURCE_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"

if [ ! -d "$TARGET" ]; then
  echo "error: target does not exist: $TARGET" >&2
  exit 1
fi
TARGET="$(cd "$TARGET" && pwd)"

if [ "$SOURCE_DIR" = "$TARGET" ]; then
  echo "error: overlay source and target are the same directory" >&2
  exit 1
fi

if ! git -C "$TARGET" rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  echo "error: target is not a Git repository: $TARGET" >&2
  exit 1
fi

if [ -n "$(git -C "$TARGET" status --porcelain)" ]; then
  echo "error: working tree is dirty; commit or stash first:" >&2
  git -C "$TARGET" status --short >&2
  exit 1
fi

copied=0
skipped=0
while IFS= read -r -d '' file; do
  rel="${file#"$SOURCE_DIR"/}"
  dest="$TARGET/$rel"
  if [ -e "$dest" ]; then
    echo "skip (exists): $rel"
    skipped=$((skipped + 1))
    continue
  fi
  mkdir -p "$(dirname "$dest")"
  cp "$file" "$dest"
  echo "copy: $rel"
  copied=$((copied + 1))
done < <(find "$SOURCE_DIR" -type f -not -path '*/.git/*' \
  -not -path '*/__pycache__/*' -not -name '*.pyc' -print0 | sort -z)

echo
echo "AXIS-09 overlay install complete: $copied copied, $skipped skipped."
echo "Nothing was committed, pushed, or deployed."
echo "Next: cd \"$TARGET\" && python src/validate_node.py node/manifest.json"
