<?php
/**
 * Protection contre l'accès direct aux fichiers
 *
 * @package LeCielDoreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    http_response_code( 403 );
    exit( 'Accès direct interdit.' );
}

if ( ! function_exists( 'add_action' ) ) {
    http_response_code( 403 );
    exit( 'Ce fichier ne peut pas être appelé directement.' );
}
