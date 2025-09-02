<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos | LUXE</title>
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
            position: relative;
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

        .cart-count {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            padding: 1.2rem;
            box-shadow: 0 4px 16px rgba(78, 205, 196, 0.07);
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 12px 32px rgba(78, 205, 196, 0.13);
        }

        .product-image {
            width: 100%;
            height: 160px;
            border-radius: 12px;
            background-size: cover;
            background-position: center;
            margin-bottom: 1rem;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
            color: #fff;
            text-align: center;
        }

        .product-price {
            color: #4ecdc4;
            font-weight: 700;
            margin-bottom: 0.7rem;
        }

        /* Modal */
        .modal-bg {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: #181818;
            border-radius: 18px;
            padding: 2rem;
            max-width: 420px;
            width: 95%;
            box-shadow: 0 8px 32px rgba(78, 205, 196, 0.13);
            position: relative;
            animation: modalIn 0.3s;
        }

        @keyframes modalIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.7rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .modal-close:hover {
            opacity: 1;
        }

        .modal-image {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            background-size: cover;
            background-position: center;
            margin-bottom: 1rem;
        }

        .modal-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #fff;
        }

        .modal-price {
            color: #4ecdc4;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.7rem;
        }

        .modal-desc {
            font-size: 1rem;
            opacity: 0.85;
            margin-bottom: 1rem;
        }

        .modal-features {
            margin-bottom: 1.2rem;
        }

        .modal-features li {
            font-size: 0.98rem;
            margin-bottom: 0.3rem;
            opacity: 0.8;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .modal-btn {
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.3rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .modal-btn:hover {
            background: linear-gradient(45deg, #4ecdc4, #ff6b6b);
            transform: scale(1.06);
        }

        @media (max-width: 700px) {
            .container {
                padding: 1rem 0.3rem;
            }

            .modal-content {
                padding: 1rem;
            }

            .top-bar {
                padding: 1rem 0.5rem 0.5rem 0.5rem;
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
        <button class="icon-btn" title="Carrito" onclick="window.location.href='{{ url('carrito') }}'">
            <!-- Cart SVG -->
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" style="vertical-align:middle;">
                <circle cx="9" cy="21" r="1" fill="currentColor" />
                <circle cx="20" cy="21" r="1" fill="currentColor" />
                <path
                    d="M1 1H5L7.68 14.39C7.86 15.28 8.62 16 9.53 16H19.5C20.33 16 21.04 15.36 21.18 14.54L22.46 7.54C22.61 6.68 21.94 6 21.07 6H6"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </div>
    <div class="container">
        <div class="title">Catálogo de Productos</div>
        <div class="product-grid" id="productGrid"></div>
    </div>
    <!-- Modal -->
    <div class="modal-bg" id="modalBg">
        <div class="modal-content" id="modalContent">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <div class="modal-image" id="modalImage"></div>
            <div class="modal-name" id="modalName"></div>
            <div class="modal-price" id="modalPrice"></div>
            <div class="modal-desc" id="modalDesc"></div>
            <ul class="modal-features" id="modalFeatures"></ul>
            <div class="modal-actions">
                <button class="modal-btn" onclick="closeModal()">Cerrar</button>
            </div>
        </div>
    </div>
    <script>
        // Productos de ejemplo
        const products = [{
                name: "Auriculares Inalámbricos Pro",
                price: 249.99,
                image: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80",
                desc: "Auriculares premium con cancelación de ruido, sonido envolvente y batería de larga duración.",
                features: ["Bluetooth 5.2", "Hasta 30h de batería", "Carga rápida", "Estuche magnético"]
            },
            {
                name: "Reloj de Lujo Chronos",
                price: 1299.00,
                image: "https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=600&q=80",
                desc: "Reloj suizo de precisión con correa de cuero genuino y cristal de zafiro.",
                features: ["Resistente al agua 100m", "Cristal de zafiro", "Movimiento automático", "Edición limitada"]
            },
            {
                name: "Bolso Fashionista",
                price: 349.50,
                image: "https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=600&q=80",
                desc: "Bolso de diseñador con acabados premium y espacio para todo lo que necesitas.",
                features: ["Cuero vegano", "Bolsillos internos", "Cierre magnético", "Correa ajustable"]
            },
            {
                name: "Gafas de Sol Polarizadas",
                price: 119.99,
                image: "https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?auto=format&fit=crop&w=600&q=80",
                desc: "Protege tus ojos con estilo. Lentes polarizadas y montura ultraligera.",
                features: ["Protección UV400", "Montura de aluminio", "Estuche incluido", "Diseño unisex"]
            },
            {
                name: "Smartwatch Elegance",
                price: 499.00,
                image: "https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=600&q=80",
                desc: "Smartwatch con pantalla AMOLED, monitoreo de salud y diseño elegante.",
                features: ["Pantalla AMOLED", "GPS integrado", "Resistente al agua", "Notificaciones inteligentes"]
            },
            {
                name: "Mochila Urban",
                price: 89.99,
                image: "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80",
                desc: "Mochila moderna y resistente, ideal para ciudad y viajes.",
                features: ["Material impermeable", "Compartimento para laptop", "Diseño ergonómico",
                    "Bolsillos secretos"
                ]
            },
            {
                name: "Perfume Royal",
                price: 199.00,
                image: "https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=600&q=80",
                desc: "Fragancia exclusiva, sofisticada y duradera.",
                features: ["Notas amaderadas", "Presentación de lujo", "Larga duración", "Unisex"]
            },
            {
                name: "Cartera Minimal",
                price: 59.99,
                image: "https://images.unsplash.com/photo-1465101178521-c1a9136a3b99?auto=format&fit=crop&w=600&q=80",
                desc: "Cartera compacta y elegante, perfecta para el día a día.",
                features: ["Cuero genuino", "Protección RFID", "Ultra delgada", "Varios colores"]
            }
        ];

        // Renderizar productos
        const grid = document.getElementById('productGrid');
        products.forEach((p, idx) => {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <div class="product-image" style="background-image:url('${p.image}')"></div>
                <div class="product-name">${p.name}</div>
                <div class="product-price">$${p.price.toFixed(2)}</div>
            `;
            card.onclick = () => showModal(idx);
            grid.appendChild(card);
        });

        // Modal
        function showModal(idx) {
            const p = products[idx];
            document.getElementById('modalImage').style.backgroundImage = `url('${p.image}')`;
            document.getElementById('modalName').textContent = p.name;
            document.getElementById('modalPrice').textContent = `$${p.price.toFixed(2)}`;
            document.getElementById('modalDesc').textContent = p.desc;
            document.getElementById('modalFeatures').innerHTML = p.features.map(f => `<li>✔️ ${f}</li>`).join('');
            document.getElementById('modalBg').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalBg').style.display = 'none';
            document.body.style.overflow = '';
        }
        // Cerrar modal con fondo o Escape
        document.getElementById('modalBg').onclick = function(e) {
            if (e.target === this) closeModal();
        };
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>

</html>
