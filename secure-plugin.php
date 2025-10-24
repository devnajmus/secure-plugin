<?php
/*
Plugin Name: Secure Plugin
Plugin URI: https://sayedulsayem.com/
Description: A demo plugin for securing inputs, AJAX, and nonces in WordPress.
Version: 1.0.0
Author: Sayedul Sayem
Author URI: https://sayedulsayem.com/
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: secure-plugin
*/

function secure_plugin_enqueue_scripts() {
	wp_enqueue_style( 'secure-plugin', plugin_dir_url( __FILE__ ) . 'style.css', [], time(), 'all' );
	wp_enqueue_script( 'secure-plugin', plugin_dir_url( __FILE__ ) . 'ajax-script.js', ['jquery'], time(), true );

	wp_localize_script( 'secure-plugin', 'securePlugin', [
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'secure_plugin_nonce_ajax' )
	] );
}

add_action( 'wp_enqueue_scripts', 'secure_plugin_enqueue_scripts' );

function secure_plugin_form_shortcode() {
	ob_start();
	include_once 'form.php';

	return ob_get_clean();
}

add_shortcode( 'secure_plugin_form', 'secure_plugin_form_shortcode' );

// function secure_plugin_form_handle() {
// 	if ( 'POST' == $_SERVER['REQUEST_METHOD'] && isset( $_POST['secure_form_submit'] ) && 'Submit' == $_POST['secure_form_submit'] ) {
// 		if ( ! wp_verify_nonce( $_POST['_wpnonce'], 'secure_form_nonce' ) ) {
// 			wp_die( 'Invalid nonce' );
// 		}
// 		if ( ! is_string( $_POST['name'] ) ) {
// 			wp_die( 'Error: Name must be a string.' );
// 		}
// 		if ( ! is_email( $_POST['email'] ) ) {
// 			wp_die( 'Error: Email must be a valid email address.' );
// 		}
// 		if ( ! is_numeric( $_POST['age'] ) ) {
// 			wp_die( 'Error: Age must be a number.' );
// 		}
// 		if ( ! is_string( $_POST['message'] ) ) {
// 			wp_die( 'Error: Message must be a string.' );
// 		}

// 		$sanitize = [];
// 		$sanitize['name'] = sanitize_text_field( $_POST['name'] );
// 		$sanitize['email'] = sanitize_email( $_POST['email'] );
// 		$sanitize['age']   = intval( $_POST['age'] );
// 		$sanitize['message'] = sanitize_text_field( $_POST['message'] );
// 		echo '<pre>';
// 		print_r( $sanitize );
// 		echo '</pre>';
// 		die;
// 	}
// }
// add_action( 'init', 'secure_plugin_form_handle' );

function secure_plugin_ajax() {
	if ( ! wp_verify_nonce( $_REQUEST['nonce'], 'secure_plugin_nonce_ajax' ) ) {
		wp_send_json_error( 'Unauthorized Request' );
	}
	parse_str( $_REQUEST['form_data'], $post );
	// $status = false;
	if ( ! is_string( $post['name'] ) ) {
		wp_send_json_error( 'Error: Name must be a string.' );
		// $status = true;
	}
	if ( ! is_email( $post['email'] ) ) {
		wp_send_json_error( 'Error: Email must be a valid email address.' );
		// $status = true;
	}
	if ( ! is_numeric( $post['age'] ) ) {
		wp_send_json_error( 'Error: Age must be a number.' );
		// $status = true;
	}
	if ( ! is_string( $post['message'] ) ) {
		wp_send_json_error( 'Error: Message must be a string.' );
		// $status = true;
	}

	$sanitize            = $post;
	$sanitize['name']    = sanitize_text_field( $sanitize['name'] );
	$sanitize['email']   = sanitize_email( $sanitize['email'] );
	$sanitize['age']     = intval( $sanitize['age'] );
	$sanitize['message'] = sanitize_textarea_field( $sanitize['message'] );

	// if(!$status) {
	// 	update_option('secure_form_submission', $sanitize);
	// }
	wp_send_json_success( $sanitize );
}

add_action( 'wp_ajax_secure_plugin_ajax', 'secure_plugin_ajax' );
// add_action( 'wp_ajax_nopriv_secure_plugin_ajax', 'secure_plugin_ajax' );
