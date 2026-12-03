import js from '@eslint/js';

export default [
	js.configs.recommended,
	{
		files: ['adm/style/**/*.js', 'styles/**/*.js'],
		languageOptions: {
			ecmaVersion: 2015,
			sourceType: 'script',
			globals: {
				document: 'readonly',
				window: 'readonly',
			},
		},
	},
];
