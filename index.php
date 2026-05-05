<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes - ETIC</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<header>
    <div class="header-content">
        <img src="images/logo.jpeg" alt="Logo ETIC" class="logo">
        <div class="header-text">
            <h1>ETIC - Marcory</h1>
            <p>Ecole Technique Informatique et Commerciale</p>
            <p>Gestion des Notes — Filière : Génie Logiciel L3</p>
        </div>
    </div>
</header>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="active"><i class="fas fa-home"></i> Tableau de bord</a>
    <a href="etudiants.php"><i class="fas fa-users"></i> Liste des étudiants</a>
    <a href="ajouter.php"><i class="fas fa-user-plus"></i> Ajouter un étudiant</a>
</nav>

<!-- CONTENU -->
<div class="container">

<?php
// Récupérer tous les étudiants
$total_etudiants = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

// Calculer les moyennes de tous les étudiants
$req = $pdo->query("SELECT * FROM etudiants");
$admis = 0;
$echec = 0;
$total_moyenne = 0;
$meilleur_nom = "";
$meilleur_moyenne = 0;
$etudiants_data = [];

while($etudiant = $req->fetch()){
    $id = $etudiant['id'];
    $notesReq = $pdo->prepare("
        SELECT n.note, m.coefficient 
        FROM notes n 
        JOIN matieres m ON n.matiere_id = m.id 
        WHERE n.etudiant_id = ?
    ");
    $notesReq->execute([$id]);
    $notes = $notesReq->fetchAll();

    $total_points = 0;
    $total_coeff  = 0;
    foreach($notes as $n){
        $total_points += $n['note'] * $n['coefficient'];
        $total_coeff  += $n['coefficient'];
    }
    $moyenne = $total_coeff > 0 ? round($total_points / $total_coeff, 2) : 0;
    $total_moyenne += $moyenne;

    if($moyenne >= 10) $admis++;
    else $echec++;

    if($moyenne > $meilleur_moyenne){
        $meilleur_moyenne = $moyenne;
        $meilleur_nom = $etudiant['nom'];
    }
}

$moyenne_classe = $total_etudiants > 0 ? round($total_moyenne / $total_etudiants, 2) : 0;
?>

    <!-- STATISTIQUES -->
    <div class="stats-grid">
        <div class="stat-card bleu">
            <i class="fas fa-users"></i>
            <h2><?= $total_etudiants ?></h2>
            <p>Total Étudiants</p>
        </div>
        <div class="stat-card vert">
            <i class="fas fa-check-circle"></i>
            <h2><?= $admis ?></h2>
            <p>Admis</p>
        </div>
        <div class="stat-card rouge">
            <i class="fas fa-times-circle"></i>
            <h2><?= $echec ?></h2>
            <p>En Échec</p>
        </div>
        <div class="stat-card orange">
            <i class="fas fa-chart-line"></i>
            <h2><?= $moyenne_classe ?>/20</h2>
            <p>Moyenne Classe</p>
        </div>
    </div>

    <!-- MEILLEUR ETUDIANT -->
    <?php if($meilleur_nom != ""): ?>
    <div class="meilleur-etudiant">
        <i class="fas fa-trophy"></i>
        <div>
            <h3>🏆 Meilleur étudiant de la classe</h3>
            <p><strong><?= $meilleur_nom ?></strong> — Moyenne : <strong><?= $meilleur_moyenne ?>/20</strong></p>
        </div>
    </div>
    <?php endif; ?>

    <!-- REPARTITION DES MENTIONS -->
    <?php
    $excellent  = 0; $tresbien = 0; $bien = 0; $passable = 0; $echecM = 0;
    $req2 = $pdo->query("SELECT * FROM etudiants");
    while($etudiant = $req2->fetch()){
        $id = $etudiant['id'];
        $notesReq = $pdo->prepare("
            SELECT n.note, m.coefficient 
            FROM notes n 
            JOIN matieres m ON n.matiere_id = m.id 
            WHERE n.etudiant_id = ?
        ");
        $notesReq->execute([$id]);
        $notes = $notesReq->fetchAll();
        $total_points = 0; $total_coeff = 0;
        foreach($notes as $n){
            $total_points += $n['note'] * $n['coefficient'];
            $total_coeff  += $n['coefficient'];
        }
        $moyenne = $total_coeff > 0 ? round($total_points / $total_coeff, 2) : 0;
        if($moyenne >= 16)      $excellent++;
        elseif($moyenne >= 14)  $tresbien++;
        elseif($moyenne >= 12)  $bien++;
        elseif($moyenne >= 10)  $passable++;
        else                    $echecM++;
    }
    ?>

    <div class="section-header" style="margin-top:40px;">
        <h2><i class="fas fa-chart-bar"></i> Répartition des Mentions</h2>
    </div>

    <div class="mentions-grid">
        <div class="mention-stat mention-excellent">
            <h3><?= $excellent ?></h3>
            <p>Excellent (≥16)</p>
        </div>
        <div class="mention-stat mention-tresbien">
            <h3><?= $tresbien ?></h3>
            <p>Très Bien (≥14)</p>
        </div>
        <div class="mention-stat mention-bien">
            <h3><?= $bien ?></h3>
            <p>Bien (≥12)</p>
        </div>
        <div class="mention-stat mention-passable">
            <h3><?= $passable ?></h3>
            <p>Passable (≥10)</p>
        </div>
        <div class="mention-stat mention-echec">
            <h3><?= $echecM ?></h3>
            <p>Échec (&lt;10)</p>
        </div>
    </div>

    <!-- ACCES RAPIDES -->
    <div class="section-header" style="margin-top:40px;">
        <h2><i class="fas fa-bolt"></i> Accès Rapides</h2>
    </div>

    <div class="acces-grid">
        <a href="etudiants.php" class="acces-card">
            <i class="fas fa-users"></i>
            <h3>Liste des Étudiants</h3>
            <p>Voir tous les étudiants avec leurs notes</p>
        </a>
        <a href="ajouter.php" class="acces-card">
            <i class="fas fa-user-plus"></i>
            <h3>Ajouter un Étudiant</h3>
            <p>Enregistrer un nouvel étudiant</p>
        </a>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 ETIC Marcory — Ecole Technique Informatique et Commerciale | Développé par ADOU Emmanuela</p>
</footer>

</body>
</html>