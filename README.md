# BE13 Employee Management - Fresh Laravel Project

This is a standalone Laravel project scaffold for the BE13 assignment. It is separate from BE11/BE12.

## Requirements
- PHP 8.3 or newer (your PHP 8.6 installation meets the PHP version requirement).
- Composer 2.
- MySQL/MariaDB through XAMPP.

## Install on Windows / XAMPP

1. Extract this folder to `C:\xampp\htdocs\BE13_Employee_Management`.
2. Start **MySQL** in XAMPP.
3. Open phpMyAdmin and create a database named `be13_employee_management`.
4. Open PowerShell in the project folder:

```powershell
cd C:\xampp\htdocs\BE13_Employee_Management
```

5. Install Composer dependencies:

```powershell
composer install
```

6. Create your local environment file:

```powershell
Copy-Item .env.example .env
```

7. Generate the application key:

```powershell
php artisan key:generate
```

8. Run migrations:

```powershell
php artisan migrate
```

9. Start the development server:

```powershell
php artisan serve
```

10. Visit `http://127.0.0.1:8000`.

## If Composer is not installed
Install Composer for Windows from https://getcomposer.org/download/ and reopen PowerShell. Then check:

```powershell
composer --version
```

## Features
- Employee CRUD: index, create, store, show, edit, update, destroy.
- Department CRUD with the same seven resource methods.
- Resource routes.
- Route model binding.
- Form Request validation.
- Eloquent relationship: Department has many Employees; Employee belongs to Department.
- Service classes to keep business operations out of controllers.
- Success and error flash messages.
- Pagination and Bootstrap interface.

## Important
The ZIP contains the complete project source and configuration, but not `vendor/`. Composer must download Laravel dependencies using `composer install` on your computer. `vendor/` is machine-generated and should not be copied between projects.
