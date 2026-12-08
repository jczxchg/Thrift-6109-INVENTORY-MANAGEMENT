
<?php
require_once 'config/database.php';

$backup = "-- Thrift6109 Database Backup\n";
$backup .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
$backup .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

$tablesResult = $conn->query("SHOW TABLES");

while ($tableRow = $tablesResult->fetch_array()) {
    $table = $tableRow[0];

    $createResult = $conn->query("SHOW CREATE TABLE `$table`");
    $createRow = $createResult->fetch_assoc();

    $backup .= "DROP TABLE IF EXISTS `$table`;\n";
    $backup .= $createRow['Create Table'] . ";\n\n";

    $dataResult = $conn->query("SELECT * FROM `$table`");

    while ($row = $dataResult->fetch_assoc()) {
        $columns = [];
        $values = [];

        foreach ($row as $column => $value) {
            $columns[] = "`" . str_replace("`", "``", $column) . "`";

            if ($value === null) {
                $values[] = "NULL";
            } else {
                $values[] = "'" . $conn->real_escape_string($value) . "'";
            }
        }

        $backup .= "INSERT INTO `$table` (" .
            implode(", ", $columns) . ") VALUES (" .
            implode(", ", $values) . ");\n";
    }

    $backup .= "\n";
}

$backup .= "SET FOREIGN_KEY_CHECKS=1;\n";

$conn->close();

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="thrift6109_backup_' . date('Y-m-d_H-i-s') . '.sql"');
header('Content-Length: ' . strlen($backup));

echo $backup;
exit;
