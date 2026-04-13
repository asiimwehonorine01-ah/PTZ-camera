<?php
require 'config.php';
header('Content-Type: application/json');

if (isset($_GET['dir'])) {
    $direction = $_GET['dir'];
    // Forward command to NodeMCU
    $response = file_get_contents(PTZ_URL . "?dir=" . $direction);
    echo $response;
}
?>