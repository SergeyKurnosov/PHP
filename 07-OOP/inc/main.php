<?php


require_once __DIR__ . '/point.php';
require_once __DIR__ . '/inheritance.php';

//$A = new Point(2,3);
//$A->info();
//$A->x = 7;
//$A->y = 8;
//echo $A;

$human = new Human("Vercetty","Tommy",30);
//echo $human . '<br>';

$student1 = new Student($human, "Theft1", "Vice", 91, 94);
$student2 = new Student($human, "Theft2", "Liberty", 92, 95);
$student3 = new Student($human, "Theft3", "SAN", 93, 96);

$group = [$student1, $student2, $student3];

/////////////////////////////////////////////////////////////////////////////////////////////////
$file = fopen('students.csv', 'r');
$headers = fgetcsv($file,0,",",'"',"");

$loadedStudents = [];
while (($data = fgetcsv($file, 0, ",", '"', "")) !== FALSE) {
    list($first_name, $last_name, $age, $speciality, $group, $rating, $attendance) = $data;
    $loadedStudents[] = new Student(new Human($first_name, $last_name, (int) $age), $speciality, $group, (int) $rating, (int) $attendance);
}


fclose($file);
foreach($loadedStudents as $loadStud){
    echo $loadStud;
}
/////////////////////////////////////////////////////////////////////////////////////////////////
// загрузка в csv
//$file = fopen('students.csv', 'w');

//fputcsv($file, ['first_name', 'last_name', 'age', 'speciality', 'group', 'rating', 'attendance'],",",'"',"");

//foreach ($group as $person) {
//    fputcsv($file, [$person->first_name,$person->last_name,$person->age,$person->speciality,$person->group,$person->rating,$person->attendance], ",", '"', "");
//}

//fclose($file);

/////////////////////////////////////////////////////////////////////////////////////////////////
// загрузка в txt

//foreach ($group as $student){
//file_put_contents("log.txt", $student . "\n", FILE_APPEND);
//   // echo $student . " <br>";
//}
/////////////////////////////////////////////////////////////////////////////////////////////////
//  выгрузка из txt

//$content = file_get_contents('log.txt');
//$lines = explode("\n", $content);
//$loadedStudents= [];
//foreach ($lines as $line) {
//    if(!empty($line)){
//        list($first_name, $last_name, $age, $speciality, $group, $rating, $attendance) = explode(" ", $line);
//        $loadedStudents[] = new Student(new Human($first_name, $last_name, (int) $age), $speciality, $group, (int) $rating, (int) $attendance);
//    }
//}
//foreach($loadedStudents as $loadStud){
//    echo $loadStud;
//}
/////////////////////////////////////////////////////////////////////////////////////////////////






?>