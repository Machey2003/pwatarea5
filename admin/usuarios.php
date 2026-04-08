<?php
session_start();
include(__DIR__ . "/../includes/conexion.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 1){
    header("Location: ../auth/login.php");
    exit();
}

/* GUARDAR USUARIO */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role_id = $_POST['role'];

    $sql = "INSERT INTO users (username,email,password,role_id)
            VALUES ('$username','$email','$password','$role_id')";

    if($conn->query($sql)){
        $mensaje = "Usuario creado correctamente";
    }else{
        $mensaje = "Error al crear usuario";
    }
}

/* OBTENER ROLES */
$roles = $conn->query("SELECT * FROM roles");

/* LISTAR USUARIOS */
$usuarios = $conn->query("SELECT users.*, roles.name as role
                          FROM users
                          JOIN roles ON users.role_id = roles.id");
?>

<!DOCTYPE html>
<html>
<head>
<title>Administrar Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Administración de Usuarios</h2>

<?php if(isset($mensaje)) echo "<div class='alert alert-success'>$mensaje</div>"; ?>

<!-- FORMULARIO -->
<form method="POST" class="card p-3 mb-4">

<input type="text" name="username" placeholder="Usuario"
class="form-control mb-2" required>

<input type="email" name="email" placeholder="Email"
class="form-control mb-2" required>

<input type="password" name="password" placeholder="Password"
class="form-control mb-2" required>

<select name="role" class="form-control mb-2" required>
<option value="">Seleccione rol</option>

<?php while($r = $roles->fetch_assoc()){ ?>
<option value="<?= $r['id'] ?>">
<?= $r['name'] ?>
</option>
<?php } ?>

</select>

<button class="btn btn-primary">Crear Usuario</button>
</form>

<!-- TABLA USUARIOS -->
<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Usuario</th>
<th>Email</th>
<th>Rol</th>
</tr>

<?php while($u = $usuarios->fetch_assoc()){ ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
</tr>
<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">Volver</a>

</body>
</html>