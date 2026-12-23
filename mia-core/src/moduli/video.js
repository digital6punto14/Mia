/* Video incorporati: il lettore si carica al clic. */
import { lettore } from '../comune/video';

document.querySelectorAll( '[data-mia-video]' ).forEach( ( box ) => {
	const pulsante = box.querySelector( 'button' );
	pulsante.addEventListener( 'click', () => {
		const f = lettore( box.dataset.miaVideo, pulsante.getAttribute( 'aria-label' ) );
		box.replaceChildren( f );
		f.focus();
	} );
} );
