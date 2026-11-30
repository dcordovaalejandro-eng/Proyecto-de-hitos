# Sistema de Gestión de Clínica Veterinaria

Aplicación web en **Laravel 13 (PHP 8.3) + MySQL 8.4** con tres tipos de usuario:
administrador/recepcionista, veterinario y dueño de mascota.

## Instalación

**Requisitos:** PHP 8.3, Composer y MySQL 8 (por ejemplo, con [Laragon](https://laragon.org)). No hace falta Node: los estilos se cargan con Bootstrap por CDN.

1. Clonar el repositorio y entrar a la carpeta:
   ```
   git clone https://github.com/dcordovaalejandro-eng/Proyecto-de-hitos.git
   cd Proyecto-de-hitos
   ```
2. Instalar las dependencias y crear el archivo de configuración:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
   En `.env` revisar `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` (por defecto: `clinica_veterinaria`, `root`, sin contraseña).
3. Crear la base de datos con sus tablas y datos de prueba. Hay dos formas:
   - Con Laravel (recomendado, las fechas de citas y vacunas quedan relativas a hoy):
     ```
     php artisan migrate --seed
     ```
     Si la base no existe, Laravel pregunta si quiere crearla.
   - Con el script SQL: `mysql -u root < database/clinica_veterinaria.sql`
4. Iniciar el servidor y abrir http://localhost:8000
   ```
   php artisan serve
   ```
5. Pruebas automáticas (usan SQLite en memoria, no tocan la base MySQL):
   ```
   php artisan test
   ```

### Usuarios de prueba

Todas las cuentas usan la contraseña `password` (son solo datos de prueba).

| Rol | Correo |
|---|---|
| Administrador/recepcionista | `admin@clinica.test` |
| Veterinario | `veterinario@clinica.test` |
| Veterinaria | `lparedes@clinica.test` |
| Dueña de mascota | `dueno@clinica.test` |

Los propietarios Jorge Quispe (DNI 41236587) y Rosa Fernández (DNI 70125489) no tienen cuenta: pueden crearla en "Crear cuenta" con su DNI y verán sus mascotas.

## Enunciado

Las clínicas veterinarias manejan diariamente información crítica sobre pacientes animales,
historiales médicos, citas y tratamientos. Sin un sistema centralizado, esta información
puede perderse o resultar inaccesible en momentos clave. Software como VetPraxis o
VetCloud son ejemplos de soluciones diseñadas para este sector.

La aplicación permite registrar propietarios y sus mascotas con historial clínico detallado,
gestionar la agenda de consultas y cirugías, emitir recetas digitales y registrar los
tratamientos administrados. Los veterinarios pueden consultar el historial completo de cada
paciente antes de una cita, mientras que los dueños pueden solicitar turnos y recibir
recordatorios de vacunación o desparasitación.
