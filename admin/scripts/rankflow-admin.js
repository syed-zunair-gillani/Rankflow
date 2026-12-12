/* RankFlow Admin interactions (static UI) */
(function () {
  function initIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach(function (group) {
      var buttons = group.querySelectorAll('[data-tab]');
      var panels = group.parentElement.querySelectorAll('[data-tab-panel]');
      if (!buttons.length) return;
      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var target = btn.getAttribute('data-tab');
          buttons.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
          panels.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-tab-panel') === target); });
        });
      });
    });
  }

  function initSettingsNav() {
    var nav = document.querySelector('[data-settings-nav]');
    if (!nav) return;
    var items = nav.querySelectorAll('[data-settings-target]');
    var panels = document.querySelectorAll('[data-settings-panel]');
    items.forEach(function (item) {
      item.addEventListener('click', function () {
        var target = item.getAttribute('data-settings-target');
        items.forEach(function (i) { i.classList.toggle('is-active', i === item); });
        panels.forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-settings-panel') === target); });
      });
    });
  }

  function initModal() {
    var overlay = document.getElementById('rf-modal');
    if (!overlay) return;
    document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        overlay.classList.add('is-open');
        var title = btn.getAttribute('data-modal-title');
        var sub = btn.getAttribute('data-modal-sub');
        if (title) { var t = overlay.querySelector('[data-modal-title]'); if (t) t.textContent = title; }
        if (sub) { var s = overlay.querySelector('[data-modal-sub]'); if (s) s.textContent = sub; }
      });
    });
    overlay.querySelectorAll('[data-modal-close]').forEach(function (btn) {
      btn.addEventListener('click', function () { overlay.classList.remove('is-open'); });
    });
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) overlay.classList.remove('is-open');
    });
  }

  function initToggles() {
    document.querySelectorAll('.rf-toggle').forEach(function (t) {
      t.addEventListener('click', function () { t.classList.toggle('on'); });
    });
  }

  function initChips() {
    document.querySelectorAll('[data-chip-group]').forEach(function (group) {
      group.querySelectorAll('.rf-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
          if (chip.dataset.chipAll === 'true') {
            group.querySelectorAll('.rf-chip').forEach(function (c) { c.classList.toggle('is-active', c === chip); });
            return;
          }
          var all = group.querySelector('[data-chip-all="true"]');
          if (all) all.classList.remove('is-active');
          chip.classList.toggle('is-active');
          if (!group.querySelector('.rf-chip.is-active') && all) all.classList.add('is-active');
        });
      });
    });
  }

  function initDemoButtons() {
    document.querySelectorAll('[data-demo-action]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var msg = btn.getAttribute('data-demo-action') || 'This action is available in the full version with backend connected.';
        var existing = btn.parentElement.querySelector('.rf-inline-note');
        if (existing) existing.remove();
        var note = document.createElement('span');
        note.className = 'rf-inline-note';
        note.style.cssText = 'display:inline-block;margin-left:10px;font-size:12px;color:#6B7285;font-weight:600;';
        note.textContent = msg;
        btn.parentElement.appendChild(note);
        setTimeout(function () { note.remove(); }, 2600);
      });
    });
  }

  function initChart() {
    var canvas = document.getElementById('rf-performance-chart');
    if (!canvas || !window.Chart) return;
    if (window.rfChart && typeof window.rfChart.destroy === 'function') { window.rfChart.destroy(); }
    var ctx = canvas.getContext('2d');
    var grad = ctx.createLinearGradient(0, 0, 0, 280);
    grad.addColorStop(0, 'rgba(101,69,232,0.20)');
    grad.addColorStop(1, 'rgba(101,69,232,0.0)');
    var grad2 = ctx.createLinearGradient(0, 0, 0, 280);
    grad2.addColorStop(0, 'rgba(38,132,255,0.16)');
    grad2.addColorStop(1, 'rgba(38,132,255,0.0)');

    var gsc = (window.rankflowData && window.rankflowData.gsc) ? window.rankflowData.gsc : null;
    var labels = ['Mar 10', 'Mar 17', 'Mar 24', 'Mar 31', 'Apr 7', 'Apr 14', 'Apr 21', 'Apr 28', 'May 5', 'May 12', 'May 19', 'May 26'];
    var impressions = [12400, 13200, 12800, 14500, 15900, 17200, 16800, 18400, 20100, 21500, 22800, 24650];
    var clicks = [620, 690, 640, 760, 840, 920, 890, 1010, 1120, 1210, 1290, 1384];
    if (gsc && gsc.trend && gsc.trend.length) {
      labels = gsc.trend.map(function(p){ var d = new Date(p.date + 'T00:00:00'); return d.toLocaleDateString(undefined,{month:'short',day:'numeric'}); });
      impressions = gsc.trend.map(function(p){ return Number(p.impressions||0); });
      clicks = gsc.trend.map(function(p){ return Number(p.clicks||0); });
    }

    window.rfChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Impressions',
            data: impressions,
            borderColor: '#6545E8',
            backgroundColor: grad,
            borderWidth: 2.5,
            pointRadius: 0,
            pointHoverRadius: 4,
            tension: 0.42,
            fill: true,
            yAxisID: 'y'
          },
          {
            label: 'Clicks',
            data: clicks,
            borderColor: '#2684FF',
            backgroundColor: grad2,
            borderWidth: 2.5,
            pointRadius: 0,
            pointHoverRadius: 4,
            tension: 0.42,
            fill: true,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#15152F',
            padding: 10,
            titleFont: { family: 'Plus Jakarta Sans', size: 12 },
            bodyFont: { family: 'Plus Jakarta Sans', size: 12 },
            cornerRadius: 8
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#8A90A2', font: { family: 'Plus Jakarta Sans', size: 11 } },
            border: { display: false }
          },
          y: {
            position: 'left',
            grid: { color: '#F0F1F5', drawBorder: false },
            ticks: { color: '#8A90A2', font: { family: 'Plus Jakarta Sans', size: 11 } },
            border: { display: false }
          },
          y1: {
            position: 'right',
            grid: { display: false, drawBorder: false },
            ticks: { color: '#8A90A2', font: { family: 'Plus Jakarta Sans', size: 11 } },
            border: { display: false }
          }
        }
      }
    });

    var range = document.getElementById('rf-date-range');
    if (range) {
      range.addEventListener('change', function () {
        var v = range.value;
        var factor = v === '7' ? 0.35 : v === '90' ? 1.8 : 1;
        var cFactor = v === '7' ? 0.35 : v === '90' ? 1.7 : 1;
        window.rfChart.data.datasets[0].data = impressions.map(function (n) { return Math.round(n * factor); });
        window.rfChart.data.datasets[1].data = clicks.map(function (n) { return Math.round(n * cFactor); });
        window.rfChart.update();
      });
    }
  }

  function syncStickyMetrics() {
    var header = document.querySelector('.rankflow-app .rf-header');
    if (!header) return;
    var h = Math.ceil(header.getBoundingClientRect().height);
    if (h > 0) document.documentElement.style.setProperty('--rf-header-h', h + 'px');
  }

  document.addEventListener('DOMContentLoaded', function () {
    initIcons();
    initTabs();
    initSettingsNav();
    initModal();
    initToggles();
    initChips();
    initDemoButtons();
    initChart();
    syncStickyMetrics();
    window.addEventListener('resize', syncStickyMetrics);
    window.addEventListener('load', syncStickyMetrics);
  });
})();


