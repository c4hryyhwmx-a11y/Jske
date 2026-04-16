<?php
/**
 * Configuration WordPress pour IONOS
 * Renommer ce fichier en wp-config.php et remplir les valeurs.
 */

// ** Paramètres de la base de données (récupérés dans le panneau IONOS) ** //
define( 'DB_NAME',     'NOM_DE_VOTRE_BASE' );
define( 'DB_USER',     'UTILISATEUR_BDD' );
define( 'DB_PASSWORD', 'MOT_DE_PASSE_BDD' );
define( 'DB_HOST',     'db5017XXXXXX.hosting-data.io' ); // hôte BDD fourni par IONOS
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

/**
 * Clés uniques d'authentification et salage.
 * Générez vos clés sur : https://api.wordpress.org/secret-key/1.1/salt/
 */
define( 'AUTH_KEY',         'mettez-une-phrase-unique-ici' );
define( 'SECURE_AUTH_KEY',  'mettez-une-phrase-unique-ici' );
define( 'LOGGED_IN_KEY',    'mettez-une-phrase-unique-ici' );
define( 'NONCE_KEY',        'mettez-une-phrase-unique-ici' );
define( 'AUTH_SALT',        'mettez-une-phrase-unique-ici' );
define( 'SECURE_AUTH_SALT', 'mettez-une-phrase-unique-ici' );
define( 'LOGGED_IN_SALT',   'mettez-une-phrase-unique-ici' );
define( 'NONCE_SALT',       'mettez-une-phrase-unique-ici' );

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );

// Forcer HTTPS sur IONOS
define( 'FORCE_SSL_ADMIN', true );

// Limiter les révisions de posts
define( 'WP_POST_REVISIONS', 5 );

// Désactiver l'éditeur de fichiers dans l'admin
define( 'DISALLOW_FILE_EDIT', true );

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
