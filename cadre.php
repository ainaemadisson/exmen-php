<?php
//session_start();
/*****Verification du mot de passe ****/
require_once("config.php");
if(isset($_POST['mdp'])){
if($_POST['mdp']!="" and $_POST['pseudo']!=""){
	$mdp=$_POST['mdp'];
	$pseudo=$_POST['pseudo'];


	// avec erreur 
	$sql = mysqli_query($conn, "SELECT type, Num FROM login WHERE pseudo='$pseudo' AND passe='$mdp'");

	// en desous sans erreur
	// $sql = mysqli_query($conn, "SELECT COUNT(*) AS nb, type, Num FROM login WHERE pseudo='$pseudo' AND passe='$mdp' GROUP BY type, Num");
	$nb = $sql->fetch_assoc();
	if(mysqli_num_rows($sql) == 1){
		if($nb['type']=="etudiant")
			$_SESSION['etudiant']=$nb['Num'];
		else if($nb['type']=="prof")
			$_SESSION['prof']=$nb['Num'];
		else if($nb['type']=="admin")
			$_SESSION['admin']=$nb['Num'];
	}
	else{
	?>	<SCRIPT LANGUAGE="Javascript">alert("Login ou mot de passe incorrect");</SCRIPT><?php
	// if($nb == null){
	// 	header("Location: index.php");
	// }
	}
	}
	else{
	?> 	<SCRIPT LANGUAGE="Javascript">alert("Vous devez remplir tous les champs!");	</SCRIPT> 	<?php
	}
}
else if(isset($_GET['sortir'])){
session_destroy();
header("location:index.php");
}
function colspan($min,$max){
if(isset($_SESSION['admin']))
	return $max;
else
	return $min;
}
function rond(){
if(isset($_SESSION['admin']))
	return 'rounded-q1';	
else
	return 'rounded-company';
}
function Edition(){
 if(isset($_SESSION['admin']))
 return '<th colspan="2" class="rounded-company">EDITION</th>';
 else
 return '';
}
function Edition2(){//si on veut affcher edtition pour le prof aussi
 if(isset($_SESSION['admin']) or isset($_SESSION['prof']))
 return '<th colspan="2" class="rounded-company">EDITION</th>';
 else
 return '';
}
function rond2(){//si on veut affcher edtition pour le prof aussi
if(isset($_SESSION['admin']) or isset($_SESSION['prof']))
	return 'rounded-q1';	
else
	return 'rounded-company';
}
Function colspan2($min,$max){//si on veut affcher edtition pour le prof aussi
if(isset($_SESSION['admin']) or isset($_SESSION['prof']))
	return $max;
else
	return $min;
}
Function choixpardefault2($var1,$var2)//pour selection l'element   modifier par defautl
{
if($var1==$var2)
return 'selected="selected"';
else
return "";
}
$data=mysqli_query($conn,"select distinct nom from classe");
?>
<!DOCTYPE html>
<html>
<!-- <link rel="stylesheet" media="screen" type="text/css" title="Essai" href="style.css" /> -->
<link rel="stylesheet" media="screen" type="text/css" title="Essai" href="styles.css" />
<link rel="stylesheet" media="screen" type="text/css" title="Essai" href="table.css" />
<body>
<div class="ombre"></div>
<div class="entete"><center></center></div>

<div class="menu">
<!-- &nbsp;&nbsp;&nbsp;<font color="white">Menu</font><br/><br/> -->
<div id="monmenu" >
	<div class="key-logo">
		<img src="img/logo.png" alt="" class="nav-logo">
	</div>
	<ul class="niveau1">

		<!-- Ressources humaines -->
		<li><a href="#">Personnes</a>
			<ul class="niveau2">
				<li><a href="#">Étudiants</a>
					<ul class="niveau3">
						<li><a href="listeEtudiant.php?list=true">Consulter la liste</a>
							<ul class="niveau4">
								<?php $retour=mysqli_query($conn,"select distinct nom from classe");
								while($a=$retour->fetch_array()){
									echo '<li><a href="listeEtudiant.php?nomcl='.$a['nom'].'">'.$a['nom'].'</a></li>';
								}
								?>
							</ul>
						</li>
						<?php 
						if(isset($_SESSION['admin']) or isset($_SESSION['prof'])){
							echo '<li><a href="afficher_note.php">Consulter les notes</a><ul class="niveau3">';
							while($nomcl=$data->fetch_array()){
								echo '<li><a href="afficher_note.php?nomcl='.$nomcl['nom'].'">'.$nomcl['nom'].'</a></li>';
							}
							echo '</ul></li>';
							if(!isset($_SESSION['prof'])){
								echo '<li><a href="Ajout_etudiant.php">Ajouter un etudiant</a></li>';
							}
						}
						if(isset($_SESSION['etudiant'])){
							echo '<li><a href="note_etudiant.php">Consulter les notes</a></li>';
						}
						?>
						<li><a href="chercher_eleve.php?cherche_eleve=true">Chercher un étudiant</a></li>
					</ul>
				</li>

				<li><a href="#">Enseignants</a>
					<ul class="niveau3">
						<li><a href="afficher_prof.php">Liste des enseignants</a></li>
						<?php if((isset($_SESSION['admin'])) or (isset($_SESSION['prof']))){
							if(!isset($_SESSION['prof'])){
								echo '<li><a href="ajout_prof.php">Ajouter un enseignant</a></li>';
							}
						} ?>	
						<li><a href="chercher_prof.php?cherche_prof=true">Chercher un enseignant</a></li>
					</ul>
				</li>
			</ul>
		</li>

		<!-- Organisation scolaire -->
		<li><a href="#">Organisation</a>
			<ul class="niveau2">
				<li><a href="#">Classes</a>
					<ul class="niveau3">
						<li><a href="affiche_classe.php">Voir les classes</a></li>
						<?php if(isset($_SESSION['admin'])) echo '<li><a href="ajout_classe.php">Ajouter une classe</a></li>'; ?>
					</ul>
				</li>
				<li><a href="#">Stages</a>
					<ul class="niveau3">
						<li><a href="afficher_stage.php">Voir les stages</a></li>
						<?php if(isset($_SESSION['admin'])) echo '<li><a href="ajout_stage.php">Ajouter un stage</a></li>'; ?>
						<li><a href="chercher_stage.php?cherche_stage=true">Chercher un stage</a></li>
					</ul>
				</li>
				<?php if(isset($_SESSION['admin']) or isset($_SESSION['prof'])) { ?>
				<li><a href="#">Conseil</a>
					<ul class="niveau3">
						<li><a href="affiche_conseil.php">Voir les conseils</a></li>
						<?php if(isset($_SESSION['admin'])) echo '<li><a href="ajout_conseil.php">Ajouter un conseil</a></li>'; ?>
					</ul>
				</li>
				<?php } ?>
			</ul>
		</li>

		<!-- Gestion pédagogique -->
		<li><a href="#">Gestion des Cours</a>
			<ul class="niveau2">
				<li><a href="#">Matières</a>
					<ul class="niveau3">
						<li><a href="#">Voir les matières</a>
							<ul class="niveau4">
								<?php while($nomcl=$data->fetch_array()){
									echo '<li><a href="afficher_matiere.php?nomcl='.$nomcl['nom'].'">'.$nomcl['nom'].'</a></li>';
								} ?>
							</ul>
						</li>
						<?php if(isset($_SESSION['admin'])) echo '<li><a href="ajout_matiere.php">Ajouter une matière</a></li>'; ?>
					</ul>
				</li>
				<?php if(isset($_SESSION['admin']) or isset($_SESSION['prof'])) { ?>
				<li><a href="#">Évaluation</a>
					<ul class="niveau3">
						<li><a href="ajout_eval.php">Ajouter une évaluation</a></li>
						<li><a href="afficher_evaluation.php">Voir les évaluations</a></li>
					</ul>
				</li>
				<li><a href="#">Devoirs</a>
					<ul class="niveau3">
						<li><a href="ajout_devoir.php">Ajouter un devoir</a></li>
						<li><a href="afficher_devoir.php">Voir les devoirs</a></li>
					</ul>
				</li>
				<?php } ?>
				<li><a href="#">Enseignement</a>
					<ul class="niveau3">
						<li><a href="afficher_enseign.php">Voir les enseignements</a></li>
						<?php if(isset($_SESSION['admin'])) echo '<li><a href="ajout_enseignement.php">Ajouter un enseignement</a></li>'; ?>
					</ul>
				</li>
			</ul>
		</li>

		<!-- Suivi et résultats -->
		<li><a href="#">Résultat</a>
			<ul class="niveau2">
				<?php if(isset($_SESSION['admin']) or isset($_SESSION['prof'])) { ?>
				<li><a href="#">Bulletins</a>
					<ul class="niveau3">
						<li><a href="afficher_bulettin.php">Note finale d'un étudiant</a></li>
					</ul>
				</li>
				<?php } ?>
				<li><a href="#">Diplômes</a>
					<ul class="niveau3">
						<li><a href="type_diplome.php">Types de diplômes</a></li>
						<?php if(isset($_SESSION['admin']) or isset($_SESSION['prof'])) echo '<li><a href="diplome_obt.php">Diplômes obtenus</a></li>'; ?>
						<?php if(isset($_SESSION['admin'])) {
							echo '<li><a href="ajout_diplome.php?ajout_type">Ajouter un nouveau type</a></li>';
							echo '<li><a href="ajout_diplome.php?ajout_diplome">Ajouter une obtention</a></li>';
						} ?>
					</ul>
				</li>
			</ul>
		</li>

	</ul>
	<?php ?>
	<div class="key-sign">
		<a href="connexion.php" >connexion</a>
		<a href="inscription.php" >inscription</a>
	</div>
	</div>
</div>
