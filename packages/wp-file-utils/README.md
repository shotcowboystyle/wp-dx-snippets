# WordPress File Utilities

Path containment, MIME types and filename helpers for plugins that serve files.

## What it does

If your plugin hands users a file, the important question is whether the path
it was asked for is really inside the directory you meant. Getting that wrong
is how a download endpoint becomes an arbitrary file read.

`Path::within()` answers it properly — resolving symlinks and `..` before
comparing, rather than string-matching the prefix.

The rest is the surrounding work: what MIME type to send, whether a browser
would render it inline instead of downloading it, and changing an extension
without mangling a filename that contains dots.

## Features

- Check a path is genuinely inside a directory, after resolving `..` and symlinks
- Look up a MIME type, and the extension a MIME type should use
- Tell which types a browser renders inline, and which are unsafe to serve that way
- Decide whether a file should be forced to download
- Change a filename's extension without breaking `archive.2024.tar.gz`
- Convert between a filesystem path and its uploads URL

## Installation

```bash
composer require shotcowboystyle/wp-file-utils
```

## Quick start

```php
use Shotcowboystyle\FileUtils\MIME;
use Shotcowboystyle\FileUtils\Path;

// The check that matters: is the requested file really inside our directory?
if ( ! Path::within( $requested, $downloads_dir ) ) {
    wp_die( 'Not found', 404 );
}

// Never render an untrusted upload inline.
if ( MIME::is_dangerous_inline( $file ) ) {
    header( 'Content-Disposition: attachment' );
}

header( 'Content-Type: ' . MIME::of( $file ) );
```

## Requirements

- PHP 8.3 or later
- WordPress 7.1 or later

## License

GPL-2.0-or-later
