# Plan: cotizador en línea en la página Cotizar de Boxex

Estado: **opción A autorizada**. Fases 1 y 2 construidas en la versión 1.2.0 y probadas contra un simulador; fases 0, 3 y 4 pendientes (ver `activar-cotizador.md`).

## 1. Contexto y supuestos validados

**Verificado**

- La API (interfaz de programación que ofrece ControlBox) documentada tiene tres pasos: inicio de sesión (`POST /login`), catálogo de ciudades (`GET /ciudades/pais/CO`) y cotización (`POST /cotizarGuia`). Todo, salvo el inicio de sesión, exige un *token* JWT (credencial temporal firmada).
- `https://controlboxexpress.com/api` responde y exige token (`GET /paises` y `GET /ciudades/pais/CO` devuelven `token_not_provided`).
- La cotización no crea guías: solo calcula.
- La página Cotizar actual no calcula precios: arma un mensaje de WhatsApp.
- El servidor de la API declara `PHP/5.6.40`, versión sin soporte de seguridad desde el 31 de diciembre de 2018.

**Supuestos (confirmar)**

- El host de producción del cotizador es `controlboxexpress.com`.
- Alcance inicial: Casillero Virtual, origen Estados Unidos (`pOrigen = 17`), agencia Box Web (`geagencia_id = 1`), destino Colombia.
- El trabajo es sobre la versión WordPress.

## 2. Objetivo y KPI (indicadores clave)

Que el visitante vea un precio estimado en la página, sin escribir primero a un asesor.

| KPI | Meta propuesta (Supuesto, no hay línea base) |
|---|---|
| Cotizaciones que terminan con precio | ≥ 90 % de las solicitudes válidas |
| Tiempo de respuesta percibido | ≤ 4 s en el 95 % de los casos |
| Clic a «Crear casillero» o WhatsApp tras cotizar | ≥ 25 % |

## 3. Recomendación

**El navegador nunca habla con la API.** WordPress actúa como intermediario (*proxy*), igual que en el rastreo:

```
Visitante → /cotizar → WordPress (plugin boxex-core) → API ControlBox
                         usuario, clave y token solo aquí
```

- Credenciales en variables de entorno del servidor, nunca en el repositorio, el panel ni el navegador.
- Token guardado temporalmente en WordPress; se renueva al vencer o ante un `401`.
- `geagencia_id` y `pOrigen` los fija el servidor. Del visitante solo se aceptan ciudad, peso, medidas y valor declarado.
- **Respuesta filtrada.** La API devuelve `valorboxexpress` y `valoragencia` en cada concepto. Parecen costos internos o márgenes; no deben llegar al navegador. Solo salen: producto, peso a cobrar, nombre y total de cada concepto, y total.
- **Sin `idbox` público.** El documento indica que un IDBox con tarifas propias las aplica. Si cualquiera puede escribirlo, podría consultar las tarifas de otro cliente.
- Destinos distintos de Colombia, sin tarifa (`NO_TAR_DATA`) o con la API caída: se mantiene el flujo actual por WhatsApp.

**Formulario:** ciudad (con autocompletado), peso en libras, largo × ancho × alto **en pulgadas** (hoy pide centímetros; la tarifa de ejemplo usa `in`) y valor declarado. **Resultado:** tarjetas por producto con desglose, aviso de precio estimado y botones «Crear casillero» y «Continuar por WhatsApp».

## 4. Opciones (costo / beneficio)

| Opción | Qué incluye | Beneficio | Riesgo | Precio (Supuesto) |
|---|---|---|---|---|
| **A. Cotizador integrado (recomendada)** | Intermediario seguro, formulario, resultado, ES/EN/中文, respaldo por WhatsApp | Precio inmediato dentro de Boxex | Depende de la API | USD 450 |
| B. A + captura de prospectos | Guardar la cotización en «Solicitudes recibidas» con nombre, correo y autorización de datos | Permite hacer seguimiento comercial | Más fricción; datos personales que proteger | USD 600 |
| C. Enlace al portal | Botón al sistema de ControlBox | Casi sin desarrollo | El visitante sale del sitio | USD 40 |

No recomendable: llamar la API desde el navegador, porque expone usuario, clave y márgenes.

## 5. Fases y criterios de terminado (DoD)

| Fase | Entregable | Terminado cuando |
|---|---|---|
| 0. Habilitación | Usuario de servicio y respuestas de la sección «Preguntas» | Un login y una cotización reales funcionan |
| 1. Intermediario | `inc/quote.php`: login, ciudades (caché 24 h), cotizar, filtros y límites | Pruebas contra un simulador y contra la API real |
| 2. Interfaz | Página Cotizar, idiomas, estados de error, ajuste para apagar el cotizador | Funciona en celular y escritorio, en los tres idiomas |
| 3. Validación | 10 casos comparados con el cotizador oficial | Los totales coinciden; Boxex aprueba |
| 4. Publicación | Plugin y tema nuevos, manuales actualizados | Verificado en el servidor real |

La fase 1 puede empezar con un simulador basado en el documento; sin credenciales no se puede dar por terminada.

## 6. Lista operativa

**Lo que entrega Boxex o ControlBox**

- [ ] Usuario exclusivo para la web, con permiso solo de `cotizarGuia` y ciudades, y con rol cuya clave no expire (`PASSWORD_OUTDATED_LABEL`).
- [ ] La clave se configura en el servidor. **No enviarla por chat ni correo.**
- [ ] Ambiente de pruebas, si existe.
- [ ] 10 cotizaciones de referencia con su resultado correcto.

**Preguntas que bloquean**

1. ¿En qué unidad va `volumen` y cómo se calcula a partir de las medidas? El ejemplo (20 × 15 × 10 → `0.2`) no permite deducirlo.
2. ¿`valorDeclarado` va en pesos o en dólares? El ejemplo usa `150000`, y el sitio habla de un máximo de USD 2.000.
3. ¿En qué moneda viene `total`?
4. ¿El total incluye impuestos y arancel? ¿El seguro es obligatorio?
5. ¿Para la web se usan `caldescuento` y `nopcalpro` en verdadero o falso?
6. ¿Cuánto dura el token y hay límite de peticiones?
7. ¿Qué productos se deben mostrar al público y hay adicionales obligatorios?

## 7. Riesgos y controles

| Riesgo | Control |
|---|---|
| Fuga de credenciales | Solo en el servidor; no se registran en *logs* (registros) |
| Exposición de costos internos | Lista blanca de campos en la respuesta |
| Abuso o extracción masiva de tarifas | Límite por IP y global, campo trampa, caché de resultados iguales |
| Datos manipulados | Validación en servidor; agencia y origen fijos |
| Precio mostrado distinto al cobrado | Aviso de estimado sujeto a verificación en bodega; validación de fase 3 |
| API caída o lenta | Tiempo máximo de 10 s y respaldo por WhatsApp |
| API sobre PHP sin soporte | Informar a ControlBox y pedir plan de actualización |

## 8. Analítica y observabilidad

- Eventos sin datos personales: `cotizacion_iniciada`, `cotizacion_ok`, `cotizacion_error` (con código), `clic_casillero`, `clic_whatsapp`.
- En el panel: cotizaciones por día, errores por código y último inicio de sesión correcto.
- Alerta por correo si el inicio de sesión falla de forma repetida (usuario bloqueado o clave vencida).

## 9. QA de salida y estrategia de precio

**Pruebas mínimas:** peso o volumen en cero, valores negativos, ciudad inexistente, sin tarifa, token vencido, API caída, límite superado, idiomas y celular. Revisar en el navegador que la respuesta no traiga costos internos.

**Precio:** los valores de la sección 4 son un **Supuesto** de tarifa cerrada; no incluyen una comparación de mercado verificada. No incluyen cambios en la API de ControlBox. No se prevén licencias ni servicios pagos nuevos.

**Para autorizar:** elegir A, B o C y responder las preguntas de la sección 6.
