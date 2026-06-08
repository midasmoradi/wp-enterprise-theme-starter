/**
 * WP Enterprise Theme Starter — Main JavaScript
 *
 * @package WPEnterpriseTheme
 */

(function () {
	'use strict';

	if (typeof wpeTheme === 'undefined') {
		return;
	}

	/**
	 * Mobile navigation toggle.
	 */
	function initMobileNav() {
		const toggle = document.querySelector('.wpe-nav-toggle');
		const nav = document.querySelector('.wpe-nav');

		if (!toggle || !nav) {
			return;
		}

		toggle.addEventListener('click', function () {
			const isOpen = nav.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		});

		document.addEventListener('click', function (event) {
			if (!nav.contains(event.target) && !toggle.contains(event.target)) {
				nav.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/**
	 * Newsletter AJAX form handler.
	 */
	function initNewsletterForm() {
		const form = document.querySelector('.wpe-newsletter__form');

		if (!form) {
			return;
		}

		const messageEl = form.parentElement.querySelector('.wpe-newsletter__message');
		const submitBtn = form.querySelector('[type="submit"]');

		form.addEventListener('submit', async function (event) {
			event.preventDefault();

			const emailInput = form.querySelector('[name="email"]');
			const email = emailInput ? emailInput.value.trim() : '';

			if (!email) {
				showMessage(messageEl, wpeTheme.i18n.error, 'error');
				return;
			}

			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = wpeTheme.i18n.loading;
			}

			try {
				const body = new FormData();
				body.append('action', wpeTheme.actions.newsletter);
				body.append('nonce', wpeTheme.nonce);
				body.append('email', email);

				const response = await fetch(wpeTheme.ajaxUrl, {
					method: 'POST',
					body: body,
					credentials: 'same-origin',
				});

				const data = await response.json();

				if (data.success) {
					showMessage(messageEl, data.data.message, 'success');
					form.reset();
				} else {
					const errorMsg = data.data && data.data.message
						? data.data.message
						: wpeTheme.i18n.error;
					showMessage(messageEl, errorMsg, 'error');
				}
			} catch {
				showMessage(messageEl, wpeTheme.i18n.error, 'error');
			} finally {
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.textContent = submitBtn.dataset.label || 'Subscribe';
				}
			}
		});
	}

	/**
	 * Display form feedback message.
	 *
	 * @param {HTMLElement|null} el      Message element.
	 * @param {string}           message Message text.
	 * @param {string}           type    Message type (success|error).
	 */
	function showMessage(el, message, type) {
		if (!el) {
			return;
		}

		el.textContent = message;
		el.className = 'wpe-newsletter__message is-' + type;
		el.setAttribute('role', 'alert');
	}

	/**
	 * Load portfolio items via REST API (demonstrates API layer).
	 */
	function initPortfolioLoader() {
		const container = document.querySelector('[data-wpe-portfolio]');

		if (!container || !wpeTheme.restUrl) {
			return;
		}

		const perPage = container.dataset.perPage || '6';

		fetch(wpeTheme.restUrl + 'portfolio?per_page=' + perPage, {
			credentials: 'same-origin',
		})
			.then(function (response) {
				if (!response.ok) {
					throw new Error('Network error');
				}
				return response.json();
			})
			.then(function (items) {
				if (!Array.isArray(items) || items.length === 0) {
					return;
				}

				container.innerHTML = items.map(renderPortfolioCard).join('');
			})
			.catch(function () {
				/* Silently fail — static fallback content remains */
			});
	}

	/**
	 * Render a portfolio card from REST data.
	 *
	 * @param {Object} item Portfolio item.
	 * @return {string} HTML string.
	 */
	function renderPortfolioCard(item) {
		const category = item.categories && item.categories[0]
			? item.categories[0].name
			: '';
		const image = item.thumbnail && item.thumbnail.url
			? '<div class="wpe-portfolio-card__image"><img src="' + escapeHtml(item.thumbnail.url) + '" alt="' + escapeHtml(item.thumbnail.alt || item.title) + '" loading="lazy" /></div>'
			: '';
		const excerpt = item.excerpt
			? '<p class="wpe-portfolio-card__excerpt">' + escapeHtml(stripTags(item.excerpt)) + '</p>'
			: '';

		return (
			'<article class="wpe-portfolio-card">' +
				image +
				'<div class="wpe-portfolio-card__body">' +
					(category ? '<div class="wpe-portfolio-card__category">' + escapeHtml(category) + '</div>' : '') +
					'<h3 class="wpe-portfolio-card__title"><a href="' + escapeHtml(item.permalink) + '">' + escapeHtml(item.title) + '</a></h3>' +
					excerpt +
				'</div>' +
			'</article>'
		);
	}

	/**
	 * Strip HTML tags from string.
	 *
	 * @param {string} html HTML string.
	 * @return {string}
	 */
	function stripTags(html) {
		const tmp = document.createElement('div');
		tmp.innerHTML = html;
		return tmp.textContent || tmp.innerText || '';
	}

	/**
	 * Escape HTML entities.
	 *
	 * @param {string} str Input string.
	 * @return {string}
	 */
	function escapeHtml(str) {
		const div = document.createElement('div');
		div.appendChild(document.createTextNode(str));
		return div.innerHTML;
	}

	/**
	 * Highlight active nav link.
	 */
	function initActiveNav() {
		const currentPath = window.location.pathname;
		const links = document.querySelectorAll('.wpe-nav__link');

		links.forEach(function (link) {
			const href = link.getAttribute('href');

			if (href && currentPath === new URL(href, window.location.origin).pathname) {
				link.classList.add('is-active');
			}
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initMobileNav();
		initNewsletterForm();
		initPortfolioLoader();
		initActiveNav();
	});
})();
