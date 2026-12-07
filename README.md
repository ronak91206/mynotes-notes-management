
# MyNotes – Notes Management Application

MyNotes is a web-based Notes Management Application that allows users to register, log in, and manage their personal notes.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP
- Thunder Client

## Main Features

- User Registration
- User Login
- Create Notes
- View Notes
- Update Notes
- Delete Notes
- Input Validation
- Password Hashing

## Project Structure

```text
mynotes-notes-management/
├── frontend/
├── backend/
│   ├── config/
│   │   └── database.example.php
│   └── api/
│       ├── auth/
│       │   ├── register.php
│       │   └── login.php
│       └── notes/
│           ├── create.php
│           ├── read.php
│           ├── update.php
│           └── delete.php
├── database/
│   └── mynotes.sql
├── docs/
├── .gitignore
└── README.md

```

## Backend API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | api/auth/register.php | Register user |
| POST | api/auth/login.php | Login user |
| POST | api/notes/create.php | Create note |
| GET | api/notes/read.php | View notes |
| POST | api/notes/update.php | Update note |
| POST | api/notes/delete.php | Delete note |

## Database Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Create a database named `mynotes`.
5. Import `database/mynotes.sql`.
6. Copy `backend/config/database.example.php` to `backend/config/database.php`.
7. Configure your local database credentials.

## API Testing

The backend APIs are tested using Thunder Client in Visual Studio Code.

## Project Status

Task 2: Backend API and Database Development.

## Developer

Ronak Kumar

GitHub: https://github.com/ronak91206
