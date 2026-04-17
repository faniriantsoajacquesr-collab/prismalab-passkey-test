<?php
class Etablissement extends Entity {
	public function __construct($id=0) {
		parent::__construct("etablissement", "eta_id",$id);
	}
	
	static function classeur($publique){
		if($publique==""){
			$selecteur="select eta_id,eta_nom,eta_adresse,hand_nom from etablissement,handicape where eta_handicape = hand_id order by eta_handicape";
		}else{
			$publique=mres($publique);
			$selecteur="select eta_id,eta_nom,eta_adresse,hand_nom from etablissement,handicape where eta_handicape = '$publique' and hand_id = eta_handicape order by eta_nom";
		}
		
		$etabs=mysqli_query(self::$link,$selecteur)or die(mysqli_error(self::$link));
		if($etabs->num_rows<1){
			//$resulth=null;
		}
		return $etabs;
	}
	
	static function seeall($etablissement,$mod){
		if($mod==1){
			$field=" eta_id,eta_nom,eta_telephone,eta_fax,eta_adresse,eta_description,hand_nom,pay_nom";
			$table=" from etablissement,handicape,pays";
			$condition=" where eta_id=$etablissement and hand_id=eta_handicape and pay_id=eta_pays";
		}else if($mod==2){
			$field=" vot_id,vot_stare,vot_dtm,vot_critique,vot_published,use_id,use_name";
			$table=" from vote,user";
			$condition=" where use_id=vot_votant and vot_resseveur= $etablissement";
		}
		$recup="select$field$table$condition";
		$resulth=mysqli_query(self::$link,$recup)or die(mysqli_error(self::$link));
		return $resulth;
	}
	
	static function postvote($vote){
		extract($vote);
		$vot_stare=intval($vot_stare);
		$vot_critique=mres($vot_critique);
		$verify="select vot_critique from vote where vot_votant = '$vot_votant' and vot_resseveur = '$vot_resseveur'";
		$lookfor=mysqli_query(self::$link,$verify)or die(mysqli_error(self::$link));
		if($lookfor->num_rows==0){
			$query="insert into vote values (null, $vot_votant, $vot_resseveur, $vot_stare, '$vot_dtm', '$vot_critique',false)";
			$_SESSION["votmsg"]="Votre commentair à bien été envoyé à la modération. Dès que l'administrateur aura étudier votre demande, un email de confirmation vous sera envoyé.";
		}else{
			if($vot_critique==$lookfor["vot_critique"]){
				$vot_published=true;
			}else{
				$vot_published=false;
				$_SESSION["votmsg"]="Suite a la modification du contenu de votre vote, à fin de garentir la sécurité du site, votre commentair a été envoyé à la modération. Dès que votre demande aura été étudié, vous recevrez un email de confirmation.";
			}
			
			$query="update vote set vot_stare='$vot_stare',vot_dtm='$vot_dtm',vot_critique='$vot_critique',vot_published=$vot_published where vot_votant=$vot_votant and vot_resseveur=$vot_resseveur";
		}
		$addvote=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=etablissement&a=seeall&id=$vot_resseveur");
	}
	
	static function countround($etablissement,$mode){
		$value=null;
		if($mode==1){
			$query="select vot_id from vote where vot_resseveur=$etablissement and vot_published=true";
			$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
			$value=$apply->num_rows;
		}else{
			$query="select avg(vot_stare) from vote where vot_resseveur=$etablissement and vot_published=true";
			$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
			$apply=mysqli_fetch_array($apply);
			$value=round($apply["avg(vot_stare)"],1);
			if($value==null){
				$value=0;
			}
			
		}
		return $value;
	}
	
	static function addetab($etab,$mod){
		$etab["eta_nom"]=mres($etab["eta_nom"]);
		$etab["eta_adresse"]=mres($etab["eta_adresse"]);
		$etab["eta_telephone"]=mres($etab["eta_telephone"]);
		$etab["eta_fax"]=mres($etab["eta_fax"]);
		$etab["eta_description"]=mres($etab["eta_description"]);
		
		extract($etab);
		
		if($mod==1){
			$query="insert into etablissement values (null, '$eta_nom', '$eta_telephone', '$eta_fax', '$eta_adresse', '$eta_description', $eta_handicape, $eta_pays)";
		}else{
			$query="update etablissement set eta_nom='$eta_nom', eta_telephone='$eta_telephone',eta_fax='$eta_fax',eta_adresse='$eta_adresse',eta_description='$eta_description',eta_handicape=$eta_handicape,eta_pays=$eta_pays where eta_id=$eta_id";
		}
		$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		echo("les données ont été sauvegardées avec succet.<br>");
		if(!empty($langages)){
			sleep(2);
			$getid="select eta_id from etablissement where eta_nom='$eta_nom'";
			$idgeter=mysqli_query(self::$link,$getid)or die(mysqli_error(self::$link));
			$idgeter=mysqli_fetch_array($idgeter);
			
			if(count($idgeter)>0){
				self::langagemodify($idgeter["eta_id"],$langages,$mod);
			}
		}
			
		
	}
	
	static function applydata($querys){
		foreach($querys as $query){
			$apply=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
			sleep(0.5);
		}
	}
	
	static function langagemodify($id,$langages,$mod){
		$all_querys=array();
		
		if($mod==2){
			$oldquery="select * from rllangage where rll_etablissement=$id";
			$oldlst=mysqli_query(self::$link,$oldquery)or die(mysqli_error(self::$link));
			sleep(0.5);
		}
		
		if($mod==1){
			foreach($langages as $lang){
				$query="insert into rllangage values ($lang,$id)";
			array_push($all_querys,$query);
			}
		}else{
			foreach($oldlst as $oldlang){
				$oldtest=$oldlang["rll_langage"];
				if(!in_array($oldtest,$langages)){
					$query="delete from rllangage where rll_langage=$oldtest";
					array_push($all_querys,$query);
				}
			}
			foreach($langages as $lang){
				if(!in_array($lang,$oldlst)){
					$query="insert into rllangage values($lang,$id);";
					array_push($all_querys,$query);
				}
			}
		}
		self::applydata($all_querys);
		sleep(6);
		htmlredirect("index.php?m=etablissement&a=edit&id=$id");
	}
	
	static function votpub($vote,$explain){
		$vote=mres($vote,$confirmation);
		$query="select vot_published,use_name,use_mail,eta_nom from vote,user,etablissement where vot_id = $vote and use_id = vot_votant and eta_id = vot_resseveur";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$exec=mysqli_fetch_array($exec);
		if($exec["vot_published"]==false){
			$pubupdate=true;
			$mailbody="validé";
		}else{
			$pubupdate=false;
			$mailbody="refusé";
		}
		
		$updatequery="update vote set vot_published='$pubupdate' where vot_id = $vote";
		$applyupdate=mysqli_query(self::$link,$updatequery)or die(mysqli_error(self::$link));
		$mailsend=new mailengine($exec["use_mail"],null,"Votre note pour ".$exec["eta_nom"]." sur prismalab à été ".$mailbody,"Bonjour ".$exec["use_name"]."<br>Votre note sur l'établissement ".$exec["eta_nom"]." sur Handyscop, à été ".$mailbody." par l'administration. <br> réson : <br>".$explain."<br>Merci d'avoir participé sur Handyscop, la parole libérée!");
		htmlredirect("index.php?m=etablissement&a=moderate");
	}
	
	static function getvote(){
		$query="select vot_id,vot_stare,vot_dtm,vot_critique,vot_published,use_name,eta_nom from vote,user,etablissement where use_id=vot_votant and eta_id=vot_resseveur and vot_published='false'";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		return $exec;
	}
	
	static function suggestrecord($data){
		extract($data);
		$sug_nom=mres($sug_nom);
		$sug_telephone=mres($sug_telephone);
		$sug_fax=mres($sug_fax);
		$sug_adresse=mres($sug_adresse);
		$sug_pays=mres($sug_pays);
		$sug_langages=mres($sug_langages);
		$sug_description=mres($sug_description);
		
		$query="insert into suggestion values(null,'$sug_nom','$sug_telephone','$sug_fax','$sug_adresse','$sug_description',$sug_handicape,$sug_pays,'$sug_langages')";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$notif="Bonjour.<br>Quelqu'un viens de proposer l'ajout d'un établissement sur handyscop.<hr> - Nom de l'établissement : ".mhe($sug_nom)."<hr> - Description : ".mhe($sug_description)."<hr>Confirmez ou rejetez les informations sur handyscop.";
		$send=new mailengine("vador@astrolab-univers.com",null,"Une suggestion d'établissement a été postée sur handyscop.fr",$notif);
		htmlredirect("index.php?m=etablissement&a=suggestindex");
	}
	
}
?>