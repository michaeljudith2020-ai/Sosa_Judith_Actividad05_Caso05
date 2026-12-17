# Evidencias · Actividad 05 · Caso 05

**Estudiante** Judith Sosa  
**Fecha y entorno de ejecución** 2026-12-16 · Laragon, PHP y MySQL (completar versión y datos de ejecución si corresponde).

Las imágenes enlazadas a continuación corresponden a los archivos que ya estaban en `capturas/`; se conservaron sus nombres originales. Completa los campos de resultado real, estado de MySQL y commit únicamente con los datos que hayas verificado durante tus pruebas.

## P01 · Dos tipos de jaba

- **Requisito** RF01, RF03, R01 y R02.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Pesado, versión 1, lote L-7 con 600000 g.
- **Pasos** Confirmar T-41 con 95000 g de descarte. Verificar en MySQL y ejecutar consulta_mysqli.php.
- **Resultado esperado** Una constancia. Carga 2140000 g, jabas 145000 g, fruta 1995000 g y admitido 1900000 g. Recibido y lote 2500000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Pantalla inicial](capturas/inicial.png)

![Ticket recibido y constancia](capturas/recepcion.png)

![Constancia generada](capturas/constancia.png)

![Consulta de datos en MySQL](capturas/mysql.png)

![Verificación adicional en MySQL](capturas/mysq.png)

![Consulta mediante MySQLi](capturas/mysqli1.png)

![Historial consultado](capturas/mysqli2.png)

## P02 · Catálogo actualizado

- **Requisito** RF03 y R01.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Pesado, versión 1 con peso histórico 1500 g en J-1500.
- **Pasos** Ejecutar p02-catalogo.sql en MySQL. Confirmar T-41 con 95000 g.
- **Resultado esperado** J-1500 en catálogo 1600 g y en pesada 1500 g. Admitido 1900000 g, lote 2500000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Actualización del catálogo de jabas](capturas/catalogo.png)

## P03 · Descarte total

- **Requisito** RF03 y R02.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Pesado y lote 600000 g.
- **Pasos** Confirmar T-41 con 1995000 g de descarte.
- **Resultado esperado** Rechazado, constancia de 0 g y lote de 600000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Resultado de rechazo](capturas/rechazado.png)

## P04 · Un gramo de más

- **Requisito** RF03 y R01.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Pesado y sin constancia.
- **Pasos** Intentar confirmar con 1995001 g de descarte.
- **Resultado esperado** 409. Sigue Pesado, sin constancia ni nuevo movimiento y lote 600000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Intento de reenvío y respuesta del sistema](capturas/reenvio.png)

## P05 · Reimpresión y confirmación repetida

- **Requisito** RF03 y CU03.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Recibido por P01, una constancia y lote 2500000 g.
- **Pasos** Abrir la constancia, luego intentar confirmar nuevamente T-41 desde Inicio con descarte 95000 g.
- **Resultado esperado** La constancia se consulta sin escrituras. El segundo POST devuelve 409, permanece una constancia y lote 2500000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Reimpresión de la constancia](capturas/reimpresion.png)

## P06 · Mismo rol, otra planta

- **Requisito** RF03 y CU06.
- **Cuenta** `jefe_algarrobal y comparación con jefe_yarada`.
- **Datos iniciales** T-41 Pesado en La Yarada, sin constancia, lote 600000 g.
- **Pasos** Consultar MySQL. Como jefe_algarrobal, usar Confirmar recepción por código con T-41 y 95000 g. Repetir la consulta.
- **Resultado esperado** 403 y las dos consultas conservan estado, pesadas, jabas, constancia, lote e historial.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Estado previo en MySQL](capturas/antes.png)

![Respuesta de permiso denegado](capturas/permiso.png)

![Estado posterior en MySQL](capturas/despues.png)

## P07 · Falla al guardar el movimiento

- **Requisito** RF03 y transacción.
- **Cuenta** `jefe_yarada`.
- **Datos iniciales** T-41 Pesado, lote 600000 g y sin constancia.
- **Pasos** Correr p07-activar.sql. Confirmar con 95000 g. Consultar MySQL. Correr p07-desactivar.sql y repetir la confirmación.
- **Resultado esperado** HTTP 500 con reversión total. Tras desactivar: Recibido, una constancia de 1900000 g y lote 2500000 g.
- **Resultado real** [Completar]
- **Estado MySQL** [Completar con ticket, constancia, lote y movimientos. Agregar versiones y jabas cuando corresponda.]
- **Commit probado** [Pegar hash]
- **Evidencia**

![Activación del escenario de fallo](capturas/activar.png)

![Error al guardar el movimiento](capturas/fallo.png)

## RF05 · Resumen y CSV después de P01

- **Cuenta y filtros** auditoria, La Yarada, Rosa Mamani y 2026-12-16.
- **Esperado** una fila T-41. Fruta 1995.000 kg, descarte 95.000 kg y admitido 1900.000 kg. La fila Total coincide en ambas salidas.
- **Filas y totales que observé** [Completar]
- **Evidencia o CSV**

![Resumen de auditoría en pantalla](capturas/resumen.png)

Archivo CSV generado: [resumen.csv](capturas/resumen.csv)

## RF02 y RF04 · Captura y repesaje

- **Predicción antes de ejecutar** al cambiar 20 jabas J-1250 por 18, las jabas pesan 142.500 kg y se admiten 1902.500 kg. Queda Recibido y el lote llega a 2502.500 kg. Si el docente modifica otro dato, escribe el nuevo cálculo.
- **Datos usados y resultado real** [Completar]
- **Versiones y movimientos en MySQL** [Completar]
- **Commit y evidencia** [Completar]

![Pantalla de pesada y versiones registradas](capturas/pesada.png)

## Comprobación del diseño

- **Permiso** en `ServicioCaso::autorizar()`, la cuenta sale de la sesión. La planta sale del ticket leído y la autorización del registro `ambitos`. El servicio vuelve a comprobarlo dentro de la transacción.
- **Unicidad** Ticket a Constancia es 1 a 0..1. La PK `constancias.ticket_id` respalda esa regla. El servicio bloquea el ticket y verifica que siga Pesado. La reimpresión es GET.
- **Reversión** `RepositorioPDO::atomico()` hace rollback cuando falla una escritura. En P07 el disparador intercepta el movimiento tras insertar constancia y actualizar lote y ticket.
- **Comprobación desde PHP** [Anotar el resultado de consulta_mysqli.php y enlazar la salida.]

## Uso de IA

- **Sugerencia** usar una pesada versionada, conservar el peso histórico y comprobar la atomicidad al fallar la escritura del movimiento.
- **Prueba ejecutada y comprobación** [Explica lo que observaste en P02 o P07.]
- **Ajuste y motivo** [Describe tu ajuste, o la decisión que conservaste tras probarla y por qué.]
