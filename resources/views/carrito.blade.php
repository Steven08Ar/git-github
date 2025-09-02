<!-- filepath: c:\Users\Santiago\Documents\Proyectos\git-github\resources\views\carrito.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras | LUXE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: #101010;
            color: #fff;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
        }

        .top-bar {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem 0.5rem 2rem;
        }

        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 2rem;
            color: #4ecdc4;
            transition: color 0.2s;
        }

        .icon-btn:hover {
            color: #ff6b6b;
        }

        .container {
            max-width: 700px;
            margin: 2rem auto;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 18px;
            padding: 2rem 1.5rem;
            box-shadow: 0 8px 32px rgba(78, 205, 196, 0.07);
        }

        .title {
            text-align: center;
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 2rem;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cart-list {
            list-style: none;
            padding: 0;
            margin: 0 0 2rem 0;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .cart-item-img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background-size: cover;
            background-position: center;
        }

        .cart-item-name {
            font-weight: 600;
            font-size: 1.05rem;
        }

        .cart-item-price {
            color: #4ecdc4;
            font-weight: 700;
            margin-left: 1rem;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: 1rem;
        }

        .qty-btn {
            background: #222;
            color: #4ecdc4;
            border: none;
            border-radius: 4px;
            width: 28px;
            height: 28px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .qty-btn:hover {
            background: #333;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #ff6b6b;
            font-size: 1.3rem;
            cursor: pointer;
            margin-left: 1rem;
        }

        .cart-total {
            text-align: right;
            font-size: 1.3rem;
            font-weight: 700;
            color: #4ecdc4;
            margin-bottom: 2rem;
        }

        .checkout-btn {
            display: block;
            margin: 0 auto;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.9rem 2.2rem;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .checkout-btn:hover {
            background: linear-gradient(45deg, #4ecdc4, #ff6b6b);
            transform: scale(1.04);
        }

        .empty-cart {
            text-align: center;
            color: #aaa;
            font-size: 1.2rem;
            margin: 2rem 0;
        }

        .success-msg {
            text-align: center;
            color: #4ecdc4;
            font-size: 1.2rem;
            margin-top: 2rem;
            animation: fadeIn 0.7s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 1rem 0.3rem;
            }

            .cart-item-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="top-bar">
        <button class="icon-btn" title="Inicio" onclick="window.location.href='{{ url('welcome') }}'">
            <!-- Home SVG -->
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" style="vertical-align:middle;">
                <path d="M3 11.5L12 4L21 11.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M5 10V20H19V10" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
        </button>
        <button class="icon-btn" title="Catálogo" onclick="window.location.href='{{ url('detalles') }}'">
            <!-- Grid SVG -->
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" style="vertical-align:middle;">
                <rect x="3" y="3" width="7" height="7" stroke="currentColor" stroke-width="2" rx="2" />
                <rect x="14" y="3" width="7" height="7" stroke="currentColor" stroke-width="2"
                    rx="2" />
                <rect x="14" y="14" width="7" height="7" stroke="currentColor" stroke-width="2"
                    rx="2" />
                <rect x="3" y="14" width="7" height="7" stroke="currentColor" stroke-width="2"
                    rx="2" />
            </svg>
        </button>
    </div>
    <div class="container">
        <div class="title">Carrito de Compras</div>
        <ul class="cart-list" id="cartList"></ul>
        <div class="cart-total" id="cartTotal"></div>
        <button class="checkout-btn" id="checkoutBtn" style="display:none;">Finalizar compra</button>
        <div class="empty-cart" id="emptyCart" style="display:none;">Tu carrito está vacío.</div>
        <div class="success-msg" id="successMsg" style="display:none;">¡Gracias por tu compra!</div>
    </div>
    <script>
        // Productos simulados (deberían coincidir con los del catálogo)
        const products = [{
                id: 1,
                name: "Auriculares Inalámbricos Pro",
                price: 249.99,
                image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80"
            },
            {
                id: 2,
                name: "Reloj de Lujo Chronos",
                price: 1299.00,
                image: "https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=600&q=80"
            },
            {
                id: 3,
                name: "Bolso Fashionista",
                price: 349.50,
                image: "https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=600&q=80"
            }
        ];

        // Simulación de carrito (puedes reemplazar por localStorage si quieres persistencia)
        let cart = [{
                id: 1,
                qty: 1
            },
            {
                id: 2,
                qty: 2
            }
        ];

        function renderCart() {
            const cartList = document.getElementById('cartList');
            const cartTotal = document.getElementById('cartTotal');
            const checkoutBtn = document.getElementById('checkoutBtn');
            const emptyCart = document.getElementById('emptyCart');
            const successMsg = document.getElementById('successMsg');
            cartList.innerHTML = '';
            let total = 0;
            if (cart.length === 0) {
                cartList.style.display = 'none';
                cartTotal.style.display = 'none';
                checkoutBtn.style.display = 'none';
                emptyCart.style.display = '';
                successMsg.style.display = 'none';
                return;
            }
            cartList.style.display = '';
            cartTotal.style.display = '';
            checkoutBtn.style.display = '';
            emptyCart.style.display = 'none';
            successMsg.style.display = 'none';
            cart.forEach((item, idx) => {
                const prod = products.find(p => p.id === item.id);
                if (!prod) return;
                total += prod.price * item.qty;
                cartList.innerHTML += `
                    <li class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-img" style="background-image:url('${prod.image}')"></div>
                            <div>
                                <div class="cart-item-name">${prod.name}</div>
                                <div class="cart-item-price">$${prod.price.toFixed(2)}</div>
                            </div>
                            <div class="cart-item-qty">
                                <button class="qty-btn" onclick="changeQty(${prod.id},-1)">-</button>
                                <span>${item.qty}</span>
                                <button class="qty-btn" onclick="changeQty(${prod.id},1)">+</button>
                            </div>
                        </div>
                        <button class="remove-btn" title="Eliminar" onclick="removeItem(${prod.id})">&times;</button>
                    </li>
                `;
            });
            cartTotal.textContent = "Total: $" + total.toFixed(2);
        }

        function changeQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty < 1) item.qty = 1;
            renderCart();
        }

        function removeItem(id) {
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        document.getElementById('checkoutBtn').onclick = function() {
            cart = [];
            renderCart();
            document.getElementById('successMsg').style.display = '';
        };

        renderCart();
    </script>
</body>

</html>
