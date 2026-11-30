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
Es una aplicación web para una clínica veterinaria. Reúne en un mismo lugar los datos de los propietarios y sus mascotas, el historial clínico, las citas, los tratamientos, las recetas y las vacunas. La idea surge de un problema común en clínicas pequeñas: la información está en cuadernos o fichas de papel y, cuando llega el paciente, muchas veces no se encuentra.

### 1.2 Objetivo
Que la clínica pueda registrar y consultar la información clínica de cada paciente y organizar su agenda desde un solo sistema, y que los dueños puedan pedir turnos y ver cuándo les toca la próxima vacuna o desparasitación de sus mascotas.

### 1.3 Alcance
El sistema incluye:
- Registro de propietarios y mascotas.
- Historial clínico: consultas, tratamientos administrados, recetas digitales, vacunas y desparasitaciones.
- Agenda de consultas y cirugías, con solicitud de turnos por parte del dueño.
- Recordatorios de vacunación y desparasitación visibles dentro del sistema.
- Control de acceso por tipo de usuario.

Quedó fuera:
- Envío de recordatorios por correo o SMS, porque haría falta un servidor de correo en producción.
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
| RF-13 | El dueño puede solicitar un turno para una de sus mascotas; la solicitud queda en estado "pendiente". | Alta | Agenda | Implementado |
| RF-14 | El administrador puede confirmar o rechazar las solicitudes de turno, y cancelar citas. | Alta | Agenda | Implementado |
| RF-15 | El veterinario puede ver su agenda filtrada por día. | Alta | Agenda | Implementado |
| RF-16 | Al registrar la consulta de una cita confirmada, la cita pasa a estado "atendida". | Media | Agenda | Implementado |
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
| RN-09 | Un recordatorio es "próximo" cuando faltan 30 días o menos para la fecha de la próxima dosis, y "vencido" cuando esa fecha ya pasó y no se registró una dosis posterior del mismo tipo. |
| RN-10 | Un dueño solo ve la información de sus propias mascotas. |

### 2.5 Cambios respecto al análisis inicial
No entregué los hitos 1 y 2, así que el análisis inicial es el que escribí al empezar este hito final, antes de programar (commit `f77ad7f`). Mientras programaba fui encontrando casos que el análisis no aclaraba y lo ajusté en estos puntos. No eliminé ningún requerimiento.

| ID | Requerimiento | Cambio | Motivo |
|---|---|---|---|
| RF-02 | Registro del dueño | Modificado: si el DNI ya estaba registrado por la recepción sin cuenta, se liga esa ficha (y sus mascotas) a la nueva cuenta; si el DNI ya tiene cuenta, se rechaza. | Evitar fichas duplicadas del mismo propietario y que un dueño pierda las mascotas que la clínica ya había cargado. |
| RF-04, RF-05 | Propietarios y mascotas | Precisado: se registran y editan, pero no se eliminan; la base de datos impide borrar un propietario con mascotas. | Los requerimientos solo piden registrar y editar, y borrar una mascota borraría su historial clínico. |
| RF-07 | Registrar consulta | Modificado: la fecha y hora se toman del momento y el veterinario es el que inició sesión; si se mide el peso, también se actualiza en la ficha de la mascota. | Evitar datos falsos o mal escritos y mantener el peso actualizado sin un paso extra. |
| RF-10 | Receta digital | Precisado: la receta tiene hasta 5 medicamentos (las filas vacías se ignoran) y no se puede editar; para corregirla se emite otra. | Cumplir RN-08 y mantener el formulario sin JavaScript. |
| RF-13 | Solicitar turno | Modificado: el dueño solo puede solicitar consultas; las cirugías las agenda la clínica. | Una cirugía requiere una evaluación previa del veterinario. |
| RF-15 | Agenda del veterinario | Precisado: muestra solo las citas confirmadas y atendidas del día, con el botón "Atender" que abre el registro de la consulta (RF-16). | Las citas pendientes o rechazadas no son trabajo del veterinario. |
| RF-17 | Vacunas y desparasitaciones | Precisado: se registran desde la consulta y se guardan en una sola tabla `vacunas` con un campo `tipo`. | Ambas tienen los mismos datos (producto, fecha de aplicación y próxima dosis); una sola tabla simplifica los recordatorios. |
| RN-03, RN-04 | Horario y cruces | Precisado: las citas se eligen en bloques de 30 minutos entre 08:00 y 19:30; una cirugía debe terminar a las 20:00. Las citas pendientes también ocupan el horario. | Que dos dueños no puedan pedir la misma hora mientras la clínica revisa las solicitudes. |
| RN-09 | Recordatorios | Precisado: "dosis posterior del mismo tipo" significa mismo tipo y mismo producto. | Una vacuna antirrábica no reemplaza a una triple felina. |
| RNF-05 | Compatibilidad | Precisado: las tablas van dentro de un contenedor con desplazamiento horizontal. | En pantallas de 360 px de ancho las tablas se salían de la página. |

---

## 3. Diseño reformulado
Hice los diagramas con **PlantUML**, porque se escriben como texto y se pueden guardar en el repositorio junto al código. Las fuentes están en `docs/diagramas/*.puml` y las imágenes en `docs/diagramas/*.png`. Usé los mismos nombres de clases, métodos y tablas que tiene el código.

### 3.1 Casos de uso

![Figura 1. Diagrama de casos de uso del sistema final](diagramas/casos-de-uso.png)

**Figura 1.** Diagrama de casos de uso del sistema final.

El "Visitante" es alguien que todavía no inició sesión; lo único que puede hacer es entrar o crear su cuenta de dueño. Registrar un tratamiento, emitir una receta y registrar una vacuna aparecen como extensiones de "Registrar consulta", ya que se hacen desde el detalle de una consulta que ya existe. A su vez, "Registrar consulta" extiende a "Ver agenda del día" por el botón "Atender".

#### Especificación CU-13: Solicitar turno

| Campo | Descripción |
|---|---|
| Nombre | Solicitar turno (RF-13) |
| Actor | Dueño de mascota |
| Precondiciones | El dueño inició sesión y tiene al menos una mascota registrada. |
| Flujo principal | 1. El dueño abre "Mis citas" y pulsa "Solicitar turno". 2. El sistema muestra el formulario con sus mascotas, los veterinarios activos y las horas disponibles (cada 30 minutos de 08:00 a 19:30). 3. El dueño elige mascota, veterinario, fecha, hora y escribe el motivo. 4. El sistema valida los datos, el horario de atención (RN-03) y que el veterinario no tenga otra cita en ese horario (RN-04). 5. El sistema guarda la cita en estado "pendiente" (RN-05) y muestra "Solicitud enviada. La clínica la confirmará en breve.". |
| Flujos alternativos | 4a. Falta un dato o la mascota no es del dueño: se muestra el error junto al campo y se conservan los datos escritos. 4b. La fecha ya pasó, es domingo o está fuera del horario: "La cita debe ser en una fecha y hora futuras.", "La clínica atiende de lunes a sábado." o "La cita debe empezar y terminar entre las 08:00 y las 20:00.". 4c. Hay cruce: "El veterinario ya tiene una cita en ese horario. Elija otra hora.". |
| Postcondiciones | La cita queda registrada como pendiente y aparece en la agenda del administrador para que la confirme o rechace (RF-14). |

#### Especificación CU-07: Registrar consulta

| Campo | Descripción |
|---|---|
| Nombre | Registrar consulta (RF-07, RF-16) |
| Actor | Veterinario |
| Precondiciones | El veterinario inició sesión. Si viene de la agenda, la cita está confirmada y le pertenece. |
| Flujo principal | 1. El veterinario pulsa "Atender" en su agenda del día (o busca al paciente y pulsa "Nueva consulta"). 2. El sistema muestra el formulario con los datos de la mascota y, si viene de la agenda, el motivo de la cita. 3. El veterinario escribe el motivo, el peso, el diagnóstico y las observaciones. 4. El sistema valida los datos. 5. En una sola transacción, el sistema guarda la consulta con la fecha y hora actuales y el veterinario que inició sesión, marca la cita como "atendida" (RF-16) y, si se midió el peso, lo actualiza en la ficha de la mascota. 6. El sistema muestra el detalle de la consulta con el mensaje "Consulta registrada. Puede agregar tratamientos y emitir una receta.". |
| Flujos alternativos | 4a. Falta el motivo o el diagnóstico, o el peso no es un número válido: se muestra el error junto al campo. 5a. La cita no está confirmada, es de otra mascota o de otro veterinario: el sistema responde "no encontrado" (404) y no guarda nada. |
| Postcondiciones | La consulta aparece en el historial clínico de la mascota (RF-08), visible también para su dueño (RF-11). |

#### Especificación CU-10: Emitir receta digital

| Campo | Descripción |
|---|---|
| Nombre | Emitir receta digital (RF-10) |
| Actor | Veterinario |
| Precondiciones | El veterinario inició sesión y la consulta ya está registrada. |
| Flujo principal | 1. En el detalle de la consulta, el veterinario pulsa "Emitir receta". 2. El sistema muestra un formulario con 5 filas de medicamentos y un campo de indicaciones. 3. El veterinario llena una o más filas (medicamento, dosis, frecuencia y duración) y las indicaciones. 4. El sistema ignora las filas vacías y valida las llenas. 5. En una transacción, el sistema guarda la receta y sus medicamentos. 6. El sistema muestra la receta lista para imprimir con el mensaje "Receta emitida correctamente.". |
| Flujos alternativos | 4a. Todas las filas están vacías: "Debe indicar al menos un medicamento.". 4b. Una fila está incompleta: se indica el dato que falta en esa fila (por ejemplo, "Indique la dosis."). |
| Postcondiciones | La receta queda asociada a la consulta y no se puede editar (RN-08). El veterinario y el dueño de la mascota pueden verla e imprimirla; otro dueño recibe un error 403 (RN-10). |

### 3.2 Diagrama de clases

![Figura 2. Diagrama de clases del modelo](diagramas/clases.png)

**Figura 2.** Diagrama de clases del modelo (`app/Models`).

Todas las clases del modelo heredan de `Model` (Eloquent), menos `User`, que hereda de `Authenticatable` para poder usarse en el inicio de sesión. Cada asociación del diagrama es un método de relación en el código (`belongsTo`, `hasMany`, `hasOne`). Dibujé como composición los tratamientos, las recetas y los medicamentos de la receta, porque en la base de datos se borran junto con su consulta o receta (`ON DELETE CASCADE`). Las reglas de negocio las puse en el modelo: `Cita::errorDeHorario` (RN-03), `Cita::hayCruce` (RN-04), `Cita::puedeCancelarDueno` (RN-06) y `Vacuna::scopeRecordatorios` (RN-09).

El resto del proyecto está repartido así, siguiendo MVC:

| Capa | Clases | Responsabilidad |
|---|---|---|
| Controladores (`app/Http/Controllers`) | `AuthController`, `RegistroController`, `PanelController`, `MisMascotasController`, `MisCitasController`, `VerRecetaController`; `Admin\UsuarioController`, `Admin\PropietarioController`, `Admin\MascotaController`, `Admin\CitaController`, `Admin\RecordatorioController`; `Veterinario\AgendaController`, `Veterinario\PacienteController`, `Veterinario\ConsultaController`, `Veterinario\TratamientoController`, `Veterinario\RecetaController`, `Veterinario\VacunaController` | Reciben la petición, llaman al modelo y eligen la vista. |
| Validación (`app/Http/Requests`) | `CitaRequest`, `ConsultaRequest`, `MascotaRequest`, `PropietarioRequest`, `RecetaRequest`, `RegistroRequest`, `TratamientoRequest`, `UsuarioRequest`, `VacunaRequest` | Validan los datos de cada formulario y definen los mensajes en español. |
| Seguridad (`app/Http/Middleware`) | `VerificarRol` | Responde 403 si el rol del usuario no tiene permiso para la ruta. |
| Vistas (`resources/views`) | Plantillas Blade por módulo | Muestran los datos y los mensajes de error y de éxito. |

### 3.3 Diagramas de secuencia

![Figura 3. Secuencia: el dueño solicita un turno](diagramas/secuencia-solicitar-turno.png)

**Figura 3.** Secuencia del caso de uso "Solicitar turno": vista, middleware, validación (`CitaRequest`), controlador (`MisCitasController`), modelo (`Cita`) y base de datos.

![Figura 4. Secuencia: el veterinario registra una consulta](diagramas/secuencia-registrar-consulta.png)

**Figura 4.** Secuencia del caso de uso "Registrar consulta" desde la agenda: la consulta, el cambio de estado de la cita y el peso se guardan en una sola transacción.

### 3.4 Modelo de datos

![Figura 5. Modelo de datos](diagramas/modelo-datos.png)

**Figura 5.** Modelo relacional de la base de datos `clinica_veterinaria`, igual al script `database/clinica_veterinaria.sql` (PK: clave primaria, FK: clave foránea, UQ: valor único; `*`: campo obligatorio).

No dibujé las tablas internas de Laravel (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` y `migrations`) porque las crea y las usa el propio framework. La tabla de abajo resume qué pasa con cada clave foránea cuando se borra el registro al que apunta.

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

### 4.1 Matriz de trazabilidad
Los casos de uso son los de la Figura 1 y los casos de prueba (CP), los de la sección 4.2. Para no alargar la tabla, los controladores se nombran desde `app/Http/Controllers` y los modelos desde `app/Models`.

| Requerimiento | Caso de uso | Clases o archivos que lo implementan | Prueba que lo verifica |
|---|---|---|---|
| RF-01 | CU-01 Iniciar y cerrar sesión | `AuthController`, `User`, `Middleware/VerificarRol`, `auth/login.blade.php` | CP-01, CP-02, CP-03 |
| RF-02 | CU-02 Registrarse como dueño | `RegistroController`, `RegistroRequest`, `User`, `Propietario`, `auth/registro.blade.php` | CP-09 |
| RF-03 | CU-03 Gestionar personal | `Admin/UsuarioController`, `UsuarioRequest`, `User`, `admin/usuarios/*` | CP-03, CP-04 |
| RF-04 | CU-04 Gestionar propietarios | `Admin/PropietarioController`, `PropietarioRequest`, `Propietario` (`scopeBuscar`), `admin/propietarios/*` | CP-06, CP-07 |
| RF-05 | CU-05 Gestionar mascotas | `Admin/MascotaController`, `MascotaRequest`, `Mascota`, `admin/mascotas/*` | CP-08 |
| RF-06 | CU-06 Ver mis mascotas | `MisMascotasController`, `Mascota`, `mascotas/index.blade.php`, `mascotas/show.blade.php` | CP-10 |
| RF-07 | CU-07 Registrar consulta | `Veterinario/ConsultaController`, `ConsultaRequest`, `Consulta`, `veterinario/consultas/*` | CP-11, CP-21 |
| RF-08 | CU-08 Consultar historial clínico | `Veterinario/PacienteController`, `Mascota`, `Consulta`, `historial/_consultas.blade.php` | CP-12 |
| RF-09 | CU-09 Registrar tratamiento | `Veterinario/TratamientoController`, `TratamientoRequest`, `Tratamiento` | `HistorialClinicoTest::test_veterinario_registra_un_tratamiento` |
| RF-10 | CU-10 Emitir receta digital | `Veterinario/RecetaController`, `RecetaRequest`, `Receta`, `RecetaMedicamento`, `VerRecetaController`, `recetas/show.blade.php` | CP-13, CP-14 |
| RF-11 | CU-11 Ver historial y recetas de mis mascotas | `MisMascotasController`, `VerRecetaController` | CP-15 |
| RF-12 | CU-12 Agendar cita | `Admin/CitaController`, `CitaRequest`, `Cita` (`errorDeHorario`, `hayCruce`) | CP-17, CP-18 |
| RF-13 | CU-13 Solicitar turno | `MisCitasController`, `CitaRequest`, `Cita`, `mis-citas/create.blade.php` | CP-18, CP-19 |
| RF-14 | CU-14 Confirmar, rechazar o cancelar citas | `Admin/CitaController`, `Cita`, `admin/citas/index.blade.php` | CP-19 |
| RF-15 | CU-15 Ver agenda del día | `Veterinario/AgendaController`, `Cita`, `veterinario/agenda.blade.php` | CP-21 |
| RF-16 | CU-07 Registrar consulta (desde CU-15) | `Veterinario/ConsultaController` (`store`, `citaPorAtender`), `Cita` | CP-21 |
| RF-17 | CU-17 Registrar vacuna o desparasitación | `Veterinario/VacunaController`, `VacunaRequest`, `Vacuna`, `historial/_vacunas.blade.php` | CP-22 |
| RF-18 | CU-18 Ver recordatorios | `PanelController`, `Vacuna` (`scopeRecordatorios`), `panel/dueno.blade.php` | CP-23, CP-24, CP-25 |
| RF-19 | CU-18 Ver recordatorios | `Admin/RecordatorioController`, `Vacuna`, `admin/recordatorios/index.blade.php` | CP-25 |
| RF-20 | CU-19 Ver panel de inicio | `PanelController`, `panel/*.blade.php` | CP-01, `AutenticacionTest::test_cada_rol_ve_su_panel` |

### 4.2 Casos de prueba
Probé el sistema de dos maneras:
- **Pruebas automáticas:** 56 pruebas de PHPUnit en `tests/Feature/` (199 verificaciones), que se corren con `php artisan test` sobre una base SQLite en memoria. En las pruebas de la agenda y de los recordatorios fijé la fecha actual; si no, el resultado cambiaba según el día en que se ejecutaran.
- **Pruebas manuales:** entré con cada usuario de prueba y recorrí todas las funcionalidades en el navegador.

En la última ejecución (30/11/2026) pasaron **las 56 pruebas, sin fallos.**

| N.º | Caso de prueba | Pasos | Esperado / obtenido | Estado |
|---|---|---|---|---|
| CP-01 | Iniciar sesión con datos correctos (RF-01) | Entrar a `/login` con `admin@clinica.test` / `password` | Entra al panel con "Bienvenido, Ana Torres." / Igual | Aprobado |
| CP-02 | Contraseña incorrecta (RF-01) | Correo válido y contraseña equivocada | Error "El correo o la contraseña son incorrectos…" / Igual | Aprobado |
| CP-03 | Usuario desactivado (RF-03) | El administrador desactiva a un veterinario; este intenta entrar | No inicia sesión y ve el error / Igual | Aprobado |
| CP-04 | Página de otro rol (RNF-02) | Como veterinario o dueño, abrir `/usuarios` o `/propietarios` | Página 403 / Igual | Aprobado |
| CP-05 | Contraseña cifrada (RNF-01) | Crear un usuario y revisar la columna `password` | Hash bcrypt, nunca el texto / Igual | Aprobado |
| CP-06 | DNI inválido o repetido (RF-04, RN-02) | Registrar propietario con DNI `1234` y luego con uno existente | "El campo DNI debe tener 8 dígitos." y "Ya existe un propietario registrado con ese DNI." / Igual | Aprobado |
| CP-07 | Buscar propietario (RF-04) | Buscar `41236587` y luego `Quispe` | Solo aparece Jorge Quispe Mamani / Igual | Aprobado |
| CP-08 | Mascota con datos inválidos (RF-05) | Enviar vacío, o con nacimiento futuro y peso negativo | Errores en español junto a cada campo / Igual | Aprobado |
| CP-09 | Registro con DNI ya cargado (RF-02) | Crear cuenta con el DNI 41236587 | Se liga la ficha y el dueño ve a Rocky / Igual | Aprobado |
| CP-10 | Mascota ajena (RF-06, RN-10) | Como María, abrir `/mis-mascotas/{id}` de otra persona | Página 403 / Igual | Aprobado |
| CP-11 | Consulta sin datos obligatorios (RF-07) | Enviar sin motivo ni diagnóstico | "El campo motivo es obligatorio", "El campo diagnóstico es obligatorio" / Igual | Aprobado |
| CP-12 | Historial ordenado (RF-08) | Abrir el historial de una mascota con dos consultas | La más reciente aparece primero / Igual | Aprobado |
| CP-13 | Receta con una fila incompleta (RF-10) | Primera fila completa; en la segunda solo el nombre | "Indique la dosis / la frecuencia / la duración" en la segunda fila / Igual | Aprobado |
| CP-14 | La receta no se modifica (RN-08) | Enviar `PUT /recetas/{id}` | Respuesta 405 / Igual | Aprobado |
| CP-15 | Recetas propias y ajenas (RF-11, RN-10) | Como María, abrir su receta y una de Rocky | Ve la suya; la ajena da 403 / Igual | Aprobado |
| CP-16 | Solo el veterinario registra (RN-07) | Como administrador o dueño, enviar una consulta o vacuna | 403, no se guarda / Igual | Aprobado |
| CP-17 | Cita fuera de horario (RN-03) | Domingo, hora pasada o cirugía a las 19:00 | Error junto al campo hora / Igual | Aprobado |
| CP-18 | Cruce de citas (RN-04) | Turno a las 11:00 con un veterinario que opera de 10:00 a 12:00 | "El veterinario ya tiene una cita en ese horario…"; a las 12:00 se acepta / Igual | Aprobado |
| CP-19 | Solicitud y confirmación (RF-13, RF-14) | El dueño solicita; el administrador confirma | Pasa de "Pendiente" a "Confirmada" / Igual | Aprobado |
| CP-20 | Cancelar con menos de 24 h (RN-06) | El dueño cancela una cita confirmada dentro de 23 h | "No se puede cancelar: …24 horas de anticipación." / Igual | Aprobado |
| CP-21 | Atender desde la agenda (RF-15, RF-16) | "Atender" y registrar la consulta | La cita pasa a "Atendida" / Igual | Aprobado |
| CP-22 | Próxima dosis inválida (RF-17) | Próxima dosis antes de la aplicación | "La próxima dosis debe ser posterior a la fecha de aplicación." / Igual | Aprobado |
| CP-23 | Recordatorio próximo y vencido (RN-09) | Dosis a 23 días, vencida hace 7, a 2 meses y sin fecha | Solo las dos primeras: "Próximo" y "Vencido" / Igual | Aprobado |
| CP-24 | Dosis nueva quita el recordatorio (RN-09) | Triple felina vencida y luego nueva dosis del mismo producto | La vencida deja de aparecer / Igual | Aprobado |
| CP-25 | Recordatorios por rol (RF-18, RF-19) | Entrar como María y como administradora | María ve solo los suyos; la administradora ve todos y filtra / Igual | Aprobado |
| CP-26 | Celular de 360 px (RNF-05) | Abrir la agenda con 360 × 740 | No se desborda; las tablas se desplazan / Igual | Aprobado |

En `docs/casos-de-prueba.md` está qué prueba automática corresponde a cada caso. Por archivo de pruebas quedan así:

| Archivo de pruebas | Requerimientos | Pruebas |
|---|---|---|
| `AutenticacionTest` | RF-01, RF-20, RNF-01, RNF-02 | 8 |
| `GestionPersonalTest` | RF-03 | 7 |
| `PropietariosMascotasTest` | RF-04, RF-05, RN-02 | 7 |
| `RegistroDuenoTest` | RF-02, RF-06, RN-10 | 4 |
| `HistorialClinicoTest` | RF-07 a RF-11, RN-07, RN-08, RN-10 | 10 |
| `AgendaTest` | RF-12 a RF-16, RN-03 a RN-06 | 13 |
| `RecordatoriosTest` | RF-17 a RF-19, RN-09 | 7 |
| **Total** | | **56** |

### 4.3 Capturas del sistema
Tomé las capturas con los datos de prueba cargados (`php artisan migrate:fresh --seed`). También están en `docs/capturas/`.

![Figura 6. Inicio de sesión (RF-01)](capturas/01-login.png)

**Figura 6.** Inicio de sesión (RF-01). Formulario de acceso con correo y contraseña; es la página inicial para quien no tiene sesión.

![Figura 7. Crear cuenta de dueño (RF-02)](capturas/02-registro.png)

**Figura 7.** Crear cuenta de dueño (RF-02). El dueño se registra con su DNI y sus datos; si la clínica ya tenía su ficha, se liga a la nueva cuenta.

![Figura 8. Panel del administrador (RF-20)](capturas/03-panel-admin.png)

**Figura 8.** Panel del administrador (RF-20). Resumen con las citas de hoy, las solicitudes pendientes, los recordatorios y los totales de propietarios, mascotas y personal.

![Figura 9. Gestión del personal (RF-03)](capturas/04-personal.png)

**Figura 9.** Gestión del personal (RF-03). Lista de administradores y veterinarios, con opciones para editar y desactivar cuentas.

![Figura 10. Lista y búsqueda de propietarios (RF-04)](capturas/05-propietarios.png)

**Figura 10.** Lista y búsqueda de propietarios (RF-04). Búsqueda por DNI o nombre y listado paginado de propietarios.

![Figura 11. Ficha del propietario (RF-04, RF-05)](capturas/06-propietario-detalle.png)

**Figura 11.** Ficha del propietario (RF-04, RF-05). Datos del propietario y sus mascotas, con los botones para agregar y editar mascotas.

![Figura 12. Validación al registrar una mascota (RF-05, RNF-03)](capturas/07-mascota-validacion.png)

**Figura 12.** Validación al registrar una mascota (RF-05, RNF-03). Al enviar el formulario vacío, cada campo obligatorio muestra su error en español.

![Figura 13. Agenda de la clínica (RF-14)](capturas/08-agenda-admin.png)

**Figura 13.** Agenda de la clínica (RF-14). Citas con filtros por fecha y estado; las solicitudes pendientes se confirman o rechazan.

![Figura 14. Agendar una cita (RF-12)](capturas/09-agendar-cita.png)

**Figura 14.** Agendar una cita (RF-12). El administrador elige mascota, veterinario, tipo (consulta o cirugía), fecha, hora y motivo.

![Figura 15. Recordatorios de todos los pacientes (RF-19)](capturas/10-recordatorios-admin.png)

**Figura 15.** Recordatorios de todos los pacientes (RF-19). Vacunas y desparasitaciones próximas y vencidas, con filtro por estado.

![Figura 16. Panel del veterinario (RF-20)](capturas/11-panel-veterinario.png)

**Figura 16.** Panel del veterinario (RF-20). Búsqueda de pacientes, la agenda de hoy y sus últimas consultas.

![Figura 17. Agenda del día del veterinario (RF-15)](capturas/12-agenda-veterinario.png)

**Figura 17.** Agenda del día del veterinario (RF-15). Citas confirmadas del día elegido, con los botones "Historial" y "Atender".

![Figura 18. Búsqueda de pacientes (RF-08)](capturas/13-pacientes.png)

**Figura 18.** Búsqueda de pacientes (RF-08). El veterinario busca una mascota por su nombre o por el DNI o nombre del propietario.

![Figura 19. Historial clínico (RF-08)](capturas/14-historial-clinico.png)

**Figura 19.** Historial clínico (RF-08). Consultas, tratamientos, recetas, vacunas y desparasitaciones de la mascota, de la más reciente a la más antigua.

![Figura 20. Registrar consulta (RF-07)](capturas/15-registrar-consulta.png)

**Figura 20.** Registrar consulta (RF-07). Formulario con motivo, peso, diagnóstico y observaciones.

![Figura 21. Detalle de la consulta (RF-09, RF-17)](capturas/16-detalle-consulta.png)

**Figura 21.** Detalle de la consulta (RF-09, RF-17). Desde aquí se registran los tratamientos y las vacunas o desparasitaciones, y se emite la receta.

![Figura 22. Emitir receta digital (RF-10)](capturas/17-emitir-receta.png)

**Figura 22.** Emitir receta digital (RF-10). Hasta 5 medicamentos con dosis, frecuencia y duración, más las indicaciones.

![Figura 23. Receta lista para imprimir (RF-10)](capturas/18-receta.png)

**Figura 23.** Receta lista para imprimir (RF-10). Receta numerada con los datos del paciente, del veterinario y los medicamentos.

![Figura 24. Panel del dueño con recordatorios (RF-18, RF-20)](capturas/19-panel-dueno.png)

**Figura 24.** Panel del dueño con recordatorios (RF-18, RF-20). Recordatorios de vacunas de sus mascotas, sus mascotas y sus próximas citas.

![Figura 25. Mis mascotas (RF-06)](capturas/20-mis-mascotas.png)

**Figura 25.** Mis mascotas (RF-06). El dueño ve solo sus mascotas.

![Figura 26. Historial de la mascota visto por el dueño (RF-11)](capturas/21-historial-dueno.png)

**Figura 26.** Historial de la mascota visto por el dueño (RF-11). Datos de la mascota, sus consultas, recetas y vacunas.

![Figura 27. Mis citas (RF-13, RN-06)](capturas/22-mis-citas.png)

**Figura 27.** Mis citas (RF-13, RN-06). Citas del dueño con su estado; puede cancelar las que cumplen la regla de 24 horas.

![Figura 28. Solicitar turno (RF-13)](capturas/23-solicitar-turno.png)

**Figura 28.** Solicitar turno (RF-13). El dueño elige su mascota, el veterinario, la fecha y la hora; la solicitud nace pendiente.

![Figura 29. Acceso denegado (RNF-02)](capturas/24-acceso-denegado.png)

**Figura 29.** Acceso denegado (RNF-02). Un dueño que intenta abrir la gestión del personal recibe el error 403.

![Figura 30. Vista en un celular de 360 px (RNF-05)](capturas/25-celular-360.png)

**Figura 30.** Vista en un celular de 360 px (RNF-05). El menú se pliega y las tablas se desplazan dentro de su tarjeta.

### 4.4 Historial de Git
- Repositorio: https://github.com/dcordovaalejandro-eng/Proyecto-de-hitos
- Commits en `main`: **46** (incluye los 6 merges de los pull requests), con mensajes en formato `tipo: descripción` (`feat:`, `fix:`, `test:`, `docs:`, `chore:`).
- Ramas de trabajo: `feat/base-auth`, `feat/propietarios-mascotas`, `feat/historial-clinico`, `feat/agenda`, `feat/recordatorios`, `feat/pruebas` y `docs/informe-final`.
- Etiqueta final: `v1.0` sobre `main`.

| PR | Rama | Contenido | Commits principales |
|---|---|---|---|
| #1 | `feat/base-auth` | Proyecto Laravel, MySQL, login, roles y gestión del personal | `fbf3d67`, `d5f3eff`, `839558b`, `1ea6215` |
| #2 | `feat/propietarios-mascotas` | Propietarios, mascotas y registro del dueño | `722e306`, `208356c`, `7837de6`, `9118691` |
| #3 | `feat/historial-clinico` | Consultas, tratamientos y recetas | `9dbb78a`, `d960cda`, `6e3eb2b`, `726ff8c` |
| #4 | `feat/agenda` | Agenda de consultas y cirugías | `615c7a1`, `297a0d6`, `34e1397`, `fcc4b1b` |
| #5 | `feat/recordatorios` | Vacunas, desparasitaciones y recordatorios | `210c534`, `8d5efac`, `29d78b0`, `0dc8a8f` |
| #6 | `feat/pruebas` | Script SQL, instalación y casos de prueba | `972d896`, `c49253e`, `6b5c73a` |
| #7 | `docs/informe-final` | Diseño UML, evidencias e informe | `bb6640a` |

**Evolución por hito**

Como no entregué los hitos 1 y 2, todo el proyecto se hizo para el hito final. Por eso muestro la evolución por fases: cada fase tuvo su rama y su pull request.

| Fase | Contenido | Rama / PR | Commits |
|---|---|---|---|
| 1 | Enunciado, requisitos del hito, decisiones técnicas y análisis | `main` | `4a9d7c3` a `f77ad7f` |
| 2 | Laravel, MySQL, login, roles y gestión del personal | `feat/base-auth` / #1 | `fbf3d67` a `dc10795` |
| 3 | Propietarios, mascotas y registro del dueño | `feat/propietarios-mascotas` / #2 | `722e306` a `ea1dfb2` |
| 4 | Historial clínico, tratamientos y recetas | `feat/historial-clinico` / #3 | `9dbb78a` a `7255af6` |
| 5 | Agenda de consultas y cirugías | `feat/agenda` / #4 | `615c7a1` a `848443e` |
| 6 | Vacunas, desparasitaciones y recordatorios | `feat/recordatorios` / #5 | `210c534` a `9a779c7` |
| 7 | Script SQL, instalación y casos de prueba | `feat/pruebas` / #6 | `972d896` a `d544b6f` |
| 8 | Diseño UML, evidencias, informe y etiqueta `v1.0` | `docs/informe-final` / #7 | `bb6640a` en adelante |

### 4.5 Errores corregidos y decisiones técnicas

| N.º | Error encontrado | Cómo se detectó | Causa y solución | Commit |
|---|---|---|---|---|
| 1 | En la receta, el error de una fila incompleta salía marcado en otra fila. | Probando el formulario con una fila vacía entre dos llenas (CP-13). | Al quitar las filas vacías usaba `->values()`, que vuelve a numerar las filas. Lo quité para que cada fila conserve su número. | `726ff8c` |
| 2 | El botón "Volver" de la receta llevaba a la página equivocada. | Emitiendo una receta en el navegador. | Usaba `url()->previous()`, que depende de la última página visitada; justo después de emitir la receta, esa página era el formulario. Ahora el veterinario vuelve a la consulta y el dueño a la ficha de su mascota. | `726ff8c` |
| 3 | La agenda comparaba las citas con la hora UTC y no con la de Perú. | Programando la regla RN-03 (solo citas en fechas y horas futuras). | Laravel trae UTC por defecto, 5 horas por delante de Perú, y rechazaba como "pasadas" citas que eran válidas. Cambié `timezone` a `America/Lima` en `config/app.php`. | `615c7a1` |
| 4 | En un celular de 360 px las tablas se salían de la pantalla. | Con la vista de celular del navegador (CP-26). | Las tablas eran más anchas que la pantalla. Las puse dentro de `.table-responsive` de Bootstrap. | `c49253e` |
| 5 | Laravel no se conectaba a MySQL. | Al correr los comandos de Laravel que usan la base de datos. | Laragon estaba abierto, pero MySQL no había arrancado. Lo resolví con *Stop* y luego *Start All*, y lo anoté en la guía de instalación. | Sin commit (era del entorno) |

| N.º | Decisión técnica | Alternativa descartada | Razón |
|---|---|---|---|
| 1 | Hacer el login a mano y usar Bootstrap 5 por CDN. | Laravel Breeze (Tailwind y npm). | Breeze genera mucho código que no escribí yo; así entiendo cada parte y el proyecto corre sin compilar nada con Node. |
| 2 | Guardar vacunas y desparasitaciones en una sola tabla `vacunas`, con un campo `tipo`. | Dos tablas separadas. | Tienen los mismos datos, y con una sola tabla la regla de recordatorios (`Vacuna::scopeRecordatorios`) se escribe una vez. |
| 3 | Correr las pruebas automáticas en SQLite en memoria. | Probar sobre la base MySQL. | Son más rápidas, no hace falta tener MySQL encendido y no borran los datos de prueba. |
| 4 | Mostrar los recordatorios solo dentro del sistema. | Mandarlos por correo. | Para el correo se necesita un servidor y una tarea programada en producción, y eso se sale del alcance del curso. |
| 5 | Poner las reglas de la agenda y de los recordatorios en los modelos `Cita` y `Vacuna`. | Escribirlas en cada controlador. | Las usan varios controladores; en el modelo no se repiten y se respeta MVC. |

### 4.6 Bitácora consolidada
Todo el proyecto lo hice en una semana, del 30/11/2026 a la entrega del 04/12/2026.

| Semana | Lo realizado | Tiempo | Dificultades |
|---|---|---|---|
| 30/11 a 04/12/2026 | Fase 1: análisis (RF, RNF, actores y reglas de negocio) y plan por fases. Fases 2 a 7: login y roles, propietarios y mascotas, historial clínico y recetas, agenda, recordatorios, script SQL y pruebas (PR #1 a #6). Fase 8: diagramas UML, evidencias, informe en Word, etiqueta `v1.0` y video. | *(completar: horas)* | MySQL no arrancaba en Laragon, la agenda usaba la hora UTC, los errores de la receta salían en otra fila y las tablas no cabían en el celular. |

### 4.7 Instalación y usuarios de prueba

**Requisitos:** PHP 8.3, Composer, MySQL 8 (por ejemplo, con Laragon) y Git. No hace falta Node: los estilos se cargan con Bootstrap por CDN.

**Pasos:**
1. `git clone https://github.com/dcordovaalejandro-eng/Proyecto-de-hitos.git` y entrar a la carpeta.
2. `composer install`
3. Copiar `.env.example` a `.env` y ejecutar `php artisan key:generate`.
4. Revisar en `.env` los datos de MySQL (`DB_DATABASE=clinica_veterinaria`, `DB_USERNAME=root`, sin contraseña en Laragon).
5. Iniciar MySQL (Laragon → *Start All*) y crear la base de datos con las tablas y los datos de prueba: `php artisan migrate --seed` (si la base no existe, Laravel pregunta si quiere crearla).
   - Alternativa: importar el script `mysql -u root < database/clinica_veterinaria.sql`.
6. `php artisan serve` y abrir http://localhost:8000
7. Pruebas automáticas: `php artisan test`

**Usuarios de prueba** (contraseña de todos: `password`; son solo datos de prueba):

| Tipo de usuario | Correo |
|---|---|
| Administrador/recepcionista | `admin@clinica.test` |
| Veterinario | `veterinario@clinica.test`, `lparedes@clinica.test` |
| Dueño de mascota | `dueno@clinica.test` (María López, mascotas Firulais y Misha) |

Jorge Quispe (DNI 41236587) y Rosa Fernández (DNI 70125489) están registrados como propietarios pero no tienen cuenta; sirven para probar "Crear cuenta" con un DNI que la clínica ya tenía.

### 4.8 Lecciones aprendidas
Lo que más trabajo me dio fue la agenda. Las reglas de horario, de cruces y de cancelación con 24 horas tenían muchos casos y al principio se me escapaban algunos. Lo resolví separando cada regla en un método pequeño del modelo `Cita` y escribiendo una prueba para cada una. Los problemas de la zona horaria y de MySQL que no arrancaba me hicieron perder tiempo, aunque no eran errores del código sino del entorno.

Aprendí que poner la validación en clases `FormRequest` deja los controladores mucho más cortos y fáciles de leer. También que las pruebas automáticas dan tranquilidad: cuando cambiaba algo, las corría y sabía enseguida si había roto otra parte. Trabajar con una rama y un pull request por fase me ayudó a ordenarme, y el historial muestra claramente qué hice en cada etapa.

Si siguiera con el proyecto, agregaría el envío de recordatorios por correo, la opción de que el dueño reprograme una cita, reportes de atenciones por veterinario y la posibilidad de subir archivos al historial (análisis o radiografías).

## 5. Conclusiones
Implementé los 20 requerimientos funcionales del análisis reformulado. El sistema reúne propietarios, mascotas, historial clínico, recetas, agenda y recordatorios, y cada tipo de usuario (administrador, veterinario y dueño) entra solo a lo que le corresponde. Las reglas de negocio están cubiertas por 56 pruebas automáticas y por 26 casos de prueba, todos aprobados.

En cuanto a la calidad, el código sigue el patrón MVC de Laravel, las contraseñas se guardan cifradas, cada ruta revisa el rol del usuario y todos los formularios validan los datos con mensajes en español. Además, el proyecto se puede instalar desde un clon nuevo con las migraciones y los datos de prueba, o importando el script SQL.

No quedó ningún requerimiento pendiente. Lo que sí dejé fuera a propósito, por alcance, fue el envío de recordatorios por correo o SMS, la facturación y el inventario. Las mejoras que haría a futuro son las de la sección 4.8.
