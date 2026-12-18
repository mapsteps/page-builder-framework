/**
 * Build the theme's shipped styles and scripts (dev only, never shipped).
 *
 *     pnpm build:assets                      Build into css/min/ and js/min/.
 *     pnpm build:assets -- --out=<folder>    Build into <folder>/css/min/ and <folder>/js/min/ instead, e.g. to compare.
 *
 * Every file the theme loads from css/min/ and js/min/ is built from one source file below. A new stylesheet or
 * script is added to these lists.
 *
 * Styles: Sass, then Lightning CSS (browser prefixes for the targets below, minified). Links to images and fonts stay
 * exactly as written in the source (they are written relative to css/min/).
 * Scripts: Vite (one file each, imports bundled, minified), as the Customizer build.
 */
import { build } from "vite";
import { compile } from "sass-embedded";
import { transform } from "lightningcss";
import { mkdirSync, writeFileSync } from "node:fs";
import { basename, dirname, join, relative, resolve } from "node:path";
import { fileURLToPath } from "node:url";
import { getViteConfig } from "./build-utils.mjs";

const root = resolve(dirname(fileURLToPath(import.meta.url)), "..");
const outArg = process.argv.find((arg) => arg.startsWith("--out="));
const outRoot = outArg ? resolve(root, outArg.slice("--out=".length)) : root;

process.env.NODE_ENV = "production";

// Source file -> built file name (<name>-min.css / <name>-min.js).
const styles = [
	"assets/scss/style.scss",
	"assets/scss/responsive.scss",
	"assets/scss/rtl.scss",
	"assets/scss/iconfont.scss",
	"assets/scss/edit-post.scss",
	"assets/scss/post-list.scss",
	"assets/edd/scss/edd.scss",
	"assets/edd/scss/edd-blocks.scss",
	"assets/woocommerce/scss/woocommerce.scss",
	"assets/woocommerce/scss/woocommerce-blocks.scss",
];

const scripts = [
	"assets/js/site.js",
	"assets/js/site-jquery.js",
	"assets/js/edit-post.js",
	"assets/js/post-list.js",
	"assets/js/activation-notice.js",
];

// Oldest browsers the styles get prefixes for (Lightning CSS writes versions as major << 16).
const targets = {
	chrome: 100 << 16,
	edge: 100 << 16,
	firefox: 100 << 16,
	safari: 15 << 16,
	ios_saf: 15 << 16,
	samsung: 18 << 16,
};

/**
 * Write characters outside ASCII (icon font codes, quotes) as CSS escapes ("\f102"), as in the source. Lightning CSS
 * prints them raw, and a browser that reads the file in another encoding than UTF-8 shows odd letters instead.
 *
 * @param {Uint8Array} code The minified CSS.
 * @return {string} The same CSS in plain ASCII.
 */
function escapeNonAscii(code) {
	return Buffer.from(code)
		.toString("utf8")
		.replace(/([^\x00-\x7f])([0-9a-f\s]?)/giu, (match, char, next) => `\\${char.codePointAt(0).toString(16)}${next ? " " : ""}${next}`);
}

/**
 * Build one stylesheet.
 *
 * @param {string} file   Source file, relative to the theme folder.
 * @param {string} outDir Output folder.
 */
function buildStyle(file, outDir) {
	const sassResult = compile(join(root, file), {
		style: "expanded",
		quietDeps: true,
		silenceDeprecations: ["import"],
	});

	const name = basename(file, ".scss");
	const { code } = transform({
		filename: `${name}.css`,
		code: Buffer.from(sassResult.css),
		minify: true,
		targets,
	});

	writeFileSync(join(outDir, `${name}-min.css`), escapeNonAscii(code));
	console.log(`✓ ${file}`);
}

/**
 * Build one script into the given folder.
 *
 * @param {string} file   Source file, relative to the theme folder.
 * @param {string} outDir Output folder.
 */
async function buildOne(file, outDir) {
	const config = getViteConfig(join(root, file), outDir, false);

	await build({
		...config,
		configFile: false,
		root,
		logLevel: "warn",
		build: { ...config.build, sourcemap: false },
	});

	console.log(`✓ ${file}`);
}

const cssDir = join(outRoot, "css/min");
const jsDir = join(outRoot, "js/min");

mkdirSync(cssDir, { recursive: true });
mkdirSync(jsDir, { recursive: true });

for (const file of styles) {
	buildStyle(file, cssDir);
}

// One at a time: Vite can't build several single-file bundles into one folder at once reliably.
for (const file of scripts) {
	await buildOne(file, jsDir);
}

console.log(`Done: ${relative(root, cssDir) || "."}, ${relative(root, jsDir) || "."}`);
