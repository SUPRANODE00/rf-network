# AXIS Academy — Nine-Course Curriculum

AXIS Academy (DIV-04) is the training arm of CAPSULECRAFT-AXIS-09.
The curriculum is one foundation course per AXIS-09 division, seeded
as `draft` in `database/seed.sql`; publishing a course is a deliberate
decision, not a deployment side effect.

| Course | Division | Title |
|---|---|---|
| AXIS-101 | DIV-01 Spatial Operations | Spatial Operations Foundations |
| AXIS-201 | DIV-02 Daemon Radar | Daemon Radar Foundations |
| AXIS-301 | DIV-03 Urban Systems | Urban Systems Foundations |
| AXIS-401 | DIV-04 AXIS Academy | AXIS Academy Orientation |
| AXIS-501 | DIV-05 Trust Registry | Trust Registry Foundations |
| AXIS-601 | DIV-06 Mesh Engineering | Mesh Engineering Foundations |
| AXIS-701 | DIV-07 Signal Intelligence | Signal Intelligence Foundations |
| AXIS-801 | DIV-08 Capsule Governance | Capsule Governance Foundations |
| AXIS-901 | DIV-09 Continuity Operations | Continuity Operations Foundations |

## Model

- **Enrollment** lives in `enrollments` (member × course, status
  `enrolled` / `completed` / `withdrawn`).
- **Recognition** lives in `recognition_events` and is recorded with
  who granted it. Completion of a course does not auto-grant
  recognition; a person grants it, and the record says who.
- **Membership** (`members`) starts `pending`; activation, suspension,
  and revocation are explicit status changes with an audit trail.
- Authenticated access to any of this arrives in AXIS-09 v0.2.0.
  v0.1.0 ships the schema, seed, and this specification only.

## Course shape (for authors)

Each course, when written, carries: objectives, the division mandate
it serves, hands-on exercises against the repository node (validator,
health/node endpoints, RF validation scaffold), and a completion
check that a reviewer can verify from records alone.
