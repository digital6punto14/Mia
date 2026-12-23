/* Parti comuni ai pannelli dei blocchi. */
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { decodeEntities } from '@wordpress/html-entities';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { BaseControl, Button, Disabled, FocalPointPicker, FormTokenField, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';

const pieno = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };

/** Dati del sito passati dal plugin. */
export const sito = window.miaEditor || { sito: {}, sere: [], donazioni: {}, aperte: true, pagina: '#' };

/** Posizione dell'immagine dal punto focale. */
export const posizione = ( f ) => ( f ? `${ f.x * 100 }% ${ f.y * 100 }%` : undefined );

/** Link alla pagina «Impostazioni sito». */
export const LinkImpostazioni = () => (
	<p>
		<a href={ sito.pagina } target="_blank" rel="noreferrer">
			{ __( 'Modifica i dati in Impostazioni sito', 'mia-core' ) }
		</a>
	</p>
);

/** Scelta di una foto dalla Libreria, con punto focale. */
export function Foto( { etichetta, aiuto, valore, onChange, focale, onFocale } ) {
	return (
		<BaseControl __nextHasNoMarginBottom help={ aiuto }>
			<BaseControl.VisualLabel>{ etichetta }</BaseControl.VisualLabel>
			{ valore?.url && onFocale && <FocalPointPicker __nextHasNoMarginBottom label={ __( 'Punto focale', 'mia-core' ) } url={ valore.url } value={ focale || { x: 0.5, y: 0.5 } } onChange={ onFocale } /> }
			{ valore?.url && ! onFocale && <img src={ valore.url } alt="" style={ { display: 'block', maxWidth: '100%', maxHeight: 120, margin: '0 0 8px' } } /> }
			<div style={ { display: 'flex', gap: 8 } }>
				<MediaUploadCheck>
					<MediaUpload
						allowedTypes={ [ 'image' ] }
						value={ valore?.id }
						onSelect={ ( m ) => onChange( { id: m.id, url: m.url, alt: m.alt || '' } ) }
						render={ ( { open } ) => (
							<Button __next40pxDefaultSize variant="secondary" onClick={ open }>
								{ valore?.url ? __( 'Sostituisci', 'mia-core' ) : __( 'Scegli dalla Libreria', 'mia-core' ) }
							</Button>
						) }
					/>
				</MediaUploadCheck>
				{ valore?.url && (
					<Button __next40pxDefaultSize variant="tertiary" isDestructive onClick={ () => onChange( {} ) }>
						{ __( 'Togli', 'mia-core' ) }
					</Button>
				) }
			</div>
		</BaseControl>
	);
}

/** Anteprima di un blocco reso dal server. */
export function Anteprima( { blocco, attributes } ) {
	return (
		<Disabled>
			<ServerSideRender block={ blocco } attributes={ attributes } httpMethod="POST" />
		</Disabled>
	);
}

/** Scelta a mano di più contenuti, nell'ordine voluto. */
export function Scelta( { tipo, etichetta, aiuto, valore, onChange } ) {
	const elenco = useSelect( ( select ) => select( coreStore ).getEntityRecords( 'postType', tipo, { per_page: 100, _fields: 'id,title', status: 'publish' } ), [ tipo ] ) || [];
	const nome = ( r ) => `${ decodeEntities( r.title.rendered ) } (${ r.id })`;
	const trova = ( id ) => elenco.find( ( r ) => r.id === id );
	return (
		<BaseControl __nextHasNoMarginBottom help={ aiuto }>
			<FormTokenField
				{ ...pieno }
				__experimentalExpandOnFocus
				label={ etichetta }
				value={ ( valore || [] ).map( ( id ) => ( trova( id ) ? nome( trova( id ) ) : `(${ id })` ) ) }
				suggestions={ elenco.map( nome ) }
				onChange={ ( v ) => onChange( v.map( ( t ) => Number( ( String( t ).match( /\((\d+)\)$/ ) || [] )[ 1 ] ) ).filter( Boolean ) ) }
			/>
		</BaseControl>
	);
}

/** Scelta di un termine. */
export function Termine( { tassonomia, etichetta, tutti, valore, onChange } ) {
	const elenco = useSelect( ( select ) => select( coreStore ).getEntityRecords( 'taxonomy', tassonomia, { per_page: 100, _fields: 'id,name' } ), [ tassonomia ] ) || [];
	return <SelectControl { ...pieno } label={ etichetta } value={ valore } options={ [ { label: tutti, value: 0 }, ...elenco.map( ( t ) => ( { label: decodeEntities( t.name ), value: t.id } ) ) ] } onChange={ ( v ) => onChange( Number( v ) ) } />;
}
