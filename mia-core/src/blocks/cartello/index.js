import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { LinkImpostazioni, sito } from '../../comune/editor';
import './style.scss';

function Edit( { attributes: { punti, secondi }, setAttributes } ) {
	const props = useBlockProps( { className: 'mia-cartello' } );
	const [ sera ] = sito.sere;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Cartello', 'mia-core' ) }>
					<LinkImpostazioni />
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Pallini delle sere', 'mia-core' ) } checked={ punti } onChange={ ( v ) => setAttributes( { punti: v } ) } />
					<RangeControl __next40pxDefaultSize __nextHasNoMarginBottom label={ __( 'Gira ogni (secondi)', 'mia-core' ) } min={ 2 } max={ 15 } step={ 0.2 } value={ secondi } onChange={ ( v ) => setAttributes( { secondi: v } ) } />
				</PanelBody>
			</InspectorControls>
			<div { ...props }>
				{ sera ? (
					<div className="mia-cartello__gira">
						<svg className="mia-cartello__spago" viewBox="0 0 280 200" preserveAspectRatio="none" aria-hidden="true"><path d="M140 0 26 200M140 0 254 200" /></svg>
						<span className="mia-cartello__cartone">
							<b>{ sera.nome + ' ' + __( 'sera', 'mia-core' ) }</b>
							<span className="mia-cartello__zona">{ sera.zona }</span>
							{ punti && <span className="mia-cartello__punti">{ sito.sere.map( ( s, i ) => <i key={ i } className={ i ? '' : 'is-acceso' }></i> ) }</span> }
						</span>
					</div>
				) : (
					<p>{ __( 'Nessuna uscita serale: scrivile in Impostazioni sito.', 'mia-core' ) }</p>
				) }
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
