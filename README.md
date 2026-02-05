# 🥊 Apex Combat - Sistema de Gestión de Inventario y Ventas E-commerce

Bienvenido a **Apex Combat**, un proyecto desarrollado para la asignatura de **Bases de Datos**. Se trata de una plataforma dinámica para la gestión de material de deportes de contacto, donde la interfaz visual se conecta con un modelo relacional para administrar productos, stock y categorías.

## 🚀 Características
* **Catálogo Dinámico:** Los productos (guantes, sacos, vendas) se cargan en tiempo real realizando consultas a la base de datos MySQL.
* **Ficha Técnica de Producto:** Visualización detallada de especificaciones extraídas mediante parámetros dinámicos (IDs) desde la BD.
* **Gestión de Stock:** Sistema preparado para actualizar existencias y controlar el inventario de material de combate.
* **Filtrado por Categorías:** Organización lógica de los datos para separar material de Boxeo, MMA y BJJ.
* **Diseño Apex Dark:** Interfaz de alto impacto visual con estética profesional, 100% responsiva y optimizada para la experiencia de usuario (UX).

## 🛠️ Tecnologías utilizadas
* **Frontend:** HTML5, CSS3 (Flexbox, Custom Properties, Animaciones de transición).
* **Backend:** PHP 8.x (Conexión PDO/MySQLi para manejo de datos).
* **Base de Datos:** MySQL (Modelo Relacional) ejecutado en entorno XAMPP/Laragon.
* **Servidor:** Apache.

## 📂 Estructura del Proyecto (Lógica de Datos)
* `conexion.php`: Script centralizado de conexión al servidor de base de datos.
* `index.php`: Landing page que integra el catálogo generado dinámicamente.
* `producto_detalle.php`: Motor de visualización de producto que consulta la tabla maestra por ID.
* `estilos.css`: Arquitectura visual completa (Banner Hero, Grid de productos y Fichas).
* `sql/database.sql`: Script de creación de tablas, relaciones e inserción de datos iniciales.

## 📊 Modelo de Datos (Simulado)
El sistema utiliza una estructura relacional optimizada:
* **Tabla `productos`**: Contiene `id_producto`, `nombre`, `descripcion`, `precio`, `stock` e `imagen_url`.
* **Tabla `categorias`**: Relaciona los productos con su disciplina deportiva específica.



## ⚙️ Instalación
1. Clona este repositorio en tu carpeta `htdocs` de XAMPP.
2. Crea una base de datos llamada `apex_combat` en tu **phpMyAdmin**.
3. Importa el archivo `database.sql` para generar la estructura y los datos de ejemplo.
4. Asegúrate de que el servidor Apache y MySQL estén activos.
5. Accede a `localhost/apex_combat/index.php` desde tu navegador.

---
*Proyecto académico creado para la asignatura de Programación y Bases de Datos - 1er Curso.*
