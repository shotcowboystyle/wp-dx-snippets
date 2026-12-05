<?php
/**
 * WordPress stubs.
 *
 * @package Shotcowboystyle\FileUtils
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', sys_get_temp_dir() . '/fu-site/' );
}

if ( ! defined( 'WP_CONTENT_DIR' ) ) {
	define( 'WP_CONTENT_DIR', ABSPATH . 'wp-content' );
}

if ( ! function_exists( 'wp_normalize_path' ) ) {
	function wp_normalize_path( $path ) {
		$path = str_replace( '\\', '/', (string) $path );
		$path = preg_replace( '|(?<=.)/+|', '/', $path ) ?? $path;

		return str_starts_with( $path, '//' ) ? '/' . ltrim( $path, '/' ) : $path;
	}
}

if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( $value ) {
		return rtrim( (string) $value, '/\\' );
	}
}

if ( ! function_exists( 'trailingslashit' ) ) {
	function trailingslashit( $value ) {
		return untrailingslashit( $value ) . '/';
	}
}

if ( ! function_exists( 'home_url' ) ) {
	function home_url( $path = '' ) {
		return 'https://example.test/' . ltrim( (string) $path, '/' );
	}
}

if ( ! function_exists( 'content_url' ) ) {
	function content_url( $path = '' ) {
		return 'https://example.test/wp-content/' . ltrim( (string) $path, '/' );
	}
}

if ( ! function_exists( 'wp_upload_dir' ) ) {
	function wp_upload_dir() {
		return [
			'basedir' => WP_CONTENT_DIR . '/uploads',
			'baseurl' => 'https://example.test/wp-content/uploads',
		];
	}
}

if ( ! function_exists( 'sanitize_file_name' ) ) {
	function sanitize_file_name( $filename ) {
		$filename = str_replace( [ "\0", '/', '\\' ], '', (string) $filename );
		$filename = preg_replace( '/[^A-Za-z0-9 _.-]/', '', $filename ) ?? '';

		return trim( preg_replace( '/\s+/', '-', $filename ) ?? '', '.-' );
	}
}

/*
 * Core's own tables, copied. wp_check_filetype() reads the same list, so a
 * stub that invented one would be testing the stub.
 */
if ( ! function_exists( 'wp_get_mime_types' ) ) {
	/**
	 * Core's table, dumped from a running WordPress 7.1 rather than
	 * abbreviated.
	 *
	 * The abbreviation mattered: an earlier version of this stub knew 23 of
	 * core's 130 extensions, so the test asserting that MIME::EXTRA holds
	 * nothing core already knows was checking under a fifth of the claim. It
	 * passed with `7z`, `flac` and `heic` in the table, all three of which
	 * core answers for.
	 *
	 * Regenerate with:
	 *   foreach ( wp_get_mime_types() as $e => $t ) { ... }
	 */
	function wp_get_mime_types() {
		return [
			'jpg|jpeg|jpe'                             => 'image/jpeg',
			'gif'                                      => 'image/gif',
			'png'                                      => 'image/png',
			'bmp'                                      => 'image/bmp',
			'tiff|tif'                                 => 'image/tiff',
			'webp'                                     => 'image/webp',
			'avif'                                     => 'image/avif',
			'ico'                                      => 'image/x-icon',
			'heic'                                     => 'image/heic',
			'heif'                                     => 'image/heif',
			'heics'                                    => 'image/heic-sequence',
			'heifs'                                    => 'image/heif-sequence',
			'asf|asx'                                  => 'video/x-ms-asf',
			'wmv'                                      => 'video/x-ms-wmv',
			'wmx'                                      => 'video/x-ms-wmx',
			'wm'                                       => 'video/x-ms-wm',
			'avi'                                      => 'video/avi',
			'divx'                                     => 'video/divx',
			'flv'                                      => 'video/x-flv',
			'mov|qt'                                   => 'video/quicktime',
			'mpeg|mpg|mpe'                             => 'video/mpeg',
			'mp4|m4v'                                  => 'video/mp4',
			'ogv'                                      => 'video/ogg',
			'webm'                                     => 'video/webm',
			'mkv'                                      => 'video/x-matroska',
			'3gp|3gpp'                                 => 'video/3gpp',
			'3g2|3gp2'                                 => 'video/3gpp2',
			'txt|asc|c|cc|h|srt'                       => 'text/plain',
			'csv'                                      => 'text/csv',
			'tsv'                                      => 'text/tab-separated-values',
			'ics'                                      => 'text/calendar',
			'rtx'                                      => 'text/richtext',
			'css'                                      => 'text/css',
			'htm|html'                                 => 'text/html',
			'vtt'                                      => 'text/vtt',
			'dfxp'                                     => 'application/ttaf+xml',
			'mp3|m4a|m4b'                              => 'audio/mpeg',
			'aac'                                      => 'audio/aac',
			'ra|ram'                                   => 'audio/x-realaudio',
			'wav|x-wav'                                => 'audio/wav',
			'ogg|oga'                                  => 'audio/ogg',
			'flac'                                     => 'audio/flac',
			'mid|midi'                                 => 'audio/midi',
			'wma'                                      => 'audio/x-ms-wma',
			'wax'                                      => 'audio/x-ms-wax',
			'mka'                                      => 'audio/x-matroska',
			'rtf'                                      => 'application/rtf',
			'js'                                       => 'application/javascript',
			'pdf'                                      => 'application/pdf',
			'swf'                                      => 'application/x-shockwave-flash',
			'class'                                    => 'application/java',
			'tar'                                      => 'application/x-tar',
			'zip'                                      => 'application/zip',
			'gz|gzip'                                  => 'application/x-gzip',
			'rar'                                      => 'application/rar',
			'7z'                                       => 'application/x-7z-compressed',
			'exe'                                      => 'application/x-msdownload',
			'psd'                                      => 'application/octet-stream',
			'xcf'                                      => 'application/octet-stream',
			'doc'                                      => 'application/msword',
			'pot|pps|ppt'                              => 'application/vnd.ms-powerpoint',
			'wri'                                      => 'application/vnd.ms-write',
			'xla|xls|xlt|xlw'                          => 'application/vnd.ms-excel',
			'mdb'                                      => 'application/vnd.ms-access',
			'mpp'                                      => 'application/vnd.ms-project',
			'docx'                                     => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'docm'                                     => 'application/vnd.ms-word.document.macroEnabled.12',
			'dotx'                                     => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
			'dotm'                                     => 'application/vnd.ms-word.template.macroEnabled.12',
			'xlsx'                                     => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'xlsm'                                     => 'application/vnd.ms-excel.sheet.macroEnabled.12',
			'xlsb'                                     => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12',
			'xltx'                                     => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
			'xltm'                                     => 'application/vnd.ms-excel.template.macroEnabled.12',
			'xlam'                                     => 'application/vnd.ms-excel.addin.macroEnabled.12',
			'pptx'                                     => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
			'pptm'                                     => 'application/vnd.ms-powerpoint.presentation.macroEnabled.12',
			'ppsx'                                     => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
			'ppsm'                                     => 'application/vnd.ms-powerpoint.slideshow.macroEnabled.12',
			'potx'                                     => 'application/vnd.openxmlformats-officedocument.presentationml.template',
			'potm'                                     => 'application/vnd.ms-powerpoint.template.macroEnabled.12',
			'ppam'                                     => 'application/vnd.ms-powerpoint.addin.macroEnabled.12',
			'sldx'                                     => 'application/vnd.openxmlformats-officedocument.presentationml.slide',
			'sldm'                                     => 'application/vnd.ms-powerpoint.slide.macroEnabled.12',
			'onetoc|onetoc2|onetmp|onepkg'             => 'application/onenote',
			'oxps'                                     => 'application/oxps',
			'xps'                                      => 'application/vnd.ms-xpsdocument',
			'odt'                                      => 'application/vnd.oasis.opendocument.text',
			'odp'                                      => 'application/vnd.oasis.opendocument.presentation',
			'ods'                                      => 'application/vnd.oasis.opendocument.spreadsheet',
			'odg'                                      => 'application/vnd.oasis.opendocument.graphics',
			'odc'                                      => 'application/vnd.oasis.opendocument.chart',
			'odb'                                      => 'application/vnd.oasis.opendocument.database',
			'odf'                                      => 'application/vnd.oasis.opendocument.formula',
			'wp|wpd'                                   => 'application/wordperfect',
			'key'                                      => 'application/vnd.apple.keynote',
			'numbers'                                  => 'application/vnd.apple.numbers',
			'pages'                                    => 'application/vnd.apple.pages',
		];
	}
}

if ( ! function_exists( 'wp_check_filetype' ) ) {
	function wp_check_filetype( $filename, $mimes = null ) {
		$mimes = $mimes ?? wp_get_mime_types();

		foreach ( $mimes as $extensions => $type ) {
			if ( preg_match( '!\.(' . $extensions . ')$!i', (string) $filename, $found ) ) {
				return [ 'ext' => strtolower( $found[1] ), 'type' => $type ];
			}
		}

		return [ 'ext' => false, 'type' => false ];
	}
}
