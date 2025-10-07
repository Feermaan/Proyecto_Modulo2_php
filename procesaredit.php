<?php
include 'includes/encabezado.php'; 
include 'includes/navbar.php';
?>
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 300px">
        <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Editar Registros</h4>
    </div>
</div>
<!-- Page Header End -->

<?php

$sevidor = "localhost:3308";
$usuario  = "root";
$contra   = "Dynamics1*";
$db       = "db_clientes";

$conexion = new mysqli($sevidor, $usuario, $contra, $db);
if ($conexion->connect_error) {
    die("Fallo la conexión: " . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int)($_POST['id'] ?? 0);
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $email = $_POST['email'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $departamento = $_POST['departamento'] ?? '';
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;

    $stmt = $conexion->prepare("CALL SP_Update_Cliente(?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Error en prepare: " . $conexion->error);
    }

    $stmt->bind_param(
        "issssssss", 
        $id, $nombre, $apellido, $email, $direccion, $telefono, $genero, $departamento, $fecha_nacimiento
    );

    if ($stmt->execute()) {
        header("Location: procesarconsulta.php");
        exit;
    } else {
        $error_actualizar = $stmt->error;
    }
}


if (!isset($_GET['id']) && !isset($id)) {
    echo "ID no especificado.";
    exit;
}

$id_consulta = isset($_GET['id']) ? (int)$_GET['id'] : $id;

$stmt = $conexion->prepare("SELECT id, nombre, apellido, email, direccion, telefono, genero, departamento, fecha_nacimiento FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id_consulta);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Registro no encontrado.";
    exit;
}

$fila = $result->fetch_assoc();
?>

<div class="container mt-5" style="margin-top:120px;">
    <h2>Editar Registro #<?php echo htmlspecialchars($fila['id'], ENT_QUOTES); ?></h2>

    <?php if (!empty($error_actualizar)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_actualizar); ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
        <input type="hidden" name="id" value="<?php echo (int)$fila['id']; ?>">

        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($fila['nombre'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="<?php echo htmlspecialchars($fila['apellido'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($fila['email'] ?? '', ENT_QUOTES); ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="<?php echo htmlspecialchars($fila['direccion'] ?? '', ENT_QUOTES); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($fila['telefono'] ?? '', ENT_QUOTES); ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Género</label>
            <select name="genero" class="form-control">
                <option value="">-- Seleccione --</option>
                <option value="Hombre" <?php echo (isset($fila['genero']) && $fila['genero'] === 'Hombre') ? 'selected' : ''; ?>>Hombre</option>
                <option value="Mujer" <?php echo (isset($fila['genero']) && $fila['genero'] === 'Mujer') ? 'selected' : ''; ?>>Mujer</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Departamento</label>
            <select name="departamento" class="form-control" required>
                <option value="Alta Verapaz" <?php echo ($fila['departamento'] === 'Alta Verapaz') ? 'selected' : ''; ?>>Alta Verapaz</option>
                <option value="Baja Verapaz" <?php echo ($fila['departamento'] === 'Baja Verapaz') ? 'selected' : ''; ?>>Baja Verapaz</option>
                <option value="Chimaltenango" <?php echo ($fila['departamento'] === 'Chimaltenango') ? 'selected' : ''; ?>>Chimaltenango</option>
                <option value="Chiquimula" <?php echo ($fila['departamento'] === 'Chiquimula') ? 'selected' : ''; ?>>Chiquimula</option>
                <option value="El Progreso" <?php echo ($fila['departamento'] === 'El Progreso') ? 'selected' : ''; ?>>El Progreso</option>
                <option value="Escuintla" <?php echo ($fila['departamento'] === 'Escuintla') ? 'selected' : ''; ?>>Escuintla</option>
                <option value="Guatemala" <?php echo ($fila['departamento'] === 'Guatemala') ? 'selected' : ''; ?>>Guatemala</option>
                <option value="Huehuetenango" <?php echo ($fila['departamento'] === 'Huehuetenango') ? 'selected' : ''; ?>>Huehuetenango</option>
                <option value="Izabal" <?php echo ($fila['departamento'] === 'Izabal') ? 'selected' : ''; ?>>Izabal</option>
                <option value="Jalapa" <?php echo ($fila['departamento'] === 'Jalapa') ? 'selected' : ''; ?>>Jalapa</option>
                <option value="Jutiapa" <?php echo ($fila['departamento'] === 'Jutiapa') ? 'selected' : ''; ?>>Jutiapa</option>
                <option value="Petén" <?php echo ($fila['departamento'] === 'Petén') ? 'selected' : ''; ?>>Petén</option>
                <option value="Quetzaltenango" <?php echo ($fila['departamento'] === 'Quetzaltenango') ? 'selected' : ''; ?>>Quetzaltenango</option>
                <option value="Quiché" <?php echo ($fila['departamento'] === 'Quiché') ? 'selected' : ''; ?>>Quiché</option>
                <option value="Retalhuleu" <?php echo ($fila['departamento'] === 'Retalhuleu') ? 'selected' : ''; ?>>Retalhuleu</option>
                <option value="Sacatepéquez" <?php echo ($fila['departamento'] === 'Sacatepéquez') ? 'selected' : ''; ?>>Sacatepéquez</option>
                <option value="San Marcos" <?php echo ($fila['departamento'] === 'San Marcos') ? 'selected' : ''; ?>>San Marcos</option>
                <option value="Santa Rosa" <?php echo ($fila['departamento'] === 'Santa Rosa') ? 'selected' : ''; ?>>Santa Rosa</option>
                <option value="Sololá" <?php echo ($fila['departamento'] === 'Sololá') ? 'selected' : ''; ?>>Sololá</option>
                <option value="Suchitepéquez" <?php echo ($fila['departamento'] === 'Suchitepéquez') ? 'selected' : ''; ?>>Suchitepéquez</option>
                <option value="Totonicapán" <?php echo ($fila['departamento'] === 'Totonicapán') ? 'selected' : ''; ?>>Totonicapán</option>
                <option value="Zacapa" <?php echo ($fila['departamento'] === 'Zacapa') ? 'selected' : ''; ?>>Zacapa</option>
            </select>
        </div>


        <div class="col-md-6">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo htmlspecialchars($fila['fecha_nacimiento'] ?? '', ENT_QUOTES); ?>">
        </div>

        <div class="col-12">
            <button type="submit" name="update" class="btn btn-success">Actualizar</button>
            <a href="procesarconsulta.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php include 'includes/piedepagina.php'; ?>
