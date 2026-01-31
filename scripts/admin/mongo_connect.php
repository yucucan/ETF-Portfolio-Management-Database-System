<?php
require '../user/vendor/autoload.php';

try {
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    $dbName = 'support_system';
    $collectionName = 'tickets';
    $namespace = "$dbName.$collectionName";

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Connection Exception: ", $e->getMessage(), "\n";
}
?>