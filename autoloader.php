<?php

spl_autoload_register(function($className){
    // include $className . '.php';

    $file = $className . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

?>