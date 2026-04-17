<?php

class Ctr_comment extends Ctr_controleur {

	public function __construct($action) {
		parent::__construct("comment", $action);
		$this->table="comment";
		$this->classTable = "Comment";
		$this->cle = "com_id";
		$a = "a_$action";
		$this->$a();
	}
	
	function a_del() {
		if(($_SESSION["name"]==$_GET["nmv"]) or (isadmin()==true)){
			if (isset($_GET["id"])) {
				$id=mres($_GET["id"]);
				Comment::supprimer("comment","com_id",$id);
			}
		}
		if(isset($_GET["back"])){
			$back=$_GET["back"];
			htmlredirect("index.php?m=article&a=detail&id=$back");
		}else{
			htmlredirect("index.php?m=article&a=index");
		}
		
	}
}

?>