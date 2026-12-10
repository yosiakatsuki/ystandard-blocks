/**
 * unit / integration テストで共通の Vitest 設定
 */
import { fileURLToPath } from 'node:url';
import react from '@vitejs/plugin-react-swc';

export const rootDir = fileURLToPath( new URL( '../', import.meta.url ) );

/**
 * React の変換プラグイン
 *
 * src には JSX を含む .js ファイルがあり、webpack では問題なく扱えるため、
 * ファイル名は変えずにテスト側で JSX として読む。
 */
export const reactPlugin = react( {
	parserConfig( id ) {
		const path = id.split( '?' )[ 0 ];
		// TypeScript は拡張子で JSX の有無を判断する.
		if ( /\.m?ts$/.test( path ) ) {
			return { syntax: 'typescript', tsx: false };
		}
		if ( path.endsWith( '.tsx' ) ) {
			return { syntax: 'typescript', tsx: true };
		}
		// プロジェクト内の .js / .jsx は JSX を含む可能性があるものとして読む.
		if (
			/\.(jsx?|mjs)$/.test( path ) &&
			! path.includes( '/node_modules/' )
		) {
			return { syntax: 'ecmascript', jsx: true };
		}
		// node_modules 内の .js はそのまま Vite に任せる.
		return undefined;
	},
} );

/**
 * src 配下のパスの別名
 */
export const aktkAliases = [
	{ find: /^@aktk\/blocks\/(.+)/, replacement: `${ rootDir }src/blocks/$1` },
	{ find: /^@aktk\/blocks-old\/(.+)/, replacement: `${ rootDir }src/js/$1` },
	{
		find: /^@aktk\/block-components\/(.+)/,
		replacement: `${ rootDir }src/aktk-block-components/$1`,
	},
	{ find: /^@aktk\/(.+)/, replacement: `${ rootDir }src/js/$1` },
];
