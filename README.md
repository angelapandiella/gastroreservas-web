# GastroReservas

## Descripción
GastroReservas es un proyecto de backend desarrollado en PHP y MySQL como práctica del módulo de entorno servidor.  
El objetivo del proyecto es crear un sistema sencillo para gestionar reservas en restaurantes, aplicando conceptos de bases de datos, sesiones, roles de usuario y comunicación con una API.

---

## Objetivos del proyecto
Con este proyecto se han trabajado los siguientes conceptos:

- Diseño de una base de datos relacional.
- Registro y login de usuarios con contraseñas encriptadas.
- Gestión de sesiones para mantener al usuario autenticado.
- Control de acceso según el rol del usuario (cliente o administrador).
- Creación de una API REST para gestionar reservas.
- Envío y recepción de datos en formato JSON.
- Uso de peticiones AJAX para interactuar con el backend sin recargar la página.

---

## Tecnologías utilizadas
- PHP
- MySQL
- PDO
- Apache (XAMPP)
- JSON
- JavaScript (Fetch API)

---


---

## Base de datos
La base de datos se llama `gastroreservas` y está formada por tres tablas:

- **usuarios**: guarda los usuarios registrados, su contraseña encriptada y su rol.
- **restaurantes**: guarda la información de los restaurantes.
- **reservas**: guarda las reservas realizadas por los clientes.

Las tablas están relacionadas mediante claves foráneas para asegurar la coherencia de los datos.

---

## Usuarios y roles
Existen dos tipos de usuarios:

- **Cliente**: puede realizar reservas en los restaurantes.
- **Administrador**: puede consultar las reservas de los restaurantes que gestiona.

El rol del usuario se guarda en la sesión tras el login.

---

## Autenticación y sesiones
- El registro de usuarios utiliza `password_hash()` para guardar las contraseñas de forma segura.
- El login verifica la contraseña con `password_verify()`.
- Tras iniciar sesión, se crea una sesión PHP que permite acceder a las zonas protegidas del sistema.

---

### Archivo login_form.php
Se incluye un formulario básico de login para poder probar el sistema desde el navegador durante el desarrollo.  
Este archivo sirve únicamente como apoyo para comprobar el funcionamiento del backend.

---

## API de reservas
El proyecto incluye una API REST para gestionar las reservas:

- **GET /api/reservas.php?restaurante_id=X**  
  Devuelve las reservas de un restaurante. Solo puede acceder un usuario administrador.

- **POST /api/reservas.php**  
  Permite crear una nueva reserva enviando los datos en formato JSON.  
  Solo pueden acceder usuarios que hayan iniciado sesión.

---

## Comunicación AJAX
Para probar el funcionamiento del backend, se realizan peticiones AJAX utilizando `fetch`, enviando y recibiendo datos en formato JSON sin recargar la página.

---

## Seguridad
Durante el desarrollo se han aplicado varias medidas de seguridad:

- Contraseñas encriptadas.
- Uso de consultas preparadas con PDO.
- Control de acceso mediante sesiones.
- Restricción de acciones según el rol del usuario.

---

## Conclusión
Este proyecto permite aplicar de forma práctica los conceptos vistos en clase sobre PHP, bases de datos, sesiones y APIs, simulando el funcionamiento básico de un sistema real de reservas.


