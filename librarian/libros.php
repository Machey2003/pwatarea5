<?php
session_start();
include(__DIR__ . "/../includes/conexion.php");

/* SOLO ADMIN O BIBLIOTECARIO */
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 1 && $_SESSION['role'] != 2)){
    header("Location: ../auth/login.php");
    exit();
}

/* AGREGAR LIBRO */
if(isset($_POST['agregar'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books(title,author,year,genre,quantity)
            VALUES('$title','$author','$year','$genre','$quantity')";

    $conn->query($sql);
}

/* ELIMINAR */
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM books WHERE id=$id");
}

/* LISTAR LIBROS */
$libros = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
<title>Gestión de Libros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Gestión de Libros</h2>

<!-- FORMULARIO -->
<form method="POST" class="card p-3 mb-4">

<input name="title" class="form-control mb-2" placeholder="Título" required>
<input name="author" class="form-control mb-2" placeholder="Autor" required>
<input name="year" type="number" class="form-control mb-2" placeholder="Año">
<input name="genre" class="form-control mb-2" placeholder="Género">
<input name="quantity" type="number" class="form-control mb-2" placeholder="Cantidad" required>

<button name="agregar" class="btn btn-success">Agregar Libro</button>

</form>

<!-- TABLA -->
<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Título</th>
<th>Autor</th>
<th>Año</th>
<th>Género</th>
<th>Cantidad</th>
<th>Acción</th>
</tr>

<?php while($l = $libros->fetch_assoc()){ ?>
<tr>
<td><?= $l['id'] ?></td>
<td><?= $l['title'] ?></td>
<td><?= $l['author'] ?></td>
<td><?= $l['year'] ?></td>
<td><?= $l['genre'] ?></td>
<td><?= $l['quantity'] ?></td>

<td>
<a href="?eliminar=<?= $l['id'] ?>" 
class="btn btn-danger btn-sm">
Eliminar
</a>
</td>
</tr>
<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">Volver</a>

</body>
</html>