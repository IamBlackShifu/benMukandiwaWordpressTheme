<?php
/** Standalone integrity checks for the governed demo dataset. */

define( 'ABSPATH', __DIR__ );
function home_url( string $path = '' ): string { return 'https://example.test' . $path; }

$data   = require dirname( __DIR__ ) . '/plugin/bm-core/demo/demo-content.php';
$counts = array();
$keys   = array();
$errors = array();

foreach ( $data['posts'] as $post ) {
	$counts[ $post['post_type'] ] = ( $counts[ $post['post_type'] ] ?? 0 ) + 1;
	if ( isset( $keys[ $post['key'] ] ) ) { $errors[] = 'Duplicate key: ' . $post['key']; }
	$keys[ $post['key'] ] = true;
	if ( in_array( $post['post_type'], array( 'bm_service', 'bm_speaking_topic', 'bm_book', 'bm_recognition' ), true ) && ( 'publish' !== $post['status'] || 'verified' !== ( $post['meta']['_bm_verification_status'] ?? '' ) ) ) { $errors[] = 'Approved record is not published and verified: ' . $post['key']; }
	if ( in_array( $post['post_type'], array( 'bm_testimonial', 'bm_organisation' ), true ) && 'publish' === $post['status'] ) { $errors[] = 'Governance placeholder is published: ' . $post['key']; }
	$template = $post['meta']['_wp_page_template'] ?? '';
	if ( $template && 'default' !== $template && ! is_file( dirname( __DIR__ ) . '/theme/benson-mukandiwa/' . $template ) ) { $errors[] = 'Missing template: ' . $template; }
}

$expected = array( 'page' => 15, 'bm_service' => 8, 'bm_book' => 11, 'bm_speaking_topic' => 4, 'bm_recognition' => 12, 'bm_testimonial' => 1, 'bm_organisation' => 1 );
foreach ( $expected as $type => $count ) {
	if ( ( $counts[ $type ] ?? 0 ) !== $count ) { $errors[] = sprintf( '%s count is %d; expected %d.', $type, $counts[ $type ] ?? 0, $count ); }
}

if ( $errors ) { fwrite( STDERR, implode( PHP_EOL, $errors ) . PHP_EOL ); exit( 1 ); }
ksort( $counts );
echo json_encode( $counts, JSON_PRETTY_PRINT ) . PHP_EOL;
echo 'Demo content integrity: valid' . PHP_EOL;
