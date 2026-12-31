# Multi-User Blog, Categories and Comments Platform

## Project Overview

This project is a multi-user blogging platform developed using Laravel. It allows users to register, log in, create blog posts, manage categories and interact through comments.

The application provides a Blade-based web interface and a RESTful API secured using JSON Web Token (JWT) authentication.

## Technologies Used

- Laravel 12
- PHP 8.2
- MySQL / MariaDB
- Laravel Breeze
- Blade Templates
- Tailwind CSS
- JWT Authentication
- Eloquent ORM
- Postman
- Git and GitHub

## Project Features

### User Management

- User registration
- User login and logout
- Session-based web authentication
- JWT-based API authentication

### Blog Management

- Create blog posts
- View blog posts
- Update blog posts
- Delete blog posts
- Post ownership authorization
- Post pagination

### Category Management

- Create categories
- View categories
- Update categories
- Delete categories
- Unique category names and slugs
- Protection against deleting categories containing posts

### Comment Management

- Create comments
- View comments
- Update comments
- Delete comments
- Comment ownership authorization

## Database Structure

The application uses four main database tables.

| Table | Main Fields |
|---|---|
| users | id, name, email, password |
| categories | id, name, slug |
| posts | id, user_id, category_id, title, slug, body |
| comments | id, user_id, post_id, body |

### Eloquent Relationships

- A user has many posts.
- A user has many comments.
- A category has many posts.
- A post belongs to a user.
- A post belongs to a category.
- A post has many comments.
- A comment belongs to a user.
- A comment belongs to a post.

## Installation Instructions

### Requirements

- PHP 8.2 or compatible version
- Composer
- MySQL or MariaDB
- Node.js and npm
- Git

Required PHP extensions include sodium, intl, zip and pdo_mysql.

### 1. Install PHP Dependencies

```bash
composer install
```

### 2. Configure Environment

Create a .env file by copying .env.example.

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 3. Configure Database

Create a MySQL database named tau_blog.

Update the database settings in the .env file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tau_blog
DB_USERNAME=root
DB_PASSWORD=
```

Adjust the username and password to match your local database configuration.

### 4. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 5. Run Database Migrations

```bash
php artisan migrate
```

### 6. Install Frontend Dependencies

```bash
npm install
npm run build
```

Windows PowerShell users can use npm.cmd instead of npm if script execution is restricted.

### 7. Start the Application

```bash
php artisan serve
```

Open the following address in your browser:

http://127.0.0.1:8000

## Web Application Routes

| Route | Description |
|---|---|
| /register | Register a new user |
| /login | User login |
| /dashboard | User dashboard |
| /categories | Category management |
| /posts | Blog post management |
| /posts/create | Create a blog post |
| /posts/{id} | View a blog post and its comments |

## REST API Documentation

Base URL:

http://127.0.0.1:8000/api

### Authentication Endpoints

| Method | Endpoint | Authentication |
|---|---|---|
| POST | /register | No |
| POST | /login | No |
| GET | /me | JWT |
| POST | /logout | JWT |
| POST | /refresh | JWT |

### Category Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | /categories | List categories | No |
| GET | /categories/{id} | View category | No |
| POST | /categories | Create category | JWT |
| PUT | /categories/{id} | Update category | JWT |
| DELETE | /categories/{id} | Delete category | JWT |

### Post Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | /posts | List posts | No |
| GET | /posts/{id} | View post | No |
| POST | /posts | Create post | JWT |
| PUT | /posts/{id} | Update post | JWT |
| DELETE | /posts/{id} | Delete post | JWT |

### Comment Endpoints

| Method | Endpoint | Description | Authentication |
|---|---|---|---|
| GET | /posts/{id}/comments | List post comments | No |
| GET | /comments/{id} | View comment | No |
| POST | /posts/{id}/comments | Create comment | JWT |
| PUT | /comments/{id} | Update comment | JWT |
| DELETE | /comments/{id} | Delete comment | JWT |

## API Authentication

Protected API endpoints require a valid JWT access token.

Include the following headers:

```text
Accept: application/json
Content-Type: application/json
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Example Registration Request

POST /api/v1/auth/register

```json
{
    "name": "Example User",
    "email": "user@example.com",
    "password": "ExamplePassword123",
    "password_confirmation": "ExamplePassword123"
}
```

### Example Login Request

POST /api/v1/auth/login

```json
{
    "email": "user@example.com",
    "password": "ExamplePassword123"
}
```

Copy the access_token returned in the response and use it as the Bearer Token for protected requests.

### Example Category Creation

POST /api/v1/categories

```json
{
    "name": "Technology"
}
```

### Example Post Creation

POST /api/v1/posts

```json
{
    "title": "Introduction to Laravel",
    "body": "Laravel is a PHP web application framework.",
    "category_id": 1
}
```

Replace category_id with the ID of an existing category.

### Example Comment Creation

POST /api/v1/posts/1/comments

```json
{
    "body": "This is an informative article."
}
```

Replace the post ID with the ID of an existing post.

## HTTP Status Codes

| Status Code | Meaning |
|---|---|
| 200 | Successful request |
| 201 | Resource created successfully |
| 401 | Unauthenticated request |
| 403 | Forbidden action |
| 404 | Resource not found |
| 409 | Resource conflict |
| 422 | Validation error |
| 429 | Too many requests |

## Security Implementation

- Password hashing
- JWT authentication
- Session-based web authentication
- CSRF protection for web forms
- Request input validation
- Post ownership authorization
- Comment ownership authorization
- Rate limiting on authentication endpoints
- Database foreign key constraints
- Environment variable protection
- Token invalidation on logout

Users cannot update or delete posts or comments belonging to other users.

Category management is available to authenticated users.

## Testing

The application was tested using browser-based testing, automated Laravel feature tests and Postman.

### Automated Ownership Tests

Run:

```bash
php artisan test --filter=OwnershipTest
```

The ownership test suite passed six tests with eleven assertions.

### Postman Testing

The following operations were successfully tested:

- User registration and login
- JWT token authentication
- User logout and token invalidation
- Category creation, updating and deletion
- Post creation, retrieval, updating and deletion
- Comment creation, retrieval, updating and deletion
- Unauthorized access protection
- Post ownership protection
- Category deletion conflict protection
- Invalid input validation
- Resource not found handling

## Version Control

Git was used throughout the development process to maintain meaningful commits representing different stages of implementation.

Sensitive environment variables, dependencies and generated files are excluded from version control where appropriate.

## Conclusion

This project demonstrates the implementation of a multi-user web application using Laravel, relational database design, Eloquent ORM, CRUD operations, RESTful API development, JWT authentication and authorization.

Developed as part of the Advanced Web Application Development holiday assignment at Thomas Adewumi University.

