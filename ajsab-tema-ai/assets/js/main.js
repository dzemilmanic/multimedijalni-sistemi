/**
 * Ajsab Tema AI: hamburger meni i dugme za povratak na vrh.
 */
(function () {
	'use strict';

	// Hamburger meni na telefonu.
	var dugmeMeni = document.querySelector('.hamburger');
	var meni = document.getElementById('glavni-meni');

	if (dugmeMeni && meni) {
		dugmeMeni.addEventListener('click', function () {
			var otvoren = meni.classList.toggle('otvoren');
			dugmeMeni.setAttribute('aria-expanded', otvoren ? 'true' : 'false');
		});

		// Zatvori meni tipkom Escape.
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && meni.classList.contains('otvoren')) {
				meni.classList.remove('otvoren');
				dugmeMeni.setAttribute('aria-expanded', 'false');
				dugmeMeni.focus();
			}
		});
	}

	// Dugme "na vrh": pojavi se posle 300px skrolovanja.
	var naVrh = document.querySelector('.na-vrh');

	if (naVrh) {
		var proveri = function () {
			naVrh.classList.toggle('vidljivo', window.scrollY > 300);
		};

		window.addEventListener('scroll', proveri, { passive: true });
		proveri();

		naVrh.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}
})();
