// CAPSULECRAFT-AXIS-09 dashboard client (read-only).
// Fetches the local health and node endpoints and renders them as
// text only. It sends nothing anywhere and triggers no actions.
(function () {
  "use strict";
  function render(id, url) {
    var el = document.getElementById(id);
    if (!el) return;
    fetch(url, { headers: { Accept: "application/json" } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        el.textContent = JSON.stringify(data, null, 2);
      })
      .catch(function (err) {
        el.textContent = "unavailable: " + err.message;
      });
  }
  render("health", "health.php");
  render("node", "node.php");
})();
