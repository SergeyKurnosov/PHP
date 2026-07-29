<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/assembly_table.php';
$query = "SELECT * FROM Disciplines";
$results = sqlsrv_query($connection, $query);
echo assembly_table($results);
require_once __DIR__ . '/disconnect.php';
?>