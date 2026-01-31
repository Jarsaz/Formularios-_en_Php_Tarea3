# Sistema de Ventas 

## 📋 Descripción General

Sistema web de gestión de ventas desarrollado en PHP 5.4+ con interfaz moderna usando Bootstrap 5.0.2. Permite a los usuarios registrarse, autenticarse y realizar pedidos con cálculo automático de precios, impuestos y cambio.

---

## Asignatura: Aplicaciones y Tecnologías Web
NRC: 29314

Integrantes GRUPO 4
1. Briggette Floril
2. Abigail Reyes
3. Felix Narvaéz
4. Katherine Vargas
5. Sebastian Sandoval

---

## ✨ Características Principales

### 🔐 Autenticación
- Registro de usuarios con validación email
- Login seguro con sesiones PHP
- Logout con destrucción de sesión
- Validación de contraseñas (mínimo 4 caracteres)

### 🛍️ Sistema de Ventas
- Catálogo de 8 productos con precios
- 3 paquetes predefinidos
- Selección personalizada de productos
- Cálculos automáticos en tiempo real (Subtotal, IVA 16%, Total, Cambio)
- Generación de recibos detallados

### 💻 Interfaz Moderna
- Bootstrap 5.0.2 (Local)
- Diseño profesional y sobrio
- Totalmente responsivo
- Gradientes sofisticados
- Animaciones suaves

---

## 🚀 Instalación Rápida

### Paso 1: Copiar Archivos
```
Copia la carpeta a: C:\xampp\htdocs\php\tarea_formularios\
```

### Paso 2: Acceder al Sistema
```
URL: http://localhost/php/tarea_formularios/
```

### Paso 3: Credenciales de Prueba
```
Usuario: usuario
Contraseña: usuario
```

---

## 📁 Estructura de Archivos

```
tarea_formularios/
├── index.php              → Página de entrada
├── login.php              → Autenticación (181 líneas)
├── registro.php           → Registro de usuarios (206 líneas)
├── ventas.php             → Sistema principal (848 líneas)
├── logout.php             → Cierre de sesión
├── config.php             → Configuración centralizada
├── test.php               → Verificación del sistema
├── usuarios.txt           → Base de datos (auto-creado)
├── css/
│   └── estilos.css        → Estilos complementarios
├── bootstrap-5.0.2-dist/  → Bootstrap offline (opcional)
└── README.md              → Este archivo
```

---

## 🔍 Uso del Sistema

### 1. Registrarse
- URL: `http://localhost/php/tarea_formularios/registro.php`
- Completa: Usuario, Email, Contraseña, Confirmación
- Click: "Registrarse" → Redirige a login

### 2. Iniciar Sesión
- URL: `http://localhost/php/tarea_formularios/login.php`
- Ingresa: Usuario y Contraseña
- Click: "Entrar"

### 3. Realizar Pedidos
- Selecciona un paquete O agrega productos individuales
- Los cálculos se actualizan automáticamente
- Ingresa monto de pago
- Click: "Pagar"
- Recibe recibo con detalles

### 4. Cerrar Sesión
- Click en "Cerrar sesión" en cualquier página

---

## 💰 Catálogo de Productos

| Producto | Precio |
|----------|--------|
| Hamburguesa | $35.00 |
| Papas | $15.00 |
| Refresco | $12.00 |
| Pizza | $70.00 |
| Nuggets | $25.00 |
| Ensalada | $30.00 |
| Yogurth | $15.00 |
| Agua | $12.00 |

### Paquetes Predefinidos
1. **Paquete 1**: Hamburguesa + Papas + Refresco = $62.00
2. **Paquete 2**: Pizza + Nuggets + Refresco = $107.00
3. **Paquete 3**: Ensalada + Yogurth + Agua = $57.00

---

## ✅ Validaciones Implementadas

### Registro
- ✅ Email válido (RFC 5322)
- ✅ Contraseña mínimo 4 caracteres
- ✅ Confirmación de contraseña debe coincidir
- ✅ Usuario no puede repetirse
- ✅ Todos los campos requeridos

### Ventas
- ✅ Mínimo un producto seleccionado
- ✅ Pago igual o mayor al total
- ✅ Valores numéricos válidos

---

## 🔧 Configuración

### Cambiar Precios de Productos
En `ventas.php`, línea ~16:
```php
'hamburguesa' => ['nombre' => 'Hamburguesa', 'precio' => 35.00],
//                                                          ↑
//                                               Cambia este número
```

### Cambiar Tasa de IVA
En `ventas.php`, línea ~87:
```php
$iva = $subtotal * 0.16;  // 16% actual
                    ↑
          Cambia a: 0.10 (10%), 0.21 (21%), etc.
```

### Agregar Nuevo Producto
En `ventas.php`, línea ~14:
```php
'nuevo_id' => ['nombre' => 'Nuevo Producto', 'precio' => 50.00],
```

### Agregar Nuevo Paquete
En `ventas.php`, línea ~31:
```php
'paquete4' => [
    'nombre' => 'Descripción del Paquete',
    'productos' => ['hamburguesa' => 1, 'papas' => 2]
],
```
---

## 📱 Responsividad

El sistema es completamente responsivo:
- **Móvil** (< 576px): Layout single-column
- **Tablet** (576px - 768px): Layout adaptado
- **Desktop** (> 768px): Layout completo 2-columnas

---

## 🔐 Seguridad

### Implementado
- ✅ Sanitización de entrada (`htmlspecialchars`)
- ✅ Validación servidor (no confiar en cliente)
- ✅ Sesiones PHP para autenticación
- ✅ Archivo de usuarios no accesible directamente

### Recomendaciones para Producción
- Usar base de datos MySQL/PostgreSQL
- Implementar hash de contraseñas (`password_hash`)
- Usar HTTPS obligatorio
- Validación más estricta
- Rate limiting para login

---

## 📊 Estadísticas del Código

| Métrica | Valor |
|---------|-------|
| Archivos PHP | 7 |
| Líneas PHP Total | ~1,100 |
| Líneas CSS | ~940 |
| Líneas JavaScript | ~150 |
| Validaciones | 15+ reglas |
| Productos | 8 |
| Paquetes | 3 |

---

## 🧪 Verificación del Sistema

Para verificar que todo funciona correctamente, accede a:
```
http://localhost/php/tarea_formularios/test.php
```

Esta página verifica:
- ✓ Versión de PHP
- ✓ Extensiones necesarias
- ✓ Permisos de archivo
- ✓ Bootstrap 5.0.2 Local
- ✓ Cálculos de ejemplo

---

## 💡 Funcionalidades Técnicas

### JavaScript
- Cálculos automáticos en tiempo real
- Auto-relleno de productos según paquete
- Validación de pago
- Sin dependencias externas

### PHP
- Validación servidor robusta
- Manejo de sesiones
- Almacenamiento en archivo
- Manejo seguro de errores
- Sanitización de datos

### HTML5
- Validación cliente
- Estructura semántica
- Atributos accesibles
- Formularios modernos

---

## 🚀 Inicio Rápido en 5 Pasos

1. **Copiar carpeta** en `C:\xampp\htdocs\php\`
2. **Abrir navegador**: `http://localhost/php/tarea_formularios/`
3. **Login**: usuario / usuario
4. **Seleccionar paquete** o productos
5. **Ingresar pago** y generar recibo

---

## 📞 Soporte

Para problemas:
1. Abre DevTools (F12) → Console → Revisa errores
2. Verifica archivo `usuarios.txt` exista
3. Revisa permisos de carpeta
4. Consulta comentarios en el código PHP
5. Revisa esta documentación

---

## 🔄 Actualización de Datos

### Archivo usuarios.txt
Formato: `usuario|email|contraseña`

Ejemplo:
```
usuario|usuario@mail.com|usuario
admin|admin@mail.com|admin123
```

Se crea automáticamente al registrar el primer usuario.

---
