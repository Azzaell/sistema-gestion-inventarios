<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/Inventario.php';
try {
 $tipo=$_POST['tipo']??''; $nombre=trim($_POST['nombre']??''); $precio=$_POST['precio']??'';
 $cantidad=$_POST['cantidad']??'';
 if($nombre===''||!is_numeric($precio)||(float)$precio<=0||filter_var($cantidad,FILTER_VALIDATE_INT)===false||(int)$cantidad<0)
  throw new InvalidArgumentException('Revisa nombre, precio y cantidad.');
 if($tipo==='Electronico'&&trim($_POST['marca']??'')==='') throw new InvalidArgumentException('Indica la marca.');
 if($tipo==='Alimento'&&empty($_POST['fecha_caducidad'])) throw new InvalidArgumentException('Indica la caducidad.');
 if($tipo==='Ropa'&&(empty($_POST['talla'])||empty($_POST['material']))) throw new InvalidArgumentException('Indica talla y material.');
 (new Inventario($pdo))->registrar($_POST); $_SESSION['mensaje']='Producto registrado correctamente.';
} catch(Throwable $e) { $_SESSION['mensaje']=$e instanceof PDOException?'No se pudo guardar el producto.':$e->getMessage(); }
header('Location: index.php'); exit;
