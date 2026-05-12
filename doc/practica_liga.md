# Documentación Técnica - Liga de Básquetbol

## Descripción general

Este proyecto consiste en una aplicación web desarrollada con Laravel para la gestión de una liga de básquetbol. El sistema permite administrar equipos, jugadores y partidos mediante una interfaz web protegida por autenticación de usuarios. Se utiliza PHP como lenguaje principal, Laravel como framework de desarrollo y MySQL/MariaDB como sistema de base de datos.

La aplicación fue desarrollada en un entorno local con XAMPP, Composer, Node.js y Git. Además, se implementó Laravel Breeze para manejar el registro, inicio de sesión, cierre de sesión y acceso al panel principal del sistema.

## Arquitectura del proyecto

El proyecto sigue el patrón MVC propio de Laravel. Los modelos representan las entidades principales del sistema: `Team`, `Player` y `Game`. Los controladores `TeamController`, `PlayerController` y `GameController` contienen la lógica para listar, crear, editar, visualizar y eliminar registros. Las vistas fueron construidas con Blade y se encuentran organizadas en carpetas como `teams`, `players` y `games`.

Las rutas principales fueron definidas en el archivo `routes/web.php` usando recursos de Laravel mediante `Route::resource`, lo que permitió crear rápidamente las rutas necesarias para cada CRUD.

## Base de datos y relaciones

La base de datos utilizada se llama `liga_basquetbol`. Se crearon migraciones para las tablas `teams`, `players` y `games`.

La tabla `teams` almacena información del equipo, como nombre, ciudad, entrenador y descripción. La tabla `players` almacena los datos de cada jugador y contiene una llave foránea `team_id`, lo que permite asociar cada jugador a un equipo. La tabla `games` registra los partidos, relacionando un equipo local y un equipo visitante mediante `home_team_id` y `away_team_id`.

En los modelos se configuraron relaciones Eloquent. Un equipo tiene muchos jugadores, un jugador pertenece a un equipo y un partido pertenece a dos equipos: local y visitante.

## Funcionalidades implementadas

El sistema permite registrar e iniciar sesión con usuarios autenticados. Después del login, el usuario accede a un dashboard con un resumen general de la liga, mostrando la cantidad de equipos, jugadores, partidos y partidos jugados.

También se implementó el CRUD completo de equipos, jugadores y partidos. En equipos se puede registrar el nombre, ciudad, entrenador y descripción. En jugadores se puede seleccionar el equipo, registrar nombres, apellidos, número, posición y edad. En partidos se puede seleccionar equipo local, equipo visitante, fecha, hora, lugar, marcador y estado del partido.

Además, se agregaron enlaces de navegación para acceder fácilmente a Equipos, Jugadores y Partidos desde el menú principal.

## Datos de prueba

Se creó un seeder llamado `LeagueSeeder`, el cual inserta equipos, jugadores y partidos de ejemplo. Esto permite probar el sistema rápidamente después de ejecutar el comando `php artisan migrate:fresh --seed`.

## Control de versiones

Durante el desarrollo se utilizó Git como sistema de control de versiones. Se realizaron commits progresivos para evidenciar el avance del proyecto, incluyendo la creación del proyecto Laravel, configuración de base de datos, autenticación, modelos, migraciones, seeders, CRUDs y dashboard.

## Problemas encontrados

Uno de los problemas iniciales fue la configuración del entorno local, especialmente la activación de extensiones de PHP como `zip`, la instalación de Git y Node.js, y la configuración correcta de Laravel con MySQL en lugar de SQLite. Estos problemas se resolvieron ajustando el archivo `php.ini`, instalando las herramientas necesarias y configurando correctamente el archivo `.env`.

## Conclusión

El proyecto cumple con las funcionalidades principales solicitadas para gestionar una liga de básquetbol: autenticación, administración de equipos, jugadores, partidos, resultados y visualización básica de información general desde el dashboard.