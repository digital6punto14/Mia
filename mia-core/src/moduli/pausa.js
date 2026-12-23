/* «Ferma le animazioni»: ferma tutto ciò che si muove da solo e lo ricorda finché la scheda resta aperta. */
const radice = document.documentElement;
const pulsanti = [ ...document.querySelectorAll( '[data-mia-pausa]' ) ];
const CHIAVE = 'mia-fermo';

function applica( si ) {
	radice.classList.toggle( 'mia-fermo', si );
	pulsanti.forEach( ( p ) => {
		p.textContent = si ? p.dataset.riprendi : p.dataset.ferma;
	} );
	document.dispatchEvent( new Event( 'mia:movimento' ) );
}
let salvato = false;
try {
	salvato = sessionStorage.getItem( CHIAVE ) === '1';
} catch {}
applica( salvato );
pulsanti.forEach( ( p ) =>
	p.addEventListener( 'click', () => {
		const si = ! radice.classList.contains( 'mia-fermo' );
		try {
			sessionStorage.setItem( CHIAVE, si ? '1' : '0' );
		} catch {}
		applica( si );
	} )
);
// Compare solo se c'è JavaScript e se il movimento non è già ridotto dal dispositivo.
if ( ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
	pulsanti.forEach( ( p ) => p.classList.add( 'is-pronto' ) );
}
