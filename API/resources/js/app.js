import './bootstrap';

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function escapeHtml(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function extractApiError(data, fallback) {
  if (data && typeof data === 'object') {
    if (data.errors && typeof data.errors === 'object') {
      const firstGroup = Object.values(data.errors).flat();
      if (firstGroup.length > 0 && typeof firstGroup[0] === 'string') {
        return firstGroup[0];
      }
    }
    if (typeof data.message === 'string' && data.message.trim() !== '') {
      return data.message;
    }
  }
  return fallback;
}

function initMobileDrawer() {
  const toggle = document.querySelector('[data-mobile-menu-toggle]');
  const closeBtn = document.querySelector('[data-mobile-menu-close]');
  const drawer = document.querySelector('[data-mobile-menu-drawer]');
  const backdrop = document.querySelector('[data-mobile-menu-backdrop]');
  if (!toggle || !drawer) return;

  const openIcon = toggle.querySelector('[data-menu-icon-open]');
  const closeIcon = toggle.querySelector('[data-menu-icon-close]');
  let isOpen = false;

  const setOpen = (nextOpen) => {
    isOpen = nextOpen;
    drawer.classList.toggle('translate-x-full', !nextOpen);
    drawer.classList.toggle('translate-x-0', nextOpen);

    if (backdrop) {
      backdrop.classList.toggle('opacity-0', !nextOpen);
      backdrop.classList.toggle('pointer-events-none', !nextOpen);
      backdrop.classList.toggle('opacity-100', nextOpen);
    }

    document.body.classList.toggle('overflow-hidden', nextOpen);
    toggle.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
    toggle.setAttribute('aria-label', nextOpen ? 'Close navigation menu' : 'Open navigation menu');
    openIcon?.classList.toggle('hidden', nextOpen);
    closeIcon?.classList.toggle('hidden', !nextOpen);
  };

  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    setOpen(!isOpen);
  });

  closeBtn?.addEventListener('click', () => setOpen(false));
  backdrop?.addEventListener('click', () => setOpen(false));

  drawer.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen) {
      setOpen(false);
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024 && isOpen) {
      setOpen(false);
    }
  });
}

function initCategoryNavigation() {
  const nav = document.querySelector('[data-category-nav]');
  if (!nav) return;

  const MAX_VISIBLE = 7;
  const items = Array.from(nav.querySelectorAll('[data-category-item]'));
  const measureItems = Array.from(nav.querySelectorAll('[data-category-measure]'));
  const moreWrapper = nav.querySelector('[data-more-wrapper]');
  const moreMeasure = nav.querySelector('[data-more-measure]');
  const moreListItems = Array.from(nav.querySelectorAll('[data-more-item]'));

  const closeAll = () => {
    nav.querySelectorAll('[data-dropdown-panel]').forEach((panel) => panel.classList.add('hidden'));
    nav.querySelectorAll('[data-dropdown-trigger]').forEach((btn) => btn.setAttribute('aria-expanded', 'false'));
    nav.querySelectorAll('[data-dropdown-chevron]').forEach((svg) => svg.classList.remove('rotate-180'));
  };

  const updateVisibleCount = () => {
    const moreWidth = moreMeasure ? moreMeasure.getBoundingClientRect().width : 0;
    const gap = Number.parseFloat(window.getComputedStyle(nav).columnGap) || 0;
    const maximum = Math.min(MAX_VISIBLE, items.length);

    let count = 0;
    let usedWidth = 0;

    for (let i = 0; i < maximum; i += 1) {
      const catWidth = measureItems[i]?.getBoundingClientRect().width ?? 0;
      const nextUsed = usedWidth + (count > 0 ? gap : 0) + catWidth;
      const hasMore = i < items.length - 1;
      const requiredWidth = nextUsed + (hasMore ? gap + moreWidth : 0);

      if (requiredWidth > nav.clientWidth) break;
      count += 1;
      usedWidth = nextUsed;
    }

    items.forEach((el, idx) => {
      el.classList.toggle('hidden', idx >= count);
    });

    if (moreWrapper) {
      const hasOverflow = count < items.length;
      moreWrapper.classList.toggle('hidden', !hasOverflow);
      moreListItems.forEach((el, idx) => {
        el.classList.toggle('hidden', idx < count);
      });
    }

    nav.classList.remove('overflow-hidden');
    nav.classList.add('overflow-visible');
  };

  if (typeof ResizeObserver !== 'undefined') {
    const observer = new ResizeObserver(updateVisibleCount);
    observer.observe(nav);
  }
  window.addEventListener('resize', updateVisibleCount);
  updateVisibleCount();

  nav.querySelectorAll('[data-dropdown-trigger]').forEach((btn) => {
    btn.addEventListener('click', (event) => {
      event.stopPropagation();
      const scope = btn.closest('[data-dropdown-scope]');
      const panel = scope?.querySelector(':scope > [data-dropdown-panel]');
      const chevron = btn.querySelector('[data-dropdown-chevron]');
      const isCurrentlyOpen = panel && !panel.classList.contains('hidden');

      if (!btn.closest('[data-more-item]')) {
        closeAll();
      } else {
        // Inside "More": close sibling subcategory panels only
        scope?.parentElement?.querySelectorAll(':scope > [data-more-item] > [data-dropdown-panel]').forEach((p) => {
          if (p !== panel) p.classList.add('hidden');
        });
        scope?.parentElement?.querySelectorAll(':scope > [data-more-item] > [data-dropdown-trigger]').forEach((b) => {
          if (b !== btn) b.setAttribute('aria-expanded', 'false');
        });
      }

      if (panel && !isCurrentlyOpen) {
        panel.classList.remove('hidden');
        btn.setAttribute('aria-expanded', 'true');
        chevron?.classList.add('rotate-180');
      } else if (panel) {
        panel.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        chevron?.classList.remove('rotate-180');
      }
    });
  });

  document.addEventListener('pointerdown', (event) => {
    if (!event.target.closest('[data-category-nav]')) {
      closeAll();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeAll();
    }
  });
}

function initServiceSearchInputs() {
  let serviceNames = [];
  const dataEl = document.getElementById('blinzone-service-names');
  if (dataEl) {
    try {
      const parsed = JSON.parse(dataEl.textContent || '[]');
      if (Array.isArray(parsed)) serviceNames = parsed;
    } catch {
      serviceNames = [];
    }
  }

  document.querySelectorAll('[data-service-search]').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="search"]');
    const list = wrapper.querySelector('[data-search-suggestions]');
    if (!input || !list) return;

    let activeIndex = -1;
    let currentSuggestions = [];

    const closeSuggestions = () => {
      list.classList.add('hidden');
      list.innerHTML = '';
      input.setAttribute('aria-expanded', 'false');
      input.removeAttribute('aria-activedescendant');
      activeIndex = -1;
    };

    const renderSuggestions = () => {
      const normalized = input.value.trim().toLocaleLowerCase();
      if (!normalized || serviceNames.length === 0) {
        closeSuggestions();
        return;
      }

      currentSuggestions = serviceNames
        .filter((name) => name.toLocaleLowerCase().includes(normalized))
        .sort(
          (a, b) =>
            Number(!a.toLocaleLowerCase().startsWith(normalized)) -
            Number(!b.toLocaleLowerCase().startsWith(normalized))
        )
        .slice(0, 6);

      if (currentSuggestions.length === 0) {
        closeSuggestions();
        return;
      }

      const listId = list.id || 'service-search-suggestions';
      list.innerHTML = currentSuggestions
        .map((name, idx) => {
          const isSelected = activeIndex === idx;
          const itemClass = isSelected
            ? 'block px-4 py-2.5 text-sm text-blue-800 bg-blue-50 transition'
            : 'block px-4 py-2.5 text-sm text-zinc-800 hover:bg-zinc-50 transition';
          return `<li id="${listId}-option-${idx}" role="option" aria-selected="${isSelected}" data-suggestion-idx="${idx}">
            <a href="/search?q=${encodeURIComponent(name)}" class="${itemClass}">${escapeHtml(name)}</a>
          </li>`;
        })
        .join('');

      list.classList.remove('hidden');
      input.setAttribute('aria-expanded', 'true');
      if (activeIndex >= 0) {
        input.setAttribute('aria-activedescendant', `${listId}-option-${activeIndex}`);
      } else {
        input.removeAttribute('aria-activedescendant');
      }
    };

    input.addEventListener('input', () => {
      activeIndex = -1;
      renderSuggestions();
    });

    input.addEventListener('focus', () => {
      renderSuggestions();
    });

    input.addEventListener('blur', () => {
      window.setTimeout(closeSuggestions, 150);
    });

    input.addEventListener('keydown', (event) => {
      if (list.classList.contains('hidden')) {
        if (event.key === 'Escape') closeSuggestions();
        return;
      }

      if (event.key === 'ArrowDown') {
        event.preventDefault();
        activeIndex = (activeIndex + 1) % currentSuggestions.length;
        renderSuggestions();
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        activeIndex = (activeIndex <= 0 ? currentSuggestions.length : activeIndex) - 1;
        renderSuggestions();
      } else if (event.key === 'Escape') {
        closeSuggestions();
      } else if (event.key === 'Enter' && activeIndex >= 0 && currentSuggestions[activeIndex]) {
        event.preventDefault();
        window.location.href = `/search?q=${encodeURIComponent(currentSuggestions[activeIndex])}`;
      }
    });
  });
}

function initRotatingServiceNames() {
  document.querySelectorAll('[data-rotating-names]').forEach((container) => {
    const label = container.querySelector('[data-rotating-label]');
    let items = [];
    try {
      items = JSON.parse(container.getAttribute('data-items') || '[]');
    } catch {
      items = [];
    }

    if (!label || !Array.isArray(items) || items.length < 2) return;

    let activeIndex = 0;
    window.setInterval(() => {
      label.classList.remove('translate-y-0', 'opacity-100');
      label.classList.add('-translate-y-2', 'opacity-0');

      window.setTimeout(() => {
        activeIndex = (activeIndex + 1) % items.length;
        label.textContent = items[activeIndex];
        label.classList.remove('-translate-y-2', 'opacity-0');
        label.classList.add('translate-y-0', 'opacity-100');
      }, 250);
    }, 3000);
  });
}

function initHeroCarousel() {
  document.querySelectorAll('[data-hero-carousel]').forEach((root) => {
    const track = root.querySelector('[data-hero-track]');
    const slides = Array.from(root.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(root.querySelectorAll('[data-hero-dot]'));
    const prevBtn = root.querySelector('[data-hero-prev]');
    const nextBtn = root.querySelector('[data-hero-next]');
    const caption = root.querySelector('[data-hero-caption]');

    if (!track || slides.length < 2) return;

    let currentIndex = 0;
    let timerId = null;

    const goTo = (index) => {
      currentIndex = (index + slides.length) % slides.length;
      track.style.transform = `translateX(-${currentIndex * 100}%)`;

      dots.forEach((dot, idx) => {
        const isActive = idx === currentIndex;
        dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
        dot.classList.toggle('bg-[lab(10_7.05_-29.47)]', isActive);
        dot.classList.toggle('text-white', isActive);
        dot.classList.toggle('text-white/90', !isActive);
        dot.classList.toggle('hover:bg-white/15', !isActive);
      });

      const activeDot = dots[currentIndex];
      if (activeDot && caption) {
        caption.textContent = activeDot.getAttribute('data-slide-tag') || '';
      }
    };

    const startAuto = () => {
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      if (document.visibilityState === 'hidden') return;
      stopAuto();
      timerId = window.setInterval(() => goTo(currentIndex + 1), 4500);
    };

    const stopAuto = () => {
      if (timerId !== null) {
        window.clearInterval(timerId);
        timerId = null;
      }
    };

    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'hidden') {
        stopAuto();
      } else {
        startAuto();
      }
    });

    prevBtn?.addEventListener('click', () => {
      goTo(currentIndex - 1);
      startAuto();
    });

    nextBtn?.addEventListener('click', () => {
      goTo(currentIndex + 1);
      startAuto();
    });

    dots.forEach((dot, idx) => {
      dot.addEventListener('click', () => {
        goTo(idx);
        startAuto();
      });
    });

    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);
    root.addEventListener('focusin', stopAuto);
    root.addEventListener('focusout', startAuto);

    goTo(0);
    startAuto();
  });
}

function wireStateCitySelectors(form, errorBox) {
  const stateSelect = form.querySelector('select[name="state_id"]');
  const citySelect = form.querySelector('select[name="city_id"]');
  if (!stateSelect || !citySelect) return;

  const setError = (msg) => {
    if (!errorBox) return;
    if (!msg) {
      errorBox.classList.add('hidden');
      errorBox.textContent = '';
    } else {
      errorBox.classList.remove('hidden');
      errorBox.textContent = msg;
    }
  };

  fetch('/web/states')
    .then(async (res) => {
      const data = await res.json();
      if (!res.ok || data.success !== true || !Array.isArray(data.data)) {
        throw new Error(extractApiError(data, 'Could not load states.'));
      }
      stateSelect.innerHTML = '<option value="">Select state / UT</option>' +
        data.data.map((st) => `<option value="${st.id}">${escapeHtml(st.name)}</option>`).join('');
      stateSelect.disabled = data.data.length === 0;
    })
    .catch((err) => {
      stateSelect.innerHTML = '<option value="">Select state / UT</option>';
      setError(err instanceof Error ? err.message : 'Could not load states.');
    });

  stateSelect.addEventListener('change', () => {
    const stateId = stateSelect.value;
    setError('');
    citySelect.disabled = true;

    if (!stateId) {
      citySelect.innerHTML = '<option value="">Choose a state first</option>';
      return;
    }

    citySelect.innerHTML = '<option value="">Loading cities...</option>';
    fetch(`/web/cities/${encodeURIComponent(stateId)}`)
      .then(async (res) => {
        const data = await res.json();
        if (!res.ok || data.success !== true || !Array.isArray(data.data)) {
          throw new Error(extractApiError(data, 'Could not load cities.'));
        }
        citySelect.innerHTML = '<option value="">Select city</option>' +
          data.data.map((city) => `<option value="${city.id}">${escapeHtml(city.name)}</option>`).join('');
        citySelect.disabled = data.data.length === 0;
      })
      .catch((err) => {
        citySelect.innerHTML = '<option value="">Select city</option>';
        setError(err instanceof Error ? err.message : 'Could not load cities.');
      });
  });
}

function initConsultationForms() {
  document.querySelectorAll('[data-consultation-form]').forEach((form) => {
    const locationError = form.querySelector('[data-location-error]');
    const feedback = form.querySelector('[data-form-feedback]');
    const submitBtn = form.querySelector('button[type="submit"]');
    const captchaLabel = form.querySelector('[data-captcha-label]');
    const captchaInput = form.querySelector('input[name="captcha"]');
    const dialog = document.getElementById('enquiry-success-dialog');
    const dialogOk = dialog?.querySelector('[data-dialog-ok]');

    let left = Math.floor(Math.random() * 9) + 1;
    let right = Math.floor(Math.random() * 9) + 1;
    if (captchaLabel) {
      captchaLabel.textContent = `${left} + ${right}`;
    }

    if (captchaInput) {
      captchaInput.addEventListener('input', () => {
        captchaInput.value = captchaInput.value.replace(/\D/g, '').slice(0, 2);
      });
    }

    wireStateCitySelectors(form, locationError);

    if (dialogOk) {
      dialogOk.addEventListener('click', () => {
        window.location.href = '/thank-you';
      });
    }

    form.addEventListener('submit', async (event) => {
      event.preventDefault();

      const showFeedback = (message, isError) => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.className = isError
          ? 'mt-3 rounded-lg px-3 py-2 text-sm bg-red-50 text-red-800'
          : 'mt-3 rounded-lg px-3 py-2 text-sm bg-emerald-50 text-emerald-800';
      };

      if (!captchaInput || Number(captchaInput.value) !== left + right) {
        showFeedback('Please enter the correct numeric captcha answer.', true);
        return;
      }

      const fd = new FormData(form);
      const payload = {
        service_id: Number(fd.get('service_id') || 0),
        name: String(fd.get('name') || '').trim(),
        email: String(fd.get('email') || '').trim(),
        phone: String(fd.get('phone') || '').trim(),
        address: String(fd.get('address') || '').trim(),
        state_id: Number(fd.get('state_id') || 0),
        city_id: Number(fd.get('city_id') || 0),
        pincode: String(fd.get('pincode') || '').trim(),
        message: String(fd.get('message') || '').trim(),
      };

      if (feedback) {
        feedback.className = 'hidden';
        feedback.textContent = '';
      }

      const originalLabel = submitBtn?.textContent || 'Request project consultation';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting project enquiry...';
      }

      try {
        const res = await fetch('/web/enquiry', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || data.success !== true) {
          throw new Error(extractApiError(data, 'Could not submit your enquiry. Please try again.'));
        }
        if (dialog) {
          dialog.classList.remove('hidden');
        } else {
          window.location.href = '/thank-you';
        }
      } catch (err) {
        showFeedback(err instanceof Error ? err.message : 'Could not submit your enquiry. Please try again.', true);
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalLabel;
        }
      }
    });
  });
}

function initVendorRegistrationForms() {
  document.querySelectorAll('[data-vendor-form]').forEach((form) => {
    const locationError = form.querySelector('[data-location-error]');
    const formError = form.querySelector('[data-form-error]');
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn?.querySelector('[data-submit-label]');
    const btnArrow = submitBtn?.querySelector('[data-submit-arrow]');
    const dialog = document.getElementById('vendor-success-dialog');
    const dialogOk = dialog?.querySelector('[data-dialog-ok]');

    wireStateCitySelectors(form, locationError);

    if (dialogOk) {
      dialogOk.addEventListener('click', () => {
        window.location.href = '/thank-you';
      });
    }

    form.addEventListener('submit', async (event) => {
      event.preventDefault();

      const source = new FormData(form);
      const payload = new FormData();

      for (const [key, value] of source.entries()) {
        if (key === 'logo') {
          if (value instanceof File && value.size > 0) payload.append(key, value);
        } else if (typeof value === 'string') {
          payload.append(key, value.trim());
        }
      }

      if (formError) {
        formError.classList.add('hidden');
        formError.textContent = '';
      }

      if (submitBtn) submitBtn.disabled = true;
      if (btnText) btnText.textContent = 'Submitting registration...';
      if (btnArrow) btnArrow.classList.add('hidden');

      try {
        const res = await fetch('/web/vendor-registration', {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
          },
          body: payload,
        });
        const text = await res.text();
        let data = null;
        try {
          data = JSON.parse(text);
        } catch {
          data = null;
        }

        if (!res.ok || !data || data.status === false) {
          throw new Error(extractApiError(data, `Vendor registration could not be submitted (HTTP ${res.status}).`));
        }

        if (dialog) {
          dialog.classList.remove('hidden');
        } else {
          window.location.href = '/thank-you';
        }
      } catch (err) {
        if (formError) {
          formError.textContent = err instanceof Error ? err.message : 'Could not submit your registration. Please try again.';
          formError.classList.remove('hidden');
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (btnText) btnText.textContent = 'Register as an industrial partner';
        if (btnArrow) btnArrow.classList.remove('hidden');
      }
    });
  });
}

function initFaqToggleAll() {
  document.querySelectorAll('[data-faq-page]').forEach((root) => {
    const toggleBtn = root.querySelector('[data-faq-toggle-all]');
    const items = Array.from(root.querySelectorAll('details[data-faq-item]'));
    if (!toggleBtn || items.length === 0) return;

    toggleBtn.addEventListener('click', () => {
      const currentlyExpanded = toggleBtn.getAttribute('data-expanded') === 'true';
      const nextExpanded = !currentlyExpanded;

      items.forEach((item) => {
        item.open = nextExpanded;
      });

      toggleBtn.setAttribute('data-expanded', nextExpanded ? 'true' : 'false');
      toggleBtn.textContent = nextExpanded ? 'Collapse all' : 'Expand all';
    });
  });
}

function initWebMcpTools() {
  if (typeof document === 'undefined' || !document.modelContext || typeof document.modelContext.registerTool !== 'function') {
    return;
  }

  const controller = new AbortController();
  const signal = controller.signal;

  window.addEventListener('pagehide', () => controller.abort(), { once: true });

  const registerSafe = (definition) => {
    try {
      Promise.resolve(document.modelContext.registerTool(definition, { signal })).catch(() => {});
    } catch {
      // Ignore if host browser rejects duplicate or unsupported registrations
    }
  };

  registerSafe({
    name: 'find_industrial_services',
    description: 'Search Blinzone industrial services and factory categories across India and return Markdown results.',
    inputSchema: {
      type: 'object',
      properties: {
        query: {
          type: 'string',
          description: 'Industrial service keywords (e.g. PEB shed, steel fabrication, boiler, electrical, HVAC).',
        },
      },
      required: ['query'],
    },
    async execute(args) {
      const q = typeof args?.query === 'string' ? args.query.trim() : '';
      const res = await fetch(`/.well-known/search?q=${encodeURIComponent(q)}`, {
        headers: { Accept: 'text/markdown' },
      });
      const text = await res.text();
      return { content: [{ type: 'text', text }] };
    },
  });

  registerSafe({
    name: 'list_industrial_categories',
    description: 'List active industrial service names and categories currently available on Blinzone.',
    inputSchema: {
      type: 'object',
      properties: {},
    },
    async execute() {
      const res = await fetch('/.well-known/search?q=', {
        headers: { Accept: 'text/markdown' },
      });
      const text = await res.text();
      return { content: [{ type: 'text', text }] };
    },
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initMobileDrawer();
  initCategoryNavigation();
  initServiceSearchInputs();
  initHeroCarousel();
  initRotatingServiceNames();
  initConsultationForms();
  initVendorRegistrationForms();
  initFaqToggleAll();
  initWebMcpTools();
});
