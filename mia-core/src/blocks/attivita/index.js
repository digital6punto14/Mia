import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import './style.scss';

function Edit() {
	const props = useInnerBlocksProps( useBlockProps( { className: 'mia-attivita senza-foto is-editor' } ), { template: [ [ 'mia/voce', { aperta: true } ], [ 'mia/voce' ] ] } );
	return <div { ...props } />;
}

registerBlockType( metadata.name, { edit: Edit, save: () => <InnerBlocks.Content /> } );
