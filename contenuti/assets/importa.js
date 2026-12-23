/* Chiede un passo alla volta finché l'importazione non è finita. */
( () => {
	const { url, azione, nonce, conferma, errore, fasi, voci } = window.miaContenuti;
	const $ = ( id ) => document.getElementById( 'mia-contenuti' + id );
	const form = $( '' );
	const el = ( nome, testo ) => Object.assign( document.createElement( nome ), { textContent: testo || '' } );
	const elenco = ( titolo, righe ) => {
		const ul = el( 'ul' );
		ul.style.cssText = 'list-style:disc;padding-left:1.5em';
		ul.append( ...righe.map( ( r ) => el( 'li', r ) ) );
		$( '-esito' ).append( el( 'p', titolo ), ul );
	};
	let interrotta = false;
	form.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();
		const riscrivi = form.elements.riscrivi.value;
		// eslint-disable-next-line no-alert
		if ( riscrivi === '1' && ! interrotta && ! window.confirm( conferma ) ) {
			return;
		}
		const bottone = form.querySelector( 'button' );
		bottone.disabled = true;
		$( '-barra' ).hidden = false;
		$( '-esito' ).textContent = '';
		let nuova = interrotta ? '0' : '1';
		try {
			for ( ;; ) {
				const r = await fetch( url, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams( { action: azione, _ajax_nonce: nonce, riscrivi, nuova } ) } );
				const { success, data } = await r.json();
				if ( ! success ) {
					throw new Error();
				}
				nuova = '0';
				$( '-barra' ).value = data.fatti / data.totale;
				$( '-fase' ).textContent = fasi[ data.fase ] + ( data.finito ? '.' : ` (${ data.fatti } di ${ data.totale })` );
				if ( data.finito ) {
					elenco( '', [ 'creati', 'convertiti', 'riscritti', 'lasciati' ].map( ( k ) => `${ voci[ k ] }: ${ data[ k ] }` ) );
					if ( data.a_blocchi.length ) {
						elenco( voci.a_blocchi, data.a_blocchi );
					}
					if ( data.avvisi.length ) {
						elenco( '', data.avvisi );
					}
					break;
				}
			}
			interrotta = false;
		} catch {
			interrotta = true;
			$( '-fase' ).textContent = errore;
		}
		bottone.disabled = false;
	} );
} )();
