<?php
require 'config.php';

if ($_POST) {
   $q = $pdo->prepare("INSERT INTO tickets(nimi,osakond,kontakt,probleem) VALUES (?,?,?,?)");
   $q->execute([$_POST['nimi'], $_POST['osakond'], $_POST['kontakt'], $_POST['probleem']]);
   $msg = "Pöördumine salvestati.";
}
?>
<!doctype html>
<html lang="et">
<head>
<meta charset="utf-8">
<title>Kasutajatugi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">

<div class="p-4 bg-primary text-white rounded">
<h1>Kasutajatugi</h1>
<p>Esita IT-probleem kasutajatoele</p>
</div>

<p class="mt-3">
<a href="index.php">Avaleht</a> |
<a href="kkk.php">KKK</a> |
<a href="kontaktid.php">Kontaktid</a> |
<a href="admin.php">Admin</a>
</p>

<?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

<form method="post" class="card p-3">
<input class="form-control mb-2" name="nimi" placeholder="Nimi" required>
<input class="form-control mb-2" name="osakond" placeholder="Osakond" required>
<input class="form-control mb-2" name="kontakt" placeholder="Kontakt" required>
<textarea class="form-control mb-2" name="probleem" placeholder="Probleemi kirjeldus" required></textarea>
<button class="btn btn-success">Saada</button>
</form>

</div>
</body>
</html>

