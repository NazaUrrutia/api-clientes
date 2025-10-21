Proyecto de Clientes
El objetivo de este desarrollo fue crear una API REST que permita realizar un ABM (Alta, Baja y Modificación) sobre una tabla de clientes.
La solución fue implementada en PHP utilizando XAMPP como entorno local y MySQL como motor de base de datos.

1. Diseño de la base de datos
Se creó una base de datos llamada db_clientes que contiene una única tabla llamada clientes.
Esta tabla almacena los datos básicos de cada cliente, con los siguientes campos:
-- Creamos la base de datos 
CREATE DATABASE IF NOT EXISTS db_clientes
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

-- Creamos la tabla de clientes
USE db_clientes;
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE,
    cuit VARCHAR(20) NOT NULL,
    domicilio VARCHAR(150),
    telefono VARCHAR(30) NOT NULL,
    email VARCHAR(100) NOT NULL
);

 Insertamos datos de pruebas para verificar el correcto funcionamiento de la API.

INSERT INTO clientes (nombres, apellidos, fecha_nacimiento, cuit, domicilio, telefono, email)
VALUES
('Nazarena', 'Urrutia', '2000-05-12', '20-42652015-5', 'Calle 151', '2995883295', 'nazarenaurrutia@gmail.com'),
('Daniel', 'Perez', '1995-02-25', '27-98765432-1', 'Calle 151', '2993333333', 'daniel@gmail.com');
('Kumi', 'Perez', '2025-06-15', '27-12345679-1', 'Calle 151', '2991111131', 'kumi@gmail.com');


 2. Desarrollo de la API
La API fue desarrollada en PHP nativo, con una estructura simple y modular:
•  db.php: gestiona la conexión con la base de datos mediante PDO, garantizando compatibilidad con distintos motores (MySQL, SQL Server, PostgreSQL, etc.). Incluye manejo de errores mediante excepciones y configuración de codificación UTF-8.
•  clientes.php: archivo principal de la API, donde se implementan todos los endpoints REST (GET, POST, PUT y DELETE) correspondientes al ABM de clientes. Contiene la lógica principal de negocio: obtención de registros, búsqueda, inserción y actualización.
•  helpers.php: concentra las funciones auxiliares reutilizables, lo que permite mantener el código ordenado y modular.
Incluye:
validateCliente($data): valida que los campos obligatorios estén completos (nombres, apellidos, cuit, telefono, email) y verifica el formato de email, fecha_nacimiento (YYYY-MM-DD) y CUIT (XX-XXXXXXXX-X).
jsonResponse($status, $message, $data): unifica todas las respuestas en formato JSON estándar, facilitando el consumo desde Postman o frontends.
logError($message): registra errores y excepciones en el archivo logs/api_errors.log junto con la fecha y hora para facilitar la trazabilidad.
• .htaccess: permite manejar URLs limpias y redirecciones automáticas, evitando exponer la ruta completa del script PHP en los endpoints.


 3. Endpoints implementados
Se implementaron los siguientes métodos en estilo RESTful:
Método HTTP	Endpoint Descripción
GET	 - http://localhost/api_clientes/clientes.php	- Obtiene todos los registros (GetAll)
GET	 - http://localhost/api_clientes/clientes.php?id=1	- Obtiene un registro específico por su ID (Get)
GET	 - http://localhost/api_clientes/clientes.php?search=nazarena	- Busca clientes por nombre (Search)
POST - http://localhost/api_clientes/clientes.php	- Inserta un nuevo registro (Insert)
PUT	 - http://localhost/api_clientes/clientes.php?id=1	- Actualiza un cliente existente  (Update)


Cada método devuelve la información en formato JSON, lo que permite su consumo desde aplicaciones web o móviles.

 4. Pruebas
La API fue probada utilizando Postman, ejecutando los distintos métodos con datos reales.
Los resultados fueron los esperados, confirmando que cada operación se ejecuta correctamente contra la base de datos.
Este ejercicio demuestra el manejo de conexiones a bases de datos, manipulación de datos con PHP y la creación de endpoints REST para operaciones CRUD.



5. Ejecución en entorno local (XAMPP)
Requisitos previos
•	XAMPP instalado (Apache y MySQL activos)
•	Postman o Insomnia para pruebas
•	PHP 8 o superior

 Pasos para ejecutar
1.	Clonar el repositorio en tu entorno local:
git clone https://github.com/NazaUrrutia/api-clientes.git

2.	Mover la carpeta al directorio de XAMPP:
C:\xampp\htdocs\api_clientes

3.	Iniciar Apache y MySQL desde el panel de XAMPP.

4.	Crear la base de datos:
- Abrir http://localhost/phpmyadmin
- Pegar y ejecutar el script SQL del punto.
5.	Probar la API:
•	En el navegador:
http://localhost/api_clientes/clientes.php
•	O desde Postman para probar los métodos GET, POST, PUT, DELETE.
