import { Grid } from 'react-feather';
/**
 * WordPress.
 */
import { registerBlockType } from '@wordpress/blocks';
/**
 * yStandard.
 */
import { COLOR, CATEGORY } from '@aktk/blocks/config';
/**
 * Block
 */
// @ts-ignore
import metadata from './block.json';
import edit from './edit';
import save from './save';
import variations from './variations';
import { TEMPLATE } from './config';
import './style.scss';

export function registerColumnsBlock() {
	// @ts-ignore
	registerBlockType( metadata.name, {
		icon: (
			<Grid stroke={ COLOR.iconForeground } style={ { fill: 'none' } } />
		),
		category: CATEGORY.common,
		edit,
		save,
		example: {},
		variations,
		// WordPress 7.2以降はここで指定したテンプレートが使われる。7.2未満では無視される.
		template: TEMPLATE,
	} );
}

registerColumnsBlock();
