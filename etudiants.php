<?php require 'config.php';

// Ajouter un étudiant sans notes
if(isset($_POST['ajouter_nom'])){
    $nom = $_POST['nom'];
    $stmt = $pdo->prepare("INSERT INTO etudiants(nom) VALUES(?)");
    $stmt->execute([$nom]);
    $message_success = "Étudiant ajouté avec succès !";
}

// Supprimer un étudiant
if(isset($_GET['supprimer'])){
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
    $message_danger = "Étudiant supprimé !";
}

// Récupérer tous les étudiants
$etudiants = $pdo->query("SELECT * FROM etudiants ORDER BY nom")->fetchAll();
$total = count($etudiants);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Étudiants - ETIC</title>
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
    <a href="index.php"><i class="fas fa-home"></i> Tableau de bord</a>
    <a href="etudiants.php" class="active"><i class="fas fa-users"></i> Liste des étudiants</a>
    <a href="ajouter.php"><i class="fas fa-user-plus"></i> Ajouter un étudiant</a>
</nav>

<!-- CONTENU -->
<div class="container">

    <?php if(isset($message_success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= $message_success ?>
        </div>
    <?php endif; ?>

    <?php if(isset($message_danger)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-trash"></i> <?= $message_danger ?>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE AJOUT RAPIDE -->
    <div class="form-container" style="margin-bottom: 30px;">
        <h2 class="notes-title"><i class="fas fa-user-plus"></i> Ajouter un étudiant dans la liste</h2>
        <form method="post" style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>Nom complet de l'étudiant</label>
                <input type="text" name="nom" placeholder="Ex: Kouassi Emmanuela" required>
            </div>
            <button type="submit" name="ajouter_nom" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter
            </button>
        </form>
    </div>

    <!-- LISTE DES ETUDIANTS -->
    <div class="section-header">
        <h2><i class="fas fa-users"></i> Liste des étudiants — <?= $total ?> étudiant(s)</h2>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom de l'étudiant</th>
                    <th>Statut des notes</th>
                    <th>Moyenne</th>
                    <th>Mention</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            foreach($etudiants as $etudiant):
                $id = $etudiant['id'];

                // Récupérer les notes
                $notesReq = $pdo->prepare("
                    SELECT n.note, m.nom_matiere, m.coefficient 
                    FROM notes n 
                    JOIN matieres m ON n.matiere_id = m.id 
                    WHERE n.etudiant_id = ?
                ");
                $notesReq->execute([$id]);
                $notes = $notesReq->fetchAll();

                // Calcul moyenne
                $total_points = 0;
                $total_coeff  = 0;
                foreach($notes as $n){
                    $total_points += $n['note'] * $n['coefficient'];
                    $total_coeff  += $n['coefficient'];
                }
                $moyenne = $total_coeff > 0 ? round($total_points / $total_coeff, 2) : 0;

                // Mention
                if($total_coeff == 0){
                    $mention = "<span class='mention mention-passable'>Pas de notes</span>";
                } elseif($moyenne >= 16){
                    $mention = "<span class='mention mention-excellent'>Excellent</span>";
                } elseif($moyenne >= 14){
                    $mention = "<span class='mention mention-tresbien'>Très Bien</span>";
                } elseif($moyenne >= 12){
                    $mention = "<span class='mention mention-bien'>Bien</span>";
                } elseif($moyenne >= 10){
                    $mention = "<span class='mention mention-passable'>Passable</span>";
                } else {
                    $mention = "<span class='mention mention-echec'>Échec</span>";
                }
            ?>
                <tr>
                    <td><strong><?= $i++ ?></strong></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="avatar">
                                <?= strtoupper(substr($etudiant['nom'], 0, 1)) ?>
                            </div>
                            <strong><?= $etudiant['nom'] ?></strong>
                        </div>
                    </td>
                    <td>
                        <?php if(count($notes) > 0): ?>
                            <span class="badge-notes badge-ok">
                                <i class="fas fa-check"></i> <?= count($notes) ?> matière(s) notée(s)
                            </span>
                        <?php else: ?>
                            <span class="badge-notes badge-vide">
                                <i class="fas fa-clock"></i> Pas encore de notes
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($total_coeff > 0): ?>
                            <strong class="moyenne"><?= $moyenne ?>/20</strong>
                        <?php else: ?>
                            <span style="color:#aaa;">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $mention ?></td>
                    <td>
                        <a href="ajouter.php?etudiant_id=<?= $id ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Notes
                        </a>
                        <a href="?supprimer=<?= $id ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Supprimer <?= $etudiant['nom'] ?> ?')">
                           <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2026 ETIC Marcory — Ecole Technique Informatique et Commerciale | Développé par ADOU Emmanuela</p>
</footer>

</body>
</html>