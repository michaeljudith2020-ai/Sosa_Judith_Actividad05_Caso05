# Actividad 05 · Caso 05 · Judith Sosa
## Ingreso de aceitunas a una planta de acopio

Instala en `C:\laragon\www\Sosa_Judith_Actividad05_Caso05`. Usa PHP 8.1 o posterior de 64 bits, PDO MySQL, MySQLi, Composer 2 y MySQL 8 (InnoDB). La guía PDF explica la instalación, cada prueba y la entrega.

1. Inicia Apache y MySQL en Laragon. En CMD, entra al proyecto y ejecuta `composer install`.
2. Copia `config/ejemplo.php` a `config/database.php` y configura tu conexión local.
3. En `mysql>` ejecuta por orden `sql/01-esquema.sql`, `sql/02-datos.sql`, `sql/03-resumen.sql`. El segundo se usa una vez al instalar la base.
4. Abre [la aplicación local](http://localhost/Sosa_Judith_Actividad05_Caso05/public/index.php).

La clave ficticia de todas las cuentas del ejercicio es `Caso05Demo!`.

| Usuario | Rol | Planta |
|---|---|---|
| `balanza_yarada` | Balanza | La Yarada |
| `jefe_yarada` | Jefe | La Yarada |
| `jefe_algarrobal` | Jefe | El Algarrobal |
| `auditoria` | Auditoría | La Yarada |

- T-41 inicia Pesado. T-42 está Pendiente para practicar RF02. T-51 permite comprobar el ámbito de El Algarrobal.
- Las entradas son gramos enteros y las pantallas muestran kilogramos con tres decimales. El resumen filtra por fecha del ticket, fijada en `2026-12-16` para T-41.
- `sql/04-verificar.sql` consulta T-41, L-7, pesadas, jabas, constancia e historial. `php pruebas\consulta_mysqli.php T-41` verifica el mismo esquema en una transacción de solo lectura.
- `pruebas/restaurar.sql` restablece toda la base académica. Guarda resultados antes de ejecutarlo. P05 usa el estado de P01 y P07 conserva el estado entre fallo y recuperación.
- Para P06, en el inicio de `jefe_algarrobal` usa **Confirmar recepción por código** con T-41 y 95000 g. La operación normal comprueba la planta y devuelve HTTP 403.
- `pruebas/p07-activar.sql` y `pruebas/p07-desactivar.sql` controlan el fallo en el movimiento del escenario P07. Trabaja en la base ficticia del caso.
- Reimprimir la constancia es una lectura. El segundo POST de aceptación recibe 409. La PK de constancias, el bloqueo y la transacción respaldan la unicidad.
- Los diagramas Mermaid se encuentran en `diagramas/`. Completa `evidencias.md` con tus pruebas en Laragon, el commit y los enlaces a tus capturas o salidas de terminal.
