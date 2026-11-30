<?php
require_once __DIR__.'/Producto.php';
// Hereda los atributos comunes de Producto y agrega marca y garantía.
class Electronico extends Producto {
 public function __construct(?int $id,string $nombre,float $precio,int $cantidad,
  private string $marca,private int $garantiaMeses) {
  parent::__construct($id,$nombre,$precio,$cantidad);
 }
 public function getTipo(): string { return 'Electronico'; }
 public function getDetalleEspecifico(): string {
  return 'Marca: '.$this->marca.' | Garantía: '.$this->garantiaMeses.' meses';
 }
}
