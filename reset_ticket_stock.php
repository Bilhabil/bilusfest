<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=testing_bilfest', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("UPDATE ticket_categories SET sold = 0, status = 'active'");

echo "ticket stock reset\n";
