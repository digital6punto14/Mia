import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Anteprima, Termine } from '../../comune/editor';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Quali loghi', 'mia-core' ) }>
					<Termine tassonomia="mia_tipo_sostenitore" etichetta={ __( 'Tipo', 'mia-core' ) } tutti={ __( 'Tutti', 'mia-core' ) } valore={ attributes.tipo } onChange={ ( v ) => setAttributes( { tipo: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Solo quelli con «Mostra in home»', 'mia-core' ) } checked={ attributes.soloHome } onChange={ ( v ) => setAttributes( { soloHome: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Anteprima blocco={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
