<?php
session_start();
include('cadre.php');
?>
<div class="corp">
<img src="titre_img/ajout_matiere.png" class="position_titre">
<div class="formulaire">
<pre>
<?php
if(isset($_POST['promotion'])){
$_SESSION['promo']=$_POST['promotion'];//pour l'envoyer la 2eme fois 
$_SESSION['nomcl']=$_POST['nomcl'];
?>
<form action="ajout_matiere.php" method="POST" >
Veuillez saisir la nouvelle matière : <br/><br/>
Matière       :      <input type="text" name="nommat"><br/><br/>
<center><input type="image" src="button.png"></center>
</form>
<?php }
else if(isset($_POST['nommat'])){//s'il a cliquer sur ajouter la 2eme fois
	if($_POST['nommat']!=""){
		$nomcl=$_SESSION['nomcl'];
		$nommat=addslashes(Htmlspecialchars($_POST['nommat']));
		$promo=$_SESSION['promo'];
		$codecl=$codeclasse['codecl'];
		$codeclasse=(mysqli_query($conn,"select codecl from classe where nom='$nomcl' and promotion='$promo'"))->fetch_array();
		$bool=true;
		$compte=(mysqli_query($conn,"select count(*) as nb from matiere where nommat='$nommat' and codecl='$codecl'"))->fetch_array();
		if($compte['nb']>0){
			$bool=false;
			?> <SCRIPT LANGUAGE="Javascript">	alert("Erreur d\'insertion, l\'enregistrement existe déja"); </SCRIPT> <?php
		}
		if($bool==true){
			mysqli_query($conn,"insert into matiere(nommat,codecl) values ('$nommat','$codecl')");
		?> <SCRIPT LANGUAGE="Javascript">	alert("Ajouté avec succés!"); </SCRIPT> <?php
		}
	}
	else {
	?> <SCRIPT LANGUAGE="Javascript">	alert("Veuilliez remplire tous les champs!"); </SCRIPT> <?php
	}
	echo '<a href="Ajout_matiere.php">Revenir à la page précédente !</a>';
}
 else{
$data=mysqli_query($conn,"select distinct promotion from classe order by promotion desc");//select pour les promotions
$nomclasse=mysqli_query($conn,"select distinct nom from classe");
 ?>
 <form action="ajout_matiere.php" method="POST">
 Promotion        :             <select name="promotion"> 
	 echo '<option value="'.$a['promotion'].'">promotion</option>';
<?php while($a=($data)->fetch_array()){
}?></select><br/><br/>
Classe                 :         <select name="nomcl"> 
	echo '<option value="<?php $a['nom']?>">nom</option>';
<?php while($a=($nomclasse)->fetch_array()){
}?></select><br/><br/>
<center><input type="submit" value="Suivant"></center>
</form>
<?php } ?>
</pre>
</div>
</div>
</html>
