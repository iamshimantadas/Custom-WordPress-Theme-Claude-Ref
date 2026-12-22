<?php
defined( 'ABSPATH' ) || exit;

// Optional one-time setup. Safe when the demo-import folder has been deleted.
$avenix_importer = get_template_directory() . '/demo-import/importer.php';
if ( is_file( $avenix_importer ) ) {
	require $avenix_importer;
}
