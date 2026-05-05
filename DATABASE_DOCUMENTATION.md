# Documentación de Base de Datos - Sistema E-Commerce

## Nombre de la Base de Datos
**`ventas_ecommerce`**

---

## Diagrama de Relaciones

```
┌─────────────────┐
│     USERS       │
├─────────────────┤
│ id (PK)         │
│ name            │
│ email (UNIQUE)  │
│ password        │
│ remember_token  │
│ created_at      │
│ updated_at      │
└─────────────────┘
        │
        ├─── 1:1 ──→ CARTS
        ├─── 1:N ──→ ADDRESSES
        ├─── 1:N ──→ ORDERS
        └─── 1:N ──→ REVIEWS

┌──────────────────────┐
│     CATEGORIES       │
├──────────────────────┤
│ id (PK)              │
│ name (UNIQUE)        │
│ slug (UNIQUE)        │
│ description          │
│ image_url            │
│ is_active            │
│ created_at           │
│ updated_at           │
│ deleted_at (SOFT)    │
└──────────────────────┘
        │
        └─── 1:N ──→ PRODUCTS

┌──────────────────────┐
│      PRODUCTS        │
├──────────────────────┤
│ id (PK)              │
│ category_id (FK)     │
│ name                 │
│ sku (UNIQUE)         │
│ description          │
│ price (DECIMAL)      │
│ cost (DECIMAL)       │
│ stock                │
│ low_stock_alert      │
│ image_url            │
│ is_active            │
│ created_at           │
│ updated_at           │
│ deleted_at (SOFT)    │
└──────────────────────┘
        │
        ├─── 1:N ──→ PRODUCT_IMAGES
        ├─── 1:N ──→ CART_ITEMS
        ├─── 1:N ──→ ORDER_ITEMS
        └─── 1:N ──→ REVIEWS

┌──────────────────────┐
│   PRODUCT_IMAGES     │
├──────────────────────┤
│ id (PK)              │
│ product_id (FK)      │
│ image_url            │
│ alt_text             │
│ sort_order           │
│ is_primary           │
│ created_at           │
│ updated_at           │
└──────────────────────┘

┌──────────────────────┐
│      ADDRESSES       │
├──────────────────────┤
│ id (PK)              │
│ user_id (FK)         │
│ address_type         │ (shipping, billing)
│ first_name           │
│ last_name            │
│ street_address       │
│ apartment_suite      │
│ city                 │
│ state_province       │
│ postal_code          │
│ country              │
│ phone                │
│ is_default           │
│ created_at           │
│ updated_at           │
└──────────────────────┘
        │
        ├─── 1:N ──→ ORDERS (como shipping_address_id)
        └─── 1:N ──→ ORDERS (como billing_address_id)

┌──────────────────────┐
│       CARTS          │
├──────────────────────┤
│ id (PK)              │
│ user_id (FK, UNIQUE) │
│ total_price          │
│ created_at           │
│ updated_at           │
└──────────────────────┘
        │
        └─── 1:N ──→ CART_ITEMS

┌──────────────────────┐
│    CART_ITEMS        │
├──────────────────────┤
│ id (PK)              │
│ cart_id (FK)         │
│ product_id (FK)      │
│ quantity             │
│ unit_price           │
│ created_at           │
│ updated_at           │
│ UNIQUE(cart_id,      │
│        product_id)   │
└──────────────────────┘

┌──────────────────────┐
│       ORDERS         │
├──────────────────────┤
│ id (PK)              │
│ user_id (FK)         │
│ shipping_address_id  │ (FK, nullable)
│ billing_address_id   │ (FK, nullable)
│ order_number (UNIQUE)│
│ status (ENUM)        │ pending, confirmed, processing,
│                      │ shipped, delivered, cancelled
│ subtotal (DECIMAL)   │
│ tax (DECIMAL)        │
│ shipping_cost        │
│ discount (DECIMAL)   │
│ total_amount         │
│ notes                │
│ confirmed_at         │
│ shipped_at           │
│ delivered_at         │
│ cancelled_at         │
│ created_at           │
│ updated_at           │
└──────────────────────┘
        │
        ├─── 1:N ──→ ORDER_ITEMS
        ├─── 1:N ──→ PAYMENTS
        └─── 1:N ──→ REVIEWS

┌──────────────────────┐
│    ORDER_ITEMS       │
├──────────────────────┤
│ id (PK)              │
│ order_id (FK)        │
│ product_id (FK)      │
│ quantity             │
│ unit_price (DECIMAL) │
│ subtotal (DECIMAL)   │
│ created_at           │
│ updated_at           │
└──────────────────────┘

┌──────────────────────┐
│      PAYMENTS        │
├──────────────────────┤
│ id (PK)              │
│ order_id (FK)        │
│ amount (DECIMAL)     │
│ payment_method       │ credit_card, debit_card,
│                      │ paypal, bank_transfer, cash
│ status (ENUM)        │ pending, processing, completed,
│                      │ failed, refunded
│ transaction_id       │ (UNIQUE, nullable)
│ reference            │
│ metadata             │
│ processed_at         │
│ created_at           │
│ updated_at           │
└──────────────────────┘

┌──────────────────────┐
│      REVIEWS         │
├──────────────────────┤
│ id (PK)              │
│ product_id (FK)      │
│ user_id (FK)         │
│ order_item_id (FK)   │ (nullable)
│ rating (1-5)         │
│ title                │
│ comment              │
│ is_verified          │
│ helpful_count        │
│ is_approved          │
│ created_at           │
│ updated_at           │
│ UNIQUE(product_id,   │
│        user_id)      │
└──────────────────────┘
```

---

## Detalles de Normalización

### Primera Forma Normal (1FN)
✅ **Cumplida:** Todas las tablas tienen:
- Clave primaria (PK) única
- Todos los campos contienen valores atómicos (no conjuntos)
- No hay campos multi-valuados o compuestos

### Segunda Forma Normal (2FN)
✅ **Cumplida:** Se cumple 1FN y además:
- Todos los atributos no clave dependen completamente de la clave primaria
- No hay dependencias parciales en tablas con claves compuestas
- Ejemplo: `cart_items` tiene UNIQUE(cart_id, product_id) pero su PK es `id`, evitando dependencias parciales

### Tercera Forma Normal (3FN)
✅ **Cumplida:** Se cumple 2FN y además:
- No hay dependencias transitivas
- Cada atributo no clave depende solo de la clave primaria, no de otros atributos no clave
- Ejemplo: En `orders`, `total_amount` se calcula a partir de otros campos, pero se almacena para performance (desnormalización intencional)

---

## Descripción Detallada de Tablas

### 1. **USERS**
**Propósito:** Almacenar información de usuarios del sistema
- `id`: Identificador único (PK)
- `name`: Nombre del usuario
- `email`: Correo electrónico único
- `password`: Contraseña hasheada
- `remember_token`: Token para "recuérdame"
- Relaciones: 1:1 con Cart, 1:N con Addresses, Orders, Reviews

### 2. **CATEGORIES**
**Propósito:** Clasificar productos por categorías
- `id`: Identificador único (PK)
- `name`: Nombre único de la categoría
- `slug`: Slug para URLs amigables
- `is_active`: Controlar visibilidad
- `deleted_at`: Soft deletes para auditoría
- **Índices:** name, slug, is_active
- Relación: 1:N con Products

### 3. **PRODUCTS**
**Propósito:** Información de productos disponibles
- `id`: Identificador único (PK)
- `category_id`: FK a Categories (cascade delete)
- `sku`: Código único de producto
- `price`: Precio de venta (DECIMAL 10,2)
- `cost`: Costo del producto
- `stock`: Cantidad disponible
- `low_stock_alert`: Umbral de alerta
- `is_active`: Disponibilidad del producto
- `deleted_at`: Soft deletes
- **Índices:** category_id, sku, is_active
- Relaciones: 1:N con ProductImages, CartItems, OrderItems, Reviews

### 4. **PRODUCT_IMAGES**
**Propósito:** Múltiples imágenes por producto
- `id`: Identificador único (PK)
- `product_id`: FK a Products (cascade delete)
- `is_primary`: Marcar imagen principal
- `sort_order`: Ordenamiento de imágenes
- **Índices:** product_id
- Relación: N:1 con Products

### 5. **ADDRESSES**
**Propósito:** Direcciones de envío y facturación
- `id`: Identificador único (PK)
- `user_id`: FK a Users (cascade delete)
- `address_type`: ENUM (shipping, billing)
- `is_default`: Marcar como dirección por defecto
- **Índices:** user_id, address_type
- Relaciones: 1:N con Orders (2 FK: shipping_address_id, billing_address_id)

### 6. **CARTS**
**Propósito:** Carrito de compras por usuario
- `id`: Identificador único (PK)
- `user_id`: FK única a Users (un carrito por usuario)
- `total_price`: Total del carrito (DECIMAL 10,2)
- **Índices:** user_id (UNIQUE)
- Relación: 1:N con CartItems

### 7. **CART_ITEMS**
**Propósito:** Items dentro del carrito
- `id`: Identificador único (PK)
- `cart_id`: FK a Carts
- `product_id`: FK a Products
- `quantity`: Cantidad de unidades
- **Restricción UNIQUE:** (cart_id, product_id) - evita duplicados
- **Índices:** cart_id, product_id, UNIQUE

### 8. **ORDERS**
**Propósito:** Pedidos de compra
- `id`: Identificador único (PK)
- `user_id`: FK a Users
- `order_number`: Número único de orden
- `status`: ENUM con 6 estados
- `subtotal`, `tax`, `shipping_cost`, `discount`, `total_amount`: Cálculos (DECIMAL 10,2)
- **Timestamps de estado:** confirmed_at, shipped_at, delivered_at, cancelled_at
- **Índices:** user_id, status, order_number, created_at
- Relaciones: 1:N con OrderItems, Payments; N:1 con Addresses (2 FK)

### 9. **ORDER_ITEMS**
**Propósito:** Detalles de productos en una orden
- `id`: Identificador único (PK)
- `order_id`: FK a Orders
- `product_id`: FK a Products
- `quantity`: Unidades del producto
- `unit_price`: Precio unitario al momento de compra
- `subtotal`: quantity × unit_price
- **Índices:** order_id, product_id

### 10. **PAYMENTS**
**Propósito:** Información de pagos de órdenes
- `id`: Identificador único (PK)
- `order_id`: FK a Orders
- `amount`: Monto pagado (DECIMAL 10,2)
- `payment_method`: ENUM (5 opciones)
- `status`: ENUM (5 estados de pago)
- `transaction_id`: ID único del procesador de pagos
- **Índices:** order_id, status, transaction_id

### 11. **REVIEWS**
**Propósito:** Reseñas y comentarios de productos
- `id`: Identificador único (PK)
- `product_id`: FK a Products
- `user_id`: FK a Users
- `order_item_id`: FK a OrderItems (nullable, verifica que el usuario compró)
- `rating`: Escala 1-5
- `is_verified`: Marca si es compra verificada
- `is_approved`: Control editorial
- **Restricción UNIQUE:** (product_id, user_id) - un usuario, una reseña por producto
- **Índices:** product_id, user_id, rating, is_approved

---

## Claves Primarias (PK)
```
- users: id (BIGINT, AUTO_INCREMENT)
- categories: id (BIGINT, AUTO_INCREMENT)
- products: id (BIGINT, AUTO_INCREMENT)
- product_images: id (BIGINT, AUTO_INCREMENT)
- addresses: id (BIGINT, AUTO_INCREMENT)
- carts: id (BIGINT, AUTO_INCREMENT)
- cart_items: id (BIGINT, AUTO_INCREMENT)
- orders: id (BIGINT, AUTO_INCREMENT)
- order_items: id (BIGINT, AUTO_INCREMENT)
- payments: id (BIGINT, AUTO_INCREMENT)
- reviews: id (BIGINT, AUTO_INCREMENT)
```

## Claves Foráneas (FK)
```
- products.category_id → categories.id (CASCADE)
- product_images.product_id → products.id (CASCADE)
- addresses.user_id → users.id (CASCADE)
- carts.user_id → users.id (CASCADE, UNIQUE)
- cart_items.cart_id → carts.id (CASCADE)
- cart_items.product_id → products.id (CASCADE)
- orders.user_id → users.id (CASCADE)
- orders.shipping_address_id → addresses.id (SET NULL)
- orders.billing_address_id → addresses.id (SET NULL)
- order_items.order_id → orders.id (CASCADE)
- order_items.product_id → products.id (CASCADE)
- payments.order_id → orders.id (CASCADE)
- reviews.product_id → products.id (CASCADE)
- reviews.user_id → users.id (CASCADE)
- reviews.order_item_id → order_items.id (SET NULL)
```

## Restricciones UNIQUE
```
- categories: name, slug
- products: sku
- addresses: (product_id, user_id)
- payments: transaction_id
- reviews: (product_id, user_id)
- cart_items: (cart_id, product_id)
- orders: order_number
- users: email
```

## Flujo de Datos Típico

1. **Compra:**
   - Usuario ve CATEGORIES y PRODUCTS
   - Agrega PRODUCTS a CART → CART_ITEMS
   - En checkout, selecciona ADDRESSES (shipping y billing)
   - Crea ORDERS con ORDER_ITEMS
   - Se genera PAYMENTS (estado: pending)

2. **Post-Compra:**
   - Pago confirmado: PAYMENTS.status = 'completed'
   - Usuario puede dejar REVIEWS (si compró el producto)
   - Estado de orden: pending → confirmed → processing → shipped → delivered

3. **Integridad Referencial:**
   - Soft deletes en PRODUCTS y CATEGORIES preservan histórico
   - CASCADE deletes en relaciones de carrito mantienen limpieza
   - SET NULL en direcciones permite eliminación sin perder órdenes

---

## Performance - Índices Configurados
```
- categories: name, slug (búsqueda)
- products: category_id, sku, is_active (filtrados)
- addresses: user_id, address_type (por usuario)
- carts: user_id (UNIQUE, búsqueda rápida)
- cart_items: cart_id, product_id (integridad)
- orders: user_id, status, order_number, created_at (reportes)
- order_items: order_id, product_id
- payments: order_id, status, transaction_id
- reviews: product_id, user_id, rating, is_approved
```

---

## Enumeraciones (ENUM)

### addresses.address_type
- `shipping` - Dirección de envío
- `billing` - Dirección de facturación

### orders.status
- `pending` - Pendiente de confirmación
- `confirmed` - Confirmada por pago
- `processing` - En preparación
- `shipped` - Enviada
- `delivered` - Entregada
- `cancelled` - Cancelada

### payments.payment_method
- `credit_card` - Tarjeta de crédito
- `debit_card` - Tarjeta de débito
- `paypal` - PayPal
- `bank_transfer` - Transferencia bancaria
- `cash` - Efectivo

### payments.status
- `pending` - Pendiente de procesamiento
- `processing` - En procesamiento
- `completed` - Completado
- `failed` - Fallo
- `refunded` - Reembolsado

---

## Comandos Útiles

```bash
# Ver estructura de una tabla
php artisan tinker
>>> \DB::select("DESCRIBE products")

# Backup de datos
mysqldump -u root ventas_ecommerce > backup.sql

# Rollback de migraciones
php artisan migrate:rollback

# Refrescar base de datos (reset + seed)
php artisan migrate:refresh --seed
```

---

**Fecha de Documentación:** 5 de Mayo de 2026  
**Versión:** 1.0  
**Estado:** ✅ Base de Datos Normalizada (1FN, 2FN, 3FN)
