<?php
try {
    $manager = new MongoDB\Driver\Manager("mongodb+srv://danielarzate07gcom_db_user:reformaley@reformaley.sghbi56.mongodb.net/reformaley?retryWrites=true&w=majority&appName=reformaley");
    $query = new MongoDB\Driver\Query([]);
    $cursor = $manager->executeQuery('reformaley.aportacions', $query);
    echo "Conexión exitosa a MongoDB\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
