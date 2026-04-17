<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/_include/inc_config.php';
//paremetre $_GET m=module et a=action
if (!isset($_GET["m"]))
	$_GET["m"]="_default";

if (!isset($_GET["a"]))
	$_GET["a"]="index";

// Vérifier la session et rediriger vers login si nécessaire
if (!isset($_SESSION["name"]) && 
    !($_GET["m"] == "user" && $_GET["a"] == "login") && 
    !($_GET["m"] == "user" && $_GET["a"] == "register") &&
    !($_GET["m"] == "user" && $_GET["a"] == "mailconf") &&
    !($_GET["m"] == "user" && $_GET["a"] == "forget") &&
    !($_GET["m"] == "passkey" && $_GET["a"] == "login_options") &&
    !($_GET["m"] == "passkey" && $_GET["a"] == "login_verify") &&
    !($_GET["m"] == "passkey" && $_GET["a"] == "register") &&
    !($_GET["m"] == "passkey" && $_GET["a"] == "verify") &&
    !($_GET["m"] == "_default" && in_array($_GET["a"], ["index", "contact", "partners", "resources"]))) {
    htmlredirect("index.php?m=user&a=login");
}

// Vérifier que l'utilisateur est vérifié par 2FA (use_profil != 1)
// Si use_profil == 1, rediriger vers la page d'attente de confirmation email
if (isset($_SESSION["profil"]) && $_SESSION["profil"] == 1 && 
    !($_GET["m"] == "user" && $_GET["a"] == "disconnect") &&
    !($_GET["m"] == "user" && $_GET["a"] == "mailconf") &&
    !($_GET["m"] == "user" && $_GET["a"] == "index")) {
    htmlredirect("index.php?m=user&a=index");
}

$module = "Ctr_" . $_GET["m"];
new $module($_GET["a"]);

?>