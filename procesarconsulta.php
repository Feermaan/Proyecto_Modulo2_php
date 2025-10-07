<?php
include 'includes/encabezado.php';
include 'includes/navbar.php';
?>

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 300px">
        <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Clientes Registrados</h4>
    </div>
</div>
<!-- Page Header End -->

<div class="container pt-5">
    <div class="d-flex flex-column text-center mb-5">
        <?php
        $sevidor = "localhost:3308";
        $usuario = "root";
        $contra = "Dynamics1*";
        $db = "db_clientes";

        $conexion = new mysqli($sevidor, $usuario, $contra, $db);

        if ($conexion->connect_error) {
            die("Fallo la conexion: " . $conexion->connect_error);
        }

        // Configuración de paginación
        $registros_por_pagina = 15;
        $pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
        if ($pagina_actual < 1) $pagina_actual = 1;
        $offset = ($pagina_actual - 1) * $registros_por_pagina;

        // Contar total de registros
        $total_query = $conexion->query("SELECT COUNT(*) AS total FROM clientes");
        $total_filas = $total_query->fetch_assoc()['total'];
        $total_paginas = ceil($total_filas / $registros_por_pagina);

        // Consulta con límite
        $consulta = "SELECT * FROM clientes ORDER BY id DESC LIMIT $registros_por_pagina OFFSET $offset";
        $resultado = $conexion->query($consulta);

        if ($resultado && $resultado->num_rows > 0) {
            ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>NOMBRE</th>
                            <th>APELLIDO</th>
                            <th>EMAIL</th>
                            <th>DIRECCIÓN</th>
                            <th>TELÉFONO</th>
                            <th>GÉNERO</th>
                            <th>DEPARTAMENTO</th>
                            <th>FECHA DE NACIMIENTO</th>
                            <th>FECHA DE REGISTRO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($fila = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>".$fila["id"]."</td>";
                            echo "<td>".$fila["nombre"]."</td>";
                            echo "<td>".$fila["apellido"]."</td>";
                            echo "<td>".$fila["email"]."</td>";
                            echo "<td>".$fila["direccion"]."</td>";
                            echo "<td>".$fila["telefono"]."</td>";
                            echo "<td>".$fila["genero"]."</td>";
                            echo "<td>".$fila["departamento"]."</td>";
                            echo "<td>".$fila["fecha_nacimiento"]."</td>";
                            echo "<td>".$fila["fecha_registro"]."</td>";

                            // botones de acción
                            echo "<td>
                                    <a href='procesaredit.php?id=".$fila["id"]."' class='btn btn-sm btn-warning m-1'>Editar</a>
                                    <a href='procesardelete.php?id=".$fila["id"]."' class='btn btn-sm btn-danger m-1'>Eliminar</a>
                                </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>


            <!-- Paginación -->
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($pagina_actual > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?pagina=<?php echo $pagina_actual - 1; ?>">Anterior</a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($pagina_actual < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="?pagina=<?php echo $pagina_actual + 1; ?>">Siguiente</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php
        } else {
            ?>
            <div class="alert alert-warning text-center" role="alert">
                <h4>No se encontraron datos</h4>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php
include 'includes/piedepagina.php';
?>
