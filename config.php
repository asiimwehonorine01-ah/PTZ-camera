<?php
define('ESP32_IP', '192.168.1.50');  // Update with your ESP32-CAM IP
define('NODEMCU_IP', '192.168.1.51'); // Update with your NodeMCU IP
define('STREAM_URL', 'http://' . ESP32_IP . ':81/stream');
define('PTZ_URL', 'http://' . NODEMCU_IP . ':85/ptz');
?>