<?php
// Interfaz: define operaciones que deben ofrecer los productos gestionables.
interface Gestionable {
 public function calcularValorInventario(): float;
 public function mostrarInformacion(): string;
}
