# The Book Vault - Library Management System

> **Project Context:** This repository contains the original source code for my first Laravel project, developed during my second year of university for the IT26 course. The codebase is preserved exactly as it was originally submitted, without subsequent refactoring or bug fixes, serving as an authentic record of my early academic development work. The only modification made for this public release is the replacement of the original visual assets with appropriately licensed (free and public domain) alternatives that faithfully match the original design intent.

The Book Vault is a web-based Library Management System designed to streamline the administration of library resources, book tracking, and user transaction processing. It provides distinct interfaces and role-based access for both administrators and regular users.

## Technology Stack
* **Backend:** PHP, Laravel (v11)
* **Frontend:** HTML, CSS, JavaScript, Bootstrap 5.3
* **Database:** MySQL / MariaDB
* **Tools:** Visual Studio Code, SweetAlert2

## System Features

The application utilizes Laravel Middleware to enforce role-based authentication and secure routing.

### Administrator Module
* **System Dashboard:** Monitors key metrics including total transactions, pending book requests, returned inventory, and accrued fines.
* **Inventory Management (CRUD):** Facilitates the addition, modification, viewing, and archiving of books. Resources are cataloged using the Dewey Decimal Classification (DDC) system and ISBNs.
* **Transaction Processing:** Grants exclusive administrative rights to approve or reject borrowing requests. (Note: Transaction deletion is restricted to maintain accurate historical records).
* **Fines & Returns:** Tracks pending return dates and calculates penalties for overdue or lost items.
* **Reporting & Analytics:** Generates downloadable PDF reports detailing library statistics, popular genres, frequently borrowed books, and monthly/annual user activity.

### User Module
* **User Dashboard:** Displays active borrowing history, pending requests, and current fine balances.
* **Catalog Access:** Allows users to browse the library inventory, view detailed book metadata, and initiate borrow requests.
* **Bookmarking:** Enables users to save specific titles to a personal reading list.
* **Profile Management:** Permits users to update personal details and contact information.

## Database Architecture
The system utilizes a relational database structure utilizing custom `AUTO_INCREMENT` definitions for standardized ID generation. The schema includes the following primary tables:
* `User` (Manages authentication for both admins and regular users)
* `Books` (Tracks inventory, DDC classification, and availability)
* `Transaction` (Records user-to-book relations, timestamps, and approval states)
* `Fines` (Logs penalty amounts and payment statuses)
* `Bookmark` (Stores user reading lists)
* `archive` (Maintains records of retired inventory)
* `sessions` (Handles active user authentication states)

## Local Installation

To configure and run this project in a local development environment, proceed with the following steps:

1. Clone the repository: 
```bash
   git clone [https://github.com/sayaka04/it26-library-management.git](https://github.com/sayaka04/it26-library-management.git)
```

2. Ensure that **PHP**, **Composer**, and a local database server (e.g., **XAMPP**) are installed.


3. Open a terminal in the project root directory and install the required dependencies:

```bash
composer install
```


4. Create a copy of the environment file and configure your database credentials:
```bash
cp .env.example .env
```


5. Generate the application encryption key:
```bash
php artisan key:generate
```


6. Execute the database migrations to build the schema:
```bash
php artisan migrate
```

7. Start the local development server:
```bash
php artisan serve
```

*Developed for IT26/L (March - May 2024)*


