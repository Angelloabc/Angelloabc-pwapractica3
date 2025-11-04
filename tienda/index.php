<?php
// Arreglo de productos en PHP
$productos = [
    [
        "id" => 1,
        "nombre" => "Laptop Lenovo",
        "descripcion" => "Laptop potente para trabajo y estudio.",
        "precio" => 850.00,
        "imagen" => "https://markosoft.com.ec/wp-content/uploads/2024/09/71bphKmt0DL._AC_SL1500_.jpg"
    ],  
    [
        "id" => 2,
        "nombre" => "Mouse inalámbrico",
        "descripcion" => "Mouse ergonómico con conexión Bluetooth.",
        "precio" => 25.50,
        "imagen" => "https://http2.mlstatic.com/D_NQ_NP_860341-MLA74153714505_012024-O.webp"
    ],
    [
        "id" => 3,
        "nombre" => "Teclado mecánico",
        "descripcion" => "Teclado con retroiluminación RGB.",
        "precio" => 55.75,
        "imagen" => "https://m.media-amazon.com/images/I/71FSIp+tDNL._AC_SL1500_.jpg"
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tienda Virtual</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f6f6f6;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #4CAF50;
      color: white;
      padding: 15px;
      text-align: center;
    }
    .contenedor {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 20px;
    }
    .producto {
      background-color: white;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin: 10px;
      width: 250px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .producto:hover {
      transform: scale(1.05);
    }
    .producto img {
      width: 100%;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }
    .info {
      padding: 15px;
      text-align: center;
    }
    button {
      background-color: #4CAF50;
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
      border-radius: 5px;
    }
    button:hover {
      background-color: #45a049;
    }
    #carrito {
      background: white;
      border-radius: 10px;
      padding: 15px;
      margin: 20px auto;
      width: 90%;
      max-width: 600px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Tienda Virtual</h1>
  </header>

  <div class="contenedor">
    <?php foreach($productos as $producto): ?>
      <div class="producto">
        <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
        <div class="info">
          <h3><?= $producto['nombre'] ?></h3>
          <p><?= $producto['descripcion'] ?></p>
          <p><strong>$<?= number_format($producto['precio'], 2) ?></strong></p>
          <button onclick="agregarAlCarrito('<?= $producto['nombre'] ?>', <?= $producto['precio'] ?>)">Agregar al carrito</button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div id="carrito">
    <h2>🛒 Carrito de compras</h2>
    <ul id="listaCarrito"></ul>
    <h3>Total: $<span id="total">0.00</span></h3>
  </div>

  <script>
    const listaCarrito = document.getElementById("listaCarrito");
    const total = document.getElementById("total");
    let carrito = [];
    let totalCompra = 0;

    function agregarAlCarrito(nombre, precio) {
      carrito.push({ nombre, precio });
      totalCompra += precio;

      const item = document.createElement("li");
      item.textContent = `${nombre} - $${precio.toFixed(2)}`;
      listaCarrito.appendChild(item);
      total.textContent = totalCompra.toFixed(2);
    }
  </script>

</body>
</html>
