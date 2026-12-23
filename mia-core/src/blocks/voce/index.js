import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, RichText, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Foto, posizione } from '../../comune/editor';

function Edit( { attributes: { titolo, immagine, focale, aperta }, setAttributes } ) {
	const f = focale?.x === undefined ? undefined : focale;
	const testo = useInnerBlocksProps( { className: 'mia-voce__testo' }, { template: [ [ 'core/paragraph', { placeholder: __( 'Testo della voce', 'mia-core' ) } ] ] } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Voce', 'mia-core' ) }>
					<Foto etichetta={ __( 'Foto', 'mia-core' ) } valore={ immagine } onChange={ ( v ) => setAttributes( { immagine: v } ) } focale={ f } onFocale={ ( v ) => setAttributes( { focale: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Aperta all’inizio', 'mia-core' ) } checked={ aperta } onChange={ ( v ) => setAttributes( { aperta: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'mia-voce is-editor' } ) }>
				{ immagine?.url ? <img src={ immagine.url } alt="" style={ { objectPosition: posizione( f ) } } /> : <div className="mia-voce__manca">{ __( 'Scegli la foto dal pannello', 'mia-core' ) }</div> }
				<div>
					<RichText tagName="h3" className="mia-voce__titolo" value={ titolo } onChange={ ( v ) => setAttributes( { titolo: v } ) } placeholder={ __( 'Titolo della voce', 'mia-core' ) } />
					<div { ...testo } />
				</div>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
