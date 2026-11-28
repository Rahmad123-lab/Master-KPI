<?php

require "vendor/autoload.php";

use PhpOffice\PhpSpreadsheet\IOFactory;

$path = "storage/app/imports/kpi-october-debug.xlsx";

$reader = IOFactory::createReaderForFile($path);
$reader->setReadDataOnly(true);
$reader->setLoadSheetsOnly(["Fajar G"]);

$spreadsheet = $reader->load($path);

$sheet = $spreadsheet->getSheet(0);

foreach (range(1, 25) as $row) {
    echo PHP_EOL . "BARIS " . $row . PHP_EOL;

    foreach (range('A', 'E') as $column) {
        $value = $sheet->getCell($column . $row)->getFormattedValue();

        echo $column . ": " . mb_substr(
            preg_replace('/\s+/', ' ', (string) $value),
            0,
            180
        ) . PHP_EOL;
    }
}

$spreadsheet->disconnectWorksheets();