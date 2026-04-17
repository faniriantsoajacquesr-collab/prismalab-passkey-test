<?php

class Ctr_article extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("article", $action);
        $this->table="article";
        $this->classTable = "Article";
        $this->cle = "art_id";
        $a = "a_$action";
        $this->$a();
    }

	function a_index(){
		$setmod="";
		$setfilter="";
		
		if(isadmin()==false){
			$setmod="use";
		}else{
			$setmod="adm";
		}
		
		if(isset($_POST["filter"])){
			$setfilter=$_POST["filter"];
		} //end is set
		
		$result=article::getindex($setmod,$setfilter);
		
		$getfilters=mysqli_fetch_all(
			article::selectAll(
				"categorie c 
				JOIN programe p ON c.cat_programe = p.prog_id 
				ORDER BY p.prog_id, c.cat_nom
			"
		),
		MYSQLI_ASSOC
		);
		
		$filters=[];
		
		foreach($getfilters as $record){
			$thisprograme=intval($record['prog_id']);
			if(!isset($filters[$thisprograme])){
				$filters[$thisprograme]=[
					"prog_id"=>$thisprograme,
					"prog_nom"=>$record["prog_nom"],
					"categories"=>[]
				];
			} //end if
			$filters[$thisprograme]["categories"][]=["cat_id"=>(int)$record["cat_id"],"cat_nom"=>$record["cat_nom"]];
		} //end foreach
		
		
		
		require $this->gabarit;
	}
	
	//$_GET["id"] : id de l'enregistrement
	function a_edit() {
		rightcheck();
		
		if(!isset($_GET["artid"])){
			htmlredirect("index.php?m=article&a=index");
		}
		
		$artid=mres($_GET["artid"]);
		$article=mysqli_fetch_array(article::selectAll("article,categorie where art_id='$artid' and cat_id=art_categorie"));
		extract($article);
		
		$getfilters=mysqli_fetch_all(
			article::selectAll(
				"categorie c 
				JOIN programe p ON c.cat_programe = p.prog_id 
				ORDER BY p.prog_id, c.cat_nom
			"
		),
		MYSQLI_ASSOC
		);
		
		$filters=[];
		
		foreach($getfilters as $record){
			$thisprograme=intval($record['prog_id']);
			if(!isset($filters[$thisprograme])){
				$filters[$thisprograme]=[
					"prog_id"=>$thisprograme,
					"prog_nom"=>$record["prog_nom"],
					"categories"=>[]
				];
			} //end if
			$filters[$thisprograme]["categories"][]=["cat_id"=>(int)$record["cat_id"],"cat_nom"=>$record["cat_nom"]];
		} //end foreach
		
		if(isset($_POST["btsubmit"])){
			$_POST["art_id"]=$artid;
			article::updatedata($_POST);
		} //end isset
		
		require $this->gabarit;
	}
	
	//param GET id 
	function a_del() {
		rightcheck();
		
		if (isset($_GET["artid"])) {
			Article::supprimer("article","art_id",$_GET["artid"]);
		}
		htmlredirect("index.php?m=article");
	}
	
	
	function a_redac(){
		rightcheck();
		
		$getfilters=mysqli_fetch_all(
			article::selectAll(
				"categorie c 
				JOIN programe p ON c.cat_programe = p.prog_id 
				ORDER BY p.prog_id, c.cat_nom
			"
		),
		MYSQLI_ASSOC
		);
		
		$filters=[];
		
		foreach($getfilters as $record){
			$thisprograme=intval($record['prog_id']);
			if(!isset($filters[$thisprograme])){
				$filters[$thisprograme]=[
					"prog_id"=>$thisprograme,
					"prog_nom"=>$record["prog_nom"],
					"categories"=>[]
				];
			} //end if
			$filters[$thisprograme]["categories"][]=["cat_id"=>(int)$record["cat_id"],"cat_nom"=>$record["cat_nom"]];
		} //end foreach
		
		
		
		
		if(isset($_POST["btsubmit"])){
			article::saveindb($_POST);
		}
		require $this->gabarit;
	}
	
	
	public function a_chgpub(){
		rightcheck();
		
		if(isset($_GET["artid"])){
			$_GET["artid"]=mres($_GET["artid"]);
			article::pub($_GET["artid"]);
		}else{
			htmlredirect("index.php?m=article&a=index");
		}
	}
	
	public function a_detail(){
		if(isset($_GET["id"])){
			$id=mhe($_GET["id"]);
		}else{
			htmlredirect("index.php?m=article&a=index");
		}
		
		$connected=is_connected();
		
		$contain=mysqli_fetch_array(article::getindex("dtl",""));
		$comments=article::getcom("$id");
		
		//a ajouter :
		//si article est null on redirige a l'accueille.
		
		if(isset($_POST["btsubmit"])){
			$_POST["com_user"]=$_SESSION["id"];
			$_POST["com_article"]=$id;
			article::postcom($_POST);
		}
		
		require $this->gabarit;
	}
	
	public function a_moderate(){
		rightcheck();
		
		$result=article::getcom("*");
		
		require $this->gabarit;
	}
	
	public function a_compub(){
		rightcheck();
		
		if(isset($_GET["comid"])){
			article::compub($_GET["comid"]);
		}else{
			htmlredirect("index.php?m=article&a=moderate");
		}
	}
	
}
?>