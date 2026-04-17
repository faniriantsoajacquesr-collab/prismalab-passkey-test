<?php

class User extends Entity{
	public function __construct($id=0) {
		parent::__construct("user", "use_id",$id);
	}
	
	static function givetoken($user,$action,$subject,$message){
		$clean="delete from tocken where toc_user =".$user["use_id"];
		$tockenclean=mysqli_query(self::$link,$clean)or die(mysqli_error(self::$link));
		
		sleep(2);
		
		$encripted=bin2hex(openssl_random_pseudo_bytes(20));
		// Local development: point confirmation links to localhost project
		$baseUrl = 'http://localhost/Prismalab_webPlatforme/www/index.php';
		$hreflink = "<a href='" . $baseUrl . "?m=user&a=" . $action . "&id=" . $user['use_id'] . "&key=" . $encripted . "'>Valider mon adresse mail via le lien sécurisé</a>";
		
		$tockenquery="insert into tocken values(null, ".$user['use_id'].",'".date("y-m-d")."','".$encripted."')";
		$tockeninsert=mysqli_query(self::$link,$tockenquery)or die(mysqli_error(self::$link));
		
		$sendtoken=new mailengine($user["use_mail"],null,$subject,$message."<br>".$hreflink);
		
	}
	
	
	static function tokenverif($id,$key,$mod){
		$error=false;
		
		$lookfor="select * from tocken,user where toc_user=$id and use_id=toc_user";
		$gettocken=mysqli_query(self::$link,$lookfor)or die(mysqli_error(self::$link));
		
		$gettocken=mysqli_fetch_assoc($gettocken);
		
		if((is_null($gettocken)) or (count($gettocken)<1)){
			$error=true;
			$msg="Erreure, aucun identifiant temporair sécurisé n'existe pour cet utilisateur.";
			
		}else if($gettocken["toc_key"]!=$key){
			$error=true;
			$msg="Erreure, la comparaison des clefs uniques à échouée.";
		}
		
		if(($mod==1) and ($error==false)){
			$msg="Succès";
			$query="update user set use_profil=4 where use_id=$id";
			$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
			$cleanquery="delete from tocken where toc_user=$id";
			$apply=mysqli_query(self::$link,$cleanquery)or die(mysqli_error(self::$link));
		}
		
		if(($error==false) and ($mod==2)){
			$msg=$gettocken;
			$cleanquery="delete from tocken where toc_user=$id";
			$apply=mysqli_query(self::$link,$cleanquery)or die(mysqli_error(self::$link));
		}
		
		if(($error==false) and ($mod==3)){
			$msg="ok";
			$cleanquery="delete from tocken where toc_user=$id";
			$apply=mysqli_query(self::$link,$cleanquery)or die(mysqli_error(self::$link));
			session_start();
			$_SESSION["tokenaccepted"]=true;
		}
		
		return $msg;
	}
	
	static function idrateconnection($user){
		$_SESSION["name"]=$user["use_name"];
		$_SESSION["profil"]=$user["use_profil"];
		$_SESSION["id"]=$user["use_id"];
		$_SESSION["mail"]=$user["use_mail"];
		$_SESSION["level"]=$user["use_level"];
		$_SESSION["my_xp"]=$user["use_xp"];
		htmlredirect("index.php?m=user&a=index");
	}
	
	static function register($user){
		
		if(($user["use_password"]==$user["use_name"]) or ($user["use_password"]==$user["use_mail"])){
			htmlredirect("index.php?m=user&a=register&error=2");
			
		}else if ($user["use_password"]!=$user["passverify"]){
			htmlredirect("index.php?m=user&a=register&error=2");
			
		}else if($user["use_password"]==$user["passverify"]){
			$user["use_password"]=password_hash($user["use_password"],PASSWORD_DEFAULT);
			$user["use_name"]=mres($user["use_name"]);
			$user["use_mail"]=mres($user["use_mail"]);
			
			if($user["newsletter"]=="on"){
				$use_newsletter=1;
			}else{
				$use_newsletter=0;
			}
			$use_profil_update_on=date("y-m-d");
			
			extract($user);
			$request="insert into user values (null, '$use_name', '$use_mail', '$use_password', 1,'$use_profil_update_on',1,$use_newsletter,1,0)";
			$exec=mysqli_query(self::$link,$request)or die(mysqli_error(self::$link));
			
			
			sleep(1);
			
			$queryid="select * from user where use_name='$use_name'";
			$getuser=mysqli_query(self::$link,$queryid)or die(mysqli_error(self::$link));
			$user=mysqli_fetch_array($getuser);
			
			self::givetoken($user,"mailconf","Confirmation de votre adresse mail sur prismalab.tech","Bonjour ".$user["use_name"]."<br>Vous avez demandé la création d'un compte sur prismalab.tech<br>Pour terminer le processuce et valider votre adresse mail, veuillez cliquer sur le liens sécurisé a usage unique si deçous.");
			
			sleep(1);
			
			self::idrateconnection($user);
		}
		
	}
	
	static function login($user){
		$datafound=null;
		extract($user);
		
		$inputlogin=mres($inputlogin);
		$query="select * from user where use_mail = '$inputlogin' or use_name='$inputlogin'";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		
		if($exec->num_rows>0){
			$exec=mysqli_fetch_array($exec);
			if(password_verify($use_password,$exec["use_password"])==true){
				self::idrateconnection($exec);
			}else{
				$datafound="Les informations entrées sont incorrectes.";
				$_SESSION["trycount"]++;
				if($_SESSION["trycount"]>3){
					$mailalert=new mailengine("administration@prismalab.tech",$exec["use_mail"],"Rapport d'alerte pour le compte ".$exec["use_mail"].".","Bonjour.<br>Ceci est un rapport automatique d'alerte car plus de 3 tentatives de conexion sur le compte lié a l'adresse : <br>".$exec["use_mail"]."<br>avec un mot de passe éroné ont été enregistrées sur prismalab.tech<br>l'utilisateur de se compte et l'administrateur  de prismalab ont été alertés.<br>Pour L'instant, Prismalab ne prend aucune mesure éfective, se mail d'alerte est simplement là pour dâter cet événement, si jamais ce n'était pas la personne légitimement propriétair du compte, que vous pensez qu'une tentative de piratage a eu lieu, utilisez le formulair de contact pour décrire se problème et demander plus d'information.<br><a href=\"http://www.prismalab.tech/index.php?m=_default&a=contact\">cliquez ici pour envoyer un message</a><br>Si c'était bien la bonne personne, ignorez simplement se mail.");
					htmlredirect("index.php?m=_default&a=passerror");
				}
			}
		}else{
			$datafound="Les informations entrées ne correspondent a aucun compte existant.";
		}
		return $datafound;
	}
	
	
	static function oldpass(){
		
		$name=$_SESSION["name"];
		$mail=$_SESSION["mail"];
		$id=$_SESSION["id"];
		$query="select use_password from user where use_name = '$name' and use_mail = '$mail' and use_id = '$id'";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$exec=mysqli_fetch_array($exec);
		return $exec["use_password"];
	}
	
	static function updateuser($user){
		extract($user);
		$id=$_SESSION["id"];
		
		if($mailchanged==true){
			$optfield=",use_profil=1";
			$user["use_profil"]=1;
			self::givetoken($user,"mailconf","Confirmation du changement de votre adresse mail.","Bonjour ".$user["use_name"]."<br>Vous avez demandé la modification de votre adresse mail sur Prismalab.tech<br>Pour terminer le processuce et valider votre adresse mail, veuillez cliquer sur le liens sécurisé a usage unique si deçous.");
		}else{
			$optfield="";
		}
		
		$query="update user set use_name='$use_name',use_mail='$use_mail',use_password='$use_password'$optfield where use_id='$id'";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		sleep(2);
		$query_refresh="select * from user where use_id=$id";
		$user_refresh=mysqli_query(self::$link,$query_refresh)or die(mysqli_error(self::$link));
		$user=mysqli_fetch_assoc($user_refresh);
		
		self::idrateconnection($user);
	}
	
	static function passenquiry($mail){
		extract($mail);
		$mailverify=mres($mailverify);
		$exec=self::selectAll("user where use_mail = '".$mailverify."'");
		
		
		if($exec->num_rows<1){
			htmlredirect("index.php?m=user&a=forget&mod=2");
		}else{
			$exec=mysqli_fetch_array($exec);
			self::givetoken($exec,"forget&mod=5","Récupération de votre compte sur Prismalab.tech","Bonjour.<br>Vous avez demandé le changement de votre mot de passe chez Prismalab.<br>Si ce n'était pas vous, quelqu'un tente peut être d'accèder a votre compte. Ignorez se mail et avertissez l'équipe d'administrateur.<br>Si tout est normale et que c'était bien vous, cliquez simplement sur le lien unique sécurisé ci deçous.");
			htmlredirect("index.php?m=user&a=forget&mod=3");
		}
		
		return $mailfound;
	}
	
	static function accountrecovery($user){
		extract($user);
		$id=mres($id);
		$newpass=mres(password_hash($newpass,PASSWORD_DEFAULT));
		
		$query="update user set use_password='$newpass' where use_id=$id";
		$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		
		htmlredirect("index.php?m=user&a=forget&mod=8");
	}
	
	static function subunsub($user){
		$query="select use_newsletter from user where use_id = $user";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$exec=mysqli_fetch_array($exec);
		if($exec["use_newsletter"]==false){
			$sub=1;
		}else{
			$sub=0;
		}
		
		$updatequery="update user set use_newsletter='$sub' where use_id = $user";
		$exec=mysqli_query(self::$link,$updatequery)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=user&a=index");
	}
	
	static function getsub($user){
		if(!is_null($user)){
			$user=mres($user);
			$query="select use_newsletter from user where use_id = $user";
			$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
			$exec=mysqli_fetch_array($exec);
		}else{
			$exec=0;
		}
		
		return $exec;
	}
	
}
?>