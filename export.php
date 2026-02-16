<?php
require 'vendor/autoload.php'; // PhpSpreadsheet autoloader

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

// --- DB CONNECTION ---
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'rpcppe_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// --- GET FILTERS ---
$search = $_GET['search'] ?? '';
$year = $_GET['year'] ?? '';

// --- BUILD SQL ---
$sql = "SELECT * FROM property_records WHERE 1";
if ($search != '') {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND (article LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%' OR property_no LIKE '%$safeSearch%')";
}
if ($year != '') {
    $safeYear = intval($year);
    $sql .= " AND year='$safeYear'";
}

$result = $conn->query($sql);
if (!$result) {
    die("❌ Query error: " . $conn->error);
}

// --- CREATE SPREADSHEET ---
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// --- HEADER ---
$headers = [
    'A1' => 'Article',
    'B1' => 'Description',
    'C1' => 'Accountable Person',
    'D1' => 'Property No',
    'E1' => 'Year',
    'F1' => 'Unit Measure',
    'G1' => 'Unit Value',
    'H1' => 'Quantity Card',
    'I1' => 'Quantity Physical',
    'J1' => 'Shortage Qty',
    'K1' => 'Shortage Value',
    'L1' => 'Remarks',
    'M1' => 'Location'
];

foreach ($headers as $cell => $text) {
    $sheet->setCellValue($cell, $text);
}

// --- HEADER STYLE ---
$headerStyle = [
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => 'D9E1F2'],
    ],
    'font' => [
        'bold' => true,
        'color' => ['rgb' => '000000'],
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000'],
        ]
    ],
    'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    ]
];

$sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

// --- DATA ---
$rowNum = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->fromArray([
        $row['article'],
        $row['description'],
        $row['accountable_person'],
        $row['property_no'],
        $row['year'],
        $row['unit_measure'],
        $row['unit_value'],
        $row['quantity_card'],
        $row['quantity_physical'],
        $row['shortage_overage_qty'],
        $row['shortage_overage_value'],
        $row['remarks'],
        $row['location_property']
    ], NULL, 'A' . $rowNum);
    $rowNum++;
}

// --- AUTO SIZE ---
foreach (range('A', 'M') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// --- SAVE FILE ---
$exportDir = 'exports';
if (!is_dir($exportDir)) {
    mkdir($exportDir, 0755, true);
}
$filename = $exportDir . '/rpcppe_records_' . date('Ymd_His') . '.xlsx';

$writer = new Xlsx($spreadsheet);
$writer->save($filename);

// --- DONE ---
echo "<h2>✅ Export Successful!</h2>";
echo "<p>Your file is ready: <a href='$filename' download>Download Excel</a></p>";
?>
