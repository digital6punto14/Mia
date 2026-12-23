import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Foto, posizione } from '../../comune/editor';

function Edit( { attributes: { testo, immagine, focale }, setAttributes } ) {
	const f = focale?.x === undefined ? undefined : focale;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Forma', 'mia-core' ) }>
					<Foto etichetta={ __( 'Foto', 'mia-core' ) } valore={ immagine } onChange={ ( v ) => setAttributes( { immagine: v } ) } focale={ f } onFocale={ ( v ) => setAttributes( { focale: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'mia-forma' } ) }>
				{ immagine?.url ? <img src={ immagine.url } alt="" style={ { objectPosition: posizione( f ) } } /> : <div className="mia-forma__manca">{ __( 'Scegli la foto dal pannello', 'mia-core' ) }</div> }
				<RichText tagName="p" value={ testo } onChange={ ( v ) => setAttributes( { testo: v } ) } placeholder={ __( 'Che cosa diventa', 'mia-core' ) } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
