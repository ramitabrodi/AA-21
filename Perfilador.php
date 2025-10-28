<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfilador PHP</title>

    <!-- ==== CSS (Estilos) ==== -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            text-align: center;
            padding: 30px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 0 10px #ccc;
        }

        input, button {
            margin: 10px;
            padding: 8px;
        }

        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #45a049;
        }

        .tarjeta {
            margin-top: 30px;
            background: #fff;
            display: inline-block;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .saludo {
            color: #007bff;
            font-weight: bold;
        }

        .perfil {
            font-weight: bold;
            color: #333;
        }
    </style>

    <!-- ==== JavaScript ==== -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Perfilador PHP listo 🚀");
        });
    </script>
</head>

<body>
    <h1>Generador de Tarjeta de Perfil</h1>

    <!-- Captura de variable GET (saludo) -->
    <?php
    if (isset($_GET['saludo'])) {
        $saludo = htmlspecialchars($_GET['saludo']);
        echo "<p class='saludo'>Mensaje: $saludo</p>";
    }
    ?>

    <!-- Formulario -->
    <form action="perfilador.php" method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label>Edad:</label>
        <input type="number" name="edad" required><br>

        <label>Hobby:</label>
        <input type="text" name="hobby" required><br>

        <button type="submit">Generar Perfil</button>
    </form>

    <?php
    // Procesamiento del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = htmlspecialchars($_POST['nombre']);
        $edad = (int) $_POST['edad'];
        $hobby = htmlspecialchars($_POST['hobby']);

        // Lógica condicional
        if ($edad >= 30) {
            $tipoPerfil = "👨‍💼 Perfil Senior";
        } else {
            $tipoPerfil = "🧑‍💻 Perfil en Desarrollo";
        }

        echo "
        <div class='tarjeta'>
            <h2>$nombre</h2>
            <p>Edad: $edad años</p>
            <p>Hobby: $hobby</p>
            <p class='perfil'>$tipoPerfil</p>
        </div>";
    }
    ?>
</body>
</html>
