# Casos de uso · Recepción de aceitunas

```mermaid
flowchart TB
    B[Balanza] --> V[CU01 Ver ticket]
    J[Jefatura] --> V
    A[Auditoría] --> V
    B --> P[CU02 Capturar pesadas]
    J --> C[CU03 Aceptar recepción]
    J --> R[CU04 Solicitar repesaje]
    P -. incluye .-> X[CU06 Validar rol y planta]
    C -. incluye .-> X
    R -. incluye .-> X
    A --> S[CU05 Consultar resumen]
    E[CU07 Exportar CSV] -. extiende .-> S
```

En CU03 se busca la planta real del ticket y la fila `ambitos(cuenta_id, planta_id)` de la cuenta autenticada. Se exige el rol `jefe` en esa fila. `jefe_yarada` y `jefe_algarrobal` tienen el mismo rol, pero solo la primera cuenta puede procesar T-41. El descarte total emite constancia en cero y el descarte parcial suma el peso admitido al lote.
