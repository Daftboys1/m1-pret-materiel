<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY designation")->fetchAll();
$erreurs = [];
$equipement = (int) ($_POST['equipement'] ?? $_GET['equipement'] ?? 0);
$emprunteur = trim($_POST['emprunteur'] ?? '');
$email = trim($_POST['email'] ?? '');
$date_sortie = trim($_POST['date_sortie'] ?? '');
$date_retour = trim($_POST['date_retour'] ?? '');
$remarques = trim($_POST['remarques'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }
    if (!in_array($equipement, array_column($disponibles, 'id'))) {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }
    // À toi : date de sortie vide, date de retour vide,
    // et retour avant la sortie ($date_retour < $date_sortie)

    if (empty($erreurs)) {
        $pdo->beginTransaction();
        $req = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $req->execute([$equipement, $emprunteur, $email, $date_sortie, $date_retour, $remarques]);
        // À toi : un prepare + execute avec
        // UPDATE equipements SET etat = ... WHERE id = ?
        $pdo->commit();
        header('Location: detail.php?id=' . $equipement);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Nouveau prêt | Prêt de matériel</title>
</head>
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
          <a class="nav-link" href="liste.html">Équipements</a>
          <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
        </div>
      </div>
    </div>
  </nav>
</header>

  <main class="container my-4">
    <h1>Nouveau prêt</h1>
    <?php if ($erreurs): ?>
      <div class="alert alert-danger"><ul>
        <?php foreach ($erreurs as $erreur): ?><li><?= e($erreur) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>
    <form action="#" method="post">

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunteur) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($email) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] == $equipement ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
          <!-- compléter avec vos équipements -->
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($date_sortie) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($date_retour) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" class="form-control" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
