# Casos de prueba

Sistema de Gestión de Clínica Veterinaria. Formato del Anexo E del hito final.

## Cómo se probó

- **Pruebas automáticas:** 56 pruebas de PHPUnit en `tests/Feature/`, que se ejecutan con `php artisan test` sobre una base SQLite en memoria (no tocan la base MySQL). Las pruebas de agenda y recordatorios fijan la fecha actual para que el resultado no dependa del día en que se ejecutan.
- **Pruebas manuales en el navegador:** cada funcionalidad se recorrió con los usuarios de prueba sobre la base MySQL cargada con `php artisan migrate:fresh --seed`.
- **Resultado de la última ejecución (30/11/2026):** 56 pruebas aprobadas, 199 verificaciones, 0 fallos.

## Casos de prueba principales

La columna «Verificación» indica la prueba automática que cubre el caso y si además se comprobó a mano en el navegador.

| N.º | Caso de prueba | Pasos | Esperado / obtenido | Estado | Verificación |
|---|---|---|---|---|---|
| CP-01 | Iniciar sesión con datos correctos (RF-01) | Entrar a `/login` con `admin@clinica.test` / `password` | Entra al panel de administración con el mensaje «Bienvenido, Ana Torres.» / Igual al esperado | Aprobado | `AutenticacionTest::test_usuario_inicia_sesion_con_datos_correctos` + navegador |
| CP-02 | Iniciar sesión con contraseña incorrecta (RF-01) | Escribir un correo válido y una contraseña equivocada | Se queda en el login con el error «El correo o la contraseña son incorrectos…» y no inicia sesión / Igual al esperado | Aprobado | `AutenticacionTest::test_login_con_contrasena_incorrecta_muestra_error` |
| CP-03 | Usuario desactivado no puede entrar (RF-03) | El administrador desactiva a un veterinario; ese veterinario intenta iniciar sesión | No inicia sesión y ve el mensaje de error / Igual al esperado | Aprobado | `AutenticacionTest::test_usuario_desactivado_no_puede_iniciar_sesion`, `GestionPersonalTest::test_admin_desactiva_un_usuario` |
| CP-04 | Acceso a una página de otro rol (RNF-02) | Con la sesión del veterinario o del dueño, abrir `/usuarios` o `/propietarios` | Página «403 — No tiene permiso para acceder a esta página» / Igual al esperado | Aprobado | `GestionPersonalTest::test_veterinario_y_dueno_no_acceden_a_la_gestion_de_personal`, `PropietariosMascotasTest::test_veterinario_y_dueno_no_gestionan_propietarios` + navegador |
| CP-05 | Contraseña guardada cifrada (RNF-01) | Crear un usuario y revisar la columna `password` en la base | Se guarda un hash bcrypt, nunca el texto escrito / Igual al esperado | Aprobado | `AutenticacionTest::test_la_contrasena_se_guarda_cifrada` |
| CP-06 | Registrar propietario con DNI inválido o repetido (RF-04, RN-02) | Registrar un propietario con DNI `1234`; luego con un DNI que ya existe | Error «El campo DNI debe tener 8 dígitos.» y «Ya existe un propietario registrado con ese DNI.»; no se guarda / Igual al esperado | Aprobado | `PropietariosMascotasTest::test_dni_debe_tener_8_digitos_y_ser_unico` |
| CP-07 | Buscar propietario por DNI o nombre (RF-04) | En «Propietarios», buscar `41236587` y luego `Quispe` | Solo aparece Jorge Quispe Mamani / Igual al esperado | Aprobado | `PropietariosMascotasTest::test_busqueda_por_dni_o_nombre` + navegador |
| CP-08 | Registrar mascota con datos inválidos (RF-05) | En la ficha del propietario, «Agregar mascota» y enviar el formulario vacío, o con fecha de nacimiento futura y peso negativo | Errores en español junto a cada campo; no se guarda / Igual al esperado | Aprobado | `PropietariosMascotasTest::test_mascota_con_datos_invalidos_muestra_errores` + navegador |
| CP-09 | Registro del dueño con un DNI ya cargado por la recepción (RF-02) | En «Crear cuenta», registrarse con el DNI 41236587 | Se crea la cuenta, se liga la ficha existente y el dueño ve a Rocky en su panel / Igual al esperado | Aprobado | `RegistroDuenoTest::test_registro_liga_la_ficha_creada_por_la_recepcion` + navegador |
| CP-10 | El dueño intenta ver una mascota ajena (RF-06, RN-10) | Con la sesión de María, abrir `/mis-mascotas/{id}` de una mascota de otro propietario | Página 403 / Igual al esperado | Aprobado | `RegistroDuenoTest::test_dueno_solo_ve_sus_mascotas` + navegador |
| CP-11 | Registrar consulta sin datos obligatorios (RF-07) | El veterinario abre «Nueva consulta» y envía sin motivo ni diagnóstico | Errores «El campo motivo es obligatorio» y «El campo diagnóstico es obligatorio»; no se guarda / Igual al esperado | Aprobado | `HistorialClinicoTest::test_consulta_sin_motivo_ni_diagnostico_muestra_errores` |
| CP-12 | Historial ordenado por fecha (RF-08) | El veterinario abre el historial de una mascota con dos consultas | La consulta más reciente aparece primero / Igual al esperado | Aprobado | `HistorialClinicoTest::test_historial_muestra_las_consultas_de_la_mas_reciente_a_la_mas_antigua` + navegador |
| CP-13 | Emitir receta con una fila incompleta (RF-10) | Llenar el primer medicamento completo y en la segunda fila solo el nombre | Errores «Indique la dosis / la frecuencia / la duración» en la segunda fila; no se guarda / Igual al esperado | Aprobado | `HistorialClinicoTest::test_receta_sin_medicamentos_o_incompleta_se_rechaza` + navegador |
| CP-14 | La receta no se puede modificar (RN-08) | Enviar una petición `PUT /recetas/{id}` | Respuesta 405 (no existe la ruta de edición) / Igual al esperado | Aprobado | `HistorialClinicoTest::test_las_recetas_no_tienen_ruta_de_edicion` |
| CP-15 | El dueño ve sus recetas pero no las ajenas (RF-11, RN-10) | Con la sesión de María, abrir su receta N.º 000001 y luego una receta de Rocky | Ve e imprime la suya; la ajena da 403 / Igual al esperado | Aprobado | `HistorialClinicoTest::test_dueno_ve_el_historial_y_las_recetas_solo_de_sus_mascotas` + navegador |
| CP-16 | Solo el veterinario registra información clínica (RN-07) | Con la sesión del administrador o del dueño, enviar una consulta o una vacuna | Respuesta 403; no se guarda nada / Igual al esperado | Aprobado | `HistorialClinicoTest::test_solo_el_veterinario_registra_informacion_clinica`, `RecordatoriosTest::test_solo_el_veterinario_registra_vacunas_y_solo_el_admin_ve_todos_los_recordatorios` |
| CP-17 | Cita fuera del horario de atención (RN-03) | Agendar una cita un domingo, en una hora ya pasada o una cirugía a las 19:00 | Error junto al campo hora («La clínica atiende de lunes a sábado.», «…fecha y hora futuras.», «…entre las 08:00 y las 20:00.») / Igual al esperado | Aprobado | `AgendaTest::test_cita_fuera_del_horario_de_atencion_se_rechaza` |
| CP-18 | Cita que se cruza con otra del mismo veterinario (RN-04) | El dueño pide turno con el Dr. Ramírez a las 11:00 del día de su cirugía de 10:00 a 12:00 | Error «El veterinario ya tiene una cita en ese horario. Elija otra hora.»; a las 12:00 sí se acepta / Igual al esperado | Aprobado | `AgendaTest::test_un_veterinario_no_puede_tener_citas_que_se_crucen` + navegador |
| CP-19 | Solicitud del dueño y confirmación (RF-13, RF-14, RN-05) | El dueño solicita un turno; el administrador lo confirma desde «Agenda» | La solicitud nace «Pendiente» y pasa a «Confirmada» / Igual al esperado | Aprobado | `AgendaTest::test_dueno_solicita_un_turno_que_nace_pendiente`, `AgendaTest::test_admin_confirma_y_rechaza_solicitudes_pendientes` + navegador |
| CP-20 | Cancelación con menos de 24 horas (RN-06) | El dueño intenta cancelar una cita confirmada que es dentro de 23 horas | Mensaje «No se puede cancelar: las citas confirmadas se cancelan con al menos 24 horas de anticipación.»; en la lista no aparece el botón / Igual al esperado | Aprobado | `AgendaTest::test_dueno_cancela_segun_la_regla_de_24_horas` + navegador |
| CP-21 | Atender una cita desde la agenda (RF-15, RF-16) | El veterinario abre su agenda del día, pulsa «Atender» y registra la consulta | La consulta se guarda y la cita pasa a «Atendida» / Igual al esperado | Aprobado | `AgendaTest::test_al_registrar_la_consulta_la_cita_pasa_a_atendida` + navegador |
| CP-22 | Vacuna con próxima dosis anterior a la aplicación (RF-17) | Registrar una vacuna con la próxima dosis antes de la fecha de aplicación | Error «La próxima dosis debe ser posterior a la fecha de aplicación.» / Igual al esperado | Aprobado | `RecordatoriosTest::test_la_proxima_dosis_debe_ser_posterior_a_la_aplicacion` |
| CP-23 | Recordatorios próximos y vencidos (RN-09) | Registrar dosis con próxima fecha en 23 días, vencida hace 7 días, en 2 meses y sin fecha | Solo las dos primeras generan recordatorio: «Próximo» y «Vencido» / Igual al esperado | Aprobado | `RecordatoriosTest::test_recordatorio_proximo_y_vencido_segun_la_fecha` + navegador |
| CP-24 | Una dosis nueva quita el recordatorio (RN-09) | Registrar una triple felina vencida y luego una nueva dosis del mismo producto | La vencida deja de aparecer como recordatorio; otro producto sí sigue apareciendo / Igual al esperado | Aprobado | `RecordatoriosTest::test_una_dosis_posterior_del_mismo_producto_quita_el_recordatorio` |
| CP-25 | Recordatorios del dueño y del administrador (RF-18, RF-19) | Entrar como María y como administradora | María ve solo los de Firulais; la administradora ve los de todos y puede filtrar por vencidos o próximos / Igual al esperado | Aprobado | `RecordatoriosTest::test_dueno_ve_en_su_panel_solo_los_recordatorios_de_sus_mascotas`, `RecordatoriosTest::test_admin_ve_y_filtra_los_recordatorios_de_todos` + navegador |
| CP-26 | Vista en un celular de 360 px (RNF-05) | Abrir la agenda del administrador con una pantalla de 360 × 740 | La página no se desborda; el menú se pliega y las tablas se desplazan dentro de su tarjeta / Igual al esperado | Aprobado | Navegador |

## Lista completa de pruebas automáticas

| Archivo | Requerimientos | Pruebas |
|---|---|---|
| `AutenticacionTest` | RF-01, RF-20, RNF-01, RNF-02 | 8 |
| `GestionPersonalTest` | RF-03 | 7 |
| `PropietariosMascotasTest` | RF-04, RF-05, RN-02 | 7 |
| `RegistroDuenoTest` | RF-02, RF-06, RN-10 | 4 |
| `HistorialClinicoTest` | RF-07 a RF-11, RN-07, RN-08, RN-10 | 10 |
| `AgendaTest` | RF-12 a RF-16, RN-03 a RN-06 | 13 |
| `RecordatoriosTest` | RF-17 a RF-19, RN-09 | 7 |
| **Total** | | **56** |
