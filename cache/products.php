
<?php
require 'connect.php';
require 'blade.php';
$stmt = $pdo->query('SELECT * FROM Products ORDER BY ProductID');
$products = $stmt->fetchAll();
?>

echo $blade->run('products', [
    'products' => $products,
    'q' => $q,
]);

