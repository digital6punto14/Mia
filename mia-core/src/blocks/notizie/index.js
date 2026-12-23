import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { Anteprima, Termine } from '../../comune/editor';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const { formato, quante, categoria, parole, eredita, vuoto } = attributes;
	const imposta = ( k ) => ( v ) => setAttributes( { [ k ]: v } );
	const campo = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Notizie', 'mia-core' ) }>
					<SelectControl { ...campo } label={ __( 'Formato', 'mia-core' ) } value={ formato } options={ [ { label: __( 'Righe con foto e testo', 'mia-core' ), value: 'righe' }, { label: __( 'Raggruppate per anno', 'mia-core' ), value: 'anni' } ] } onChange={ imposta( 'formato' ) } />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Segui la pagina', 'mia-core' ) } help={ __( 'Nell’elenco delle notizie e nelle categorie mostra le notizie di quella pagina.', 'mia-core' ) } checked={ eredita } onChange={ imposta( 'eredita' ) } />
					{ ! eredita && <Termine tassonomia="category" etichetta={ __( 'Categoria', 'mia-core' ) } tutti={ __( 'Tutte', 'mia-core' ) } valore={ categoria } onChange={ imposta( 'categoria' ) } /> }
					{ ! eredita && <RangeControl { ...campo } label={ __( 'Quante (0 = tutte)', 'mia-core' ) } min={ 0 } max={ 30 } value={ quante } onChange={ imposta( 'quante' ) } /> }
					{ formato === 'righe' && <RangeControl { ...campo } label={ __( 'Parole del riassunto', 'mia-core' ) } min={ 5 } max={ 60 } value={ parole } onChange={ imposta( 'parole' ) } /> }
					{ eredita && <TextControl { ...campo } label={ __( 'Testo se non c’è nulla', 'mia-core' ) } value={ vuoto } onChange={ imposta( 'vuoto' ) } /> }
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Anteprima blocco={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
