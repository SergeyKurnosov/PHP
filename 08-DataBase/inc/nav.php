<?php
require_once __DIR__ . '/connect.php';
$queries = glob(__DIR__ . '/../SQL/*');
//echo '<pre>';
//print_r($queries);
//echo '</pre>';

$menu = '';
//$menu = '<nav>';
foreach ($queries as $query) {
    $item = explode('/', $query);
    $menu .= "<button onclick=\"loadTable(event)\" id={$item[count($item) - 1]}>{$item[count($item) - 1]}</button>";
}
//$menu .= '</nav>';

echo $menu;


$query = "SELECT direction_id AS N'id',direction_name AS N'name' FROM Directions";
$result = sqlsrv_query($connection, $query);
?>
<select onchange="groupsbydirection(event)" class="form-control" name="filter" id="FILTER">
    <option value="" >Все пункты</option>
    <?php
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            echo "<option onchange=\"groupsbydirection(event)\" id='" . $row['id'] . "'  value='" . $row['id'] . "'>" . $row['name'] . "</option>";
        }
    ?>
</select>