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
El análisis de los hitos anteriores se rehízo desde cero al comenzar este hito final (commit `f77ad7f`). Durante el desarrollo ese análisis se precisó en los puntos siguientes; no se eliminó ningún requerimiento.

| ID | Requerimiento | Cambio | Motivo |
|---|---|---|---|
| RF-02 | Registro del dueño | Modificado: si el DNI ya estaba registrado por la recepción sin cuenta, se liga esa ficha (y sus mascotas) a la nueva cuenta; si el DNI ya tiene cuenta, se rechaza. | Evitar fichas duplicadas del mismo propietario y que un dueño pierda las mascotas que la clínica ya había cargado. |
| RF-04, RF-05 | Propietarios y mascotas | Precisado: se registran y editan, pero no se eliminan; la base de datos impide borrar un propietario con mascotas. | Los requerimientos solo piden registrar y editar, y borrar una mascota borraría su historial clínico. |
| RF-07 | Registrar consulta | Modificado: la fecha y hora se toman del momento y el veterinario es el que inició sesión; si se mide el peso, también se actualiza en la ficha de la mascota. | Evitar datos falsos o mal escritos y mantener el peso actualizado sin un paso extra. |
| RF-10 | Receta digital | Precisado: la receta tiene hasta 5 medicamentos (las filas vacías se ignoran) y no se puede editar; para corregirla se emite otra. | Cumplir RN-08 y mantener el formulario sin JavaScript. |
| RF-13 | Solicitar turno | Modificado: el dueño solo puede solicitar consultas; las cirugías las agenda la clínica. | Una cirugía requiere una evaluación previa del veterinario. |
| RF-15 | Agenda del veterinario | Precisado: muestra solo las citas confirmadas y atendidas del día, con el botón «Atender» que abre el registro de la consulta (RF-16). | Las citas pendientes o rechazadas no son trabajo del veterinario. |
| RF-17 | Vacunas y desparasitaciones | Precisado: se registran desde la consulta y se guardan en una sola tabla `vacunas` con un campo `tipo`. | Ambas tienen los mismos datos (producto, fecha de aplicación y próxima dosis); una sola tabla simplifica los recordatorios. |
| RN-03, RN-04 | Horario y cruces | Precisado: las citas se eligen en bloques de 30 minutos entre 08:00 y 19:30; una cirugía debe terminar a las 20:00. Las citas pendientes también ocupan el horario. | Que dos dueños no puedan pedir la misma hora mientras la clínica revisa las solicitudes. |
| RN-09 | Recordatorios | Precisado: «dosis posterior del mismo tipo» significa mismo tipo y mismo producto. | Una vacuna antirrábica no reemplaza a una triple felina. |
| RNF-05 | Compatibilidad | Precisado: las tablas van dentro de un contenedor con desplazamiento horizontal. | En pantallas de 360 px de ancho las tablas se salían de la página. |

---

## 3. Diseño reformulado
Los diagramas se hicieron con **PlantUML**. Sus fuentes están en `docs/diagramas/*.puml` y las imágenes en `docs/diagramas/*.png`. Los nombres de clases, métodos y tablas son los mismos que en el código.

### 3.1 Casos de uso

![Figura 1. Diagrama de casos de uso del sistema final](diagramas/casos-de-uso.png)

**Figura 1.** Diagrama de casos de uso del sistema final.

El «Visitante» es una persona sin sesión iniciada: solo puede iniciar sesión o crear su cuenta de dueño. Registrar un tratamiento, emitir una receta y registrar una vacuna extienden a «Registrar consulta», porque se hacen desde el detalle de una consulta ya registrada. «Registrar consulta» extiende a «Ver agenda del día» mediante el botón «Atender».

#### Especificación CU-13: Solicitar turno

| Campo | Descripción |
|---|---|
| Nombre | Solicitar turno (RF-13) |
| Actor | Dueño de mascota |
| Precondiciones | El dueño inició sesión y tiene al menos una mascota registrada. |
| Flujo principal | 1. El dueño abre «Mis citas» y pulsa «Solicitar turno». 2. El sistema muestra el formulario con sus mascotas, los veterinarios activos y las horas disponibles (cada 30 minutos de 08:00 a 19:30). 3. El dueño elige mascota, veterinario, fecha, hora y escribe el motivo. 4. El sistema valida los datos, el horario de atención (RN-03) y que el veterinario no tenga otra cita en ese horario (RN-04). 5. El sistema guarda la cita en estado «pendiente» (RN-05) y muestra «Solicitud enviada. La clínica la confirmará en breve.». |
| Flujos alternativos | 4a. Falta un dato o la mascota no es del dueño: se muestra el error junto al campo y se conservan los datos escritos. 4b. La fecha ya pasó, es domingo o está fuera del horario: «La cita debe ser en una fecha y hora futuras.», «La clínica atiende de lunes a sábado.» o «La cita debe empezar y terminar entre las 08:00 y las 20:00.». 4c. Hay cruce: «El veterinario ya tiene una cita en ese horario. Elija otra hora.». |
| Postcondiciones | La cita queda registrada como pendiente y aparece en la agenda del administrador para que la confirme o rechace (RF-14). |

#### Especificación CU-07: Registrar consulta

| Campo | Descripción |
|---|---|
| Nombre | Registrar consulta (RF-07, RF-16) |
| Actor | Veterinario |
| Precondiciones | El veterinario inició sesión. Si viene de la agenda, la cita está confirmada y le pertenece. |
| Flujo principal | 1. El veterinario pulsa «Atender» en su agenda del día (o busca al paciente y pulsa «Nueva consulta»). 2. El sistema muestra el formulario con los datos de la mascota y, si viene de la agenda, el motivo de la cita. 3. El veterinario escribe el motivo, el peso, el diagnóstico y las observaciones. 4. El sistema valida los datos. 5. En una sola transacción, el sistema guarda la consulta con la fecha y hora actuales y el veterinario que inició sesión, marca la cita como «atendida» (RF-16) y, si se midió el peso, lo actualiza en la ficha de la mascota. 6. El sistema muestra el detalle de la consulta con el mensaje «Consulta registrada. Puede agregar tratamientos y emitir una receta.». |
| Flujos alternativos | 4a. Falta el motivo o el diagnóstico, o el peso no es un número válido: se muestra el error junto al campo. 5a. La cita no está confirmada, es de otra mascota o de otro veterinario: el sistema responde «no encontrado» (404) y no guarda nada. |
| Postcondiciones | La consulta aparece en el historial clínico de la mascota (RF-08), visible también para su dueño (RF-11). |

#### Especificación CU-10: Emitir receta digital

| Campo | Descripción |
|---|---|
| Nombre | Emitir receta digital (RF-10) |
| Actor | Veterinario |
| Precondiciones | El veterinario inició sesión y la consulta ya está registrada. |
| Flujo principal | 1. En el detalle de la consulta, el veterinario pulsa «Emitir receta». 2. El sistema muestra un formulario con 5 filas de medicamentos y un campo de indicaciones. 3. El veterinario llena una o más filas (medicamento, dosis, frecuencia y duración) y las indicaciones. 4. El sistema ignora las filas vacías y valida las llenas. 5. En una transacción, el sistema guarda la receta y sus medicamentos. 6. El sistema muestra la receta lista para imprimir con el mensaje «Receta emitida correctamente.». |
| Flujos alternativos | 4a. Todas las filas están vacías: «Debe indicar al menos un medicamento.». 4b. Una fila está incompleta: se indica el dato que falta en esa fila (por ejemplo, «Indique la dosis.»). |
| Postcondiciones | La receta queda asociada a la consulta y no se puede editar (RN-08). El veterinario y el dueño de la mascota pueden verla e imprimirla; otro dueño recibe un error 403 (RN-10). |

### 3.2 Diagrama de clases

![Figura 2. Diagrama de clases del modelo](diagramas/clases.png)

**Figura 2.** Diagrama de clases del modelo (`app/Models`).

Las clases del modelo heredan de `Model` de Laravel (Eloquent); `User` hereda de `Authenticatable` para poder iniciar sesión. Cada asociación corresponde a un método de relación (`belongsTo`, `hasMany`, `hasOne`). Las composiciones indican que los tratamientos, las recetas y los medicamentos de la receta se borran junto con su consulta o receta (`ON DELETE CASCADE`). Las reglas de negocio están en el modelo: `Cita::errorDeHorario` (RN-03), `Cita::hayCruce` (RN-04), `Cita::puedeCancelarDueno` (RN-06) y `Vacuna::scopeRecordatorios` (RN-09).

Las demás capas siguen el patrón MVC:

| Capa | Clases | Responsabilidad |
|---|---|---|
| Controladores (`app/Http/Controllers`) | `AuthController`, `RegistroController`, `PanelController`, `MisMascotasController`, `MisCitasController`, `VerRecetaController`; `Admin\UsuarioController`, `Admin\PropietarioController`, `Admin\MascotaController`, `Admin\CitaController`, `Admin\RecordatorioController`; `Veterinario\AgendaController`, `Veterinario\PacienteController`, `Veterinario\ConsultaController`, `Veterinario\TratamientoController`, `Veterinario\RecetaController`, `Veterinario\VacunaController` | Reciben la petición, llaman al modelo y eligen la vista. |
| Validación (`app/Http/Requests`) | `CitaRequest`, `ConsultaRequest`, `MascotaRequest`, `PropietarioRequest`, `RecetaRequest`, `RegistroRequest`, `TratamientoRequest`, `UsuarioRequest`, `VacunaRequest` | Validan los datos de cada formulario y definen los mensajes en español. |
| Seguridad (`app/Http/Middleware`) | `VerificarRol` | Responde 403 si el rol del usuario no tiene permiso para la ruta. |
| Vistas (`resources/views`) | Plantillas Blade por módulo | Muestran los datos y los mensajes de error y de éxito. |

### 3.3 Diagramas de secuencia

![Figura 3. Secuencia: el dueño solicita un turno](diagramas/secuencia-solicitar-turno.png)

**Figura 3.** Secuencia del caso de uso «Solicitar turno»: vista, middleware, validación (`CitaRequest`), controlador (`MisCitasController`), modelo (`Cita`) y base de datos.

![Figura 4. Secuencia: el veterinario registra una consulta](diagramas/secuencia-registrar-consulta.png)

**Figura 4.** Secuencia del caso de uso «Registrar consulta» desde la agenda: la consulta, el cambio de estado de la cita y el peso se guardan en una sola transacción.

### 3.4 Modelo de datos

![Figura 5. Modelo de datos](diagramas/modelo-datos.png)

**Figura 5.** Modelo relacional de la base de datos `clinica_veterinaria`, igual al script `database/clinica_veterinaria.sql` (PK: clave primaria, FK: clave foránea, UQ: valor único; `*`: campo obligatorio).

No se muestran las tablas internas de Laravel (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` y `migrations`), que el framework crea y usa por sí solo.

| Tabla | Clave foránea | Referencia | Al borrar |
|---|---|---|---|
| propietarios | user_id | users.id | SET NULL |
| mascotas | propietario_id | propietarios.id | RESTRICT |
| citas | mascota_id / veterinario_id | mascotas.id / users.id | RESTRICT |
| consultas | mascota_id / veterinario_id | mascotas.id / users.id | RESTRICT |
| consultas | cita_id | citas.id | SET NULL |
| tratamientos | consulta_id | consultas.id | CASCADE |
| recetas | consulta_id | consultas.id | CASCADE |
| receta_medicamentos | receta_id | recetas.id | CASCADE |
| vacunas | mascota_id / veterinario_id | mascotas.id / users.id | RESTRICT |
| vacunas | consulta_id | consultas.id | SET NULL |

## 4. Evidencias de desarrollo
*(Se completa durante el desarrollo.)*

## 5. Conclusiones
*(Se completa al final.)*
