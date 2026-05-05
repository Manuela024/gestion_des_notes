<?php require 'config.php';

if(isset($_POST['ajouter'])){
    $nom = $_POST['nom'];

    // Insertion étudiant
    $stmt = $pdo->prepare("INSERT INTO etudiants(nom) VALUES(?)");
    $stmt->execute([$nom]);
    $etudiant_id = $pdo->lastInsertId();

    // Insertion des notes par matière
    $matieres = $_POST['matiere_id'];
    $notes    = $_POST['note'];

    foreach($matieres as $index => $matiere_id){
        if($notes[$index] != ''){
            $stmt = $pdo->prepare("INSERT INTO notes(etudiant_id, matiere_id, note) VALUES(?, ?, ?)");
            $stmt->execute([$etudiant_id, $matiere_id, $notes[$index]]);
        }
    }

    header("Location: index.php?success=1");
    exit();
}

// Récupérer les matières
$matieres = $pdo->query("SELECT * FROM matieres")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un étudiant - ETIC</title>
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
    <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
    <a href="ajouter.php" class="active"><i class="fas fa-user-plus"></i> Ajouter un étudiant</a>
</nav>

<!-- CONTENU -->
<div class="container">
    <div class="section-header">
        <h2><i class="fas fa-user-plus"></i> Ajouter un étudiant</h2>
    </div>

    <div class="form-container">
        <form method="post">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nom complet de l'étudiant</label>
                <input type="text" name="nom" placeholder="Ex: Kouassi Emmanuela" required>
            </div>

            <h3 class="notes-title"><i class="fas fa-book"></i> Notes par matière</h3>

            <div class="matieres-grid">
                <?php foreach($matieres as $index => $matiere): ?>
                <div class="matiere-item">
                    <input type="hidden" name="matiere_id[]" value="<?= $matiere['id'] ?>">
                    <label><?= $matiere['nom_matiere'] ?> <span class="coeff">(Coeff. <?= $matiere['coefficient'] ?>)</span></label>
                    <input type="number" name="note[]" min="0" max="20" step="0.5" placeholder="Note /20">
                </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" name="ajouter" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer l'étudiant
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>
        </form>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <p>© 2024 ETIC Marcory — Ecole Technique Informatique et Commerciale | Développé par Emmanuela</p>
</footer>

</body>
</html>