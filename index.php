<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro de Datos</title>
    
    <style>
        /* Estilos para la página */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9; /* Color de fondo claro */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center; /* Centrado horizontal */
            align-items: center; /* Centrado vertical */
            min-height: 100vh; /* Asegura que ocupe toda la altura de la vista */
        }
        
        /* Estilos para el contenedor principal del formulario */
        .contenedor-formulario {
            background-color: #ffffff; /* Fondo blanco para el formulario */
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra suave */
            width: 100%;
            max-width: 400px; /* Limita el ancho del formulario */
        }
        
        /* Estilos para el encabezado */
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        
        /* Estilos para las etiquetas y campos de entrada */
        label {
            display: block; /* Hace que cada etiqueta ocupe su propia línea */
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        
        input[type="text"], 
        input[type="email"], 
        input[type="tel"] {
            width: 95%; /* Ocupa casi todo el ancho del contenedor */
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        
        /* Estilos para el botón de enviar */
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff; /* color azul */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease; /* Transición para el efecto hover */
        }
        
        input[type="submit"]:hover {
            background-color: #0056b3; /* Azul más oscuro al pasar el ratón */
        }
    </style>
</head>
<body>
    <div class="contenedor-formulario">
        
        <h2>Ingrese sus datos de contacto</h2>
        
        <form action="insert.php" method="post"><!--formulario que envia los datos a insert.php por el metodo post-->
            
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
            
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required>
            
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo" required>
            
            <label for="telefono">Teléfono:</label>
            <input type="tel" id="telefono" name="telefono" required 
                   pattern="[0-9]{8}" 
                   title="Ocho dígitos numéricos">
            
            <input type="submit" value="Enviar Datos">
            
        </form>
        
    </div>
</body>
</html>