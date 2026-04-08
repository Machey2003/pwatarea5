<?php
session_start();
include(__DIR__ . "/../includes/conexion.php");

/* SOLO ADMIN O BIBLIOTECARIO */
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 1 && $_SESSION['role'] != 2)){
    header("Location: ../auth/login.php");
    exit();
}

/* DEVOLVER LIBRO */
if(isset($_GET['devolver'])){
    $id = $_GET['devolver'];

    $conn->query("UPDATE transactions 
                  SET date_of_return = CURDATE()
                  WHERE id = $id");
}

/* LISTAR PRESTAMOS */
$sql = "SELECT transactions.*, users.username, books.title
        FROM transactions
        JOIN users ON transactions.user_id = users.id
        JOIN books ON transactions.book_id = books.id";

$prestamos = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Préstamos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Gestión de Préstamos</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Usuario</th>
<th>Libro</th>
<th>Fecha Préstamo</th>
<th>Fecha Devolución</th>
<th>Acción</th>
</tr>

<?php while($p = $prestamos->fetch_assoc()){ ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['username'] ?></td>
<td><?= $p['title'] ?></td>
<td><?= $p['date_of_issue'] ?></td>
<td><?= $p['date_of_return'] ?></td>

<td>
<?php if(!$p['date_of_return']){ ?>
<a href="?devolver=<?= $p['id'] ?>" 
class="btn btn-success btn-sm">
Devolver
</a>
<?php } ?>
</td>

</tr>
<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">Volver</a>

</body>
</html>