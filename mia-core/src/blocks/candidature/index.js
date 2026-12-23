import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { BlockControls } from '@wordpress/block-editor';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import metadata from './block.json';
import { LinkImpostazioni, sito } from '../../comune/editor';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const [ aperte, mostra ] = useState( !! sito.aperte );
	const s = aperte ? 'Aperte' : 'Chiuse';
	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton isPressed={ aperte } onClick={ () => mostra( true ) }>{ __( 'Aperte', 'mia-core' ) }</ToolbarButton>
					<ToolbarButton isPressed={ ! aperte } onClick={ () => mostra( false ) }>{ __( 'Chiuse', 'mia-core' ) }</ToolbarButton>
				</ToolbarGroup>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Candidature', 'mia-core' ) }>
					<p>{ sito.aperte ? __( 'Ora sono aperte: sul sito si vede il testo «Aperte».', 'mia-core' ) : __( 'Ora sono chiuse: sul sito si vede il testo «Chiuse».', 'mia-core' ) }</p>
					<p>{ __( 'Con i due pulsanti sopra il blocco scrivi entrambe le versioni.', 'mia-core' ) }</p>
					<LinkImpostazioni />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'mia-candidature' } ) }>
				<RichText key={ 't' + s } tagName="p" value={ attributes[ 'testo' + s ] } onChange={ ( v ) => setAttributes( { [ 'testo' + s ]: v } ) } placeholder={ __( 'Testo', 'mia-core' ) } />
				<RichText key={ 'p' + s } tagName="span" className="wp-element-button" allowedFormats={ [] } value={ attributes[ 'pulsante' + s ] } onChange={ ( v ) => setAttributes( { [ 'pulsante' + s ]: v } ) } placeholder={ __( 'Pulsante', 'mia-core' ) } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
