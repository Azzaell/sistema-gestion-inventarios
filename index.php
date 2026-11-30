<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/Inventario.php';
$inv=new Inventario($pdo); $productos=$inv->obtenerProductos(); $resumen=$inv->resumen();
$mensaje=$_SESSION['mensaje']??''; unset($_SESSION['mensaje']);
$total=0; foreach($productos as $p) $total+=$p->calcularValorInventario();
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Gestión de Inventarios</title><link rel="stylesheet" href="styles.css"></head><body>
<header><div class="wrap"><span>PROYECTO DE PROGRAMACIÓN ORIENTADA A OBJETOS</span><h1>Sistema de Gestión de Inventarios</h1><p>Control de electrónicos, alimentos y ropa</p></div></header>
<main class="wrap">
<?php if($mensaje): ?><div class="alert"><?=h($mensaje)?></div><?php endif; ?>
<section class="stats">
<div><small>Tipos de productos</small><b>3</b></div><div><small>Registros</small><b><?=count($productos)?></b></div>
<div><small>Unidades en stock</small><b><?= (int)$resumen['unidades']?></b></div><div><small>Valor calculado</small><b>$<?=number_format($total,2)?></b></div>
</section>
<div class="layout"><section class="panel"><h2>Registrar producto</h2>
<form action="guardar.php" method="post" id="form">
<label>Tipo<select name="tipo" id="tipo"><option>Electronico</option><option>Alimento</option><option>Ropa</option></select></label>
<label>Nombre<input name="nombre" required maxlength="120"></label>
<div class="two"><label>Precio<input name="precio" type="number" min=".01" step=".01" required></label>
<label>Cantidad<input name="cantidad" type="number" min="0" required></label></div>
<div class="extra" id="Electronico"><label>Marca<input name="marca"></label><label>Garantía en meses<input name="garantia_meses" type="number" min="0" value="12"></label></div>
<div class="extra hidden" id="Alimento"><label>Caducidad<input name="fecha_caducidad" type="date"></label></div>
<div class="extra hidden" id="Ropa"><label>Talla<input name="talla"></label><label>Material<input name="material"></label></div>
<button>Guardar producto</button></form></section>
<section class="panel"><h2>Inventario registrado</h2><div class="scroll"><table><thead><tr><th>Producto</th><th>Tipo / detalles</th><th>Precio</th><th>Stock</th><th>Valor</th><th></th></tr></thead><tbody>
<?php foreach($productos as $p): ?><tr><td><?=h($p->getNombre())?><small>#<?=$p->getId()?></small></td>
<td><em><?=h($p->getTipo())?></em><small><?=h($p->mostrarInformacion())?></small></td>
<td>$<?=number_format($p->getPrecio(),2)?></td><td><?=$p->getCantidad()?></td>
<td>$<?=number_format($p->calcularValorInventario(),2)?></td><td><form action="eliminar.php" method="post" onsubmit="return confirm('¿Eliminar producto?')">
<input type="hidden" name="id" value="<?=$p->getId()?>"><button class="del">Eliminar</button></form></td></tr><?php endforeach; ?>
</tbody></table></div></section></div>
<p class="explain"><b>Polimorfismo:</b> se recorre una colección de objetos Producto y se invocan métodos comunes. Cada clase derivada aporta su propia implementación de <code>getDetalleEspecifico()</code>.</p>
</main><footer>PHP · MySQL · Herencia · Interfaces · Polimorfismo</footer>
<script>
const select=document.getElementById('tipo');
function fields(){['Electronico','Alimento','Ropa'].forEach(t=>{let box=document.getElementById(t),on=select.value===t;box.classList.toggle('hidden',!on);box.querySelectorAll('input').forEach(i=>i.disabled=!on);});}
select.addEventListener('change',fields);fields();
</script></body></html>
