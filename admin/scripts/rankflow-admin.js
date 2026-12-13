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

  function initAltModal() {
    var overlay = document.getElementById('rf-alt-modal');
    if (!overlay) return;
    var textarea = overlay.querySelector('#rf-alt-text');
    var idField = overlay.querySelector('#rf-alt-id');
    var nameEl = overlay.querySelector('#rf-alt-filename');
    var currentBtn = null;

    function close() { overlay.classList.remove('is-open'); }

    function suggestAlt(name) {
      var base = (name || '').replace(/\.[a-z0-9]+$/i, '');
      base = base.replace(/-\d+x\d+$/, '');
      base = base.replace(/[_-]+/g, ' ').replace(/\s+/g, ' ').trim();
      if (!base) return '';
      return base.replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }

    document.querySelectorAll('[data-alt-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        currentBtn = btn;
        if (idField) idField.value = btn.getAttribute('data-alt-id') || '';
        if (textarea) textarea.value = btn.getAttribute('data-alt-value') || '';
        if (nameEl) {
          var f = btn.getAttribute('data-alt-filename') || '';
          nameEl.textContent = f ? f : 'Describe the image for search engines and screen readers.';
        }
        overlay.classList.add('is-open');
        if (textarea) textarea.focus();
      });
    });

    overlay.querySelectorAll('[data-alt-close]').forEach(function (btn) {
      btn.addEventListener('click', close);
    });
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) close();
    });

    var aiBtn = overlay.querySelector('[data-alt-ai]');
    if (aiBtn) {
      aiBtn.addEventListener('click', function () {
        if (!textarea) return;
        var name = currentBtn ? (currentBtn.getAttribute('data-alt-filename') || '') : '';
        textarea.value = suggestAlt(name);
        textarea.focus();
      });
    }
  }

  function initCannibalization() {
    var root = document.getElementById('rf-cannibalization');
    var dataEl = document.getElementById('rf-cann-data');
    if (!root || !dataEl) return;
    var data;
    try { data = JSON.parse(dataEl.textContent); } catch (e) { return; }
    if (!data || !data.conflicts) return;

    var tbody = document.getElementById('rf-cann-tbody');
    var typeSel = document.getElementById('rf-cann-type');
    var riskSel = document.getElementById('rf-cann-risk');
    var sortSel = document.getElementById('rf-cann-sort');
    var searchInput = document.getElementById('rf-cann-search');
    var prevBtn = document.getElementById('rf-cann-prev');
    var nextBtn = document.getElementById('rf-cann-next');
    var pageLabel = document.getElementById('rf-cann-page');
    var showingLabel = document.getElementById('rf-cann-showing');
    var notice = document.getElementById('rf-cann-notice');
    var rescan = document.getElementById('rf-cann-rescan');

    var state = { page: 1, perPage: 15, search: '', risk: 'all', type: 'all', sort: 'shared' };

    function esc(value) {
      return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    }

    function fmt(n) { return Number(n || 0).toLocaleString(); }

    function setIcons() {
      if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    }

    function setMetrics() {
      var map = { 'rf-cann-scanned': data.scanned, 'rf-cann-conflicts': data.conflict_count, 'rf-cann-high': data.high_risk, 'rf-cann-topics': data.topic_count };
      Object.keys(map).forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.textContent = fmt(map[id]);
      });
    }

    function renderNotice() {
      if (!notice) return;
      if (Number(data.conflict_count) > 0) {
        notice.className = 'rf-notice warn rf-mb-24';
        notice.innerHTML = '<i data-lucide="alert-triangle"></i><span>' + esc(fmt(data.conflict_count)) + ' potential keyword conflicts detected. Review the highest-risk pairs first.</span>';
      } else {
        notice.className = 'rf-notice success rf-mb-24';
        notice.innerHTML = '<i data-lucide="check-circle-2"></i><span>No keyword conflicts detected across your published content.</span>';
      }
    }

    function renderTypeOptions() {
      if (!typeSel || !data.types) return;
      var current = state.type;
      var html = '<option value="all">All types</option>';
      Object.keys(data.types).forEach(function (name) {
        html += '<option value="' + esc(name) + '">' + esc(data.types[name]) + '</option>';
      });
      typeSel.innerHTML = html;
      typeSel.value = data.types[current] ? current : 'all';
      state.type = typeSel.value;
    }

    function filtered() {
      var q = state.search.trim().toLowerCase();
      return data.conflicts.filter(function (c) {
        if (state.risk !== 'all' && c.risk !== state.risk) return false;
        if (state.type !== 'all' && c.a.type !== state.type && c.b.type !== state.type) return false;
        if (q) {
          var hay = (c.a.title + ' ' + c.b.title + ' ' + c.shared.join(' ')).toLowerCase();
          if (hay.indexOf(q) === -1) return false;
        }
        return true;
      }).sort(function (x, y) {
        if (state.sort === 'similarity') return y.similarity - x.similarity;
        if (x.shared_ct === y.shared_ct) return y.similarity - x.similarity;
        return y.shared_ct - x.shared_ct;
      });
    }

    function pageCell(page, second) {
      return '<div class="rf-link-source"' + (second ? ' style="margin-top:6px;"' : '') + '>' +
        '<span class="rf-type-pill">' + esc(page.type_label) + '</span>' +
        (page.edit_url ? '<a class="rf-link" href="' + esc(page.edit_url) + '">' + esc(page.title) + '</a>' : esc(page.title)) +
        '</div>';
    }

    function rowHtml(c) {
      var badges = c.shared.map(function (k) { return '<span class="rf-badge purple">' + esc(k) + '</span>'; }).join('');
      var risk = c.risk === 'high'
        ? '<span class="rf-badge red">High</span>'
        : '<span class="rf-badge orange">Medium</span>';
      return '<tr>' +
        '<td><div class="rf-flex" style="gap:6px;flex-wrap:wrap;max-width:220px;">' + badges + '</div></td>' +
        '<td style="white-space:normal;min-width:260px;">' + pageCell(c.a, false) + pageCell(c.b, true) + '</td>' +
        '<td>' + esc(c.similarity) + '%</td>' +
        '<td>' + risk + '</td>' +
        '<td><a class="rf-btn rf-btn-secondary rf-btn-sm" href="' + esc(c.a.url) + '" target="_blank" rel="noopener noreferrer">View</a></td>' +
        '</tr>';
    }

    function render() {
      var rows = filtered();
      var total = rows.length;
      var pages = Math.max(1, Math.ceil(total / state.perPage));
      if (state.page > pages) state.page = pages;
      if (state.page < 1) state.page = 1;
      var start = (state.page - 1) * state.perPage;
      var slice = rows.slice(start, start + state.perPage);

      if (tbody) {
        if (!slice.length) {
          var emptyTitle = data.conflicts.length ? 'No conflicts match' : 'No cannibalization found';
          var emptyDesc = data.conflicts.length ? 'Adjust the search or filters to see more conflicts.' : 'No pages share a keyword in the title, description and slug.';
          tbody.innerHTML = '<tr><td colspan="5"><div class="rf-empty-state"><div class="rf-empty-icon"><i data-lucide="check-circle-2"></i></div><div class="rf-empty-title">' + emptyTitle + '</div><p class="rf-empty-desc">' + emptyDesc + '</p></div></td></tr>';
        } else {
          tbody.innerHTML = slice.map(rowHtml).join('');
        }
      }

      if (showingLabel) {
        var from = total ? start + 1 : 0;
        var to = Math.min(start + slice.length, total);
        showingLabel.textContent = 'Showing ' + fmt(from) + '-' + fmt(to) + ' of ' + fmt(total) + ' conflicts';
      }
      if (pageLabel) pageLabel.textContent = 'Page ' + fmt(state.page) + ' of ' + fmt(pages);
      if (prevBtn) { prevBtn.disabled = state.page <= 1; prevBtn.classList.toggle('is-disabled', state.page <= 1); }
      if (nextBtn) { nextBtn.disabled = state.page >= pages; nextBtn.classList.toggle('is-disabled', state.page >= pages); }
      setIcons();
    }

    if (searchInput) searchInput.addEventListener('input', function () { state.search = searchInput.value; state.page = 1; render(); });
    if (riskSel) riskSel.addEventListener('change', function () { state.risk = riskSel.value; state.page = 1; render(); });
    if (typeSel) typeSel.addEventListener('change', function () { state.type = typeSel.value; state.page = 1; render(); });
    if (sortSel) sortSel.addEventListener('change', function () { state.sort = sortSel.value; state.page = 1; render(); });
    if (prevBtn) prevBtn.addEventListener('click', function () { if (state.page > 1) { state.page -= 1; render(); } });
    if (nextBtn) nextBtn.addEventListener('click', function () { state.page += 1; render(); });

    if (rescan) {
      rescan.addEventListener('click', function () {
        if (rescan.disabled) return;
        var original = rescan.innerHTML;
        rescan.disabled = true;
        rescan.innerHTML = '<span>Scanning...</span>';
        var base = (window.rankflowData && window.rankflowData.ajaxUrl) ? window.rankflowData.ajaxUrl : (typeof window.ajaxurl !== 'undefined' ? window.ajaxurl : '');
        fetch(base, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: 'action=rankflow_cannibalization_scan&nonce=' + encodeURIComponent(root.getAttribute('data-nonce') || '')
        }).then(function (r) { return r.json(); }).then(function (res) {
          if (res && res.success && res.data && res.data.conflicts) {
            data = res.data;
            state.page = 1;
            renderTypeOptions();
            setMetrics();
            renderNotice();
            render();
          } else {
            if (notice) {
              notice.className = 'rf-notice warn rf-mb-24';
              notice.innerHTML = '<i data-lucide="alert-triangle"></i><span>Scan failed. Please try again.</span>';
              setIcons();
            }
          }
        }).catch(function () {
          if (notice) {
            notice.className = 'rf-notice warn rf-mb-24';
            notice.innerHTML = '<i data-lucide="alert-triangle"></i><span>Scan failed. Please try again.</span>';
            setIcons();
          }
        }).finally(function () {
          rescan.disabled = false;
          rescan.innerHTML = original;
          setIcons();
        });
      });
    }

    renderNotice();
    render();
  }

  function initSitemap() {
    var card = document.getElementById('rf-sitemap-card');
    var testBtn = document.getElementById('rf-sitemap-test');
    var urlInput = document.getElementById('rf-sitemap-url');
    var openLink = document.getElementById('rf-sitemap-open');
    var status = document.getElementById('rf-sitemap-status');

    if (urlInput && openLink) {
      urlInput.addEventListener('input', function () {
        var value = urlInput.value.trim();
        if (value) openLink.setAttribute('href', value);
      });
    }

    if (!testBtn) return;
    testBtn.addEventListener('click', function () {
      if (testBtn.disabled) return;
      var original = testBtn.innerHTML;
      testBtn.disabled = true;
      testBtn.innerHTML = '<span>Checking...</span>';
      if (status) status.textContent = '';
      var base = (window.rankflowData && window.rankflowData.ajaxUrl) ? window.rankflowData.ajaxUrl : (typeof window.ajaxurl !== 'undefined' ? window.ajaxurl : '');
      var nonce = testBtn.getAttribute('data-nonce') || (card ? card.getAttribute('data-nonce') : '');
      fetch(base, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: 'action=rankflow_sitemap_check&nonce=' + encodeURIComponent(nonce || '')
      }).then(function (r) { return r.json(); }).then(function (res) {
        if (!status) return;
        if (res && res.success && res.data) {
          var d = res.data;
          status.textContent = 'HTTP ' + d.status + ' · ' + d.kind + ' · ' + Number(d.entries || 0).toLocaleString() + ' entries';
          status.style.color = (d.status >= 200 && d.status < 400) ? '#1A7A50' : '#D94848';
        } else {
          status.textContent = (res && res.data && res.data.message) ? res.data.message : 'Sitemap check failed.';
          status.style.color = '#D94848';
        }
      }).catch(function () {
        if (status) {
          status.textContent = 'Sitemap check failed.';
          status.style.color = '#D94848';
        }
      }).finally(function () {
        testBtn.disabled = false;
        testBtn.innerHTML = original;
        if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
      });
    });
  }

  function initRobots() {
    var card = document.getElementById('rf-robots-card');
    if (!card) return;
    var textarea = document.getElementById('rf-robots-txt');
    var preview = document.getElementById('rf-robots-preview');
    var testBtn = document.getElementById('rf-robots-test');
    var status = document.getElementById('rf-robots-status');

    var tokens = {
      sitemap: card.getAttribute('data-sitemap') || '',
      home: card.getAttribute('data-home') || '',
      site: card.getAttribute('data-site') || ''
    };

    function expand(text) {
      return String(text || '')
        .replace(/%sitemap%/g, tokens.sitemap)
        .replace(/%home_url%/g, tokens.home)
        .replace(/%site_url%/g, tokens.site);
    }

    function render() {
      if (preview && textarea) {
        preview.textContent = expand(textarea.value).replace(/\r\n/g, '\n').replace(/\s+$/, '');
      }
    }

    if (textarea) {
      textarea.addEventListener('input', render);
      render();
    }

    var insertButtons = card.querySelectorAll('[data-robots-insert]');
    Array.prototype.forEach.call(insertButtons, function (btn) {
      btn.addEventListener('click', function () {
        if (!textarea) return;
        var snippets = {
          allow: 'User-agent: *\nAllow: /',
          admin: 'Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php',
          search: 'Disallow: /search/\nDisallow: /?s=',
          crawl: 'Crawl-delay: 10',
          sitemap: 'Sitemap: ' + tokens.sitemap
        };
        var snippet = snippets[btn.getAttribute('data-robots-insert')];
        if (!snippet) return;
        var current = textarea.value.replace(/\s+$/, '');
        textarea.value = current ? current + '\n\n' + snippet : snippet;
        render();
        textarea.focus();
        textarea.setSelectionRange(textarea.value.length, textarea.value.length);
      });
    });

    if (!testBtn) return;
    testBtn.addEventListener('click', function () {
      if (testBtn.disabled) return;
      var original = testBtn.innerHTML;
      testBtn.disabled = true;
      testBtn.innerHTML = '<span>Checking...</span>';
      if (status) status.textContent = '';
      var base = (window.rankflowData && window.rankflowData.ajaxUrl) ? window.rankflowData.ajaxUrl : (typeof window.ajaxurl !== 'undefined' ? window.ajaxurl : '');
      var nonce = testBtn.getAttribute('data-nonce') || card.getAttribute('data-nonce');
      fetch(base, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: 'action=rankflow_robots_check&nonce=' + encodeURIComponent(nonce || '')
      }).then(function (r) { return r.json(); }).then(function (res) {
        if (!status) return;
        if (res && res.success && res.data) {
          var d = res.data;
          if (d.ok) {
            status.textContent = 'HTTP ' + d.status + ' · ' + Number(d.lines || 0).toLocaleString() + ' lines · ' + (d.has_sitemap ? 'sitemap directive found' : 'no sitemap directive') + (d.physical ? ' · physical file' : '');
            status.style.color = '#1A7A50';
          } else if (d.subdir) {
            status.textContent = 'HTTP ' + d.status + ' · ' + d.home_path + 'robots.txt did not reach WordPress. Enable pretty permalinks / mod_rewrite (.htaccess) so requests route to index.php; the plugin then serves the virtual robots.txt. A physical robots.txt file overrides it.';
            status.style.color = '#D94848';
          } else if (d.status === 404 || d.is_html) {
            status.textContent = 'HTTP ' + d.status + ' · the response is an HTML page, not robots.txt. Enable pretty permalinks / rewrite rules so WordPress can serve it.';
            status.style.color = '#D94848';
          } else {
            status.textContent = 'HTTP ' + d.status + ' · ' + Number(d.lines || 0).toLocaleString() + ' lines · ' + (d.has_sitemap ? 'sitemap directive found' : 'no sitemap directive');
            status.style.color = '#D94848';
          }
        } else {
          status.textContent = (res && res.data && res.data.message) ? res.data.message : 'Robots.txt check failed.';
          status.style.color = '#D94848';
        }
      }).catch(function () {
        if (status) {
          status.textContent = 'Robots.txt check failed.';
          status.style.color = '#D94848';
        }
      }).finally(function () {
        testBtn.disabled = false;
        testBtn.innerHTML = original;
        if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
      });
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
    initAltModal();
    initCannibalization();
    initSitemap();
    initRobots();
    initToggles();
    initChips();
    initDemoButtons();
    initChart();
    syncStickyMetrics();
    window.addEventListener('resize', syncStickyMetrics);
    window.addEventListener('load', syncStickyMetrics);
  });
})();


