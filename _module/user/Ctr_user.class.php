<?php

class Ctr_user extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("user", $action);
        $this->table="user";
        $this->classTable = "User";
        $this->cle = "use_id";
        $a = "a_$action";
        $this->$a();
    }
	
	function a_index(){
		if(!isset($_SESSION["name"])){
			htmlredirect("index.php?m=passkey&a=login");
		}
		
		// Si l'utilisateur n'est pas vérifié (use_profil == 1), afficher la page d'attente
		if(isset($_SESSION["profil"]) && $_SESSION["profil"] == 1){
			$error = "Veuillez vérifier votre adresse email pour continuer.";
			extract($_SESSION);
			require $this->gabarit;
			return;
		}
		
		// Vérifier si l'utilisateur a déjà une passkey enregistrée, sauf si on vient de skip
		if(!isset($_GET["skip_passkey"])){
			$query = "SELECT COUNT(*) as count FROM user_credentials WHERE user_id = ?";
			$stmt = mysqli_prepare(Entity::$link, $query);
			mysqli_stmt_bind_param($stmt, 'i', $_SESSION["id"]);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			$row = mysqli_fetch_assoc($result);
			$hasPasskey = $row['count'] > 0;
			
			if(!$hasPasskey){
				htmlredirect("index.php?m=passkey&a=activate");
			}
		}
		
		$username=$_SESSION["name"];
		$nlstatus=user::getsub($_SESSION["id"]);
		
		if(isadmin()==true){
			$optlink[0]="<a class='button slide button_main button_profil' href='index.php?m=user&a=listall'>Liste des utilisateurs</a>";
			$optlink[1]="<a class='button slide button_main button_profil' href=\"index.php?m=article&a=redac\">Ecrire un nouvel article</a>";
		}
		
		if((isset($_GET["resend"])) and ($_GET["resend"]=="send")){
			if($_SESSION["profil"]==1){
				$user["use_id"]=$_SESSION["id"];
				$user["use_mail"]=$_SESSION["mail"];
				$user["use_name"]=$_SESSION["name"];
				
				user::givetoken($user,"mailconf","nouveau lien de confirmation de votre adresse mail.","Bonjour ".$user["use_name"]."<br>Vous avez demandé la création d'un compte sur Prismalab.tech<br>Pour terminer le processuce et valider votre adresse mail, veuillez cliquer sur le liens sécurisé a usage unique si deçous.<br>Se mail annule et remplace le précédent.");
				
				htmlredirect("index.php?m=user&a=index");
			}
		}
		
		if(!isset($_GET["error"])){
			if(!isset($_SESSION["welcome"])){
				$error="Bonjour ".$username.", bienvenue sur votre tableau de bord.";
			}else{
				$error="Bonjour ".$_SESSION["name"].".<br>Prismalab vous présente votre tableau de bord depuis lequel vous pourrez gérer votre profil.<br>Félicitation ! Votre adresse mail est mintenant confirmée.";
				$mailconf=new mailengine($_SESSION["mail"],null,"Votre adresse mail est validée.","Bonjour ".$_SESSION["name"]."<br>On y est!<br>Votre adresse mail : ".$_SESSION["mail"]." à bien été confirmée sur Prismalab.tech!<br>Vous avez désormais accet a toutes les fonctionnalitées du site.<br>Le système automatiser de Prismalab ainsi que  l'administrateur et les colaborateurs vous souhaitent la bienvenu tout en beep beep et autre salutations plus ou moins humanoïdes.<br>Prismalab remet les pendules de l'univers à l'heure.");
				$_SESSION["welcome"]=null;
			}
			
		}else{
			$error=$_GET["error"];
		}
		extract($_SESSION);
		if((isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			extract($_POST);
			if($use_mail!=$_SESSION["mail"]){
				$_POST["mailchanged"]=true;
			}else{
				$_POST["mailchanged"]=false;
			}
			
			if((!is_null($use_password)) and ($use_password==$confirm_pass)){
				$use_password=password_hash($use_password,PASSWORD_DEFAULT);
				user::updateuser($_POST);
			}
			if((!is_null($use_password)) and (use_password!=$confirm_pass)){
				$error="Erreure! les deux mot de passe ne sont pas identiques";
				htmlredirect("index.php?m=user&a=index&error=$error");
			}
			if(is_null($use_password)){
				$_POST["use_password"]=user::oldpass();
				
				user::updateuser($_POST);
			}
		}
		
		require $this->gabarit;
	}
	
	function a_register(){
		if(isset($_SESSION["name"])){
			htmlredirect("index.php?m=user&a=index");
		}
		
		if(!isset($_GET["error"])){
			$titlemsg="Entrez vos informations de connection";
		}else{
			if($_GET["error"]==1){
				$titlemsg="ERREURE! il est interdit d\'entrer un mot de passe identique a votre nom ou votre adresse mail.";
			}else if($_GET["error"]==2){
				$titlemsg="Les mot de passe no correspondent pas.";
			}
			
		}
		
		if((isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			
			if(captchat_verify($_POST)==true){
				// Debug: log submitted use_name and use_mail (never log passwords)
				$debugLog = __DIR__ . '/../../.settings/register_debug.log';
				$logEntry = date('c') . "\t" . (isset($_POST['use_name'])?htmlentities($_POST['use_name']):'') . "\t" . (isset($_POST['use_mail'])?htmlentities($_POST['use_mail']):'') . PHP_EOL;
				@file_put_contents($debugLog, $logEntry, FILE_APPEND | LOCK_EX);
				$save=user::register($_POST);
				
			}else{
				$titlemsg="Nous n\'accêptons pas les robots publicitaire sur se site, veuillez prouver que vous n\'en êtes pas un, ou allez voir ailleur si on y est si jamais vous en êtes un.";
			}
		}
		
		require $this->gabarit;
	}
	
	function a_login(){
		if(isset($_SESSION["name"])){
			htmlredirect("index.php?m=user&a=index");
		}
		
		if((isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			$check=user::login($_POST);
			$titlemsg=$check;
			$_SESSION["trycount"]++;
		}else if ((!isset($_POST["btsubmit"])) and (!isset($check))){
			$titlemsg="Entrez vos informations de connexion.";
		}
		
		require $this->gabarit;
	}
	
	function a_disconnect(){
		session_destroy();
		htmlredirect("index.php");
	}
	
	function a_listall(){
		onlyadmin();
		
		$getinfo=user::selectAll("user,profil where pro_id=use_profil");
		
		require $this->gabarit;
	}
	
	function a_del(){
		onlyadmin();
		
		if(isset($_GET["id"])){
			$id=mres($_GET["id"]);
			user::supprimer("user","use_id",$id);
		}
		
		htmlredirect("index.php?m=user&a=listall");
	}
	
	function a_mailconf(){
		$startmsg="Système de validation démaré.";
		
		if((!isset($_GET["id"])) or (!isset($_GET["key"]))){
			htmlredirect("index.php");
		}
		
		$id=mres($_GET["id"]);
		$key=mres($_GET["key"]);
		
		$confmsg=user::tokenverif($id,$key,1);
		
		sleep(1);
		
		if(isset($confmsg)){
			if(isset($_SESSION["name"])){
				$linkmsg="Revenir sur votre tableau de bord";
				$root="index.php?m=user&a=index";
				$_SESSION["profil"]=4;
				$_SESSION["welcome"]=1;
			}else{
				$linkmsg="Cliquez ici pour vous connecter";
				$root="index.php?m=user&a=login";
			}
			
			if($confmsg=="succès"){
				htmlredirect($root);
			}
		}
		
		require $this->gabarit;
	}
	
	function a_forget(){
		//si le mod n'est pas renseigné on le set a 1 par défaux pour éviter tout crash/injection
		if(!isset($_GET["mod"])){
			htmlredirect("index.php?m=user&a=forget&mod=1");
		}else{
			extract($_GET);
			
			//si le mode est égale a 1 on invite a entrer l'e-mail
			if($mod==1){
				$error="Veuillez entrer le mail enregistré sur Prismalab lors de votre inscription.";
				$label="envoyer l'email.";
			
			//si mode égale 2 l'user a entré un mail mais aucun n'a été trouvé avec cet input.
			//on propose donc de se créer un compte au cas ou, ou de réessayer.
			}else if($mod==2){
				$error="Aucun compte existant avec cette adresse mail.<br>Vous devriez peut être vous inscrire?<br><a href='index.php?m=user&a=register'>Je m'inscrit.</a>";
				$label="réessayer.";
			
			//si mode égale 3 un mail a été envoyé et est en atante de clique.
			}else if($mod==3){
				$error="Un e-mail a bien été envoyé. Veuillez vérifier dans votre dossier SPAM et utiliser le lien sécurisé pour changer votre mot de passe.";
				$label="fermer.";
			
			//si mode égale 4 aucun token n'a été créé pour l'utilisateur
			}else if($mod==4){
				$error="Oups, aucun jeton sécurisé créé pour cet adresse mail.";
				$label="fermer.";
			
			//mode égale 5 correspond au clique d'un lien token sécurisé depuis un mail.
			//on vérifie alors que la clef cripté existe en base pour cet utilisateur.
			}else if($mod==5){
				
				//rejeter les tentatives sans clef ni id.
				if((!isset($key)) or (!isset($id))){
					htmlredirect("index.php?m=user&a=forget");
				}
				
				$tokencheck=user::tokenverif($id,$key,3);
				sleep(1);
				
				//si le token est validé.
				if($_SESSION["tokenaccepted"]==true){
					htmlredirect("index.php?m=user&a=forget&id=$id&mod=6");
					
				
				//si le token n'est pas valide on renvoient sur une page d'erreure.
				}else{
					htmlredirect("index.php?m=user&a=forget&mod=4");
				}
			//mode égale 6 formulair d'entrée d'un nouveau mdp
			}else if($mod==6){
				$error="Veuillez choisir un nouveau mot de passe,<br>Prismalab vous conceil le recours a un mot de passe fort, mais décline toute responsabilitée quand a vos choix en matière de sécuritée.<hr>";
				$label="Enregistrer le changement de mot de passe.";
				
			//mode égale 7 erreure d'entré deux mot de passe ne sont pas identiques
			}else if($mod==7){
				$error="Le mot de passe ne correspond pas au mot de passe de confirmation. Veuillez essayer a nouveau.";
			
			}else if($mod==8){
				$error="Le mot de passe a bien été changé. Vous pouvez vous reconnecter.";
				$label="terminer.";
			}
		}
		
		//si un bouton submit est cliqué :
		if((isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			//si mode égale 1 on recherche un utilisateur en base ayant cette adresse mail.
			if($mod==1){
				$detector=user::passenquiry($_POST);
			
			//mode égale 6 et token validé on tente de changer le mdp.
			}else if(($mod==6) and ($_SESSION["tokenaccepted"]==true)){
				
				//si les deux mots de passe sont identiques
				if($_POST["newpass"]==$_POST["confirm_pass"]){
					$_POST["id"]=$id;
					user::accountrecovery($_POST);
					$_SESSION["tokenaccepted"]=null;
				
				//si la confirmation du mdp et le mdp ne sont pas identiques
				}else{
					htmlredirect("index.php?m=user&a=forget&id=$id&key=$key&id=$id&mod=7");
				}
			//si mode égale 2 on redirige vers mode 1
			}else if($mod==2){
				htmlredirect("index.php?m=user&a=forget&mod=1");
			
			//si mode 3 et mode 4 redirige vers index générale
			}else if(($mod==3) or ($mod==4)){
				htmlredirect("index.php");
				
			
			//si mode 8 le mot de passe a bien été changé.
			}else if($mod==8){
				htmlredirect("index.php?m=user&a=login");
			}
		}
		
		require $this->gabarit;
	}
	
	function a_chgsub(){
		if((isset($_GET["useid"])) and ($_SESSION["id"]==$_GET["useid"])){
			$id=mres($_GET["useid"]);
			user::subunsub($id);
		}else{
			htmlredirect("index.php");
		}
	}
	
}
?>