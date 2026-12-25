/**
 * Reader: progress tracking, font size, and theme mode.
 * No jQuery; vanilla only.
 */
( function () {
	var reader = document.querySelector( '.nitro-reader' );
	if ( ! reader ) {
		return;
	}

	var page = reader.querySelector( '.nitro-reader__page' );
	var bar = reader.querySelector( '.nitro-reader__progress' );
	var cfg = window.NitrodoReader || {};
	var chapterId = cfg.chapterId;

	// Restore preferences.
	var fontSize = parseFloat( localStorage.getItem( 'nitrodo_font' ) || '1.125' );
	var mode = localStorage.getItem( 'nitrodo_mode' ) || 'light';
	reader.setAttribute( 'data-mode', mode );
	page.style.setProperty( '--reader-font-size', fontSize + 'rem' );

	// Progress bar + persistence.
	function reportProgress() {
		var rect = page.getBoundingClientRect();
		var total = rect.height - window.innerHeight;
		var percent = total > 0 ? Math.min( 100, Math.max( 0, ( -rect.top / total ) * 100 ) ) : 100;
		bar.style.width = percent + '%';

		if ( cfg.loggedIn && chapterId ) {
			var payload = { chapter_id: chapterId, percent: Math.round( percent ) };
			localStorage.setItem( 'nitrodo_progress_' + chapterId, JSON.stringify( payload ) );
			clearTimeout( reportProgress._t );
			reportProgress._t = setTimeout( function () {
				fetch( cfg.restUrl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-WP-Nonce': cfg.nonce,
					},
					body: JSON.stringify( payload ),
					keepalive: true,
				} ).catch( function () {} );
			}, 2000 );
		}
	}
	window.addEventListener( 'scroll', reportProgress, { passive: true } );
	reportProgress();

	// Controls.
	reader.querySelectorAll( '[data-nitrodo-reader]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			if ( btn.getAttribute( 'data-nitrodo-reader' ) === 'font' ) {
				fontSize = fontSize >= 1.75 ? 1 : fontSize + 0.125;
				page.style.setProperty( '--reader-font-size', fontSize + 'rem' );
				localStorage.setItem( 'nitrodo_font', String( fontSize ) );
			} else {
				mode = mode === 'light' ? 'sepia' : mode === 'sepia' ? 'dark' : 'light';
				reader.setAttribute( 'data-mode', mode );
				localStorage.setItem( 'nitrodo_mode', mode );
			}
		} );
	} );
}() );
