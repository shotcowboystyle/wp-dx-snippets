#!/usr/bin/env node
// Static PSR-4 check across every package, no PHP needed:
//   1. each src file's `namespace` + class name matches the path its package's
//      psr-4 map would load it from (else: "class not found" at runtime);
//   2. each `use Shotcowboystyle\…` class import resolves to a file in some
//      package (else: fatal on first use);
//   3. that providing package is declared in composer `require` (else: works
//      here by accident, breaks when installed alone).
// Exit 1 on any finding.
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';
import { loadPackages } from './workspace.mjs';

const ROOT = process.env.WS_ROOT ?? new URL('..', import.meta.url).pathname;
const VENDOR_NS = 'Shotcowboystyle\\';

const walk = (dir) =>
  readdirSync(dir).flatMap((name) => {
    const p = join(dir, name);
    if (name === 'vendor' || name === 'node_modules') return [];
    return statSync(p).isDirectory() ? walk(p) : name.endsWith('.php') ? [p] : [];
  });

const pkgs = loadPackages().map((p) => ({
  ...p,
  root: join(ROOT, 'packages', p.dir),
  psr4: Object.entries(p.composer.autoload?.['psr-4'] ?? {}),
  // suggest counts: optional deps guarded by class_exists() at runtime.
  requires: new Set([...Object.keys(p.composer.require ?? {}), ...Object.keys(p.composer.suggest ?? {})]),
}));

// Longest prefix first so Shotcowboystyle\S3Signer\ beats Shotcowboystyle\S3\.
const prefixes = pkgs
  .flatMap((p) => p.psr4.map(([ns, dir]) => ({ ns, dir, pkg: p })))
  .sort((a, b) => b.ns.length - a.ns.length);

function resolve(fqcn) {
  const hit = prefixes.find((x) => fqcn.startsWith(x.ns));
  if (!hit) return null;
  const file = join(hit.pkg.root, hit.dir, `${fqcn.slice(hit.ns.length).replaceAll('\\', '/')}.php`);
  return { pkg: hit.pkg, file, exists: existsSync(file) };
}

const findings = [];
for (const p of pkgs) {
  const files = existsSync(join(p.root, 'src')) ? walk(join(p.root, 'src')) : [];
  for (const file of files) {
    const src = readFileSync(file, 'utf8');
    const rel = relative(ROOT, file);
    const ns = src.match(/^namespace\s+([^;\s]+)\s*;/m)?.[1];
    const decl = src.match(/^\s*(?:(?:final|abstract|readonly)\s+)*(?:class|trait|interface|enum)\s+(\w+)/m)?.[1];

    if (ns && decl && p.psr4.length) {
      const r = resolve(`${ns}\\${decl}`);
      if (!r || r.pkg !== p || relative(ROOT, r.file) !== rel) {
        findings.push(`${rel}: declares ${ns}\\${decl}, which PSR-4 would not load from this file`);
      }
    }

    for (const [, fqcn] of src.matchAll(/^use\s+(?!function\b|const\b)\\?([\w\\]+)(?:\s+as\s+\w+)?\s*;/gm)) {
      if (!fqcn.startsWith(VENDOR_NS)) continue;
      const r = resolve(fqcn);
      // Imports of namespaces (no class file) are legal only for sub-namespaces; skip if a dir exists.
      if (!r) findings.push(`${rel}: imports ${fqcn}, no package provides that namespace`);
      else if (!r.exists && !existsSync(r.file.slice(0, -4))) findings.push(`${rel}: imports ${fqcn}, file missing`);
      else if (r.pkg !== p && !p.requires.has(r.pkg.name)) {
        findings.push(`${rel}: imports ${fqcn} from ${r.pkg.name}, not in composer require`);
      }
    }
  }
}

if (findings.length) {
  console.log(findings.join('\n'));
  console.log(`\n${findings.length} namespace problem(s)`);
  process.exit(1);
}
console.log(`namespaces OK (${pkgs.length} packages)`);
