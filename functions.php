<?php
// functions.php

function view($name, $data = []) {
    extract($data);
    require __DIR__ . '/view/' . $name . '.php';
}

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}
