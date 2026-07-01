# Expense Management System

The Expense Management System is a modern, high-fidelity PHP Laravel 12 web application to track daily expenses. The system is designed with a premium, responsive glassmorphic dark theme and built strictly using **SOLID Design Principles** and clean architectural patterns.

---

## Technical Features & Requirements

- **PHP**: `^8.2`
- **Laravel**: `^12.0`
- **Database**: MySQL (`DB_CONNECTION=mysql`)
- **Frontend**: Custom premium theme using vanilla CSS (`public/css/app.css`) and responsive layout. No external compilers required.

---

## Installation & Setup

Follow these steps to run the Expense Management System on your local machine:

### 1. Clone & Position the Project
Make sure the folder is placed in your local server directory, e.g., `C:\xampp\htdocs\expense-management-system`.

### 2. Configure Environment Variables
Copy the template `.env.example` file and configure it:
```bash
cp .env.example .env
```
Ensure your database details match your local MySQL configuration:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=expense_management
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Composer Dependencies
Download project packages:
```bash
composer install
```

### 4. Create Database
Create the target MySQL database named `expense_management` on your MySQL server (standard on XAMPP).

### 5. Run Database Migrations
Initialize database tables:
```bash
php artisan migrate
```

### 6. Generate Application Key
Generate the security key:
```bash
php artisan key:generate
```

### 7. Run the Application
Start the local Laravel development server:
```bash
php artisan serve
```
Open your browser and visit: `http://127.0.0.1:8000`



## SOLID Principles Implementation

The architecture of the Expense Management System is designed around SOLID guidelines to promote code maintainability and scalability:

1. **Single Responsibility Principle (SRP)**:
   - **Form Requests**: Request input validations are isolated inside Form Request classes (`RegisterRequest`, `LoginRequest`, `StoreExpenseRequest`, `UpdateExpenseRequest`) rather than polluting controller code.
   - **Service Layer**: Financial operations and analytical report generation are encapsulated into service classes (`ExpenseService`, `ReportService`), making controllers clean, lightweight coordinators.

2. **Open/Closed Principle (OCP)**:
   - **Report Strategy Pattern**: The reporting system defines a `ReportStrategyInterface` for computing metrics. Each report type is implemented as a separate strategy class (`CategoryMonthlyReportStrategy`, `AverageDailyMonthlyReportStrategy`, `CategoryUserReportStrategy`). New report types can be added by implementing the interface and registering them in the `ReportService`, without altering existing report code.

3. **Liskov Substitution Principle (LSP)**:
   - All report strategy classes implement `ReportStrategyInterface` and adhere strictly to its signature `generate(array $params): array`. Any strategy can be substituted in place of another dynamically without breaking the caller.

4. **Interface Segregation Principle (ISP)**:
   - The interfaces (such as `ExpenseServiceInterface` and `ReportStrategyInterface`) are lean, specialized, and focus strictly on cohesive capabilities, ensuring implementing classes only depend on methods they actually use.

5. **Dependency Inversion Principle (DIP)**:
   - Controllers depend on abstractions rather than concrete implementations. For instance, the `ExpenseController` depends on `ExpenseServiceInterface`. The service container binds this interface to `ExpenseService` inside the `AppServiceProvider`.

---

## Performance Optimizations

1. **Database Indexing**:
   - The `expenses` table queries filter and group records by `user_id`, `category`, and `date`. In production, indexing these columns ensures aggregate queries scale efficiently.
2. **Batch Aggregations & Query Efficiency**:
   - The reporting strategies utilize aggregate SQL queries (`SUM(amount)`, `DAY(date)`, and `groupBy`) inside Eloquent to perform calculations directly in MySQL, rather than pulling all rows into PHP memory for calculations.
