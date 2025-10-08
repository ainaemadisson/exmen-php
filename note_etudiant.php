<?php
session_start();
include('cadre.php');

if (isset($_SESSION['etudiant'])) {
    $id = $_SESSION['etudiant'];
    $data = mysqli_query($conn, "SELECT bulletin.numel, nomel, prenomel, nommat, numsem, promotion, notefinal, nom 
        FROM matiere, bulletin, eleve, classe 
        WHERE classe.codecl = eleve.codecl 
        AND bulletin.numel = eleve.numel 
        AND matiere.codemat = bulletin.codemat 
        AND eleve.numel = '$id' 
        ORDER BY numsem");
?>
<div class="corp">
    <h2 class="titre-page">Notes de l'étudiant</h2>
    <table class="table-notes">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Classe</th>
                <th>Promotion</th>
                <th>Matière</th>
                <th>Note finale</th>
                <th>Semestre</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($a = mysqli_fetch_array($data)) { ?>
            <tr>
                <td><?= $a['nomel'] ?></td>
                <td><?= $a['prenomel'] ?></td>
                <td><?= $a['nom'] ?></td>
                <td><?= $a['promotion'] ?></td>
                <td><?= $a['nommat'] ?></td>
                <td><?= $a['notefinal'] ?></td>
                <td>S<?= $a['numsem'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <div class="retour"><a href="index.php">← Retour à la page précédente</a></div>
</div>
<?php } ?>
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

.table-notes {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    background: white;
    border-radius: 10px;
    overflow: hidden;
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

.retour {
    margin-top: 20px;
    text-align: center;
}

.retour a {
    color: #0c5fa0;
    font-weight: bold;
    text-decoration: none;
}
</style>