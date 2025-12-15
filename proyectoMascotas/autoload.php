<?php
    spl_autoload_register(function ($clase) {
        $rutaClases = __DIR__ . "/clases/$clase.php";
        if (file_exists($rutaClases)) {
            require_once $rutaClases;
            return;
        }

        $rutaAcciones = __DIR__ . "/acciones/$clase.php";
        if (file_exists($rutaAcciones)) {
            require_once $rutaAcciones;
            return;
        }
    });

?>
