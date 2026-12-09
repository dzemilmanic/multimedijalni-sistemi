/**
 * Mirela Tema AI – ponašanje interfejsa:
 * mobilni meni, iskačuća pretraga, senka sticky headera i animacije pri skrolovanju.
 */
( function () {
	'use strict';

	var header = document.getElementById( 'masthead' );

	/* ---------- Mobilni meni ---------- */
	var menuToggle = document.querySelector( '.menu-toggle' );
	var nav = document.getElementById( 'site-navigation' );

	if ( menuToggle && nav ) {
		menuToggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			menuToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.body.classList.toggle( 'menu-open', open );
		} );

		// Zatvori meni kad se klikne link.
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) && nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				menuToggle.setAttribute( 'aria-expanded', 'false' );
				document.body.classList.remove( 'menu-open' );
			}
		} );
	}

	/* ---------- Iskačuća pretraga ---------- */
	var searchToggle = document.querySelector( '.search-toggle' );
	var overlay = document.getElementById( 'search-overlay' );

	function openSearch() {
		overlay.hidden = false;
		searchToggle.setAttribute( 'aria-expanded', 'true' );
		document.body.classList.add( 'search-open' );
		var field = overlay.querySelector( '.search-field' );
		if ( field ) {
			window.setTimeout( function () { field.focus(); }, 50 );
		}
	}

	function closeSearch() {
		overlay.hidden = true;
		searchToggle.setAttribute( 'aria-expanded', 'false' );
		document.body.classList.remove( 'search-open' );
		searchToggle.focus();
	}

	if ( searchToggle && overlay ) {
		searchToggle.addEventListener( 'click', openSearch );
		overlay.querySelector( '.search-overlay__close' ).addEventListener( 'click', closeSearch );

		// Klik na tamnu pozadinu zatvara pretragu.
		overlay.addEventListener( 'click', function ( e ) {
			if ( e.target === overlay ) {
				closeSearch();
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && ! overlay.hidden ) {
				closeSearch();
			}
		} );
	}

	/* ---------- Senka ispod sticky headera ---------- */
	if ( header && header.classList.contains( 'is-sticky' ) ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* ---------- Animacija elemenata pri skrolovanju ---------- */
	var items = document.querySelectorAll( '.reveal' );
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! ( 'IntersectionObserver' in window ) || reduce ) {
		items.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
	} else {
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.15 } );

		items.forEach( function ( el ) { observer.observe( el ); } );
	}
}() );
