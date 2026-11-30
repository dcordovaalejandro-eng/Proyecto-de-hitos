# Progreso

## Estado actual
Análisis escrito en `docs/informe.md` (20 RF, 7 RNF, actores, 10 reglas de negocio), pendiente de revisión del usuario. Aún no hay código.

**Entrega: 04/12/2026.**

## Siguiente paso
Revisar el análisis con el usuario; luego Fase 2 (proyecto Laravel base, login y roles) en la rama `feat/base-auth`.

## Plan por fases
Cada fase de código se trabaja en su rama y se integra en `main` con pull request.

| Fase | Contenido | Rama | Estado |
|---|---|---|---|
| 1 | Análisis: RF, RNF, actores y reglas de negocio en `docs/informe.md` | `main` (docs) | Hecha (en revisión) |
| 2 | Proyecto Laravel base, conexión MySQL, login y roles | `feat/base-auth` | Pendiente |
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

## Datos para la portada
- Estudiante: David Cordova Alejandro
- Curso: Lenguaje de Programación 3
- Docente: Mg. Omar Sulca Correa
- Código de estudiante: 2018210142
- Enlace al video: pendiente

## Bitácora
### 2026-11-30
- Creados `CLAUDE.md` (rutina de inicio y cierre de sesión) y `PROGRESO.md` (este archivo).
- Creado `README.md` con el enunciado del proyecto.
- Transcrito el PDF del hito final a `docs/LP3_Hito_Final.md` y resumidas sus reglas en `CLAUDE.md`.
- Definidas tecnología, tipos de usuario, alcance de recordatorios y plan por fases.
- Fase 1: análisis (requerimientos, actores y reglas de negocio) escrito en `docs/informe.md`.
