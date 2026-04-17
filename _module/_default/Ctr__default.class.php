<?php

class Ctr__default extends Ctr_controleur {

    public function __construct($action) {
		parent::__construct("_default",$action);
        $a = "a_$action";
        $this->$a();
    }
    
	public function a_index() {
		$_SESSION["trycount"]=0;
		
		if(!isset($_SESSION["mailsended"])){
			$_SESSION["mailsended"]=0;
		}
		
		$lastart=article::getindex("ind","");
		$result=article::comind();
		
		require $this->gabarit;   
	}
	
	public function a_contact(){
		//linking all the option to a unic or a set of address mails
		$corespmail=[];
		$corespmail[1]="administration@prismalab.tech";
		$corespmail[2]="administration@prismalab.tech";
		$corespmail[3]="administration@prismalab.tech";
		$corespmail[4]="administration@prismalab.tech";
		$corespmail[5]="administration@prismalab.tech";
		$corespmail[6]="administration@prismalab.tech";
		$corespmail[7]="administration@prismalab.tech";
		$corespmail[8]="administration@prismalab.tech";
		
		if($_SESSION["mailsended"]>=3){
			htmlredirect("index.php?m=_default&a=antibombing");
		}
		
		if(!isset($_GET["target"]) and (!isset($_GET["mod"]))){
			$mod=1;
			$targeted = '';
		}else{
			$mod=$_GET["mod"];
			$targeted = isset($_GET["target"]) ? $_GET["target"] : '';
		}
		
		if($mod==1){
			$msg="Pour que nous puissions répondre au mieu, veuillez choisir un sujet dans la liste.";
			$label="Suivant";
		}else if(($mod==2) and (isset($_GET["target"]))){
			$msg="Veuillez renseigner les champs ci-après pour envoyer votre mail.";
			$label="Envoyer";
		}else if($mod==3){
			$msg="Désolé, les robot publicitairs ne sont pas nos corespondant préféré. Vérifiez que le captchat soit remplis sans erreure, ou... essayez un autre site, si vous êtes un bot spameur...";
			$label="Oupse, autant pour moi.";
		}else if($mod==4){
			$msg="Votre E-mail à été envoyé avec succet. Nous vous répondrons dans les délais les plus courts.";
			$label="fermer..";
		}else{
			htmlredirect("index.php?m=_default&a=contact");
		}
		
		if(isset($_GET["target"])){
			$targeted=$_GET["target"];
		}
		
		if(($mod==1) and (isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			$targeted=$_POST["target"];
			htmlredirect("index.php?m=_default&a=contact&mod=2&target=$targeted");
		}
		
		if((isset($_POST["btsubmit"])) and ($mod==2) and (captchat_verify($_POST)==true) and (antiCxrf($_POST)==true)){
			$dest=$corespmail[$_GET["target"]];
			
			$fullmail="Bonjour.<br>Une question à été posé sur Prismalab.<br>de :<br>  -- <a href='mailto:".$_POST["sender"]."?subject=re : ".$_POST["subject"]."'>".$_POST["sender"]."</a> -- <hr>question :<br>".$_POST["mail"]."<hr>Pour y répondre, cliquez sur l'adresse mail plus haut.";
			
			
			$question=new mailengine($dest,null,$_POST["subject"],$fullmail);
			$confirmquestion=new mailengine($_POST["sender"],null,$_POST["subject"],"Votre question à bien été reçus sur Prismalab.<br>-- ".$_POST["mail"]." --<br>un administrateur reviendra vers vous dans les délais les plus courts.<br>Prismalab remet les pendules de l'univers à l'heure.");
			htmlredirect("index.php?m=_default&a=contact&mod=4");
		}
		
		if((isset($_POST["btsubmit"])) and ($mod==2) and (captchat_verify($_POST)==false)){
			htmlredirect("index.php?m=_default&a=contact&mod=3");
		}
		
		if(($mod==4) and (isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			$_SESSION["mailsended"]=$_SESSION["mailsended"]+1;
			htmlredirect("index.php");
		}
		
		if(($mod==3) and (isset($_POST["btsubmit"])) and (antiCxrf($_POST)==true)){
			htmlredirect("index.php?m=_default&a=contact");
		}
		
		require $this->gabarit; 
	}
	
	public function a_antibombing(){
		if($_SESSION["mailsended"]<3){
			htmlredirect("index.php");
		}
		
		require $this->gabarit;   
	}
	
	public function a_security(){
		
		require $this->gabarit;   
	}
	
	function a_driverror(){
		require $this->gabarit;   
	}
	
	function a_passerror(){
		if($_SESSION["trycount"]<3){
			htmlredirect("index.php");
		}
		
		require $this->gabarit;   
	}
	
	function a_partners(){
		require $this->gabarit;   
	}
	
	function a_resources(){
		
		require $this->gabarit;
	}
	
}
?>