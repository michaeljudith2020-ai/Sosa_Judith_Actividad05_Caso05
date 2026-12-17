<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Recepción de aceitunas</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<header><div class="contenedor">
<p>IESTP Benjamín Franklin · Actividad 05 · Caso 05</p>
<h1>Ingreso de aceitunas a acopio</h1>
</div></header>
<main class="contenedor">
<?php if ($cuenta): ?>
<nav>
<a href="index.php">Inicio</a>
<?php if (in_array('auditoria',array_column($roles,'rol'),true)): ?>
<a href="?vista=resumen">Resumen de Auditoría</a>
<?php endif; ?>
<span><strong><?=h($cuenta['usuario'])?></strong>
<?php foreach ($roles as $r): ?> · <?=h($r['rol'])?> / <?=h($r['nombre'])?><?php endforeach; ?>
</span>
<form method="post" action="index.php">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<button name="accion" value="salir">Cerrar sesión</button>
</form>
</nav>
<?php endif; ?>
<?php if ($errorVista): ?>
<p class="error" role="alert"><strong>HTTP <?=h(http_response_code())?>.</strong> <?=h($errorVista)?></p>
<a href="index.php">Volver al inicio</a>
<?php elseif (!$cuenta): ?>
<section class="acceso">
<h2>Iniciar sesión</h2>
<form action="index.php" method="post">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<label>Cuenta <input name="usuario" autocomplete="username" required></label>
<label>Clave <input type="password" name="clave" autocomplete="current-password" required></label>
<button name="accion" value="entrar">Ingresar</button>
</form>
</section>
<?php else: ?>
    <?php if ($mensaje): ?><p class="exito" role="status"><?=h($mensaje)?></p><?php endif; ?>
    <?php if ($vista === 'resumen'): ?>
        <section><h2>RF05 · Resumen de tickets resueltos</h2>
        <form method="get" class="campos">
            <input type="hidden" name="vista" value="resumen">
            <label>Planta <select name="planta"><option value="">Mis plantas</option>
                <?php foreach ($plantas as $p): ?>
                <option value="<?=h($p['planta_id'])?>" <?= $planta === (int)$p['planta_id'] ? 'selected' : '' ?>><?=h($p['nombre'])?></option>
                <?php endforeach; ?></select></label>
            <label>Productor <select name="productor"><option value="">Todos</option>
                <?php foreach ($productores as $p): ?>
                <option value="<?=h($p['id'])?>" <?= $productor === (int)$p['id'] ? 'selected' : '' ?>><?=h($p['nombre'])?></option>
                <?php endforeach; ?></select></label>
            <label>Fecha del ticket <input type="date" name="fecha" value="<?=h($fecha)?>"></label>
            <button>Aplicar filtros</button>
        </form>
        <p><a href="?<?=h(http_build_query(['vista'=>'csv','planta'=>$planta,'productor'=>$productor,'fecha'=>$fecha]))?>">Descargar CSV con estos filtros</a></p>
        <?php (new Acopio\ReporteVista())->render($filas); ?>
        </section>
    <?php elseif ($ticket): require __DIR__.'/ticket.php'; else: ?>
        <section><h2>Tickets de mi planta</h2>
        <ul><?php foreach ($tickets as $t): ?>
        <li><a href="?ticket=<?=h($t['codigo'])?>"><?=h($t['codigo'])?></a> · <?=h($t['planta'])?> · <?=h($t['estado'])?></li>
        <?php endforeach; ?></ul></section>
        <?php if (in_array('jefe',array_column($roles,'rol'),true)): ?>
        <section><h2>Confirmar recepción por código</h2>
        <p>Usa el código del ticket y el descarte medido en gramos.</p>
        <form action="index.php" method="post" class="campos">
            <input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
            <label>Ticket <input name="codigo" placeholder="T-41" required></label>
            <label>Descarte (g) <input type="number" name="descarte" min="0" step="1" required></label>
            <button name="accion" value="aceptar">Aceptar recepción</button>
        </form></section>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
</main></body></html>
