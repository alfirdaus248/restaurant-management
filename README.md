# Restaurant Management System

## Overview

The Restaurant Management System is a web-based application developed to manage restaurant operations efficiently. The system supports customer ordering, employee management, menu and ingredient tracking, order processing, and review management. It is designed to simulate real-world restaurant workflows, including cooking from ingredients, delivery assignment, and order tracking.

## Features

User and Role Management

* Three main roles: Owner, Employee, Customer
* Role-based dashboard and access
* Customer registration system
* Session-based authentication

Menu and Ordering System

* Browse menu with descriptions, categories, prices, and ratings
* Select multiple menu items and specify quantities
* Place orders with selected payment method
* Automatic total price calculation

Order Management

* Track order status: Pending, Cooking, Delivering, Completed
* Assign delivery driver to orders
* View detailed order information
* Customer order history

Ingredient and Production System

* Manage ingredient stock
* Define menu recipes using ingredients
* Cook menu items based on available ingredients
* Automatic ingredient reduction when cooking
* Automatic menu stock update

Review System

* Customers can submit ratings and reviews
* Average rating displayed on menu
* Popular menu calculated based on ratings and order frequency

Financial and Data Tracking

* Track order totals
* Monitor menu popularity
* Display most popular menu on dashboard

## Tech Stack

Backend: PHP (Native)
Database: MySQL
Frontend: HTML, CSS, Bootstrap
Other: JavaScript for interactivity

## Database Setup

This project requires a database import before it can run.

Steps:

1. Open phpMyAdmin or any MySQL client
2. Create a new database named restaurant_db
3. Import the SQL file included in this project folder
4. Ensure the database configuration in koneksi.php matches your local setup

Example configuration:
$host = "localhost";
$user = "root";
$password = "";
$database = "restaurant_db";

## How to Run

1. Place the project folder inside your web server directory
   XAMPP: htdocs
   Laragon: www

2. Start Apache and MySQL

3. Open your browser and go to
   [http://localhost/your-project-folder](http://localhost/your-project-folder)

4. Login using existing accounts from the database or register as a new customer

Owner login (default):
Email: [kelompok9@basdat.com](mailto:kelompok9@basdat.com)
Password: 12345

## Authentication System

Users log in using email and password. The system checks the user role based on the database and redirects them to the appropriate dashboard. Owner access is handled separately using predefined credentials.

## System Workflow

Customer Flow

1. Register an account
2. Log in
3. Browse menu
4. Select items and quantities
5. Place an order
6. View order history
7. Submit reviews

Employee Flow

1. Log in
2. View incoming orders
3. Update order status
4. Assign delivery driver
5. Manage ingredients and menu stock
6. Cook menu items based on ingredient availability

Owner Flow

1. Log in
2. Manage employees
3. Monitor customers
4. Track orders
5. Review system performance and popular menu

## Notes

This system uses database triggers to automatically update menu stock after orders. It also uses database views to calculate menu ratings and popularity. Ingredient-based production ensures that menu stock is derived from available resources rather than manually set values.

## Author

M. Hisyam Al Firdaus