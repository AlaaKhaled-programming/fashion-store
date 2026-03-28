<?php
include 'includes/db.php'; // الاتصال بالداتا بيز

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect لو مش مسجل دخول
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$message = '';

// Place Order
if(isset($_POST['place_order']) && !empty($_POST['products'])){
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $products = $_POST['products'];

    $total = 0;
    foreach($products as $p){
        $total += $p['price']*$p['qty'];
    }

    // إضافة الطلب
    $stmt = $conn->prepare("INSERT INTO orders (user_id,total) VALUES (?,?)");
    $stmt->execute([$_SESSION['user_id'],$total]);
    $order_id = $conn->lastInsertId();

    // إضافة المنتجات
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_name, product_img, price, qty, subtotal) VALUES (?,?,?,?,?,?)");
    foreach($products as $p){
        $stmt_item->execute([$order_id, $p['name'], $p['img'], $p['price'], $p['qty'], $p['price']*$p['qty']]);
    }

    // تفريغ الكارت من LocalStorage
    $message = "✅ Your purchase has been completed successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#0b0b0b; color:white; }
.card { background:#1a1a1a; padding:2rem; border-radius:15px; box-shadow:0 0 15px rgba(212,175,55,0.5);}
input { background:#2a2a2a; color:white; border:none; border-radius:5px; padding:0.5rem; width:100%; }
input:focus { outline:none; box-shadow:0 0 5px #d4af37; }
h4 { color:#d4af37; }
.btn-warning { background:#d4af37; border:none; font-weight:bold; width:100%; }
.btn-warning:hover { background:#b9952f; }
.alert { font-weight:bold; text-align:center; }
</style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Checkout</h2>

    <?php if($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
        <script>
            // بعد النجاح نفضي الكارت وارجع Cart
            localStorage.removeItem('cart');
            setTimeout(()=>{ window.location.href='cart.php'; },2000);
        </script>
    <?php endif; ?>

    <div class="row">
        <!-- Billing Form -->
        <div class="col-md-6">
            <div class="card">
                <h4 class="mb-3">Billing Details</h4>
                <form method="post" id="checkout-form">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" placeholder="Your full name" required>
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <input type="text" name="address" placeholder="Street, City, ZIP" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="+20 123 456 789" required>
                    </div>

                    <!-- Hidden inputs للمنتجات -->
                    <div id="products-hidden"></div>

                    <button type="submit" name="place_order" class="btn btn-warning" id="place-order-btn">Place Order</button>
                    <div id="cart-empty-msg" class="text-warning mt-2" style="display:none;">Your cart is empty! Add products first.</div>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-6">
            <div class="card">
                <h4 class="mb-3">Order Summary</h4>
                <ul class="list-group mb-3" id="order-summary">
                    <!-- JS هيملأ المنتجات -->
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// قراءة الكارت من LocalStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];
let productsDiv = document.getElementById('products-hidden');
let orderSummary = document.getElementById('order-summary');
let placeBtn = document.getElementById('place-order-btn');
let emptyMsg = document.getElementById('cart-empty-msg');

if(cart.length === 0){
    placeBtn.disabled = true;
    emptyMsg.style.display = 'block';
} else {
    cart.forEach((p,index)=>{
        // inputs مخفية لإرسالها للPHP
        productsDiv.innerHTML += `
            <input type="hidden" name="products[${index}][name]" value="${p.name}">
            <input type="hidden" name="products[${index}][img]" value="${p.img}">
            <input type="hidden" name="products[${index}][price]" value="${p.price}">
            <input type="hidden" name="products[${index}][qty]" value="${p.qty}">
        `;
        // رندر Order Summary
        let li = document.createElement('li');
        li.className = "list-group-item bg-dark text-white d-flex justify-content-between align-items-center";
        li.innerHTML = `${p.name} x ${p.qty} <span>$${p.price*p.qty}</span>`;
        orderSummary.appendChild(li);
    });

    // حساب الإجمالي
    let total = cart.reduce((sum,p)=>sum+p.price*p.qty,0);
    let totalLi = document.createElement('li');
    totalLi.className = "list-group-item bg-dark text-warning d-flex justify-content-between align-items-center";
    totalLi.innerHTML = `Total <strong>$${total}</strong>`;
    orderSummary.appendChild(totalLi);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>