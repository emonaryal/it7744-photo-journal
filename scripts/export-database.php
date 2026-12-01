<?php

require dirname(__DIR__).'/vendor/autoload.php';

$app = require dirname(__DIR__).'/bootstrap/app.php';

$app->make(
    Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$connection = Illuminate\Support\Facades\DB::connection();

if ($connection->getDriverName() !== 'mysql') {
    fwrite(STDERR, "This export requires your MySQL connection.\n");
    exit(1);
}

$pdo = $connection->getPdo();
$destination = dirname(__DIR__).'/database.sql';
$file = fopen($destination, 'wb');

if (! $file) {
    throw new RuntimeException('Cannot write database.sql.');
}

fwrite(
    $file,
    "-- Photo Journal application export\n"
    ."-- Import into a separate empty utf8mb4 database.\n"
    ."SET NAMES utf8mb4;\n"
    ."SET FOREIGN_KEY_CHECKS=0;\n"
);

$dataTables = ['migrations', 'users', 'posts'];

foreach (
    $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN)
    as $table
) {
    $identifier = '`'.str_replace('`', '``', $table).'`';

    $create = $pdo->query(
        'SHOW CREATE TABLE '.$identifier
    )->fetch(PDO::FETCH_NUM)[1];

    fwrite($file, "\n".$create.";\n");

    if (! in_array($table, $dataTables, true)) {
        continue;
    }

    $query = $pdo->query('SELECT * FROM '.$identifier);

    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        if ($table === 'users') {
            $row['remember_token'] = null;
        }

        $columns = implode(', ', array_map(
            fn ($name) => '`'.str_replace('`', '``', $name).'`',
            array_keys($row)
        ));

        $values = implode(', ', array_map(
            fn ($value) => $value === null
                ? 'NULL'
                : $pdo->quote((string) $value),
            array_values($row)
        ));

        fwrite(
            $file,
            'INSERT INTO '.$identifier
            .' ('.$columns.') VALUES ('.$values.");\n"
        );
    }
}

fwrite($file, "\nSET FOREIGN_KEY_CHECKS=1;\n");
fclose($file);

echo "Exported database.sql. Include storage/app/public images with it.\n";