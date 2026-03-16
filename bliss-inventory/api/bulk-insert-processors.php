<?php
require_once 'config.php';
$items = [
    ['AMD A6-9500e APU 3.0GHZ—3.4GHZ', 1650],
    ['AMD ATHLON 3000G 3.2GHZ 2 Cores / 4 Threads', 2500],
    ['RYZEN 3 2200G 3.6GHZ—4GHZ with Vega Graphics', 3250],
    ['RYZEN 3 3200G 3.6GHZ—4GHZ with Vega Graphics', 4250],
    ['RYZEN 3 4100 3.8GHz—4.0GHz 4Cores / 8 Threads', 3400],
    ['RYZEN 3 4350G with Vega Graphics', 5150],
    ['RYZEN 5 3400G with Vega Graphics', 5150],
    ['RYZEN 5 3600 Tray 3.6GHZ-4.2GHZ 6 C12 T', 5950],
    ['RYZEN 5 4600G w/ Radeon Graphics', 5500],
    ['RYZEN 5 4650G 3.7GHZ w/ Radeon Graphics', 5900],
    ['RYZEN 5 5500 3.6GHZ-4.2GHZ 6C/12T', 5600],
    ['RYZEN 5 5500GT 3.6GHZ-4.4GHZ 6C/12T w/ Radeon G', 6550],
    ['RYZEN 5 5600GT 3.9GHZ-4.4GHZ 6C/12T w/ Radeon G', 8800],
    ['RYZEN 5 5600 3.5GHZ-4.4GHZ 6C/12T', 7300],
    ['RYZEN 5 5600X 3.7GHZ-4.6GHZ 6C/12T', 9150],
    ['RYZEN 7 5700X 3.4GHZ-4.6GHZ 8C/16T', 9550],
    ['RYZEN 7 5700G 3.8GHZ-4.6GHZ with Vega Graphics', 10750],
    ['RYZEN 7 5800X 3.8GHZ-4.7GHZ 8C/16T', 14950],
    ['RYZEN 5 7600 3.8GHZ-5.1GHZ 6C/12T', 10850],
];

$stmt = $conn->prepare('INSERT INTO products (name, price, quantity, category) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    die('Prepare failed: ' . $conn->error);
}

foreach ($items as $item) {
    [$name, $price] = $item;
    $quantity = 1;
    $category = 'processors';
    $stmt->bind_param('sdid', $name, $price, $quantity, $category);
    if (!$stmt->execute()) {
        echo "Error inserting $name: " . $stmt->error . "\n";
    } else {
        echo "Inserted: $name\n";
    }
}

$stmt->close();
$conn->close();
echo "Done\n";
