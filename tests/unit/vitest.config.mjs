/**
 * unit テスト用 Vitest 設定
 */
import { defineConfig } from 'vitest/config';
import { aktkAliases, reactPlugin, rootDir } from '../vitest.shared.mjs';

export default defineConfig( {
	root: rootDir,
	plugins: [ reactPlugin ],
	resolve: {
		alias: [
			...aktkAliases,
			// save のテストでは block-editor の実体を使わず、必要な関数だけの簡易モックに置き換える.
			{
				find: /^@wordpress\/block-editor$/,
				replacement: `${ rootDir }tests/unit/__mocks__/wordpress-block-editor.jsx`,
			},
		],
	},
	test: {
		environment: 'jsdom',
		environmentOptions: {
			jsdom: { url: 'http://localhost:10010/' },
		},
		globals: false,
		setupFiles: [ './tests/unit/setup.mjs' ],
		include: [
			'src/**/*.test.{js,jsx,ts,tsx}',
			'src/**/test/*.{js,jsx,ts,tsx}',
		],
		exclude: [ '**/node_modules/**', '**/__snapshots__/**' ],
	},
} );
