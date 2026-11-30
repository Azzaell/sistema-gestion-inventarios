<?php
$host='localhost'; $db='inventario_poo'; $user='root'; $pass=''; // Ajusta si tu MySQL tiene contraseña.
try {
 $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false
 ]);
} catch(PDOException $e) {
 exit('Error de conexión. Revisa XAMPP y config.php: '.htmlspecialchars($e->getMessage()));
}
