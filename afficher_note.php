<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('cadre.php');
?>
<div class="corp">
<?php
if (isset($_GET['nomcl'])) {
    $nomcl = $_GET['nomcl'];
    $_SESSION['nomcl'] = $nomcl;
    $data = mysqli_query($conn, "SELECT promotion FROM classe WHERE nom='$nomcl' ORDER BY promotion DESC");
?>
    <h2 class="titre-page">Sélection des critères</h2>
    <form action="afficher_note.php" method="POST" class="formulaire">
        <fieldset>
            <legend>Critères d'affichage</legend>
            <label>Promotion :</label>
            <select name="promotion">
                <?php while ($a = $data->fetch_array()) {
                    echo '<option value="'.$a['promotion'].'">'.$a['promotion'].'</option>';
                } ?>
            </select><br><br>
            <label>Semestre :</label>
            <select name="radiosem">
                <?php for ($i = 1; $i <= 4; $i++) {
                    echo '<option value="'.$i.'">Semestre '.$i.'</option>';
                } ?>
            </select><br><br>
            <input type="submit" value="Afficher" class="btn">
        </fieldset>
    </form>
<?php
}

if (isset($_POST['radiosem'])) {
    $nomcl = $_SESSION['nomcl'];
    $_SESSION['semestre'] = $_POST['radiosem'];
    $promo = $_POST['promotion'];
    $semestre = $_SESSION['semestre'];

    $donnee = mysqli_query($conn, "SELECT nommat FROM matiere, enseignement, classe 
        WHERE matiere.codemat = enseignement.codemat 
        AND enseignement.codecl = classe.codecl 
        AND nom='$nomcl' 
        AND enseignement.numsem='$semestre' 
        AND promotion='$promo'");
?>
    <h2 class="titre-page">Choisir une matière</h2>
    <form method="post" action="afficher_note.php" class="formulaire">
        <fieldset>
            <legend>Matières étudiées</legend>
            <?php
            $i = 1;
            while ($a = $donnee->fetch_array()) {
                echo '<input type="radio" name="radio" value="'.$a['nommat'].'" id="choix'.$i.'" required />
                      <label for="choix'.$i.'">'.$a['nommat'].'</label><br><br>';
                $i++;
            }
            ?>
        </fieldset>
        <input type="submit" value="Afficher les notes" class="btn">
    </form>
<?php
} elseif (isset($_POST['radio'])) {
    $semestre = $_SESSION['semestre'];
    $nommat = $_POST['radio'];
    $nomcl = $_SESSION['nomcl'];

    $donnee = mysqli_query($conn, "SELECT nomel, prenomel, nom, nommat, date_dev, coeficient, note 
        FROM eleve, classe, matiere, devoir, evaluation 
        WHERE eleve.codecl = classe.codecl 
        AND evaluation.numdev = devoir.numdev 
        AND devoir.codemat = matiere.codemat 
        AND evaluation.numel = eleve.numel 
        AND matiere.nommat = '$nommat' 
        AND nom = '$nomcl' 
        AND devoir.numsem = '$semestre'");
?>
    <h2 class="titre-page">Résultats - <?= htmlspecialchars($nommat) ?> (Semestre <?= $semestre ?>)</h2>
    <table class="table-notes">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Classe</th>
                <th>Matière</th>
                <th>Date du devoir</th>
                <th>Coefficient</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($a = $donnee->fetch_array()) { ?>
                <tr>
                    <td><?= $a['nomel'] ?></td>
                    <td><?= $a['prenomel'] ?></td>
                    <td><?= $a['nom'] ?></td>
                    <td><?= $a['nommat'] ?></td>
                    <td><?= $a['date_dev'] ?></td>
                    <td><?= $a['coeficient'] ?></td>
                    <td><?= $a['note'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>
</div>
<style>
   .corp {
    padding: 40px;
    background-color: #f2f9ff;
    min-height: 100vh;
    font-family: Arial, sans-serif;
}

.titre-page {
    text-align: center;
    color: #0c5fa0;
    margin-bottom: 30px;
    font-size: 26px;
}

.formulaire {
    background: #fff;
    border-radius: 10px;
    padding: 25px;
    max-width: 600px;
    margin: 0 auto 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.formulaire fieldset {
    border: none;
}

.formulaire legend {
    font-weight: bold;
    color: #0c5fa0;
    margin-bottom: 15px;
    font-size: 18px;
}

.formulaire label {
    display: inline-block;
    width: 140px;
    font-weight: bold;
    color: #333;
}

.formulaire select, .formulaire input[type="radio"] {
    margin-bottom: 10px;
}

.btn {
    background-color: #0c5fa0;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    margin-top: 10px;
}

.btn:hover {
    background-color: #0a4d85;
}

.table-notes {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    background: white;
    border-radius: 10px;
    overflow: hidden;
    margin-top: 20px;
}

.table-notes th, .table-notes td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #e0e0e0;
}

.table-notes thead {
    background-color: #0c5fa0;
    color: white;
}

.table-notes tr:nth-child(even) {
    background-color: #f1f7fd;
}

</style>