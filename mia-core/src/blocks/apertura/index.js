import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, RichText, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Foto, posizione } from '../../comune/editor';
import './style.scss';

const TEMPLATE = [ [ 'core/heading', { level: 1, placeholder: __( 'Titolo della prima schermata', 'mia-core' ) } ], [ 'core/buttons' ] ];

function Edit( { attributes, setAttributes } ) {
	const { immagine, focale, video, tratti, fiducia, casa, audio } = attributes;
	const imposta = ( k ) => ( v ) => setAttributes( { [ k ]: v } );
	const testi = useInnerBlocksProps( { className: 'mia-apertura__testi' }, { template: TEMPLATE } );
	const campo = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Foto', 'mia-core' ) }>
					<Foto etichetta={ __( 'Foto di sfondo', 'mia-core' ) } aiuto={ __( 'Si vede subito e resta quando il video non parte.', 'mia-core' ) } valore={ immagine } onChange={ imposta( 'immagine' ) } focale={ focale?.x === undefined ? undefined : focale } onFocale={ imposta( 'focale' ) } />
				</PanelBody>
				<PanelBody title={ __( 'Video', 'mia-core' ) }>
					<TextControl { ...campo } label={ __( 'Indirizzo del video su YouTube', 'mia-core' ) } help={ __( 'Parte da solo, senza audio, dopo il consenso ai cookie.', 'mia-core' ) } value={ video } onChange={ imposta( 'video' ) } />
					<TextControl { ...campo } label={ __( 'Tratti da mostrare, in secondi', 'mia-core' ) } help={ __( 'Per esempio: 43-73, 83-134. Vuoto: tutto il video.', 'mia-core' ) } value={ tratti } onChange={ imposta( 'tratti' ) } />
					<TextControl { ...campo } label={ __( 'Testo del link con l’audio', 'mia-core' ) } help={ __( 'Vuoto: il link non si mostra.', 'mia-core' ) } value={ audio } onChange={ imposta( 'audio' ) } />
				</PanelBody>
			</InspectorControls>
			<section { ...useBlockProps( { className: 'mia-apertura is-editor' } ) }>
				<div className="mia-apertura__scena">
					<div className="mia-apertura__casa">
						<div className="mia-apertura__film">{ immagine?.url && <img className="mia-apertura__foto" src={ immagine.url } alt="" style={ { objectPosition: posizione( focale?.x === undefined ? undefined : focale ) } } /> }</div>
						<div className="mia-apertura__velo"></div>
					</div>
					<div { ...testi } />
				</div>
				<div className="mia-apertura__frasi">
					<p>{ __( 'Le due frasi che compaiono accanto alla casa mentre si scorre:', 'mia-core' ) }</p>
					<RichText tagName="p" allowedFormats={ [] } value={ fiducia } onChange={ imposta( 'fiducia' ) } placeholder={ __( 'Prima frase', 'mia-core' ) } />
					<RichText tagName="p" allowedFormats={ [] } value={ casa } onChange={ imposta( 'casa' ) } placeholder={ __( 'Seconda frase', 'mia-core' ) } />
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
