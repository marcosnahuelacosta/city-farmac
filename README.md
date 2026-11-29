# City Farmac - Instancia 2 (Base de Datos y ABM del Catálogo)

**Carrera:** Producción Web / Análisis de Sistemas  
**Institución:** Escuela Da Vinci  
**Materia:** Proyecto Producción Web  
**Cliente:** City Farmac (Cadena de farmacias y perfumerías)  
**Modalidad:** Individual / En pareja  

---

## 1. Descripción del Proyecto

Esta segunda instancia evoluciona el maquetado de la Instancia 1 incorporando persistencia relacional en **MySQL/MariaDB**, acceso a datos mediante **PDO con sentencias preparadas** separado en clases **Model** por entidad, ABM completo del catálogo en el panel de administración, moderación de comentarios y renderizado dinámico del sitio público.

---

## 2. Configuración de Ruta Base y Entorno

El proyecto centraliza el nombre del sitio y la detección de rutas relativas/absolutas dinámicas en un único archivo de configuración:

- **Archivo de configuración:** `config/config.php`
- **Constante de ruta:** `BASE_URL`

```php
<?php
define('SITE_NAME', 'City Farmac');
define('BASE_URL', '/city-farmac');
?>