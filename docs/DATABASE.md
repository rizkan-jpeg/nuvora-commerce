# Database

MySQL/MariaDB, utf8mb4. All money columns are unsigned integers in whole Rupiah.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "customer | admin"
        string phone
        string address_line
        string city
        string postal_code
    }
    categories {
        bigint id PK
        string name
        string slug UK
        smallint sort_order
    }
    products {
        bigint id PK
        bigint category_id FK
        string name
        string slug UK
        string sku UK
        int price
        int compare_at_price
        int stock
        int low_stock_threshold
        string material
        string art_shape
        string art_tone
        string image_path
        bool is_active
        bool is_featured
    }
    wishlist_items {
        bigint user_id PK,FK
        bigint product_id PK,FK
        timestamp created_at
    }
    inventory_movements {
        bigint id PK
        bigint product_id FK
        bigint user_id FK "nullable"
        int change
        int stock_after
        string reason "initial | restock | adjustment | sale | cancellation"
        string reference "order number"
    }
    promos {
        bigint id PK
        string code UK
        string type "percent | fixed"
        int value
        int max_discount
        int min_subtotal
        int usage_limit
        int used_count
        timestamp starts_at
        timestamp ends_at
        bool is_active
    }
    orders {
        bigint id PK
        string number UK
        bigint user_id FK
        bigint promo_id FK "nullable"
        string status
        int subtotal
        int discount
        int shipping_fee
        int total
        string payment_method
        string shipping_name
        string shipping_address
        string tracking_number
        timestamp placed_at
        timestamp paid_at
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK "nullable"
        string product_name "snapshot"
        string product_sku "snapshot"
        int unit_price "snapshot"
        int quantity
        int line_total
    }
    order_status_histories {
        bigint id PK
        bigint order_id FK
        bigint user_id FK "nullable"
        string status
        string note
        timestamp created_at
    }

    users ||--o{ orders : places
    users ||--o{ wishlist_items : saves
    products ||--o{ wishlist_items : ""
    categories ||--o{ products : groups
    products ||--o{ order_items : ""
    orders ||--|{ order_items : contains
    orders ||--|{ order_status_histories : ""
    promos |o--o{ orders : ""
    products ||--o{ inventory_movements : ""
    users |o--o{ inventory_movements : "made by"
```

## Delete rules

| Relation | On delete | Reason |
|---|---|---|
| `products.category_id` | restrict | A category with products can't be deleted (the UI explains why) |
| `orders.user_id` | restrict | Order history must keep its customer |
| `order_items.product_id` | set null | Order lines keep their snapshot when a product is removed |
| `orders.promo_id` | set null | `orders.promo_code` keeps the code as text |
| `wishlist_items.*` | cascade | A wishlist has no value without its user or product |

## Indexes

`products(category_id, is_active)`, `products(price)`, `products(is_active)`, `products(is_featured)`, `orders(status)`, `orders(placed_at)`, `inventory_movements(product_id, created_at)`, plus the unique keys shown above.
