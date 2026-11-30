# Proyecto de hitos: Sistema de Gestión de Clínica Veterinaria

Repositorio: https://github.com/dcordovaalejandro-eng/Proyecto-de-hitos

El enunciado completo del proyecto está en `README.md`.
Los requisitos de entrega del hito final (curso LP3, presentación 02/12/2026) están en `docs/LP3_Hito_Final.md`.

## Tecnología
- Laravel (PHP 8.3) + MySQL 8.4, ejecutados con Laragon (`C:\laragon`). Composer y Node disponibles.
- Usuarios: administrador/recepcionista, veterinario y dueño de mascota.

## Reglas del curso que afectan al código
- Patrón **MVC**: acceso a datos en el modelo, lógica en el controlador, presentación en la vista.
- Cada tipo de usuario accede solo a lo suyo; contraseñas cifradas, sin credenciales reales en el repo.
- Script de base de datos y datos de prueba incluidos; el proyecto debe correr desde un clon nuevo.
- Validación de entradas y mensajes claros de error y de éxito en cada funcionalidad.
- Git: trabajar en ramas e integrarlas en `main` por pull request; commits con formato `tipo: descripción` (`feat:`, `fix:`, `docs:`); etiqueta final `v1.0` sobre `main`.
- La documentación evaluada va en Word (`.docx`) con copia en `docs/`; el README no se evalúa.

## Trabajo entre sesiones

El trabajo se hace en varias sesiones que se cierran y se vuelven a abrir. Para no perder el hilo:

**Al empezar una sesión**
1. Leer `PROGRESO.md` (estado actual, último paso hecho, siguiente paso).
2. Revisar `git status` y `git log --oneline -10` para ver cambios sin guardar o recientes.
3. Retomar desde "Siguiente paso" de `PROGRESO.md`, salvo que el usuario pida otra cosa.

**Al terminar una sesión (o al cerrar un bloque de trabajo)**
1. Actualizar `PROGRESO.md`: qué se hizo, en qué estado quedó, decisiones tomadas y siguiente paso concreto.
2. Proponer un commit con los cambios (y push si el usuario lo pide), para que nada quede solo en local.

## Convenciones
- Idioma: español.
- Commits: sin línea `Co-Authored-By` ni ninguna mención a Claude; el autor es solo el estudiante. Formato `tipo: descripción`.
- Código bien estructurado y con comentarios simples y claros (qué hace cada clase y función principal), pensados para que el estudiante pueda explicarlo en el video.
- Documentación: se escribe en Markdown dentro de `docs/` y al final se convierte a Word (`.docx`). No generar el Word hasta el final, para ahorrar tokens.
