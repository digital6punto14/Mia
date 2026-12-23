/* Le finestre si accendono quando si arriva in fondo. Le sagome sono in milano.svg, qui solo le finestre. */
import { fermo } from '../../comune/movimento';

/* x, y, larghezza e altezza dell'area, passo x, passo y, finestra l x h, 1 = invisibile da spenta */
const AREE = [
	[ 10, 266, 40, 60, 15, 20, 6, 9 ], [ 64, 286, 48, 40, 16, 20, 6, 9 ], [ 124, 260, 32, 66, 14, 20, 6, 9 ], [ 258, 282, 44, 44, 16, 20, 6, 9 ], [ 314, 272, 40, 54, 15, 20, 6, 9 ],
	[ 753, 280, 36, 46, 14, 20, 6, 9 ], [ 801, 256, 38, 70, 14, 20, 6, 9 ], [ 1276, 278, 42, 48, 16, 20, 6, 9 ], [ 1330, 262, 46, 64, 16, 20, 6, 9 ], [ 1390, 276, 46, 50, 16, 20, 6, 9 ],
	[ 166, 104, 74, 74, 12, 18, 5, 10 ], [ 178, 206, 50, 116, 13, 20, 5, 9 ], // Torre Velasca
	[ 862, 98, 48, 226, 12, 15, 8, 5 ], // Pirelli
	[ 977, 190, 42, 130, 10, 17, 5, 4, 1 ], [ 1063, 126, 56, 196, 11, 17, 5, 4, 1 ], // Bosco Verticale
	[ 1194, 132, 40, 168, 9, 13, 6, 3, 1 ], // UniCredit
	[ 492, 270, 200, 44, 18, 60, 6, 17, 1 ], [ 562, 206, 36, 30, 12, 60, 5, 24, 1 ], // Duomo
];

document.querySelectorAll( '.mia-skyline' ).forEach( ( blocco ) => {
	const gruppo = blocco.querySelector( 'g' );
	const tutte = [];
	AREE.forEach( ( [ x, y, w, h, px, py, l, a, nascosta ] ) => {
		for ( let i = x; i + l <= x + w; i += px ) {
			for ( let j = y; j + a <= y + h; j += py ) {
				const r = document.createElementNS( 'http://www.w3.org/2000/svg', 'rect' );
				Object.entries( { x: i, y: j, width: l, height: a } ).forEach( ( [ k, v ] ) => r.setAttribute( k, v ) );
				if ( nascosta ) {
					r.classList.add( 'is-nascosta' );
				}
				r.addEventListener( 'pointerenter', () => r.classList.add( 'is-accesa' ) );
				tutte.push( r );
			}
		}
	} );
	gruppo.append( ...tutte );
	const quota = blocco.dataset.accese / 100;
	new IntersectionObserver(
		( [ e ], o ) => {
			if ( ! e.isIntersecting ) {
				return;
			}
			o.disconnect();
			const subito = fermo() || ! blocco.dataset.moto;
			tutte.filter( () => Math.random() < quota ).forEach( ( r ) => setTimeout( () => r.classList.add( 'is-accesa' ), subito ? 0 : Math.random() * 4500 ) );
		},
		{ threshold: 0.4 }
	).observe( blocco );
} );
