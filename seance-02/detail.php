<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = (int) ($_GET['id'] ?? 0);
$req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$req->execute([$id]);
$prets = $req->fetchAll();
$req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$req->execute([$id]);
$eq = $req->fetch();

if (!$eq) {
    http_response_code(404);
}
$couleurs = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Vidéoprojecteur | Prêt de matériel</title></head>
<body>
    <header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav">
            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
            </div>
        </div>
        </div>
    </nav>
    </header>

    <main class="container my-4">
        <a href="liste.html">← Retour à la liste</a>
        <?php if (!$eq): ?>
        <div class="alert alert-danger mt-3">Équipement introuvable.</div>
        <?php else: ?>
            <div class="card my-3">
                <div class="card-body">
                <h1 class="h4">
                   <?= e($eq['reference']) ?> <?= e($eq['designation']) ?>
                    <span class="badge text-bg-success">Disponible</span>
                </h1>
                <a href="formulaire.html" class="btn btn-primary">Emprunter</a>
                </div>
            </div>
        <?php endif; ?>

        <h2 class="h5">Historique des prêts</h2>
        <ul>
            <?php foreach ($prets as $pret): ?>
                <li>
                    <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                    <?php if ($pret['date_retour_effective']): ?>(rendu le <?= e($pret['date_retour_effective']) ?>)<?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
