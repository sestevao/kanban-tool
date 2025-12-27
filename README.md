# Kanban Project Management Tool

A modern, full-stack Kanban board application built with Laravel 11, Vue 3, and Inertia.js. This tool allows users to manage projects visually using boards, columns, and drag-and-drop tasks.

![Kanban Board](public/logo.svg)

## 🚀 Features

-   **Authentication**: Secure user registration and login using Laravel Breeze.
-   **Board Management**: Create multiple boards to organize different projects.
-   **Column Management**: Customize workflows by adding or removing columns (e.g., To Do, In Progress, Done).
-   **Task Management**:
    -   **Create & Edit**: Add tasks with content, detailed descriptions, priorities, and due dates.
    -   **Drag & Drop**: Intuitive drag-and-drop interface to move tasks between columns.
    -   **Priorities**: Visual indicators for Low, Medium, and High priority tasks.
    -   **Due Dates**: Track deadlines with due date displays.
-   **Responsive Design**: Built with Tailwind CSS for a seamless experience on desktop and mobile.

## 🛠️ Tech Stack

-   **Backend**: [Laravel 11](https://laravel.com)
-   **Frontend**: [Vue 3](https://vuejs.org) (Composition API)
-   **Routing**: [Inertia.js](https://inertiajs.com)
-   **Styling**: [Tailwind CSS](https://tailwindcss.com)
-   **Database**: SQLite (Default), compatible with MySQL/PostgreSQL
-   **Drag & Drop**: [Vue.Draggable](https://github.com/SortableJS/vue.draggable.next)

## 📦 Installation

Follow these steps to set up the project locally:

1.  **Clone the repository**
    ```bash
    git clone https://github.com/yourusername/kanban-tool.git
    cd kanban-tool
    ```

2.  **Install PHP dependencies**
    ```bash
    composer install
    ```

3.  **Install Node dependencies**
    ```bash
    npm install
    ```

4.  **Environment Configuration**
    Copy the example environment file and generate the application key:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Database Setup**
    Create the SQLite database file (if not exists) and run migrations with seeders:
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```
    *The seeder will create a default user and a sample board.*

6.  **Run the Application**
    Start the development server (you need two terminals):

    *Terminal 1 (Vite)*:
    ```bash
    npm run dev
    ```

    *Terminal 2 (Laravel)*:
    ```bash
    php artisan serve
    ```

7.  **Access the App**
    Open your browser and visit: `http://localhost:8000`

## 🧪 Running Tests

This project includes feature tests for critical functionality. Run them using:

```bash
php artisan test
```

## 📝 Usage

1.  **Register/Login**: Create a new account or log in.
2.  **Create a Board**: From the dashboard, click "Create Board".
3.  **Add Columns**: Inside a board, add columns to define your workflow.
4.  **Add Tasks**: Click "Add Task" in any column.
5.  **Manage Tasks**:
    -   **Move**: Drag tasks between columns.
    -   **Edit**: Click a task to open the edit modal (change priority, due date, etc.).
    -   **Delete**: Use the delete button on the task or column.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
