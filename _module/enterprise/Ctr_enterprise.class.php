<?php

class Ctr_enterprise extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("enterprise", $action);
        $this->table="enterprise";
        $this->classTable = "Enterprise";
        $this->cle = "ent_id";
        $a = "a_$action";
        $this->$a();
    }
	
	function a_index(){
		isauth(true);
		
		$my_id=mres($_SESSION["id"]);
		$all_enterprise=enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id and rlm_manager=$my_id");
		
		
		require $this->gabarit;
	}
	
	function a_superindex(){
		isauth(true);
		onlyadmin();
		
		$all_enterprise=enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id");
		
		require $this->gabarit;
	}
	
	
	function a_addnew(){
		isauth(true);
		
		if(isset($_POST["btsubmit"])){
			enterprise::addNew($_POST);
		}
		
		require $this->gabarit;
	}
	
	function a_edit(){
		isauth(true);
		if(!isset($_GET["id"])){
			htmlredirect("index.php");
		}
		
		$enterprise_id=mres($_GET["id"]);
		$manager_id=mres($_SESSION["id"]);
		
		if(isadmin()==true){
			$data=Enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id and ent_id=$enterprise_id");
		}else{
			$data=enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id and ent_id=$enterprise_id and rlm_manager=$manager_id");
		}
		
		if(is_null($data)){
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		$data=mysqli_fetch_array($data);
		extract($data);
		
		if(isset($_POST["btsubmit"])){
			$_POST["ent_id"]=$enterprise_id;
			Enterprise::update($_POST);
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		require $this->gabarit;
	}
	
	function a_del(){
		isauth(true);
		
		if(!isset($_GET["id"])){
			htmlredirect("index.php");
		}
		
		$manager_id=mres($_SESSION["id"]);
		$enterprise_id=mres($_GET["id"]);
		
		if(isadmin()==true){
			$data=Enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id and ent_id=$enterprise_id");
		}else{
			$data=Enterprise::selectAll("enterprise,rll_manager where rlm_enterprise=ent_id and ent_id=$enterprise_id and rlm_manager=$manager_id");
		}
		
		if(is_null($data)){
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		$data=mysqli_fetch_array($data);
		extract($data);
		
		if(isset($_POST["yes"])){
			Enterprise::supprimer("enterprise","ent_id",$enterprise_id);
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		if(isset($_POST["no"])){
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		require $this->gabarit;
	}
	
	function a_validation(){
		onlyadmin();
		$all_enterprise=Enterprise::selectAll("enterprise where ent_validation=0");
		if(isset($_GET["id"])){
			Enterprise::validate($_GET["id"]);
			htmlredirect("index.php?m=enterprise&a=validation");
		}
		
		require $this->gabarit;
	}
	
	function a_staf(){
		isauth(true);
		
		if(!isset($_GET["id"])){
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		$enterprise_id=mres($_GET["id"]);
		
		$managers_list=mysqli_fetch_all(Enterprise::selectAll("enterprise,rll_manager,user where rlm_enterprise=$enterprise_id and ent_id=$enterprise_id and use_id=rlm_manager"), MYSQLI_ASSOC);
		
		if((isadmin()==false) and (!in_array($_SESSION["id"],$managers_list))){
			htmlredirect("index.php");
		}
		
		if(isset($_POST["search"])){
			$_POST["enterprise_id"]=$enterprise_id;
			$resulth=Enterprise::lookforUser($_POST);
		}
		
		if(isset($_POST["save"])){
			$_POST["enterprise_id"]=$enterprise_id;
			Enterprise::addManager($_POST);
		}
		
		require $this->gabarit;
	}
	
	function a_remanager(){
		isauth(true);
		
		if(!isset($_GET["id"])){
			htmlredirect("index.php");
		}
		
		if(!isset($_GET["eid"])){
			htmlredirect("index.php");
		}
		if(!isset($_GET["uid"])){
			htmlredirect("index.php");
		}
		
		$adel=mres($_GET["id"]);
		$eadel=mres($_GET["eid"]);
		$uadel=mres($_GET["uid"]);
		$manager_id=mres($_SESSION["id"]);
		
		$data=Enterprise::selectAll("rll_manager,user where rlm_enterprise=$eadel and rlm_manager=$uadel and use_id=rlm_manager");
		
		if($data->num_rows==0){
			htmlredirect("index.php?m=enterprise&a=index");
		}
		
		$data=mysqli_fetch_assoc($data);
		
		if((!in_array($manager_id,$data)) and (!isadmin())){
			htmlredirect("index.php");
		}
		
		extract($data);
		
		if(isset($_POST["yes"])){
			Enterprise::supprimer("rll_manager","rlm_id",$adel);
			htmlredirect("index.php?m=enterprise&a=staf&id=$eadel");
		}
		
		if(isset($_POST["no"])){
			htmlredirect("index.php?m=enterprise&a=staf&id=$eadel");
		}
		
		require $this->gabarit;
	}
	
}
?>