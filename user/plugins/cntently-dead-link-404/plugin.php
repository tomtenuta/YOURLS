<?php
/*
Plugin Name: Cntently — 404 on unknown keyword
Plugin URI: https://cntently.com
Description: Returns a clean HTTP 404 (the branded 404.php) for unknown or expired short-URL keywords instead of YOURLS's default 302 redirect to the site root. Without this, dead links bounce to "/", which the homepage Cloudflare redirect then forwards to an unrelated site. Valid short links are unaffected. Hooks 'redirect_keyword_not_found' (fired in yourls-loader.php immediately before the default 302).
Version: 1.0.0
Author: SRE
Author URI: https://cntently.com
*/

// No direct call
if ( !defined( 'YOURLS_ABSPATH' ) ) die();

yourls_add_action( 'redirect_keyword_not_found', 'cntently_dead_link_404' );

/**
 * Serve a clean 404 for unknown/expired keywords instead of 302 -> YOURLS_SITE.
 *
 * Fires from yourls-loader.php (the `redirect_keyword_not_found` action) right before
 * `yourls_redirect( YOURLS_SITE, 302 )`. Rendering the branded 404.php — which itself
 * emits http_response_code(404) and no-cache headers — and then exiting short-circuits
 * the default redirect, so dead links no longer funnel through the homepage
 * (cntently.com/ -> contenteapp.com) Cloudflare rule. Existing keywords still redirect
 * normally; this path is reached only when a keyword is not found and is not a page.
 *
 * Note: YOURLS delivers action args wrapped (the callback is invoked as fn(array($keyword), true)
 * when accepted_args is unset), so $keyword may arrive as an array rather than a string. It is
 * intentionally never read here, so the argument shape is moot.
 *
 * @param mixed $keyword Unknown keyword the loader could not resolve (YOURLS-wrapped; never echoed).
 * @return void Does not return — emits the 404 response and exits.
 */
function cntently_dead_link_404( $keyword = '' ) {
    // Set 404 as early as possible via YOURLS's own headers_sent-guarded path, so the status
    // is correct the instant the handler runs — before 404.php's http_response_code(404) and
    // regardless of which branch below executes. Idempotent with the include.
    yourls_status_header( 404 );

    $not_found = YOURLS_ABSPATH . '/404.php';

    if ( is_readable( $not_found ) ) {
        include $not_found;          // sets 404 status + renders branded page
    } else {
        // Fail-safe: minimal valid 404 if the branded template is missing
        yourls_status_header( 404 );
        if ( ! headers_sent() ) {
            header( 'Content-Type: text/html; charset=utf-8' );
            header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
        }
        echo '<!doctype html><meta charset="utf-8"><title>404 — Not Found</title><h1>404 — Not Found</h1>';
    }

    exit;
}
