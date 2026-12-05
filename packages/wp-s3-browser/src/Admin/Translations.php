<?php
/**
 * Browser Translations
 *
 * The strings the browser's JavaScript needs, grouped the way it reads them:
 * S3BrowserGlobalConfig.i18n.<group>.<key>.
 *
 * @package     Shotcowboystyle\S3\Admin
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL2+
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\S3\Admin;

/**
 * Class Translations
 */
class Translations {

	/**
	 * Build the translation table.
	 *
	 * Called once per page load that enqueues the browser, so the strings are
	 * assembled on demand rather than held as a constant -- __() needs the
	 * text domain loaded, which it is not at class-definition time.
	 *
	 * @return array Strings grouped by area.
	 */
	public static function all(): array {
		return [
			'ui' => [
				'uploadFiles'    => __( 'Upload Files', 'shotcowboystyle' ),
				'or'             => __( 'or', 'shotcowboystyle' ),
				'waitForUploads' => __( 'Please wait for uploads to complete before closing', 'shotcowboystyle' ),
				'cancel'         => __( 'Cancel', 'shotcowboystyle' ),
				'close'          => __( 'Close', 'shotcowboystyle' ),
				'deleting'       => __( 'Deleting...', 'shotcowboystyle' ),
				'refreshing'     => __( 'Refreshing...', 'shotcowboystyle' ),
			],
			'files' => [
				'confirmDelete'    => implode( "\n\n", [
					__( 'Are you sure you want to delete "{filename}"?', 'shotcowboystyle' ),
					__( 'This action cannot be undone.', 'shotcowboystyle' ),
				] ),
				'deleteSuccess'    => __( 'File successfully deleted', 'shotcowboystyle' ),
				'deleteBreaksOne'  => __( 'One product sells this file. Deleting it will break that download for everyone who has already bought it.', 'shotcowboystyle' ),
				/* translators: %d: number of products selling the file */
				'deleteBreaksMany' => __( '%d products sell this file. Deleting it will break those downloads for everyone who has already bought them.', 'shotcowboystyle' ),
				'renameFile'       => __( 'Rename File', 'shotcowboystyle' ),
				'moveFile'         => __( 'Move File', 'shotcowboystyle' ),
				'insertUnavailable' => __( 'Could not add the file to this page automatically. Copy the path below and paste it into the file field.', 'shotcowboystyle' ),
				'oneSelected'      => __( '1 file selected', 'shotcowboystyle' ),
				/* translators: %d: number of files selected */
				'manySelected'     => __( '%d files selected', 'shotcowboystyle' ),
				/* translators: %1$d: number inserted, %2$d: number selected */
				'moveTo'           => __( 'Choose a folder to move this file into:', 'shotcowboystyle' ),
				'moveRoot'         => __( 'Bucket root', 'shotcowboystyle' ),
				'moveHere'         => __( 'Move here', 'shotcowboystyle' ),
				'movingFile'       => __( 'Moving file...', 'shotcowboystyle' ),
				'moveSuccess'      => __( 'File moved successfully', 'shotcowboystyle' ),
				'loadingFolders'   => __( 'Loading folders...', 'shotcowboystyle' ),
				'noSubfolders'     => __( 'No folders here', 'shotcowboystyle' ),
				'filenameLabel'    => __( 'Enter the new filename:', 'shotcowboystyle' ),
				'filenameHelp'     => __( 'Enter a new filename. The file extension will be preserved.', 'shotcowboystyle' ),
				'renameSuccess'    => __( 'File renamed successfully', 'shotcowboystyle' ),
				'renamingFile'     => __( 'Renaming file...', 'shotcowboystyle' ),
				'filenameRequired' => __( 'Filename is required', 'shotcowboystyle' ),
				'filenameInvalid'  => __( 'Filename contains invalid characters', 'shotcowboystyle' ),
				'filenameTooLong'  => __( 'Filename is too long', 'shotcowboystyle' ),
				'filenameSame'     => __( 'The new filename is the same as the current filename', 'shotcowboystyle' ),
				'referencedByOne'  => __( 'One product links to this file', 'shotcowboystyle' ),
				/* translators: %d: number of products linking to the file */
				'referencedByMany' => __( '%d products link to this file', 'shotcowboystyle' ),
				'referencesUpdated' => __( 'Their links will be updated to the new name automatically.', 'shotcowboystyle' ),
			],
			'folders' => [
				'newFolder'                 => __( 'New Folder', 'shotcowboystyle' ),
				'createFolder'              => __( 'Create Folder', 'shotcowboystyle' ),
				'folderName'                => __( 'Folder Name', 'shotcowboystyle' ),
				'folderNamePlaceholder'     => __( 'Enter folder name', 'shotcowboystyle' ),
				'folderNameHelp'            => __( 'Enter a name for the new folder. Use only letters, numbers, spaces, dots, hyphens, and underscores.', 'shotcowboystyle' ),
				'createFolderSuccess'       => __( 'Folder "{name}" created successfully', 'shotcowboystyle' ),
				'creatingFolder'            => __( 'Creating folder...', 'shotcowboystyle' ),
				'folderNameRequired'        => __( 'Folder name is required', 'shotcowboystyle' ),
				'folderNameTooLong'         => __( 'Folder name cannot exceed 63 characters', 'shotcowboystyle' ),
				'folderNameInvalidChars'    => __( 'Folder name can only contain letters, numbers, spaces, dots, hyphens, and underscores', 'shotcowboystyle' ),
				'folderNameStartEnd'        => __( 'Folder name cannot start or end with dots or hyphens', 'shotcowboystyle' ),
				'folderNameConsecutiveDots' => __( 'Folder name cannot contain consecutive dots', 'shotcowboystyle' ),
				'confirmDeleteFolder'       => implode( "\n\n", [
					__( 'Are you sure you want to delete the folder "{foldername}" and all its contents?', 'shotcowboystyle' ),
					__( 'This action cannot be undone.', 'shotcowboystyle' ),
				] ),
				'deleteFolderSuccess'       => __( 'Folder successfully deleted', 'shotcowboystyle' ),
				'deletingFolderProgress'    => __( 'Deleting folder "{name}"...', 'shotcowboystyle' ),
				'folderDeletedSuccess'      => __( 'Folder deleted successfully!', 'shotcowboystyle' ),
				'opening'                   => __( 'Opening...', 'shotcowboystyle' ),
				'folderOpenError'           => __( 'Failed to open folder', 'shotcowboystyle' ),
			],
			'buckets' => [
				// Modal titles and actions
				'detailsTitle'           => __( 'Bucket Details: {bucket}', 'shotcowboystyle' ),
				'browseBucket'           => __( 'Browse Bucket', 'shotcowboystyle' ),
				'revokeCorsRules'        => __( 'Revoke CORS Rules', 'shotcowboystyle' ),
				'loadingDetails'         => __( 'Loading bucket details...', 'shotcowboystyle' ),
				'loadDetailsError'       => __( 'Failed to load bucket details: {message}', 'shotcowboystyle' ),
				'manualCorsSetup'        => __( 'Manual CORS Setup Instructions', 'shotcowboystyle' ),
				'refreshPage'            => __( 'Refresh Page', 'shotcowboystyle' ),

				// Basic information
				'region'                 => __( 'Region:', 'shotcowboystyle' ),
				'created'                => __( 'Created:', 'shotcowboystyle' ),
				'provider'               => __( 'Provider:', 'shotcowboystyle' ),
				'uploadReady'            => __( 'Upload Ready:', 'shotcowboystyle' ),
				'yes'                    => __( 'Yes', 'shotcowboystyle' ),
				'no'                     => __( 'No', 'shotcowboystyle' ),

				// CORS configuration
				'permissions'            => __( 'Permissions', 'shotcowboystyle' ),
				'recommendations'        => __( 'Recommendations', 'shotcowboystyle' ),

				// CORS setup process
				'corsSetupConfirm'       => implode( "\n", [
					__( 'Set up CORS (Cross-Origin Resource Sharing) for bucket "{bucket}"?', 'shotcowboystyle' ),
					'',
					__( 'This will:', 'shotcowboystyle' ),
					__( '• Enable file uploads from web browsers', 'shotcowboystyle' ),
					__( '• Allow cross-origin access from this domain: {origin}', 'shotcowboystyle' ),
					__( '• Configure secure upload permissions', 'shotcowboystyle' ),
					'',
					__( 'This is required for uploads to work.', 'shotcowboystyle' ),
				] ),
				'settingUpCors'          => __( 'Setting up CORS configuration...', 'shotcowboystyle' ),
				'corsSetupSuccess'       => __( 'CORS successfully configured for bucket "{bucket}"', 'shotcowboystyle' ),
				'corsSetupError'         => __( 'Failed to setup CORS: {message}', 'shotcowboystyle' ),

				// Manual CORS setup
				's3CompatibleProvider'   => __( 'S3 Compatible Provider', 'shotcowboystyle' ),
				'autoSetupFailed'        => __( 'CORS needs to be set up in your provider\'s console.', 'shotcowboystyle' ),
				'manualSetupInstruction' => __( 'You can set up CORS manually through your {provider} console or API.', 'shotcowboystyle' ),
				'requiredCorsConfig'     => __( 'Required CORS Configuration:', 'shotcowboystyle' ),
				'addCorsRule'            => __( 'Add this minimal CORS rule to bucket {bucket}:', 'shotcowboystyle' ),
				'whatRuleDoes'           => __( 'What This Rule Does:', 'shotcowboystyle' ),
				'putMethodOnly'          => __( 'PUT method only:', 'shotcowboystyle' ),
				'putMethodDesc'          => __( 'Enables secure file uploads via presigned URLs', 'shotcowboystyle' ),
				'minimalHeaders'         => __( 'Minimal headers:', 'shotcowboystyle' ),
				'minimalHeadersDesc'     => __( 'Only Content-Type and Content-Length for security', 'shotcowboystyle' ),
				'singleOrigin'           => __( 'Single origin:', 'shotcowboystyle' ),
				'singleOriginDesc'       => __( 'Restricts access to your domain only', 'shotcowboystyle' ),
				'oneHourCache'           => __( '1-hour cache:', 'shotcowboystyle' ),
				'oneHourCacheDesc'       => __( 'Reduces preflight requests', 'shotcowboystyle' ),
				'note'                   => __( 'Note:', 'shotcowboystyle' ),
				'configOptimized'        => __( 'This configuration is optimized for browser uploads only. All other operations (delete, list, etc.) are handled server-side and don\'t require additional CORS permissions.', 'shotcowboystyle' ),

				// CORS revocation
				'revokeConfirm'          => implode( "\n", [
					__( 'Are you sure you want to revoke all CORS rules for bucket "{bucket}"?', 'shotcowboystyle' ),
					'',
					__( 'This will:', 'shotcowboystyle' ),
					__( '• Disable file uploads from web browsers', 'shotcowboystyle' ),
					__( '• Prevent cross-origin access to bucket resources', 'shotcowboystyle' ),
					__( '• Require CORS to be reconfigured before uploads work again', 'shotcowboystyle' ),
					'',
					__( 'This cannot be undone automatically.', 'shotcowboystyle' ),
				] ),
				'revokingCors'           => __( 'Revoking CORS rules...', 'shotcowboystyle' ),
				'revokeSuccess'          => __( 'CORS rules successfully revoked for bucket "{bucket}"', 'shotcowboystyle' ),
				'revokeError'            => __( 'Failed to revoke CORS rules: {message}', 'shotcowboystyle' ),
			],
			'upload' => [
				'cancelUploadConfirm' => __( 'Are you sure you want to cancel "{filename}"?', 'shotcowboystyle' ),
				'uploadFailed'        => __( 'Upload failed:', 'shotcowboystyle' ),
				'uploadComplete'      => __( 'Uploads completed. Refreshing file listing...', 'shotcowboystyle' ),
				'corsError'           => __( 'CORS configuration error - Your bucket needs proper CORS settings to allow uploads from this domain.', 'shotcowboystyle' ),
				'networkError'        => __( 'Network error detected. Please check your internet connection and try again.', 'shotcowboystyle' ),
				'failedPresignedUrl'  => __( 'Failed to get upload URL', 'shotcowboystyle' ),
				'uploadFailedStatus'  => __( 'Upload failed with status', 'shotcowboystyle' ),
				'uploadCancelled'     => __( 'Upload cancelled', 'shotcowboystyle' ),
			],
			'validation' => [
				'validationFailed'    => __( 'File Validation Failed', 'shotcowboystyle' ),
				'invalidFileType'     => __( 'File type "{extension}" is not allowed', 'shotcowboystyle' ),
				'invalidMimeType'     => __( 'MIME type "{mimeType}" is not allowed', 'shotcowboystyle' ),
				'someFilesRejected'   => __( 'Uploading {accepted} files. {rejected} files were rejected due to validation errors.', 'shotcowboystyle' ),
				'connectionSuccess'   => __( 'Connection successful!', 'shotcowboystyle' ),
				'connectionFailed'    => __( 'Connection test failed', 'shotcowboystyle' ),
			],
			'loading' => [
				'loadingText'    => __( 'Loading...', 'shotcowboystyle' ),
				'loadMoreItems'  => __( 'Load More Items', 'shotcowboystyle' ),
				'networkError'   => __( 'Network error. Please try again.', 'shotcowboystyle' ),
				'testing'        => __( 'Testing...', 'shotcowboystyle' ),
				'testConnection' => __( 'Test Connection', 'shotcowboystyle' ),
			],
			'search' => [
				'noMatchesFound' => __( 'No matches found', 'shotcowboystyle' ),
				'noFilesFound'   => __( 'No files or folders found matching "{term}"', 'shotcowboystyle' ),
				'itemsMatch'     => __( '{visible} of {total} items match', 'shotcowboystyle' ),
			],
			'display' => [
				'singleItem'    => __( 'item', 'shotcowboystyle' ),
				'multipleItems' => __( 'items', 'shotcowboystyle' ),
				'moreAvailable' => __( ' (more available)', 'shotcowboystyle' ),
			],
			'cache' => [
				'cacheRefreshed' => __( 'Cache refreshed successfully', 'shotcowboystyle' ),
			],
			'copyLink' => [
				'copyLink'             => __( 'Copy Link', 'shotcowboystyle' ),
				'linkDuration'         => __( 'Link Duration (minutes)', 'shotcowboystyle' ),
				'linkDurationHelp'     => __( 'Enter how long the link should remain valid (1 minute to 7 days).', 'shotcowboystyle' ),
				'generatedLink'        => __( 'Generated Link', 'shotcowboystyle' ),
				'generateLinkFirst'    => __( 'Click Generate Link to create a shareable URL and copy it', 'shotcowboystyle' ),
				'generateLink'         => __( 'Generate Link', 'shotcowboystyle' ),
				'generatingLink'       => __( 'Generating link...', 'shotcowboystyle' ),
				'linkGenerated'        => __( 'Link generated successfully!', 'shotcowboystyle' ),
				'linkGeneratedSuccess' => __( 'Link generated successfully', 'shotcowboystyle' ),
				'linkExpiresAt'        => __( 'Link expires at: {time}', 'shotcowboystyle' ),
				'linkCopied'           => __( 'Link copied to clipboard.', 'shotcowboystyle' ),
				'copyFailed'           => __( 'Link ready. Press Ctrl/Cmd+C to copy it.', 'shotcowboystyle' ),
				'invalidDuration'      => __( 'Duration must be between 1 minute and 7 days (10080 minutes)', 'shotcowboystyle' ),
			],
			'fileDetails' => [
				'title'         => __( 'File Details', 'shotcowboystyle' ),
				'filename'      => __( 'Filename:', 'shotcowboystyle' ),
				'objectKey'     => __( 'Object Key:', 'shotcowboystyle' ),
				'size'          => __( 'Size:', 'shotcowboystyle' ),
				'bytes'         => __( 'bytes', 'shotcowboystyle' ),
				'mimeType'      => __( 'MIME Type:', 'shotcowboystyle' ),
				'category'      => __( 'Category:', 'shotcowboystyle' ),
				'storageClass'  => __( 'Storage Class:', 'shotcowboystyle' ),
				'etag'          => __( 'ETag:', 'shotcowboystyle' ),
				'multipart'     => __( 'Multipart', 'shotcowboystyle' ),
				'parts'         => __( 'parts', 'shotcowboystyle' ),
				'checksumInfo'  => __( 'Checksum Information', 'shotcowboystyle' ),
			],
			'checksum' => [
				'noChecksumAvailable' => __( 'No checksum available', 'shotcowboystyle' ),
				'none'                => __( 'None', 'shotcowboystyle' ),
				'md5Composite'        => __( 'MD5 (Composite)', 'shotcowboystyle' ),
				'md5'                 => __( 'MD5', 'shotcowboystyle' ),
				'compositeNote'       => __( 'Hash of hashes from {parts} - not directly verifiable against file content', 'shotcowboystyle' ),
				'directNote'          => __( 'Direct MD5 of file content - can be verified after download', 'shotcowboystyle' ),
				'multipleParts'       => __( 'multiple parts', 'shotcowboystyle' ),
			],
			'cors' => [
				'corsSetup'              => __( 'Setup CORS', 'shotcowboystyle' ),
				'corsError'              => __( 'Failed to configure CORS', 'shotcowboystyle' ),
			],
		];
	}
}
