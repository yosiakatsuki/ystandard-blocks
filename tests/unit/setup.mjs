/**
 * unit テスト用セットアップ
 */
import '@testing-library/jest-dom/vitest';
import { afterEach } from 'vitest';
import { cleanup } from '@testing-library/react';

// jsdom には ResizeObserver がなく、@wordpress/components の一部が使うため、何もしない代替を用意する.
if ( ! globalThis.ResizeObserver ) {
	globalThis.ResizeObserver = class {
		observe() {}
		unobserve() {}
		disconnect() {}
	};
}

// globals を無効にしているため、Testing Library の後片付けを明示的に登録する.
afterEach( cleanup );
