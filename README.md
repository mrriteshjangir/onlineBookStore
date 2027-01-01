# Online book store

A book store with a shopping cart and an admin area.

## Features

- Browse books by category or publisher
- Cart, checkout and profile
- Admin area for books, categories and publishers

## Built with

PHP, MySQL, HTML, CSS, JavaScript

## Run locally

You need PHP with the `mysqli` extension and MySQL or MariaDB. A bundle such as XAMPP has both.

1. Create a database named `bookshop` and import `sql/bookshop.sql`.
2. Check the connection settings in `functions/database_functions.php`.
3. Start the server:

   ```sh
   php -S localhost:8000
   ```

4. Open <http://localhost:8000/>.
