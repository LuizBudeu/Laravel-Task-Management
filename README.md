# Task Manager Web Application (Coalition Technologies Test)

A simple Laravel 12 web application for managing tasks, made by Luiz Budeu

## Features

- Create, edit and delete tasks
- Reorder tasks in the browser with drag-and-drop (priority updates automatically)
- Create, edit and delete projects
- Tasks can be associated with projects. A dropdown allows filtering tasks by project

---

## Requirements

Make sure the following are installed on your system:

- **PHP** 8.3 or higher
- **Composer** (latest version)
- **MySQL** 8 or compatible
- **Node.js** 20+ and npm (for frontend assets)

---

## Setup Instructions

1. **Download the project**
   - Unzip the provided folder

2. **Change into directory**
   ```
   cd coalition-technologies-task-management
   ```

3. **Setup MySQL database**
   - Start your MySQL server
   - Create a new database called `task_manager`:
   ```
   CREATE DATABASE task_manager;
   ```
   - Create a MySQL user:
   ```
   CREATE USER 'laravel_user'@'localhost' IDENTIFIED BY 'laravel_pass';
   GRANT ALL PRIVILEGES ON task_manager.* TO 'laravel_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Configure environment file**
   - Copy the example environment file:
   ```
   cp .env.example .env
   ```
   - Edit the `.env` file and update the database connection settings:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_manager
   DB_USERNAME=laravel_user
   DB_PASSWORD=laravel_pass
   ```

5. **Install PHP dependencies**
   ```
   composer install
   ```

6. **Install Node modules**
   ```
   npm install
   ```

7. **Generate application key**
   ```
   php artisan key:generate
   ```

8. **Run database migrations**
   ```
   php artisan migrate
   ```

9. **Start the application**
    ```
    composer run dev
    ```

The application will be available at `http://localhost:8000`
