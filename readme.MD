# PHP Starter Kit - Documentation

## Project Overview

**PHP Starter Kit** is a lightweight PHP project template built with a MVC architecture. It provides essential features for building web applications with routing, database integration, session management, and validation.

---

## 🏗️ Project Structure

### Core Components

**App/Core/**
- **Router.php** - Handles URL routing and request dispatching to controllers
- **Database.php** - Database connection and query management
- **helper.php** - Utility functions for views, sessions, and formatting
- **middlewares.php** - Request middleware handling
- **errorHandler.php** - Custom error handling
- **routes.php** - Application route definitions

### MVC Layers

**App/Controllers/**
- **HomeController.php** - Example controller handling home page requests

**App/Models/**
- **ModelExample.php** - Example model with database CRUD operations (list, find, insert, update, delete)

**App/Views/**
- Contains HTML templates and view files (`.view.php`)
- Includes error templates and reusable components

### Configuration & Public Files

- **.env.example** - Environment variables template
- **composer.json** - PHP dependencies manager
- **Public/index.php** - Application entry point
- **Public/.htaccess** - URL rewriting rules
- **Database/migrations.sql** - Database schema

---

## 🔑 Key Features

### 1. **Routing System**
Routes are defined in App/Core/routes.php and dispatched by the Router class:
```php
$router->get('/', HomeController::class);
$router->get('/another', AnotherController::class, 'another');