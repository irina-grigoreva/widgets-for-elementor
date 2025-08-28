<?php
/**
 * Image functions.
 *
 * @package Heartland
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'heartland_core_attachments_svg_support' ) ) {
	/**
	 * Hook to add 'image/svg' to the supported mime types.
	 *
	 * @param array $file_types Existing filetypes.
	 * @return array
	 */
	function heartland_core_attachments_svg_support( $file_types ) {
		$file_types['svg'] = 'image/svg';

		return $file_types;
	}
}

add_filter( 'upload_mimes', 'heartland_core_attachments_svg_support' );

if ( ! function_exists( 'heartland_core_add_to_media_library' ) ) {
	/**
	 * Adds an image path to the media library and returns the ID.
	 *
	 * @param string $file_path Path to a file.
	 * @param string $name Name to use for the file.
	 * @return int|null
	 */
	function heartland_core_add_to_media_library( $file_path, $name ) {
		if ( ! function_exists( 'wp_check_filetype' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}

		$basename   = basename( $file_path );
		$upload_dir = wp_upload_dir();
		$path       = $upload_dir['path'];
		$basedir    = $upload_dir['basedir'];

		if ( wp_mkdir_p( $path ) ) {
			$file = trailingslashit( $path ) . $basename;
		} else {
			$file = trailingslashit( $basedir ) . $basename;
		}

		copy( $file_path, $file );
		$wp_filetype = wp_check_filetype( $file, null );

		$attachment = array(
			'post_mime_type' => $wp_filetype['type'],
			'post_title'     => $name,
			'post_name'      => $name,
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $file );
		if ( $attach_id ) {
			$attach_data = wp_generate_attachment_metadata( $attach_id, $file );
			wp_update_attachment_metadata( $attach_id, $attach_data );

			return $attach_id;
		}

		return null;
	}
}
