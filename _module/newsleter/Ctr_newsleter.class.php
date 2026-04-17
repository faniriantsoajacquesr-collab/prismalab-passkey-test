<?php

class Ctr_newsleter extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("newsleter", $action);
        $this->table="newsleter";
        $this->classTable = "Newsleter";
        $this->cle = "new_id";
        $a = "a_$action";
        $this->$a();
    }

	function a_index() {
		rightcheck();
		
		$result=Newsleter::selectAll("newsleter");
		
		require $this->gabarit;
	}
	
	//$_GET["id"] : id de l'enregistrement
	function a_edit() {
		rightcheck();
		
		if(isset($_GET["id"])){
			$id=mres($_GET["id"]);
		}else{
			htmlredirect("index.php?m=newsleter&a=index");
		}
		
		$data=mysqli_fetch_array(newsleter::selectAll("newsleter where new_id=$id"));
		extract($data);
		
		if(isset($_POST["btsubmit"])){
			$_POST["new_id"]=$id;
			newsleter::updater($_POST);
			
			htmlredirect("index.php?m=newsleter&a=index");
		}
		
		require $this->gabarit;
	}
	
	//param GET id 
	function a_del() {
		rightcheck();
		if (isset($_GET["id"])) {
			$id=mres($_GET["id"]);
			Newsleter::supprimer("newsleter","new_id",$id);
		}
		htmlredirect("index.php?m=newsleter");
	}
	
	function a_redac(){
		rightcheck();
		
		if(isset($_POST["btsubmit"])){
			newsleter::create($_POST);
			htmlredirect("index.php?mnewsleter&a=index");
		}
		
		require $this->gabarit;
	}
	
	function a_send(){
		rightcheck();
		if(!isset($_GET["id"])){
			htmlredirect("index.php?m=newsleter&a=index");
		}
		
		$id=mres($_GET["id"]);
		$sended=newsleter::sendletter($id);
		
		require $this->gabarit;
	}
	
}
?>