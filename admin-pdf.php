<?php
// admin-pdf.php
session_start();

// ====== CONFIGURACIÓN ======
// Cambia esta contraseña por la que quieras usar para entrar
$PASSWORD = "joalex2026"; 

// Nombres fijos de los PDFs para que el HTML nunca se rompa
$archivos_destino = [
    "1" => "catalogo-1.pdf",
    "2" => "catalogo-2.pdf",
    "3" => "catalogo-3.pdf"
];
// ============================

// Manejar el inicio de sesión
if (isset($_POST['password'])) {
    if ($_POST['password'] === $PASSWORD) {
        $_SESSION['logueado'] = true;
    } else {
        $error_login = "Contraseña incorrecta";
    }
}

// Cerrar sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin-pdf.php");
    exit;
}

// Si no está logueado, mostrar formulario de login
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Panel PDF</title>
        <style>
            body { font-family: sans-serif; background-color: #0b1322; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .login-box { background: #16243d; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
            input[type="password"] { padding: 10px; width: 80%; margin-bottom: 20px; border-radius: 6px; border: none; }
            button { background: #bc8b5d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; }
            button:hover { background: #a37549; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>Panel Administrativo</h2>
            <p>Ingresa la contraseña para subir PDFs</p>
            <?php if(isset($error_login)) echo "<p style='color:#ff6b6b;'>$error_login</p>"; ?>
            <form method="POST">
                <input type="password" name="password" placeholder="Contraseña..." required>
                <br>
                <button type="submit">Entrar</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Manejar la subida de archivos
$mensaje = "";
if (isset($_FILES['archivo_pdf']) && isset($_POST['slot'])) {
    $slot = $_POST['slot'];
    
    if (array_key_exists($slot, $archivos_destino)) {
        $nombre_final = $archivos_destino[$slot];
        // En este caso, el archivo se guarda en la misma carpeta que este script
        // Si tu html lo busca en una carpeta (ej: assets/pdf/), cambia $ruta_destino
        $ruta_destino = __DIR__ . '/' . $nombre_final; 

        $tipo_archivo = strtolower(pathinfo($_FILES['archivo_pdf']['name'], PATHINFO_EXTENSION));

        if ($tipo_archivo != "pdf") {
            $mensaje = "<div class='alert error'>Error: Solo se permiten archivos PDF.</div>";
        } else {
            if (move_uploaded_file($_FILES['archivo_pdf']['tmp_name'], $ruta_destino)) {
                chmod($ruta_destino, 0644); // Soluciona problemas de permisos (Error 404/403) en HostGator
                
                // --- NUEVO: Guardar el nombre original del archivo ---
                $nombre_original = pathinfo($_FILES['archivo_pdf']['name'], PATHINFO_FILENAME);
                // Reemplazar guiones bajos y guiones con espacios para que se vea más bonito
                $nombre_bonito = str_replace(['_', '-'], ' ', $nombre_original);
                
                $json_file = __DIR__ . '/pdf_names.json';
                $nombres = [];
                if (file_exists($json_file)) {
                    $nombres = json_decode(file_get_contents($json_file), true);
                    if (!is_array($nombres)) $nombres = [];
                }
                $nombres[$slot] = strtoupper($nombre_bonito);
                file_put_contents($json_file, json_encode($nombres, JSON_UNESCAPED_UNICODE));
                chmod($json_file, 0644);
                // -----------------------------------------------------

                $mensaje = "<div class='alert success'>¡Éxito! El <strong>Catálogo $slot</strong> se actualizó correctamente. <br><br> <a href='$nombre_final' target='_blank' style='color:#155724; font-weight:bold; text-decoration:underline;'>Haz clic aquí para ver si el PDF ya abre correctamente.</a></div>";
            } else {
                $mensaje = "<div class='alert error'>Hubo un error al subir el archivo. Revisa los permisos de la carpeta.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador de PDFs - Joalex</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fa; color: #333; margin: 0; padding: 0; }
        .header { background-color: #0b1322; color: #bc8b5d; padding: 20px; text-align: center; position: relative; }
        .logout { position: absolute; right: 20px; top: 25px; color: white; text-decoration: none; font-size: 0.9rem; border: 1px solid white; padding: 5px 10px; border-radius: 4px; }
        .logout:hover { background: white; color: #0b1322; }
        .container { max-width: 800px; margin: 40px auto; padding: 20px; }
        .card { background: white; border-radius: 10px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        .card-info h3 { margin: 0 0 5px 0; color: #0b1322; }
        .card-info p { margin: 0; color: #666; font-size: 0.9rem; }
        .form-group { display: flex; align-items: center; gap: 10px; margin-top: 15px; }
        input[type="file"] { font-size: 0.9rem; }
        button { background: #0b1322; color: #bc8b5d; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.2s; }
        button:hover { background: #16243d; transform: translateY(-2px); }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Actualizador de Catálogos</h1>
        <a href="?logout=true" class="logout">Cerrar Sesión</a>
    </div>

    <div class="container">
        <?= $mensaje ?>
        
        <p style="text-align:center; margin-bottom: 30px;">Selecciona el archivo PDF nuevo desde tu computadora y presiona "Subir y Actualizar". El sitio web mostrará el archivo nuevo de inmediato.</p>

        <!-- Slot 1 -->
        <div class="card">
            <div class="card-info">
                <h3>Catálogo 1</h3>
                <p>Archivo actual que se reemplazará: <strong>catalogo-1.pdf</strong></p>
            </div>
            <form method="POST" enctype="multipart/form-data" class="form-group">
                <input type="hidden" name="slot" value="1">
                <input type="file" name="archivo_pdf" accept=".pdf" required>
                <button type="submit">Subir y Actualizar</button>
            </form>
        </div>

        <!-- Slot 2 -->
        <div class="card">
            <div class="card-info">
                <h3>Catálogo 2</h3>
                <p>Archivo actual que se reemplazará: <strong>catalogo-2.pdf</strong></p>
            </div>
            <form method="POST" enctype="multipart/form-data" class="form-group">
                <input type="hidden" name="slot" value="2">
                <input type="file" name="archivo_pdf" accept=".pdf" required>
                <button type="submit">Subir y Actualizar</button>
            </form>
        </div>

        <!-- Slot 3 -->
        <div class="card">
            <div class="card-info">
                <h3>Catálogo 3</h3>
                <p>Archivo actual que se reemplazará: <strong>catalogo-3.pdf</strong></p>
            </div>
            <form method="POST" enctype="multipart/form-data" class="form-group">
                <input type="hidden" name="slot" value="3">
                <input type="file" name="archivo_pdf" accept=".pdf" required>
                <button type="submit">Subir y Actualizar</button>
            </form>
        </div>
    </div>
</body>
</html>
