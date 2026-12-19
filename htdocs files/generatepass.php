<?php
    $password = password_hash('admin123', PASSWORD_DEFAULT); // result: $2y$10$...
    echo $password;
?>
