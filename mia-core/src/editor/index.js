/* Estensioni dell'editor: colore in evidenza, animazioni, parola chiave, collegamenti ai dati. */
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { registerBlockBindingsSource } from '@wordpress/blocks';
import { registerFormatType, toggleFormat } from '@wordpress/rich-text';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel, store as editorStore } from '@wordpress/editor';
import { useEntityProp, store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { InspectorControls, MediaUpload, MediaUploadCheck, PanelColorSettings, RichTextToolbarButton, useSettings } from '@wordpress/block-editor';
import { Button, FocalPointPicker, PanelBody, SelectControl, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

const dati = window.miaEditor || { sito: {}, campi: {}, tipi: {}, animazioni: {} };
const scelte = ( o ) => Object.entries( o ).map( ( [ value, label ] ) => ( { value, label } ) );

/* ---------- Colore in evidenza ---------- */
const EVIDENZA = [ 'core/group', 'core/columns', 'core/column', 'core/cover', 'core/heading', 'core/post-title', 'core/paragraph' ];
const conEvidenza = ( nome ) => EVIDENZA.includes( nome ) || ( nome || '' ).startsWith( 'mia/' );
const cssColore = ( v ) => v?.replace( /^var:preset\|color\|(.+)$/, 'var(--wp--preset--color--$1)' );
function PannelloEvidenza( { name, attributes: { miaEvidenza }, setAttributes } ) {
	const [ tema = [], personali = [] ] = useSettings( 'color.palette.theme', 'color.palette.custom' );
	const colori = [ ...( tema || [] ), ...( personali || [] ) ];
	const slug = miaEvidenza?.match( /^var:preset\|color\|(.+)$/ )?.[ 1 ];
	const valore = slug ? colori.find( ( c ) => c.slug === slug )?.color : miaEvidenza;
	return (
		<InspectorControls group="styles">
			<PanelColorSettings
				title={ __( 'Colore in evidenza', 'mia-core' ) }
				initialOpen={ !! miaEvidenza || name.startsWith( 'mia/' ) }
				colorSettings={ [
					{
						label: __( 'Parole chiave e dettagli', 'mia-core' ),
						value: valore,
						colors: colori,
						onChange: ( c ) => {
							const trovato = colori.find( ( x ) => x.color === c );
							setAttributes( { miaEvidenza: c ? ( trovato ? 'var:preset|color|' + trovato.slug : c ) : undefined } );
						},
					},
				] }
			>
				<p style={ { color: '#757575', fontSize: 12, margin: '8px 0 0' } }>{ __( 'Parole evidenziate, voci aperte, pallini e finestre. Vuoto: si adatta allo schema della sezione.', 'mia-core' ) }</p>
			</PanelColorSettings>
		</InspectorControls>
	);
}
addFilter( 'blocks.registerBlockType', 'mia/evidenza', ( settings, name ) =>
	conEvidenza( name ) ? { ...settings, attributes: { ...settings.attributes, miaEvidenza: { type: 'string' } } } : settings
);
addFilter(
	'editor.BlockListBlock',
	'mia/evidenza',
	createHigherOrderComponent(
		( BlockListBlock ) => ( props ) => {
			const colore = conEvidenza( props.name ) && cssColore( props.attributes?.miaEvidenza );
			if ( ! colore ) {
				return <BlockListBlock { ...props } />;
			}
			const wrapperProps = { ...props.wrapperProps, style: { ...props.wrapperProps?.style, '--mia-evidenza': colore } };
			return <BlockListBlock { ...props } wrapperProps={ wrapperProps } />;
		},
		'conEvidenzaMIA'
	)
);

/* ---------- Animazione d'ingresso ---------- */
const ANIMATI = [ 'core/heading', 'core/paragraph', 'core/post-title', 'core/post-excerpt', 'core/query-title' ];
const senzaVuoti = ( o ) => {
	const r = Object.fromEntries( Object.entries( o ).filter( ( [ , v ] ) => v !== '' && v !== undefined && v !== null ) );
	return Object.keys( r ).length ? r : undefined;
};
function CampiAnimazione( { valore = {}, onChange, predefinito } ) {
	const imposta = ( k ) => ( v ) => onChange( { ...valore, [ k ]: v } );
	const numero = ( k ) => ( v ) => onChange( { ...valore, [ k ]: v === '' ? undefined : Math.min( 5000, Math.max( 0, parseInt( v, 10 ) || 0 ) ) } );
	return (
		<>
			<SelectControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Ingresso', 'mia-core' ) } value={ valore.tipo || '' } options={ [ { value: '', label: predefinito }, ...scelte( dati.tipi ) ] } onChange={ imposta( 'tipo' ) } />
			<TextControl __next40pxDefaultSize __nextHasNoMarginBottom type="number" label={ __( 'Durata (millisecondi)', 'mia-core' ) } placeholder={ String( dati.animazioni.durata ?? '' ) } value={ valore.durata ?? '' } onChange={ numero( 'durata' ) } />
			<TextControl __next40pxDefaultSize __nextHasNoMarginBottom type="number" label={ __( 'Ritardo (millisecondi)', 'mia-core' ) } placeholder={ String( dati.animazioni.ritardo ?? '' ) } value={ valore.ritardo ?? '' } onChange={ numero( 'ritardo' ) } />
			<SelectControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Ripetizione', 'mia-core' ) } value={ valore.ripeti || '' } options={ [ { value: '', label: predefinito }, { value: 'si', label: __( 'A ogni passaggio', 'mia-core' ) }, { value: 'no', label: __( 'Una volta sola', 'mia-core' ) } ] } onChange={ imposta( 'ripeti' ) } />
		</>
	);
}

addFilter( 'blocks.registerBlockType', 'mia/animazione', ( settings, name ) =>
	ANIMATI.includes( name ) ? { ...settings, attributes: { ...settings.attributes, miaAnimazione: { type: 'object' } } } : settings
);

addFilter(
	'editor.BlockEdit',
	'mia/pannelli',
	createHigherOrderComponent(
		( BlockEdit ) => ( props ) => (
			<>
				<BlockEdit { ...props } />
				{ props.isSelected && conEvidenza( props.name ) && <PannelloEvidenza { ...props } /> }
				{ props.isSelected && ANIMATI.includes( props.name ) && (
					<InspectorControls>
						<PanelBody title={ __( 'Animazione', 'mia-core' ) } initialOpen={ false }>
							<CampiAnimazione valore={ props.attributes.miaAnimazione } predefinito={ __( 'Come la pagina', 'mia-core' ) } onChange={ ( v ) => props.setAttributes( { miaAnimazione: senzaVuoti( v ) } ) } />
						</PanelBody>
					</InspectorControls>
				) }
			</>
		),
		'conPannelliMIA'
	)
);

/* ---------- Animazioni della pagina ---------- */
function PannelloPagina() {
	const tipo = useSelect( ( select ) => select( editorStore ).getCurrentPostType(), [] );
	const supporta = useSelect( ( select ) => !! select( coreStore ).getPostType( tipo )?.supports?.[ 'custom-fields' ], [ tipo ] );
	const [ meta, setMeta ] = useEntityProp( 'postType', tipo, 'meta' );
	if ( ! [ 'page', 'post', 'portfolio' ].includes( tipo ) || ! supporta || ! meta ) {
		return null;
	}
	return (
		<PluginDocumentSettingPanel name="mia-animazioni" title={ __( 'Animazioni della pagina', 'mia-core' ) }>
			<CampiAnimazione valore={ meta.mia_animazione || {} } predefinito={ __( 'Come il sito', 'mia-core' ) } onChange={ ( v ) => setMeta( { ...meta, mia_animazione: senzaVuoti( v ) || {} } ) } />
		</PluginDocumentSettingPanel>
	);
}
registerPlugin( 'mia-pagina', { render: PannelloPagina } );

/* ---------- Copertina della pagina ---------- */
function PannelloCopertina() {
	const { tipo, template } = useSelect( ( select ) => ( { tipo: select( editorStore ).getCurrentPostType(), template: select( editorStore ).getEditedPostAttribute( 'template' ) } ), [] );
	const [ meta, setMeta ] = useEntityProp( 'postType', tipo, 'meta' );
	const [ evidenza ] = useEntityProp( 'postType', tipo, 'featured_media' );
	const scelta = meta?.mia_copertina || {};
	const id = scelta.tipo === 'foto' ? scelta.foto : evidenza;
	const foto = useSelect( ( select ) => ( id ? select( coreStore ).getEntityRecord( 'postType', 'attachment', id )?.source_url : '' ), [ id ] );
	if ( ! [ 'page', 'post', 'portfolio' ].includes( tipo ) || ! meta || template === 'pagina-libera' ) {
		return null;
	}
	const imposta = ( v ) => setMeta( { ...meta, mia_copertina: senzaVuoti( { ...scelta, ...v } ) || {} } );
	return (
		<PluginDocumentSettingPanel name="mia-copertina" title={ __( 'Copertina', 'mia-core' ) }>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Sfondo del titolo', 'mia-core' ) }
				value={ scelta.tipo || '' }
				options={ [ { value: '', label: __( 'Immagine in evidenza', 'mia-core' ) }, { value: 'foto', label: __( 'Un’altra foto', 'mia-core' ) }, { value: 'cielo', label: __( 'Cielo di notte, senza foto', 'mia-core' ) } ] }
				help={ __( 'Con una locandina in evidenza scegli il cielo: il titolo resta leggibile e la locandina si vede negli elenchi.', 'mia-core' ) }
				onChange={ ( v ) => imposta( { tipo: v } ) }
			/>
			{ scelta.tipo === 'foto' && (
				<MediaUploadCheck>
					<MediaUpload allowedTypes={ [ 'image' ] } value={ scelta.foto } onSelect={ ( m ) => imposta( { foto: m.id } ) } render={ ( { open } ) => <Button __next40pxDefaultSize variant="secondary" onClick={ open }>{ scelta.foto ? __( 'Cambia foto', 'mia-core' ) : __( 'Scegli foto', 'mia-core' ) }</Button> } />
				</MediaUploadCheck>
			) }
			{ scelta.tipo !== 'cielo' && foto && <FocalPointPicker __nextHasNoMarginBottom label={ __( 'Punto focale', 'mia-core' ) } url={ foto } value={ { x: scelta.x ?? 0.5, y: scelta.y ?? 0.5 } } onChange={ ( { x, y } ) => imposta( { x, y } ) } /> }
		</PluginDocumentSettingPanel>
	);
}
registerPlugin( 'mia-copertina', { render: PannelloCopertina } );

/* ---------- Parola chiave: è il corsivo, con un pulsante suo ---------- */
registerFormatType( 'mia/parola-chiave', {
	title: __( 'Parola chiave', 'mia-core' ),
	tagName: 'em',
	className: 'mia-chiave',
	edit: ( { value, onChange, isActive } ) => (
		<RichTextToolbarButton icon="art" title={ __( 'Parola chiave', 'mia-core' ) } isActive={ isActive } onClick={ () => onChange( toggleFormat( value, { type: 'mia/parola-chiave' } ) ) } />
	),
} );

/* ---------- Collegamenti ---------- */
const perAttributo = ( v, attributo ) => ( attributo === 'url' ? v.url : v.url && attributo === 'content' ? `<a href="${ v.url }">${ v.html }</a>` : v.html );
const elenco = ( voci ) => Object.entries( voci ).map( ( [ campo, label ] ) => ( { label, type: 'string', args: { campo } } ) );
const valori = ( bindings, leggi ) => Object.fromEntries( Object.entries( bindings ).map( ( [ attributo, b ] ) => [ attributo, leggi( b.args?.campo, attributo ) ] ) );

registerBlockBindingsSource( {
	name: 'mia/sito',
	getValues: ( { bindings } ) => valori( bindings, ( campo, attributo ) => ( dati.sito[ campo ] ? perAttributo( dati.sito[ campo ], attributo ) : campo ) ),
	getFieldsList: () => elenco( Object.fromEntries( Object.entries( dati.sito ).map( ( [ k, v ] ) => [ k, v.etichetta ] ) ) ),
} );
registerBlockBindingsSource( {
	name: 'mia/campo',
	usesContext: [ 'postId', 'postType' ],
	getValues: ( { bindings, select, context } ) => {
		const acf = context?.postId && select( coreStore ).getEditedEntityRecord( 'postType', context.postType, context.postId )?.acf;
		return valori( bindings, ( campo ) => acf?.[ campo ] || dati.campi[ campo ] || campo );
	},
	getFieldsList: () => elenco( dati.campi ),
} );
