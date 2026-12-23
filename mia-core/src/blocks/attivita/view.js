/* Una voce aperta alla volta; la foto segue la voce aperta. */
document.querySelectorAll( '.mia-attivita' ).forEach( ( blocco ) => {
	const voci = [ ...blocco.querySelectorAll( '.mia-voce' ) ];
	const foto = [ ...blocco.querySelectorAll( '.mia-attivita__foto > span' ) ];
	voci.forEach( ( voce, i ) =>
		voce.addEventListener( 'toggle', () => {
			if ( ! voce.open ) {
				return;
			}
			// L'attributo name basta nei browser recenti: qui per gli altri.
			voci.forEach( ( v ) => {
				if ( v !== voce ) {
					v.open = false;
				}
			} );
			if ( foto[ i ]?.firstChild ) {
				foto.forEach( ( f, j ) => f.classList.toggle( 'is-attiva', i === j ) );
			}
		} )
	);
} );
