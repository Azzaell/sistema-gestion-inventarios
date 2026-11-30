<?php
require_once __DIR__.'/Electronico.php';
require_once __DIR__.'/Alimento.php';
require_once __DIR__.'/Ropa.php';
class Inventario {
 public function __construct(private PDO $pdo) {}
 // Convierte cada fila de MySQL en una instancia de su clase específica.
 public function obtenerProductos(): array {
  $filas=$this->pdo->query('SELECT * FROM productos ORDER BY id DESC')->fetchAll();
  $lista=[];
  foreach($filas as $f) {
   $lista[]=match($f['tipo']) {
    'Electronico'=>new Electronico((int)$f['id'],$f['nombre'],(float)$f['precio'],
      (int)$f['cantidad'],$f['marca']??'',(int)($f['garantia_meses']??0)),
    'Alimento'=>new Alimento((int)$f['id'],$f['nombre'],(float)$f['precio'],
      (int)$f['cantidad'],$f['fecha_caducidad']??''),
    'Ropa'=>new Ropa((int)$f['id'],$f['nombre'],(float)$f['precio'],
      (int)$f['cantidad'],$f['talla']??'',$f['material']??''),
    default=>throw new RuntimeException('Tipo desconocido')
   };
  }
  return $lista;
 }
 public function registrar(array $d): void {
  $tipo=$d['tipo'];
  $campos=['tipo'=>$tipo,'nombre'=>trim($d['nombre']),'precio'=>(float)$d['precio'],
   'cantidad'=>(int)$d['cantidad'],'marca'=>null,'garantia_meses'=>null,
   'fecha_caducidad'=>null,'talla'=>null,'material'=>null];
  if($tipo==='Electronico') {
   $campos['marca']=trim($d['marca']??''); $campos['garantia_meses']=(int)($d['garantia_meses']??0);
  } elseif($tipo==='Alimento') $campos['fecha_caducidad']=$d['fecha_caducidad']??null;
  elseif($tipo==='Ropa') { $campos['talla']=trim($d['talla']??''); $campos['material']=trim($d['material']??''); }
  else throw new InvalidArgumentException('Tipo de producto no válido.');
  $sql='INSERT INTO productos(tipo,nombre,precio,cantidad,marca,garantia_meses,fecha_caducidad,talla,material)
   VALUES(:tipo,:nombre,:precio,:cantidad,:marca,:garantia_meses,:fecha_caducidad,:talla,:material)';
  $this->pdo->prepare($sql)->execute($campos);
 }
 public function eliminar(int $id): void {
  $this->pdo->prepare('DELETE FROM productos WHERE id=?')->execute([$id]);
 }
 public function resumen(): array {
  return $this->pdo->query('SELECT COUNT(*) total,COALESCE(SUM(cantidad),0) unidades FROM productos')->fetch();
 }
}
