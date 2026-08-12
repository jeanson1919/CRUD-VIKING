<?php
require_once "config/db.php";

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    header("Location: index.php?msg=Produit introuvable");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $quantite = intval($_POST['quantite']);

    $stmt = $pdo->prepare("UPDATE produits SET nom = ?, description = ?, prix = ?, quantite = ? WHERE id = ?");
    $stmt->execute([$nom, $description, $prix, $quantite, $id]);

    header("Location: index.php?msg=Produit modifie avec succes");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:600px">
    <h1 class="mb-4">Modifier le produit</h1>

    <form method="POST" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nom du produit</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($produit['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($produit['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Prix (Ar)</label>
            <input type="number" step="0.01" name="prix" class="form-control" value="<?= $produit['prix'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantite</label>
            <input type="number" name="quantite" class="form-control" value="<?= $produit['quantite'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre a jour</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
