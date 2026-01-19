<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Crear Carpetas</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        padding: 20px;
    }
    .container {
        max-width: 700px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }
    textarea {
        width: 100%;
        height: 150px;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-family: monospace;
        font-size: 14px;
        resize: vertical;
    }
    input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ccc;
        font-size: 14px;
        margin-top: 5px;
    }
    button {
        display: block;
        width: 100%;
        padding: 12px;
        background-color: #007BFF;
        border: none;
        border-radius: 4px;
        color: white;
        font-size: 16px;
        margin-top: 20px;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    button:hover {
        background-color: #0056b3;
    }
    .resultado {
        margin-top: 20px;
        padding: 15px;
        background: #e9ecef;
        border-radius: 8px;
    }
    .exito {
        color: green;
        font-weight: bold;
    }
    .error {
        color: red;
        font-weight: bold;
    }
</style>
</head>
<body>

<div class="container">
<h2>Crear Carpetas Automáticamente</h2>
<form method="post">
    <label for="nombres">Nombres de las carpetas (uno por línea):</label>
    <textarea name="nombres" id="nombres" placeholder="Nombre1\nNombre2\nNombre3"><?php echo isset($_POST['nombres']) ? htmlspecialchars($_POST['nombres']) : ''; ?></textarea>
    
    <label for="ruta">Ruta donde crear las carpetas (deja en blanco para la actual):</label>
    <input type="text" name="ruta" id="ruta" placeholder="Ejemplo: /var/www/html" value="<?php echo isset($_POST['ruta']) ? htmlspecialchars($_POST['ruta']) : ''; ?>" />

    <button type="submit">Crear Carpetas</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ruta_base = trim($_POST['ruta']);
    if (empty($ruta_base)) {
        $ruta_base = __DIR__;
    }
    if (!is_dir($ruta_base)) {
        echo "<div class='resultado error'>La ruta especificada no existe.</div>";
    } else {
        $nombres_input = $_POST['nombres'];
        $nombres = preg_split('/\r?\n/', trim($nombres_input));
        $resultado = ""; // Inicialización correcta aquí

        foreach ($nombres as $nombre) {
            $nombre = trim($nombre);
            if ($nombre !== "") {
                // Validar nombre para evitar problemas
                if (strpos($nombre, '/') !== false || strpos($nombre, '\\') !== false) {
                    $resultado .= "<div class='error'>Nombre inválido (contiene barras): $nombre</div>";
                    continue;
                }
                $ruta_carpeta = rtrim($ruta_base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $nombre;
                if (!file_exists($ruta_carpeta)) {
                    if (mkdir($ruta_carpeta, 0777)) {
                        $resultado .= "<div class='exito'>Carpeta creada: $nombre</div>";
                    } else {
                        $resultado .= "<div class='error'>No se pudo crear: $nombre (verifica permisos)</div>";
                    }
                } else {
                    $resultado .= "<div class='error'>Ya existe: $nombre</div>";
                }
            }
        }
        echo "<div class='resultado'>$resultado</div>";
    }
}
?>
</div>

</body>
</html>