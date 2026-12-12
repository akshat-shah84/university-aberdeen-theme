(() => {
  'use strict';

  const config = window.aberdeenConfig || {};

  /* ========================================================================
     1. Mobile Navigation Drawer
     ======================================================================== */
  const initMobileNav = () => {
    const toggle = document.querySelector('.nav-toggle');
    const drawer = document.getElementById('mobile-nav');
    if (!toggle || !drawer) return;

    const closeDrawer = () => {
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open navigation menu');
      drawer.hidden = true;
    };

    toggle.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      if (expanded) {
        closeDrawer();
      } else {
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Close navigation menu');
        drawer.hidden = false;
      }
    });

    drawer.querySelectorAll('a, button').forEach((el) => {
      el.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !drawer.hidden) {
        closeDrawer();
        toggle.focus();
      }
    });
  };

  /* ========================================================================
     2. Hero Slider (Keyboard, Swipe, Dots, Autoplay Pause on Hover/Focus)
     ======================================================================== */
  const initHeroSlider = () => {
    const hero = document.querySelector('.hero');
    if (!hero) return;

    const slides = Array.from(hero.querySelectorAll('[data-slide-index]'));
    if (slides.length <= 1) return;

    const dots = Array.from(hero.querySelectorAll('[data-hero-dot]'));
    const prevBtn = hero.querySelector('[data-hero-prev]');
    const nextBtn = hero.querySelector('[data-hero-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let current = 0;
    let timerId = null;
    let touchStartX = null;

    const showSlide = (index) => {
      const nextIndex = ((index % slides.length) + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const active = i === nextIndex;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        const link = slide.querySelector('.hero__link');
        if (link) {
          if (active) link.removeAttribute('tabindex');
          else link.setAttribute('tabindex', '-1');
        }
      });

      dots.forEach((dot, i) => {
        const active = i === nextIndex;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      current = nextIndex;
    };

    const stopAutoplay = () => {
      if (timerId) {
        clearInterval(timerId);
        timerId = null;
      }
    };

    const startAutoplay = () => {
      if (reducedMotion || timerId) return;
      timerId = setInterval(() => showSlide(current + 1), 6000);
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        showSlide(current - 1);
        stopAutoplay();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        showSlide(current + 1);
        stopAutoplay();
      });
    }

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const idx = Number.parseInt(dot.dataset.heroDot || '0', 10);
        showSlide(idx);
        stopAutoplay();
      });
    });

    hero.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        showSlide(current - 1);
        stopAutoplay();
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        showSlide(current + 1);
        stopAutoplay();
      }
    });

    hero.addEventListener('touchstart', (e) => {
      if (e.touches && e.touches.length === 1) {
        touchStartX = e.touches[0].clientX;
      }
    }, { passive: true });

    hero.addEventListener('touchend', (e) => {
      if (touchStartX === null || !e.changedTouches || !e.changedTouches.length) return;
      const diff = e.changedTouches[0].clientX - touchStartX;
      touchStartX = null;
      if (Math.abs(diff) > 40) {
        showSlide(diff > 0 ? current - 1 : current + 1);
        stopAutoplay();
      }
    }, { passive: true });

    hero.addEventListener('mouseenter', stopAutoplay);
    hero.addEventListener('mouseleave', startAutoplay);
    hero.addEventListener('focusin', stopAutoplay);
    hero.addEventListener('focusout', (e) => {
      if (!hero.contains(e.relatedTarget)) {
        startAutoplay();
      }
    });

    startAutoplay();
  };

  /* ========================================================================
     3. Lazy YouTube Facade (Load iframe only on user click)
     ======================================================================== */
  const initVideoFacade = () => {
    const container = document.querySelector('.discover__video[data-youtube-id]');
    if (!container) return;

    const playBtn = container.querySelector('[data-video-play]');
    if (!playBtn) return;

    playBtn.addEventListener('click', () => {
      const videoId = container.dataset.youtubeId;
      if (!videoId) return;

      const iframe = document.createElement('iframe');
      iframe.className = 'discover__iframe';
      iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?autoplay=1&rel=0`;
      iframe.title = container.dataset.videoTitle || 'Discover Aberdeen Mumbai';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;

      container.innerHTML = '';
      container.appendChild(iframe);
    });
  };

  /* ========================================================================
     4. Accessible Modal Dialog & Dependent Lead Form
     ======================================================================== */
  const initEnquiryModal = () => {
    const dialog = document.getElementById('enquiry-modal');
    if (!dialog) return;

    const form = document.getElementById('enquiry-form');
    const thankyou = document.getElementById('enquiry-thankyou');
    const statusBox = document.getElementById('enquiry-form-status');
    const submitBtn = document.getElementById('enquiry-submit-btn');

    const levelSelect = document.getElementById('enq-level');
    const programmeSelect = document.getElementById('enq-programme');
    const countrySelect = document.getElementById('enq-country');
    const citySelect = document.getElementById('enq-city');

    const programmesMap = config.programmesMap || {};
    const citiesMap = config.citiesMap || {};
    const i18n = config.i18n || {};

    const populateSelect = (selectEl, options, placeholder) => {
      if (!selectEl) return;
      selectEl.innerHTML = '';

      const defOpt = document.createElement('option');
      defOpt.value = '';
      defOpt.textContent = placeholder || i18n.selectOption || 'Select an option';
      defOpt.disabled = true;
      defOpt.selected = true;
      selectEl.appendChild(defOpt);

      (options || []).forEach((item) => {
        const opt = document.createElement('option');
        opt.value = item;
        opt.textContent = item;
        selectEl.appendChild(opt);
      });
    };

    const setFieldError = (field, message) => {
      if (!field) return;
      const errorId = field.dataset.error;
      const errorEl = errorId ? document.getElementById(errorId) : null;
      const hasError = Boolean(message);

      field.classList.toggle('is-invalid', hasError);
      field.setAttribute('aria-invalid', hasError ? 'true' : 'false');

      if (errorEl) {
        if (hasError && typeof message === 'string') {
          errorEl.textContent = message;
        }
        errorEl.hidden = !hasError;
      }

      if (errorId) {
        const ids = (field.getAttribute('aria-describedby') || '')
          .split(/\s+/)
          .filter((id) => id && id !== errorId);
        if (hasError) ids.push(errorId);
        if (ids.length) field.setAttribute('aria-describedby', ids.join(' '));
        else field.removeAttribute('aria-describedby');
      }
    };

    const validateField = (field) => {
      if (!field || !field.willValidate) return true;
      const value = field.value.trim();

      if (field.required && !value) {
        const errorEl = field.dataset.error ? document.getElementById(field.dataset.error) : null;
        setFieldError(field, errorEl ? errorEl.textContent.trim() : 'This field is required.');
        return false;
      }

      if (field.name === 'phone') {
        const digits = value.replace(/\D+/g, '');
        if (digits.length < 7 || digits.length > 15 || !/^\+?[0-9\s\-()]{7,22}$/.test(value)) {
          setFieldError(field, 'Please enter a valid phone number (e.g. +91 9876543210).');
          return false;
        }
      }

      if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        setFieldError(field, 'Please enter a valid email address (for example name@example.com).');
        return false;
      }

      if (!field.checkValidity()) {
        setFieldError(field, field.validationMessage || 'Please enter a valid value.');
        return false;
      }

      setFieldError(field, '');
      return true;
    };

    if (levelSelect && programmeSelect) {
      levelSelect.addEventListener('change', () => {
        const list = programmesMap[levelSelect.value] || [];
        populateSelect(programmeSelect, list, i18n.selectOption || 'Select an option');
        setFieldError(programmeSelect, '');
      });
    }

    if (countrySelect && citySelect) {
      countrySelect.addEventListener('change', () => {
        const list = citiesMap[countrySelect.value] || [];
        populateSelect(citySelect, list, i18n.selectOption || 'Select an option');
        setFieldError(citySelect, '');
      });
    }

    const resetModalState = () => {
      if (!form) return;
      form.hidden = false;
      if (thankyou) thankyou.hidden = true;
      if (statusBox) {
        statusBox.hidden = true;
        statusBox.textContent = '';
      }
      form.reset();
      populateSelect(programmeSelect, [], i18n.selectOption || 'Select an option');
      populateSelect(citySelect, [], i18n.selectOption || 'Select an option');
      form.querySelectorAll('.form-field__control').forEach((el) => setFieldError(el, ''));
      const phoneInput = document.getElementById('enq-phone');
      if (phoneInput) phoneInput.value = '+91 ';
    };

    const openDialog = () => {
      resetModalState();
      if (typeof dialog.showModal === 'function') {
        dialog.showModal();
      } else {
        dialog.setAttribute('open', '');
      }
      const firstControl = document.getElementById('enq-enquiring-as');
      if (firstControl) firstControl.focus();
    };

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('.js-open-enquiry');
      if (trigger) {
        e.preventDefault();
        openDialog();
      }
    });

    dialog.querySelectorAll('[data-dialog-close]').forEach((btn) => {
      btn.addEventListener('click', () => dialog.close());
    });

    // Light dismiss fallback for browsers without <dialog closedby="any">
    if (!('closedBy' in HTMLDialogElement.prototype)) {
      let pressedOutside = false;
      const isOutside = (e) => {
        const rect = dialog.getBoundingClientRect();
        return e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom;
      };
      dialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e);
      });
      dialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e)) {
          dialog.close();
        }
      });
    }

    if (form) {
      const controls = Array.from(form.querySelectorAll('.form-field__control'));
      const touched = new WeakSet();

      controls.forEach((field) => {
        field.addEventListener('blur', () => {
          touched.add(field);
          validateField(field);
        });
        field.addEventListener('change', () => {
          touched.add(field);
          validateField(field);
        });
        field.addEventListener('input', () => {
          if (touched.has(field) || field.classList.contains('is-invalid')) {
            validateField(field);
          }
        });
      });

      let isSubmitting = false;

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSubmitting) return;

        let firstInvalid = null;
        controls.forEach((field) => {
          touched.add(field);
          const ok = validateField(field);
          if (!ok && !firstInvalid) {
            firstInvalid = field;
          }
        });

        if (firstInvalid) {
          firstInvalid.focus();
          return;
        }

        isSubmitting = true;
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = i18n.submitting || 'Submitting...';
        }
        if (statusBox) {
          statusBox.hidden = true;
          statusBox.textContent = '';
        }

        try {
          const formData = new FormData(form);
          formData.append('action', 'aberdeen_submit_enquiry');
          formData.append('nonce', config.nonce || '');

          const response = await fetch(config.ajaxUrl || '/wp-admin/admin-ajax.php', {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
          });

          const payload = await response.json();

          if (response.ok && payload && payload.success) {
            const titleEl = thankyou ? thankyou.querySelector('[data-thankyou-title]') : null;
            const msgEl = thankyou ? thankyou.querySelector('[data-thankyou-message]') : null;
            if (titleEl && payload.data && payload.data.title) {
              titleEl.textContent = payload.data.title;
            }
            if (msgEl && payload.data && payload.data.message) {
              msgEl.textContent = payload.data.message;
            }
            form.hidden = true;
            if (thankyou) thankyou.hidden = false;
          } else {
            const serverErrors = payload && payload.data && payload.data.errors ? payload.data.errors : null;
            let focusTarget = null;
            if (serverErrors) {
              Object.entries(serverErrors).forEach(([name, msg]) => {
                const field = form.elements[name];
                if (field) {
                  setFieldError(field, msg);
                  if (!focusTarget) focusTarget = field;
                }
              });
            }
            if (statusBox) {
              statusBox.textContent = (payload && payload.data && payload.data.message) || i18n.genericError || 'Please check the highlighted fields.';
              statusBox.hidden = false;
            }
            if (focusTarget) focusTarget.focus();
          }
        } catch (_err) {
          if (statusBox) {
            statusBox.textContent = i18n.networkError || 'Unable to submit right now. Please try again.';
            statusBox.hidden = false;
          }
        } finally {
          isSubmitting = false;
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = i18n.submit || 'Submit';
          }
        }
      });
    }
  };

  initMobileNav();
  initHeroSlider();
  initVideoFacade();
  initEnquiryModal();
})();
