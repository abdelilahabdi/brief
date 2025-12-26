

<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/database.php';

$pdo = getConnection();


$flashType = null;
$flashMsg  = null;

if (!empty($_GET['success'])) {
    if ($_GET['success'] === 'add')       
         { $flashType='success'; $flashMsg=' etudiant ajout'; }
    if ($_GET['success'] === 'updated')   
         { $flashType='success'; $flashMsg=' etudiant modifi'; }
    if ($_GET['success'] === 'deleted')   
         { $flashType='success'; $flashMsg=' etudiant supprim'; }
    if ($_GET['success'] === 'note_added')
         { $flashType='success'; $flashMsg=' Note ajout.'; }
}
if (!empty($_GET['error'])) {
    $flashType='danger';
    $flashMsg=' Erreur : ' . htmlspecialchars($_GET['error']);
}


$sql = "
SELECT 
  e.id, e.nom, e.prenom, e.email, e.classe,
  COUNT(n.id) AS nb_notes,
  ROUND(SUM(n.note * n.coefficient) / NULLIF(SUM(n.coefficient), 0), 2) AS moyenne,
  MIN(n.note) AS note_min,
  MAX(n.note) AS note_max
FROM etudiants e
LEFT JOIN notes n ON n.etudiant_id = e.id
GROUP BY e.id
ORDER BY e.id DESC
";
$etudiants = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gestion École - Étudiants</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h1>📚 Gestion des Étudiants et Notes</h1>

  <?php if ($flashType && $flashMsg): ?>
    <div class="alert alert-<?= $flashType ?> mt-3">
      <?= $flashMsg ?>
    </div>
  <?php endif; ?>

  <div class="mb-3 mt-3">
    <a href="etudiants/ajouter_etudiant.php" class="btn btn-primary">➕ Nouvel Étudiant</a>
    <a href="notes/ajouter_note.php" class="btn btn-success">📝 Ajouter une Note</a>
  </div>

  <table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nom Complet</th>
        <th>Email</th>
        <th>Classe</th>
        <th>Nb Notes</th>
        <th>Moyenne</th>
        <th>Min/Max</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php if (empty($etudiants)): ?>
        <tr>
          <td colspan="8" class="text-muted">Aucun étudiant dans la base.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($etudiants as $e): ?>
          <tr>
            <td><?= (int)$e['id'] ?></td>
            <td><?= htmlspecialchars($e['nom'].' '.$e['prenom']) ?></td>
            <td><?= htmlspecialchars($e['email']) ?></td>
            <td><?= htmlspecialchars($e['classe']) ?></td>
            <td><?= (int)$e['nb_notes'] ?></td>

            <td><?= $e['moyenne'] !== null ? htmlspecialchars($e['moyenne']) : '-' ?></td>

            <td>
              <?= $e['note_min'] !== null ? htmlspecialchars($e['note_min']) : '-' ?>
              /
              <?= $e['note_max'] !== null ? htmlspecialchars($e['note_max']) : '-' ?>
            </td>

            <td class="d-flex gap-2">
              <a href="etudiants/etudiant_details.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-info">
                Détails
              </a>

              <a href="etudiants/ajouter_etudiant.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-warning">
                Modifier
              </a>

              <form method="POST" action="etudiants/supprimer_etudiant.php"
                    onsubmit="return confirm('Supprimer cet étudiant ?');">
                <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
