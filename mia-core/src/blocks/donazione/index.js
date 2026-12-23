import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { LinkImpostazioni } from '../../comune/editor';
import './style.scss';

function Edit( { attributes: { testo }, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'PayPal', 'mia-core' ) }>
					<LinkImpostazioni />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'mia-donazione' } ) }>
				<RichText tagName="span" className="wp-element-button" allowedFormats={ [] } value={ testo } onChange={ ( v ) => setAttributes( { testo: v } ) } placeholder={ __( 'Testo del pulsante', 'mia-core' ) } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
