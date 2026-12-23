import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Anteprima } from '../../comune/editor';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Finestre', 'mia-core' ) }>
					<RangeControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Finestre accese (%)', 'mia-core' ) } help={ __( 'Si accendono sul sito quando si arriva in fondo alla pagina.', 'mia-core' ) } min={ 0 } max={ 100 } value={ attributes.accese } onChange={ ( v ) => setAttributes( { accese: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Anteprima blocco={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
