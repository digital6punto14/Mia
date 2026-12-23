/* Copia il dato e lo conferma con un avviso, letto anche dagli screen reader. */
const avviso = document.createElement( 'div' );
avviso.className = 'mia-avviso';
avviso.setAttribute( 'role', 'status' );
document.body.append( avviso );
let attesa;
const mostra = ( testo ) => {
	avviso.textContent = testo;
	avviso.classList.add( 'is-visibile' );
	clearTimeout( attesa );
	attesa = setTimeout( () => avviso.classList.remove( 'is-visibile' ), 2600 );
};
document.querySelectorAll( '[data-copia]' ).forEach( ( p ) =>
	p.addEventListener( 'click', async () => {
		try {
			await navigator.clipboard.writeText( p.dataset.copia );
			mostra( p.dataset.fatto );
		} catch {
			mostra( p.dataset.errore );
		}
	} )
);
