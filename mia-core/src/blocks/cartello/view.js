/* Il cartello mostra le sere partendo dalla prossima uscita, gira sullo spago e dondola. */
import { fermo, ridotto, limita } from '../../comune/movimento';

document.querySelectorAll( '.mia-cartello[data-sere]' ).forEach( ( cartello ) => {
	const sere = JSON.parse( cartello.dataset.sere );
	const gira = cartello.querySelector( '.mia-cartello__gira' );
	const nome = cartello.querySelector( 'b' );
	const zona = cartello.querySelector( '.mia-cartello__zona' );
	const elenco = gira.getAttribute( 'aria-label' ).replace( /^.*?\. /, '' );
	const punti = [ ...cartello.querySelectorAll( '.mia-cartello__punti i' ) ];
	const scena = cartello.closest( '.mia-apertura__scena' );
	// 1 = lunedì, 7 = domenica, sull'ora di Milano.
	const oggi = new Date( new Date().toLocaleString( 'en-US', { timeZone: 'Europe/Rome' } ) ).getDay() || 7;
	const mancano = ( s ) => ( s.giorno - oggi + 7 ) % 7;
	let sera = sere.indexOf( [ ...sere ].sort( ( a, b ) => mancano( a ) - mancano( b ) )[ 0 ] );
	let occupato = false;
	const scrivi = () => {
		const s = sere[ sera ];
		nome.textContent = s.giorno === oggi ? 'Stasera' : `${ s.nome } sera`;
		zona.textContent = s.zona;
		gira.setAttribute( 'aria-label', `${ nome.textContent } ${ s.zona }. ${ elenco }` );
		punti.forEach( ( p, i ) => p.classList.toggle( 'is-acceso', i === sera ) );
	};
	const giro = ( da, a, duration, easing ) =>
		ridotto.matches ? null : gira.animate( [ da, a ].map( ( g ) => ( { transform: `perspective(900px) rotateY(${ g }deg)` } ) ), { duration, easing, fill: 'forwards' } ).finished;
	const prossima = async () => {
		if ( occupato || sere.length < 2 ) {
			return;
		}
		occupato = true;
		await giro( 0, 90, 380, 'cubic-bezier(.6,0,1,.6)' );
		sera = ( sera + 1 ) % sere.length;
		scrivi();
		await giro( -90, 0, 900, 'cubic-bezier(.2,1.5,.4,1)' );
		occupato = false;
	};
	scrivi();

	let seen = true;
	let riprendi = () => {};
	new IntersectionObserver( ( [ e ] ) => {
		const era = seen;
		seen = e.isIntersecting;
		if ( seen && ! era ) {
			riprendi();
		}
	} ).observe( scena || cartello );

	if ( gira.tagName === 'BUTTON' ) {
		gira.addEventListener( 'click', prossima );
	}
	if ( cartello.dataset.gira ) {
		// Aspetta se c'è il mouse sopra, il focus da tastiera, se è fuori schermo o se le animazioni sono ferme.
		setInterval( () => {
			if ( ! document.hidden && ! fermo() && seen && ( ! scena || scena.classList.contains( 'is-viva' ) ) && ! gira.matches( ':hover, :focus-visible' ) ) {
				prossima();
			}
		}, cartello.dataset.secondi * 1000 );
	}
	if ( cartello.dataset.dondola ) {
		let a = 0;
		let v = 0;
		let ultimo = scrollY;
		let attivo = false;
		const dondola = ( t ) => {
			if ( fermo() || ! seen ) {
				attivo = false;
				return;
			}
			const dy = scrollY - ultimo;
			ultimo = scrollY;
			v += -a * 0.0022 + Math.sin( t / 1500 ) * 0.0016 + limita( dy, -60, 60 ) * 0.0011;
			v *= 0.988;
			a = limita( a + v, -14, 14 );
			cartello.style.setProperty( '--a', `${ a.toFixed( 3 ) }deg` );
			requestAnimationFrame( dondola );
		};
		riprendi = () => {
			if ( ! attivo ) {
				attivo = true;
				ultimo = scrollY;
				requestAnimationFrame( dondola );
			}
		};
		cartello.addEventListener( 'pointermove', ( e ) => {
			v += limita( e.movementX, -20, 20 ) * 0.02;
		} );
		document.addEventListener( 'mia:movimento', () => riprendi() );
		ridotto.addEventListener( 'change', () => riprendi() );
		riprendi();
	}
} );
