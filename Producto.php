<?php
require_once __DIR__.'/Gestionable.php';
// Clase abstracta: concentra los atributos y comportamientos comunes.
abstract class Producto implements Gestionable {
 public function __construct(
  protected ?int $id, protected string $nombre,
  protected float $precio, protected int $cantidad
 ) {}
 public function getId(): ?int { return $this->id; }
 public function getNombre(): string { return $this->nombre; }
 public function getPrecio(): float { return $this->precio; }
 public function getCantidad(): int { return $this->cantidad; }
 // Método común heredado por los tres tipos de producto.
 public function calcularValorInventario(): float { return $this->precio*$this->cantidad; }
 // Cada clase derivada está obligada a implementar sus detalles y tipo.
 abstract public function getDetalleEspecifico(): string;
 abstract public function getTipo(): string;
 // Llama al método sobrescrito de la clase concreta: despacho polimórfico.
 public function mostrarInformacion(): string {
  return $this->nombre.' — '.$this->getDetalleEspecifico();
 }
}
