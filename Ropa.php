<?php
require_once __DIR__.'/Producto.php';
// Clase derivada que incorpora talla y material.
class Ropa extends Producto {
 public function __construct(?int $id,string $nombre,float $precio,int $cantidad,
  private string $talla,private string $material) {
  parent::__construct($id,$nombre,$precio,$cantidad);
 }
 public function getTipo(): string { return 'Ropa'; }
 public function getDetalleEspecifico(): string {
  return 'Talla: '.$this->talla.' | Material: '.$this->material;
 }
}
