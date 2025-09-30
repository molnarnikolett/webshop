# PHP Webshop

This is a **PHP webshop application** developed as part of university coursework.  
The project demonstrates basic e-commerce functionality, including product listing, detailed product pages, shopping cart management, and user authentication.  

## Features

### Product Features
- Dynamic product listing on the homepage
- Click on a product to view its details
- Product page displays characteristics and images
- Category and price filters on the homepage
- Adding new products with validation and error handling (admin only)

### User Features
- User registration with error handling
- User login with error handling
- Session management for user data and shopping cart
- Adding products to the shopping cart, viewing items, and total calculation
- Purchases reduce stock quantities accordingly
- After login, navigation updates to show Profile/Cart
- Logout available on all pages
- Users can view their own purchases; admin can view all purchases sorted by date

### Admin Features
- Only admins can see "Add Product" and "Edit Product" buttons
- Add or edit existing products
- Checkout with date and quantity recorded; admin panel for verification

### UI / UX
- Clean and responsive design
- Mobile-friendly interface

## Setup / Running the Project

To run this PHP webshop locally, follow these steps:

1. **Install a PHP server**  
   - Recommended: [XAMPP](https://www.apachefriends.org/) (includes PHP, Apache, and MySQL).

2. **Start the server**  
   - Open XAMPP Control Panel and start **Apache**.

3. **Place the project files**  
   - Copy the project folder into the server's root directory:  
     - XAMPP: `C:\xampp\htdocs\`
     - WAMP: `C:\wamp64\www\`

4. **Open the project in your browser**  
   - Navigate to `http://localhost/your_project_folder/`  
   - You should see the homepage and can use all features (registration, login, shopping cart, etc.).

## Technologies
- PHP
- HTML, CSS

