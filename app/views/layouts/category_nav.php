<?php
$categories = [
    'all' => 'All Products',
    'grocery' => 'Grocery',
    'bakery-dairy' => 'Bakery & Dairy',
    'beverages' => 'Beverages',
    'eggs-meat' => 'Eggs & Meat',
    'household' => 'Household Items',
    'kitchen-pet' => 'Kitchen & Pet Food',
    'packaged' => 'Packaged Food',
    'baby' => 'Baby Store',
    'beauty' => 'Beauty Store',
    'veg-fruits' => 'Veg & Fruits',
];

$activeCategory = $_GET['category'] ?? 'all';
?>

<nav style="background: #ffffff; border-bottom: 1px solid #e0e0e0; padding: 10px 0; overflow-x: auto; white-space: nowrap;">
    <div class="container">
        <?php foreach ($categories as $id => $name): 
            $active = ($activeCategory === $id);
        ?>
            <a href="/grocery_store/index.php?page=home&category=<?= $id ?>"
               style="display: inline-block; padding: 8px 16px; margin-right: 8px; border-radius: 8px; text-decoration: none;
                      <?= $active ? 'background-color: #2ecc71; color: white;' : 'background-color: #f3f4f6; color: #111;' ?>
                      transition: all 0.3s;">
                <?= $name ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
