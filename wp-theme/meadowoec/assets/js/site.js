/* Meadowcrest OEC landing page - small helpers (UIkit only, no jQuery needed) */
(function () {
	'use strict';
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		// Footer year
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// ---- Enrollment countdown --------------------------------------------------
		// Medicare Annual Enrollment runs October 15 - December 7 every year.
		// During that window the box counts the days left; outside it, it counts
		// down to the next October 15 instead, so the page never shows "0 days".
		var OPEN = { month: 9, day: 15 };   // October 15 (months start at 0)
		var CLOSE = { month: 11, day: 7 };  // December 7
		var numEl = document.querySelector('[data-deadline-days]');
		var unitEl = document.querySelector('[data-deadline-unit]');
		var labelEl = document.querySelector('[data-deadline-label]');
		if (numEl) {
			var now = new Date(), today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
			var y = today.getFullYear();
			var open = new Date(y, OPEN.month, OPEN.day), close = new Date(y, CLOSE.month, CLOSE.day);
			var dayMs = 86400000, days;
			if (today >= open && today <= close) {
				days = Math.round((close - today) / dayMs);
				numEl.textContent = days === 0 ? 'Last' : days;
				unitEl.textContent = days === 1 || days === 0 ? 'Day' : 'Days';
				labelEl.textContent = days === 0 ? 'to Enroll!' : 'Left to Enroll';
			} else {
				var next = today < open ? open : new Date(y + 1, OPEN.month, OPEN.day);
				days = Math.round((next - today) / dayMs);
				numEl.textContent = days;
				unitEl.textContent = days === 1 ? 'Day' : 'Days';
				labelEl.textContent = 'Until Enrollment Opens';
				document.querySelectorAll('[data-deadline-text]').forEach(function (h) {
					h.innerHTML = 'Medicare Advantage Open Enrollment runs <span style="color:#35b9f1">October 15 – December 7</span>';
				});
			}
		}

		// ---- Phone menu: close when a link is tapped ---------------------------------
		var menu = document.getElementById('mobile-menu');
		if (menu && window.UIkit) {
			menu.querySelectorAll('a[href^="#"]').forEach(function (a) {
				a.addEventListener('click', function (e) {
					var target = document.querySelector(a.getAttribute('href'));
					if (!target) return;
					e.preventDefault();
					UIkit.offcanvas(menu).hide();
					setTimeout(function () { target.scrollIntoView({ behavior: 'smooth' }); }, 320);
				});
			});
		}

		// ---- Appointment form ------------------------------------------------------------
		// Checks the required fields. While the form still has data-demo (no email service
		// connected yet) it shows a thank-you note instead of sending.
		var form = document.querySelector('.appt-form');
		if (form) {
			var status = form.querySelector('.appt-status');
			var valid = function (el) {
				var v = el.value.trim();
				if (!v) return false;
				if (el.type === 'email') return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
				if (el.type === 'tel') return v.replace(/\D/g, '').length >= 10;
				return true;
			};
			form.addEventListener('submit', function (e) {
				var bad = [];
				form.querySelectorAll('[required]').forEach(function (el) {
					var ok = valid(el);
					el.classList.toggle('is-invalid', !ok);
					el.setAttribute('aria-invalid', ok ? 'false' : 'true');
					if (!ok) bad.push(el);
				});
				if (bad.length) {
					e.preventDefault();
					status.hidden = false; status.className = 'appt-status is-error';
					status.textContent = 'Please complete the highlighted fields (phone needs 10 digits).';
					bad[0].focus();
					return;
				}
				if (form.hasAttribute('data-demo')) {
					e.preventDefault();
					status.hidden = false; status.className = 'appt-status is-ok';
					status.textContent = 'Thank you! Our Medicare rep will call you soon. (Demo: this form is not connected yet - call 352-795-0644.)';
					form.reset();
				}
			});
			form.querySelectorAll('[required]').forEach(function (el) {
				el.addEventListener('input', function () { if (valid(el)) { el.classList.remove('is-invalid'); el.setAttribute('aria-invalid', 'false'); } });
			});
		}
	});
})();
