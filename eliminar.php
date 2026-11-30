<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/Inventario.php';
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){(new Inventario($pdo))->eliminar($id);$_SESSION['mensaje']='Producto eliminado correctamente.';}
else $_SESSION['mensaje']='Identificador no válido.';
header('Location: index.php'); exit;
