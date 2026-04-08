<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit();
}

$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h1>
<?php
if($role == 1){
    echo "Panel Administrador";
}
elseif($role == 2){
    echo "Panel Bibliotecario";
}
else{
    echo "Panel Lector";
}
?>
</h1>

<!-- ADMIN -->
<?php if($role == 1){ ?>
<a href="admin/usuarios.php" class="btn btn-primary mt-3">
Administrar Usuarios
</a>
<?php } ?>

<!-- LIBROS -->
<?php if($role == 1 || $role == 2){ ?>
<a href="librarian/libros.php" class="btn btn-success mt-3">
Gestionar Libros
</a>
<?php } ?>

<!-- PRESTAMOS -->
<?php if($role == 1 || $role == 2){ ?>
<a href="librarian/prestamos.php" class="btn btn-warning mt-3">
Gestionar Préstamos
</a>
<?php } ?>

<!-- LECTOR -->
<?php if($role == 3){ ?>
<a href="reader/catalogo.php" class="btn btn-info mt-3">
Ver Catálogo
</a>
<?php } ?>

<br><br>

<a href="auth/logout.php" class="btn btn-danger">
Cerrar sesión
</a>

</body>
</html>