# BookVault – Library Management System

A Laravel-based web application for managing a library's book collection, categories, registered members, and borrowing transactions. BookVault provides an authenticated workspace for library staff or administrators to organize books, monitor inventory, issue books, record returns, and track borrowing status.

> **Project note:** This README is based on the current BookVault screens shared for this conversation. Confirm the exact PHP/Laravel versions and database settings from the latest project files before publishing.

## Features

### Authentication
- Sign in to access the library workspace.
- Create a user account.
- Authenticated access to the system's management pages.

### Dashboard
- View total books, available books, borrowed books, and total members.
- Review recent borrowing transactions.
- View the most-borrowed books.
- See a library availability overview.
- Access the Issue Book action from the dashboard.

### Books Management
- Add new book records.
- View the book list and book information.
- Edit and delete book records.
- Store book title, author, publication year, and availability information.
- Upload and display book cover images when available.
- Search books by title or author.

### Categories Management
- Add, view, edit, and delete book categories.
- Search categories.
- View category descriptions and the number of books assigned to each category.

### Members Management
- Register new library members.
- Search and view member records.
- View and edit member information.
- Delete member records when permitted by the system.
- Track member information such as member ID, name, email address, phone number, address, joined date, and account status.
- Identify active and inactive members.

### Borrowing and Transactions
- Issue books to registered members.
- View transaction records.
- Search transactions by member or book.
- Filter transactions by All, Borrowed, Returned, and Overdue status.
- Record book returns.
- Extend a borrowing due date.
- Monitor borrowed, returned, and overdue transactions.

## Technology Stack

The project is built with Laravel and PHP. It uses a database configured through Laravel's environment settings, such as MySQL or MariaDB for a local development setup. The exact framework and dependency versions should be checked in `composer.json` and `composer.lock` in the latest project copy.

Common project tools include:
- PHP and Composer for the Laravel backend and dependencies.
- Laravel Artisan for application and database commands.
- MySQL or MariaDB for database storage, when configured in `.env`.
- Node.js and npm for frontend assets, when the project includes a Vite build setup.

## System Requirements

Check the latest project's `composer.json` and `package.json` for exact version requirements. A typical local Laravel development setup needs:

- PHP version supported by the project's Laravel dependencies.
- Composer.
- MySQL or MariaDB, if using the MySQL database connection.
- Node.js and npm, if frontend assets are built with Vite.
- A web browser.

You can check installed tools with:

```bash
php -v
composer --version
node --version
npm --version
```

## Installation Guide

### 1. Clone the repository

Replace `YOUR-USERNAME` with the GitHub account that owns the repository:

```bash
git clone https://github.com/YOUR-USERNAME/bookvault-library-management-system.git
cd bookvault-library-management-system
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create the environment file

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For macOS, Linux, or Git Bash:

```bash
cp .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Create an empty database in MySQL/MariaDB (for example, `bookvault`) and update the database values in your local `.env` file. Example configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookvault
DB_USERNAME=root
DB_PASSWORD=
```

Use the database username and password configured on your own computer. Do not publish your real `.env` file or credentials.

### 6. Run database migrations

```bash
php artisan migrate
```

This creates the database tables defined by the project's migrations. If the project includes seeders for sample records, review them first and run them only when appropriate:

```bash
php artisan db:seed
```

Do not run destructive reset commands such as `php artisan migrate:fresh` on a database containing data you need to keep.

### 7. Link public storage (if book covers use Laravel's public disk)

```bash
php artisan storage:link
```

### 8. Install and build frontend assets (if the project uses Vite)

```bash
npm install
npm run build
```

For frontend development with Vite, use a second terminal:

```bash
npm run dev
```

### 9. Start the Laravel development server

```bash
php artisan serve
```

Open the local URL shown in the terminal, commonly `http://127.0.0.1:8000`.

## How to Use

1. Start the application and open it in a browser.
2. Sign in with an account configured for your local database, or create an account through the registration page if registration is enabled.
3. Use the Dashboard to review book availability, member totals, and recent transactions.
4. Open **Books** to add, search, view, edit, or remove book records.
5. Open **Categories** to organize books by category.
6. Open **Members** to register and maintain library member records.
7. Open **Transactions** and choose **Issue Book** to record a borrowing transaction.
8. Use the transaction actions to record a return or extend a due date.
9. Use the transaction filters to review borrowed, returned, and overdue records.

The exact actions available to each account may depend on the roles and permissions configured in the application.

## Project Structure

The folders below are typical Laravel project locations. The exact files and subfolders depend on the current source code.

```text
bookvault-library-management-system/
├── app/                 # Models, controllers, and application logic
├── bootstrap/           # Laravel bootstrapping files
├── config/              # Application configuration
├── database/
│   ├── migrations/      # Database table and schema changes
│   ├── factories/       # Model factories, if present
│   └── seeders/         # Optional sample data seeders
├── public/              # Public entry point and public assets
├── resources/
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript assets
│   └── views/           # Blade templates, if used
├── routes/              # Web and API routes
├── storage/             # Logs and uploaded/generated files
├── tests/               # Automated tests, if present
├── .env.example         # Example environment configuration
├── .gitignore           # Files and folders excluded from Git
├── artisan              # Laravel command-line entry point
├── composer.json        # PHP dependencies and project metadata
└── README.md            # Project documentation
```

## Screenshots

Add screenshots of the current BookVault interface to the repository so visitors can see the system. A suggested folder structure is:

```text
docs/
└── screenshots/
    ├── login.png
    ├── register.png
    ├── dashboard.png
    ├── books.png
    ├── categories.png
    ├── members.png
    └── transactions.png
```

After adding those image files, you can display them here using Markdown, for example:

```markdown
![BookVault Dashboard](docs/screenshots/dashboard.png)
```

Use screenshots with sample or anonymized data. Do not publish real member contact details, passwords, or other private information.

## Security Notes

- Never commit `.env`, passwords, database credentials, API keys, or other secrets.
- Commit `.env.example` with placeholder values only.
- Keep `vendor/` and `node_modules/` out of Git unless your project has a specific reason to include them.
- Make sure `.gitignore` excludes environment files and generated dependencies.
- Do not publish real member personal information in screenshots or sample data.
- Use a strong application key in each local or deployed environment.
- Before deploying publicly, configure production environment settings and disable debug output.

## Academic Project Information

Update the details below before publishing the repository:

| Item | Details |
|---|---|
| Project Name | BookVault – Library Management System |
| Student / Developer | [Your name / group members] |
| Course / Program | [Your course / section] |
| Institution | [Your school] |
| Instructor / Adviser | [Instructor's name] |
| Academic Year | [Academic year] |
| Repository | [Add your GitHub repository URL] |

## License

Specify the license that applies to this academic project before distributing it publicly. If this project is for class submission only, follow your instructor's and institution's requirements for code ownership and redistribution.
