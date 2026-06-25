/**
 * ============================================================
 *  B1sTeam WebMaNguon V4 — Core JavaScript
 *  Phát Triển Bởi: Nguyễn Hoàng Bách | 083.3399.553 | B1sTeam
 * ============================================================
 */

(function() {
  'use strict';

  /* ================================================================
     GLOBAL NAMESPACE
     ================================================================ */
  window.__B1S__ = window.__B1S__ || {
    version: '4.0.0',
    debug: false,
    server_ms: 0,
    load_ms: 0,
  };

  /* ================================================================
     THEME MANAGER
     ================================================================ */
  var B1sTheme = {
    get: function() {
      return localStorage.getItem('b1s_theme') || 'dark';
    },
    set: function(theme) {
      localStorage.setItem('b1s_theme', theme);
      document.documentElement.setAttribute('data-theme', theme);
      this._updateIcons(theme);
    },
    toggle: function() {
      var current = document.documentElement.getAttribute('data-theme') || 'dark';
      this.set(current === 'dark' ? 'light' : 'dark');
    },
    init: function() {
      var theme = this.get();
      document.documentElement.setAttribute('data-theme', theme);
      this._updateIcons(theme);
    },
    _updateIcons: function(theme) {
      var iconLight = document.getElementById('icon-light');
      var iconDark  = document.getElementById('icon-dark');
      if (iconLight) iconLight.style.display = theme === 'dark' ? 'none' : 'inline';
      if (iconDark)  iconDark.style.display  = theme === 'dark' ? 'inline' : 'none';
    }
  };

  /* ================================================================
     TOAST NOTIFICATION
     ================================================================ */
  window.B1sToast = {
    _container: null,
    _icons: { success:'ri-checkbox-circle-fill', error:'ri-error-warning-fill', info:'ri-information-fill', warning:'ri-alert-fill' },
    _colors: { success:'var(--b1s-green)', error:'var(--b1s-red)', info:'var(--b1s-blue)', warning:'var(--b1s-yellow)' },

    _getContainer: function() {
      if (!this._container) {
        this._container = document.getElementById('b1s-toast-container');
        if (!this._container) {
          this._container = document.createElement('div');
          this._container.id = 'b1s-toast-container';
          this._container.setAttribute('role', 'alert');
          this._container.setAttribute('aria-live', 'polite');
          this._container.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:3000;display:flex;flex-direction:column;gap:0.5rem;pointer-events:none;';
          document.body.appendChild(this._container);
        }
      }
      return this._container;
    },

    show: function(msg, type, duration) {
      var container = this._getContainer();
      type = type || 'info';
      duration = duration || 4000;
      var icon  = this._icons[type]  || this._icons.info;
      var color = this._colors[type] || this._colors.info;

      var toast = document.createElement('div');
      toast.style.cssText = 'display:flex;align-items:center;gap:0.75rem;padding:0.75rem 1rem;background:var(--b1s-bg-2);border:1px solid var(--b1s-border-2);border-left:3px solid ' + color + ';border-radius:var(--b1s-radius);box-shadow:var(--b1s-shadow);pointer-events:auto;min-width:260px;max-width:380px;animation:b1s-slide-in-right 0.3s ease;';
      toast.innerHTML = '<i class="' + icon + '" style="color:' + color + ';font-size:1.125rem;flex-shrink:0;"></i>' +
        '<span style="font-size:0.875rem;color:var(--b1s-text);flex:1;">' + msg + '</span>' +
        '<button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:var(--b1s-text-3);padding:0;font-size:1rem;line-height:1;" aria-label="Đóng"><i class="ri-close-line"></i></button>';
      container.appendChild(toast);
      setTimeout(function() { if (toast.parentElement) toast.remove(); }, duration);
    },
    success: function(msg) { this.show(msg, 'success'); },
    error:   function(msg) { this.show(msg, 'error'); },
    info:    function(msg) { this.show(msg, 'info'); },
    warning: function(msg) { this.show(msg, 'warning'); },
  };

  /* ================================================================
     AJAX HELPER
     ================================================================ */
  window.B1sAjax = {
    post: function(url, data, callback) {
      var formData;
      if (data instanceof FormData) {
        formData = data;
      } else {
        formData = new FormData();
        Object.keys(data).forEach(function(k) { formData.append(k, data[k]); });
      }
      // Add CSRF token if available
      var csrf = document.querySelector('meta[name="csrf-token"]');
      if (csrf) formData.append('_token', csrf.content);

      fetch(url, { method: 'POST', body: formData })
        .then(function(r) { return r.json(); })
        .then(function(data) { if (callback) callback(null, data); })
        .catch(function(err) { if (callback) callback(err, null); });
    },
    get: function(url, callback) {
      fetch(url)
        .then(function(r) { return r.json(); })
        .then(function(data) { if (callback) callback(null, data); })
        .catch(function(err) { if (callback) callback(err, null); });
    }
  };

  /* ================================================================
     MODAL SYSTEM
     ================================================================ */
  window.B1sModal = {
    _root: null,
    _overlay: null,
    _modal: null,

    _getRoot: function() {
      this._overlay = document.getElementById('b1s-modal-overlay');
      if (!this._overlay) {
        this._overlay = document.createElement('div');
        this._overlay.id = 'b1s-modal-overlay';
        this._overlay.className = 'b1s-modal-overlay';
        this._overlay.style.display = 'none';
        this._overlay.setAttribute('role', 'dialog');
        this._overlay.setAttribute('aria-modal', 'true');
        this._overlay.innerHTML = '<div class="b1s-modal" id="b1s-modal-dynamic" style="max-width:520px;"><div class="b1s-modal-header"><h3 class="b1s-modal-title" id="b1s-modal-title"></h3><button class="b1s-btn b1s-btn-ghost b1s-btn-sm b1s-modal-close-btn" aria-label="Đóng"><i class="ri-close-line"></i></button></div><div class="b1s-modal-body" id="b1s-modal-body"></div><div class="b1s-modal-footer" id="b1s-modal-footer"></div></div>';
        document.body.appendChild(this._overlay);
        var self = this;
        this._overlay.querySelector('.b1s-modal-close-btn').addEventListener('click', function() { self.close(); });
        this._overlay.addEventListener('click', function(e) { if (e.target === self._overlay) self.close(); });
      }
      return this._overlay;
    },

    open: function(title, body, footer, options) {
      var overlay = this._getRoot();
      options = options || {};
      document.getElementById('b1s-modal-title').textContent = title || '';
      document.getElementById('b1s-modal-body').innerHTML  = body  || '';
      document.getElementById('b1s-modal-footer').innerHTML = footer || '';
      var modal = document.getElementById('b1s-modal-dynamic');
      if (options.width) modal.style.maxWidth = options.width;
      overlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    },

    close: function() {
      var overlay = document.getElementById('b1s-modal-overlay');
      if (overlay) overlay.style.display = 'none';
      document.body.style.overflow = '';
    },

    confirm: function(msg, onConfirm, onCancel) {
      var self = this;
      this.open(
        'Xác Nhận',
        '<p style="color:var(--b1s-text-2);">' + msg + '</p>',
        '<button class="b1s-btn b1s-btn-secondary b1s-confirm-cancel">Hủy</button>' +
        '<button class="b1s-btn b1s-btn-primary b1s-confirm-ok">Xác Nhận</button>'
      );
      var overlay = document.getElementById('b1s-modal-overlay');
      overlay.querySelector('.b1s-confirm-ok').addEventListener('click', function() {
        self.close();
        if (onConfirm) onConfirm();
      });
      overlay.querySelector('.b1s-confirm-cancel').addEventListener('click', function() {
        self.close();
        if (onCancel) onCancel();
      });
    }
  };

  /* ================================================================
     TIME AGO
     ================================================================ */
  function timeAgo(dateStr) {
    var now  = Date.now();
    var past = new Date(dateStr.replace(/-/g, '/')).getTime();
    if (isNaN(past)) return dateStr;
    var diff = Math.floor((now - past) / 1000);
    if (diff < 60)    return diff + ' giây trước';
    if (diff < 3600)  return Math.floor(diff / 60) + ' phút trước';
    if (diff < 86400) return Math.floor(diff / 3600) + ' giờ trước';
    if (diff < 2592000) return Math.floor(diff / 86400) + ' ngày trước';
    if (diff < 31536000) return Math.floor(diff / 2592000) + ' tháng trước';
    return Math.floor(diff / 31536000) + ' năm trước';
  }

  /* ================================================================
     MOBILE NAV
     ================================================================ */
  function initMobileNav() {
    var openBtn  = document.getElementById('open-mobile-nav');
    var closeBtn = document.getElementById('close-mobile-nav');
    var nav      = document.getElementById('mobile-nav');
    var overlay  = document.getElementById('mobile-nav-overlay');

    if (!nav) return;
    function open()  { nav.classList.add('open'); document.body.style.overflow = 'hidden'; }
    function close() { nav.classList.remove('open'); document.body.style.overflow = ''; }
    if (openBtn)  openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (overlay)  overlay.addEventListener('click', close);
  }

  /* ================================================================
     SEARCH OVERLAY
     ================================================================ */
  function initSearch() {
    var openBtn   = document.getElementById('open-search');
    var closeBtn  = document.getElementById('close-search');
    var overlay   = document.getElementById('search-overlay');
    var field     = document.getElementById('search-field');
    var results   = document.getElementById('search-results');

    if (!overlay) return;

    function open() {
      overlay.classList.add('open');
      document.body.style.overflow = 'hidden';
      setTimeout(function() { if (field) field.focus(); }, 150);
    }
    function close() {
      overlay.classList.remove('open');
      document.body.style.overflow = '';
    }

    if (openBtn)  openBtn.addEventListener('click', open);
    if (closeBtn) closeBtn.addEventListener('click', close);

    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) close();
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); open(); }
      if (e.key === 'Escape') { close(); document.getElementById('mobile-nav') && document.getElementById('mobile-nav').classList.remove('open'); }
    });

    // Live search (debounced)
    if (field && results) {
      var timer;
      field.addEventListener('input', function() {
        clearTimeout(timer);
        var q = field.value.trim();
        if (q.length < 2) return;
        timer = setTimeout(function() {
          fetch('/app/ajax/users/global.users.php?action=search_products&q=' + encodeURIComponent(q))
            .then(function(r) { return r.json(); })
            .then(function(data) {
              if (!data.results || !data.results.length) return;
              var html = '<div>';
              data.results.forEach(function(item) {
                html += '<a href="/view-code/' + item.slug + '" class="b1s-user-menu-item" style="border-radius:var(--b1s-radius-sm);">' +
                  '<i class="ri-code-s-slash-line" style="color:var(--b1s-accent);flex-shrink:0;"></i>' +
                  '<div style="flex:1;min-width:0;">' +
                    '<div style="font-size:0.875rem;font-weight:600;color:var(--b1s-text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + item.tieude + '</div>' +
                    '<div style="font-size:0.75rem;color:var(--b1s-text-3);">' + (item.phanloai || '') + '</div>' +
                  '</div>' +
                  (item.price != null ? '<div style="font-size:0.8rem;font-weight:700;color:var(--b1s-accent);flex-shrink:0;">' + (item.price == 0 ? 'Miễn Phí' : item.price.toLocaleString('vi-VN') + '₫') + '</div>' : '') +
                '</a>';
              });
              html += '</div>';
              results.innerHTML = html;
            })
            .catch(function() {});
        }, 300);
      });

      field.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          var q = field.value.trim();
          if (q) window.location.href = '/search?q=' + encodeURIComponent(q);
        }
      });
    }
  }

  /* ================================================================
     USER DROPDOWN
     ================================================================ */
  function initUserDropdown() {
    var wrapper = document.getElementById('user-dropdown');
    var trigger = document.getElementById('user-trigger');
    if (!wrapper || !trigger) return;

    trigger.addEventListener('click', function(e) {
      e.stopPropagation();
      var open = wrapper.classList.toggle('open');
      trigger.setAttribute('aria-expanded', open);
    });
    document.addEventListener('click', function(e) {
      if (!wrapper.contains(e.target)) {
        wrapper.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
      }
    });
    trigger.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); trigger.click(); }
    });
  }

  /* ================================================================
     NOTIFICATION DROPDOWN
     ================================================================ */
  function initNotifDropdown() {
    var btn   = document.getElementById('notif-btn');
    var panel = document.getElementById('notif-panel');
    if (!btn || !panel) return;

    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      panel.closest('.b1s-user-dropdown').classList.toggle('open');
    });
    document.addEventListener('click', function(e) {
      var dd = panel.closest('.b1s-user-dropdown');
      if (dd && !dd.contains(e.target)) dd.classList.remove('open');
    });

    var markAll = document.getElementById('mark-all-read');
    if (markAll) {
      markAll.addEventListener('click', function() {
        fetch('/app/ajax/users/global.users.php', {
          method: 'POST',
          body: new URLSearchParams({ action: 'mark_all_read' })
        }).then(function() {
          document.querySelectorAll('.b1s-notif-dot').forEach(function(el) { el.remove(); });
          document.querySelectorAll('.notif-unread').forEach(function(el) {
            el.classList.remove('notif-unread');
            el.style.background = '';
          });
          markAll.remove();
        }).catch(function() {});
      });
    }
  }

  /* ================================================================
     LOGOUT
     ================================================================ */
  function initLogout() {
    function doLogout() {
      B1sToast.info('Đang đăng xuất...');
      var fd = new FormData();
      fd.append('action', 'logout');
      fetch('/app/ajax/users/global.users.php', { method: 'POST', body: fd })
        .then(function() { window.location.href = '/'; })
        .catch(function() { window.location.href = '/'; });
    }
    ['b1s-logout', 'b1s-logout-mobile', 'b1s-logout-session'].forEach(function(id) {
      var btn = document.getElementById(id);
      if (btn) btn.addEventListener('click', doLogout);
    });
  }

  /* ================================================================
     SCROLL BEHAVIORS
     ================================================================ */
  function initScrollBehaviors() {
    var navbar   = document.getElementById('b1s-navbar');
    var scrollTop = document.getElementById('b1s-scroll-top');
    var lastY = 0;

    window.addEventListener('scroll', function() {
      var y = window.scrollY;
      if (navbar) navbar.classList.toggle('scrolled', y > 20);
      if (scrollTop) scrollTop.style.display = y > 400 ? 'flex' : 'none';
      lastY = y;
    }, { passive: true });

    if (scrollTop) {
      scrollTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  }

  /* ================================================================
     SCROLL REVEAL
     ================================================================ */
  function initScrollReveal() {
    var els = document.querySelectorAll('[data-b1s-reveal]');
    if (!els.length || !('IntersectionObserver' in window)) return;
    var io = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('b1s-revealed');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -32px 0px' });
    els.forEach(function(el) { io.observe(el); });
  }

  /* ================================================================
     TIME AGO DOM UPDATE
     ================================================================ */
  function initTimeAgo() {
    document.querySelectorAll('[data-timeago]').forEach(function(el) {
      var t = el.getAttribute('data-timeago');
      if (t) el.textContent = timeAgo(t);
    });
  }

  /* ================================================================
     COUNTDOWN TIMER
     ================================================================ */
  function initCountdowns() {
    document.querySelectorAll('[data-b1s-countdown]').forEach(function(el) {
      var target = new Date(el.getAttribute('data-b1s-countdown')).getTime();
      if (isNaN(target)) return;
      function update() {
        var remaining = target - Date.now();
        if (remaining <= 0) { el.textContent = 'Đã kết thúc'; return; }
        var h = Math.floor(remaining / 3600000);
        var m = Math.floor((remaining % 3600000) / 60000);
        var s = Math.floor((remaining % 60000) / 1000);
        el.textContent = (h > 0 ? String(h).padStart(2,'0') + ':' : '') + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        setTimeout(update, 1000);
      }
      update();
    });
  }

  /* ================================================================
     SYSTEM MODAL
     ================================================================ */
  function initSystemModal() {
    var modal    = document.getElementById('b1s-system-modal');
    if (!modal) return;
    var closeBtn1 = document.getElementById('close-system-modal');
    var closeBtn2 = document.getElementById('close-system-modal-btn');
    var dontShow  = document.getElementById('modal-dont-show');

    function close() {
      modal.style.display = 'none';
      if (dontShow && dontShow.checked) {
        document.cookie = 'b1s_modal_seen_v4=1;path=/;max-age=86400;SameSite=Lax';
      }
    }
    if (closeBtn1) closeBtn1.addEventListener('click', close);
    if (closeBtn2) closeBtn2.addEventListener('click', close);
    modal.addEventListener('click', function(e) { if (e.target === modal) close(); });
  }

  /* ================================================================
     LAZY IMAGE LOADING
     ================================================================ */
  function initLazyImages() {
    var imgs = document.querySelectorAll('img[data-src]');
    if (!imgs.length) return;
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            var img = entry.target;
            img.src = img.getAttribute('data-src');
            img.removeAttribute('data-src');
            io.unobserve(img);
          }
        });
      }, { rootMargin: '200px 0px' });
      imgs.forEach(function(img) { io.observe(img); });
    } else {
      imgs.forEach(function(img) {
        img.src = img.getAttribute('data-src');
        img.removeAttribute('data-src');
      });
    }
  }

  /* ================================================================
     COPY CODE BUTTONS
     ================================================================ */
  function initCopyButtons() {
    document.querySelectorAll('[data-copy]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var text = btn.getAttribute('data-copy');
        if (!text) return;
        navigator.clipboard.writeText(text).then(function() {
          var orig = btn.innerHTML;
          btn.innerHTML = '<i class="ri-check-line"></i> Đã Chép!';
          btn.style.color = 'var(--b1s-accent)';
          setTimeout(function() { btn.innerHTML = orig; btn.style.color = ''; }, 2000);
        }).catch(function() {
          B1sToast.error('Không thể copy vào clipboard');
        });
      });
    });
  }

  /* ================================================================
     LIKE / ACTION BUTTONS
     ================================================================ */
  function initPostActions() {
    document.querySelectorAll('[data-action-post]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var action  = btn.getAttribute('data-action-post');
        var postId  = btn.getAttribute('data-post-id');
        if (!postId) return;
        var fd = new FormData();
        fd.append('action', action);
        fd.append('post_id', postId);
        fetch('/app/ajax/users/global.users.php', { method: 'POST', body: fd })
          .then(function(r) { return r.json(); })
          .then(function(data) {
            if (data.success) {
              btn.classList.toggle('actived');
              var count = btn.querySelector('count');
              if (count && data.count != null) {
                count.textContent = (action === 'like' ? 'Thích ' : '') + data.count;
              }
              B1sToast.success(data.message || 'Thành công!');
            } else {
              B1sToast.error(data.message || 'Vui lòng đăng nhập!');
            }
          })
          .catch(function() { B1sToast.error('Đã xảy ra lỗi, vui lòng thử lại!'); });
      });
    });
  }

  /* ================================================================
     FOLLOW USER
     ================================================================ */
  function initFollowActions() {
    document.querySelectorAll('[data-action="follow_user"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var userId = btn.getAttribute('data-pid');
        var fd = new FormData();
        fd.append('action', 'follow_user');
        fd.append('user_id', userId);
        fetch('/app/ajax/users/global.users.php', { method: 'POST', body: fd })
          .then(function(r) { return r.json(); })
          .then(function(data) {
            if (data.success) {
              btn.classList.toggle('following', data.following);
              var count = btn.querySelector('count');
              if (count) {
                count.innerHTML = data.following
                  ? '<i class="ri-user-follow-line"></i> Đang theo dõi'
                  : '<i class="ri-user-add-line"></i> Theo dõi';
              }
              B1sToast.success(data.message || '');
            } else {
              B1sToast.error(data.message || 'Vui lòng đăng nhập!');
            }
          })
          .catch(function() { B1sToast.error('Lỗi kết nối!'); });
      });
    });
  }

  /* ================================================================
     FANCYBOX INIT
     ================================================================ */
  function initFancybox() {
    if (typeof Fancybox !== 'undefined') {
      Fancybox.bind('[data-fancybox]', {
        Toolbar: { display: { left:[], middle:[], right:['close'] } }
      });
    }
  }

  /* ================================================================
     NUMBER FORMAT (live)
     ================================================================ */
  function initNumberFormat() {
    document.querySelectorAll('[data-format-number]').forEach(function(el) {
      var n = parseFloat(el.textContent.replace(/[^0-9.]/g, ''));
      if (!isNaN(n)) el.textContent = n.toLocaleString('vi-VN');
    });
  }

  /* ================================================================
     REPORT BUTTON
     ================================================================ */
  function initReportBtn() {
    document.querySelectorAll('[data-action="report_post"]').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var postId = btn.getAttribute('data-post-id');
        B1sModal.open(
          'Báo Cáo Vi Phạm',
          '<div class="b1s-form-group">' +
            '<label class="b1s-label">Lý do báo cáo</label>' +
            '<select class="b1s-input b1s-select" id="report-reason">' +
              '<option value="">-- Chọn lý do --</option>' +
              '<option value="spam">Spam / Quảng Cáo</option>' +
              '<option value="inappropriate">Nội Dung Không Phù Hợp</option>' +
              '<option value="fake">Thông Tin Giả Mạo</option>' +
              '<option value="copyright">Vi Phạm Bản Quyền</option>' +
              '<option value="other">Lý Do Khác</option>' +
            '</select>' +
          '</div>' +
          '<div class="b1s-form-group">' +
            '<label class="b1s-label">Mô tả thêm (tùy chọn)</label>' +
            '<textarea class="b1s-input b1s-textarea" id="report-desc" placeholder="Mô tả chi tiết về vi phạm..." rows="3"></textarea>' +
          '</div>',
          '<button class="b1s-btn b1s-btn-secondary" onclick="B1sModal.close()">Hủy</button>' +
          '<button class="b1s-btn b1s-btn-danger" id="submit-report"><i class="ri-flag-line"></i> Gửi Báo Cáo</button>'
        );
        setTimeout(function() {
          var submitBtn = document.getElementById('submit-report');
          if (submitBtn) {
            submitBtn.addEventListener('click', function() {
              var reason = document.getElementById('report-reason').value;
              var desc   = document.getElementById('report-desc').value;
              if (!reason) { B1sToast.warning('Vui lòng chọn lý do báo cáo!'); return; }
              var fd = new FormData();
              fd.append('action', 'report_post');
              fd.append('post_id', postId);
              fd.append('reason', reason);
              fd.append('description', desc);
              fetch('/app/ajax/users/global.users.php', { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                  B1sModal.close();
                  if (data.success) B1sToast.success(data.message || 'Đã gửi báo cáo!');
                  else B1sToast.error(data.message || 'Lỗi gửi báo cáo!');
                })
                .catch(function() { B1sToast.error('Lỗi kết nối!'); });
            });
          }
        }, 100);
      });
    });
  }

  /* ================================================================
     SMOOTH SCROLL TO ANCHOR
     ================================================================ */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function(a) {
      a.addEventListener('click', function(e) {
        var target = document.querySelector(a.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  /* ================================================================
     CSRF TOKEN META
     ================================================================ */
  function initCSRF() {
    // Add CSRF token to all jQuery AJAX requests if jQuery loaded
    if (typeof $ !== 'undefined') {
      var csrf = document.querySelector('meta[name="csrf-token"]');
      if (csrf) {
        $.ajaxSetup({ headers: { 'X-CSRF-Token': csrf.content } });
      }
    }
  }

  /* ================================================================
     SESSION WATCHER
     ================================================================ */
  function initSessionWatcher() {
    // Ping every 10 minutes to detect session expiry
    setInterval(function() {
      fetch('/app/ajax/users/global.users.php?action=check_session')
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (!data.logged_in) {
            var modal = document.getElementById('session-modal');
            if (modal) modal.style.display = 'flex';
          }
        })
        .catch(function() {});
    }, 10 * 60 * 1000);

    var sessionModalClose = document.getElementById('session-modal-close');
    var sessionModalCloseBtn = document.getElementById('session-modal-close-btn');
    if (sessionModalClose)    sessionModalClose.addEventListener('click', function() { document.getElementById('session-modal').style.display = 'none'; });
    if (sessionModalCloseBtn) sessionModalCloseBtn.addEventListener('click', function() { document.getElementById('session-modal').style.display = 'none'; });
  }

  /* ================================================================
     INIT ALL
     ================================================================ */
  document.addEventListener('DOMContentLoaded', function() {
    B1sTheme.init();
    initMobileNav();
    initSearch();
    initUserDropdown();
    initNotifDropdown();
    initLogout();
    initScrollBehaviors();
    initScrollReveal();
    initTimeAgo();
    initCountdowns();
    initSystemModal();
    initLazyImages();
    initCopyButtons();
    initPostActions();
    initFollowActions();
    initFancybox();
    initNumberFormat();
    initReportBtn();
    initSmoothScroll();
    initCSRF();
    initSessionWatcher();
  });

  // Add scroll reveal CSS
  var style = document.createElement('style');
  style.textContent = [
    '[data-b1s-reveal]{opacity:0;transform:translateY(20px);transition:opacity 0.55s ease,transform 0.55s ease;}',
    '[data-b1s-reveal].b1s-revealed{opacity:1;transform:none;}',
    '@keyframes b1s-slide-in-right{from{opacity:0;transform:translateX(20px);}to{opacity:1;transform:none;}}',
  ].join('');
  document.head.appendChild(style);

})();
