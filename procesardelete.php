<?php
include 'includes/encabezado.php';
include 'includes/navbar.php';
?>

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 300px">
        <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Eliminar Registro</h4>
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)($_POST['id'] ?? 0);

    // Llamada al SP
    $stmt = $conexion->prepare("CALL SP_Delete_Cliente(?)");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<div class='container mt-5'>
                <div class='alert alert-success text-center'>
                    <h4>✅ Registro eliminado correctamente</h4>
                    <p class='mt-3'>Serás redirigido en 3 segundos...</p>
                </div>
            </div>";
        header("refresh:3; url=procesarconsulta.php");
        exit;
    } else {
        echo "<div class='container mt-5'>
                <div class='alert alert-danger text-center'>
                    <h4>❌ Error al eliminar el registro</h4>
                    <p>" . htmlspecialchars($stmt->error) . "</p>
                </div>
            </div>";
    }
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Buscar info del cliente antes de eliminar
    $stmt = $conexion->prepare("SELECT id, nombre, apellido, email, telefono, departamento FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($fila = $result->fetch_assoc()) {
        ?>
        <div class="container mt-5">
            <h3 class="mb-4">¿Seguro que deseas eliminar este registro?</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo (int)$fila['id']; ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($fila['nombre'].' '.$fila['apellido']); ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($fila['email']); ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($fila['telefono']); ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Departamento</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($fila['departamento']); ?>" disabled>
                </div>
                <button type="submit" name="delete" class="btn btn-danger">Eliminar</button>
                <a href="procesarconsulta.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
        <?php
    } else {
        echo "<div class='container mt-5'>
                <div class='alert alert-warning text-center'>Registro no encontrado.</div>
            </div>";
    }
}

include 'includes/piedepagina.php';
?>
