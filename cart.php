<?php include 'includes/header.php'; ?>

<main class="container my-5 text-white">
    <h2 class="mb-4 text-center">Your Cart 🛒</h2>

    <table class="table table-dark table-striped text-center align-middle">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody id="cart-table-body">
            <!-- JS سيملأ هذا الجدول -->
        </tbody>
    </table>

    <div class="d-flex justify-content-end">
        <h4>Total: $<span id="cart-total-page">0</span></h4>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <a href="checkout.php" class="btn btn-warning">Proceed to Checkout</a>
    </div>
</main>

<script>
    // ===========================
    // Cart Functions
    // ===========================

    // جلب الكارت من LocalStorage
    function getCart() {
        return JSON.parse(localStorage.getItem('cart')) || [];
    }

    // حفظ الكارت وتحديث الجدول وNavbar
    function saveCart(cart){
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCartPage();
        updateNavbarCart();
    }

    // تحديث Navbar
    function updateNavbarCart(){
        const cartItems = document.getElementById('cart-items');
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');

        let cart = getCart();

        if(cart.length === 0){
            if(cartItems) cartItems.innerHTML = 'Your cart is empty';
            if(cartCount) cartCount.innerText = 0;
            if(cartTotal) cartTotal.innerText = 0;
            return;
        }

        let html = '';
        let total = 0;
        cart.forEach(p => {
            total += p.price * p.qty;
            html += `<div class="d-flex justify-content-between mb-2 align-items-center">
                        <span>${p.name} x${p.qty}</span>
                        <button class="btn btn-sm btn-danger" onclick="removeFromCart(${p.id})">❌</button>
                     </div>`;
        });

        if(cartItems) cartItems.innerHTML = html;
        if(cartCount) cartCount.innerText = cart.reduce((a,b)=>a+b.qty,0);
        if(cartTotal) cartTotal.innerText = total;
    }

    // حذف منتج من الكارت
    function removeFromCart(id){
        let cart = getCart();
        let product = cart.find(p=>p.id===id);
        if(!product) return;

        if(confirm(`❌ Are you sure you want to remove "${product.name}" from the cart?`)){
            cart = cart.filter(p=>p.id!==id);
            saveCart(cart); // يحدث الجدول + Navbar مباشرة
        }
    }

    // رسم الجدول
    function renderCartPage(){
        const tableBody = document.getElementById('cart-table-body');
        const totalPage = document.getElementById('cart-total-page');

        let cart = getCart();

        if(cart.length === 0){
            tableBody.innerHTML = '<tr><td colspan="6">Your cart is empty</td></tr>';
            totalPage.innerText = '0';
            return;
        }

        let html = '';
        let total = 0;
        cart.forEach(p=>{
            let subtotal = p.price * p.qty;
            total += subtotal;
            html += `<tr>
                        <td><img src="${p.img || 'https://via.placeholder.com/50'}" width="50" alt="${p.name}"></td>
                        <td>${p.name}</td>
                        <td>$${p.price}</td>
                        <td>${p.qty}</td>
                        <td>$${subtotal}</td>
                        <td>
                            <button class="btn btn-sm btn-danger" onclick="removeFromCart(${p.id})">❌</button>
                        </td>
                     </tr>`;
        });

        tableBody.innerHTML = html;
        totalPage.innerText = total;
    }

    // ===========================
    // Initialize Cart Page
    // ===========================
    renderCartPage();
    updateNavbarCart();
</script>

<?php include 'includes/footer.php'; ?>