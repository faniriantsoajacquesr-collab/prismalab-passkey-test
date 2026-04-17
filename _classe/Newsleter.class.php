<?php
class Newsleter extends Entity {
	public function __construct($id=0) {
		parent::__construct("newsleter", "new_id",$id);
	}
	
	static function create($newmail){
		extract($newmail);
		
		$new_subject=mres($new_subject);
		$new_contain=mres($new_contain);
		$new_date=date("y-m-d");
		
		$query="insert into newsleter values (null,'$new_subject','$new_date','$new_contain')";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
	}
	
	static function updater($data){
		
		extract($data);
		
		//$new_id=mres($new_id);
		$new_subject=mres($new_subject);
		$new_contain=mres($new_contain);
		$new_date=date("y-m-d");
		
		$query="update newsleter set new_subject='$new_subject',new_date='$new_date',new_contain='$new_contain' where new_id=$new_id";
		
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
	}
	
	static function sendletter($nlid){
		$getuser="select use_mail from user where use_newsletter=true";
		$exec=mysqli_query(self::$link,$getuser)or die(mysqli_error(self::$link));
		
		sleep(1);
		
		$getnl="select * from newsleter where new_id = $nlid";
		$newsletter=mysqli_query(self::$link,$getnl)or die(mysqli_error(self::$link));
		$newsletter=mysqli_fetch_array($newsletter);
		
		$success=0;
		foreach($exec as $user){
			$finmail=new mailengine($user["use_mail"],null,$newsletter["new_subject"],$newsletter["new_contain"]);
			sleep(0.5);
			$success++;
		}
		
		$msg="Ce mois-ci ".$exec->num_rows." adresses ont été trouvées comme destinataire. Et ".$success." mails ont été envoyés.";
		
		return $msg;
	}
	
}
?>