<?php
class Vote extends Entity {
	public function __construct($id=0) {
		parent::__construct("vote", "new_id",$id);
	}
	
}
?>