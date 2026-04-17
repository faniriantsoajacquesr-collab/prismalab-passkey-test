<?php
class Article extends Entity {
	public function __construct($id=0) {
		parent::__construct("article", "art_id",$id);
	}

	static function saveindb($article){
		$article["art_user"]=$_SESSION["id"];
		$article["art_date"]=date("y-m-d");
		$article["art_published"]=0;
		
		extract($article);
		
		$art_titre=mres($art_titre);
		$art_text=mres($art_text);
		
		$query="insert into article values (null, '$art_user', '$art_categorie', '$art_date', '$art_published','$art_titre', '$art_text')";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=article&a=index");
	}
	
	static function pub($article){
		$query="select art_published from article where art_id = $article";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$exec=mysqli_fetch_array($exec);
		if($exec["art_published"]==0){
			$pubupdate=1;
		}else{
			$pubupdate=0;
		}
		
		$updatequery="update article set art_published='$pubupdate' where art_id = $article";
		$exec=mysqli_query(self::$link,$updatequery)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=article&a=index");
	}
	
	static function updatedata($article){
		extract($article);
		
		$updatedate=date("y-m-d");
		$art_titre=mres($art_titre);
		$art_text=mres($art_text);
		
		
		$updatestr="update article set art_categorie=$art_categorie,art_date='$updatedate',art_titre='$art_titre',art_text='$art_text' where art_id=$art_id";
		$exec=mysqli_query(self::$link,$updatestr)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=article&a=index");
	}
	
	static function postcom($com){
		$com["com_date"]=date("y-m-d h:i");
		$com["com_published"]=0;
		$com["com_text"]=mres($com["com_text"]);
		extract($com);
		
		$query="insert into comment values (null, '$com_text', $com_user, $com_article, '$com_published', '$com_date')";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
	}
	
	static function compub($comment){
		$query="select com_published from comment where com_id = $comment";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		$exec=mysqli_fetch_array($exec);
		if($exec["com_published"]==0){
			$pubupdate=1;
		}else{
			$pubupdate=0;
		}
		
		$updatequery="update comment set com_published='$pubupdate' where com_id = $comment";
		$exec=mysqli_query(self::$link,$updatequery)or die(mysqli_error(self::$link));
		htmlredirect("index.php?m=article&a=moderate");
	}
	
	static function getcom($article){
		if($article=="*"){
			$condition="where com_article=art_id and com_user=use_id and com_published=0";
		}else{
			$condition="where com_article=$article and com_article=art_id and com_user=use_id and com_published=1";
		}
		
		$query="select com_id,com_texte,com_date,com_published,use_name,art_titre from comment,article,user $condition";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		return $exec;
	}
	
	static function getindex($mod,$filter){
		$fields="art_id,art_user,art_date,art_titre,art_published,cat_nom,use_name";
		$conditions="use_id=art_user and cat_id=art_categorie";
		
		if($mod=="use"){
			$conditions=$conditions." and art_published=1";
			$fields.=", SUBSTRING(art_text, 1, 100 - LOCATE(' ', REVERSE(SUBSTRING(art_text, 1, 80)))) AS art_text";
		}else if($mod=="adm"){
			$fields.=", SUBSTRING(art_text, 1, 100 - LOCATE(' ', REVERSE(SUBSTRING(art_text, 1, 80)))) AS art_text";
		}else if($mod=="ind"){
			$howmuch="select art_id from article where art_published=1";
			$exec=mysqli_query(self::$link,$howmuch)or die(mysqli_error(self::$link));
			$number=$exec->num_rows;
			if($number<2){
				$number=1;
			}else if ($number<4){
				$number=2;
			}else if($number<8){
				$number=3;
			}else{
				$number=(int)$number;
			}
			
			$fields.=", SUBSTRING(art_text, 1, 100 - LOCATE(' ', REVERSE(SUBSTRING(art_text, 1, 80)))) AS art_text";
			$conditions=$conditions." and art_published=1 and art_id>=$number";
			
		}else if($mod=="dtl"){
			    
			if(!isset($_GET["id"])){
				htmlredirect("index.php?m&article&a=index");
			}else{
				$id=filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
				
				if($id===false || $id === null){
					htmlredirect("index.php?m=article&a=index");
				}
				
				$conditions=$conditions." and art_id = ".$id;
				$fields=$fields.",art_text";
			}
		}
		
		if($filter!=""){
			if (strpos($filter, 'prog-') === 0){
				$conditions=$conditions." and cat_programe = ".(int)substr($filter, 5);
			}else if (strpos($filter, 'cat-') === 0) {
				$conditions=$conditions." and cat_id = ".(int)substr($filter, 4);
			} //end catorprog
		} //end is not ""
		
		
		
		$query="select $fields from article,categorie,user where $conditions order by art_date desc, art_id desc";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		return $exec;
	}
	
	static function comind(){
		$howmuch="select com_id from comment where com_published=1";
		$exec=mysqli_query(self::$link,$howmuch)or die(mysqli_error(self::$link));
		$number=$exec->num_rows;
		
		if($number<2){
			$number=1;
		}else if ($number<4){
			$number=2;
		}else if($number<8){
			$number=3;
		}else{
			$number;
		}
		$query="select com_date,com_texte,use_name,art_titre from comment,article,user where use_id=com_user and art_id=com_article and com_published=1 and com_id>=$number";
		$exec=mysqli_query(self::$link,$query)or die(mysqli_error(self::$link));
		return $exec;
	}
}
?>