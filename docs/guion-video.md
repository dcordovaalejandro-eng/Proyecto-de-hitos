# Guion del video

Sistema de Gestión de Clínica Veterinaria. Duración objetivo: **18 minutos** (el máximo es 20; el docente deja de evaluar en el minuto 20).

## Antes de grabar

1. Laragon → *Start All* (MySQL encendido).
2. Datos limpios con fechas de hoy: `php artisan migrate:fresh --seed`.
3. `php artisan serve` y abrir http://localhost:8000 en el navegador.
4. **Grabar antes de las 18:00:** las dos citas de hoy del Dr. Ramírez son a las 18:00 y a las 18:30, y se usan en la demostración.
5. Navegador con zoom al 125 % y editor (VS Code) con letra grande. Grabar a 720p como mínimo.
6. Tener abiertos en VS Code: `routes/web.php`, `app/Http/Middleware/VerificarRol.php`, `app/Http/Requests/CitaRequest.php`, `app/Http/Controllers/MisCitasController.php`, `app/Models/Cita.php`, `resources/views/citas/_campos.blade.php`, `app/Http/Controllers/Veterinario/ConsultaController.php`.
7. Contraseña de todos los usuarios: `password`.

## Resumen

| Minuto | Parte | Qué mostraré o explicaré |
|---|---|---|
| 0:00 | Presentación | Nombre, proyecto, objetivo y tipos de usuario |
| 1:00 | Funcionalidades: visitante y dueño | Login con error, crear cuenta, panel con recordatorios, mascotas, historial, solicitar turno con errores, cancelar |
| 4:00 | Funcionalidades: administrador | Panel, propietarios, validación, agenda (confirmar), recordatorios, personal, error 403 |
| 7:00 | Funcionalidades: veterinario | Agenda del día, atender, consulta, tratamiento, vacuna, receta |
| 10:00 | Código: estructura MVC y seguridad | Carpetas, rutas por rol, middleware, contraseñas cifradas, CSRF |
| 12:30 | Código: funcionalidad 1 | Solicitar turno: ruta → validación → controlador → modelo → BD → vista |
| 15:00 | Código: funcionalidad 2 | Registrar consulta: transacción, cita atendida, peso |
| 17:00 | Cierre | Dificultades, lo pendiente y conclusiones |

## Guion detallado

### 0:00 · Presentación (1 min)
- «Hola, soy David Cordova Alejandro, código 2018210142, del curso Lenguaje de Programación 3.»
- «Presento el Sistema de Gestión de Clínica Veterinaria, una aplicación web hecha con Laravel y MySQL.»
- Objetivo: centralizar en un solo lugar propietarios, mascotas, historial clínico, recetas, citas y recordatorios de vacunas, para que la información no se pierda.
- Tres tipos de usuario: **administrador o recepcionista**, **veterinario** y **dueño de mascota**; cada uno ve solo lo que le corresponde.

### 1:00 · Visitante y dueño de mascota (3 min)
1. **Login con error:** escribir `dueno@clinica.test` con una contraseña equivocada → mensaje «El correo o la contraseña son incorrectos». *(validación y mensaje de error)*
2. **Crear cuenta:** «Crear cuenta» con el DNI `41236587` (Jorge Quispe, que la recepción ya había registrado sin cuenta). Al entrar, ya ve a su perro **Rocky**: el sistema ligó su ficha. Cerrar sesión.
3. Entrar como `dueno@clinica.test` (María López) → mensaje «Bienvenido, María López.».
4. **Panel:** recordatorio de la vacuna antirrábica de Firulais («Próximo») y sus próximas citas.
5. **Mis mascotas** → Firulais → historial: consultas, receta y vacunas. Abrir la receta (se puede imprimir).
6. **Solicitar turno** con errores:
   - Enviar vacío → errores en español junto a cada campo.
   - Elegir un domingo → «La clínica atiende de lunes a sábado.».
   - Elegir al Dr. Carlos Ramírez a las 11:00 del día de la cirugía de Rocky (el siguiente día hábil, de 10:00 a 12:00) → «El veterinario ya tiene una cita en ese horario. Elija otra hora.».
   - Elegir una hora libre → «Solicitud enviada…»; la cita aparece como **Pendiente**.
7. **Mis citas:** la cita de Firulais de hoy a las 18:00 está confirmada y faltan menos de 24 horas, así que no se puede cancelar (no aparece el botón). La solicitud pendiente sí se puede cancelar. *(regla RN-06)*
8. Escribir en la barra `/usuarios` → **error 403** «No tiene permiso para acceder a esta página.». Cerrar sesión.

### 4:00 · Administrador (3 min)
1. Entrar como `admin@clinica.test` → panel con citas de hoy, solicitudes pendientes, recordatorios y totales.
2. **Propietarios:** buscar `Quispe` o `41236587`. Registrar un propietario con DNI `1234` → «El campo DNI debe tener 8 dígitos.»; con el DNI `45678912` → «Ya existe un propietario registrado con ese DNI.».
3. En la ficha de María, **Agregar mascota** vacía → errores; luego llenarla bien → mensaje de éxito.
4. **Agenda:** filtrar por estado «Pendiente», **confirmar** la solicitud que hizo el dueño → pasa a «Confirmada». Mostrar el botón de agendar una cirugía (solo el administrador puede).
5. **Recordatorios:** filtros «Vencidos» y «Próximos» (Bravecto de Rocky vencido, antirrábica de Firulais próxima).
6. **Personal:** crear un veterinario y desactivar otro usuario (el desactivado ya no puede iniciar sesión). Cerrar sesión.

### 7:00 · Veterinario (3 min)
1. Entrar como `veterinario@clinica.test` (Dr. Carlos Ramírez) → **Mi agenda**: las dos consultas de hoy.
2. Pulsar **Atender** en la cita de Firulais → formulario de consulta. Enviar sin diagnóstico → «El campo diagnóstico es obligatorio». Completar motivo, peso y diagnóstico → «Consulta registrada…».
3. Volver a **Mi agenda**: la cita ahora dice **Atendida**.
4. En la consulta: registrar un **tratamiento** y una **vacuna** (próxima dosis antes de la aplicación → error; luego correcta).
5. **Emitir receta:** llenar un medicamento completo y otro solo con el nombre → el error aparece en esa fila; completar → receta numerada lista para imprimir.
6. **Pacientes** → historial de Firulais con la consulta nueva arriba (orden por fecha).

### 10:00 · Código: estructura MVC y seguridad (2 min 30 s)
- Mostrar las carpetas: `app/Models` (**modelo**: datos y reglas), `app/Http/Controllers` (**controlador**: recibe la petición y decide), `resources/views` (**vista**: plantillas Blade), `app/Http/Requests` (validación de cada formulario), `database/migrations` y `database/seeders` (tablas y datos de prueba).
- `routes/web.php`: las rutas están agrupadas con `middleware('auth')` y `middleware('rol:admin')`, `rol:veterinario` y `rol:dueno`.
- `app/Http/Middleware/VerificarRol.php`: si el usuario no tiene el rol, `abort(403)`. Por eso el dueño vio el error 403.
- `app/Models/User.php`: `'password' => 'hashed'` → la contraseña se guarda cifrada con bcrypt. En el login (`AuthController::iniciarSesion`) solo entran usuarios activos.
- Las vistas usan `@csrf` en cada formulario (protección contra envíos falsos) y Blade escapa el texto con `{{ }}`.

### 12:30 · Código: funcionalidad 1, solicitar turno (2 min 30 s)
Recorrido de lo que pasó al pedir el turno en el minuto 1:
1. **Ruta:** `routes/web.php` → `Route::post('mis-citas', [MisCitasController::class, 'store'])` dentro del grupo `rol:dueno`.
2. **Validación:** `app/Http/Requests/CitaRequest.php`
   - `rules()`: campos obligatorios; la mascota debe ser del dueño (`Rule::in` con sus mascotas) y el dueño solo pide consultas.
   - `after()`: llama a `Cita::errorDeHorario()` (RN-03) y a `Cita::hayCruce()` (RN-04). Si algo falla, Laravel vuelve al formulario con los errores.
3. **Modelo:** `app/Models/Cita.php`
   - `errorDeHorario()`: fecha futura, lunes a sábado, de 08:00 a 20:00.
   - `hayCruce()`: **consulta a la base de datos**: busca citas pendientes o confirmadas del mismo veterinario donde `inicio < fin nuevo` y `fin > inicio nuevo`.
4. **Controlador:** `MisCitasController::store()` → `Cita::create(... + estado pendiente)` (INSERT en la tabla `citas`) y redirige con el mensaje de éxito.
5. **Vista:** `resources/views/citas/_campos.blade.php` muestra cada error con `@error(...)` y conserva lo escrito con `old(...)`; `layouts/app.blade.php` muestra el mensaje de éxito.

### 15:00 · Código: funcionalidad 2, registrar consulta (2 min)
1. **Ruta:** `Route::post('pacientes/{mascota}/consultas', ...)` en el grupo `rol:veterinario`.
2. **Validación:** `ConsultaRequest` (motivo y diagnóstico obligatorios, peso numérico).
3. **Controlador:** `Veterinario/ConsultaController::store()`
   - `citaPorAtender()`: la cita debe ser de esa mascota, del veterinario que inició sesión y estar confirmada; si no, 404.
   - `DB::transaction(...)`: guarda la consulta con la fecha actual y el veterinario de la sesión, cambia la cita a «atendida» (RF-16) y actualiza el peso de la mascota. Si algo falla, no se guarda nada a medias.
4. **Modelo:** relaciones `Mascota::consultas()` y `Consulta::cita()`.
5. **Vista:** redirige al detalle de la consulta con «Consulta registrada…».
6. *(Opcional, 20 s)* Ejecutar `php artisan test` → 56 pruebas aprobadas.

### 17:00 · Cierre (1 min)
- **Dificultades:** las reglas de la agenda (horario, cruces y cancelación con 24 horas), la zona horaria (Laravel venía en UTC y se cambió a `America/Lima`) y MySQL que no iniciaba en Laragon.
- **Pendiente:** se implementaron los 20 requerimientos. Quedan fuera del alcance el envío de recordatorios por correo, la facturación y el inventario.
- **Conclusión:** el patrón MVC, la validación con `FormRequest` y las pruebas automáticas permitieron construir el sistema por fases, con cada fase en su rama y su pull request.
- «Gracias.»

## Después de grabar
1. Subir a YouTube como «no listado» (o a Google Drive con acceso «cualquier persona con el enlace»).
2. Abrir el enlace en una ventana de incógnito para comprobar que no pide permisos.
3. Poner el enlace en la portada del Word (`docs/informe.docx`) y en `docs/informe.md` (fila «Video»).
