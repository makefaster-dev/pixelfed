#!/usr/bin/env node
/**
 * Emit precompressed siblings (.gz, and .br when supported) next to the
 * compressible static assets in public/, so web servers configured with
 * gzip_static / brotli_static can serve them without compressing on the fly.
 *
 * Run automatically after `npm run production`, or manually:
 *   node resources/scripts/precompress.mjs
 */
import { promises as fs } from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../public');
const dirs = ['js', 'css', 'fonts', 'vendor', '.'];
const exts = new Set(['.js', '.css', '.svg', '.json', '.map', '.txt', '.xml', '.ico', '.webmanifest']);
const minBytes = 1024;

const gzip = (buf) => zlib.gzipSync(buf, { level: 9 });
const brotli = (buf) =>
    zlib.brotliCompressSync(buf, {
        params: {
            [zlib.constants.BROTLI_PARAM_QUALITY]: 11,
            [zlib.constants.BROTLI_PARAM_SIZE_HINT]: buf.length,
        },
    });

async function* walk(dir, recurse) {
    let entries;
    try {
        entries = await fs.readdir(dir, { withFileTypes: true });
    } catch {
        return;
    }
    for (const entry of entries) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) {
            if (recurse) yield* walk(full, true);
        } else {
            yield full;
        }
    }
}

let files = 0;
let saved = 0;
for (const dir of dirs) {
    const base = path.join(root, dir);
    for await (const file of walk(base, dir !== '.')) {
        if (!exts.has(path.extname(file))) continue;
        const buf = await fs.readFile(file);
        if (buf.length < minBytes) continue;
        const gz = gzip(buf);
        const br = brotli(buf);
        await fs.writeFile(`${file}.gz`, gz);
        await fs.writeFile(`${file}.br`, br);
        files += 1;
        saved += buf.length - Math.min(gz.length, br.length);
    }
}
console.log(`precompress: ${files} assets, ${(saved / 1024 / 1024).toFixed(1)} MB saved at best codec`);
