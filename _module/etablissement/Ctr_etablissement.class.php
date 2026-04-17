<?php

class Ctr_etablissement extends Ctr_controleur {
	public function __construct($action) {
		parent::__construct("etablissement", $action);
		$this->table="etablissement";
		$this->classTable = "Etablissement";
		$this->cle = "eta_id";
		$a = "a_$action";
		$this->$a();
	}
	
	function a_index() {
		$status=is_connected();
		if($status==true){
			$opttitle="<h2>Prismalab c'est: pour vous, par vous, avec vous.</h2>";
			$optmsg="Prismalab est mintenant dauté d'une page participative ou vous pouvez vous même enregistrer vos propres établissements.<br>Si l'établissement que vous souhaitez étudier ne figure pas dans se registre participatif, il suffit de le suggèrer. L'administrateur vérifiera les informations et les ajoutera a la base de donnée<br>ainsi tout les utilisateurs et utilisatrices de Prismalab pourrons partager leurs avie sur cette structure.<br>Si l'établissement où vous avez vous même étudié ne figure pas dans nos registre, n'ésitez pas à le suggèrer en suivant les étapes du formulair de proposition.<br>";
			$optlink="<a href='index.php?m=etablissement&a=suggest'>proposer un établissement</a><br>";
		}else{
			$opttitle="<h2>Rejoindre Prismalab, c'est rejoindre la lute</h2>";
			$optmsg="En étant connecté a Prismalab, vous pourrez nonseulement noter et évaluer les établissements enregistré et ainsi prendre part a la lute pour la protection des élèves handicapées, mais pas seulement.<br>Si vous ne trouvez pas l'établissement que vous souhaitez, la structure ou vous avez vous même été élève, n'ésitez pas a utiliser le formulair de suggestion d'établissement.<br>Les données serons étudiées par l'administrateur puis validées pour que toutes personne utilisant Prismalab puisse poster son avie sur cet établissement.<br>";
			$optlink="pas encore inscri?<br><a href='index.php?m=user&a=register'>créer un compte</a><br>J'ai déjà un compte!<br><a href='index.php?m=user&a=login'>Je me connect</a><br>";
		}
		
		$filters=etablissement::selectAll("handicape");
		if(!isset($_GET["flt"])){
			$result=Etablissement::classeur("");
			$uptitle="tout les établissements.";
		}else{
			$result=Etablissement::classeur($_GET["flt"]);
			foreach($filters as $geter){
				if($geter["hand_id"]==$_GET["flt"]){
					$uptitle="établissements classé dans ".$geter['hand_nom'];
				}
			}
		}
		
		require $this->gabarit;
	}
	
	//$_GET["id"] : id de l'enregistrement
	function a_edit() {
		rightcheck();
		
		if(!isset($_GET["id"])){
			htmlredirect("index.php?m=etablissement");
		}
		
		
		$id=$_GET["id"];
		
		$etab=mysqli_fetch_array(etablissement::selectAll("etablissement where eta_id=$id"));
		$publique=etablissement::selectAll("handicape");
		$pays=etablissement::selectAll("pays");
		$all_langage=etablissement::selectAll("langage");
		$comparlangage=etablissement::selectAll("rllangage,langage where rll_etablissement=$id and lan_id=rll_langage");
		
		if(isset($_POST["submit"])){
			$_POST["eta_id"]=$etab["eta_id"];
			etablissement::addetab($_POST,2);
		}
		
		require $this->gabarit;
	}
	
	function a_save() {
		rightcheck();
		
		if(isset($_POST["submit"])) {
			etablissement::addetab($_POST,2);
			htmlredirect("index.php?m=etablissement&a=index&flt=$eta_handicape");
		}
	}
	
	//param GET id 
	function a_del() {
		rightcheck();
		
		if (isset($_GET["id"])) {
			Etablissement::supprimer("etablissement","eta_id",$_GET["id"]);
		}
		htmlredirect("index.php?m=etablissement");
	}
	
	function a_seeall(){
		if(isset($_GET["id"])){
			$id=$_GET["id"];
			$connected=is_connected();
			$today=date("y-m-d");
			
			$detail=mysqli_fetch_array(etablissement::seeall($id,1));
			$detail["eta_nbvote"]=etablissement::countround($id,1);
			$detail["eta_moyenne"]=etablissement::countround($id,2);
			$coms=etablissement::seeall($id,2);
			$langage=etablissement::selectAll("rllangage,langage where rll_etablissement=$id and lan_id=rll_langage");
			
			if(isset($_POST["btsubmit"])){
				$_POST["vot_votant"]=$_SESSION["id"];
				$_POST["vot_resseveur"]=$id;
				$_POST["vot_dtm"]=$today;
				etablissement::postvote($_POST);
			}
			
		}else{
			htmlredirect("index.php?m=etablissement&a=index");
		}
		
		require $this->gabarit;
	}
	
	function a_addnew(){
		rightcheck();
		
		$publique=etablissement::selectAll("handicape");
		$pays=etablissement::selectAll("pays");
		$langage=etablissement::selectAll("langage");
		
		if(isset($_POST["submit"])){
			etablissement::addetab($_POST,1);
		}
		
		require $this->gabarit;
	}
	
	function a_chgpub(){
		
		if(isadmin()==false){
			htmlredirect("index.php");
		}
		
		if(!isset($_GET["votid"])){
			htmlredirect("index.php?m=etablissement&a=moderate");
		}else{
			$votid=$_GET["votid"];
		}
		
		if(isset($_POST["btsubmit"])){
			etablissement::votpub($votid,$_POST["explain"]);
		}
		
		require $this->gabarit;
	}
	
	function a_moderate(){
		if(isadmin()==false){
			htmlredirect("index.php?m=article&a=index");
		}
		
		$result=etablissement::getvote("*");
		
		require $this->gabarit;
	}
	
	function a_votpub(){
		
		if(isadmin()==false){
			htmlredirect("index.php");
		}
		
		if(isset($_GET["votid"])){
			etablissement::votpub($_GET["votid"]);
		}else{
			htmlredirect("index.php?m=etablissement&a=moderate");
		}
	}
	
	public function a_suggest(){
		is_auth();
		
		$publique=etablissement::selectAll("handicape");
		$pays=etablissement::selectAll("pays");
		
		if(isset($_POST["btsubmit"])){
			etablissement::suggestrecord($_POST);
		}
		
		require $this->gabarit;
	}
	
	public function a_suggestindex(){
		rightcheck();
		
		$suggestions=etablissement::selectAll("suggestion,handicape,pays where hand_id=sug_handicape and pay_id=sug_pays");
		
		require $this->gabarit;
	}
	
	public function a_suggestvalidate(){
		rightcheck();
		
		if(!isset($_GET["id"])){
			htmlredirect("index.php?m=etablissement&a=suggestindex");
		}
		
		$id=$_GET["id"];
		
		$data=mysqli_fetch_array(etablissement::selectAll("suggestion,pays,handicape where pay_id=sug_pays and hand_id=sug_handicape"));
		$publique=etablissement::selectAll("handicape");
		$pays=etablissement::selectAll("pays");
		$langage=etablissement::selectAll("langage");
		
		require $this->gabarit;
	}
	
	public function a_suggestremove(){
		rightcheck();
		
		if(isset($_GET["id"])) {
			etablissement::supprimer("suggestion","sug_id",$_GET["id"]);
		}
		htmlredirect("index.php?m=etablissement&a=suggestindex");
	}
	
}
?>