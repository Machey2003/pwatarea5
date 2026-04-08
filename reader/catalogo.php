<?php
session_start();
include(__DIR__ . "/../includes/conexion.php");

/* SOLO LECTOR */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 3){
    header("Location: ../auth/login.php");
    exit();
}

/* SOLICITAR LIBRO */
if(isset($_GET['solicitar'])){

    $book_id = $_GET['solicitar'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO transactions(user_id,book_id,date_of_issue)
            VALUES($user_id,$book_id,CURDATE())";

    $conn->query($sql);
}

/* MOSTRAR LIBROS */
$libros = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Catálogo de Libros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Catálogo de Libros</h2>

<table class="table table-bordered">

<tr>
<th>Título</th>
<th>Autor</th>
<th>Género</th>
<th>Cantidad</th>
<th>Acción</th>
</tr>

<?php while($l = $libros->fetch_assoc()){ ?>
<tr>
<td><?= $l['title'] ?></td>
<td><?= $l['author'] ?></td>
<td><?= $l['genre'] ?></td>
<td><?= $l['quantity'] ?></td>

<td>
<a href="?solicitar=<?= $l['id'] ?>" 
class="btn btn-primary btn-sm">
Solicitar
</a>
</td>
</tr>
<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">Volver</a>

</body>
</html>