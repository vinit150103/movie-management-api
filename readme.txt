
Before installing, ensure your system meets the following:

PHP: ^8.1

Composer: ^2.0

Laravel: ^10.x

Database: MySQL or MariaDB

Node.js & npm (for frontend assets, optional but recommended)


Check versions:

php -v
composer -V
node -v
npm -v



Backend Framework: Laravel 10.x (PHP 8.1+)

Database: MySQL (can be replaced with SQLite/PostgreSQL)

API Documentation: Swagger/OpenAPI

Testing: PHPUnit

Environment: .env file for config management


🚀 Installation

Clone the repository

git clone https://github.com/your-username/movie-management.git
cd movie-management



Install dependencies

composer install
npm install && npm run dev   # (Optional for frontend)



Setup environment

cp .env.example .env
php artisan key:generate



Configure database in .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movie_db
DB_USERNAME=root
DB_PASSWORD=



Run migrations

php artisan migrate

Start the server

php artisan serve


Visit: 👉 http://127.0.0.1:8000

📂 Project Structure
movie-management/
 ├── app/             # Application logic
 ├── database/        # Migrations & seeders
 ├── resources/       # Views (Blade templates)
 ├── routes/          # Web & API routes
 ├── public/          # Public assets
 └── .env.example     # Environment example file