 <?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
$usuario = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Belleza Premium</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff0f5;
            margin: 0;
            padding: 0;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        .header h2 {
            margin: 0;
            color: #d81b60;
        }
        form button.btn-rosa {
            background-color: #f06292;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .section-title {
            color: #c2185b;
            margin-bottom: 20px;
            text-align: center;
        }
        .product-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .product-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            width: 250px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .image-container img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
        }
        .product-card h4 {
            margin: 10px 0 5px;
            font-size: 18px;
            color: #333;
        }
        .descripcion {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }
        .price {
            font-weight: bold;
            margin: 10px 0;
            color: #c2185b;
        }
        .btn-rosa {
            background-color: #e91e63;
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-rosa:hover {
            background-color: #c2185b;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="header">
        <h2>¡Hola, <?= $usuario ?>!</h2>
        <form method="post" action="logout.php">
            <button type="submit" class="btn-rosa">Cerrar Sesión</button>
        </form>
    </div>
    <h3 class="section-title">Nuestros Productos Estrella</h3>
    <div class="product-grid">
        <?php
        $productos = [
            [
                'img'=>'https://www.garnier.com.mx/-/media/project/loreal/brand-sites/garnier/latam/mx/products/skin-care/product-type/face-care/crema-hidratante.png',
                'titulo'=>'Crema Hidratante',
                'desc'=>'Hidratación profunda con ácido hialurónico',
                'precio'=>'$299 MXN'
            ],
            [
                'img'=>'https://beautycreationscosmetics.com.mx/cdn/shop/files/beauty-creations-cosmetics-mx-beauty-creations-paleta-de-sombras-nude-x-15-paleta-de-sombras-cosmetics-nxe15-410407.webp?v=1723557682',
                'titulo'=>'Paleta de Sombras',
                'desc'=>'Tonos mate y brillantes versátiles',
                'precio'=>'$449 MXN'
            ],
            [
                'img'=>'https://media.vogue.mx/photos/636c0904ac560490f3136dfa/master/w_1600%2Cc_limit/Mascarillas-Hidratantes-Garnier.jpg',
                'titulo'=>'Mascarilla Facial',
                'desc'=>'Colágeno y vitamina E para renovar tu piel',
                'precio'=>'$199 MXN'
            ],
        ];
        foreach ($productos as $p): ?>
        <div class="product-card">
            <div class="image-container">
                <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['titulo']) ?>">
            </div>
            <h4><?= htmlspecialchars($p['titulo']) ?></h4>
            <p class="descripcion"><?= htmlspecialchars($p['desc']) ?></p>
            <p class="price"><?= htmlspecialchars($p['precio']) ?></p>
            <button class="btn-rosa">Agregar al carrito</button>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>