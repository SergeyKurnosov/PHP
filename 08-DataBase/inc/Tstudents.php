<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/assembly_table.php';
$query = "SELECT stud_id,last_name,first_name,middle_name,birth_date,email,phone,[group] FROM Students";
$results = sqlsrv_query($connection, $query);
echo assembly_table($results);
require_once __DIR__ . '/disconnect.php';
?>