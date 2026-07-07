# CRUD de Productos con Fetch API, PHP OOP y MySQL

## Universidad Tecnológica de Panamá

**Facultad de Ingeniería en Sistemas Computacionales**

### Desarrollo de Software VII

**Laboratorio Práctico: CRUD - API Fetch y MySQL (Guardar, Editar, Buscar y Eliminar)**

**Estudiantes:** Idianeth Hanna y Gabriel Ah Chu 
**Profesor(a):** Ing. Irina Fong  
**Semestre:** I Semestre 2026  

---

# Descripción del Proyecto

Este proyecto consiste en el desarrollo de una aplicación web bajo la arquitectura cliente-servidor para la gestión automatizada de inventario de productos. 

La aplicación permite realizar operaciones CRUD asíncronas utilizando:
* **Fetch API** para la comunicación fluida sin recargar la página.
* **PHP Orientado a Objetos (OOP)** y patrón estructural en el backend.
* **MySQL** con conexiones seguras mediante la interfaz **PDO**.
* **JSON** como formato estándar y ligero de intercambio de datos.
* **Bootstrap 5** y **SweetAlert2** para una interfaz moderna, responsiva y altamente intuitiva.

---

# Objetivos

## Objetivo General
Implementar una aplicación web dinámica integrando peticiones asíncronas mediante Fetch API y un backend desarrollado en PHP OOP conectado a MySQL.

## Objetivos Específicos
* Utilizar Fetch API para la comunicación asíncrona bidireccional entre cliente y servidor.
* Implementar programación orientada a objetos en PHP mediante clases controladoras y de abstracción.
* Utilizar PDO con sentencias preparadas para mitigar riesgos de seguridad como la inyección SQL.
* Aplicar validaciones estrictas de datos tanto en el cliente (JavaScript) como en el servidor (PHP).
* Retornar respuestas estructuradas en formato JSON (`success`, `message`, `errors`, `accion`).
* Mostrar alertas dinámicas y estéticas mediante SweetAlert2 para el control de flujos de éxito y errores de validación.

---

# Tecnologías Utilizadas

| Tecnología  | Descripción                                 |
| ----------- | ------------------------------------------- |
| HTML5       | Estructura semántica de la aplicación       |
| CSS3        | Estilos personalizados                      |
| Bootstrap 5 | Diseño responsivo y componentes de UI       |
| JavaScript  | Lógica del lado del cliente y promesas      |
| Fetch API   | Consumo de endpoints de forma asíncrona     |
| PHP 8.x     | Procesamiento lógico del backend            |
| PDO         | Capa de abstracción y conexión segura a BD  |
| MySQL       | Sistema de gestión de base de datos         |
| SweetAlert2 | Modales interactivos para notificaciones    |

---

# Estructura del Proyecto

```text
CRUD_PRODUCTOS
│
├── index.php
├── script.js
├── registrar.php
│
└── Modelo
    ├── conexion.php
    └── Productos.php

```

---

# Base de Datos

## Creación del Esquema Relacional

```sql
CREATE DATABASE productosdb;

USE productosdb;

CREATE TABLE productos(
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL,
    producto VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL
);

```

---

# Funcionalidades Implementadas

## 1. Registrar / Guardar Producto

Permite insertar nuevos registros en la base de datos de manera asíncrona. Realiza una validación previa en el servidor para evitar que se guarden campos vacíos o con formatos incorrectos.

### Evidencia
![Guardar Producto](img/guardar%20.png)

## 2. Buscar Producto

Filtra y localiza productos en tiempo real mediante la coincidencia de caracteres con el código o nombre del producto, renderizando la tabla dinámicamente mediante manipulación del DOM.

### Evidencia
![Buscar Producto](img/buscar.png)

## 3. Modificar / Editar Producto

Carga los datos del elemento seleccionado directamente en el formulario con un efecto de scroll suave. Al procesar la actualización, valida que no ocurran colisiones de códigos y mantiene actualizados los datos en tiempo real.

### Evidencia

![Modificar Producto](img/modificar.png)

## 4. Eliminar Producto

Remueve registros de la base de datos de forma segura. Incorpora un modal de confirmación estética de SweetAlert2 para evitar eliminaciones accidentales por parte del usuario, asegurando una gran experiencia de usuario (UX).

### Evidencia
![Alerta Eliminar](img/eliminar%20adver.png)

![Eliminar Producto](img/eliminar.png)

---

# Validaciones e Integridad de Datos

## Validaciones del Cliente (JavaScript)

* Comprobación de campos obligatorios vacíos antes de realizar la petición Fetch.
* Restricción nativa para impedir precios menores o iguales a cero directamente en las propiedades del formulario.
* Manejo centralizado de las respuestas de éxito utilizando modales informativos

## Validaciones del Servidor (PHP)

* Sanitización y limpieza de cadenas mediante la función `trim()`.
* Control estricto de tipos de datos en la clase de negocio (`float`, `int`).
* Manejo seguro de errores mediante bloques `try-catch` y respuestas HTTP unificadas en formato JSON.


# Estructura de Respuestas JSON

### Ejemplo de respuesta exitosa:

```json
{
  "success": true,
  "message": "Producto modificado correctamente.",
  "accion": "modificar"
}

```

### Ejemplo de respuesta con errores de validación:

```json
{
  "success": false,
  "message": "Errores de validación.",
  "errors": [
    "El precio debe ser mayor a 0.",
    "La cantidad no puede ser negativa."
  ]
}

```

---

# Conclusión

Durante el desarrollo de este laboratorio se logró implementar exitosamente una aplicación web CRUD para la gestión de productos utilizando Fetch API, PHP Orientado a Objetos y MySQL. A través de este proyecto se comprendió a fondo el funcionamiento de la comunicación asíncrona entre el cliente y el servidor, permitiendo enviar y recibir información sin necesidad de recargar la página, lo que optimiza significativamente la experiencia de usuario (UX).

Además, se aplicaron buenas prácticas de programación mediante el uso de clases modulares, la implementación del patrón de diseño estructural en la conexión, validaciones robustas de datos y conexiones seguras a la base de datos utilizando PDO, lo que contribuye directamente a la seguridad contra ataques informáticos comunes como la inyección SQL. El uso estructurado de respuestas en formato JSON facilitó el intercambio de datos bidireccional de manera limpia, organizada y eficiente.

Finalmente, se fortalecieron competencias clave en el manejo de interfaces dinámicas con Bootstrap 5, manipulación del DOM en JavaScript y la arquitectura cliente-servidor, logrando un sistema escalable, limpio y completamente alineado con los estándares del desarrollo web moderno.

---

# Anexos (Capturas de Pantalla)

## Captura General de la Interfaz

![Interfaz](img/Interfaz.png)


# Autor

**Idianeth Hanna y Gabriel Ah Chu** Desarrollo de Software VII

*Universidad Tecnológica de Panamá* *2026*

```

```