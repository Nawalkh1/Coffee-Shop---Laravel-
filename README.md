# Coffee Shop Website

A modern, responsive coffee shop website built with HTML, CSS, JavaScript for the frontend and Laravel with MySQL for the backend.

## Features

### Frontend
- **Home Page**: Hero section with coffee images, tagline, and call-to-action
- **Menu Page**: Coffee items and snacks with images, descriptions, and prices
- **About Page**: Coffee shop information, history, and team
- **Contact Page**: Contact form and location map
- **Responsive Design**: Mobile-friendly with smooth animations
- **Interactive Elements**: Hover effects, carousel, newsletter signup

### Backend (Laravel)
- **Admin Panel**: CRUD operations for coffee items and orders
- **Order Management**: Shopping cart and order processing
- **Database**: MySQL storage for items, orders, and contacts

## Project Structure
```
Coffee-website/
├── frontend/          # HTML, CSS, JavaScript files
├── backend/           # Laravel application
├── database/          # Database migrations and seeders
└── README.md          # This file
```

## Setup Instructions

### Frontend
1. Open `frontend/index.html` in your browser
2. All assets are included locally

### Backend (Laravel)
1. Navigate to `backend/` directory
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure database
4. Run migrations: `php artisan migrate`
5. Seed database: `php artisan db:seed`
6. Start server: `php artisan serve`

## Technologies Used
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: Laravel 10, PHP 8.1+
- **Database**: MySQL 8.0+
- **Styling**: Custom CSS with modern design principles
- **Animations**: CSS transitions and JavaScript interactions
