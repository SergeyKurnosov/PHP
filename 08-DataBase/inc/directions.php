<?php

//require_once __DIR__ . '/connect.php';
//require_once __DIR__ .'/create_table_row.php';
//require_once __DIR__ .'/create_table_header.php';
//require_once __DIR__ .'/assembly_table.php';

//require_once __DIR__ .'/Tdirections.php';
//require_once __DIR__ .'/Tdisciplines.php';
//require_once __DIR__ .'/Tstudents.php';
//require_once __DIR__ .'/Tteachers.php';


//echo '<pre>';
//create_table_header($results);
//echo '</pre>';
//var_dump($results);



//$table_header = create_table_header($results);
//$table_footer = '</tr></table>';
//$table_body = '<tbody>';
////echo $table_header;


//while ($row = sqlsrv_fetch_array($results, SQLSRV_FETCH_ASSOC)) {
//    //echo '<pre>';
//    //echo print_r($row);
//    //echo '</pre>';
    
//    //echo '<tr>';
//    //echo '<td>';
//    //echo $row['direction_id'];
//    //echo '</td>';
//    //echo '<td>';
//    //echo $row['direction_name'];
//    //echo '</td>';
//    //echo '</tr>';
//    $table_body .= create_table_row($row);
// //   echo create_table_row($row);
//   // echo create_table_row($row['direction_name']);
//}
//$table_body .= '</tbody>';
//$table = "{$table_header}{$table_body}{$table_footer}";

//echo $table;
//echo $table_footer;
//sqlsrv_free_stmt($results);
//sqlsrv_close($connection);

//require_once __DIR__ . '/disconnect.php';

?>


<form method="post" action="">
    <button type="submit" name="directions">Click directions</button>
    <button type="submit" name="students">Click students</button>
    <button type="submit" name="teachers">Click teachers</button>
    <button type="submit" name="disciplines">Click disciplines</button>
</form>

<?php
if (isset($_POST['directions'])) {
        require_once __DIR__ . '/Tdirections.php';
    unset($_POST['directions']);
}
if (isset($_POST['students'])) {
        require_once __DIR__ . '/Tstudents.php';
    unset($_POST['students']);
}
if (isset($_POST['teachers'])) {
        require_once __DIR__ . '/Tteachers.php';
    unset($_POST['teachers']);
}
if (isset($_POST['disciplines'])) {
        require_once __DIR__ . '/Tdisciplines.php';
    unset($_POST['disciplines']);
}
?>
  