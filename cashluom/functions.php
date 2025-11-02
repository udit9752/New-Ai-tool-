<?php
/**
 * Cashluom Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Cashluom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function cashluom_setup() {
	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Switch default core markup for search form, comment form, and comments to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Register navigation menus.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'cashluom' ),
			'footer'  => esc_html__( 'Footer Menu', 'cashluom' ),
		)
	);
}
add_action( 'after_setup_theme', 'cashluom_setup' );

/**
 * Enqueue scripts and styles.
 */
function cashluom_scripts() {
	// Enqueue Google Fonts: Inter and Poppins.
	wp_enqueue_style( 'cashluom-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@600;700&display=swap', array(), null );

	// Enqueue main stylesheet.
	wp_enqueue_style( 'cashluom-style', get_stylesheet_uri(), array(), filemtime( get_template_directory() . '/style.css' ) );

	// Enqueue tool-specific assets only on the "Tool Page" template.
	if ( is_page_template( 'page-tool.php' ) ) {
		// Tool-specific stylesheet.
		wp_enqueue_style(
			'cashluom-tool-style',
			get_template_directory_uri() . '/app/tool.css',
			array(),
			filemtime( get_template_directory() . '/app/tool.css' )
		);

		// Tool-specific JavaScript, deferred.
		wp_enqueue_script(
			'cashluom-ui-script',
			get_template_directory_uri() . '/js/ui.js',
			array(),
			filemtime( get_template_directory() . '/js/ui.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cashluom_scripts' );

/**
 * Register Gemini API proxy endpoint.
 */
function cashluom_register_gemini_proxy_route() {
	register_rest_route(
		'tool/v1',
		'/gemini',
		array(
			'methods'             => WP_REST_Server::CREATABLE, // POST
			'callback'            => 'cashluom_handle_gemini_proxy_request',
			'permission_callback' => 'cashluom_gemini_proxy_permissions_check',
			'args'                => array(
				'prompt' => array(
					'required'          => true,
					'type'              => 'string',
					'validate_callback' => function( $param ) {
						return ! empty( $param );
					},
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'cashluom_register_gemini_proxy_route' );

/**
 * Permission check for the Gemini proxy.
 *
 * Verifies the WP nonce sent in the header.
 *
 * @param WP_REST_Request $request The request object.
 * @return bool|WP_Error True if the request has permission, WP_Error object otherwise.
 */
function cashluom_gemini_proxy_permissions_check( $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );
	if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'rest_forbidden', esc_html__( 'Invalid nonce.', 'cashluom' ), array( 'status' => 403 ) );
	}
	return true;
}

/**
 * Handle the server-side request to the Gemini API.
 *
 * @param WP_REST_Request $request The request object.
 * @return WP_REST_Response|WP_Error The API response or an error.
 */
function cashluom_handle_gemini_proxy_request( $request ) {
	// 1. Check for the API Key on the server.
	if ( ! defined( 'GEMINI_API_KEY' ) || empty( GEMINI_API_KEY ) ) {
		return new WP_Error(
			'api_key_missing',
			esc_html__( 'Gemini API key is not configured on the server.', 'cashluom' ),
			array( 'status' => 500 )
		);
	}

	$api_key = GEMINI_API_KEY;
	$prompt  = $request->get_param( 'prompt' );

	// 2. Prepare the request to Google's Gemini API.
	$api_url  = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $api_key;
	$req_body = wp_json_encode(
		array(
			'contents' => array(
				array(
					'parts' => array(
						array( 'text' => $prompt ),
					),
				),
			),
		)
	);

	// 3. Make the API call using WordPress's HTTP API.
	$response = wp_remote_post(
		$api_url,
		array(
			'method'  => 'POST',
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => $req_body,
			'timeout' => 30, // 30-second timeout.
		)
	);

	// 4. Handle potential WP_Error during the request.
	if ( is_wp_error( $response ) ) {
		return new WP_Error(
			'api_request_failed',
			esc_html__( 'Failed to connect to the Gemini API.', 'cashluom' ),
			array( 'status' => 500 )
		);
	}

	// 5. Process the response from the Gemini API.
	$response_code = wp_remote_retrieve_response_code( $response );
	$response_body = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( $response_code !== 200 || empty( $response_body['candidates'][0]['content']['parts'][0]['text'] ) ) {
		// If the API returned an error, forward a generic error message.
		return new WP_Error(
			'api_error',
			esc_html__( 'An error occurred with the Gemini API.', 'cashluom' ),
			array( 'status' => $response_code )
		);
	}

	$model_text = $response_body['candidates'][0]['content']['parts'][0]['text'];

	// 6. Send the successful response back to the client.
	return new WP_REST_Response( array( 'text' => $model_text ), 200 );
}
