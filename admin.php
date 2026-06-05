<?php
require 'config.php';

function admin_ok($pdo) {
   if (!isset($_POST['adminpass'])) return false;
   $q = $pdo->query("SELECT password FROM admins WHERE username='admin'");
   $hash = $q->fetchColumn();
   return password_verify($_POST['adminpass'], $hash);
}

if ($_POST && admin_ok($pdo)) {
   if (isset($_POST['add'])) {
       $q = $pdo->prepare("INSERT INTO tickets(nimi,osakond,kontakt,probleem,staatus) VALUES (?,?,?,?,?)");
       $q->execute([$_POST['nimi'],$_POST['osakond'],$_POST['kontakt'],$_POST['probleem'],$_POST['staatus']]);
   }

   if (isset($_POST['update'])) {
       $q = $pdo->prepare("UPDATE tickets SET staatus=? WHERE id=?");
       $q->execute([$_POST['staatus'],$_POST['id']]);
   }

   if (isset($_POST['delete'])) {
       $q = $pdo->prepare("DELETE FROM tickets WHERE id=?");
       $q->execute([$_POST['id']]);
   }
}

$tickets = $pdo->query("SELECT * FROM tickets ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html lang="et">
<head>
<meta charset="utf-8">
<title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">
<h1>Administreerimine</h1>
<p><a href="index.php">Avaleht</a></p>

<h3>Lisa pöördumine</h3>
<form method="post" class="card p-3 mb-3">
<input class="form-control mb-2" name="adminpass" type="password" placeholder="Admin parool" required>
<input class="form-control mb-2" name="nimi" placeholder="Nimi" required>
<input class="form-control mb-2" name="osakond" placeholder="Osakond" required>
<input class="form-control mb-2" name="kontakt" placeholder="Kontakt" required>
<textarea class="form-control mb-2" name="probleem" placeholder="Probleem" required></textarea>
<select class="form-control mb-2" name="staatus">
<option>Uus</option>
<option>Töös</option>
<option>Tehtud</option>
</select>
<button class="btn btn-success" name="add">Lisa</button>
</form>

<h3>Pöördumised</h3>

<?php foreach($tickets as $t): ?>
<div class="card p-3 mb-2">
<p><b><?= htmlspecialchars($t['nimi']) ?></b> | <?= htmlspecialchars($t['osakond']) ?> | <?= htmlspecialchars($t['kontakt']) ?></p>
<p><?= htmlspecialchars($t['probleem']) ?></p>
<p>Staatus: <?= htmlspecialchars($t['staatus']) ?></p>

<form method="post">
<input type="hidden" name="id" value="<?= $t['id'] ?>">
<input class="form-control mb-2" name="adminpass" type="password" placeholder="Admin parool" required>
<select class="form-control mb-2" name="staatus">
<option>Uus</option>
<option>Töös</option>
<option>Tehtud</option>
</select>
<button class="btn btn-primary" name="update">Muuda staatust</button>
<button class="btn btn-danger" name="delete">Kustuta</button>
</form>
</div>
<?php endforeach; ?>

</div>
</body>
</html>

