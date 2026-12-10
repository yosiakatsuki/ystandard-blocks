/**
 * integration テスト用 Vitest 設定
 *
 * Gutenberg コアの fixture-based test と同等のテストを実行する。
 * tests/integration/fixtures/blocks/ 配下の HTML/JSON ペアを parse / serialize して比較する。
 */
import { defineConfig } from 'vitest/config';
import { aktkAliases, reactPlugin, rootDir } from '../vitest.shared.mjs';

export default defineConfig( {
	root: rootDir,
	plugins: [ reactPlugin ],
	resolve: {
		alias: aktkAliases,
	},
	test: {
		environment: 'jsdom',
		globals: false,
		setupFiles: [ './tests/integration/setup-tests.js' ],
		include: [ 'tests/integration/**/*.test.{js,jsx,ts,tsx}' ],
		server: {
			deps: {
				// @wordpress パッケージは import 属性なしで JSON を読み込むため、Node ではなく Vite で変換する.
				inline: [ /@wordpress\// ],
			},
		},
	},
} );
