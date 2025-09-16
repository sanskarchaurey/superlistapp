<?php
// products.php - simple JSON endpoint for product list (demo)
header('Content-Type: application/json');

// sample dataset (same as frontend demo)
// The array is now correctly formatted as an array of associative arrays.
$products = [
    ["id" => 1, "name" => "1 AL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 2, "name" => "1 AL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 3, "name" => "1 AL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 4, "name" => "1 AL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 5, "name" => "2B12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01],
    ["id" => 1, "name" => "1 BL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 2, "name" => "1 BL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 3, "name" => "1 BL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 4, "name" => "1 BL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 5, "name" => "2B12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01],
    ["id" => 6, "name" => "1 ZL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 7, "name" => "1 YL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 8, "name" => "1 XL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 9, "name" => "1 WzL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 10, "name" => "2U12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01],
    ["id" => 11, "name" => "1 UL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 12, "name" => "1 VL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 13, "name" => "1 CL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 14, "name" => "1 DL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 15, "name" => "2T12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01],
    ["id" => 16, "name" => "1 EL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 17, "name" => "1 FL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 18, "name" => "1 GL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 19, "name" => "1 HL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 20, "name" => "2S12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01],
    ["id" => 21, "name" => "1 IL 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 22, "name" => "1 JL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 23, "name" => "1 kL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 24, "name" => "1 L SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 25, "name" => "2Q12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.0],
    ["id" => 26, "name" => "1 ML 5 TAB 10TAB", "manufacturer" => "FDC", "schedule" => "5+1", "mrp" => 34.65, "stock" => 666, "price" => 24.76],
    ["id" => 27, "name" => "1 NL M SYP 60ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 90.75, "stock" => 18, "price" => 64.82],
    ["id" => 28, "name" => "1 OL M TAB 10TAB", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 110.00, "stock" => 16, "price" => 87.91],
    ["id" => 29, "name" => "1 PL SYP 30ML", "manufacturer" => "FDC", "schedule" => "2.75+0.25", "mrp" => 48.20, "stock" => 273, "price" => 33.00],
    ["id" => 30, "name" => "2R12 TAB 15TAB", "manufacturer" => "PREMIER NUTRACEUTICAL", "schedule" => "10+1", "mrp" => 315.00, "stock" => 30, "price" => 225.01]
];

// read optional search parameter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $q = mb_strtolower($search);
    $filtered = array_filter($products, function ($p) use ($q) {
        return (mb_stripos($p['name'], $q) !== false) ||
            (mb_stripos($p['manufacturer'], $q) !== false) ||
            (mb_stripos($p['schedule'], $q) !== false);
    });
    $products = array_values($filtered);
}

// return JSON
echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
