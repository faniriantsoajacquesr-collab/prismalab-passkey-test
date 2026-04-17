<?php

class Ctr_mud extends Ctr_controleur {

    public function __construct($action) {
		parent::__construct("mud",$action);
        $a = "a_$action";
        $this->$a();
    }
    
	public function a_webmud() {
		$this->gabarit = __DIR__ . "/../../_gabarit/mud_webmud.php";
		require $this->gabarit;
	}
	
}
?>
