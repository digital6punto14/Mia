import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { LinkImpostazioni, sito } from '../../comune/editor';
import './style.scss';

function Edit( { attributes: { dato, testo, cornice }, setAttributes } ) {
	const base = dato === 'cf' ? __( 'Copia il codice fiscale', 'mia-core' ) : __( 'Copia l’IBAN', 'mia-core' );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Dato', 'mia-core' ) }>
					<SelectControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Che cosa mostrare', 'mia-core' ) } value={ dato } options={ [ { label: __( 'IBAN', 'mia-core' ), value: 'iban' }, { label: __( 'Codice fiscale', 'mia-core' ), value: 'cf' } ] } onChange={ ( v ) => setAttributes( { dato: v } ) } />
					<TextControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Testo del pulsante', 'mia-core' ) } placeholder={ base } value={ testo } onChange={ ( v ) => setAttributes( { testo: v } ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Pulsante con cornice', 'mia-core' ) } checked={ cornice } onChange={ ( v ) => setAttributes( { cornice: v } ) } />
					<LinkImpostazioni />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'mia-dato' + ( cornice ? ' con-cornice' : '' ) } ) }>
				<span className="mia-dato__valore">{ sito.donazioni[ dato ] || __( 'Il dato manca: scrivilo in Impostazioni sito.', 'mia-core' ) }</span>
				<button type="button">{ testo || base }</button>
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
