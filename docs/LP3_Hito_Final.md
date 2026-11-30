# Proyecto · Hito final

**Proyecto completo, análisis y diseño reformulados, y video de presentación**

Docente: Mg. Omar Sulca Correa · Presentación: 02/12/2026

> Transcripción de `LP3_Hito Final.pdf`.

## 1. Objetivo del hito

Presentar el **proyecto terminado** y demostrar que lo entiendes: el sistema completo en GitHub, un documento Word con el **análisis (requerimientos) y el diseño (modelos UML) reformulados** para que describan el sistema que realmente construiste, y un **video de máximo 20 minutos** donde muestras las funcionalidades y explicas tu código. Junto con el código se exigen **evidencias de desarrollo** que respalden el proceso.

## 2. Qué debe presentar cada estudiante

| Entregable | Descripción |
|---|---|
| Enlace al repositorio de GitHub | Con el **proyecto completo**: todas las funcionalidades implementadas y funcionando. |
| Documento Word | Análisis (requerimientos) y diseño (modelos UML) **reformulados**, junto con las evidencias de desarrollo (secciones 4 y 5). |
| Enlace al video | Video de **máximo 20 minutos** con la demostración de las funcionalidades y la explicación del código desarrollado (sección 6). |

El repositorio debe ser accesible para el docente: tiene que estar en **público**. Entrega los tres elementos en el medio que indique el docente. **Toda la documentación se entrega en documentos Word (.docx); la información del `README.md` no se considerará en la evaluación.** Guarda una copia del Word en la carpeta `docs/` del repositorio.

## 3. Proyecto completo en el repositorio

Se considera **completo** cuando todas las funcionalidades del análisis reformulado están implementadas y funcionan:

- Cada funcionalidad se ejecuta desde la interfaz, usa datos reales (base de datos o servicio), valida los datos de entrada y muestra mensajes claros de error y de éxito.
- Cada tipo de usuario accede solo a lo que le corresponde; no se guardan contraseñas en texto plano ni credenciales reales en el repositorio.
- Organización por capas siguiendo el patrón **MVC**: acceso a datos en el modelo, lógica en el controlador y presentación en la vista.
- El script de la base de datos y los datos de prueba están incluidos y actualizados; el proyecto se ejecuta desde un clon nuevo.
- Código ordenado: nombres claros y coherentes, sin código duplicado ni bloques comentados sin uso, y comentarios breves en las funciones principales.
- Historial de Git ordenado: ramas de trabajo integradas en `main` mediante pull request y una **etiqueta de versión final** (por ejemplo, `v1.0`) sobre `main`.
- Si alguna funcionalidad no se implementó, debe declararse en el Word como «no implementada», con su motivo.

## 4. Documento Word: análisis y diseño reformulados

**Reformular** significa actualizar el análisis y el diseño que presentaste al inicio para que describan el **sistema final**: corrige errores, completa lo que faltaba y justifica cada cambio. El documento debe tener esta estructura:

| Capítulo | Contenido requerido |
|---|---|
| Portada y datos | Título del proyecto, nombre del estudiante, código, curso, docente, fecha y enlaces al repositorio y al video. |
| 1. Introducción | Descripción del sistema, objetivo, alcance, tipos de usuario y tecnologías utilizadas. |
| 2. Análisis reformulado | Requerimientos funcionales y no funcionales, actores, reglas de negocio y la tabla de cambios respecto al análisis inicial (sección 4.1). |
| 3. Diseño reformulado | Modelos UML y modelo de datos del sistema final (sección 4.2). |
| 4. Evidencias de desarrollo | Trazabilidad, pruebas, capturas, historial de Git, errores y decisiones, bitácora, instalación y lecciones aprendidas (sección 5). |
| 5. Conclusiones | Qué se logró, qué quedó pendiente y mejoras futuras. |

### 4.1 Análisis reformulado

- **Requerimientos funcionales:** tabla con identificador, descripción, prioridad, módulo y estado (implementado o no). Redactados de forma clara, verificable y numerados (Anexo A).
- **Requerimientos no funcionales:** al menos 5, de categorías distintas (usabilidad, seguridad, rendimiento, compatibilidad, mantenibilidad), cada uno medible o comprobable.
- **Actores y reglas de negocio:** tipos de usuario con sus permisos y las reglas que el sistema aplica.
- **Cambios respecto al análisis inicial:** tabla con cada requerimiento agregado, modificado o eliminado y el **motivo** (Anexo B).

### 4.2 Diseño reformulado: modelos UML

- **Casos de uso:** diagrama con los actores y casos de uso del sistema final, y la especificación de **al menos 3 casos de uso principales** (Anexo C).
- **Clases:** diagrama con las clases implementadas, atributos, métodos principales y relaciones (asociación con multiplicidad, herencia, etc.).
- **Secuencia:** al menos **2 diagramas** de funcionalidades principales, mostrando la interacción vista, controlador, modelo y base de datos.
- **Modelo de datos:** diagrama entidad-relación o relacional, con claves primarias y foráneas, igual al script de la base de datos.
- Los diagramas deben ser **coherentes con el código**: lo que se muestra existe en el proyecto y viceversa (mismos nombres de clases, métodos y tablas).
- Usa una herramienta de modelado (por ejemplo, draw.io, StarUML, PlantUML o Visual Paradigm), notación UML correcta, imágenes legibles y numeradas con título («Figura 1. …»).

## 5. Evidencias de desarrollo

Incluye en el capítulo 4 del Word las siguientes evidencias, además del código:

| Evidencia | Qué debe contener | Mínimo |
|---|---|---|
| Matriz de trazabilidad | Relaciona cada requerimiento con su caso de uso, las clases o archivos que lo implementan y la prueba que lo verifica (Anexo D). | Todos los requerimientos funcionales |
| Casos de prueba | Pasos, resultado esperado, resultado obtenido y estado, con captura de los más importantes (Anexo E). | 12 casos |
| Capturas del sistema | Una captura legible por funcionalidad, con título y descripción de una línea. | Una por funcionalidad |
| Historial de Git | Capturas y resumen: total de commits, ramas, pull requests, etiqueta final y la evolución por hito (Hito 1, Hito 2 y final). | — |
| Errores y decisiones | Errores encontrados con causa, solución y commit; y decisiones técnicas con la alternativa descartada y la razón (Anexo F). | 5 errores y 3 decisiones |
| Bitácora consolidada | Resumen por semana de lo realizado, el tiempo dedicado y las dificultades. | Todas las semanas del proyecto |
| Instalación y usuarios de prueba | Requisitos, pasos para crear la base de datos y ejecutar el proyecto, y las credenciales de prueba de cada tipo de usuario. | — |
| Lecciones aprendidas | Dificultades superadas, aprendizajes y mejoras futuras. | — |

El historial de Git debe mostrar commits **propios y distribuidos durante todo el proyecto**, con mensajes descriptivos en el formato `tipo: descripción` (`feat:`, `fix:`, `docs:`).

## 6. Video de presentación

El video muestra las **funcionalidades del proyecto** y la **explicación del código desarrollado**. Duración **máxima: 20 minutos**; si se excede, solo se evaluará hasta el minuto 20. Estructura recomendada:

| Tiempo | Parte | Qué debe mostrar |
|---|---|---|
| 1 min | Presentación | Tu nombre, el proyecto y su objetivo. |
| 8 a 10 min | Funcionalidades | Recorrido completo del sistema por cada tipo de usuario: las funcionalidades principales, las validaciones y los mensajes de error y de éxito. |
| 7 a 8 min | Explicación del código | Estructura MVC del proyecto y el recorrido en el código de al menos 2 funcionalidades (ruta, controlador, modelo, consulta a la BD y vista), con las validaciones y las medidas de seguridad. |
| 1 min | Cierre | Dificultades superadas, lo que quedó pendiente y conclusiones. |

- Explica el código **con tus propias palabras** y con la voz del estudiante: el docente puede hacer preguntas sobre lo que presentaste.
- La pantalla y el código deben verse con claridad (usa zoom en el editor y una resolución de al menos 720p).
- Muestra el sistema funcionando, no solo capturas ni diapositivas.
- Sube el video a un servicio en línea (por ejemplo, YouTube como «no listado», Google Drive o OneDrive) y comprueba que el enlace se abre **sin pedir permisos**, en una ventana de incógnito.
- Escribe el enlace en el Word y en el cuadro de datos de la primera página.

## Anexo A. Requerimientos (plantilla)

Las filas de ejemplo son solo ilustrativas.

| ID | Requerimiento funcional | Prioridad | Módulo | Estado |
|---|---|---|---|---|
| RF-01 | El cliente puede registrar un pedido | Alta | Pedidos | Implementado |

| ID | Categoría | Requerimiento no funcional (medible) |
|---|---|---|
| RNF-01 | Seguridad | Las contraseñas se almacenan cifradas. |

## Anexo B. Cambios respecto al análisis inicial (plantilla)

| ID | Requerimiento | Cambio | Motivo |
|---|---|---|---|
| RF-07 | Reporte de ventas | Eliminado | Se priorizó el módulo de pedidos por falta de tiempo. |

## Anexo C. Especificación de caso de uso (plantilla)

Repite esta tabla para al menos 3 casos de uso principales.

| Campo | Descripción |
|---|---|
| Nombre | |
| Actor | |
| Precondiciones | |
| Flujo principal | |
| Flujos alternativos | |
| Postcondiciones | |

## Anexo D. Matriz de trazabilidad (plantilla)

| Requerimiento | Caso de uso | Clases o archivos que lo implementan | Prueba que lo verifica |
|---|---|---|---|
| RF-01 | Registrar pedido | | CP-01, CP-02 |

## Anexo E. Casos de prueba (plantilla)

Mínimo 12 casos. La fila de ejemplo es solo ilustrativa.

| N.º | Caso de prueba | Pasos | Esperado / obtenido | Estado |
|---|---|---|---|---|
| CP-01 | Registrar con campo vacío | Dejar el nombre vacío y enviar | Muestra error de validación / | Aprobado |

## Anexo F. Errores corregidos y decisiones técnicas (plantilla)

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |
| 3 | | | | |

| N.º | Decisión técnica | Alternativa descartada | Razón |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Anexo G. Guion del video (plantilla)

| Minuto | Parte | Qué mostraré o explicaré |
|---|---|---|
| 0:00 | Presentación | |
| | Funcionalidad 1 | |
| | Funcionalidad 2 | |
| | Explicación del código | |
| | Cierre | |
