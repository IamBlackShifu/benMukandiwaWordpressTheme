/**
 * Accessible navigation drawer and submenu controls.
 */
(() => {
	const drawer = document.querySelector('[data-navigation-drawer]');
	const openButton = document.querySelector('[data-menu-open]');
	const closeButtons = document.querySelectorAll('[data-menu-close]');
	let previousFocus = null;

	if (!drawer || !openButton) return;

	const focusable = () => [...drawer.querySelectorAll('a[href], button:not([disabled])')].filter((element) => !element.hidden && element.offsetParent !== null);
	const close = () => {
		drawer.hidden = true;
		document.body.classList.remove('is-menu-open');
		openButton.setAttribute('aria-expanded', 'false');
		openButton.setAttribute('aria-label', window.bmThemeL10n?.menuOpen || 'Open menu');
		previousFocus?.focus();
	};
	const open = () => {
		previousFocus = document.activeElement;
		drawer.hidden = false;
		document.body.classList.add('is-menu-open');
		openButton.setAttribute('aria-expanded', 'true');
		openButton.setAttribute('aria-label', window.bmThemeL10n?.menuClose || 'Close menu');
		focusable()[0]?.focus();
	};

	openButton.addEventListener('click', open);
	closeButtons.forEach((button) => button.addEventListener('click', close));
	drawer.querySelectorAll('a').forEach((link) => link.addEventListener('click', close));
	drawer.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			close();
			return;
		}
		if (event.key !== 'Tab') return;
		const elements = focusable();
		if (!elements.length) return;
		const first = elements[0];
		const last = elements[elements.length - 1];
		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	});

	document.querySelectorAll('.submenu-toggle').forEach((button) => {
		button.addEventListener('click', () => {
			const expanded = button.getAttribute('aria-expanded') === 'true';
			button.setAttribute('aria-expanded', String(!expanded));
			button.parentElement?.classList.toggle('is-submenu-open', !expanded);
			const symbol = button.querySelector('[aria-hidden="true"]');
			if (symbol) symbol.textContent = expanded ? '+' : '−';
		});
	});
})();
