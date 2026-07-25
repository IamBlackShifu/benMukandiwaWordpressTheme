export default [
	{
		files: [ "theme/benson-mukandiwa/assets/src/js/**/*.js" ],
		languageOptions: {
			ecmaVersion: "latest",
			sourceType: "script",
			globals: {
				document: "readonly",
				window: "readonly",
			},
		},
		rules: {
			"no-undef": "error",
			"no-unused-vars": [ "error", { argsIgnorePattern: "^_" } ],
			"no-unreachable": "error",
		},
	},
];
