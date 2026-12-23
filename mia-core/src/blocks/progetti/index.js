import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Anteprima, Scelta } from '../../comune/editor';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { formato, scelti, escludi, quanti, parole } = attributes;
	const imposta = ( k ) => ( v ) => setAttributes( { [ k ]: v } );
	const campo = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Progetti', 'mia-core' ) }>
					<SelectControl { ...campo } label={ __( 'Formato', 'mia-core' ) } value={ formato } options={ [ { label: __( 'Righe', 'mia-core' ), value: 'righe' }, { label: __( 'Griglia con le case', 'mia-core' ), value: 'griglia' } ] } onChange={ imposta( 'formato' ) } />
					<Scelta tipo="portfolio" etichetta={ __( 'Solo questi, in quest’ordine', 'mia-core' ) } aiuto={ __( 'Vuoto: tutti, nell’ordine delle schede.', 'mia-core' ) } valore={ scelti } onChange={ imposta( 'scelti' ) } />
					{ ! scelti.length && <Scelta tipo="portfolio" etichetta={ __( 'Tutti tranne questi', 'mia-core' ) } valore={ escludi } onChange={ imposta( 'escludi' ) } /> }
					{ ! scelti.length && <RangeControl { ...campo } label={ __( 'Quanti (0 = tutti)', 'mia-core' ) } min={ 0 } max={ 20 } value={ quanti } onChange={ imposta( 'quanti' ) } /> }
					<RangeControl { ...campo } label={ __( 'Parole del riassunto', 'mia-core' ) } min={ 5 } max={ 60 } value={ parole } onChange={ imposta( 'parole' ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Anteprima blocco={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
