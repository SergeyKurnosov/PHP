<?php
  
function create_table_row($row){
    $formatted_row = '<tr>';
    foreach($row as $item){
        $formatted_row .= '<td>';
        $formatted_row .= $item;
        $formatted_row .= '</td>';
    }

    return $formatted_row;
}

function create_table_head($row){




    $formatted_row = '<table>';
    $formatted_row .= '<thead>';
    $formatted_row .= '<tr>';
    foreach($row as $item){
        $formatted_row .= '<th>';
        if(isset($item['COLUMN_NAME'])){
        $formatted_row .= $item['COLUMN_NAME'];
            
        }
        $formatted_row .= '</th>';
    }
    $formatted_row .= '</tr>';
    $formatted_row .= '</thead>';

    return $formatted_row;
}
// 
/*
 * '<table>
 *      <thead>
 *          <tr>
 *              <th>
 *                  ID
 *              </th>
 *              <th>
 *                  Направление
 *              </th>
 *          </tr>
 *       </thead>'
 * 
 * 
 * 
 * */
?>