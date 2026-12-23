/* Statistiche: lo script parte solo dopo il consenso ai cookie. */
import { conConsenso } from '../comune/consenso';

conConsenso( () =>
	document.querySelectorAll( 'script[data-mia-consenso]' ).forEach( ( fermo ) => {
		const s = document.createElement( 'script' );
		s.src = fermo.dataset.miaConsenso;
		s.defer = true;
		fermo.replaceWith( s );
	} )
);
