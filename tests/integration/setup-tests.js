/**
 * integration テスト用セットアップ
 *
 * fixture-based test では実際の @wordpress/blocks を使って parse / serialize / validate を動かす。
 * テスト環境では edit 関数は呼ばれないが、save が間接ロードする WP パッケージのうち
 * 実体不要なものを最小モックに置き換える。
 */
import '@testing-library/jest-dom/vitest';
import { vi } from 'vitest';

global.fetch = vi.fn( () =>
	Promise.resolve( {
		json: () => Promise.resolve( {} ),
	} )
);
