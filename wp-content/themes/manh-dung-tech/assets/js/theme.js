(function () {
  'use strict';

  var menuToggle = document.querySelector('.menu-toggle');
  var navigation = document.querySelector('.main-navigation');

  if (menuToggle && navigation) {
    menuToggle.addEventListener('click', function () {
      var open = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!open));
      menuToggle.setAttribute('aria-label', open ? 'Mở menu' : 'Đóng menu');
      navigation.classList.toggle('open', !open);
      document.body.classList.toggle('menu-open', !open);
    });

    navigation.addEventListener('click', function (event) {
      var parentLink = event.target.closest('.menu-item-has-children > a');
      if (parentLink && window.matchMedia('(max-width: 1023px)').matches) {
        var parentItem = parentLink.parentElement;
        var submenu = parentItem.querySelector('.sub-menu');
        event.preventDefault();

        navigation.querySelectorAll('.sub-menu.open').forEach(function (openSubmenu) {
          if (openSubmenu !== submenu) {
            openSubmenu.classList.remove('open');
            openSubmenu.parentElement.classList.remove('submenu-open');
          }
        });

        var open = submenu.classList.toggle('open');
        parentItem.classList.toggle('submenu-open', open);
        parentLink.setAttribute('aria-expanded', open ? 'true' : 'false');
        return;
      }

      if (event.target.closest('a')) {
        navigation.querySelectorAll('.sub-menu.open').forEach(function (openSubmenu) {
          openSubmenu.classList.remove('open');
          openSubmenu.parentElement.classList.remove('submenu-open');
        });
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Mở menu');
        navigation.classList.remove('open');
        document.body.classList.remove('menu-open');
      }
    });

    document.addEventListener('click', function (event) {
      if (!event.target.closest('.menu-item-has-children')) {
        navigation.querySelectorAll('.sub-menu.open').forEach(function (openSubmenu) {
          openSubmenu.classList.remove('open');
          openSubmenu.parentElement.classList.remove('submenu-open');
          var parentLink = openSubmenu.parentElement.querySelector(':scope > a');
          if (parentLink) {
            parentLink.setAttribute('aria-expanded', 'false');
          }
        });
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        navigation.querySelectorAll('.sub-menu.open').forEach(function (openSubmenu) {
          openSubmenu.classList.remove('open');
          openSubmenu.parentElement.classList.remove('submenu-open');
          openSubmenu.parentElement.querySelector(':scope > a').focus();
        });
      }
    });
  }

  document.querySelectorAll('.project-slider').forEach(function (slider) {
    var track = slider.querySelector('.project-grid');
    var previous = slider.querySelector('[data-project-direction="prev"]');
    var next = slider.querySelector('[data-project-direction="next"]');
    var toggle = slider.querySelector('[data-project-toggle]');

    if (!track || !previous || !next || !toggle) {
      return;
    }

    var toggleIcon = toggle.querySelector('span');
    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    var userPaused = prefersReducedMotion.matches;
    var autoplayTimer = null;

    var updateControls = function () {
      var maxScroll = track.scrollWidth - track.clientWidth;
      previous.disabled = track.scrollLeft <= 1;
      next.disabled = maxScroll <= 1 || track.scrollLeft >= maxScroll - 1;
    };

    var updateToggle = function () {
      toggle.setAttribute('aria-pressed', String(userPaused));
      toggle.setAttribute('aria-label', userPaused ? 'Tiếp tục tự động chuyển dự án' : 'Tạm dừng tự động chuyển dự án');
      toggleIcon.textContent = userPaused ? '▶' : 'Ⅱ';
    };

    var scrollByCard = function (direction) {
      var card = track.querySelector('.project-card');
      var gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
      var distance = card ? card.getBoundingClientRect().width + gap : track.clientWidth;
      var behavior = prefersReducedMotion.matches ? 'auto' : 'smooth';
      track.scrollBy({ left: direction * distance, behavior: behavior });
    };

    var stopAutoplay = function () {
      if (autoplayTimer !== null) {
        window.clearInterval(autoplayTimer);
        autoplayTimer = null;
      }
    };

    var startAutoplay = function () {
      stopAutoplay();

      if (userPaused || document.hidden || slider.matches(':hover') || slider.contains(document.activeElement)) {
        return;
      }

      autoplayTimer = window.setInterval(function () {
        var maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll <= 1) {
          return;
        }

        if (track.scrollLeft >= maxScroll - 1) {
          track.scrollTo({
            left: 0,
            behavior: prefersReducedMotion.matches ? 'auto' : 'smooth'
          });
        } else {
          scrollByCard(1);
        }
      }, 5000);
    };

    previous.addEventListener('click', function () {
      scrollByCard(-1);
    });

    next.addEventListener('click', function () {
      scrollByCard(1);
    });

    track.addEventListener('scroll', updateControls, { passive: true });
    window.addEventListener('resize', updateControls);
    toggle.addEventListener('click', function () {
      userPaused = !userPaused;
      updateToggle();
      startAutoplay();
    });

    slider.addEventListener('mouseenter', stopAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);
    slider.addEventListener('focusin', stopAutoplay);
    slider.addEventListener('focusout', function (event) {
      if (!event.relatedTarget || !slider.contains(event.relatedTarget)) {
        startAutoplay();
      }
    });

    track.addEventListener('pointerdown', stopAutoplay);
    track.addEventListener('pointerup', function () {
      window.setTimeout(startAutoplay, 1000);
    });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        stopAutoplay();
      } else {
        startAutoplay();
      }
    });

    updateControls();
    updateToggle();
    startAutoplay();
  });

  document.querySelectorAll('.accordion-trigger').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      var expanded = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', String(!expanded));
      trigger.nextElementSibling.classList.toggle('open', !expanded);
    });

    document.querySelectorAll('.copy-action').forEach(function (button) {
      button.addEventListener('click', function () {
        var sidebar = button.closest('.contact-sidebar');
        var status = sidebar ? sidebar.querySelector('.copy-status') : null;
        var value = button.dataset.copy || '';

        var fallbackCopy = function () {
          var input = document.createElement('textarea');
          input.value = value;
          input.setAttribute('readonly', '');
          input.style.position = 'fixed';
          input.style.opacity = '0';
          document.body.appendChild(input);
          input.select();
          document.execCommand('copy');
          document.body.removeChild(input);
          if (status) {
            status.textContent = 'Đã sao chép.';
          }
        };

        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(value).then(function () {
            if (status) {
              status.textContent = 'Đã sao chép.';
            }
          }).catch(fallbackCopy);
        } else {
          fallbackCopy();
        }
      });
    });
  });

  document.querySelectorAll('#lead-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();

      var status = form.querySelector('.form-status');
      var name = form.elements.name;
      var email = form.elements.email;
      var phone = form.elements.phone;
      var service = form.elements.service;
      var consent = form.elements.consent;
      var valid = true;

      form.querySelectorAll('[data-error-for]').forEach(function (element) {
        element.textContent = '';
      });

      if (!name.value.trim()) {
        form.querySelector('[data-error-for="name"]').textContent = 'Vui lòng nhập họ tên.';
        valid = false;
      }
      if (!service.value) {
        form.querySelector('[data-error-for="service"]').textContent = 'Vui lòng chọn nhu cầu.';
        valid = false;
      }
      if (!email.value.trim() && !phone.value.trim()) {
        form.querySelector('[data-error-for="email"]').textContent = 'Nhập email hoặc số điện thoại.';
        form.querySelector('[data-error-for="phone"]').textContent = 'Nhập số điện thoại hoặc email.';
        valid = false;
      }
      if (email.value.trim() && !email.validity.valid) {
        form.querySelector('[data-error-for="email"]').textContent = 'Email chưa đúng định dạng.';
        valid = false;
      }
      if (!consent.checked) {
        form.querySelector('[data-error-for="consent"]').textContent = 'Vui lòng đồng ý để gửi yêu cầu.';
        valid = false;
      }

      status.className = 'form-status';
      status.textContent = '';

      if (!valid) {
        status.className = 'form-status error';
        status.textContent = 'Vui lòng kiểm tra lại các trường bắt buộc.';
        return;
      }

      var submitButton = form.querySelector('button[type="submit"]');
      submitButton.disabled = true;
      submitButton.textContent = 'Đang gửi...';

      var data = new FormData(form);
      data.append('action', 'mdt_lead');
      data.append('nonce', mdtTheme.nonce);

      fetch(mdtTheme.ajaxUrl, {
        method: 'POST',
        credentials: 'same-origin',
        body: data
      })
        .then(function (response) { return response.json(); })
        .then(function (result) {
          status.className = 'form-status ' + (result.success ? 'success' : 'error');
          status.textContent = result.data && result.data.message ? result.data.message : 'Không thể gửi yêu cầu.';
          if (result.success) {
            form.reset();
          }
        })
        .catch(function () {
          status.className = 'form-status error';
          status.textContent = 'Không thể kết nối máy chủ. Vui lòng thử lại.';
        })
        .finally(function () {
          submitButton.disabled = false;
          submitButton.textContent = 'Gửi yêu cầu tư vấn';
        });
    });
  });
})();
