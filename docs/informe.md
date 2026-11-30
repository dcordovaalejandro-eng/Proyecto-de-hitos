# Sistema de Gestión de Clínica Veterinaria

## Portada y datos

| Campo | Dato |
|---|---|
| Proyecto | Sistema de Gestión de Clínica Veterinaria |
| Estudiante | David Cordova Alejandro |
| Código | 2018210142 |
| Curso | Lenguaje de Programación 3 |
| Docente | Mg. Omar Sulca Correa |
| Fecha | 04/12/2026 |
| Repositorio | https://github.com/dcordovaalejandro-eng/Proyecto-de-hitos |
| Video | *(pendiente)* |

---

## 1. Introducción

### 1.1 Descripción del sistema
Aplicación web para una clínica veterinaria que centraliza la información de propietarios, mascotas, historiales clínicos, citas, tratamientos, recetas y vacunas. Evita que la información se pierda o no esté disponible en el momento de la atención.

### 1.2 Objetivo
Permitir que la clínica registre y consulte en un solo lugar la información clínica de cada paciente y organice su agenda, y que los dueños soliciten turnos y vean los recordatorios de vacunación y desparasitación de sus mascotas.

### 1.3 Alcance
Incluye:
- Registro de propietarios y mascotas.
- Historial clínico: consultas, tratamientos administrados, recetas digitales, vacunas y desparasitaciones.
- Agenda de consultas y cirugías, con solicitud de turnos por parte del dueño.
- Recordatorios de vacunación y desparasitación visibles dentro del sistema.
- Control de acceso por tipo de usuario.

No incluye:
- Envío de recordatorios por correo o SMS (requeriría un servidor de correo en producción).
- Facturación, pagos e inventario de farmacia.

### 1.4 Tipos de usuario
- **Administrador/recepcionista:** gestiona el personal, los propietarios, las mascotas y la agenda.
- **Veterinario:** atiende las citas y registra la información clínica.
- **Dueño de mascota:** consulta la información de sus mascotas y solicita turnos.

### 1.5 Tecnologías utilizadas
| Tecnología | Uso |
|---|---|
| PHP 8.3 + Laravel | Framework web con patrón MVC |
| MySQL 8.4 | Base de datos |
| MySQL Workbench | Modelado de la base de datos |
| Blade + Bootstrap 5 | Vistas e interfaz |
| Laragon | Entorno de desarrollo local |
| Git y GitHub | Control de versiones |

---

## 2. Análisis reformulado

### 2.1 Requerimientos funcionales

| ID | Requerimiento funcional | Prioridad | Módulo | Estado |
|---|---|---|---|---|
| RF-01 | Cualquier usuario puede iniciar y cerrar sesión con su correo y contraseña. | Alta | Acceso | Implementado |
| RF-02 | Un dueño puede crear su propia cuenta; al registrarse se crea también su ficha de propietario. | Media | Acceso | Implementado |
| RF-03 | El administrador puede crear, editar y desactivar cuentas del personal (administradores y veterinarios). | Media | Acceso | Implementado |
| RF-04 | El administrador puede registrar, editar, buscar (por DNI o nombre) y listar propietarios. | Alta | Propietarios y mascotas | Implementado |
| RF-05 | El administrador puede registrar y editar mascotas asociadas a un propietario (nombre, especie, raza, sexo, fecha de nacimiento, peso y color). | Alta | Propietarios y mascotas | Implementado |
| RF-06 | El dueño puede ver la lista de sus mascotas y los datos de cada una. | Alta | Propietarios y mascotas | Implementado |
| RF-07 | El veterinario puede registrar una consulta de una mascota con motivo, peso, diagnóstico y observaciones. | Alta | Historial clínico | Implementado |
| RF-08 | El veterinario puede consultar el historial clínico completo de una mascota (consultas, tratamientos, recetas y vacunas) ordenado por fecha. | Alta | Historial clínico | Implementado |
| RF-09 | El veterinario puede registrar los tratamientos administrados en una consulta (descripción, dosis y fecha). | Alta | Historial clínico | Implementado |
| RF-10 | El veterinario puede emitir una receta digital asociada a una consulta, con uno o más medicamentos (dosis, frecuencia, duración) e indicaciones; la receta se puede ver e imprimir. | Alta | Historial clínico | Implementado |
| RF-11 | El dueño puede ver el historial clínico y las recetas de sus mascotas. | Media | Historial clínico | Implementado |
| RF-12 | El administrador puede agendar una cita (consulta o cirugía) indicando mascota, veterinario, fecha, hora y motivo. | Alta | Agenda | Implementado |
| RF-13 | El dueño puede solicitar un turno para una de sus mascotas; la solicitud queda en estado «pendiente». | Alta | Agenda | Implementado |
| RF-14 | El administrador puede confirmar o rechazar las solicitudes de turno, y cancelar citas. | Alta | Agenda | Implementado |
| RF-15 | El veterinario puede ver su agenda filtrada por día. | Alta | Agenda | Implementado |
| RF-16 | Al registrar la consulta de una cita confirmada, la cita pasa a estado «atendida». | Media | Agenda | Implementado |
| RF-17 | El veterinario puede registrar vacunas y desparasitaciones aplicadas, con la fecha de la próxima dosis. | Alta | Vacunas y recordatorios | Implementado |
| RF-18 | El dueño ve en su panel los recordatorios de vacunas y desparasitaciones próximas y vencidas de sus mascotas. | Alta | Vacunas y recordatorios | Implementado |
| RF-19 | El administrador puede ver la lista de recordatorios próximos y vencidos de todos los pacientes. | Media | Vacunas y recordatorios | Implementado |
| RF-20 | Cada tipo de usuario ve, al iniciar sesión, un panel de inicio con el resumen que le corresponde. | Baja | Panel | Implementado |

### 2.2 Requerimientos no funcionales

| ID | Categoría | Requerimiento no funcional (medible) |
|---|---|---|
| RNF-01 | Seguridad | Las contraseñas se almacenan cifradas con bcrypt; ninguna contraseña aparece en texto plano en la base de datos ni en el repositorio. |
| RNF-02 | Seguridad | Cada ruta verifica el rol del usuario: un usuario que intenta abrir una página que no le corresponde recibe un error 403. Todos los formularios llevan protección CSRF. |
| RNF-03 | Usabilidad | Todos los formularios validan los datos y muestran los mensajes de error en español junto al campo afectado; cada operación exitosa muestra un mensaje de confirmación. |
| RNF-04 | Rendimiento | Los listados se paginan de 10 en 10 registros y cargan en menos de 2 segundos con 1000 registros en la tabla. |
| RNF-05 | Compatibilidad | La aplicación funciona en las versiones actuales de Chrome, Edge y Firefox, y se adapta a pantallas desde 360 px de ancho. |
| RNF-06 | Mantenibilidad | El código sigue el patrón MVC de Laravel (modelos, controladores y vistas separados), con comentarios breves en las clases y funciones principales. |
| RNF-07 | Portabilidad | El proyecto se instala desde un clon nuevo con `composer install`, `php artisan migrate --seed` y la configuración del archivo `.env`, sin pasos manuales en la base de datos. |

### 2.3 Actores y permisos

| Actor | Permisos |
|---|---|
| Administrador/recepcionista | Gestiona cuentas del personal; registra y edita propietarios y mascotas; agenda, confirma, rechaza y cancela citas; ve los recordatorios de todos los pacientes. No registra información clínica. |
| Veterinario | Ve su agenda; consulta el historial completo de cualquier mascota; registra consultas, tratamientos, recetas, vacunas y desparasitaciones. |
| Dueño de mascota | Se registra en el sistema; ve solo sus mascotas, su historial y sus recetas; solicita y cancela turnos; ve los recordatorios de sus mascotas. |

### 2.4 Reglas de negocio

| ID | Regla |
|---|---|
| RN-01 | Toda mascota pertenece a un único propietario. |
| RN-02 | El DNI del propietario (8 dígitos) y el correo de cada usuario son únicos. |
| RN-03 | Las citas solo se agendan en fechas futuras y dentro del horario de atención: lunes a sábado de 08:00 a 20:00. |
| RN-04 | Una consulta dura 30 minutos y una cirugía 2 horas; un veterinario no puede tener dos citas que se superpongan. |
| RN-05 | Una cita pasa por los estados: pendiente → confirmada → atendida, o bien rechazada / cancelada. Las citas que agenda el administrador nacen confirmadas; las que solicita el dueño nacen pendientes. |
| RN-06 | El dueño solo puede cancelar una cita pendiente, o una confirmada con al menos 24 horas de anticipación. |
| RN-07 | Solo el veterinario registra información clínica (consultas, tratamientos, recetas, vacunas y desparasitaciones). |
| RN-08 | Una receta emitida no se modifica; si hay un error se emite una nueva. |
| RN-09 | Un recordatorio es «próximo» cuando faltan 30 días o menos para la fecha de la próxima dosis, y «vencido» cuando esa fecha ya pasó y no se registró una dosis posterior del mismo tipo. |
| RN-10 | Un dueño solo ve la información de sus propias mascotas. |

### 2.5 Cambios respecto al análisis inicial
El análisis de los hitos anteriores se rehízo desde cero para este hito final. Esta tabla registra los cambios que se hagan sobre el análisis anterior durante el desarrollo.

| ID | Requerimiento | Cambio | Motivo |
|---|---|---|---|
| — | — | — | *(se completa durante el desarrollo)* |

---

## 3. Diseño reformulado
*(Fase 8: casos de uso, clases, secuencia y modelo de datos.)*

## 4. Evidencias de desarrollo
*(Se completa durante el desarrollo.)*

## 5. Conclusiones
*(Se completa al final.)*
