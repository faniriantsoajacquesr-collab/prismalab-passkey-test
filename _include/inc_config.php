<?php
/** inc_config.php est inclus sur toutes les pages du site **/
error_reporting(E_ALL & ~E_DEPRECATED);
// 1. Détection de l'environnement
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1']);

// 2. Configuration de l'URL racine (SITE_URL)
if ($isLocal) {
    $nomDossier = "/Prismalab_webPlatforme"; 
    define("SITE_URL", "http://localhost" . $nomDossier);
} else {
    define("SITE_URL", "https://www.prismalab.tech");
}

// 3. Préparation du cookie de session
$sessionOptions = [
    'httponly' => true,
    'samesite' => 'Strict',
];

if ($isLocal) {
    $sessionOptions['secure'] = false;
} else {
    $sessionOptions['domain'] = 'www.prismalab.tech';
    $sessionOptions['secure'] = true;
}

session_set_cookie_params($sessionOptions);

session_start([
    'use_only_cookies' => true,
    'use_strict_mode' => true,
    'use_trans_sid' => false
]);

if(!isset($_SESSION["CXRF_Token"])){
	$_SESSION["CXRF_Token"]=bin2hex(openssl_random_pseudo_bytes(20));
}

//Pour afficher les jours et mois en français
setlocale(LC_TIME, 'fr-FR.UTF8','fra');

//Pour l'heure locale
date_default_timezone_set('Europe/Paris');

/** Les constantes **/

define("SITE_NOM","prismalab.tech");

//requiring all modules of the site
require "../_include/inc_fonction.php";
require "../_include/_classe/Entity.class.php";
require "../_include/_classe/Ctr_controleur.class.php";
require "../_include/_classe/mailengine.class.php";

spl_autoload_register('monAutoLoad');

$p=mysqli_connect(
"bfyu9hojlknpqwr1myv2-mysql.services.clever-cloud.com",
"ugs6nxihtigqs0kv",
"15TDrvOlHct6l5YQH2kb",
"bfyu9hojlknpqwr1myv2",
3306);
Entity::setLink($p);
mysqli_set_charset($p, "utf8mb4" );

//gestion de login via passkey

$module = $_GET['m'] ?? '_default';
$action = $_GET['a'] ?? 'index';

$public_pages = [
    'user' => ['login', 'register', 'forget', 'mailconf'], // Pages d'authentification publiques
    'passkey' => ['login_options', 'login_verify', 'register', 'verify'], // API endpoints publiques pour WebAuthn
    '_default' => ['index', 'contact', 'partners', 'resources'] // Pages informatives publiques
];

if (!isset($_SESSION["id"])) {
    $is_public = isset($public_pages[$module]) && in_array($action, $public_pages[$module]);
    
    if (!$is_public) {
        header("Location: index.php?m=user&a=login");
        exit();
    }
}

?>
