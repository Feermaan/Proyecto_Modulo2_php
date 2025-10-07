<?php
include 'includes/encabezado.php';
include 'includes/navbar.php';
?>

<!-- Page Header Start -->
<div class="container-fluid page-header mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 400px">
        <h4 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase font-weight-bold">Contactanos</h4>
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

            $Vnom=$_POST['nombre'];
            $Vape=$_POST['apellido'];
            $Veml=$_POST['email'];
            $Vdirec=$_POST['direc'];
            $Vtel=$_POST['tele'];
            $Vgen=$_POST['genero'];
            $Vdep=$_POST['depto'];
            $Vfnac=$_POST['fechaNac'];


            $conexion = new mysqli ($sevidor, $usuario, $contra, $db);

            if ($conexion->connect_error)
            {
                die("Fallo la conexion.$conexion->connect_error");
            }

            //crear consultas SQL

            $consulta = "call SP_Insert_Data('$Vnom', '$Vape', '$Veml', '$Vdirec', '$Vtel', '$Vgen', '$Vdep', '$Vfnac' )";


            if (mysqli_query($conexion, $consulta)) {
            ?>
            <div class="alert alert-success text-center" role="alert">
                <h4 class="text-primary font-weight-bold">Datos enviados con éxito!</h4>
                <h4 class="display-4 font-weight-bold">PRONTO ESTAREMOS EN CONTACTO!</h4>
                <p class="mt-3">Serás redirigido en <span id="contador">5</span> segundos...</p>
            </div>

            <script>
                // Cuenta regresiva visual
                let segundos = 5;
                const contador = document.getElementById("contador");
                const interval = setInterval(() => {
                    segundos--;
                    contador.textContent = segundos;
                    if (segundos <= 0) {
                        clearInterval(interval);
                        window.location.href = "index.php";
                    }
                }, 1000);
            </script>
            <?php
        } else {
            ?>
            <div class="alert alert-danger text-center" role="alert">
                <h4>Hubo un error y no se insertaron los datos</h4>
                <p class="mt-3">Intenta nuevamente.</p>
            </div>
            <?php
        }

        ?>
    </div>
</div>

<?php
include 'includes/piedepagina.php';
?>