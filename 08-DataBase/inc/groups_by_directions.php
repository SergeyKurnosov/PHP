<?php


require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/assembly_table.php';
echo "=======================================\n";
echo '<pre>';
print_r($_GET);
print_r($_REQUEST);
echo '</pre>';

$query = file_get_contents(__DIR__ . '/../SQL/groups_by_directions.sql');

$query = str_replace("String_for_search_in_SQL_123", $_REQUEST['i'], $query);
echo '<pre>';
echo $query;
echo '</pre>';

$results = sqlsrv_query($connection, $query);

echo assembly_table($results);

require_once __DIR__ . '/disconnect.php';

?>