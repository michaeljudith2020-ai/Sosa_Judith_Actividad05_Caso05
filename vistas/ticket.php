<?php
$pesada = $pesadas[0] ?? null;
$kg = static fn($valor): string => Acopio\ReporteCaso::kg((int)$valor).' kg';
$pesando = $rol === 'balanza' && in_array($ticket['estado'],['Pendiente','Revision'],true);
$revisando = $rol === 'jefe' && $ticket['estado'] === 'Pesado';
?>
<section>
<h2>RF01 · <?=h($ticket['codigo'])?> · <?=h($referencias['planta'])?></h2>
<p><strong><?=h($ticket['estado'] === 'Revision' ? 'En revisión' : $ticket['estado'])?></strong> · Placa <?=h($ticket['placa'])?> · <?=h($referencias['productor'])?> · <?=h($ticket['fecha'])?></p>
<p>Lote <b><?=h($referencias['lote'])?></b> · Acumulado <b><?=h($kg($referencias['peso_g']))?></b></p>
</section>

<?php if ($constancia): ?>
<section class="constancia">
<h2>Constancia <?=h($ticket['codigo'])?></h2>
<p><?=h($referencias['planta'])?> · <?=h($referencias['productor'])?> · Placa <?=h($ticket['placa'])?> · Lote <?=h($referencias['lote'])?></p>
<p>Versión <?=h($constancia['version'])?> · <?=h($ticket['estado'])?> · <?=h($constancia['emitida_en'])?></p>
<dl class="campos">
<div><dt>Jabas</dt><dd><?=h($kg($constancia['jabas_g']))?></dd></div>
<div><dt>Fruta</dt><dd><?=h($kg($constancia['fruta_g']))?></dd></div>
<div><dt>Descarte confirmado</dt><dd><?=h($kg($constancia['descarte_g']))?></dd></div>
<div><dt>Admitido</dt><dd><strong><?=h($kg($constancia['admitido_g']))?></strong></dd></div>
</dl>
<button type="button" onclick="window.print()">Imprimir constancia</button>
</section>
<?php endif; ?>

<?php if ($pesando || $revisando): ?>
<section>
<?php if ($pesando): ?>
<h2>RF02 · Capturar pesada</h2>
<p>Usa gramos enteros. Pesa la tara con el camión vacío y sin jabas.</p>
<form method="post" action="index.php" class="campos">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<input type="hidden" name="codigo" value="<?=h($ticket['codigo'])?>">
<label>Bruto (g) <input name="bruto" type="number" min="1" step="1" value="<?=h($pesada['bruto_g'] ?? '')?>" required></label>
<label>Tara sin jabas (g) <input name="tara" type="number" min="1" step="1" value="<?=h($pesada['tara_g'] ?? '')?>" required></label>
<label>Descarte (g) <input name="descarte" type="number" min="0" step="1" value="<?=h($pesada['descarte_g'] ?? 0)?>" required></label>
<?php
$cantidades = [];
foreach ($grupos as $g) {
    if ((int)$g['version'] === (int)($pesada['version'] ?? 0)) {
        $cantidades[$g['tipo_id']] = $g['cantidad'];
    }
}
foreach ($catalogo as $tipo):
?>
<label><?=h($tipo['codigo'])?> · <?=h($kg($tipo['peso_actual_g']))?>/jaba
<input type="number" name="jabas[<?=h($tipo['id'])?>]" min="1" step="1" value="<?=h($cantidades[$tipo['id']] ?? '')?>"></label>
<?php endforeach; ?>
<button name="accion" value="pesar">Guardar pesada</button>
</form>
<?php else: ?>
<h2>RF03 · Aceptar recepción</h2>
<form method="post" action="index.php" class="campos">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<input type="hidden" name="codigo" value="<?=h($ticket['codigo'])?>">
<label>Descarte final (g) <input name="descarte" type="number" min="0" step="1" value="<?=h($pesada['descarte_g'] ?? 0)?>" required></label>
<button name="accion" value="aceptar">Aceptar recepción</button>
</form>
<h2 class="sub">RF04 · Solicitar repesaje</h2>
<form method="post" action="index.php" class="campos">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>">
<input type="hidden" name="codigo" value="<?=h($ticket['codigo'])?>">
<label>Motivo <input name="motivo" maxlength="200" required></label>
<button name="accion" value="repesaje">Enviar a revisión</button>
</form>
<?php endif; ?>
</section>
<?php endif; ?>

<section><h2>Versiones de pesada</h2>
<?php if (!$pesadas): ?><p>Este ticket aún no tiene pesadas.</p><?php endif; ?>
<?php foreach ($pesadas as $p): ?>
<h3>Versión <?=h($p['version'])?></h3>
<p>Bruto <?=h($kg($p['bruto_g']))?> · Tara <?=h($kg($p['tara_g']))?> · Carga con jabas <?=h($kg((int)$p['bruto_g']-(int)$p['tara_g']))?> · Descarte anotado <?=h($kg($p['descarte_g']))?></p>
<ul><?php foreach ($grupos as $g): if ((int)$p['version'] !== (int)$g['version']) continue; ?>
<li><?=h($g['codigo'])?> · <?=h($g['cantidad'])?> jabas × <?=h($kg($g['peso_unidad_g']))?> por jaba (peso guardado)</li>
<?php endforeach; ?></ul>
<?php endforeach; ?></section>

<section><h2>Historial</h2>
<?php if (!$movimientos): ?><p>Sin movimientos.</p><?php endif; ?>
<ul><?php foreach ($movimientos as $m): ?>
<li>V<?=h($m['version'])?> · <?=h($m['accion'])?> · <?=h($m['anterior'])?> → <?=h($m['posterior'])?> · <?=h($m['usuario'])?> · <?=h($m['registrado_en'])?><?php if ($m['detalle']): ?> · <?=h($m['detalle'])?><?php endif; ?></li>
<?php endforeach; ?></ul></section>
