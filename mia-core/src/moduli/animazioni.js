/* Ingresso di titoli e testi. Senza JavaScript o con movimento ridotto sono già visibili. */
import { fermo, alCambio } from '../comune/movimento';

const dati = JSON.parse( document.getElementById( 'wp-script-module-data-mia-core/animazioni' )?.textContent || '{}' );
const TITOLI = 'main h1, main h2, footer h2';
const TESTI = 'main p';
// Il titolo dell'apertura, le parole che si accendono, il rifugio e il cartello hanno già il loro movimento.
const MAI = '.mia-apertura, .mia-rifugio, .is-style-si-accende, .is-style-cartello-storto, form, dialog, nav';
const ripete = new WeakMap();

const osserva = new IntersectionObserver(
	( voci ) =>
		voci.forEach( ( { target, isIntersecting } ) => {
			if ( isIntersecting ) {
				target.classList.add( 'is-entrato' );
			} else if ( ripete.get( target ) ) {
				target.classList.remove( 'is-entrato' );
			}
		} ),
	{ threshold: 0.15 }
);

function prepara( el, base ) {
	const scelta = el.dataset.miaRegola ? JSON.parse( el.dataset.miaRegola ) : {};
	if ( 'ripeti' in scelta ) {
		scelta.ripeti = scelta.ripeti === 'si';
	}
	const r = { ...base, ...scelta };
	if ( ! r.tipo || r.tipo === 'nessuna' || el.dataset.miaAnim ) {
		return;
	}
	el.dataset.miaAnim = r.tipo;
	el.style.setProperty( '--mia-durata', `${ r.durata }ms` );
	el.style.setProperty( '--mia-ritardo', `${ r.ritardo }ms` );
	ripete.set( el, r.ripeti );
	osserva.observe( el );
}

if ( dati.titoli && ! fermo() ) {
	const scorri = ( cosa, base ) => document.querySelectorAll( cosa ).forEach( ( el ) => ! el.closest( MAI ) && prepara( el, base ) );
	// La regola del singolo blocco vince ovunque.
	document.querySelectorAll( '[data-mia-regola]' ).forEach( ( el ) => prepara( el, el.matches( 'h1, h2, h3, h4, h5, h6' ) ? dati.titoli : dati.testi ) );
	scorri( TITOLI, dati.titoli );
	scorri( TESTI, dati.testi );
	document.documentElement.classList.add( 'mia-anim-pronto' );
	alCambio( () => fermo() && document.querySelectorAll( '[data-mia-anim]' ).forEach( ( el ) => el.classList.add( 'is-entrato' ) ) );
}
