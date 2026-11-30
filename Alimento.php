<?php
require_once __DIR__.'/Producto.php';
// Clase derivada que incorpora la fecha de caducidad.
class Alimento extends Producto {
 public function __construct(?int $id,string $nombre,float $precio,int $cantidad,
  private string $fechaCaducidad) {
  parent::__construct($id,$nombre,$precio,$cantidad);
 }
 public function getTipo(): string { return 'Alimento'; }
 public function getDetalleEspecifico(): string {
  return 'Fecha de caducidad: '.$this->fechaCaducidad;
 }
}
