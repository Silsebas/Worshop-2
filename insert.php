<?php   
//insert.php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    try {
        // Preparar la consulta SQL
        $stmt = $conn->prepare("INSERT INTO contactos (nombre, apellido, correo, telefono) 
                             VALUES (:nombre, :apellido, :correo, :telefono)");
        
        // Vincular los parámetros
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        
        // Ejecutar la consulta
        $stmt->execute();
        
        echo "Datos insertados correctamente";

        // Redirigir al formulario después de insertar
        header("Location: index.php?success=1");
        exit;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    
    // Cerrar la conexión
    $conn = null;
} else {
    echo "Método no permitido";
}