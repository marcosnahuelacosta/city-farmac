<?php 
    require_once __DIR__.'/../../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
            if(isset($pageTitle)){
                echo htmlspecialchars($pageTitle) . ' | ';
            }
            echo SITE_NAME;
        ?>
    </title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>/assets/css/estilos.css" />
    <script src="<?php echo BASE_URL ?>/assets/js/main.js"></script>
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <a href="<?php echo BASE_URL ?>/index.php" class="logo">
                <span>City</span> Farmac
            </a>
            <nav class="main-nav">
                <a href="<?php echo BASE_URL ?>/index.php">Inicio</a>
                <a href="<?php echo BASE_URL ?>/productos.php">Productos</a>
                <a href="<?php echo BASE_URL ?>/contacto.php">Contactenos</a>
            </nav>
        </div>
    </header>
    <main class="site-main">
