/**
 * Local preview server for the KJPS PHP site.
 *
 * Serves the repository through PHP 8.3 compiled to WebAssembly
 * (@php-wasm) against a SQLite mirror of database/kjohnpipla.sql produced by
 * build-db.py. Production keeps using MySQL/mysqli through include/db.php.
 *
 * Usage: npm install && npm start   ->  http://0.0.0.0:8080
 */
import http from 'node:http';
import path from 'node:path';
import fs from 'node:fs';
import { loadNodeRuntime, useHostFilesystem } from '@php-wasm/node';
import { PHP, PHPRequestHandler } from '@php-wasm/universal';

const PORT = Number(process.env.PORT || 8080);
const HOST = process.env.HOST || '0.0.0.0';
const ROOT = path.resolve(import.meta.dirname, '..');
const DOC_ROOT = ROOT; // php-wasm sees host paths after useHostFilesystem()

// The site reads these through include/db.php.
process.env.KJPS_DB_DRIVER = 'sqlite';
process.env.KJPS_SQLITE = path.join(ROOT, 'preview', 'data', 'kjps.sqlite');
process.env.KJPS_DEBUG = process.env.KJPS_DEBUG || '1';

if (!fs.existsSync(process.env.KJPS_SQLITE)) {
	console.error('Missing SQLite mirror. Run: python3 preview/build-db.py');
	process.exit(1);
}

const runtimeId = await loadNodeRuntime('8.3', {
	emscriptenOptions: { processId: 1 },
});
const php = new PHP(runtimeId);
useHostFilesystem(php);

// Make the Node environment visible to PHP (getenv reads the emscripten ENV,
// which is mirrored from process.env by the node loader).
try {
	php.writeFile(
		'/internal/shared/preview.ini',
		'variables_order = "EGPCS"\n'
	);
} catch (error) {
	console.warn('preview.ini not written:', error.message);
}

const handler = new PHPRequestHandler({
	php,
	documentRoot: DOC_ROOT,
	absoluteUrl: `http://localhost:${PORT}`,
});

const MIME_FALLBACK = {
	'.webmanifest': 'application/manifest+json',
	'.svg': 'image/svg+xml',
	'.woff2': 'font/woff2',
	'.woff': 'font/woff',
	'.ttf': 'font/ttf',
};

const server = http.createServer(async (req, res) => {
	const started = Date.now();
	try {
		const chunks = [];
		for await (const chunk of req) {
			chunks.push(chunk);
		}
		const body = Buffer.concat(chunks);
		const url = req.url || '/';

		const response = await handler.request({
			url,
			method: req.method || 'GET',
			headers: { ...req.headers },
			body: body.length ? body.toString('binary') : undefined,
		});

		const status = response.httpStatusCode || 200;
		const headers = response.headers || {};
		for (const [name, values] of Object.entries(headers)) {
			const list = Array.isArray(values) ? values : [values];
			for (const value of list) {
				if (value === undefined || value === null) continue;
				try {
					res.setHeader(name, value);
				} catch {
					/* skip invalid header */
				}
			}
		}
		if (!headers['content-type'] && !headers['Content-Type']) {
			const ext = path.extname(new URL(url, 'http://x').pathname);
			res.setHeader('content-type', MIME_FALLBACK[ext] || 'application/octet-stream');
		}
		res.setHeader('cache-control', 'no-store');
		res.statusCode = status;
		res.end(Buffer.from(response.bytes || []));
		const ms = Date.now() - started;
		if (req.method !== 'GET' || status >= 400) {
			console.log(`${req.method} ${url} -> ${status} (${ms}ms)`);
		}
	} catch (error) {
		console.error('Request failed:', error);
		res.statusCode = 500;
		res.setHeader('content-type', 'text/plain; charset=utf-8');
		res.end('Preview server error:\n' + (error?.stack || String(error)));
	}
});

server.listen(PORT, HOST, () => {
	console.log(`KJPS preview running on http://${HOST}:${PORT}`);
	console.log(`Document root: ${DOC_ROOT}`);
	console.log(`SQLite: ${process.env.KJPS_SQLITE}`);
});
