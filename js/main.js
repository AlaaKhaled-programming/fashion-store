// main.js
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Add product
function addToCart(product){
    let exist = cart.find(p => p.id === product.id);
    if(exist){
        exist.qty += 1;
    } else {
        product.qty = 1;
        cart.push(product);
    }
    saveCart();
    alert(`🛒 Product "${product.name}" added to cart successfully!`);
}

// Remove product
function removeFromCart(id){
    let product = cart.find(p => p.id === id);
    if(!product) return;

    let confirmDelete = confirm(`❌ Are you sure you want to remove "${product.name}" from the cart?`);
    if(confirmDelete){
        cart = cart.filter(p => p.id !== id);
        saveCart();
    }
}

// Save to LocalStorage + Update Navbar + Table
function saveCart(){
    localStorage.setItem('cart', JSON.stringify(cart));
    updateNavbarCart();
    renderCartPage(); // لو الصفحة موجودة
}

// Update Navbar
function updateNavbarCart(){
    const cartItems = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const cartTotal = document.getElementById('cart-total');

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

// Render table in cart.php
function renderCartPage(){
    const tableBody = document.getElementById('cart-table-body');
    const totalPage = document.getElementById('cart-total-page');

    if(!tableBody) return; // لو مش في الصفحة الحالية
    if(cart.length === 0){
        tableBody.innerHTML = '<tr><td colspan="6">Your cart is empty</td></tr>';
        totalPage.innerText = '0';
        return;
    }

    let html = '';
    let total = 0;
    cart.forEach(p => {
        let subtotal = p.price * p.qty;
        total += subtotal;
        html += `<tr>
                    <td><img src="${p.img || 'https://via.placeholder.com/50'}" width="50" alt="${p.name}"></td>
                    <td>${p.name}</td>
                    <td>$${p.price}</td>
                    <td>${p.qty}</td>
                    <td>$${subtotal}</td>
                    <td><button class="btn btn-sm btn-danger" onclick="removeFromCart(${p.id})">❌</button></td>
                 </tr>`;
    });

    tableBody.innerHTML = html;
    totalPage.innerText = total;
}

// Initialize
updateNavbarCart();
renderCartPage();