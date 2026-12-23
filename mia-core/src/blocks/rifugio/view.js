/* Una forma per ogni tratto di scorrimento. Con movimento ridotto le forme restano una sotto l'altra. */
import { ridotto, limita, aFotogramma } from '../../comune/movimento';

document.querySelectorAll( '.mia-rifugio[data-vivo]' ).forEach( ( blocco ) => {
	const forme = [ ...blocco.querySelectorAll( '.mia-forma' ) ];
	const punti = [ ...blocco.querySelectorAll( '.mia-rifugio__punti button' ) ];
	const scorri = blocco.querySelector( '.mia-rifugio__scorri' );
	const etichetta = blocco.querySelector( '.mia-rifugio__etichetta' );
	const n = forme.length;
	let attiva = -1;
	const segui = () => {
		if ( ! blocco.classList.contains( 'is-vivo' ) ) {
			return;
		}
		const r = blocco.getBoundingClientRect();
		const q = limita( -r.top / Math.max( 1, r.height - innerHeight ) );
		const i = Math.min( n - 1, Math.floor( q * n ) );
		if ( i !== attiva ) {
			attiva = i;
			forme.forEach( ( f, j ) => {
				f.classList.toggle( 'is-attiva', i === j );
			} );
			punti.forEach( ( p, j ) => ( i === j ? p.setAttribute( 'aria-current', 'true' ) : p.removeAttribute( 'aria-current' ) ) );
			scorri?.classList.toggle( 'is-finito', i === n - 1 );
		}
		etichetta?.classList.toggle( 'is-visibile', q > 0.84 );
	};
	const vai = ( i ) => {
		const r = blocco.getBoundingClientRect();
		scrollTo( { top: scrollY + r.top + ( ( i + 0.5 ) / n ) * ( r.height - innerHeight ), behavior: 'smooth' } );
	};
	punti.forEach( ( p, i ) => p.addEventListener( 'click', () => vai( i ) ) );
	scorri?.addEventListener( 'click', () => vai( Math.min( n - 1, attiva + 1 ) ) );
	const misura = () => {
		blocco.classList.toggle( 'is-vivo', ! ridotto.matches );
		attiva = -1;
		segui();
	};
	addEventListener( 'scroll', aFotogramma( segui ), { passive: true } );
	addEventListener( 'resize', segui );
	ridotto.addEventListener( 'change', misura );
	misura();
} );
