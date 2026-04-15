document.documentElement.classList.add('mirrorcraft-ready');

const siteHeader = document.querySelector('.site-header');
const navToggle = document.querySelector('[data-nav-toggle]');
const siteNav = document.querySelector('[data-nav]');
const inquiryModal = document.querySelector('[data-inquiry-modal]');
const backToTopButton = document.querySelector('[data-back-to-top]');

const findDirectChild = (parent, selector) => Array.from(parent.children).find((child) => child.matches(selector));
const navSubmenuItems = siteNav ? Array.from(siteNav.querySelectorAll('.menu-item-has-children')) : [];
const closeAllSubmenus = () => {
  navSubmenuItems.forEach((item) => {
    item.classList.remove('is-open');
    const toggle = item.querySelector('.submenu-toggle');
    const submenu = findDirectChild(item, '.sub-menu');

    if (toggle) {
      toggle.setAttribute('aria-expanded', 'false');
    }

    if (submenu) {
      submenu.setAttribute('aria-hidden', 'true');
    }
  });
};

navSubmenuItems.forEach((item, index) => {
  const link = findDirectChild(item, 'a');
  const submenu = findDirectChild(item, '.sub-menu');

  if (!link || !submenu) {
    return;
  }

  item.classList.add('has-js-submenu');
  const submenuId = submenu.id || `mirrorcraft-submenu-${index + 1}`;
  submenu.id = submenuId;
  submenu.setAttribute('aria-hidden', 'true');

  let toggle = findDirectChild(item, '.submenu-toggle');

  if (!toggle) {
    toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'submenu-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-controls', submenuId);
    toggle.setAttribute('aria-label', `Toggle submenu for ${link.textContent.trim()}`);
    toggle.innerHTML = '<span aria-hidden="true">+</span>';
    item.insertBefore(toggle, submenu);
  }

  toggle.addEventListener('click', (event) => {
    event.preventDefault();
    event.stopPropagation();
    const isOpen = item.classList.contains('is-open');

    closeAllSubmenus();

    if (!isOpen) {
      item.classList.add('is-open');
      toggle.setAttribute('aria-expanded', 'true');
      submenu.setAttribute('aria-hidden', 'false');
    }
  });
});

if (siteHeader) {
  const syncHeaderState = () => {
    siteHeader.classList.toggle('is-scrolled', window.scrollY > 12);
  };

  syncHeaderState();
  document.addEventListener('scroll', syncHeaderState, { passive: true });
}

if (navToggle && siteNav) {
  const mobileBreakpoint = window.matchMedia('(max-width: 980px)');

  const setNavState = (isOpen) => {
    navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    siteNav.classList.toggle('is-open', isOpen);
  };

  const closeNav = () => {
    setNavState(false);
    closeAllSubmenus();
  };

  navToggle.addEventListener('click', () => {
    const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
    setNavState(!isOpen);
  });

  siteNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeNav);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeNav();
      navToggle.focus();
    }
  });

  const handleBreakpointChange = (event) => {
    if (!event.matches) {
      closeNav();
    } else {
      closeAllSubmenus();
    }
  };

  if (typeof mobileBreakpoint.addEventListener === 'function') {
    mobileBreakpoint.addEventListener('change', handleBreakpointChange);
  } else if (typeof mobileBreakpoint.addListener === 'function') {
    mobileBreakpoint.addListener(handleBreakpointChange);
  }
}

document.addEventListener('click', (event) => {
  if (!siteNav || siteNav.contains(event.target)) {
    return;
  }

  closeAllSubmenus();
});

if (inquiryModal) {
  const normalizePath = (path) => {
    if (!path) {
      return '/';
    }

    const normalized = path.replace(/\/+$/, '');

    return normalized || '/';
  };

  const modalDialog = inquiryModal.querySelector('.inquiry-modal__dialog');
  const modalFirstField = inquiryModal.querySelector('input[name="contact_name"]');
  const modalCloseControls = inquiryModal.querySelectorAll('[data-inquiry-modal-close]');
  const contactPath = normalizePath(inquiryModal.dataset.contactPath || '/contact');
  let lastFocusedTrigger = null;

  const openInquiryModal = () => {
    inquiryModal.classList.add('is-open');
    inquiryModal.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('no-scroll');
    document.body.classList.add('no-scroll');

    if (modalFirstField) {
      window.setTimeout(() => {
        modalFirstField.focus();
      }, 40);
    }
  };

  const closeInquiryModal = () => {
    inquiryModal.classList.remove('is-open');
    inquiryModal.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('no-scroll');
    document.body.classList.remove('no-scroll');

    if (window.location.hash === '#inquiry-modal' && window.history && typeof window.history.replaceState === 'function') {
      window.history.replaceState(null, '', `${window.location.pathname}${window.location.search}`);
    }

    if (lastFocusedTrigger && typeof lastFocusedTrigger.focus === 'function') {
      lastFocusedTrigger.focus();
    }
  };

  const isInquiryTrigger = (link) => {
    const href = link.getAttribute('href');

    if (!href) {
      return false;
    }

    if (!link.classList.contains('button') && !link.classList.contains('header-cta')) {
      return false;
    }

    try {
      const targetUrl = new URL(link.href, window.location.href);

      if (targetUrl.origin !== window.location.origin) {
        return false;
      }

      const targetPath = normalizePath(targetUrl.pathname);

      return targetPath === contactPath || targetUrl.hash === '#contact-form';
    } catch (error) {
      return href === '#contact-form';
    }
  };

  const modalTriggers = Array.from(document.querySelectorAll('a[href]')).filter(isInquiryTrigger);

  modalTriggers.forEach((trigger) => {
    trigger.addEventListener('click', (event) => {
      event.preventDefault();
      lastFocusedTrigger = trigger;
      openInquiryModal();
    });
  });

  modalCloseControls.forEach((control) => {
    control.addEventListener('click', () => {
      closeInquiryModal();
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && inquiryModal.classList.contains('is-open')) {
      closeInquiryModal();
    }
  });

  if (modalDialog) {
    modalDialog.addEventListener('click', (event) => {
      event.stopPropagation();
    });
  }

  if (window.location.hash === '#inquiry-modal' || inquiryModal.classList.contains('has-state')) {
    openInquiryModal();
  }
}

document.querySelectorAll('[data-contact-form]').forEach((form) => {
  const submitButton = form.querySelector('.contact-form-submit');
  const submitLabel = submitButton ? submitButton.querySelector('[data-submit-label]') : null;

  if (!submitButton || !submitLabel) {
    return;
  }

  form.addEventListener('submit', () => {
    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
      return;
    }

    submitButton.disabled = true;
    submitButton.setAttribute('aria-disabled', 'true');
    submitLabel.textContent = submitLabel.dataset.submittingLabel || submitLabel.textContent;
  });
});

document.querySelectorAll('[data-file-picker]').forEach((picker) => {
  const input = picker.querySelector('[data-file-input]');
  const name = picker.querySelector('[data-file-name]');

  if (!input || !name) {
    return;
  }

  const emptyLabel = input.dataset.emptyLabel || 'No file selected';

  const syncFileLabel = () => {
    if (input.files && input.files.length > 0) {
      name.textContent = input.files[0].name;
    } else {
      name.textContent = emptyLabel;
    }
  };

  input.addEventListener('change', syncFileLabel);
  syncFileLabel();
});

if (backToTopButton) {
  const syncBackToTopState = () => {
    backToTopButton.classList.toggle('is-visible', window.scrollY > 320);
  };

  backToTopButton.addEventListener('click', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.scrollTo({
      top: 0,
      behavior: prefersReducedMotion ? 'auto' : 'smooth',
    });
  });

  syncBackToTopState();
  document.addEventListener('scroll', syncBackToTopState, { passive: true });
}
