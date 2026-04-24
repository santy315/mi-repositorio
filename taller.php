<?php
// 1. Configuración de la conexión a la base de datos
$host = "localhost";
$user = "root";
$pass = "1234"; // Actualizado con tu contraseña
$db   = "base1";

$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar si la conexión falló
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// 2. Lógica para insertar datos cuando se presiona el botón
$mensaje = "";
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre_prod'];
    $precio = $_POST['precio_prod'];

    // Insertar en la tabla 'productos'
    $sql = "INSERT INTO productos (nombre, precio) VALUES ('$nombre', '$precio')";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "<div style='color: green; font-weight: bold;'>✅ Producto '$nombre' agregado correctamente.</div>";
    } else {
        $mensaje = "<div style='color: red; font-weight: bold;'>❌ Error: " . mysqli_error($conexion) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carga de Productos para Excel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 90%; padding: 8px; margin: 10px 0; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Nuevo Producto</h2>
    <?php echo $mensaje; ?>
    <form method="POST" action="">
        <label>Nombre del Producto:</label>
        <input type="text" name="nombre_prod" placeholder="Ej. Mouse" required>
        
        <label>Precio:</label>
        <input type="number" step="0.01" name="precio_prod" placeholder="0.00" required>
        
        <button type="submit" name="agregar">Guardar en MySQL</button>
    </form>
    <p><small>Luego ve a Excel y dale a "Actualizar Todo".</small></p>
</div>

</body>
</html>