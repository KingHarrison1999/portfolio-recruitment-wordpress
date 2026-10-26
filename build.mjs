// Minify assets/css/*.css and assets/js/*.js to .min files next to them (npm run build).
// The theme enqueues the .min copies; edit the originals.
import { readdirSync } from 'node:fs';
import { build } from 'esbuild';

const sources = ['assets/css', 'assets/js'].flatMap((dir) =>
	readdirSync(dir)
		.filter((name) => /\.(css|js)$/.test(name) && !/\.min\.(css|js)$/.test(name))
		.map((name) => `${dir}/${name}`)
);

for (const file of sources) {
	await build({
		entryPoints: [file],
		outfile: file.replace(/\.(css|js)$/, '.min.$1'),
		minify: true,
		target: ['chrome100', 'edge100', 'firefox100', 'safari15'],
		logLevel: 'warning',
	});
}
console.log(`Minified ${sources.length} files`);

// Sitewide stylesheets in cascade order, bundled into one request (see inc/enqueue.php).
const sitewide = ['fonts', 'tokens', 'base', 'components', 'layout', 'footer-bar'];
await build({
	stdin: { contents: sitewide.map((name) => `@import "./${name}.css";`).join('\n'), resolveDir: 'assets/css', loader: 'css' },
	bundle: true,
	external: ['*.woff2'], // Leave font URLs as written; the bundle sits next to the sources.
	outfile: 'assets/css/site.min.css',
	minify: true,
	target: ['chrome100', 'edge100', 'firefox100', 'safari15'],
	logLevel: 'warning',
});
console.log('Bundled site.min.css');
