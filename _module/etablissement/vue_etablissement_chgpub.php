<h1>justification de la décision.</h1>
<form method="post" action="<?=hlien("etablissement","chgpub&votid=$votid")?>">
	<div class='form-group'>
		<label for='explain'>Entrez l'explication motivant votre décision consernant se vote.</label>
		<textarea name="explain" id="explain" class='form-control'></textarea>
	</div>
	<input class="btn btn-success" type="submit" name="btsubmit" value="Valider" />
</form>              