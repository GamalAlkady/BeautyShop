# BeautyShop — E-Commerce Platform for Beauty Products

## Overview

BeautyShop is a server-rendered PHP e-commerce web application for a beauty products retailer. It enables customers to browse products by category, manage a shopping cart, register and authenticate, while providing administrators with product and category management capabilities. The project demonstrates a clean 3-tier layered architecture implemented in vanilla PHP without external frameworks or ORMs, using MySQL stored procedures for database interaction.

## Key Features

- **Product Catalog** — Browse all products or filter by category; featured products on homepage
- **Shopping Cart** — Session-based cart with add/remove operations per user session
- **User Authentication** — Registration with validation, login with password verification, session management
- **Role-Based Access** — Two roles (`user` and `admin`) governing UI visibility and CRUD permissions
- **Admin Dashboard Functions** — Add, edit, delete products; manage categories
- **Product Search** — Database-backed search via stored procedure
- **Appointment Booking** — Database schema supports appointments with service type selection
- **Responsive UI** — Mobile-first CSS grid (3-column → 2-column → 1-column breakpoints)
- **Client & Server Validation** — Dual validation on registration, product forms, and login

## Architecture

### Overall Style: 3-Tier Layered Architecture

The application follows a classical **3-Tier Architecture** with strict separation of concerns across three horizontal layers:

```mermaid
graph TD
    subgraph Presentation Layer
        PHP["PHP Pages (presentation/)"]
        CSS["CSS (presentation/css/)"]
        INC["Includes (header.php, footer.php)"]
    end
    
    subgraph Business Logic Layer
        PBL["ProductBL"]
        CBL["CategoryBL"]
        UBL["UserBL"]
    end
    
    subgraph Data Access Layer
        PDAL["ProductDAL"]
        CDAL["CategoryDAL"]
        UDAL["UserDAL"]
        DB["Database (MySQLi)"]
    end
    
    subgraph Database
        SP["Stored Procedures"]
        MYSQL["MySQL / MariaDB"]
    end
    
    PHP --> PBL
    PHP --> CBL
    PHP --> UBL
    PBL --> PDAL
    CBL --> CDAL
    UBL --> UDAL
    PDAL --> DB
    CDAL --> DB
    UDAL --> DB
    DB --> SP
    SP --> MYSQL
    INC --> PHP
    CSS --> PHP
```

### Layer Responsibilities

| Layer | Directory | Role |
|---|---|---|
| **Presentation** | `presentation/` | HTTP request handling, HTML rendering, session I/O, form display |
| **Business Logic** | `business/` | Validation rules, orchestration, password hashing, authorization logic |
| **Data Access** | `DataAccess/` | Database connection management, stored procedure invocation, result mapping |

### Dependency Flow

Dependencies flow **inward**: Presentation → Business → DataAccess → Database. No layer accesses a non-adjacent layer. The Business Layer is the sole mediator between HTTP and persistence.

### Architectural Decisions

- **No framework**: The application uses zero external dependencies. This eliminates framework lock-in and demonstrates understanding of raw HTTP, session handling, and database connectivity.
- **Stored procedures as an API contract**: All database interaction is encapsulated in MySQL stored procedures, providing a defined interface between the application and the database, preventing ad-hoc SQL in the application layer.
- **Explicit layer boundaries**: Each layer is in its own namespace (via directory structure) with clear require/include paths, enforcing compile-time visibility constraints.

## Design Patterns

The codebase employs several design patterns, both intentional and emergent:

### Repository Pattern (DataAccess layer)

Each entity has a dedicated DAL class (`ProductDAL`, `CategoryDAL`, `UserDAL`) that abstracts database operations behind a collection-like interface. The Presentation and Business layers never interact with raw SQL or the `Database` class directly.

```php
// ProductDAL provides a clean interface:
$productDAL->getProducts();
$productDAL->getProductById($id);
$productDAL->addProduct($name, $img, $desc, $price, $category_id);
```

### Service Layer / Business Logic (Business layer)

The `business/` classes (`ProductBL`, `CategoryBL`, `UserBL`) encapsulate domain rules and validation. They act as the single entry point for the Presentation layer, ensuring that business rules are enforced regardless of how the Presentation layer evolves.

### Data Mapper (Implicit)

DAL classes map database result sets (`fetch_assoc()`) to plain PHP arrays, serving as a lightweight data mapper. No active record pattern is used — data objects are simple associative arrays without behavior.

### Factory (Simplified)

The `Database` class acts as a simple factory for MySQLi connections, centralizing connection configuration and charset settings.

### Session-Based Unit of Work

The cart is managed as a session-based unit of work — product additions and removals accumulate in `$_SESSION['userX']['cart']` until the session ends. This avoids premature persistence to an `order_items` table.

## Project Structure

```
BeautyShop/
├── index.php                          # Entry point — redirects to presentation/
├── beauty_shop.sql                    # Full database schema + seed data + 15 stored procedures
│
├── DataAccess/                        # Data Access Layer (Repository Pattern)
│   ├── Database.php                   # MySQLi connection factory (singleton-style)
│   ├── CategoryDAL.php                # Category CRUD via stored procedures
│   ├── ProductDAL.php                 # Product CRUD + featured/search queries
│   └── UserDAL.php                    # User registration, login, email uniqueness check
│
├── business/                          # Business Logic Layer (Service Layer Pattern)
│   ├── CategoryBL.php                 # Category validation + delegation to DAL
│   ├── ProductBL.php                  # Product validation + file cleanup on delete
│   └── UserBL.php                     # User validation, password hashing, auth logic
│
├── presentation/                      # Presentation Layer (View + Controller)
│   ├── index.php                      # Homepage — hero slider + featured products
│   ├── products.php                   # Product listing grid with role-based controls
│   ├── cart.php                       # Single product detail view
│   ├── add-product.php                # Admin: add product form
│   ├── update-product.php             # Admin: edit product form
│   ├── confirmation.php               # Generic action handler + cart logic
│   ├── login.php                      # Login form + authentication handler
│   ├── register.php                   # Registration form + handler
│   ├── logout.php                     # Session destruction
│   ├── about.php                      # Static about page
│   ├── contact.php                    # Static contact page
│   ├── includes/
│   │   ├── header.php                 # HTML head, navbar, session-based nav, cart badge
│   │   └── footer.php                 # Copyright footer
│   ├── css/
│   │   └── style.css                  # 387 lines — responsive, pink-themed design
│   └── image/                         # Product + hero images (13 files)
│
└── .git/                              # Git repository metadata
```

## Database Design

### Entity-Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ APPOINTMENTS : books
    USERS {
        int user_id PK
        varchar name
        varchar email UK
        varchar password
        varchar phone
        enum role "user | admin"
    }
    
    CATEGORIES ||--o{ PRODUCTS : contains
    CATEGORIES {
        int category_id PK
        varchar category_name
    }
    
    PRODUCTS {
        int product_id PK
        varchar name
        varchar img
        text description
        decimal price
        int category_id FK
    }
    
    ORDERS ||--o{ ORDER_ITEMS : includes
    ORDERS {
        int order_id PK
        int user_id FK
        datetime order_date
        decimal total_amount
    }
    
    ORDER_ITEMS {
        int order_item_id PK
        int order_id FK
        int product_id FK
        int quantity
    }
    
    APPOINTMENTS {
        int appointment_id PK
        int user_id FK
        datetime appointment_date
        varchar service_type
    }
```

### Schema Characteristics

- **Normalization**: Schema is in 3NF — no transitive dependencies, no partial dependencies.
- **Referential Integrity**: Foreign keys exist on `products.category_id`, `orders.user_id`, `order_items.order_id`/`product_id`, `appointments.user_id`.
- **Enum for Roles**: `users.role` uses MySQL `ENUM('user', 'admin')` for type safety at the database level.
- **Decimal for Pricing**: `products.price` uses `DECIMAL(10,2)` — the correct choice for financial data (avoids floating-point precision issues).
- **Seed Data**: 3 categories (Skincare, Makeup, Tools & Accessories), 9 products, and 2 users (admin + regular) are pre-loaded.
- **Stored Procedures**: 15 stored procedures encapsulate all data access, acting as a database API layer.

### Key Relationships

| Relationship | Type | Description |
|---|---|---|
| Users → Orders | One-to-Many | A user can place multiple orders |
| Users → Appointments | One-to-Many | A user can book multiple appointments |
| Categories → Products | One-to-Many | A category contains many products |
| Orders → Order Items | One-to-Many | An order has multiple line items |
| Products → Order Items | One-to-Many | A product appears in many order items |

## Authentication & Authorization

### Authentication Flow

1. **Registration**: User submits name, email, password, phone via `register.php` → `UserBL::registerUser()` validates input (name length ≥ 2, valid email, password ≥ 6 chars, phone ≥ 10 digits, email uniqueness) → `password_hash()` with `PASSWORD_DEFAULT` (bcrypt) → stored procedure `sp_RegisterUser()` → session is **not** auto-started (user must log in).
2. **Login**: POST to `login.php` → `UserBL::loginUser()` fetches user via `sp_LoginUser()` → `password_verify()` → on success, `$_SESSION['login']` and `$_SESSION['role']` are set.
3. **Logout**: `logout.php` calls `session_destroy()` and unsets session variables.

### Authorization Model

A **simplified Role-Based Access Control (RBAC)** with two roles:

| Role | Capabilities |
|---|---|
| `admin` | Add, edit, delete products; manage categories; view all users |
| `user` | Browse products, add/remove cart items, book appointments |

Authorization is enforced **at the Presentation layer** through conditional rendering:

```php
// In presentation/products.php:
if (isset($_SESSION['role']) && $_SESSION['role'] === "admin") {
    // Show Delete button
}
if (isset($_SESSION['role']) && $_SESSION['role'] === "user") {
    // Show Add to Cart button
}
```

### Session Management

- Session is started with `session_start()` in `header.php` (included by all pages).
- Session data: `$_SESSION['login']` (user ID), `$_SESSION['role']` (string role), `$_SESSION['userX']['cart']` (array of product IDs), `$_SESSION['userX']['cart_count']`.
- No session timeout, no CSRF tokens, no session regeneration on privilege escalation.

### Password Security

- Passwords are hashed with `password_hash($password, PASSWORD_DEFAULT)` (bcrypt).
- Verification uses `password_verify()` — timing-safe.
- Raw passwords are never stored or logged.

## API Design

The application does not expose a formal REST or GraphQL API. All interaction is through traditional server-rendered HTML forms with synchronous POST/GET requests. This is appropriate for the application's scope — a small e-commerce site without a separate frontend client or mobile app.

### Request Flow

```
Browser → GET/POST → presentation/*.php → business/*BL.php → DataAccess/*DAL.php → MySQLi → Stored Procedure → Response
```

### Form Handling Pattern

```php
// Example from login.php (conceptual):
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $userBL = new UserBL();
    $result = $userBL->loginUser($email, $password);
    // $result is either a user array (success) or error string
}
```

### Error Handling

Errors are returned as strings from the Business Layer and displayed as inline messages in the Presentation layer. There is no centralized error handling, exception hierarchy, or HTTP status code management. Database errors are logged via `error_log()` in the `Database` class.

## Business Logic

### Core Workflow: Product Browsing and Cart Management

```mermaid
sequenceDiagram
    participant User
    participant Presentation as presentation/*.php
    participant BL as business/*BL.php
    participant DAL as DataAccess/*DAL.php
    participant DB as Database
    
    User->>Presentation: Browse products
    Presentation->>BL: getAllProducts()
    BL->>DAL: getProducts()
    DAL->>DB: CALL sp_GetAllProducts()
    DB-->>DAL: Result set
    DAL-->>BL: Array of products
    BL-->>Presentation: Product array
    Presentation-->>User: HTML grid
    
    User->>Presentation: Add to cart
    Presentation->>Presentation: $_SESSION['cart'][] = $productId
    Presentation-->>User: Confirmation popup
```

### Registration Validation Flow

```mermaid
flowchart LR
    A[Form Submission] --> B{Name >= 2 chars?}
    B -->|No| C[Reject]
    B -->|Yes| D{Valid Email?}
    D -->|No| C
    D -->|Yes| E{Password >= 6 chars?}
    E -->|No| C
    E -->|Yes| F{Phone >= 10 digits?}
    F -->|No| C
    F -->|Yes| G{Email unique?}
    G -->|No| C
    G -->|Yes| H[password_hash]
    H --> I[sp_RegisterUser]
```

### Product Deletion with Cleanup

`ProductBL::deleteProduct()` demonstrates resource lifecycle management — it retrieves the product's image path, deletes the file from disk via `unlink()`, then removes the database record. This ensures no orphaned files accumulate.

```php
public function deleteProduct($id) {
    $product = $this->getProductById($id);
    $img = $product['img'];
    unlink($img);          // Clean up uploaded file
    $this->productDAL->deleteProduct($id);  // Remove DB record
}
```

## Performance Considerations

- **Stored Procedures**: All database access uses pre-compiled stored procedures, reducing query parsing overhead and enabling MySQL to cache execution plans.
- **Prepared Statements**: All dynamic queries use `mysqli::prepare()` with parameter binding, preventing SQL injection and enabling query plan caching.
- **No ORM Overhead**: Direct MySQLi access avoids the memory and CPU overhead of ORM hydration, eager/lazy loading abstractions, and identity maps. This is beneficial at this scale.
- **Database Indexing**: The schema includes indexes on foreign keys (`category_id`, `user_id`, `order_id`, `product_id`) via the InnoDB engine's automatic indexing of foreign key columns.
- **Session-Based Cart**: Cart state is stored entirely in-memory (PHP sessions), avoiding database writes for every cart interaction.
- **No Caching Layer**: There is no Redis, Memcached, or application-level caching. For the current scale (single-server, small catalog), this is acceptable, but it would become a bottleneck under load.

## Security Considerations

| Category | Implementation | Assessment |
|---|---|---|
| **SQL Injection** | Prepared statements + stored procedures (all user input is parameterized) | **Protected** — No raw SQL concatenation anywhere in the codebase |
| **Password Storage** | `password_hash()` (bcrypt) + `password_verify()` | **Best practice** — Algorithm is future-proof via `PASSWORD_DEFAULT` |
| **XSS** | No output escaping (`htmlspecialchars()` is not used) | **Vulnerable** — Product names, descriptions, and user input are echoed directly into HTML |
| **CSRF** | No CSRF tokens on any forms | **Vulnerable** — Forms are susceptible to cross-site request forgery |
| **Session Security** | No `session_regenerate_id()`, no `HttpOnly`/`Secure` flags, no session timeout | **Weak** — Session fixation and hijacking are possible |
| **File Upload** | Extension whitelisting (jpg, jpeg, png, webp), MIME type not validated server-side | **Partial** — Extension check exists but MIME validation is absent |
| **Rate Limiting** | Not implemented | **Missing** — Login and registration endpoints are unprotected against brute force |
| **Error Disclosure** | Database connection errors are caught and logged; generic "Database connection error" shown to users | **Good practice** — Internal details are not leaked |
| **Authorization Enforcement** | Role checks at Presentation layer only | **Weak** — No middleware or centralized gate; if a page is accessed directly, checks may be bypassed |

## Testing

**No test infrastructure exists in the codebase.** There are no unit tests, integration tests, or feature tests. Key areas that should be tested include:

- `business/UserBL::registerUser()` — validation rules, email uniqueness, password hashing
- `business/ProductBL::addNewProduct()` — price validation, name length rules
- `business/CategoryBL::AddNewCategory()` — name validation
- Cart session operations in `confirmation.php`
- Authentication logic (login success, login failure, invalid credentials)

## Technologies Used

| Category | Technology |
|---|---|
| **Backend Language** | PHP 8.x (inferred from `str_contains` usage and modern syntax) |
| **Database** | MySQL / MariaDB with stored procedures |
| **Database Access** | MySQLi (prepared statements) |
| **Authentication** | Session-based (`password_hash` / `password_verify`) |
| **Frontend** | HTML5, CSS3, Vanilla JavaScript |
| **Icons** | FontAwesome 6 (CDN) |
| **Font** | Google Fonts — Poppins |
| **Version Control** | Git |
| **Server** | Apache / Nginx with PHP-FPM |

## Engineering Decisions

### 1. Stored Procedures as Database API

*Decision*: Encapsulate all SQL in stored procedures rather than writing inline queries in the application layer.

*Rationale*: This creates a defined contract between the application and the database. The database schema (tables, joins, indexes) can be modified or optimized without changing application code, as long as the procedure signatures remain stable. It also prevents scattered SQL throughout the codebase and forces developers to think about data access patterns upfront.

### 2. Three-Layer Architecture Without a Framework

*Decision*: Build with vanilla PHP using explicit require/include paths rather than adopting Laravel, Symfony, or another framework.

*Rationale*: For a project of this scope (approx. 20 PHP files, 2 database entities with active CRUD), a full framework would introduce unnecessary complexity. The explicit layer separation demonstrates understanding of architectural principles without framework magic. This also keeps the deployment footprint minimal — no Composer install, no vendor directory, no autoloader configuration needed.

### 3. Separate Business Logic from Data Access

*Decision*: Create `business/` and `DataAccess/` as separate directories with no cross-dependency.

*Rationale*: This enables changing the data store (e.g., migrating from MySQLi to PDO, or from stored procedures to an ORM) without affecting business rules. Conversely, business validation rules can be updated without touching database code. This separation is the foundation of maintainability in any CRUD application.

### 4. Session-Based Cart (Not Database-Persisted)

*Decision*: Store cart state in PHP sessions, not in the `order_items` table, until checkout.

*Rationale*: Shopping carts are ephemeral by nature — most are abandoned. Persisting every add/remove to the database creates unnecessary write load. Session storage keeps cart operations O(1) in-memory and avoids cart cleanup logic for abandoned sessions. The `orders`/`order_items` tables exist for confirmed purchases only.

### 5. Dual Validation (Client + Server)

*Decision*: Implement validation in both JavaScript (client-side) and PHP (server-side).

*Rationale*: Client-side validation provides instant feedback for UX. Server-side validation is the security boundary — client validation can be bypassed. The server-side rules in `business/*BL.php` are the authoritative source of truth.

## Scalability

### Current Architecture Constraints

The application runs on a single server with session state in local memory and the database on the same host. This topology supports a handful of concurrent users but has clear scaling limits.

### Horizontal Scaling Strategy

```
┌─────────────┐     ┌──────────────┐     ┌──────────────┐
│  Load       │────▶│  Web Server  │────▶│  Web Server  │
│  Balancer   │     │  (PHP-FPM)   │     │  (PHP-FPM)   │
│  (NGINX)    │     ├──────────────┤     ├──────────────┤
└─────────────┘     │  Web Server  │     │  Web Server  │
                    │  (PHP-FPM)   │     │  (PHP-FPM)   │
                    └──────────────┘     └──────────────┘
                           │                      │
                           └──────────┬───────────┘
                                      │
                              ┌───────▼────────┐
                              │  MySQL /        │
                              │  MariaDB        │
                              │  (Replication)  │
                              └────────────────┘
```

**Key changes needed for horizontal scaling:**

1. **Session Storage**: Move from local filesystem sessions to a shared store (Redis, Memcached, or database-backed sessions).
2. **Static Assets**: Serve images and CSS from a CDN or dedicated asset server.
3. **Database Read Replicas**: Separate read queries (product listings, category browsing) to replicas; writes (orders, registrations) to the primary.
4. **Stateless Application**: Ensure no application state lives in local memory; the Business Layer is already stateless by design.

### Vertical Scaling

The current architecture benefits from vertical scaling — more CPU cores for PHP-FPM, more RAM for MySQL InnoDB buffer pool, faster SSD for database transactions.

### Background Processing

The appointment booking feature would benefit from async processing (email/SMS notifications, reminders). A queue system (RabbitMQ, Redis with Laravel Queues, or a simple database queue) could be introduced without architectural changes — the Business Layer would enqueue jobs instead of processing them synchronously.

## Installation

### Prerequisites

- PHP 8.0+
- MySQL 8.0+ or MariaDB 10.5+
- Apache or Nginx web server
- Git

### Steps

1. **Clone the repository**

```bash
git clone <repository-url> /var/www/BeautyShop
```

2. **Configure the database**

```bash
mysql -u root -p < beauty_shop.sql
```

This creates the `beauty_shop` database, all tables, seed data, and 15 stored procedures.

3. **Configure database connection**

Edit `DataAccess/Database.php` to match your MySQL credentials:

```php
private $host = 'localhost';
private $username = 'root';
private $password = '';      // ← Update this
private $dbname = 'beauty_shop';
```

4. **Configure web server**

Point your document root to the project directory. For Apache:

```apache
DocumentRoot "/var/www/BeautyShop"
<Directory "/var/www/BeautyShop">
    AllowOverride All
    Require all granted
</Directory>
```

5. **Set directory permissions**

Ensure the `presentation/image/` directory is writable by the web server for product image uploads:

```bash
chmod -R 755 /var/www/BeautyShop/presentation/image
```

6. **Access the application**

Open `http://localhost/BeautyShop/` in a browser.

### Default Accounts (from seed data)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin12345` |
| User | `user@gmail.com` | `user12345` |

## Environment Variables

The application does not use environment variables. Database credentials are hardcoded in `DataAccess/Database.php`:

```php
private $host = 'localhost';
private $username = 'root';
private $password = '';
private $dbname = 'beauty_shop';
```

**Recommendation**: These should be externalized to a `.env` file or server environment variables for security and configurability across environments.

## Running Tests

No test framework is configured. To manually verify the application:

1. Confirm the database schema loads correctly:
   ```bash
   mysql -u root -p beauty_shop -e "SHOW TABLES;"
   ```

2. Verify stored procedures are created:
   ```bash
   mysql -u root -p beauty_shop -e "SHOW PROCEDURE STATUS WHERE Db='beauty_shop';"
   ```

3. Test the application flow manually:
   - Register a new user
   - Log in  
   - Browse products
   - Add items to cart
   - Log in as admin (`admin@gmail.com` / `admin12345`)
   - Add / edit / delete a product

## Deployment

### Production Requirements

- **Web Server**: Apache with `mod_rewrite` or Nginx with PHP-FPM
- **PHP**: 8.0+ with `mysqli` and `gd` (for image uploads) extensions
- **Database**: MySQL 8.0+ or MariaDB 10.5+
- **PHP Settings**: `file_uploads = On`, `upload_max_filesize = 5M` (for product images)

### Deployment Checklist

- [ ] Change database credentials from defaults
- [ ] Set `display_errors = Off` in `php.ini`
- [ ] Configure HTTPS (SSL/TLS certificate)
- [ ] Set session save path to a secure, non-world-readable directory
- [ ] Restrict `presentation/image/` upload directory with `.htaccess` to prevent PHP execution
- [ ] Remove seed data (demo users/products) for production
- [ ] Set strong passwords for default admin account
- [ ] Configure regular database backups

### Current Deployment Limitations

- No containerization (Dockerfile / docker-compose)
- No CI/CD pipeline (GitHub Actions, GitLab CI, etc.)
- No infrastructure-as-code (Terraform, Ansible)
- No staging environment configuration
- No environment-specific configuration (single hardcoded config)

## Future Improvements

| Area | Improvement | Priority |
|---|---|---|
| **Security** | Add CSRF tokens to all forms | High |
| **Security** | Implement output escaping (`htmlspecialchars()` or a templating engine) | High |
| **Security** | Add rate limiting to login/registration endpoints | High |
| **Security** | Add session regeneration on login | Medium |
| **Testing** | Add PHPUnit with unit tests for all BL classes | High |
| **Testing** | Add integration tests for DAL classes with test database | Medium |
| **Testing** | Add end-to-end tests for critical user journeys | Medium |
| **Infrastructure** | Add Dockerfile and docker-compose for development | Medium |
| **Infrastructure** | Add CI/CD pipeline (GitHub Actions) | Medium |
| **Infrastructure** | Add `.env` support via `vlucas/phpdotenv` | Medium |
| **Architecture** | Introduce PHP autoloading (PSR-4 via Composer) | Medium |
| **Architecture** | Replace `require_once` with Composer autoloader | Low |
| **Features** | Implement full checkout flow (order placement) | High |
| **Features** | Add order history page for users | Medium |
| **Features** | Add appointment booking UI | Medium |
| **Features** | Add product search UI | Medium |
| **Performance** | Add Redis for sessions and caching | Low |
| **Code Quality** | Add PHP_CodeSniffer or PHPStan for static analysis | Medium |
| **Code Quality** | Extract cart logic into a dedicated service class | Medium |

## Technical Highlights

*This section is written for engineering managers, technical leads, and senior developers evaluating the project.*

**Architecture Quality**: The codebase demonstrates a textbook 3-tier layered architecture with strict dependency inversion. Each layer has a single responsibility, and no layer bypasses its adjacent neighbor. The Business Logic Layer is entirely decoupled from HTTP — it operates on plain values and returns plain arrays, making it testable in isolation with no web server dependency.

**Maintainability**: The application uses zero external dependencies, eliminating supply-chain risk and dependency rot. The total codebase is ~1,200 lines of PHP across 15 files, making it fully understandable by a single developer in a few hours. File organization mirrors the architectural layers, so navigation is intuitive.

**Separation of Concerns**: Validation logic lives exclusively in `business/`, database code exclusively in `DataAccess/`, and HTML/presentation logic exclusively in `presentation/`. This separation means that migrating from MySQLi to PDO, or from stored procedures to an ORM, would require changes only in `DataAccess/*DAL.php` — no business rules or presentation code would be affected.

**Database Maturity**: The use of 15 stored procedures with prepared statements demonstrates understanding of database-as-API design. The schema is normalized to 3NF with appropriate foreign keys and data types (`DECIMAL` for prices, `ENUM` for roles). All user input reaches the database only through parameterized queries, preventing SQL injection at the architectural level.

**Security Awareness**: The codebase uses `password_hash(PASSWORD_DEFAULT)` (bcrypt) — the industry standard for credential storage. Database errors are caught and genericized to prevent information leakage. The authentication flow separates registration from login (no auto-login on registration), a secure default that prevents accidental session creation.

**Areas for Growth**: The project would benefit from automated testing, CSRF protection, output escaping, and session hardening. These are well-understood gaps that represent the next logical step in the project's evolution rather than fundamental architectural flaws.

---

*This README was generated from static analysis of the codebase. All descriptions are based on code evidence rather than assumptions. For questions about the codebase, refer to the source files directly.*
## Repository Summary

Vanilla PHP/MySQL beauty-products e-commerce app with 3-tier architecture, stored procedures, session cart and admin/user roles.
