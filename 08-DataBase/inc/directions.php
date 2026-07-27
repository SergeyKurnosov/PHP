<?php

require_once __DIR__ .'/create_table_row.php';
//phpinfo();

$server_name = "Sergey";
$connection_info = array("Database" => "PD_321", "UID" => "PHP", "PWD" => "111", "CharacterSet" => "UTF-8");
$connection = sqlsrv_connect($server_name, $connection_info);

var_dump($connection);

$query = "SELECT * FROM Directions";
$results = sqlsrv_query($connection, $query);

$query_h = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = N'Directions'";
$results_h = sqlsrv_query($connection, $query_h);
$rowH;

while ($rowH []= sqlsrv_fetch_array($results_h, SQLSRV_FETCH_ASSOC)) {
}
$table_header = create_table_head($rowH);

$table_footer = '</tr></table>';
$table_body = '<tbody>';



while ($row = sqlsrv_fetch_array($results, SQLSRV_FETCH_ASSOC)) {
    $table_body .= create_table_row($row);
}
$table_body .= '</tbody>';
$table = "{$table_header}{$table_body}{$table_footer}";

echo $table;
//echo $table_footer;
?>