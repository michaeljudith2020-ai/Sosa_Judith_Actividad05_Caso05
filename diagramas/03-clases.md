# Clases y entidades

El controlador es `public/index.php`. El dominio se representa con filas persistidas y clases de servicio, validación y reporte.

```mermaid
classDiagram
    class ServicioCaso {
        +autorizar(actor, ticket, accion)
        +operar(actor, codigo, accion, datos)
        +resumen(actor, planta, productor, fecha)
    }
    class RepositorioCaso {
        <<interface>>
        +buscar(codigo, bloqueo)
        +consulta(sql, parametros)
        +atomico(operacion)
    }
    class RepositorioPDO
    class ReporteCaso {
        <<abstract>>
        +render(filas)
    }
    class ReporteVista
    class ReporteCsv
    ServicioCaso --> RepositorioCaso
    RepositorioCaso <|.. RepositorioPDO
    ReporteCaso <|-- ReporteVista
    ReporteCaso <|-- ReporteCsv
```

```mermaid
erDiagram
    CUENTAS ||--o{ AMBITOS : tiene
    PLANTAS ||--o{ AMBITOS : delimita
    PLANTAS ||--o{ LOTES : contiene
    LOTES ||--o{ TICKETS : destino
    PRODUCTORES ||--o{ TICKETS : entrega
    TICKETS ||--o{ PESADAS : versiona
    PESADAS ||--|{ GRUPOS_JABAS : incluye
    TIPOS_JABA ||--o{ GRUPOS_JABAS : clasifica
    TICKETS ||--o| CONSTANCIAS : acredita
    PESADAS ||--o| CONSTANCIAS : respalda
    LOTES ||--o{ CONSTANCIAS : recibe
    PESADAS ||--o{ MOVIMIENTOS : registra
    CUENTAS ||--o{ MOVIMIENTOS : ejecuta
```

Cada ticket tiene como máximo una constancia. `constancias.ticket_id` es clave primaria. PHP bloquea la fila del ticket dentro de una transacción y exige estado Pesado después del bloqueo. La PK impide una segunda constancia incluso si se intenta escribir directamente. Las claves foráneas de constancia amarran su versión y lote al ticket. En cada grupo se conserva `peso_unidad_g` al crear la versión. La consulta de aceptación usa ese dato histórico.
