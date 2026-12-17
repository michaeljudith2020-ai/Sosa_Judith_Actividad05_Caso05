# Secuencia · CU03 Aceptar recepción

```mermaid
sequenceDiagram
    actor U as Navegador
    participant C as Controlador PHP
    participant S as ServicioCaso
    participant R as RepositorioPDO
    participant D as MySQL
    U->>C: POST con código y descarte
    C->>S: operar con ID de sesión
    S->>R: buscar ticket y validar ámbito
    R->>D: SELECT parametrizados
    alt Rol o planta ajenos
        C-->>U: 403
    else Cuenta autorizada
        R->>D: BEGIN y SELECT FOR UPDATE
        S->>S: Revalidar y calcular con la versión vigente
        alt Estado o descarte incompatibles
            R->>D: ROLLBACK
            C-->>U: 409
        else Cálculo válido
            R->>D: Insertar constancia
            opt Hay fruta admitida
                R->>D: Incrementar el lote
            end
            R->>D: Actualizar ticket e insertar movimiento
            alt Falla una escritura
                R->>D: ROLLBACK
                C-->>U: 500 controlado
            else Todas las escrituras correctas
                R->>D: COMMIT
                C-->>U: 303 al detalle por GET
            end
        end
    end
```
