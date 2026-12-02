// Measures every element on every Test Index page with headless Chrome (DevTools protocol over Node's WebSocket):
// its box (position and size) and its computed spacing and type values. See README.md.
//
// node measure.mjs <run> [parallel=4] [entries=-] [widths=1400,768,375] [dirs=ltr,rtl]
//   run      a name for this run (e.g. before, after); files go to wp-content/uploads/pbf-snap/<run>-<entry>-<width>-<dir>.json
//   entries  comma-separated entry numbers of urls.json, or - for all
import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const SNAP = path.resolve(HERE, '../../../../uploads/pbf-snap');
const CHROME = process.env.CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const [run, concArg, onlyArg, widthsArg, dirsArg] = process.argv.slice(2);

if (!run) {
	console.log('node measure.mjs <run> [parallel] [entries|-] [widths|-] [dirs|-]');
	process.exit(1);
}

const conc = +(concArg || 4);
const only = onlyArg && onlyArg !== '-' ? onlyArg.split(',').map(Number) : null;
const widths = widthsArg && widthsArg !== '-' ? widthsArg.split(',').map(Number) : [1400, 768, 375];
const dirs = dirsArg && dirsArg !== '-' ? dirsArg.split(',') : ['ltr', 'rtl'];
const list = JSON.parse(fs.readFileSync(SNAP + '/urls.json', 'utf8'));
const port = 9300 + Math.floor(Math.random() * 500);
const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'pbf-measure-'));

const chrome = spawn(CHROME, [
	'--headless=new', `--remote-debugging-port=${port}`, `--user-data-dir=${profile}`,
	'--no-first-run', '--no-default-browser-check', '--disable-gpu', '--mute-audio', 'about:blank',
], { stdio: 'ignore' });

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
let ver;
for (let t = 0; t < 50 && !ver; t++) {
	try { ver = await (await fetch(`http://127.0.0.1:${port}/json/version`)).json(); } catch { await sleep(200); }
}
const ws = new WebSocket(ver.webSocketDebuggerUrl);
await new Promise((r) => (ws.onopen = r));
let id = 0;
const pending = new Map();
const listeners = new Set();
ws.onmessage = (ev) => {
	const m = JSON.parse(ev.data);
	if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id); } else listeners.forEach((l) => l(m));
};
const send = (method, params = {}, sessionId) => new Promise((res) => {
	const i = ++id; pending.set(i, res); ws.send(JSON.stringify({ id: i, method, params, sessionId }));
});

// Per element: "index|tag#id.classes|left,top,width,height|computed values". Pseudo-elements (::before, ::after)
// are read too, since icons and separators live there.
const PROPS = [
	'margin-top', 'margin-right', 'margin-bottom', 'margin-left',
	'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
	'row-gap', 'column-gap', 'top', 'right', 'bottom', 'left',
	'font-size', 'line-height', 'letter-spacing', 'font-family', 'width', 'height',
];
const collector = `(() => {
	const props = ${JSON.stringify(PROPS)};
	const skip = new Set(['SCRIPT','STYLE','NOSCRIPT','HEAD','META','LINK','TITLE','BR','TEMPLATE']);
	const sx = scrollX, sy = scrollY, lines = []; let n = 0;
	const css = (el, pseudo) => { const s = getComputedStyle(el, pseudo); return props.map((p) => s.getPropertyValue(p)).join(';'); };
	for (const el of document.querySelectorAll('body *')) {
		n++;
		if (skip.has(el.tagName) || (el.closest('svg') && el.tagName.toLowerCase() !== 'svg')) continue;
		const r = el.getBoundingClientRect();
		const cls = typeof el.className === 'string' && el.className.trim() ? '.' + el.className.trim().split(/\\s+/).slice(0, 3).join('.') : '';
		const box = [r.left + sx, r.top + sy, r.width, r.height].map((v) => Math.round(v * 10) / 10).join(',');
		let styles = css(el, null);
		for (const p of ['::before', '::after']) {
			if (getComputedStyle(el, p).content !== 'none') styles += ' ' + p + ' ' + css(el, p);
		}
		lines.push(n + '|' + el.tagName.toLowerCase() + (el.id ? '#' + el.id : '') + cls + '|' + box + '|' + styles);
	}
	return JSON.stringify({ meta: { url: location.href, sw: document.documentElement.scrollWidth, cw: document.documentElement.clientWidth, h: document.documentElement.scrollHeight, title: document.title }, lines });
})()`;

async function one(j) {
	const url = new URL(j.u);
	url.searchParams.set('pbf', j.d === 'rtl' ? (j.sw ? j.sw + '+rtl' : 'rtl') : (j.sw || 'off'));
	const { result: { targetId } } = await send('Target.createTarget', { url: 'about:blank' });
	const { result: { sessionId } } = await send('Target.attachToTarget', { targetId, flatten: true });
	await send('Page.enable', {}, sessionId);
	await send('Emulation.setDeviceMetricsOverride', { width: j.w, height: 1000, deviceScaleFactor: 1, mobile: false }, sessionId);
	let timedOut = false;
	const loaded = new Promise((res) => {
		const l = (m) => { if (m.sessionId === sessionId && m.method === 'Page.loadEventFired') { listeners.delete(l); res(); } };
		listeners.add(l);
		setTimeout(() => { timedOut = true; listeners.delete(l); res(); }, 20000);
	});
	await send('Page.navigate', { url: url.href }, sessionId);
	await loaded;
	await sleep(1200);
	const r = await send('Runtime.evaluate', { expression: collector, returnByValue: true }, sessionId);
	await send('Target.closeTarget', { targetId });
	const data = JSON.parse(r.result.result.value);
	data.meta.w = j.w; data.meta.d = j.d; data.meta.to = timedOut;
	fs.writeFileSync(`${SNAP}/${run}-${j.i}-${j.w}-${j.d}.json`, JSON.stringify(data));
	if (timedOut || /Bad Gateway|502/.test(data.meta.title)) throw new Error('timeout/502 ' + data.meta.title);
}

const jobs = [];
list.forEach(([u, sw], i) => { if (only && !only.includes(i)) return; widths.forEach((w) => dirs.forEach((d) => jobs.push({ i, u, sw, w, d }))); });
const failed = [];
let k = 0, done = 0;
const t0 = Date.now();
await Promise.all(Array.from({ length: conc }, async () => {
	while (k < jobs.length) {
		const j = jobs[k++];
		for (let attempt = 0; attempt < 3; attempt++) {
			try { await one(j); break; } catch (e) { if (attempt === 2) failed.push(`${j.i}-${j.w}-${j.d}: ${e.message}`); else await sleep(3000); }
		}
		if (++done % 50 === 0) console.log(`${done}/${jobs.length} ${Math.round((Date.now() - t0) / 1000)}s`);
	}
}));
console.log(`done ${done}/${jobs.length} in ${Math.round((Date.now() - t0) / 1000)}s, failed: ${failed.length}`);
failed.forEach((f) => console.log('  ' + f));
ws.close();
chrome.kill();
await sleep(500);
fs.rmSync(profile, { recursive: true, force: true });
process.exit(0);
