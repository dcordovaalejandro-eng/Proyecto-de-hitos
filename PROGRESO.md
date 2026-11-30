# Progreso

## Estado actual
Fases 1 y 2 terminadas e integradas en `main` (PR #1): análisis, Laravel 13 + MySQL, login, roles, paneles por rol y gestión del personal. 15 pruebas en verde y verificado en el navegador. No hay ramas abiertas ni cambios sin subir.

**Entrega: 04/12/2026.**

## Siguiente paso
**Fase 3** en la rama `feat/propietarios-mascotas` (crearla desde `main`):
- Migraciones y modelos `Propietario` (DNI único de 8 dígitos, nombres, teléfono, dirección, `user_id` opcional) y `Mascota` (nombre, especie, raza, sexo, fecha de nacimiento, peso, color, `propietario_id`).
- RF-04: CRUD y búsqueda de propietarios (admin).
- RF-05: registrar y editar mascotas de un propietario (admin).
- RF-02: registro público del dueño (crea `User` rol dueño + `Propietario`).
- RF-06: el dueño ve sus mascotas en su panel (RN-10: solo las suyas).
- Seeder: dar ficha de propietario y mascotas a `dueno@clinica.test`; pruebas; probar en navegador; PR con `gh pr create` (título descriptivo); actualizar estados en `docs/informe.md`.

## Plan por fases
Cada fase de código se trabaja en su rama y se integra en `main` con pull request.

| Fase | Contenido | Rama | Estado |
|---|---|---|---|
| 1 | Análisis: RF, RNF, actores y reglas de negocio en `docs/informe.md` | `main` (docs) | Hecha |
| 2 | Proyecto Laravel base, conexión MySQL, login y roles | `feat/base-auth` | Hecha (PR #1) |
| 3 | Propietarios y mascotas (CRUD) | `feat/propietarios-mascotas` | Pendiente |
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
- Dueño: `dueno@clinica.test`

## Cómo ejecutar
1. Iniciar Laragon (*Start All*) para tener MySQL.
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
