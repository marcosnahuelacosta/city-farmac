# City Farmac - Instancia 1 (Template y Vistas)

**Carrera:** Producción Web / Análisis de Sistemas  
**Institución:** Escuela Da Vinci  
**Materia:** Proyecto Producción Web  
**Cliente:** City Farmac (Cadena de farmacias y perfumerías)  
**Modalidad:** Individual / En pareja  

---

## 1. Descripción del Proyecto

Esta primera instancia contempla el maquetado **100% completo, semántico, responsive y navegable** del sitio público y del panel de administración para **City Farmac**.

El desarrollo está construido modularmente utilizando **PHP** para la inclusión y reutilización de layouts (encabezados, pies de página y menús laterales) sin duplicación de código HTML. Los datos e información mostrados en las distintas vistas corresponden a datos de ejemplo organizados en estructuras de arreglos de PHP.

---

## 2. Configuración de Ruta Base y Entorno

El proyecto centraliza el nombre del sitio y la detección de rutas relativas/absolutas dinámicas en un único archivo de configuración.

* **Archivo de configuración:** `config/config.php`
* **Constante de ruta:** `BASE_URL`

```php
<?php
define('SITE_NAME', 'City Farmac');
define('BASE_URL', '/city-farmac');
?>