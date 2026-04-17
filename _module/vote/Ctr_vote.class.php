<?php

class Ctr_vote extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("vote", $action);
        $this->table="vote";
        $this->classTable = "Vote";
        $this->cle = "vot_id";
        $a = "a_$action";
        $this->$a();
    }

	//$_GET["id"] : id de l'enregistrement
	function a_del() {
		
		if(isset($_GET["back"])){
			$rooting="&a=seeall&id=".$_GET["back"];
		}else{
			$rooting="&a=index";
		}
		
		if(isset($_GET["id"])) {
			$id=mres($_GET["id"]);
			$verify=vote::selectAll("vote where vot_votant = $id");
			$verify=mysqli_fetch_array($verify);
			if(($verify["vot_votant"]==$id) or (isadmin()==true)){
				Vote::supprimer("vote","vot_id",$_GET["id"]);
			}
			
		}
		htmlredirect("index.php?m=etablissement".$rooting);
	}
}

?>