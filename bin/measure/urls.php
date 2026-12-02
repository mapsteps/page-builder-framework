<?php
/**
 * Writes the list of pages to measure: every Test Index entry as [url without its switch, switch].
 *
 * Run in app/public (see README.md): php -d memory_limit=512M -d extension=mysqli -d mysqli.default_port=10047
 * wp-content/themes/page-builder-framework/bin/measure/urls.php
 *
 * @package Page Builder Framework
 */

$_SERVER['HTTP_HOST']   = 'pbfredo.local';
$_SERVER['REQUEST_URI'] = '/';

require 'wp-load.php';

$pbf_measure_dir  = WP_CONTENT_DIR . '/uploads/pbf-snap';
$pbf_measure_list = array();

wp_mkdir_p( $pbf_measure_dir );

foreach ( pbf_test_index_entries() as $pbf_measure_entries ) {
	foreach ( $pbf_measure_entries as $pbf_measure_entry ) {
		$pbf_measure_url    = remove_query_arg( 'pbf', pbf_test_index_url( $pbf_measure_entry[1], $pbf_measure_entry[2] ) );
		$pbf_measure_list[] = array( $pbf_measure_url, $pbf_measure_entry[2] );
	}
}

file_put_contents( $pbf_measure_dir . '/urls.json', wp_json_encode( $pbf_measure_list, JSON_UNESCAPED_SLASHES ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

echo count( $pbf_measure_list ) . " pages written to $pbf_measure_dir/urls.json\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
