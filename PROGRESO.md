# Progreso

## Estado actual
Las 8 fases están integradas en `main` (PR #1 a #7): sistema completo, 56 pruebas en verde e informe en `docs/informe.md` y `docs/informe.docx`. Solo falta el video, que el estudiante graba al final, y la etiqueta `v1.0`.

**Entrega: 04/12/2026.**

## Al retomar (sesión cerrada el 30/11/2026)
- La copia local quedó en la rama `docs/enlace-video`, sin cambios pendientes y todo subido a GitHub. No hay PR abiertos; `main` tiene las 8 fases (PR #1 a #7).
- MySQL quedó apagado. Abrir Laragon y pulsar *Start All*; si no arranca, *Stop* y luego *Start All*.
- El enlace al video se pone **a mano** en `docs/informe.docx` (fila «Video» de la portada) y en `docs/informe.md`. El script que generó el Word era temporal y no está en el repositorio.

## Siguiente paso
1. Abrir `docs/informe.docx` en Word, aceptar «actualizar campos» (índice) y revisar figuras y tablas.
2. **Estudiante:** grabar el video siguiendo `docs/guion-video.md` (unos 18 min; grabar antes de las 18:00 por las citas de prueba), subirlo como «no listado» y comprobar que abre en una ventana de incógnito.
3. Poner el enlace en la portada (fila «Video») de `docs/informe.md` y de `docs/informe.docx` (y, si se quiere, las horas en la bitácora, sección 4.6).
4. Commit `docs: enlace al video`, PR de `docs/enlace-video`, integrarlo y crear la etiqueta: `git checkout main && git pull && git tag v1.0 && git push origin v1.0`.
5. Entregar al docente: enlace al repositorio (público), el Word y el enlace al video.

## Plan por fases
Cada fase de código se trabaja en su rama y se integra en `main` con pull request.

| Fase | Contenido | Rama | Estado |
|---|---|---|---|
| 1 | Análisis: RF, RNF, actores y reglas de negocio en `docs/informe.md` | `main` (docs) | Hecha |
| 2 | Proyecto Laravel base, conexión MySQL, login y roles | `feat/base-auth` | Hecha (PR #1) |
| 3 | Propietarios y mascotas (CRUD) | `feat/propietarios-mascotas` | Hecha (PR #2) |
| 4 | Historial clínico, tratamientos y recetas digitales | `feat/historial-clinico` | Hecha (PR #3) |
| 5 | Agenda de consultas y cirugías; el dueño solicita turnos | `feat/agenda` | Hecha (PR #4) |
| 6 | Recordatorios de vacunación y desparasitación (dentro del sistema) | `feat/recordatorios` | Hecha (PR #5) |
| 7 | Seeders, script SQL, pruebas (mínimo 12 casos) | `feat/pruebas` | Hecha (PR #6) |
| 8 | Diseño UML, evidencias e informe completo; pasar a Word; etiqueta `v1.0` | `docs/informe-final` | Hecha (PR #7); falta el video y `v1.0` |

## Decisiones
- 2026-11-30: rutina de sesión descrita en `CLAUDE.md`.
- 2026-11-30: tecnología **Laravel (PHP 8.3) + MySQL 8.4**, entorno local con **Laragon**; modelado de BD con MySQL Workbench.
- 2026-11-30: tipos de usuario: **administrador/recepcionista**, **veterinario** y **dueño de mascota**.
- 2026-11-30: los recordatorios se muestran solo dentro del sistema (enviar correos exigiría un servidor y queda fuera del alcance).
- 2026-11-30: el análisis y diseño se hacen desde cero (el estudiante no entregó los hitos 1 y 2).
- 2026-11-30: la documentación se escribe en Markdown y se convierte a Word al final.
- 2026-11-30: login escrito a mano y Bootstrap 5 por CDN, en vez de Laravel Breeze (Tailwind + npm). Motivo: menos código generado, todo explicable en el video y el proyecto corre sin compilar con Node. *(Decisión técnica para el Anexo F.)*
- 2026-11-30: RF-02 (registro del dueño) se mueve a la fase 3 porque necesita la tabla de propietarios.
- 2026-11-30: las pruebas automáticas (PHPUnit) usan SQLite en memoria; la aplicación usa MySQL.
- 2026-11-30: si un dueño se registra con un DNI que la recepción ya cargó sin cuenta, se liga esa ficha (y sus mascotas) a la nueva cuenta; si el DNI ya tiene cuenta, se rechaza.
- 2026-11-30: los propietarios y mascotas no se eliminan (RF-04/RF-05 solo piden registrar y editar); la BD impide borrar un propietario con mascotas.
- 2026-11-30: la consulta se registra con la fecha y hora del momento y a nombre del veterinario que inició sesión; si se mide el peso, también se actualiza en la ficha de la mascota.
- 2026-11-30: la receta tiene 5 filas de medicamentos y las vacías se ignoran (sin JavaScript). Para cumplir RN-08 no hay ruta para editar recetas; para corregir una se emite otra.
- 2026-11-30: el veterinario ve el historial de cualquier mascota; el administrador no ve el historial clínico (RN-07 y la matriz de permisos).
- 2026-11-30: zona horaria de la aplicación `America/Lima` (antes UTC), porque la agenda compara con la hora local.
- 2026-11-30: las citas se eligen en bloques de 30 minutos entre 08:00 y 19:30; una cirugía debe terminar a las 20:00 como máximo. Las citas pendientes también ocupan el horario, para que dos dueños no pidan la misma hora.
- 2026-11-30: el dueño solo solicita consultas; las cirugías las agenda la clínica.
- 2026-11-30: el veterinario ve en su agenda solo las citas confirmadas y atendidas; desde «Atender» registra la consulta y la cita pasa a «atendida» (RF-16).
- 2026-11-30: vacunas y desparasitaciones van en una sola tabla `vacunas` con un campo `tipo`. Se registran desde la consulta. Para RN-09, «dosis posterior del mismo tipo» se interpreta como mismo tipo y mismo producto (una antirrábica no reemplaza a una triple felina).
- 2026-11-30: la regla de recordatorios está en el modelo `Vacuna` (scope `recordatorios`) y la usan el panel del dueño, la lista del administrador y el historial.
- 2026-11-30: el script `database/clinica_veterinaria.sql` se genera con `mysqldump` después de `migrate:fresh --seed`; trae fechas fijas, por eso el README recomienda las migraciones y deja el script como alternativa. Si cambian las tablas o el seeder, hay que volver a generarlo.
- 2026-11-30: las tablas van dentro de `.table-responsive` para cumplir RNF-05 (pantallas de 360 px).
- 2026-11-30: el Word se genera desde `docs/informe.md` con un script de Node y la librería `docx` (no hay pandoc ni LibreOffice): portada, índice automático, un capítulo por página, tablas y figuras.
- 2026-11-30: no hubo hitos 1 y 2; en el informe, la evolución se muestra por fases y la bitácora es de una sola semana. Las horas las indica el estudiante (no se deducen de los commits, que se hicieron por bloques).
- 2026-11-30: diagramas UML en PlantUML (fuentes `.puml` en el repositorio). En el diagrama de clases solo se dibuja una flecha de herencia hacia `Model` y una nota indica que las demás clases también heredan, para que sea legible. Especificaciones detalladas: CU-13 Solicitar turno, CU-07 Registrar consulta y CU-10 Emitir receta. Secuencias: solicitar turno y registrar consulta.

## Datos para la portada
- Estudiante: David Cordova Alejandro
- Curso: Lenguaje de Programación 3
- Docente: Mg. Omar Sulca Correa
- Código de estudiante: 2018210142
- Enlace al video: pendiente

## Usuarios de prueba
Contraseña de todos: `password` (solo datos de prueba).
- Administrador: `admin@clinica.test`
- Veterinarios: `veterinario@clinica.test`, `lparedes@clinica.test`
- Dueño: `dueno@clinica.test` (María López, DNI 45678912, mascotas Firulais y Misha)
- Propietarios sin cuenta: Jorge Quispe (DNI 41236587) y Rosa Fernández (DNI 70125489); pueden crear su cuenta en `/registro` con su DNI.

## Cómo ejecutar
1. Iniciar Laragon (*Start All*) para tener MySQL.
   - Si Laragon está abierto pero MySQL no responde (en el administrador de tareas no hay `mysqld.exe`), pulsar *Stop* y luego *Start All*. Si Laragon no está abierto, MySQL también se puede iniciar con `C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysqld.exe --datadir=C:/laragon/data/mysql-8.4`.
   - `gh` (GitHub CLI) ya está autenticado: los PR se crean con `gh pr create`.
2. `php artisan migrate:fresh --seed` (crea las tablas y los datos de prueba en `clinica_veterinaria`).
   - Alternativa sin Laravel: `mysql -u root < database/clinica_veterinaria.sql`.
3. `php artisan serve` y abrir http://localhost:8000
4. Pruebas: `php artisan test`

## Bitácora
### 2026-11-30
- Creados `CLAUDE.md` (rutina de inicio y cierre de sesión) y `PROGRESO.md` (este archivo).
- Creado `README.md` con el enunciado del proyecto.
- Transcrito el PDF del hito final a `docs/LP3_Hito_Final.md` y resumidas sus reglas en `CLAUDE.md`.
- Definidas tecnología, tipos de usuario, alcance de recordatorios y plan por fases.
- Fase 1: análisis (requerimientos, actores y reglas de negocio) escrito en `docs/informe.md`.
- Fase 2: Laravel 13 instalado; login/logout, roles con middleware `rol`, paneles por rol, gestión del personal (RF-01, RF-03). 15 pruebas en verde; probado en navegador (validaciones en español, 403 para veterinario en /usuarios).
- PR #1 integrado en `main`; rama `feat/base-auth` borrada. Sesión cerrada con todo subido.
- Fase 3: tablas `propietarios` y `mascotas`; CRUD y búsqueda de propietarios, registro y edición de mascotas (admin); registro público del dueño; «Mis mascotas» del dueño con control RN-10; panel admin con totales. 26 pruebas en verde; probado en navegador (validaciones, registro que liga ficha existente, 403 en mascota ajena).
- PR #2 integrado en `main`.
- Fase 4: tablas `consultas`, `tratamientos`, `recetas` y `receta_medicamentos`. El veterinario busca pacientes, ve el historial ordenado por fecha, registra consultas y tratamientos y emite recetas imprimibles. El dueño ve el historial y las recetas de sus mascotas (RN-10). 36 pruebas en verde; probado en navegador (validación por fila en recetas, 403 en receta ajena y en /pacientes para el dueño).
- PR #3 integrado en `main`.
- Fase 5: tabla `citas` (y `cita_id` en consultas). Agenda del administrador con filtros, confirmar/rechazar/cancelar; el dueño solicita turnos y cancela según RN-06; agenda diaria del veterinario con «Atender». Reglas RN-03 a RN-06 en el modelo `Cita`. 49 pruebas en verde (13 nuevas); probado en navegador (cruce de horario, confirmación, cita atendida).
- PR #4 integrado en `main`.
- Fase 6: tabla `vacunas`. El veterinario registra vacunas y desparasitaciones desde la consulta; el historial muestra su estado (próximo, vencido, al día). Recordatorios en el panel del dueño (RF-18) y lista con filtros para el administrador (RF-19). 56 pruebas en verde (7 nuevas); probado en navegador.
- PR #5 integrado en `main`.
- Fase 7: script SQL `database/clinica_veterinaria.sql` (probado importándolo en una base temporal); instalación probada desde un clon nuevo de GitHub (`composer install`, `key:generate`, `migrate --seed`, 56 pruebas y servidor respondiendo); sección de instalación y usuarios en el README; tablas desplazables en pantallas de 360 px; `docs/casos-de-prueba.md` con 26 casos.
- Sesión cerrada: todo subido; PR #6 abierto; MySQL apagado.
- PR #6 integrado en `main`. Fase 8 iniciada en `docs/informe-final`: tabla de cambios (Anexo B) y capítulo 3 completo (casos de uso con 3 especificaciones, clases, 2 secuencias y modelo de datos, en `docs/diagramas/`).
- Capítulos 4 y 5 del informe: matriz de trazabilidad, 26 casos de prueba, 25 capturas (Figuras 6 a 30), historial de Git, 5 errores y 5 decisiones, bitácora, instalación, lecciones aprendidas y conclusiones. 56 pruebas en verde.
- Informe corregido: no hubo hitos 1 y 2; evolución por fases y bitácora de una semana.
- Word generado: `docs/informe.docx` (30 figuras, 21 tablas). PR #7 abierto.
- PR #7 integrado en `main`. El video queda para el final; la etiqueta `v1.0` se crea después de poner su enlace en el Word.
- Guion del video minuto a minuto en `docs/guion-video.md`.
- Sesión cerrada: todo subido en `docs/enlace-video`; MySQL apagado. Solo falta el video, su enlace y la etiqueta `v1.0`.
