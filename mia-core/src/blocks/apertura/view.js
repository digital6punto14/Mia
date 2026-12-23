/* Si entra dalla sagoma della casa; scorrendo si torna alla casa. Il video parte solo dopo il consenso ai cookie. */
import { ridotto, fermo, limita, aFotogramma, alCambio } from '../../comune/movimento';
import { conConsenso } from '../../comune/consenso';

document.querySelectorAll( '.mia-apertura' ).forEach( ( blocco ) => {
	const scena = blocco.querySelector( '.mia-apertura__scena' );
	const viva = () => scena.classList.add( 'is-viva' );
	if ( scena.classList.contains( 'is-chiusa' ) && scrollY < 40 && ! fermo() ) {
		setTimeout( () => scena.classList.add( 'is-aperta' ), 500 );
		setTimeout( viva, 2500 );
		addEventListener( 'scroll', viva, { once: true, passive: true } );
	} else {
		viva();
	}
	if ( ! blocco.classList.contains( 'senza-casa' ) ) {
		const segui = () => {
			const p = ridotto.matches ? 0 : limita( ( scrollY - blocco.offsetTop ) / ( ( blocco.offsetHeight - innerHeight ) * 0.72 || 1 ) );
			scena.style.setProperty( '--s', p * p * ( 3 - 2 * p ) );
		};
		addEventListener( 'scroll', aFotogramma( segui ), { passive: true } );
		addEventListener( 'resize', segui );
		segui();
	}
	const id = blocco.dataset.video;
	if ( id && ! ridotto.matches ) {
		conConsenso( () => sfondo( blocco, id ) );
	}

	const cinema = blocco.querySelector( '.mia-apertura__cinema' );
	const audio = blocco.querySelector( '.mia-apertura__audio' );
	if ( cinema && audio ) {
		const posto = cinema.querySelector( 'div' );
		audio.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			const f = document.createElement( 'iframe' );
			f.src = cinema.dataset.lettore;
			f.title = cinema.getAttribute( 'aria-label' );
			f.allow = 'autoplay; encrypted-media; fullscreen';
			f.allowFullscreen = true;
			posto.replaceChildren( f );
			cinema.showModal();
		} );
		cinema.querySelector( 'button' ).addEventListener( 'click', () => cinema.close() );
		cinema.addEventListener( 'close', () => posto.replaceChildren() );
	}
} );

/* Video di fondo a tratti. A fine tratto dissolve sulla foto, salta al tratto dopo e riappare. */
function sfondo( blocco, id ) {
	const quadro = blocco.querySelector( '.mia-apertura__lettore' );
	const scelti = JSON.parse( blocco.dataset.tratti || '[]' );
	const tratti = scelti.length ? scelti : [ [ 0, Infinity ] ];
	let lettore;
	let gira = false;
	let salto = false;
	let attesa;
	let tratto = 0;
	const mostra = () => {
		if ( salto || quadro.classList.contains( 'is-visibile' ) ) {
			return;
		}
		clearTimeout( attesa );
		attesa = setTimeout( () => gira && quadro.classList.add( 'is-visibile' ), 3600 );
	};
	const prima = window.onYouTubeIframeAPIReady;
	window.onYouTubeIframeAPIReady = () => {
		prima?.();
		lettore = new window.YT.Player( quadro.firstElementChild, {
			host: 'https://www.youtube-nocookie.com',
			videoId: id,
			playerVars: { autoplay: fermo() ? 0 : 1, mute: 1, controls: 0, playsinline: 1, rel: 0, disablekb: 1, fs: 0, iv_load_policy: 3, cc_load_policy: 0, start: tratti[ 0 ][ 0 ] },
			events: {
				onReady: ( { target } ) => {
					const f = target.getIframe();
					f.tabIndex = -1;
					f.setAttribute( 'aria-hidden', 'true' );
					target.mute();
					if ( ! fermo() ) {
						target.playVideo();
					}
				},
				onStateChange: ( { data, target } ) => {
					gira = data === 1;
					try {
						target.unloadModule( 'captions' );
					} catch {}
					if ( gira ) {
						mostra();
					} else if ( data === 0 ) {
						target.seekTo( tratti[ 0 ][ 0 ], true );
						target.playVideo();
					}
				},
			},
		} );
		setInterval( () => {
			if ( ! gira || salto || lettore.getCurrentTime() < tratti[ tratto ][ 1 ] ) {
				return;
			}
			salto = true;
			quadro.classList.remove( 'is-visibile' );
			setTimeout( () => {
				tratto = ( tratto + 1 ) % tratti.length;
				lettore.seekTo( tratti[ tratto ][ 0 ], true );
				salto = false;
				mostra();
			}, 1500 );
		}, 300 );
		alCambio( () => ( fermo() ? lettore.pauseVideo?.() : lettore.playVideo?.() ) );
	};
	const s = document.createElement( 'script' );
	s.src = 'https://www.youtube.com/iframe_api';
	document.head.append( s );
}
