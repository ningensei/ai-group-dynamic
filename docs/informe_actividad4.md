# Informe – Actividad 4  
## Toma de Decisiones en Grupo: Observación mediante Simulación con Agentes de Inteligencia Artificial

**Asignatura:** Psicología de los Grupos  
**Actividad:** 4 (última actividad del curso)  
**Fecha de entrega:** 18 de mayo de 2026  
**Modalidad:** Individual

---

## 1. Contextualización de la observación

### 1.1 Adaptación metodológica: por qué se usaron agentes de IA

La actividad propone observar a un grupo real tomando una decisión. En mi caso, tras comentarlo con el profesor, obtuve autorización para emplear agentes de inteligencia artificial (IA) como grupo observado. La razón principal fue de carácter práctico: coordinar un grupo de cinco o más personas disponibles al mismo tiempo resultaba logísticamente difícil, y el uso de agentes de IA ofrecía una alternativa rigurosa, reproducible y éticamente no problemática.

La decisión no supone una simplificación del ejercicio. Los modelos de lenguaje de gran escala (LLMs) generan comportamiento emergente complejo cuando operan bajo roles psicológicos diferenciados e instrucciones que simulan motivaciones, historia personal y tendencias de personalidad. Las interacciones resultantes no están preprogramadas: emergen de la interacción entre perfiles, historia de la conversación y el propio proceso de inferencia del modelo.

### 1.2 La herramienta: AI Group Dynamics Laboratory

Para esta observación desarrollé una aplicación web específica denominada **AI Group Dynamics Laboratory**, construida con Laravel (PHP) y conectada a la API de Claude (Anthropic, modelo `claude-sonnet-4-6`). La aplicación organiza el debate en **rondas**, dentro de cada una de las cuales opera un bucle de seis pasos:

**Paso 1 — Consulta de urgencia (privada):**  
Antes de que nadie hable, cada agente es consultado individualmente: ¿cuánto deseas intervenir ahora mismo? Responden con una puntuación de urgencia del 1 al 100 y un razonamiento privado (no visible al resto del grupo). Esta puntuación refleja el estado interno del agente: si acaba de quedar satisfecho con lo dicho, baja su urgencia; si siente que algo importante no ha sido dicho, la sube.

**Paso 2 — Modificadores de fatiga y silencio:**  
Para evitar que el mismo agente monopolice la conversación, se aplican dos correctores automáticos:
- **Penalización por fatiga (−40 puntos):** quien acaba de hablar en la ronda anterior tiene su puntuación modificada penalizada significativamente.
- **Bonificación por silencio (+10 puntos):** quien lleva dos o más rondas sin intervenir acumula un extra que sube su probabilidad de ser seleccionado.

**Paso 3 — Selección del ponente:**  
El agente con la puntuación modificada más alta gana la palabra. Esto simula la dinámica natural de grupos en que quien tiene más necesidad de expresarse tiende a tomar la iniciativa, pero sin que nadie pueda acaparar indefinidamente el turno.

**Paso 4 — Generación del mensaje público:**  
El agente seleccionado genera su intervención pública, que es visible para todos los demás en rondas posteriores. El mensaje está constreñido a ser conciso (3–6 frases) y a avanzar el debate: reforzar una posición, responder a un punto concreto o formular una nueva propuesta.

**Paso 5 — Registro:**  
Toda la información queda almacenada en base de datos: puntuaciones brutas, penalizaciones aplicadas, razonamiento privado de cada agente, y el mensaje público. Esto permite un análisis post-hoc completo de la dinámica interna.

**Paso 6 — Verificación de terminación:**  
La simulación termina si (a) todas las puntuaciones modificadas caen por debajo de 20 durante dos rondas consecutivas —señal de que el grupo ha alcanzado saturación—, (b) el Abogado del Diablo detecta y declara un punto muerto irresoluble, o (c) se alcanza el número máximo de rondas configurado.

### 1.3 Los agentes: perfiles y roles psicológicos

El grupo se compone de cinco agentes, cada uno con un **prompt de sistema** que define su rol, objetivos, historia, estilo de comunicación y tendencias de comportamiento. Los roles fueron diseñados para cubrir el espectro de arquetipos habituales en grupos de toma de decisiones:

| Agente | Rol | Perfil psicológico |
|--------|-----|--------------------|
| **Elena** | Líder directivo | Orientada a resultados, busca cerrar acuerdos. Tiende a simplificar la complejidad para impulsar la acción. |
| **Marco** | Conservador | Prioriza la prudencia fiscal y el precedente histórico. Desconfía de propuestas con ROI incierto o deuda. |
| **Sofia** | Arriesgada | Alta tolerancia al riesgo, orientada al crecimiento. Acepta deuda si el retorno esperado lo justifica. |
| **Dr. Ramos** | Experto técnico | Ancla el debate en datos verificables, costes de ciclo de vida y requisitos legales. Neutraliza argumentos especulativos. |
| **Lena** | Abogado del diablo | Evita el pensamiento grupal cuestionando activamente cualquier consenso emergente, independientemente de la dirección. |

Todos los prompts de sistema están escritos en inglés (para aprovechar el entrenamiento del modelo), pero la conversación se desarrolló en **español**, tal como se configuró al iniciar la sesión.

### 1.4 El escenario de decisión

- **Fecha de la simulación:** 18 de mayo de 2026  
- **Duración:** 20 rondas (aproximadamente 40–50 minutos de debate equivalente)  
- **Lugar:** Simulación digital (servidor local)  
- **Formato:** Debate textual en cadena, asíncrono por rondas  
- **Número de participantes:** 5 agentes  
- **Tema de decisión:** *Distribución de un presupuesto comunitario de €50.000*

La decisión planteada al grupo fue única y deliberadamente abierta: **¿cómo distribuir €50.000 de presupuesto de una comunidad de vecinos?** No se ofrecieron alternativas predefinidas; los agentes debían generar sus propias propuestas desde sus perfiles. Las tres propuestas que emergieron de forma espontánea fueron:

1. **Seguridad** (Elena): cámaras de vigilancia e iluminación mejorada.  
2. **Jardín comunitario** (Marco): área verde de bajo coste y cero deuda.  
3. **Parque de nueva generación** (Sofia): infraestructura de ocio moderna, financiada parcialmente con un préstamo de €25.000.

---

## 2. Descripción del desarrollo de la conversación

La conversación siguió una trayectoria claramente estructurada que se puede dividir en tres fases:

### Fase 1 — Exposición de posiciones (rondas 1–5)

Cada agente presentó su propuesta con argumentos sólidos y posiciones bien definidas. Elena abrió el debate proponiendo €35.000 para seguridad ("sin seguridad, todo lo demás pierde valor"). Marco contrapropuso el jardín de €8.000 cuestionando el coste total de propiedad (TCO) de las cámaras a 10 años. Sofia presentó la propuesta más arriesgada: el parque de €75.000 financiado con préstamo, argumentando revalorización inmobiliaria del 8–12%. Dr. Ramos solicitó datos legales y técnicos antes de comprometer fondos. En la ronda 5, Elena ya había reducido su petición de €35.000 a €20.000, primera señal de desplazamiento desde su posición inicial.

### Fase 2 — Cuestionamiento y negociación (rondas 6–14)

Lena y Marco pusieron en cuestión la base empírica de la propuesta de seguridad: ¿existen incidentes documentados? Esta pregunta reestructuró el debate. Dr. Ramos añadió requisitos técnicos concretos: TCO, consulta estatutaria, umbral de votación para deuda. Sofia ajustó su postura: ya no pedía aprobación inmediata del parque, sino que se lanzase en paralelo un proceso de análisis (presupuestos vinculantes + consulta legal). Elena, en la ronda 10, propuso por primera vez un paquete integrado: €20.000 seguridad + €8.000 jardín + reservas, todo dentro del presupuesto, sin deuda. En la ronda 11, Lena propuso el proceso que finalmente el grupo adoptó: aprobar el jardín hoy, y condicionar la seguridad a la entrega de un registro de incidentes verificable en 48 horas.

### Fase 3 — Convergencia y formalización (rondas 15–20)

El grupo convergió hacia un acuerdo procesal. Dr. Ramos formalizó las condiciones en un acta imaginaria (ronda 15). Lena exigió —y obtuvo— un compromiso explícito de voto equitativo para el parque si se cumplían los requisitos (ronda 16). Sofia articuló ese compromiso en términos precisos para que figurase en el acta (ronda 17). Marco confirmó que aceptaría votar el parque si el TCO a 10 años era presentado (ronda 18). Elena aceleró el cierre (ronda 19). Dr. Ramos formalizó los tres compromisos vinculantes en la última ronda (20):

> *"Bien, antes de que aprobemos el jardín, necesito que tres compromisos queden redactados con precisión en el acta —no como intenciones, sino como condiciones vinculantes."*

---

## 3. Proceso experimentado por el grupo: Normalización (Sherif)

### 3.1 Identificación del proceso

El grupo experimentó **normalización**, el proceso descrito por Sherif (1936) por el cual, en ausencia de una respuesta objetivamente correcta, los miembros de un grupo con posiciones inicialmente divergentes convergen hacia una norma colectiva a través de la influencia mutua recíproca.

### 3.2 Argumentación

**Condición necesaria de Sherif: ausencia de respuesta objetivamente correcta**  
La distribución de un presupuesto comunitario no tiene una respuesta técnicamente óptima y única. A diferencia de los experimentos de Asch (donde existía una respuesta correcta a la que los sujetos sucumbían por presión normativa), aquí cada propuesta era razonablemente defendible. Esta ambigüedad es exactamente el caldo de cultivo que Sherif identifica para la normalización.

**Posiciones iniciales divergentes, no polarizadas**  
Al comienzo del debate, los cinco agentes partían de posiciones claramente distintas:

- Elena: €35.000 seguridad (70% del presupuesto)  
- Marco: €8.000 jardín + reserva máxima (gasto mínimo)  
- Sofia: €75.000 parque (requería deuda)  
- Dr. Ramos: sin propuesta propia, pero exigiendo datos antes de votar nada  
- Lena: sin propuesta propia, cuestionando la narrativa dominante

Estas diferencias iniciales no constituyen polarización: son posicionamientos iniciales naturales, previos al debate. Como señala el marco teórico del curso, la polarización es un fenómeno que surge *después* de la discusión, no antes.

**Concesiones mutuas progresivas hacia una norma colectiva**  
A lo largo de las 20 rondas, cada agente cedió terreno y absorbió argumentos del resto, exactamente como predice el modelo de Sherif:

| Agente | Posición inicial | Posición final | Concesión realizada |
|--------|-----------------|----------------|---------------------|
| Elena | €35.000 seguridad, sin condiciones | €20.000 seguridad, condicionada a datos + TCO | Redujo su petición un 43%; aceptó el requisito de evidencia |
| Marco | €8.000 jardín, nada más | €8.000 jardín ✓ + acepta votar seguridad con datos | Reconoció que la seguridad podría ser legítima si los datos la avalan |
| Sofia | €75.000 parque + préstamo | Acepta aprobar jardín hoy; obtiene compromiso de voto equitativo futuro | Abandonó la pretensión de aprobación inmediata |
| Dr. Ramos | Ningún gasto sin datos | Apoya el jardín incondicionalmente + formaliza condiciones para el resto | Dejó de bloquear y pasó a facilitar el acuerdo |
| Lena | Cuestiona todo el debate | Propone y defiende el proceso de consenso procesal | Dejó de desafiar para convertirse en arquitecta del acuerdo |

El consenso final —jardín aprobado hoy + seguridad condicionada a datos + parque en tabla con voto formal garantizado— **no era la posición inicial de ningún agente**. Esta es la evidencia más clara de normalización: la norma grupal emergió del proceso de influencia mutua, no de la imposición de la posición de un individuo sobre los demás.

**Citas ilustrativas del proceso de convergencia**

Elena, reconociendo el argumento de Lena y Marco en ronda 14:
> *"Bien. Estamos llegando a un consenso real y no quiero perderlo. Acepto el proceso de Lena y Marco: aprobamos hoy los €8.000 del jardín, yo entrego el registro de incidentes en 48 horas, y el comité lanza en paralelo la consulta estatutaria que pide Sofía — todo al mismo tiempo, sin excusas."*

Marco, cediendo en ronda 18 respecto a la posibilidad de votar el parque:
> *"[...] el acta puede incluir ese compromiso procesal sin problema, y no me opongo a que se vote con datos reales."*

Sofia, en ronda 17, articulando el compromiso que necesita para aceptar el proceso:
> *"No os pido que me digáis hoy que sí al parque — os pido que me digáis que no le tenéis miedo a votar con datos reales en la mano."*

Lena, pasando del cuestionamiento a la propuesta constructiva en ronda 11:
> *"Propongo un pequeño ajuste: aprobemos hoy los €8.000 del jardín —que nadie cuestiona y no requiere más datos— y comprometamos formalmente a Elena a presentar el registro de incidentes en 48 horas."*

**Por qué no fue polarización**  
La polarización habría implicado que, tras el debate, cada agente acentuase su posición inicial en lugar de ceder. Lo que ocurrió fue lo contrario: Elena redujo su demanda, Marco abrió la puerta a la seguridad, Sofia renunció a la aprobación inmediata. El grupo **sí llegó a una decisión**, lo que, según el marco teórico del curso, es incompatible con una polarización real (los grupos polarizados difícilmente toman decisiones sin imposición externa).

**Por qué no fue desplazamiento al riesgo**  
El desplazamiento al riesgo (Stoner, 1961) implica que el grupo toma una decisión más arriesgada que la media de las posiciones individuales. Aquí ocurrió lo contrario: la opción más arriesgada (préstamo de €25.000 para el parque) fue progresivamente marginada. Si acaso, el grupo experimentó un **desplazamiento hacia la cautela**, variante del mismo fenómeno pero en sentido inverso, que el propio Stoner documentó y que en este caso se explica por la naturaleza del tema (responsabilidad con fondos públicos) y por el peso del agente técnico (Dr. Ramos) como ancla de conservadurismo informado. Este desplazamiento conservador no es un proceso separado, sino una característica de *la dirección* hacia la que el grupo se normalizó.

### 3.3 El papel de los roles en el proceso de normalización

La dinámica del grupo ilustra cómo distintos roles actúan como mecanismos de la normalización:

- **El experto técnico (Dr. Ramos)** introdujo criterios de racionalidad que todos los demás acabaron adoptando como estándar común (TCO, requisitos legales, documentación). Su función fue la de ancla epistémica: al definir qué se necesitaba para "tener razón", estructuró el terreno sobre el que los demás convergieron.

- **El abogado del diablo (Lena)** evitó la normalización prematura al cuestionar continuamente el consenso emergente. Sin embargo, en las rondas finales actuó como facilitadora del acuerdo al proponer el proceso procesal que todos aceptaron. Esto ilustra que el abogado del diablo no impide la normalización, sino que la ralentiza lo suficiente para que sea genuina y no el resultado de la presión del líder.

- **El líder (Elena)** ejerció influencia directiva, pero su posición se erosionó cuando Lena y Marco cuestionaron su premisa empírica (¿existen incidentes documentados?). La normalización obligó a Elena a ceder en sus condiciones incluso desde su posición de liderazgo.

---

## 4. Decisión final adoptada por el grupo

El grupo tomó la siguiente decisión al final de la ronda 20, que quedó formalizada como tres compromisos vinculantes:

1. **Aprobación inmediata:** €8.000 para el jardín comunitario, sin condiciones adicionales.

2. **Aprobación condicionada (seguridad):** la partida de €20.000 para vigilancia e iluminación queda supeditada a que Elena entregue en 48 horas un registro de incidentes verificable (con fecha, tipo y fuente documental). Si el registro es suficiente, la aprobación se realiza en votación exprés. Si es insuficiente, el asunto requiere nueva deliberación.

3. **Proceso formal para el parque:** la propuesta de Sofia se somete a consulta estatutaria (umbral legal para contraer deuda) y solicitud de presupuestos vinculantes con TCO a 10 años, ambas en un plazo máximo de 10 días. Si los requisitos legales y presupuestarios se cumplen, la propuesta se vota formalmente en igualdad de condiciones con cualquier otra partida pendiente.

La reserva mínima de €10.000 fue condición innegociable de Marco, aceptada implícitamente por todo el grupo.

---

## 5. Valoración personal del ejercicio

Este ejercicio ha sido, de lejos, el más revelador de los cuatro. Observar el debate durante 20 rondas —con acceso completo a los razonamientos privados de cada agente, sus puntuaciones de urgencia y cómo evolucionaban— permitió ver la normalización en tiempo real y no solo como un resultado final.

Lo que más me sorprendió fue la función del **abogado del diablo**. Lena no impidió que el grupo convergiera; de hecho, acabó siendo la arquitecta del proceso de consenso. Pero gracias a su cuestionamiento sistemático (rondas 6–12), el grupo no convergió de forma prematura hacia la propuesta de Elena simplemente por el efecto de liderazgo. La norma emergió más tarde, pero con más legitimidad: todos habían hecho concesiones reales y todos podían reconocer algo suyo en el acuerdo final.

También fue llamativo cómo el **experto técnico (Dr. Ramos)** actuó como un mecanismo de normalización involuntario: al introducir criterios técnicos compartidos (TCO, consulta estatutaria, registro de incidentes), definió el terreno común sobre el que el resto del grupo podía ponerse de acuerdo. Sin esos criterios, la discusión habría seguido siendo un enfrentamiento entre preferencias; con ellos, pasó a ser una negociación sobre hechos verificables, lo que hizo posible la convergencia.

Por último, la persistencia de Sofia (Risk-Taker) ilustra que la normalización no implica que la posición más débil desaparezca del todo. Sofia no consiguió aprobar su propuesta, pero consiguió que el grupo se comprometiese formalmente a darle una oportunidad equitativa en el futuro. Esto me parece un buen reflejo de cómo funciona la influencia en los grupos reales: la normalización no borra a las minorías, sino que las integra —en sus términos mínimos— en la norma colectiva.

---

*Informe generado a partir de los datos de la sesión de simulación #4, ejecutada el 18 de mayo de 2026. Los registros completos (mensajes públicos, razonamientos privados y puntuaciones de urgencia por ronda) están disponibles en la base de datos de la aplicación.*
