<?php
/**
 * Configuración del Sistema de Ventas
 * 
 * Este archivo contiene constantes y configuraciones globales
 * para el sistema de ventas.
 */

// ===== CONFIGURACIÓN DEL SISTEMA =====

// Tasa de IVA (16% = 0.16)
define('TASA_IVA', 0.16);

// Archivo de almacenamiento de usuarios
define('ARCHIVO_USUARIOS', 'usuarios.txt');

// Zonas horarias soportadas
define('TIMEZONE', 'America/Mexico_City');

// ===== CATÁLOGO DE PRODUCTOS =====
// Este array define todos los productos disponibles
$PRODUCTO_CATALOGO = [
    'hamburguesa' => [
        'nombre' => 'Hamburguesa',
        'precio' => 35.00,
        'descripcion' => 'Hamburguesa clásica'
    ],
    'papas' => [
        'nombre' => 'Papas',
        'precio' => 15.00,
        'descripcion' => 'Papas fritas'
    ],
    'refresco' => [
        'nombre' => 'Refresco',
        'precio' => 12.00,
        'descripcion' => 'Bebida refrescante'
    ],
    'pizza' => [
        'nombre' => 'Pizza',
        'precio' => 70.00,
        'descripcion' => 'Pizza grande'
    ],
    'nuggets' => [
        'nombre' => 'Nuggets',
        'precio' => 25.00,
        'descripcion' => 'Nuggets crujientes'
    ],
    'ensalada' => [
        'nombre' => 'Ensalada',
        'precio' => 30.00,
        'descripcion' => 'Ensalada fresca'
    ],
    'yogurth' => [
        'nombre' => 'Yogurth',
        'precio' => 15.00,
        'descripcion' => 'Yogurth natural'
    ],
    'agua' => [
        'nombre' => 'Agua',
        'precio' => 12.00,
        'descripcion' => 'Agua purificada'
    ]
];

// ===== PAQUETES PREDEFINIDOS =====
// Combinaciones de productos con descuento implícito
$PAQUETES_OFERTAS = [
    'paquete1' => [
        'nombre' => 'Paquete 1: Hamburguesa, Papas y Refresco',
        'productos' => [
            'hamburguesa' => 1,
            'papas' => 1,
            'refresco' => 1
        ],
        'precio_total' => 62.00
    ],
    'paquete2' => [
        'nombre' => 'Paquete 2: Pizza, Nuggets y Refresco',
        'productos' => [
            'pizza' => 1,
            'nuggets' => 1,
            'refresco' => 1
        ],
        'precio_total' => 107.00
    ],
    'paquete3' => [
        'nombre' => 'Paquete 3: Ensalada, Yogurth y Agua',
        'productos' => [
            'ensalada' => 1,
            'yogurth' => 1,
            'agua' => 1
        ],
        'precio_total' => 57.00
    ]
];

// ===== COLORES DEL TEMA =====
$COLORES_TEMA = [
    'primary' => '#667eea',
    'secondary' => '#764ba2',
    'success' => '#28a745',
    'danger' => '#dc3545',
    'warning' => '#ffc107',
    'info' => '#17a2b8',
    'light' => '#f8f9fa',
    'dark' => '#343a40'
];

// ===== MENSAJES DEL SISTEMA =====
$MENSAJES = [
    'registro_exitoso' => '¡Registro exitoso! Redirigiendo a login...',
    'usuario_duplicado' => 'El usuario ya existe, elige otro nombre',
    'credenciales_invalidas' => 'Usuario o contraseña incorrectos',
    'campos_requeridos' => 'Todos los campos son requeridos',
    'email_invalido' => 'El correo electrónico no es válido',
    'contrasenas_no_coinciden' => 'Las contraseñas no coinciden',
    'contrasena_corta' => 'La contraseña debe tener al menos 4 caracteres',
    'pago_insuficiente' => 'El monto ingresado es insuficiente',
    'producto_requerido' => 'Por favor, selecciona al menos un producto o paquete'
];

// Establecer zona horaria
date_default_timezone_set(TIMEZONE);
?>
