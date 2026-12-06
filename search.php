<?php

include_once __DIR__ . "config/db.php";


?>

<?php
    $sql="SELECT COUNT(*) FROM dataset";
    $statement = $databaseConnection ->query($sql);
    $count = $statement->fetchAll();
    echo $count;
    echo $databaseConnection;  




?>