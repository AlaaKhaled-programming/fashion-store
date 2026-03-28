<?php include 'includes/header.php'; ?>

<?php
// مصفوفة المنتجات مع روابط صور حقيقية
$products = [
    // رجالي - 12 منتج
    ['id'=>1,'name'=>'Men Black T-Shirt','category'=>'men','price'=>29,'img'=>'images\MAN1.PNG'],
    ['id'=>2,'name'=>'Men Blue Jeans','category'=>'men','price'=>49,'img'=>'images\man2.PNG'],
    ['id'=>3,'name'=>'Men Jacket','category'=>'men','price'=>89,'img'=>'images\MAN3.PNG'],
    ['id'=>4,'name'=>'Men Casual Shirt','category'=>'men','price'=>39,'img'=>'images\MAN4.PNG'],
    ['id'=>5,'name'=>'Men Sneakers','category'=>'men','price'=>59,'img'=>'images\MAN5.PNG'],
    ['id'=>6,'name'=>'Men Sweatshirt','category'=>'men','price'=>45,'img'=>'images\MAN6.PNG'],
    ['id'=>7,'name'=>'Men Hooded Jacket','category'=>'men','price'=>75,'img'=>'images\MAN8.PNG'],
    ['id'=>8,'name'=>'Men Formal Suit','category'=>'men','price'=>120,'img'=>'images\MAN9.PNG'],
    ['id'=>9,'name'=>'Men Black Shorts','category'=>'men','price'=>35,'img'=>'images\MAN10.PNG'],
    ['id'=>10,'name'=>'Men Polo Shirt','category'=>'men','price'=>32,'img'=>'images\MAN11.PNG'],
    ['id'=>11,'name'=>'Men Running Shoes','category'=>'men','price'=>65,'img'=>'images\MAN12.PNG'],
    ['id'=>12,'name'=>'Men Leather Jacket','category'=>'men','price'=>99,'img'=>'images\man2.PNG'],

    // حريمي - 12 منتج
    ['id'=>13,'name'=>'Women Red Dress','category'=>'women','price'=>59,'img'=>'images\won.PNG'],
    ['id'=>14,'name'=>'Women Denim Jacket','category'=>'women','price'=>79,'img'=>'images\won1.PNG'],
    ['id'=>15,'name'=>'Women Floral Dress','category'=>'women','price'=>69,'img'=>'images\won2.PNG'],
    ['id'=>16,'name'=>'Women Handbag','category'=>'women','price'=>49,'img'=>'images\won3.PNG'],
    ['id'=>17,'name'=>'Women Sandals','category'=>'women','price'=>35,'img'=>'images\won5.PNG'],
    ['id'=>18,'name'=>'Women Crop Top','category'=>'women','price'=>29,'img'=>'images\won6.PNG'],
    ['id'=>19,'name'=>'Women Skirt','category'=>'women','price'=>39,'img'=>'images\won7.PNG'],
    ['id'=>20,'name'=>'Women Heels','category'=>'women','price'=>55,'img'=>'images\won8.PNG'],
    ['id'=>21,'name'=>'Women Blouse','category'=>'women','price'=>45,'img'=>'images\won9.PNG'],
    ['id'=>22,'name'=>'Women Summer Dress','category'=>'women','price'=>65,'img'=>'images\won10.PNG'],
    ['id'=>23,'name'=>'Women Boots','category'=>'women','price'=>70,'img'=>'images\won11.PNG'],
    ['id'=>24,'name'=>'Women Scarf','category'=>'women','price'=>20,'img'=>'images\won12.PNG'],

    // أطفال - 12 منتج
    ['id'=>25,'name'=>'Kids T-Shirt','category'=>'kids','price'=>19,'img'=>'images\kind1.PNG'],
    ['id'=>26,'name'=>'Kids Shorts','category'=>'kids','price'=>25,'img'=>'images\kind2.PNG'],
    ['id'=>27,'name'=>'Kids Dress','category'=>'kids','price'=>29,'img'=>'images\kind3.PNG'],
    ['id'=>28,'name'=>'Kids Jacket','category'=>'kids','price'=>39,'img'=>'images\kind4.PNG'],
    ['id'=>29,'name'=>'Kids Shoes','category'=>'kids','price'=>35,'img'=>'images\kind5.PNG'],
    ['id'=>30,'name'=>'Kids Cap','category'=>'kids','price'=>15,'img'=>'images\kind6.PNG'],
    ['id'=>31,'name'=>'Kids Hoodie','category'=>'kids','price'=>29,'img'=>'images\kind7.PNG'],
    ['id'=>32,'name'=>'Kids Sweater','category'=>'kids','price'=>32,'img'=>'images\kind8.PNG'],
    ['id'=>33,'name'=>'Kids Dress 2','category'=>'kids','price'=>27,'img'=>'images\kind10.PNG'],
    ['id'=>34,'name'=>'Kids Shorts 2','category'=>'kids','price'=>22,'img'=>'images\kind11.PNG'],
    ['id'=>35,'name'=>'Kids T-Shirt 2','category'=>'kids','price'=>18,'img'=>'images\kind12.PNG'],
    ['id'=>36,'name'=>'Kids Jacket 2','category'=>'kids','price'=>40,'img'=>'images\kind7.PNG'],
];

// قراءة الفئة المختارة
$category = $_GET['category'] ?? 'all';

// فلترة المنتجات حسب الفئة
$filteredProducts = [];
foreach($products as $p){
    if($category=='all' || $p['category']==$category){
        $filteredProducts[] = $p;
    }
}
?>

<main class="container my-5">
    <h2 class="mb-4 text-center">
        <?php echo ($category=='all')?'All Products':ucfirst($category).' Products'; ?>
    </h2>

    <div class="row g-3">
        <?php foreach($filteredProducts as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 text-dark product-card" style="height:300px;">
                    <img src="<?= $product['img'] ?>" class="card-img-top" alt="<?= $product['name'] ?>" style="height:150px; object-fit:cover;">
                    <div class="card-body text-center p-2">
                        <h6 class="card-title"><?= $product['name'] ?></h6>
                        <p class="card-text mb-1">$<?= $product['price'] ?></p>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-warning btn-sm">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

<!-- CSS إضافي للـ Hover + Shadow + Zoom -->
<style>
.product-card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255, 255, 0, 0.5);
    transition: all 0.3s ease-in-out;
}

.product-card img {
    transition: transform 0.3s ease-in-out;
}

.product-card:hover img {
    transform: scale(1.1);
}
</style>