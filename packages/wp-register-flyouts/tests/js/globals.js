// Every vendor-prefixed window global the flyout scripts read must be one
// something actually defines. A half-finished rename once left five component
// scripts reading window.ShotcowboystyleFlyouts while PHP published
// window.ShotcowboystyleFlyouts: a TypeError on load, and fields inside
// flyouts silently never initialised.
//
// Run: node tests/js/globals.js
'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const pkg = path.join(__dirname, '..', '..');
const walk = (dir) =>
  fs
    .readdirSync(dir, { withFileTypes: true })
    .flatMap((d) =>
      d.isDirectory() ? walk(path.join(dir, d.name)) : d.name.endsWith('.js') ? [path.join(dir, d.name)] : [],
    );

// Definers: this package's JS + PHP, and wp-field-kit (a composer dependency).
const fieldKit = [
  path.join(pkg, 'vendor/shotcowboystyle/wp-field-kit/assets/js/field-kit.js'),
  path.join(pkg, '../wp-field-kit/assets/js/field-kit.js'),
].find((f) => fs.existsSync(f));
assert.ok(fieldKit, 'wp-field-kit/assets/js/field-kit.js not found (vendor or sibling)');

const scripts = walk(path.join(pkg, 'assets/js'));
const definers = [...scripts, path.join(pkg, 'src/Manager.php'), fieldKit].map((f) => fs.readFileSync(f, 'utf8'));
const defined = (name) => definers.some((src) => new RegExp(`window\\.${name}\\s*=[^=]`).test(src));

let checked = 0;
for (const file of scripts) {
  const src = fs.readFileSync(file, 'utf8');
  for (const [, name] of src.matchAll(/window\.((?:Shotcowboystyle)\w*)/g)) {
    checked++;
    assert.ok(defined(name), `${path.relative(pkg, file)} reads window.${name}, which nothing defines`);
  }
}
assert.ok(checked > 0, 'no prefixed globals found: the regex or the asset layout changed');
console.log(`OK (${checked} global reads checked)`);
