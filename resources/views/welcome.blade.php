<!-- filepath: c:\Users\Santiago\Documents\Proyectos\git-github\resources\views\welcome.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bienvenido a LUXE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: #0a0a0a;
            color: #fff;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo {
            font-size: 2.7rem;
            font-weight: 900;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
        }

        .subtitle {
            color: #4ecdc4;
            font-size: 1.3rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .about-section {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 18px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 8px 32px rgba(78, 205, 196, 0.07);
        }

        .about-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #ff6b6b;
        }

        .about-text {
            font-size: 1.1rem;
            opacity: 0.85;
            margin-bottom: 1.2rem;
        }

        .values-list {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 1.5rem;
        }

        .value-item {
            background: rgba(78, 205, 196, 0.08);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            flex: 1 1 200px;
            min-width: 180px;
            text-align: center;
        }

        .value-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .products-preview-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: #4ecdc4;
            text-align: center;
        }

        .products-preview {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.04);
            border-radius: 16px;
            padding: 1.2rem;
            width: 260px;
            box-shadow: 0 4px 16px rgba(78, 205, 196, 0.07);
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.2s, box-shadow 0.2s;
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

        .details-btn {
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.3rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
            margin-top: auto;
        }

        .details-btn:hover {
            background: linear-gradient(45deg, #4ecdc4, #ff6b6b);
            transform: scale(1.06);
        }

        .footer {
            text-align: center;
            color: #4ecdc4;
            opacity: 0.7;
            margin-top: 3rem;
            font-size: 0.95rem;
        }

        @media (max-width: 800px) {
            .container {
                padding: 1rem;
            }

            .products-preview {
                flex-direction: column;
                align-items: center;
            }

            .values-list {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">LUXE</div>
            <div class="subtitle">Bienvenido a la experiencia premium</div>
        </div>
        <section class="about-section">
            <div class="about-title">¿Quiénes somos?</div>
            <div class="about-text">
                En <b>LUXE</b> creemos que el lujo y la calidad deben estar al alcance de todos. Somos una tienda
                apasionada por seleccionar productos exclusivos, modernos y funcionales para quienes buscan lo
                mejor.<br>
                Nuestra misión es ofrecerte una experiencia de compra única, con atención personalizada y productos que
                marcan la diferencia.
            </div>
            <div class="values-list">
                <div class="value-item">
                    <div class="value-icon">✨</div>
                    <div><b>Calidad Premium</b></div>
                    <div style="font-size:0.98rem;opacity:0.8;">Solo productos seleccionados por expertos.</div>
                </div>
                <div class="value-item">
                    <div class="value-icon">🚚</div>
                    <div><b>Envío Rápido</b></div>
                    <div style="font-size:0.98rem;opacity:0.8;">Recibe tu pedido en tiempo récord.</div>
                </div>
                <div class="value-item">
                    <div class="value-icon">💬</div>
                    <div><b>Atención Personalizada</b></div>
                    <div style="font-size:0.98rem;opacity:0.8;">Estamos para ayudarte en cada paso.</div>
                </div>
            </div>
        </section>
        <div class="products-preview-title">Productos destacados</div>
        <div class="products-preview">
            <div class="product-card">
                <div class="product-image"
                    style="background-image:url('https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80');">
                </div>
                <div class="product-name">Auriculares Inalámbricos Pro</div>
                <div class="product-price">$249.99</div>
                <button class="details-btn" onclick="window.location.href='{{ url('detalles') }}'">Conocer más</button>
            </div>
            <div class="product-card">
                <div class="product-image"
                    style="background-image:url('https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=600&q=80');">
                </div>
                <div class="product-name">Reloj de Lujo Chronos</div>
                <div class="product-price">$1299.00</div>
                <button class="details-btn" onclick="window.location.href='{{ url('detalles') }}'">Conocer más</button>
            </div>
            <div class="product-card">
                <div class="product-image"
                    style="background-image:url('https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=600&q=80');">
                </div>
                <div class="product-name">Bolso Fashionista</div>
                <div class="product-price">$349.50</div>
                <button class="details-btn" onclick="window.location.href='{{ url('detalles') }}'">Conocer más</button>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} LUXE. Todos los derechos reservados.
        </div>
    </div>
</body>

</html>
