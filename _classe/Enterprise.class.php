<?php
class Enterprise extends Entity {
	public function __construct($id=0) {
		parent::__construct("enterprise", "ent_id",$id);
	}
	
	static function addNew($data){
		extract($data);
		$ent_name=mres($ent_name);
		$ent_mail=mres($ent_mail);
		$ent_adress=mres($ent_adress);
		$ent_siren=mres($ent_siren);
		$ent_profil_update_on=date("Y-m-d H:i:s");
		if(isset($_SESSION["id"])){
			$manager=$_SESSION["id"];
		}else{
			print("unexpected error happend, impossible to get your ID<br>");
		}
		
		$query_add="insert into enterprise values(null, '$ent_name', '$ent_mail', '$ent_adress', '$ent_siren',0,'$ent_profil_update_on')";
		$exec=mysqli_query(self::$link,$query_add)or die(mysqli_error(self::$link));
		$id=mysqli_insert_id(self::$link);
		
		if(is_null($id)){
			print("error, none id found., latter will be redirected to a error page.<br>");
		}
		
		$query_link_to="insert into rll_manager values(null, $manager,$id)";
		$exec_saving=mysqli_query(self::$link,$query_link_to)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=enterprise&a=index");
		
	}
	static function update($data){
		extract($data);
		$ent_id=mres($ent_id);
		$ent_name=mres($ent_name);
		$ent_mail=mres($ent_mail);
		$ent_adress=mres($ent_adress);
		$ent_siren=mres($ent_siren);
		$ent_profil_update_on=date("Y-m-d H:i:s");
		
		if(isset($_SESSION["id"])){
			$manager=$_SESSION["id"];
		}else{
			print("unexpected error happend, impossible to get your ID<br>");
			return false;
		}
		
		$query="update enterprise set ent_name='$ent_name', ent_mail='$ent_mail', ent_adress='$ent_adress', ent_siren='$ent_siren',ent_validation=0,ent_profil_update_on='$ent_profil_update_on' where ent_id=$ent_id";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
	}
	
	static function validate($enterprise){
		$enterprise=mres($enterprise);
		
		$query="update enterprise set ent_validation=1 where ent_id=$enterprise";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
	}
	
	static function lookforUser($data){
		$username=mres($data["username"]);
		$enterprise_id=(int)$data["enterprise_id"];
		
		$query="select u.use_id,u.use_name from user u where u.use_name like '%$username%' and not exists(select 1 from rll_manager rm where rm.rlm_enterprise=$enterprise_id and rlm_manager=u.use_id)";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		return $exec;
	}
	
	static function addManager($user){
		extract($user);
		$firm=(int)$enterprise_id;
		$user_id=mres($user_id);
		
		$query="insert into rll_manager values(null, $user_id,$firm)";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=enterprise&a=staf&id=$firm");
	}
}
?>