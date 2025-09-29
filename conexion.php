<?php
$servername = "isw.utn.ac.cr";
$datatable = "DatosFormulario";
$username = "root";
$password = "";

//crear conexion
$conn = mysqli_connect($servername, $username, $password, $datatable);

/*
//verificar conexion
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}   
echo "Connected successfully";

mysqli_close($conn);
*/

//conexion con PDO

try {
    $conn = new PDO("mysql:host=$servername;dbname=$datatable", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; 
    //echo "Connected successfully"; // Mensaje si conecta
} catch (PDOException $e) {
   // echo "Connection failed: " . $e->getMessage();
   
   // Lanza la excepción para que insert.php la maneje
    throw $e;
}
    
?>
