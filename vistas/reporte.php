<div class="tabla">
<table><thead><tr><?php foreach ($columnas as $columna): ?><th><?=h($columna)?></th><?php endforeach; ?></tr></thead>
<tbody><?php foreach ($renglones as $fila): ?>
<tr><?php foreach ($fila as $valor): ?><td><?=h($valor)?></td><?php endforeach; ?></tr>
<?php endforeach; ?></tbody></table></div>
