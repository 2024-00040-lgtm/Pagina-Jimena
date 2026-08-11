<?php
include 'conexion.php';

// 1. AÑADIR PERFUME CON IMAGEN
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $imagen = $_POST['imagen'];

    // Si el usuario deja la imagen vacía, asignamos una elegante por defecto
    if (empty($imagen)) {
        $imagen = 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=500';
    }

    $sql = "INSERT INTO productos (nombre, precio, stock, imagen) VALUES ('$nombre', '$precio', '$stock', '$imagen')";
    $conexion->query($sql);
    header("Location: index.php");
}

// 2. ELIMINAR PERFUME
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM productos WHERE id = $id";
    $conexion->query($sql);
    header("Location: index.php");
}

// 3. BUSCAR / LISTAR PERFUMES
$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';
$sql_select = "SELECT * FROM productos WHERE nombre LIKE '%$busqueda%' ORDER BY id DESC";
$resultado = $conexion->query($sql_select);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio 3 - Rouge & Noir Parfums</title>
    <!-- Fuentes Elegantes de Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;900&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0a0506;
            --card-bg: #140b0d;
            --red-crimson: #8b0000;
            --red-vivid: #d62828;
            --gold-accent: #d4af37;
            --text-light: #f5f5f5;
            --text-muted: #a39295;
            --border-red: #3a1116;
            --input-bg: #1c0e11;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Montserrat', sans-serif;
            padding: 40px 20px;
            background-image: radial-gradient(circle at top center, #2b0408 0%, #0a0506 70%);
            min-height: 100vh;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-family: 'Cinzel', serif;
            font-size: 2.8rem;
            font-weight: 900;
            letter-spacing: 4px;
            color: var(--text-light);
            text-transform: uppercase;
            text-shadow: 0 0 15px rgba(214, 40, 40, 0.4);
        }

        .header h1 span {
            color: var(--red-vivid);
        }

        .header p {
            color: var(--gold-accent);
            font-size: 0.95rem;
            letter-spacing: 2px;
            margin-top: 8px;
            text-transform: uppercase;
            font-weight: 300;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 40px;
        }

        @media (max-width: 950px) {
            .container {
                grid-template-columns: 1fr;
            }
        }

        .card-panel {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid var(--border-red);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7), 0 0 20px rgba(139, 0, 0, 0.15);
        }

        .card-panel h2 {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            margin-bottom: 25px;
            color: var(--gold-accent);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-red);
            padding-bottom: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--border-red);
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            background-color: var(--input-bg);
            color: var(--text-light);
            transition: all 0.3s;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            border-color: var(--red-vivid);
            box-shadow: 0 0 10px rgba(214, 40, 40, 0.3);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--red-crimson), var(--red-vivid));
            color: #ffffff;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 5px 15px rgba(214, 40, 40, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(214, 40, 40, 0.5);
            filter: brightness(1.1);
        }

        .search-box {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        .search-box input {
            background-color: var(--input-bg);
        }

        .search-box .btn-search {
            background: transparent;
            border: 1px solid var(--gold-accent);
            color: var(--gold-accent);
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .search-box .btn-search:hover {
            background-color: var(--gold-accent);
            color: var(--bg-dark);
        }

        /* Galería Estilo Tarjetas Visuales */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: var(--input-bg);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-red);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: var(--red-vivid);
            box-shadow: 0 10px 25px rgba(214, 40, 40, 0.25);
        }

        .product-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid var(--border-red);
        }

        .product-info {
            padding: 18px;
        }

        .product-id {
            font-size: 0.7rem;
            color: var(--gold-accent);
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .product-title {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gold-accent);
        }

        .product-stock {
            font-size: 0.75rem;
            background-color: rgba(139, 0, 0, 0.4);
            color: #ff9999;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid var(--red-crimson);
        }

        .card-actions {
            padding: 0 18px 18px 18px;
        }

        .btn-eliminar {
            display: block;
            text-align: center;
            background-color: rgba(214, 40, 40, 0.1);
            color: #ff6b6b;
            border: 1px solid var(--red-crimson);
            padding: 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .btn-eliminar:hover {
            background-color: var(--red-vivid);
            color: white;
        }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>ROUGE <span>&</span> NOIR</h1>
        <p>El arte de la seducción hecho fragancia</p>
    </div>

    <div class="container">
        <!-- Formulario para Registrar Perfumes -->
        <div class="card-panel">
            <h2>🍷 Registrar Fragancia</h2>
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Nombre del Perfume</label>
                    <input type="text" name="nombre" placeholder="Ej. Black Opium Intense" required>
                </div>
                
                <div class="form-group">
                    <label>Precio ($ USD)</label>
                    <input type="number" step="0.01" name="precio" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label>Frascos en Stock</label>
                    <input type="number" name="stock" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>URL de Imagen (Opcional)</label>
                    <input type="text" name="imagen" placeholder="https://ejemplo.com/imagen.jpg">
                </div>
                
                <button type="submit" name="agregar" class="btn-submit">Guardar en Colección</button>
            </form>
        </div>

        <!-- Catálogo Visual -->
        <div class="card-panel">
            <h2>📜 Colección Exclusiva</h2>
            
            <form action="index.php" method="GET" class="search-box">
                <input type="text" name="buscar" placeholder="Buscar por perfume o nota..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="btn-search">Buscar</button>
            </form>

            <div class="products-grid">
                <?php if($resultado && $resultado->num_rows > 0): ?>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                    <?php 
                        // Imagen por defecto si viene vacía
                        $img = !empty($row['imagen']) ? $row['imagen'] : 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=500';
                    ?>
                    <div class="product-card">
                        <div>
                            <img src="<?php echo htmlspecialchars($img); ?>" alt="Perfume" class="product-img" onerror="this.src='https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=500'">
                            <div class="product-info">
                                <div class="product-id">REF. #<?php echo $row['id']; ?></div>
                                <h3 class="product-title"><?php echo htmlspecialchars($row['nombre']); ?></h3>
                                <div class="product-details">
                                    <span class="product-price">Q<?php echo number_format($row['precio'], 2); ?></span>
                                    <span class="product-stock"><?php echo $row['stock']; ?> dispon.</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-actions">
                            <a href="index.php?eliminar=<?php echo $row['id']; ?>" class="btn-eliminar" onclick="return confirm('¿Deseas retirar esta fragancia de la colección?')">Eliminar</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">No se encontraron fragancias en el inventario.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>