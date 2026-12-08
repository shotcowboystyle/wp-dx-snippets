#!/usr/bin/env node
// Keeps the pnpm workspace in step with the Composer packages.
//
//   node scripts/workspace.mjs sync    write packages/*/ + examples/*/ package.json + composer path repos
//   node scripts/workspace.mjs report  print internal-dependency map grouped by depth (markdown)
//
// composer.json is the source of truth. package.json files are generated so
// turbo can order and cache per-package tasks; they are never published.
// examples/ are consumers of the packages: synced, never consumed as packages.
import { existsSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const ROOT = process.env.WS_ROOT ?? new URL('..', import.meta.url).pathname;
const PKGS = join(ROOT, 'packages');
const EXAMPLES = join(ROOT, 'examples');
const SCOPE = '@shotcowboystyle/';
const VENDOR = 'shotcowboystyle/';

// Composer scripts exposed as turbo tasks (same name on both sides).
const TASKS = ['test', 'test:js', 'lint', 'format', 'format:check'];

const readJson = (file) => JSON.parse(readFileSync(file, 'utf8'));
const writeJson = (file, data) => writeFileSync(file, `${JSON.stringify(data, null, 2)}\n`);

export function loadPackages(base = PKGS) {
  if (!existsSync(base)) return [];
  return readdirSync(base, { withFileTypes: true })
    .filter((d) => d.isDirectory() && existsSync(join(base, d.name, 'composer.json')))
    .map((d) => {
      const root = join(base, d.name);
      const composer = readJson(join(root, 'composer.json'));
      return { dir: d.name, root, name: composer.name, composer };
    })
    .sort((a, b) => a.dir.localeCompare(b.dir));
}

const internalRequires = (composer) =>
  Object.keys(composer.require ?? {}).filter((k) => k.startsWith(VENDOR));

function sync() {
  const pkgs = loadPackages();
  const byName = new Map(pkgs.map((p) => [p.name, p]));
  // Every sibling resolves locally as dev-main, whatever branch is checked out.
  const versions = Object.fromEntries(pkgs.map((p) => [p.name, 'dev-main']));

  const targets = [
    ...pkgs.map((p) => ({ ...p, repoUrl: '../*' })),
    ...loadPackages(EXAMPLES).map((p) => ({ ...p, repoUrl: '../../packages/*' })),
  ];

  for (const p of targets) {
    const dependencies = {};
    for (const req of internalRequires(p.composer)) {
      const dep = byName.get(req);
      if (dep) dependencies[SCOPE + dep.dir] = 'workspace:*';
    }

    const composerScripts = p.composer.scripts ?? {};
    const scripts = { 'composer:install': 'composer install --no-interaction --no-progress' };
    for (const task of TASKS) {
      if (!composerScripts[task]) continue;
      // Node-only JS tests run directly, so they don't need PHP installed.
      const direct = task === 'test:js' && typeof composerScripts[task] === 'string';
      scripts[task] = direct ? composerScripts[task] : `composer ${task}`;
    }

    const pkgJson = { name: SCOPE + p.dir, private: true, scripts };
    if (Object.keys(dependencies).length) pkgJson.dependencies = dependencies;
    writeJson(join(p.root, 'package.json'), pkgJson);

    // Swap per-package VCS repos for one path repo over the siblings.
    const repos = (p.composer.repositories ?? []).filter((r) => r.type !== 'vcs' && r.type !== 'path');
    repos.push({ type: 'path', url: p.repoUrl, options: { symlink: true, versions } });
    p.composer.repositories = repos;
    writeJson(join(p.root, 'composer.json'), p.composer);
  }
  console.log(`synced ${pkgs.length} packages, ${targets.length - pkgs.length} examples`);
}

function report() {
  const pkgs = loadPackages();
  const names = new Set(pkgs.map((p) => p.name));
  const deps = new Map(pkgs.map((p) => [p.name, internalRequires(p.composer)]));

  // Kahn's algorithm, grouped by dependency depth.
  const waves = [];
  const done = new Set();
  let left = pkgs.filter((p) => deps.get(p.name).length).map((p) => p.name);
  const needed = new Set([...deps.values()].flat());
  left = [...new Set([...left, ...[...needed].filter((n) => names.has(n))])];
  while (left.length) {
    const wave = left.filter((n) => deps.get(n).every((d) => done.has(d)));
    if (!wave.length && left.every((n) => deps.get(n).some((d) => !names.has(d)))) break;
    if (!wave.length) throw new Error(`dependency cycle among: ${left.join(', ')}`);
    wave.sort().forEach((n) => done.add(n));
    waves.push(wave);
    left = left.filter((n) => !done.has(n));
  }

  const out = [];
  waves.forEach((wave, i) => {
    out.push(`#### Wave ${i + 1}${i === 0 ? ' (no internal deps)' : ''}`, '');
    for (const n of wave) {
      const d = deps.get(n);
      out.push(`- [ ] \`${n}\`${d.length ? ` ← ${d.map((x) => `\`${x.replace(VENDOR, '')}\``).join(', ')}` : ''}`);
    }
    out.push('');
  });
  if (left.length) {
    out.push('#### Blocked: requires a package that is not in this repo', '');
    for (const n of left.sort()) {
      const gone = deps.get(n).filter((d) => !names.has(d));
      out.push(`- [ ] \`${n}\` ← missing ${gone.map((d) => `\`${d}\``).join(', ')}`);
    }
    out.push('');
  }
  console.log(out.join('\n'));
}

if (import.meta.url === `file://${process.argv[1]}`) {
  const cmd = process.argv[2];
  if (cmd === 'sync') sync();
  else if (cmd === 'report') report();
  else {
    console.error('usage: workspace.mjs sync|report');
    process.exit(1);
  }
}
