# Progreso

## Estado actual
Fases 1 a 5 terminadas. Las fases 1 a 4 están en `main` (PR #1, #2 y #3). La fase 5 (agenda) está en la rama `feat/agenda` con su PR abierto, pendiente de integrar. 49 pruebas en verde y verificado en el navegador.

**Entrega: 04/12/2026.**

## Siguiente paso
1. Integrar el PR de la fase 5 en `main` y hacer `git checkout main && git pull`.
2. **Fase 6** en la rama `feat/recordatorios` (crearla desde `main`):
   - Migración y modelo `Vacunacion` (mascota, veterinario, consulta opcional, tipo vacuna/desparasitación, producto, fecha de aplicación, fecha de la próxima dosis).
   - RF-17: el veterinario registra vacunas y desparasitaciones (desde la consulta o el historial del paciente); aparecen en el historial (RF-08/RF-11).
   - RN-09: recordatorio «próximo» si faltan 30 días o menos para la próxima dosis; «vencido» si ya pasó y no hay una dosis posterior del mismo tipo (y producto).
   - RF-18: el dueño ve en su panel los recordatorios de sus mascotas; RF-19: el administrador ve la lista de todos los pacientes.
   - Seeder con vacunas próximas y vencidas, pruebas, navegador, PR y estados en `docs/informe.md`.

## Plan por fases
Cada fase de código se trabaja en su rama y se integra en `main` con pull request.

| Fase | Contenido | Rama | Estado |
|---|---|---|---|
| 1 | Análisis: RF, RNF, actores y reglas de negocio en `docs/informe.md` | `main` (docs) | Hecha |
| 2 | Proyecto Laravel base, conexión MySQL, login y roles | `feat/base-auth` | Hecha (PR #1) |
| 3 | Propietarios y mascotas (CRUD) | `feat/propietarios-mascotas` | Hecha (PR #2) |
| 4 | Historial clínico, tratamientos y recetas digitales | `feat/historial-clinico` | Hecha (PR #3) |
| 5 | Agenda de consultas y cirugías; el dueño solicita turnos | `feat/agenda` | Hecha (PR abierto) |
| 6 | Recordatorios de vacunación y desparasitación (dentro del sistema) | `feat/recordatorios` | Pendiente |
| 7 | Seeders, script SQL, pruebas (mínimo 12 casos) | `feat/pruebas` | Pendiente |
| 8 | Diseño UML, evidencias e informe completo; pasar a Word; etiqueta `v1.0` | `docs/informe-final` | Pendiente |

## Decisiones
- 2026-11-30: rutina de sesión descrita en `CLAUDE.md`.
- 2026-11-30: tecnología **Laravel (PHP 8.3) + MySQL 8.4**, entorno local con **Laragon**; modelado de BD con MySQL Workbench.
- 2026-11-30: tipos de usuario: **administrador/recepcionista**, **veterinario** y **dueño de mascota**.
- 2026-11-30: los recordatorios se muestran solo dentro del sistema (enviar correos exigiría un servidor y queda fuera del alcance).
- 2026-11-30: el análisis y diseño se rehacen desde cero (no se reutilizan los de hitos anteriores).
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
