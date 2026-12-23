import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, InspectorControls, RichText, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

const TEMPLATE = [ [ 'core/group', { className: 'mia-rifugio__intro' }, [ [ 'core/heading' ], [ 'core/paragraph' ] ] ], [ 'mia/forma' ], [ 'mia/forma' ] ];

function Edit( { attributes, setAttributes } ) {
	const { navigazione, numero, etichettaTitolo, etichettaTesto, etichettaLink } = attributes;
	const imposta = ( k ) => ( v ) => setAttributes( { [ k ]: v } );
	const campo = { __next40pxDefaultSize: true, __nextHasNoMarginBottom: true };
	const interni = useInnerBlocksProps( { className: 'mia-rifugio__interni' }, { template: TEMPLATE, allowedBlocks: [ 'mia/forma', 'core/group' ] } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Scorrimento', 'mia-core' ) }>
					<SelectControl
						{ ...campo }
						label={ __( 'Navigazione', 'mia-core' ) }
						value={ navigazione }
						options={ [
							{ label: __( 'Nessuna: si scorre e basta', 'mia-core' ), value: 'nessuna' },
							{ label: __( 'Pallini cliccabili', 'mia-core' ), value: 'punti' },
							{ label: __( 'Freccia «Scorri»', 'mia-core' ), value: 'freccia' },
							{ label: __( 'Pallini e freccia', 'mia-core' ), value: 'entrambi' },
						] }
						onChange={ imposta( 'navigazione' ) }
					/>
					<ToggleControl __nextHasNoMarginBottom label={ __( 'Numero della forma', 'mia-core' ) } checked={ numero } onChange={ imposta( 'numero' ) } />
				</PanelBody>
				<PanelBody title={ __( 'Cartellino alla fine', 'mia-core' ) }>
					<TextControl { ...campo } label={ __( 'Link', 'mia-core' ) } value={ etichettaLink } onChange={ imposta( 'etichettaLink' ) } help={ __( 'Per togliere il cartellino, cancella il suo titolo.', 'mia-core' ) } />
				</PanelBody>
			</InspectorControls>
			<section { ...useBlockProps( { className: 'mia-rifugio is-editor' } ) }>
				<div { ...interni } />
				<div className="mia-rifugio__etichetta">
					<span>
						<RichText tagName="b" allowedFormats={ [] } value={ etichettaTitolo } onChange={ imposta( 'etichettaTitolo' ) } placeholder={ __( 'Cartellino', 'mia-core' ) } />
						<RichText tagName="span" allowedFormats={ [] } value={ etichettaTesto } onChange={ imposta( 'etichettaTesto' ) } placeholder={ __( 'Testo piccolo', 'mia-core' ) } />
					</span>
				</div>
			</section>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
