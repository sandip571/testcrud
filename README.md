# TestCRUD Package for Laravel

**Package Name:** `sandipmahto/testcrud`  
**Description:** Demo CRUD package for testing in Laravel projects.  
**Author:** Sandip Mahto  
**License:** MIT  

---

## **1️⃣ Introduction**

TestCRUD is a **fully functional CRUD package** for Laravel.  
It allows you to manage products with minimal setup.  

**Features:**
- Create, Read, Update, Delete products  
- Predefined routes, controller, model, and migrations  
- Optional config publishing  

---

## **2️⃣ Requirements**

- PHP >= 8.0  
- Laravel >= 10.x (tested on Laravel 12.37.0)  
- Composer  

---

## **3️⃣ Installation**

### Step 1: Install via Composer

```bash
composer require sandipmahto/testcrud


Step 2: Run Migrations
php artisan migrate


Step 3: Optional Config Publish
php artisan vendor:publish --provider="Sandipmahto\TestCrud\TestCrudServiceProvider" --tag=config


4️⃣ Package Structure
packages/sandipmahto/testcrud/
├── composer.json
├── LICENSE
├── README.md
├── src/
│   ├── TestCrudServiceProvider.php
│   ├── routes.php
│   ├── Models/
│   │   └── Product.php
│   └── Http/
│       └── Controllers/
│           └── ProductController.php
└── database/
    └── migrations/
        └── 2025_11_12_000000_create_products_table.php



Routes

All routes are prefixed with /testcrud:

Method	URI	Controller Method
GET	/testcrud/products	ProductController@index
POST	/testcrud/products	ProductController@store
GET	/testcrud/products/{id}	ProductController@show
PUT	/testcrud/products/{id}	ProductController@update
DELETE	/testcrud/products/{id}	ProductController@destroy


6️⃣ CRUD Usage Examples
GET All Products
GET /testcrud/products



POST /testcrud/products
Content-Type: application/json

{
  "name": "Demo Product",
  "price": 199.99,
  "description": "Testing"
}


{
  "id": 1,
  "name": "Demo Product",
  "price": "199.99",
  "description": "Testing",
  "created_at": "...",
  "updated_at": "..."
}
