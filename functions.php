<?php

// These functions are used for easier debugging
function dd( ...$args ){
    echo '<pre style="background:#000;color:#fff;" >';
    print_r( $args );
    exit; 
}

function dump( ...$args ){
    echo '<pre style="background:#000;color:#fff;" >';
    print_r( $args );
}

function redirect( $path ){
    header('Location: rmsystems.php');
    exit;
}