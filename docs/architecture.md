# MyNotes - Application Architecture Document

**Project type:** Small web application  
**Prepared for:** Web Development Internship - Task 1  
**Project status:** Architecture and starter repository  
**Version:** 1.0

## 1. Product idea

MyNotes is a simple, responsive web application that helps registered users create, organize, find, update, and delete personal notes from one place. Each user can access only their own notes after signing in.

### Problem and proposed solution
People often keep information in scattered places. MyNotes provides one central place to save notes, group them by category, search them, and mark important notes as pinned.

### Target users
- Students who want to save class notes and reminders.
- Individuals who want to keep personal notes and lists.
- Users who need a simple browser-based note organizer.

### Core features (planned)
1. User registration, login, and logout.
2. Create, view, edit, and delete notes (CRUD).
3. Search notes by title or content.
4. Assign a category to a note.
5. Pin and unpin important notes.
6. Show notes belonging to the authenticated user only.
7. Responsive screens for desktop and mobile.

**Out of scope for the first version:** file attachments, real-time collaboration, sharing notes with other users, rich-text editing, and third-party sign-in.

## 2. Technology stack

| Layer | Technology | Responsibility |
|---|---|---|
| Frontend | HTML, CSS, JavaScript | Pages, layout, user interactions |
| Backend | PHP | Authentication, validation, API logic |
| Database | MySQL | Persistent user and note records |
| Local environment | XAMPP | Apache, PHP, MySQL development |
| Database tool | phpMyAdmin | Local database administration |
| Version control | Git and GitHub | Source control and repository hosting |

The frontend will call PHP endpoints using the Fetch API. API requests and responses will use JSON, except where a browser form or session flow requires otherwise.

## 3. Data models

### 3.1 users

| Field | Type | Rules / purpose |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto-increment |
| name | VARCHAR(100) | Required display name |
| email | VARCHAR(150) | Required, unique, indexed |
| password_hash | VARCHAR(255) | Required; store a PHP password hash, never plain text |
| created_at | TIMESTAMP | Record creation time |

### 3.2 notes

| Field | Type | Rules / purpose |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto-increment |
| user_id | INT UNSIGNED | Required foreign key to users.id |
| title | VARCHAR(255) | Required note title |
| content | TEXT | Note body; may be empty |
| category | VARCHAR(100) | Optional category |
| is_pinned | TINYINT(1) | Default 0; 1 means pinned |
| created_at | TIMESTAMP | Record creation time |
| updated_at | TIMESTAMP | Updated automatically when note changes |

### 3.3 Relationship
One user can own many notes (one-to-many). `notes.user_id` references `users.id`. Deleting a user should cascade-delete that user's notes.

### 3.4 Data rules
- Email addresses must be unique.
- Passwords must be hashed with `password_hash()` and checked with `password_verify()`.
- Every note query must be scoped to the authenticated user's ID.
- Validate input on the server, even if browser-side validation is also present.
- Use prepared statements (PDO recommended) for database queries.

## 4. API route design

Base path: `/api`. All routes return JSON with a consistent shape such as `{"success": true, "message": "...", "data": ...}`. Error responses include an appropriate HTTP status code and a safe message.

| Method | Route | Purpose |
|---|---|---|
| POST | `/auth/register` | Create a user account |
| POST | `/auth/login` | Authenticate user and start session |
| POST | `/auth/logout` | End the current session |
| GET | `/auth/me` | Return the current authenticated user |
| GET | `/notes` | List the current user's notes; supports optional `q` and `category` query filters |
| POST | `/notes` | Create a note |
| GET | `/notes/{id}` | Get one note owned by the current user |
| PUT | `/notes/{id}` | Update title, content, or category |
| DELETE | `/notes/{id}` | Delete a note owned by the current user |
| PATCH | `/notes/{id}/pin` | Toggle or set the pinned state |

**Implementation note:** The starter PHP repository may map these logical routes to individual PHP files (for example, `api/notes/index.php`, `create.php`, and `update.php`). A routing rewrite or framework is not required for the starter version. The route table defines the intended API contract.

### Example request: create a note
```json
{
  "title": "DBMS revision",
  "content": "Revise primary keys and foreign keys.",
  "category": "Study"
}
```

### Example success response
```json
{
  "success": true,
  "message": "Note created successfully.",
  "data": {
    "id": 12,
    "title": "DBMS revision",
    "category": "Study",
    "is_pinned": false
  }
}
```

### Expected status codes
- `200 OK`: successful read or update.
- `201 Created`: successful registration or note creation.
- `400 Bad Request`: invalid input.
- `401 Unauthorized`: login required or invalid credentials.
- `404 Not Found`: requested note does not exist or is not accessible.
- `409 Conflict`: email already registered.
- `500 Internal Server Error`: unexpected server error.

## 5. Frontend screens

| Screen | Main UI elements | Main actions |
|---|---|---|
| Registration | Name, email, password, confirm password | Create account, go to login |
| Login | Email, password | Sign in, go to registration |
| Dashboard | Sidebar/navigation, search, category filter, note cards, pinned section | View, search, pin/unpin, edit, delete, create |
| Create Note | Title, content, category, save/cancel | Validate and save a new note |
| Edit Note | Existing title, content, category | Update or cancel |
| Note Detail (optional) | Full note title, content, category, timestamps | Edit, delete, back to dashboard |

### Main navigation
- Dashboard / All Notes
- Pinned Notes
- Categories
- Create Note
- Account / Logout

## 6. High-level application flow

1. A visitor registers or logs in.
2. PHP validates credentials and creates an authenticated session.
3. The dashboard requests notes from the API.
4. The backend identifies the current user and returns only that user's notes.
5. The user creates, edits, searches, pins, or deletes notes.
6. The backend validates each request and stores changes in MySQL.

## 7. Security and quality considerations

- Use PHP sessions with secure cookie settings in production (HttpOnly, Secure over HTTPS, and SameSite).
- Regenerate the session ID after successful login.
- Use password hashing and prepared SQL statements.
- Check authentication and note ownership on every protected endpoint.
- Validate allowed HTTP methods and request fields.
- Escape output when rendering user-entered note content to prevent cross-site scripting.
- Add CSRF protection for session-authenticated state-changing requests.
- Do not expose database credentials or detailed server errors in public responses.
- Use HTTPS when deployed.

## 8. Starter repository structure

```text
notehub-notes-management/
├── backend/
│   ├── config/
│   │   └── database.example.php
│   └── api/
│       ├── auth/
│       └── notes/
├── database/
│   └── notehub.sql
├── docs/
│   └── architecture.md
├── frontend/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   └── index.html
├── .gitignore
└── README.md
```

## 9. Assumptions and future tasks

This document describes the proposed architecture and starter repository for Task 1. Backend implementation, database integration, frontend-to-API integration, testing, and deployment will be completed in the later internship tasks after approval.

## 10. Acceptance criteria for Task 1

- Product purpose, target users, and first-version features are defined.
- User and note data models include fields, constraints, and relationship.
- API routes include HTTP methods and clear purposes.
- Required frontend screens and their main actions are listed.
- Technology stack and starter repository structure are documented.
- A README explains the project and local setup expectations.
