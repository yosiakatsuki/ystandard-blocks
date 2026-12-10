module.exports = {
	plugins: {
		tailwindcss: {},
		autoprefixer: { grid: 'autoplace' },
		cssnano: {
			disable: [ 'colormin' ],
			options: {
				minifyFontValues: { removeQuotes: false },
			},
		},
		'css-declaration-sorter': { order: 'smacss' },
	},
};
