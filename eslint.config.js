import wpEslintPlugin from '@wordpress/eslint-plugin';

/**
 * Flat ESLint config (ESLint 9+).
 * Applies WordPress + recommended JS rules.
 */
export default [
	{
		ignores: [
			'node_modules/**',
			'vendor/**',
			'dist/**',
			'src/assets/js/ext/**',
			'**/*.min.js',
			'.aemi-modernization/**',
		],
	},
	...wpEslintPlugin.configs.recommended,
	{
		files: ['src/assets/js/**/*.js'],
		languageOptions: {
			ecmaVersion: 2024,
			sourceType: 'module',
			globals: {
				wp: 'readonly',
				jQuery: 'readonly',
			},
		},
	},
];
