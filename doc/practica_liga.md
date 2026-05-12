\# Documentación Técnica - Liga de Básquetbol



\## Descripción general



El presente proyecto consiste en el desarrollo de una aplicación web para la gestión de una liga de básquetbol. La aplicación está siendo construida con el framework Laravel, utilizando PHP como lenguaje principal y MySQL/MariaDB como sistema de base de datos. El sistema permitirá administrar la información principal de la liga, incluyendo usuarios, equipos, jugadores, partidos, resultados y estadísticas básicas.



La finalidad del proyecto es centralizar la gestión de una liga deportiva en una plataforma web sencilla, organizada y funcional. Además, se busca aplicar buenas prácticas de desarrollo, como el uso de migraciones, controladores, modelos, rutas, vistas y control de versiones mediante Git.



\## Avance inicial



En la primera etapa del desarrollo se creó el proyecto base en Laravel dentro del entorno local de XAMPP. Posteriormente, se configuró la conexión con una base de datos MySQL llamada `liga\_basquetbol`, verificando su funcionamiento mediante la ejecución de migraciones iniciales.



También se implementó el módulo de autenticación de usuarios utilizando Laravel Breeze, lo que permitió habilitar las funcionalidades de registro, inicio de sesión, cierre de sesión y acceso a un panel principal o dashboard. Para comprobar el funcionamiento, se registró un usuario de prueba y se verificó que sus datos fueran almacenados correctamente en la tabla `users` de la base de datos.



Finalmente, se inició el uso de Git como sistema de control de versiones, realizando commits progresivos para registrar los avances del proyecto desde su creación inicial.

