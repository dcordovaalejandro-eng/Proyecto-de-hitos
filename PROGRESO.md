# Progreso

## Estado actual
Fases 1, 2 y 3 terminadas. La fase 3 (propietarios y mascotas) está en la rama `feat/propietarios-mascotas` con su PR abierto, pendiente de integrar en `main`. 26 pruebas en verde y verificado en el navegador.

**Entrega: 04/12/2026.**

## Siguiente paso
1. Integrar el PR de la fase 3 en `main` (desde GitHub) y hacer `git checkout main && git pull`.
2. **Fase 4** en la rama `feat/historial-clinico` (crearla desde `main`):
   - Migraciones y modelos `Consulta` (mascota, veterinario, fecha, motivo, peso, diagnóstico, observaciones), `Tratamiento` (consulta, descripción, dosis, fecha), `Receta` + `RecetaDetalle` (medicamento, dosis, frecuencia, duración; indicaciones).
   - RF-07/RF-09/RF-10: el veterinario registra consulta, tratamientos y receta (RN-07: solo el veterinario; RN-08: la receta no se edita).
   - RF-08: el veterinario busca una mascota y ve su historial ordenado por fecha; RF-10: vista imprimible de la receta.
   - RF-11: el dueño ve historial y recetas de sus mascotas (reutilizar `mis-mascotas/{mascota}`, RN-10).
   - Seeder con consultas de ejemplo, pruebas, navegador, PR y estados en `docs/informe.md`.

## Plan por fases
Cada fase de código se trabaja en su rama y se integra en `main` con pull request.

| Fase | Contenido | Rama | Estado |
|---|---|---|---|
| 1 | Análisis: RF, RNF, actores y reglas de negocio en `docs/informe.md` | `main` (docs) | Hecha |
| 2 | Proyecto Laravel base, conexión MySQL, login y roles | `feat/base-auth` | Hecha (PR #1) |
| 3 | Propietarios y mascotas (CRUD) | `feat/propietarios-mascotas` | Hecha (PR abierto) |
| 4 | Historial clínico, tratamientos y recetas digitales | `feat/historial-clinico` | Pendiente |
| 5 | Agenda de consultas y cirugías; el dueño solicita turnos | `feat/agenda` | Pendiente |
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
   - Si Laragon no está abierto, MySQL también se puede iniciar con `C:/laragon/bin/mysql/mysql-8.4.3-winx64/bin/mysqld.exe --datadir=C:/laragon/data/mysql-8.4`.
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
