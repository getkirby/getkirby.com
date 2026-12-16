import * as esbuild from "esbuild";

await esbuild.build({
	// print status information to the terminal
	logLevel: "info",

	entryPoints: [
		"public/assets/css/index.css",
		"public/assets/css/layouts/*.css",
		"public/assets/js/index.js",
		"public/assets/js/layouts/*.js",
		"public/assets/js/libraries/*.js",
		"public/assets/js/templates/*.js",
	],

	// export JS files as modules
	format: "esm",

	// handle imports
	bundle: true,

	// strip whitespace and comments
	minify: true,

	// create external sourcemaps and link them with a comment
	sourcemap: true,

	// embed SVG files (icons) into the output
	loader: {".svg": "dataurl"},

	// store output files in the dist folder, keep folder hierarchy
	outdir: "public/assets/dist",
	outbase: "public/assets",
});
