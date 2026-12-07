/**
 * Sovereignty Call theme behaviour: mobile menu, share, password visibility,
 * billing-cycle toggle and plan preselection for the paywall plugin's checkout.
 */
(function () {
	'use strict';

	/* Mobile navigation */
	var toggle = document.querySelector('.sp-nav-toggle');
	var panel = document.getElementById('sp-mobile-nav');
	if (toggle && panel) {
		var setOpen = function (open) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			toggle.setAttribute('aria-label', toggle.getAttribute(open ? 'data-label-close' : 'data-label-open'));
			panel.hidden = !open;
		};
		toggle.addEventListener('click', function () {
			setOpen(toggle.getAttribute('aria-expanded') !== 'true');
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
				setOpen(false);
				toggle.focus();
			}
		});
		panel.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				setOpen(false);
			}
		});
	}

	/* My Account menu (signed-in readers): opens on click, closes on Escape or a click elsewhere */
	document.querySelectorAll('[data-sp-account]').forEach(function (wrap) {
		var btn = wrap.querySelector('.sp-account__toggle');
		var menu = wrap.querySelector('.sp-account__menu');
		if (!btn || !menu) {
			return;
		}
		var items = function () {
			return Array.prototype.slice.call(menu.querySelectorAll('a'));
		};
		var setOpen = function (open, focusFirst) {
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
			menu.hidden = !open;
			if (open && focusFirst && items()[0]) {
				items()[0].focus();
			}
		};
		btn.addEventListener('click', function () {
			setOpen(btn.getAttribute('aria-expanded') !== 'true', false);
		});
		btn.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowDown') {
				e.preventDefault();
				setOpen(true, true);
			}
		});
		menu.addEventListener('keydown', function (e) {
			var list = items();
			var i = list.indexOf(document.activeElement);
			if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
				e.preventDefault();
				var next = e.key === 'ArrowDown' ? (i + 1) % list.length : (i - 1 + list.length) % list.length;
				list[next].focus();
			}
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
				setOpen(false);
				btn.focus();
			}
		});
		document.addEventListener('click', function (e) {
			if (!wrap.contains(e.target)) {
				setOpen(false);
			}
		});
		wrap.addEventListener('focusout', function (e) {
			if (e.relatedTarget && !wrap.contains(e.relatedTarget)) {
				setOpen(false);
			}
		});
	});

	/* Share: native share sheet where available, otherwise copy the link */
	document.querySelectorAll('[data-sp-share]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-url');
			var title = btn.getAttribute('data-title');
			if (navigator.share) {
				navigator.share({ title: title, url: url }).catch(function () {});
				return;
			}
			if (navigator.clipboard) {
				navigator.clipboard.writeText(url).then(function () {
					var original = btn.getAttribute('aria-label');
					var copied = btn.getAttribute('data-copied') || 'Link copied';
					btn.setAttribute('aria-label', copied);
					btn.setAttribute('title', copied);
					setTimeout(function () {
						btn.setAttribute('aria-label', original);
						btn.removeAttribute('title');
					}, 2000);
				});
			}
		});
	});

	/* Small confirmation message, announced to screen readers */
	var toastTimer = null;
	var toast = function (message) {
		var el = document.querySelector('.sp-toast');
		if (!el) {
			el = document.createElement('div');
			el.className = 'sp-toast';
			el.setAttribute('role', 'status');
			el.setAttribute('aria-live', 'polite');
			document.body.appendChild(el);
		}
		el.textContent = message;
		el.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () { el.classList.remove('is-visible'); }, 4000);
	};

	/* Back from a successful payment: confirm it, and drop the flag from the address bar */
	var paid = document.querySelector('[data-sp-payment-success]');
	if (paid) {
		setTimeout(function () { toast(paid.getAttribute('data-sp-payment-success')); }, 300);
		if (window.history && window.history.replaceState && window.URL) {
			var clean = new URL(window.location.href);
			clean.searchParams.delete('ap_payment');
			window.history.replaceState(null, '', clean.toString());
		}
	}

	/* Social share links: open in a small window on desktop (a normal new tab if blocked) */
	document.querySelectorAll('[data-sp-share-popup]').forEach(function (link) {
		link.addEventListener('click', function (e) {
			if (window.matchMedia('(max-width: 767px)').matches) {
				return; // phones: let the link open the app / new tab normally
			}
			var w = 600, h = 560;
			var left = Math.max(0, (window.screen.width - w) / 2);
			var top = Math.max(0, (window.screen.height - h) / 2);
			// No "noopener" in the features: with it, window.open returns null even on success.
			var popup = window.open(link.href, 'sp-share', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top);
			if (popup) {
				popup.opener = null; // the share page can't reach back into ours
				e.preventDefault();
			}
		});
	});

	/* Instagram has no web share link: use the device share sheet, else copy the link */
	document.querySelectorAll('[data-sp-share-instagram]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-url');
			var title = btn.getAttribute('data-title');
			if (navigator.share && window.matchMedia('(pointer: coarse)').matches) {
				navigator.share({ title: title, url: url }).catch(function () {});
				return;
			}
			var done = function () { toast(btn.getAttribute('data-copied')); };
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copy this link:', url); });
			} else {
				window.prompt('Copy this link:', url);
			}
		});
	});

	/* Show / hide password */
	document.querySelectorAll('[data-sp-password-toggle]').forEach(function (btn) {
		var input = document.getElementById(btn.getAttribute('data-sp-password-toggle'));
		if (!input) {
			return;
		}
		btn.addEventListener('click', function () {
			var show = input.type === 'password';
			input.type = show ? 'text' : 'password';
			btn.setAttribute('aria-pressed', show ? 'true' : 'false');
			btn.setAttribute('aria-label', btn.getAttribute(show ? 'data-label-hide' : 'data-label-show'));
		});
	});

	/* Billing cycle toggle (subscribe page) */
	var billingTabs = Array.prototype.slice.call(document.querySelectorAll('[data-sp-billing]'));
	var selectBilling = function (tab) {
		var cycle = tab.getAttribute('data-sp-billing');
		billingTabs.forEach(function (t) {
			var active = t === tab;
			t.setAttribute('aria-selected', active ? 'true' : 'false');
			t.tabIndex = active ? 0 : -1;
		});
		document.querySelectorAll('[data-sp-price], [data-sp-period]').forEach(function (el) {
			var value = el.getAttribute('data-' + cycle);
			if (value !== null) {
				el.textContent = value;
			}
		});
		document.querySelectorAll('[data-sp-plan]').forEach(function (el) {
			el.setAttribute('data-sp-plan', cycle);
		});
	};
	billingTabs.forEach(function (tab, i) {
		tab.addEventListener('click', function () { selectBilling(tab); });
		tab.addEventListener('keydown', function (e) {
			if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') {
				return;
			}
			e.preventDefault();
			var next = billingTabs[(i + (e.key === 'ArrowRight' ? 1 : billingTabs.length - 1)) % billingTabs.length];
			selectBilling(next);
			next.focus();
		});
	});

	/* Carry the chosen plan into the paywall plugin's forms: the checkout's plan pills,
	   or the plan dropdown / radio cards on its account form. */
	var applyPlan = function (plan) {
		var pill = document.querySelector('.ap-tier-pill[data-tier="' + plan + '"]');
		if (pill) {
			pill.click();
			return true;
		}
		var select = document.querySelector('select[name="ap_b2c_tier"]');
		if (select && select.querySelector('option[value="' + plan + '"]')) {
			select.value = plan;
			select.dispatchEvent(new Event('change', { bubbles: true }));
			return true;
		}
		// Newer plugin versions show the plans as radio cards
		var radio = document.querySelector('input[type="radio"][name="ap_b2c_tier"][value="' + plan + '"]');
		if (radio) {
			radio.checked = true;
			radio.dispatchEvent(new Event('change', { bubbles: true }));
			return true;
		}
		return false;
	};
	document.querySelectorAll('a[data-sp-plan]').forEach(function (link) {
		link.addEventListener('click', function () {
			var plan = link.getAttribute('data-sp-plan');
			try { sessionStorage.setItem('sp_plan', plan); } catch (e) {}
			applyPlan(plan);
		});
	});
	// After creating an account the page reloads signed in: re-apply the plan chosen before.
	var stored = null;
	try { stored = sessionStorage.getItem('sp_plan'); } catch (e) {}
	if (stored && applyPlan(stored)) {
		try { sessionStorage.removeItem('sp_plan'); } catch (e) {}
	}
})();
