# BookVault – Library Management System

BookVault is a Laravel-based web application designed to simplify library operations. It provides a centralized platform for managing books, categories, registered members, and borrowing transactions. The system helps library administrators and staff organize book collections, monitor inventory, process book borrowing and returns, and track transaction statuses.

## Features

### Authentication
- User registration and login.
- Secure authentication and session management.
- Role-based access for administrators and staff.

### Dashboard
- Overview of total books, available books, borrowed books, and registered members.
- Recent borrowing transactions.
- Most-borrowed books overview.
- Library book availability summary.
- Quick access to book issuance.

### Books Management
- Add, view, edit, and delete book records.
- Manage book titles, authors, publication years, and categories.
- Upload and display book cover images.
- Search books by title or author.
- Monitor book availability and inventory.

### Categories Management
- Add, view, edit, and delete book categories.
- Search and organize categories.
- Manage category descriptions.
- View the number of books assigned to each category.

### Members Management
- Register and manage library members.
- Search and view member records.
- Edit and update member information.
- Manage member profiles and details.
- Generate and track member ID numbers.
- Monitor active and inactive member status.

### Borrowing and Transactions
- Issue books to registered members.
- Select members and books when creating borrowing transactions.
- Specify the borrowing quantity.
- View and search borrowing records.
- Filter transactions by Borrowed, Returned, and Overdue status.
- Process book returns.
- Extend borrowing due dates.
- Monitor borrowing history and transaction details.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel | Web application framework |
| MySQL / MariaDB | Database management |
| Blade | Server-side templating |
| HTML5 and CSS3 | Page structure and styling |
| JavaScript | Interactive user interface |
| Vite | Frontend asset bundling |
| Node.js and npm | Frontend dependency management |
| Composer | PHP dependency management |

## System Requirements

The following software is required to run BookVault locally:

- PHP version compatible with the project's Laravel dependencies.
- Composer
- MySQL or MariaDB
- Node.js and npm
- A modern web browser
- XAMPP or another local PHP and database environment (recommended for local development)

Check your installed versions using:

```bash
php -v
composer --version
node --version
npm --version
```

## Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/erickdanielsoriano/Library-System_BookVault.git
cd Library-System_BookVault
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Set Up the Environment File

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

For macOS, Linux, or Git Bash:

```bash
cp .env.example .env
```

### 4. Generate the Application Key

```bash
php artisan key:generate
```

### 5. Configure the Database

Create a database named `bookvault` using MySQL or MariaDB.

Update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookvault
DB_USERNAME=root
DB_PASSWORD=
```

Use the database credentials configured on your local computer. Keep your actual `.env` file private.

### 6. Run Database Migrations

```bash
php artisan migrate
```

This command creates the necessary database tables for the application.

To populate the database with sample users, categories, and books, you may also run:

```bash
php artisan db:seed
```

Run the seeder only when appropriate for a new or development database.

### 7. Link Public Storage

```bash
php artisan storage:link
```

This enables the application to display uploaded files stored on Laravel's public disk.

### 8. Install and Build Frontend Assets

```bash
npm install
npm run build
```

For frontend development, run:

```bash
npm run dev
```

### 9. Start the Application

```bash
php artisan serve
```

Open the local URL provided by Laravel, usually:

```text
http://127.0.0.1:8000
```

## How to Use

1. Open BookVault in your web browser.
2. Sign in using an existing account or register a new account.
3. Access the Dashboard to view library statistics and recent activities.
4. Navigate to Books to add, search, view, edit, and manage book records.
5. Use Categories to organize books by classification.
6. Open Members to register and manage library members.
7. Navigate to Transactions to view borrowing records.
8. Select Issue Book to create a borrowing transaction.
9. Use the Return action to process returned books.
10. Use the Extend action to adjust borrowing due dates.
11. Filter transactions to monitor borrowed, returned, and overdue books.

## Project Structure

```text
Library-System_BookVault/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   └── images/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```
##System Screenshots


## System Screenshots

### Login Page
![BookVault Login](<img width="1908" height="955" alt="Screenshot 2026-12-18 084223" src="https://github.com/user-attachments/assets/a968e2a8-94e5-4d1c-a06c-9112f747c490" />
)

### Dashboard
![BookVault Dashboard](<img width="1908" height="955" alt="Screenshot 2026-12-18 085044" src="https://github.com/user-attachments/assets/1f6cf685-acd9-45e2-8a9a-c41f70f4506f" />
)

### Books Management
![Books Management](<img width="1906" height="959" alt="Screenshot 2026-12-18 085231" src="https://github.com/user-attachments/assets/c7d08a15-c8da-4b23-990c-7802a4a62f39" />
)

### Categories Management
![Categories Management](<img width="1908" height="950" alt="Screenshot 2026-12-18 085326" src="https://github.com/user-attachments/assets/729312fd-2081-4548-b9c5-e037fc52cf75" />
)

### Members Management
![Members Management](<img width="1908" height="958" alt="Screenshot 2026-12-18 085431" src="https://github.com/user-attachments/assets/673e98d9-4b75-42ed-9572-cb473b80afa3" />
)

### Borrowing Transactions
![Borrowing Transactions](<img width="1908" height="958" alt="Screenshot 2026-12-18 085431" src="https://github.com/user-attachments/assets/b0442fc9-2e48-401f-a113-2224fc4427c8" />
)

### Issue Book
![Issue Book](<img width="1908" height="957" alt="Screenshot 2026-12-18 090123" src="https://github.com/user-attachments/assets/fcd0e138-1141-47fe-a4a2-1d07e2a13e80" />
)

## Security Notes

- Never upload `.env` files, passwords, API keys, or database credentials.
- Keep `.env.example` updated with sample configuration values only.
- Do not commit the `vendor` and `node_modules` directories.
- Keep private member information out of publicly shared screenshots and sample data.
- Generate a unique application key for each environment.
- Disable debug mode when deploying the application to production.
- Review sample accounts and seed data before using the system outside a development environment.

## Academic Project Information

| Item | Details |
|---|---|
| Project Name | BookVault – Library Management System |
| Student / Developer | Erick Daniel P. Soriano |
| Course / Program | BS in Information Technology |
| Institution | Eastern Visayas State University (EVSU) |
| Instructor / Adviser | OGRIMEN, VIENMAR S. |
| Academic Year | 2026–2027 |
| GitHub Username | erickdanielsoriano |
| Repository | [BookVault – GitHub Repository](https://github.com/erickdanielsoriano/Library-System_BookVault) |

## License

This project was developed for academic purposes as part of a Bachelor of Science in Information Technology program.

No separate open-source license is currently granted for this project. Its use, modification, and distribution beyond academic evaluation require prior permission from the project developer and must comply with the institution's academic policies.
