<?php
//the php maper
//list of the module of the site
$modules=array(
	"_default","article","comment","newsleter","user","etablissement","vote","mud","enterprise","passkey"
);

//list of all the actions of the site.
$actions=array(
	//comons
	"index","edit","del","redac","save",
	//_default
	"antibombing","contact","driverror","partners","passerror","mod","security","resources",
	//article
	"detail","moderate","chgpub","compub",
	//enterprise
	"validation","superindex","staf","remanager",
	//etablissements
	"seeall","addnew","chgpub","moderate","votpub","suggest","suggestindex","suggestvalidate","suggestremove",
	
	//nothing into comment
	
	//nothing into vote
	//mud
	"webmud",
	//newsletter
	"send",
	//user
	"forget","listall","login","mailconf","register","disconnect","chgsub",
	//passkey
	"activate","register","verify","login_options","login_verify","login_view",
);

?>