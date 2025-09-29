Repositorio de Práctica de PHP y JavaScript

Este repositorio contiene el código de una práctica que demuestra la creación de un sistema básico para gestionar datos de participantes de capacitaciones. La práctica incluye un frontend simple en HTML y PHP para mostrar los datos, JavaScript para manejar las acciones del usuario y un backend en PHP para actualizar la base de datos.

El proyecto es una excelente demostración de las tecnologías y conceptos que se han visto. Sin embargo, hay áreas importantes de mejora, especialmente en la seguridad y la estructura del código.

🚀 Tecnologías utilizadas
PHP: Lógica del servidor para interactuar con la base de datos y generar la vista.

HTML: Estructura de la página y el formulario.

JavaScript: Manejo de la lógica del cliente para enviar datos del formulario sin recargar la página.

MySQL: (Asumiendo) Base de datos para almacenar la información de los participantes y las calificaciones.

📁 Estructura del Proyecto
El código está dividido en varios archivos principales:

Codigo N°1 Estructuras repetitivas.php: Este es el script principal que genera la tabla HTML. Se conecta a la base de datos, extrae una lista de participantes y usa un bucle whilepara crear dinámicamente una fila por cada registro. Contiene campos de entrada para que el usuario pueda modificar la calificación y la certificación.

capacitacionesParticipantesGuardar.php: Este script de backend recibe los datos enviados por el formulario. Su función es actualizar los campos de Calificaciony CodigoCertificacionen la base de datos para cada participante.

save.js: Un archivo JavaScript que contiene las funciones saveMuch()y saveMuchVacaciones(). Estas funciones son las encargadas de capturar el formulario, solicitar una confirmación al usuario y, finalmente, enviar los datos al script capacitacionesParticipantesGuardar.php.

⚠️ Advertencias de Seguridad y Mejoras
Este código fue creado con fines de práctica. NO DEBE SER UTILIZADO EN PRODUCCIÓN SIN CORRECCIONES CRÍTICAS . Se han identificado las siguientes vulnerabilidades y malas prácticas:

Vulnerabilidad de inyección SQL : El script capacitacionesParticipantesGuardar.phpes vulnerable a la inyección SQL. Las consultas se construyen concatenando directamente los valores de $_POST, lo que permite a un atacante ejecutar comandos maliciosos en la base de datos.

Corrección Recomendada : Se debe usar consultas preparadas (Prepared Statements) con extensiones como PDOo mysqlipara separar la lógica de la consulta de los datos y evitar este tipo de ataques.

Falta de Validación : El código no valida ni desinfecta los datos de entrada, lo que puede llevar a errores de ejecución o vulnerabilidades XSS (Cross-Site Scripting).

Lógica en la Vista (Código Espagueti) : La mezcla de PHP y HTML Codigo N°1 Estructuras repetitivas.phphace que el código sea difícil de leer y mantener.

Corrección recomendada : Separar la lógica de negocio (PHP) de la capa de presentación (HTML) utilizando un patrón de diseño como MVC (Modelo-Vista-Controlador).

Este repositorio es una excelente base para aprender sobre los riesgos de seguridad y cómo las buenas prácticas de programación, como las consultas preparadas, pueden mejorar restrictivamente la seguridad y la calidad del código.
