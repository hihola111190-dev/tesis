<?php
// 1. INCLUIR ARCHIVOS NECESARIOS
session_start();
require_once 'db.php'; // Archivo de conexión a la base de datos

// --- CONTROL DE ACCESO BÁSICO ---
// Asegúrate de que solo un administrador o moderador pueda acceder a esta página.
// Ajusta 'moderador' según el rol que uses para registrar usuarios.
if (!isset($_SESSION['rol']) || ($_SESSION['rol'] != 'administrador' && $_SESSION['rol'] != 'moderador')) {
    header("Location: login.php");
    exit();
}

$mensaje = '';

// 2. PROCESAMIENTO DEL FORMULARIO
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // a) Captura y sanitización de datos (incluyendo los nuevos campos)
    $nombre = trim($_POST['nombre']);
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $clave_plana = $_POST['clave']; // Se hasheará más adelante
    
    // Nuevos campos
    $cedula = trim($_POST['cedula']);
    $carrera = trim($_POST['carrera']);
    $telefono = trim($_POST['telefono']);
    // Puedes añadir más campos como 'empresa_id' si lo necesitas

    // b) Validación básica de campos
    if (empty($nombre) || empty($correo) || empty($clave_plana) || empty($cedula) || empty($carrera)) {
        $mensaje = "<p class='error-msg'>Todos los campos requeridos deben ser completados.</p>";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "<p class='error-msg'>El formato del correo electrónico no es válido.</p>";
    } else {
        // c) Hashing de la contraseña (CRUCIAL PARA SEGURIDAD)
        $clave_hashed = password_hash($clave_plana, PASSWORD_DEFAULT);

        // d) Inserción segura con Sentencias Preparadas
        try {
            // Asegúrate de que los nombres de las columnas coincidan con tu DB
            $sql = "INSERT INTO pasantes (nombre_completo, correo, clave, cedula, carrera, telefono) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            
            // "ssssss" indica que todos son strings (ajusta si usas otro tipo, ej: 'i' para integer)
            $stmt->bind_param("ssssss", $nombre, $correo, $clave_hashed, $cedula, $carrera, $telefono);
            
            if ($stmt->execute()) {
                $mensaje = "<p class='success-msg'>Pasante <b>$nombre</b> registrado exitosamente.</p>";
                // Aquí podrías redirigir a la lista de pasantes: header("Location: panel.php?success=registro_ok");
            } else {
                $mensaje = "<p class='error-msg'>Error al registrar: " . $stmt->error . "</p>";
            }
            $stmt->close();
            
        } catch (Exception $e) {
            $mensaje = "<p class='error-msg'>Error de base de datos: " . $e->getMessage() . "</p>";
        }
    }
}
?>