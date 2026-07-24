(() => {
  const drawer = document.querySelector('[data-drawer]');
  const openButton = document.querySelector('[data-menu-open]');
  const closeButtons = document.querySelectorAll('[data-menu-close]');
  let previousFocus;

  const focusable = () => [...drawer.querySelectorAll('a[href], button:not([disabled])')].filter((item) => item.offsetParent !== null);
  const closeMenu = () => {
    drawer.hidden = true;
    document.body.classList.remove('is-locked');
    openButton.setAttribute('aria-expanded', 'false');
    previousFocus?.focus();
  };
  const openMenu = () => {
    previousFocus = document.activeElement;
    drawer.hidden = false;
    document.body.classList.add('is-locked');
    openButton.setAttribute('aria-expanded', 'true');
    focusable()[0]?.focus();
  };
  openButton?.addEventListener('click', openMenu);
  closeButtons.forEach((button) => button.addEventListener('click', closeMenu));
  drawer?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
  drawer?.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
    if (event.key !== 'Tab') return;
    const items = focusable(); const first = items[0]; const last = items.at(-1);
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  });

  document.querySelectorAll('[data-tabs]').forEach((tabs) => {
    const tabButtons = [...tabs.querySelectorAll('[role="tab"]')];
    const selectTab = (selected) => {
      tabButtons.forEach((tab) => {
        const active = tab === selected;
        tab.setAttribute('aria-selected', String(active)); tab.tabIndex = active ? 0 : -1;
        document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
      });
    };
    tabButtons.forEach((tab, index) => {
      tab.addEventListener('click', () => selectTab(tab));
      tab.addEventListener('keydown', (event) => {
        let next = index;
        if (event.key === 'ArrowRight') next = (index + 1) % tabButtons.length;
        else if (event.key === 'ArrowLeft') next = (index - 1 + tabButtons.length) % tabButtons.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabButtons.length - 1;
        else return;
        event.preventDefault(); selectTab(tabButtons[next]); tabButtons[next].focus();
      });
    });
  });

  document.querySelectorAll('.accordion button').forEach((button) => {
    button.addEventListener('click', () => {
      const panel = document.getElementById(button.getAttribute('aria-controls'));
      const expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!expanded)); panel.hidden = expanded;
      button.querySelector('span').textContent = expanded ? '+' : '−';
    });
  });

  document.querySelector('[data-preview-form]')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const status = event.currentTarget.querySelector('[data-form-status]');
    if (event.currentTarget.reportValidity()) { status.hidden = false; status.focus?.(); }
  });
})();
