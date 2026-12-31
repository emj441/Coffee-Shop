<?php
date_default_timezone_set('Asia/Manila');

// Menu items (multidimensional associative array)
$items = [
    ['name' => 'Americano',        'category' => 'Hot Coffee',  'price' => 110,  'stock' => 20],
    ['name' => 'Cafe Latte',       'category' => 'Hot Coffee',  'price' => 140,  'stock' => 12],
    ['name' => 'Iced Spanish Latte', 'category' => 'Iced Coffee', 'price' => 160, 'stock' => 5],
    ['name' => 'Caramel Macchiato', 'category' => 'Iced Coffee', 'price' => 175, 'stock' => 0],
    ['name' => 'Matcha Frappe',    'category' => 'Non-Coffee',  'price' => 180,  'stock' => 8],
    ['name' => 'Butter Croissant', 'category' => 'Pastry',      'price' => 95,   'stock' => 3],
];

// Formatting function
function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

// Summary function: total value of all stocks
function totalInventoryValue($items)
{
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['stock'];
    }
    return $total;
}

require 'header.php';
?>

        <div class="bg-white rounded-lg shadow p-4 mb-6 text-center">
            <p class="text-stone-500">Total Inventory Value</p>
            <p class="text-2xl font-bold text-amber-900"><?= formatPrice(totalInventoryValue($items)) ?></p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($items as $item): ?>
                <?php
                if ($item['stock'] == 0) {
                    $status = 'Out of Stock';
                    $badge = 'bg-red-100 text-red-700';
                } elseif ($item['stock'] <= 5) {
                    $status = 'Low Stock';
                    $badge = 'bg-amber-100 text-amber-700';
                } else {
                    $status = 'In Stock';
                    $badge = 'bg-green-100 text-green-700';
                }
                ?>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-xs uppercase text-stone-400"><?= htmlspecialchars($item['category']) ?></p>
                    <h2 class="text-lg font-semibold"><?= htmlspecialchars($item['name']) ?></h2>
                    <p class="text-amber-900 font-bold my-2"><?= formatPrice($item['price']) ?></p>
                    <p class="text-sm text-stone-500 mb-2">Stock: <?= $item['stock'] ?></p>
                    <span class="inline-block text-xs font-semibold px-2 py-1 rounded <?= $badge ?>"><?= $status ?></span>
                </div>
            <?php endforeach; ?>
        </div>

<?php require 'footer.php'; ?>
