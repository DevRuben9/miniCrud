<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini CRUD MVC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">MiniCRUD</a>
    <div>
      
    </div>
  </div>
</nav>
<div class="container">
<h2>Editar Usuario</h2>
<form method="POST">
    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" value="<?= $usuarioEditar['nombre'] ?>" class="form-control" required></div>
    <div class="mb-3"><label>Paterno</label><input type="text" name="paterno" value="<?= $usuarioEditar['paterno'] ?>" class="form-control" required></div>
    <div class="mb-3"><label>Materno</label><input type="text" name="materno" value="<?= $usuarioEditar['materno'] ?>" class="form-control"></div>
    <div class="mb-3"><label>CI</label><input type="text" name="ci" value="<?= $usuarioEditar['ci'] ?>" class="form-control" required></div>
    <button class="btn btn-success">Actualizar</button>
    <a href="index.php" class="btn btn-danger">Cancelar</a>
</form>
</div>
</body>
</html>
