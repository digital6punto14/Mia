/* Movimento ridotto e pulsante «Ferma le animazioni»: lo stesso stato per tutti i moduli. */
export const ridotto = matchMedia( '(prefers-reduced-motion: reduce)' );
export const limita = ( v, a = 0, b = 1 ) => Math.min( b, Math.max( a, v ) );
export const fermo = () => ridotto.matches || document.documentElement.classList.contains( 'mia-fermo' );

/** Chiama la funzione quando il movimento si ferma o riparte. */
export function alCambio( fn ) {
	document.addEventListener( 'mia:movimento', fn );
	ridotto.addEventListener( 'change', fn );
}

/** Una chiamata per fotogramma. */
export function aFotogramma( fn ) {
	let id = 0;
	return () => {
		if ( ! id ) {
			id = requestAnimationFrame( () => {
				id = 0;
				fn();
			} );
		}
	};
}
