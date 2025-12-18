<?php
    include_once 'usuario.php';

    $usuario = new Usuario();
    $resultado = false;

    if (isset($_POST['modo_seguro'])) {
        echo "<h3>Modo: Consultas preparadas (Seguro)</h3>";
        $resultado = $usuario->comprobarUsuarioPreparado();
    } else {
        echo "<h3>Modo: Consultas con query (Inseguro)</h3>";
        $resultado = $usuario->comprobarUsuario();
    }

    $mensaje = "";
    $mensaje1 = "";

    if ($resultado && $resultado->num_rows > 0) {
        
        $fila = $resultado->fetch_assoc();
        
        $mensaje = '<h1>Bienvenido usuario: ' . $fila['nombre'] . '</h1>';
        if ($fila['tipo'] == 0) {
            // ES ADMINISTRADOR
            $mensaje1 = '<h4>Eres administrador. Redirigiendo al panel de control...</h4>';
            header("refresh:3;url=admin.php"); 
        } else {
            // ES USUARIO NORMAL
            $mensaje1 = '<h4>Eres un usuario estándar. Redirigiendo a tu perfil...</h4>';
            header("refresh:3;url=pagina_usuario.php");
        }

    } else {
        $mensaje = '<h1>Usuario o contraseña incorrectos</h1>';
        $mensaje1 = '<h4>Volviendo al login en 3 segundos...</h4>';
        header("refresh:3;url=index.html");
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Procesando Login</title>
</head>
<body>
    <div class="container">
        <?php 
            echo $mensaje;
            echo $mensaje1;
        ?>
    </div>
</body>
</html>