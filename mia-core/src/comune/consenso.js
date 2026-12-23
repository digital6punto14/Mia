/* Consenso ai cookie, letto da Cookie Compliance: con o senza account collegato. */
export function consenso() {
	const c = Object.fromEntries( document.cookie.split( '; ' ).map( ( x ) => [ x.split( '=' )[ 0 ], x.slice( x.indexOf( '=' ) + 1 ) ] ) );
	if ( c.cookie_notice_accepted === 'true' ) {
		return true;
	}
	try {
		return JSON.parse( decodeURIComponent( c[ 'hu-consent' ] || '{}' ) ).consent === true;
	} catch {
		return false;
	}
}

/** Chiama la funzione una volta sola: subito se il consenso c'è già, altrimenti quando arriva. */
export function conConsenso( fn ) {
	if ( consenso() ) {
		fn();
		return;
	}
	const prova = () => {
		if ( consenso() ) {
			document.removeEventListener( 'setCookieNotice', prova );
			document.removeEventListener( 'click', dopo, true );
			fn();
		}
	};
	// Senza account il plugin avvisa con un evento; con l'account si ricontrolla dopo ogni clic.
	const dopo = () => setTimeout( prova, 600 );
	document.addEventListener( 'setCookieNotice', prova );
	document.addEventListener( 'click', dopo, true );
}
