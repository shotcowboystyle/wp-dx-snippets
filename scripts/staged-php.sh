#!/usr/bin/env bash
# lefthook pre-commit: syntax-check staged PHP, then run phpcs (lint + format
# check) for each package that owns one of those files.
set -euo pipefail
[ "$#" -eq 0 ] && exit 0

for f in "$@"; do php -l "$f" >/dev/null; done

filters=()
for pkg in $(printf '%s\n' "$@" | awk -F/ '($1 == "packages" || $1 == "examples") { print $2 }' | sort -u); do
  filters+=("--filter=@shotcowboystyle/$pkg")
done
[ "${#filters[@]}" -eq 0 ] && exit 0
pnpm exec turbo run lint format:check --output-logs=errors-only "${filters[@]}"
