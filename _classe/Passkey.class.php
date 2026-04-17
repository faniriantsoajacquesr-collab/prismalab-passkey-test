<?php

class Passkey extends Entity{
	public function __construct($id=0) {
		parent::__construct("user_credentials", "id",$id);
	}
}