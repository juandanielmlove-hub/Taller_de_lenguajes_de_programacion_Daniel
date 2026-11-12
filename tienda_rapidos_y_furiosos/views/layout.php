<?php
function h($v) { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function precio($v) { return 'S/ '.number_format((float)$v,2,'.',','); }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($titulo) ?> | Rápidos y Furiosos</title><link rel="stylesheet" href="public/css/estilos.css"></head>
<body>
<header class="barra"><a class="marca" href="index.php"><span class="logo">RF<span>★</span></span><span>RÁPIDOS <em>&</em> FURIOSOS<small>TIENDA DE VEHÍCULOS · DEMOSTRACIÓN</small></span></a>
<nav><a href="index.php">Inicio</a><a href="index.php?pagina=catalogo">Vehículos</a><a href="index.php?pagina=unificacion">Base unificada</a></nav></header>
<main>
<?php if ($pagina==='inicio'): ?>
<section class="hero"><div class="eyebrow">PROYECTO ACADÉMICO · BASE DE DATOS</div><h1>El poder de elegir<br><strong>tu próximo vehículo.</strong></h1><p>Explora nuestra tienda simulada y descubre cómo cinco tablas se convierten en una sola vista SQL.</p><div class="acciones"><a class="boton" href="index.php?pagina=catalogo">Explorar vehículos</a><a class="boton secundario" href="index.php?pagina=unificacion">Ver unificación SQL</a></div></section>
<section class="intro"><div><b>5</b><span>Tablas de vehículos</span></div><div><b><?= count($vehiculos) ?></b><span>Vehículos de ejemplo</span></div><div><b>1</b><span>Vista unificada</span></div></section>
<section class="seccion"><h2>¿Cómo funciona?</h2><p>La tienda muestra información de autos, motocicletas, camionetas, camiones y autobuses. La opción «Base unificada» reúne sus columnas comunes mediante UNION ALL.</p></section>
<?php elseif ($pagina==='catalogo'): ?>
<section class="encabezado"><div class="eyebrow">NUESTRO CATÁLOGO</div><h1>Vehículos disponibles</h1><p>Selecciona una categoría para consultar su tabla original.</p></section>
<div class="filtros"><a class="<?= $tipo==='todos'?'activo':'' ?>" href="index.php?pagina=catalogo">Todos</a><?php foreach($tipos as $clave=>$nombre): ?><a class="<?= $tipo===$clave?'activo':'' ?>" href="index.php?pagina=catalogo&amp;tipo=<?= h($clave) ?>"><?= h($nombre) ?></a><?php endforeach; ?></div>
<div class="tarjetas"><?php foreach($vehiculos as $v): ?><article class="vehiculo"><div class="ilustracion"><span>✦</span><div class="auto-icon">▰</div><small><?= h($v['tipo']) ?></small></div><div class="detalle"><span class="etiqueta"><?= h($v['combustible']) ?></span><h3><?= h($v['marca'].' '.$v['modelo']) ?></h3><p>Año <?= h($v['anio']) ?> · Stock: <?= h($v['stock']) ?></p><strong><?= precio($v['precio']) ?></strong></div></article><?php endforeach; ?></div>
<?php if (!$vehiculos): ?><p>No hay vehículos disponibles en esta categoría.</p><?php endif; ?>
<?php else: ?>
<section class="encabezado"><div class="eyebrow">CONSULTA SQL · UNION ALL</div><h1>Base unificada</h1><p>Una sola vista reúne las columnas comunes de cinco tablas diferentes. Se muestran <?= count($vehiculos) ?> registros.</p></section>
<div class="tabla-scroll"><table><thead><tr><th>Tipo</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Combustible</th><th>Precio</th><th>Stock</th></tr></thead><tbody><?php foreach($vehiculos as $v): ?><tr><td><span class="etiqueta"><?= h($v['tipo']) ?></span></td><td><?= h($v['marca']) ?></td><td><?= h($v['modelo']) ?></td><td><?= h($v['anio']) ?></td><td><?= h($v['combustible']) ?></td><td><?= precio($v['precio']) ?></td><td><?= h($v['stock']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<div class="consulta"><h3>Consulta para phpMyAdmin</h3><code>SELECT tipo, marca, modelo, anio, combustible, precio, stock<br>FROM vista_vehiculos_unificados;</code><p>La vista se crea en el archivo SQL usando UNION ALL. Esta demostración no realiza ventas reales.</p></div>
<?php endif; ?>
</main><footer>© <?= date('Y') ?> Rápidos & Furiosos · Simulación académica MVC · PHP + MySQL</footer>
</body></html>
