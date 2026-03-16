<?php
require_once 'config.php';
$items = [
    ['INTEL PENTIUM G6405 4.1GHZ LGA 1200', 4500],
    ['INTEL CORE I3-10100 3.6GHZ LGA 1200', 6900],
    ['INTEL CORE I3-10105F 3.7GHZ (NO GPU) LGA 1200', 5300],
    ['INTEL CORE I5-11400F 2.6GHZ (NO GPU) LGA 1200', 7750],
    ['INTEL CORE I3-12100F 3.3GHZ 4C/8T LGA 1700', 7000],
    ['INTEL CORE I5-12400 2.5GHZ 6C/12T LGA 1700', 11450],
    ['INTEL CORE I5-12400F LGA 1700', 6850],
    ['INTEL CORE I7-12700 LGA 1700', 17650],
    ['INTEL CORE I7-12700F LGA 1700', 15300],
    ['INTEL CORE I3-14100 LGA 1700', 12600],
    ['INTEL CORE I5-13400 2.5GHZ 10C/16T LGA 1700', 14200],
    ['INTEL CORE I5-13400F 2.5GHZ 10C/16T LGA 1700', 12900],
    ['INTEL CORE I7-13700 UP TO 5.2GHZ 16C/24T', 23900],
    ['INTEL CORE I5-14400', 15250],
    ['INTEL CORE I5-14700', 23100],
];
$stmt = $conn->prepare('INSERT INTO products (name, price, quantity, category) VALUES (?, ?, ?, ?)');
if (!$stmt) { die('Prepare failed: ' . $conn->error); }
foreach ($items as $item) {
    [$name, $price] = $item;
    $quantity = 0;
    $category = 'processors';
    $stmt->bind_param('sdid', $name, $price, $quantity, $category);
    if (!$stmt->execute()) {
        echo "Failed: $name - " . $stmt->error . "\n";
    } else {
        echo "Inserted: $name\n";
    }
}
$stmt->close();
$conn->close();
echo "Done\n";
