(function () {
  var clockRoot = document.getElementById("kk-clock");
  var countdown = document.querySelector(".kk-countdown");
  if (clockRoot && countdown) {
    var target = countdown.getAttribute("data-next");
    var units = {
      d: clockRoot.querySelector('[data-unit="d"]'),
      h: clockRoot.querySelector('[data-unit="h"]'),
      m: clockRoot.querySelector('[data-unit="m"]'),
      s: clockRoot.querySelector('[data-unit="s"]')
    };

    function pad(n) {
      return String(n).padStart(2, "0");
    }

    function tick() {
      if (!target) return;
      var diff = new Date(target).getTime() - Date.now();
      if (isNaN(diff) || diff < 0) diff = 0;
      var d = Math.floor(diff / 86400000);
      var h = Math.floor((diff % 86400000) / 3600000);
      var m = Math.floor((diff % 3600000) / 60000);
      var s = Math.floor((diff % 60000) / 1000);
      if (units.d) units.d.textContent = pad(d);
      if (units.h) units.h.textContent = pad(h);
      if (units.m) units.m.textContent = pad(m);
      if (units.s) units.s.textContent = pad(s);
    }

    tick();
    setInterval(tick, 1000);
  }

  var days = document.querySelectorAll(".kk-day");
  var items = document.querySelectorAll("#kk-timeline .kk-item");
  var emptyState = document.getElementById("kk-calendar-empty");
  var selectedDate = document.getElementById("kk-selected-date");
  var releaseCount = document.getElementById("kk-release-count");
  var todayButton = document.querySelector(".kk-today-button");

  function selectDay(day) {
    days.forEach(function (el) {
      var active = el === day;
      el.classList.toggle("is-active", active);
      el.setAttribute("aria-selected", active ? "true" : "false");
    });

    var key = day.getAttribute("data-day");
    var label = day.getAttribute("data-label");
    var shown = 0;
    items.forEach(function (item) {
      var match = item.getAttribute("data-day") === key;
      item.hidden = !match;
      if (match) shown += 1;
    });

    if (selectedDate && label) selectedDate.textContent = label;
    if (releaseCount) releaseCount.textContent = shown + " " + (shown === 1 ? "release" : "releases");
    if (emptyState) emptyState.hidden = shown > 0;
  }

  days.forEach(function (day) {
    day.addEventListener("click", function () {
      selectDay(day);
    });
  });

  if (todayButton) {
    todayButton.addEventListener("click", function () {
      var today = document.querySelector('.kk-day[data-day="' + todayButton.getAttribute("data-today") + '"]');
      if (today) selectDay(today);
    });
  }

  var initialDay = document.querySelector(".kk-day.is-active") || days[0];
  if (initialDay) selectDay(initialDay);
})();
