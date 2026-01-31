<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'] ?? '';
$nombre = $_SESSION['nombre'] ?? $usuario;

// Definir catálogo de productos
$catalogo = [
    'hamburguesa' => ['nombre' => 'Hamburguesa', 'precio' => 35.00],
    'papas' => ['nombre' => 'Papas', 'precio' => 15.00],
    'refresco' => ['nombre' => 'Refresco', 'precio' => 12.00],
    'pizza' => ['nombre' => 'Pizza', 'precio' => 70.00],
    'nuggets' => ['nombre' => 'Nuggets', 'precio' => 25.00],
    'ensalada' => ['nombre' => 'Ensalada', 'precio' => 30.00],
    'yogurth' => ['nombre' => 'Yogurth', 'precio' => 15.00],
    'agua' => ['nombre' => 'Agua', 'precio' => 12.00]
];

// Definir paquetes
$paquetes = [
    'paquete1' => [
        'nombre' => 'Hamburguesa, Papas y Refresco',
        'productos' => ['hamburguesa' => 1, 'papas' => 1, 'refresco' => 1]
    ],
    'paquete2' => [
        'nombre' => 'Pizza, Nuggets y Refresco',
        'productos' => ['pizza' => 1, 'nuggets' => 1, 'refresco' => 1]
    ],
    'paquete3' => [
        'nombre' => 'Ensalada, Yogurth y Agua',
        'productos' => ['ensalada' => 1, 'yogurth' => 1, 'agua' => 1]
    ]
];

// Inicializar variables
$subtotal = 0;
$iva = 0;
$total = 0;
$cambio = 0;
$pago = 0;
$paquete_seleccionado = '';
$productos_form = [];
$error_pago = '';
$pago_realizado = false;

// Inicializar productos con valores por defecto
foreach ($catalogo as $id => $producto) {
    $productos_form[$id] = 0;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capturar valores del formulario PRIMERO
    $paquete_seleccionado = isset($_POST['paquete']) ? $_POST['paquete'] : '';
    $pago = isset($_POST['pago']) ? floatval($_POST['pago']) : 0;
    
    // Capturar cantidades de productos del formulario
    foreach ($catalogo as $id => $producto) {
        $productos_form[$id] = isset($_POST[$id]) ? intval($_POST[$id]) : 0;
    }

    // Inicializar carrito vacío
    $productos_carrito = [];

    // Procesar paquete seleccionado
    if ($paquete_seleccionado && $paquete_seleccionado !== 'otros' && isset($paquetes[$paquete_seleccionado])) {
        foreach ($paquetes[$paquete_seleccionado]['productos'] as $producto_id => $cantidad) {
            if (isset($catalogo[$producto_id])) {
                $productos_carrito[$producto_id] = $cantidad;
            }
        }
    } else {
        // Si no hay paquete o es "otros", usar valores del formulario
        foreach ($productos_form as $id => $cantidad) {
            if ($cantidad > 0) {
                $productos_carrito[$id] = $cantidad;
            }
        }
    }

    // Calcular subtotal basado en el carrito
    $subtotal = 0;
    foreach ($productos_carrito as $producto_id => $cantidad) {
        if (isset($catalogo[$producto_id])) {
            $subtotal += $catalogo[$producto_id]['precio'] * $cantidad;
        }
    }

    // Calcular IVA y total
    $iva = $subtotal * 0.16;
    $total = $subtotal + $iva;

    // Procesar pago solo si se presiona el botón
    if (isset($_POST['pago'])) {
        if (empty($productos_carrito)) {
            $error_pago = "Por favor, selecciona al menos un producto o paquete";
        } elseif ($pago < $total) {
            $error_pago = "El monto ingresado ($" . number_format($pago, 2) . ") es insuficiente. Total a pagar: $" . number_format($total, 2);
        } else {
            $cambio = $pago - $total;
            $pago_realizado = true;
        }
    }
}

// Verificar si hay que mostrar el formulario o el recibo
$mostrar_recibo = $pago_realizado && !empty($productos_carrito);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas - Pedidos</title>
    <link href="bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #2d3748 0%, #1a365d 100%);
            --secondary-color: #374151;
            --success-color: #059669;
            --warning-color: #d97706;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }

        .header-ventas {
            background: var(--primary-gradient);
            color: white;
            padding: 30px 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .header-ventas-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-ventas h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }

        .usuario-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .usuario-info p {
            margin: 0;
            font-size: 16px;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: white;
            color: #667eea;
        }

        .container-ventas {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .formulario-ventas-nuevo {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contenedor-principal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .contenedor-principal {
                grid-template-columns: 1fr;
            }
        }

        .seccion-paquetes,
        .seccion-pedidos {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        }

        .titulo-seccion {
            background: var(--primary-gradient);
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            margin: -25px -25px 20px -25px;
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .radio-option-nuevo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            user-select: none;
        }

        .radio-option-nuevo:hover {
            background: #f0f2ff;
        }

        .radio-option-nuevo input[type="radio"] {
            display: none;
        }

        .radio-custom {
            width: 20px;
            height: 20px;
            border: 2px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .radio-option-nuevo input[type="radio"]:checked + .radio-custom {
            border-color: #667eea;
            background: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .radio-option-nuevo input[type="radio"]:checked + .radio-custom::after {
            content: '';
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .option-text {
            font-weight: 500;
            color: #333;
        }

        .lista-productos {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .producto-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 2px solid #f0f0f0;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .producto-row:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .cantidad-input-nuevo {
            width: 70px;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 6px;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
        }

        .cantidad-input-nuevo:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }

        .producto-datos {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
        }

        .producto-nombre {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .producto-precio {
            color: #667eea;
            font-weight: 700;
            font-size: 16px;
        }

        .seccion-pago {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 20px;
            align-items: flex-start;
        }

        @media (max-width: 768px) {
            .seccion-pago {
                grid-template-columns: 1fr;
            }
        }

        .columna-calculo,
        .columna-pago {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .fila-calculo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .fila-calculo label {
            font-weight: 600;
            color: #555;
            min-width: 120px;
        }

        .input-calculo-nuevo {
            flex-grow: 1;
            padding: 10px 14px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            background: #f8f9fa;
        }

        .input-calculo-nuevo:focus {
            border-color: #667eea;
            outline: none;
        }

        .input-total-nuevo {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .columna-boton {
            display: flex;
            flex-direction: column;
            gap: 10px;
            justify-content: center;
        }

        .btn-pagar-nuevo {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-pagar-nuevo:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-pagar-nuevo:active {
            transform: translateY(-1px);
        }

        .alert-error {
            padding: 12px 16px;
            background: #f8d7da;
            color: #721c24;
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }

        /* RECIBO */
        .recibo-contenedor {
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .recibo {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.15);
        }

        .recibo h2 {
            text-align: center;
            color: #28a745;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 700;
        }

        .recibo .fecha {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .recibo hr {
            margin: 20px 0;
            border: none;
            border-top: 2px dashed #ddd;
        }

        .recibo h3 {
            font-size: 16px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }

        .tabla-recibo {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .tabla-recibo th {
            background: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid #ddd;
        }

        .tabla-recibo td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .resumen-pago {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .linea-calculo {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
        }

        .linea-calculo.total-line {
            border-top: 2px solid #ddd;
            border-bottom: 2px solid #ddd;
            padding: 12px 0;
            font-size: 16px;
            color: #333;
        }

        .linea-calculo.cambio-line {
            color: #28a745;
            font-size: 16px;
            margin-top: 8px;
        }

        .botones-recibo {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>

<div class="header-ventas">
    <div class="header-ventas-content">
        <h1>Sistema de Ventas</h1>
        <div class="usuario-info">
            <p>Bienvenido, <strong><?php echo htmlspecialchars($nombre); ?></strong></p>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
        </div>
    </div>
</div>

<div class="container-ventas">
    
    <?php if ($mostrar_recibo): ?>
        
        <!-- RECIBO DE PAGO -->
        <div class="recibo-contenedor">
            <div class="recibo">
                <h2>✅ ¡Pago Realizado!</h2>
                <p class="fecha">Fecha: <?php echo date('d/m/Y H:i:s'); ?></p>

                <hr>

                <h3>Detalle de Productos</h3>
                <table class="tabla-recibo">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos_carrito as $producto_id => $cantidad): ?>
                            <?php if (isset($catalogo[$producto_id])): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($catalogo[$producto_id]['nombre']); ?></td>
                                    <td><?php echo $cantidad; ?></td>
                                    <td>$<?php echo number_format($catalogo[$producto_id]['precio'], 2); ?></td>
                                    <td>$<?php echo number_format($catalogo[$producto_id]['precio'] * $cantidad, 2); ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="resumen-pago">
                    <div class="linea-calculo">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="linea-calculo">
                        <span>IVA (16%):</span>
                        <span>$<?php echo number_format($iva, 2); ?></span>
                    </div>
                    <div class="linea-calculo total-line">
                        <span><strong>Total a Pagar:</strong></span>
                        <span><strong>$<?php echo number_format($total, 2); ?></strong></span>
                    </div>
                    <div class="linea-calculo">
                        <span>Monto Recibido:</span>
                        <span>$<?php echo number_format($pago, 2); ?></span>
                    </div>
                    <div class="linea-calculo cambio-line">
                        <span><strong>Cambio:</strong></span>
                        <span><strong>$<?php echo number_format($cambio, 2); ?></strong></span>
                    </div>
                </div>

                <div class="botones-recibo">
                    <a href="ventas.php" class="btn btn-primary">Nuevo Pedido</a>
                    <a href="logout.php" class="btn btn-secondary">Cerrar sesión</a>
                </div>
            </div>
        </div>

    <?php else: ?>
        
        <!-- FORMULARIO DE VENTAS - DISEÑO AMIGABLE -->
        <form method="POST" class="formulario-ventas-nuevo" id="formulario-ventas">

            <div class="contenedor-principal">
                
                <!-- SECCIÓN IZQUIERDA: PAQUETES -->
                <div class="seccion-paquetes">
                    <h3 class="titulo-seccion">Paquetes</h3>
                    
                    <div class="radio-group">
                        <label class="radio-option-nuevo">
                            <input type="radio" name="paquete" value="" class="paquete-radio" <?php echo ($paquete_seleccionado === '') ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span class="option-text">Ningún paquete</span>
                        </label>

                        <?php foreach ($paquetes as $id => $paquete): ?>
                            <label class="radio-option-nuevo">
                                <input type="radio" name="paquete" value="<?php echo $id; ?>" class="paquete-radio" <?php echo ($paquete_seleccionado === $id) ? 'checked' : ''; ?>>
                                <span class="radio-custom"></span>
                                <span class="option-text"><?php echo htmlspecialchars($paquete['nombre']); ?></span>
                            </label>
                        <?php endforeach; ?>

                        <label class="radio-option-nuevo">
                            <input type="radio" name="paquete" value="otros" class="paquete-radio" <?php echo ($paquete_seleccionado === 'otros') ? 'checked' : ''; ?>>
                            <span class="radio-custom"></span>
                            <span class="option-text">Otras opciones</span>
                        </label>
                    </div>
                </div>

                <!-- SECCIÓN DERECHA: PEDIDOS -->
                <div class="seccion-pedidos">
                    <h3 class="titulo-seccion">Pedidos</h3>
                    
                    <div class="lista-productos">
                        <?php foreach ($catalogo as $id => $producto): ?>
                            <div class="producto-row">
                                <input type="number" 
                                       id="<?php echo $id; ?>" 
                                       name="<?php echo $id; ?>" 
                                       min="0" 
                                       value="<?php echo htmlspecialchars($productos_form[$id]); ?>" 
                                       class="cantidad-input-nuevo producto-input"
                                       placeholder="0">
                                <div class="producto-datos">
                                    <span class="producto-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></span>
                                    <span class="producto-precio">$<?php echo number_format($producto['precio'], 2); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN PAGO -->
            <div class="seccion-pago">
                <div class="columna-calculo">
                    <div class="fila-calculo">
                        <label>SubTotal</label>
                        <input type="text" value="$<?php echo number_format($subtotal, 2); ?>" readonly class="input-calculo-nuevo" id="subtotal-display">
                    </div>

                    <div class="fila-calculo">
                        <label>IVA 16%</label>
                        <input type="text" value="$<?php echo number_format($iva, 2); ?>" readonly class="input-calculo-nuevo" id="iva-display">
                    </div>
                </div>

                <div class="columna-pago">
                    <div class="fila-calculo">
                        <label>Total a pagar</label>
                        <input type="text" value="$<?php echo number_format($total, 2); ?>" readonly class="input-calculo-nuevo input-total-nuevo" id="total-display">
                    </div>

                    <div class="fila-calculo">
                        <label>Pago</label>
                        <input type="number" 
                               name="pago" 
                               step="0.01" 
                               min="0" 
                               placeholder="0.00" 
                               class="input-calculo-nuevo"
                               id="pago-input"
                               value="<?php echo ($pago > 0) ? htmlspecialchars($pago) : ''; ?>">
                    </div>

                    <div class="fila-calculo">
                        <label>Cambio</label>
                        <input type="text" value="$<?php echo number_format($cambio, 2); ?>" readonly class="input-calculo-nuevo" id="cambio-display">
                    </div>
                </div>

                <div class="columna-boton">
                    <button type="submit" class="btn-pagar-nuevo">Pagar</button>
                    
                    <?php if (!empty($error_pago)): ?>
                        <div class="alert-error" style="margin-top: 15px; text-align: center;">
                            <strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error_pago); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </form>

        <!-- SCRIPT PARA MANEJO DE PAQUETES Y CÁLCULOS -->
        <script>
            // Datos de paquetes desde PHP
            const paquetes = <?php echo json_encode($paquetes); ?>;
            const catalogo = <?php echo json_encode($catalogo); ?>;

            // Referencias a elementos del DOM
            const formulario = document.getElementById('formulario-ventas');
            const paqueteRadios = document.querySelectorAll('.paquete-radio');
            const productoInputs = document.querySelectorAll('.producto-input');
            const pagoInput = document.getElementById('pago-input');

            // Event listeners para paquetes
            paqueteRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    limpiarProductos();
                    
                    if (this.value && this.value !== 'otros' && paquetes[this.value]) {
                        // Llenar productos del paquete seleccionado
                        const productos = paquetes[this.value].productos;
                        for (let productoId in productos) {
                            const input = document.getElementById(productoId);
                            if (input) {
                                input.value = productos[productoId];
                            }
                        }
                    }
                    calcularTotales();
                });
            });

            // Event listeners para inputs de productos
            productoInputs.forEach(input => {
                input.addEventListener('change', calcularTotales);
                input.addEventListener('input', calcularTotales);
            });

            // Event listener para pago
            pagoInput.addEventListener('change', calcularCambio);
            pagoInput.addEventListener('input', calcularCambio);

            // Función para limpiar productos
            function limpiarProductos() {
                productoInputs.forEach(input => {
                    input.value = '0';
                });
            }

            // Función para calcular totales
            function calcularTotales() {
                let subtotal = 0;

                productoInputs.forEach(input => {
                    const cantidad = parseInt(input.value) || 0;
                    const productoId = input.id;
                    if (catalogo[productoId]) {
                        subtotal += catalogo[productoId].precio * cantidad;
                    }
                });

                const iva = subtotal * 0.16;
                const total = subtotal + iva;

                // Actualizar display
                document.getElementById('subtotal-display').value = '$' + subtotal.toFixed(2);
                document.getElementById('iva-display').value = '$' + iva.toFixed(2);
                document.getElementById('total-display').value = '$' + total.toFixed(2);

                // Guardar en atributos data para el envío
                formulario.setAttribute('data-subtotal', subtotal);
                formulario.setAttribute('data-iva', iva);
                formulario.setAttribute('data-total', total);

                calcularCambio();
            }

            // Función para calcular cambio
            function calcularCambio() {
                const total = parseFloat(formulario.getAttribute('data-total')) || 0;
                const pago = parseFloat(pagoInput.value) || 0;
                const cambio = pago >= total ? pago - total : 0;

                document.getElementById('cambio-display').value = '$' + cambio.toFixed(2);
            }

            // Inicializar cálculos al cargar
            document.addEventListener('DOMContentLoaded', calcularTotales);
        </script>

    <?php endif; ?>

</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
