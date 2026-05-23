<?php
// 1. CONEXIÓN A LA BASE DE DATOS
$host = "db";
$user = "usuario";
$pass = "password";     // Tu contraseña de MySQL
$db = "notas_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 2. PROCESAR EL FORMULARIO (Si se envió el método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["texto"])) {
    $texto = $conn->real_escape_string($_POST["texto"]);

    // Insertar la nota en la base de datos
    $sql = "INSERT INTO notas (texto) VALUES ('$texto')";
    if ($conn->query($sql) === TRUE) {
        // Redirigir a la misma página para limpiar el formulario y evitar re-envíos al actualizar
        header("Location: index.php");
        exit();
    }
}

// Obtener todas las notas existentes
$resultado = $conn->query("SELECT * FROM notas ORDER BY fecha DESC");
?>

<!-- 3. INTERFAZ HTML -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tablón de Notas Rápidas</title>
</head>

<body>

    <div class="container">
        <h2>📌 Tablón de Notas</h2>

        <!-- INPUT DE NOTAS -->
        <form action="index.php" method="POST">
            <input type="text" name="texto" placeholder="Escribe una nota rápida..." required maxlength="255">
            <button type="submit">Guardar</button>
        </form>

        <!-- Lista de notas cargadas desde la base de datos -->
        <div class="lista-notas">
            <?php if ($resultado->num_rows > 0): ?>

                <?php while ($row = $resultado->fetch_assoc()): ?>
                    <div class="nota-item">
                        <?php echo htmlspecialchars($row['texto']); ?>
                        <span class="fecha">
                            <?php echo $row['fecha']; ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; color:#999;">No hay notas guardadas todavía.</p>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f9;
        margin: 40px;
        color: #333;
    }

    .container {
        max-width: 500px;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin: 0 auto;
    }

    h2 {
        text-align: center;
        color: #4a4a4a;
    }

    form {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    input[type="text"] {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }

    button {
        padding: 10px 15px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #218838;
    }

    .nota-item {
        background: #fff3cd;
        padding: 10px;
        margin-bottom: 10px;
        border-left: 5px solid #ffc107;
        border-radius: 4px;
        font-size: 15px;
    }

    .fecha {
        font-size: 11px;
        color: #777;
        display: block;
        margin-top: 5px;
    }
</style>

<?php
// Cerrar la conexión al terminar la página
$conn->close();
?>