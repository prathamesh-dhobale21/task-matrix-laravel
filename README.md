# 📋 Task Matrix - Laravel Landing + CRUD Assignment

A responsive Laravel web application featuring a modern landing page with contact form and a complete CRUD dashboard for managing leads. Built with **Bootstrap 5**, **MySQL**, and **Laravel resource controllers**.

## ✨ Features

- ✅ **Responsive Landing Page** with Bootstrap 5 styling
- ✅ **Contact Form** with client & server-side validation
- ✅ **CRUD Dashboard** for managing leads
  - **Create** - Add new leads via form
  - **Read** - View all leads in paginated table
  - **Update** - Edit existing leads
  - **Delete** - Remove leads with confirmation
- ✅ **REST APIs** for programmatic access (GET, POST, PUT, DELETE)
- ✅ **Laravel Resource Controller** pattern
- ✅ **Server-side Validation** with Laravel validation rules
- ✅ **MySQL Database** with migrations
- ✅ **Postman Collection** included for API testing
- ✅ **Success/Error Messages** with Bootstrap alerts

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.1+ with Composer
- MySQL 5.7+
- Git

### Step 1: Clone & Install

```bash
# Clone the repository
git clone <your-repo-url> task-matrix
cd task-matrix/laravel-app

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
# Create storage symlink for public file access
php artisan storage:link
```

### Step 2: Configure Database

Edit `.env` file and set your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_matrix
DB_USERNAME=root
DB_PASSWORD=root@21
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

This creates the `leads` table with the following structure:
- `id` - Primary key
- `name` - Lead name (required, max 255 chars)
- `email` - Email address (required, unique, max 255 chars)
- `phone` - Phone number (optional, max 50 chars)
- `message` - Contact message (optional)
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Step 4: Start the Server

```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 📁 Project Structure

```
laravel-app/
├── app/
│   ├── Models/
│   │   └── Lead.php                 # Lead model with fillable attributes
│   └── Http/
│       └── Controllers/
│           ├── LeadController.php   # Web CRUD controller
│           └── Api/
│               └── LeadApiController.php  # REST API controller
├── database/
│   └── migrations/
│       └── 2026_01_04_000000_create_leads_table.php
├── resources/
│   └── views/
│       ├── welcome.blade.php        # Landing page
│       ├── dashboard.blade.php      # Leads dashboard
│       ├── lead/
│       │   ├── create.blade.php     # Create form
│       │   └── edit.blade.php       # Edit form
│       └── layouts/
│           └── app.blade.php        # Base layout
├── routes/
│   ├── web.php                      # Web routes
│   └── api.php                      # API routes
├── .env.example                     # Environment template
├── composer.json                    # Dependencies
├── README.md                        # This file
└── postman_collection.json          # API collection
```

---

## 🌐 Web Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/` | GET | Landing page with contact form |
| `/leads` | POST | Submit contact form |
| `/dashboard` | GET | View all leads |
| `/leads/{id}/edit` | GET | Edit lead form |
| `/leads/{id}` | PUT | Update lead |
| `/leads/{id}` | DELETE | Delete lead |

---

## 📡 REST API Endpoints

Base URL: `http://localhost:8000/api`

### 1. Get All Leads
```
GET /api/leads
```
**Response:**
```json
[
  {
    "id": 1,
    "name": " ",
    "email": " ",
    "phone": "+91XXXXXXXX",
    "message": "Interested in your services",
    "created_at": "2026-01-04T10:30:00Z",
    "updated_at": "2026-01-04T10:30:00Z"
  }
]

```
**Response:** `204 No Content`

---

## ✅ Validation Rules

Both web forms and API enforce the following validation:

| Field | Rules |
|-------|-------|
| `name` | required, string, max:255 |
| `email` | required, email, max:255, unique in DB |
| `phone` | required, 10 digits (digits:10) |
| `message` | nullable, string |

**Error Response Example:**
```json
{
  "errors": {
    "email": [
      "The email field is required.",
      "The email field must be a valid email."
    ]
  }
}
```

---

## 🧪 Testing with Postman

1. **Import** `postman_collection.json` into Postman
2. **Update** the base URL if different from `http://localhost:8000`
3. **Run** each request:
   - List all leads
   - Create a new lead
   - Update existing lead
   - Delete a lead

---

## 🎨 UI Features

### Landing Page (`/`)
- Responsive hero section with contact form
- Built-in form validation and error messages
- Success/error alerts after submission
- Feature cards highlighting benefits
- Professional footer with contact info

### Dashboard (`/dashboard`)
- Paginated table of all leads (20 per page)
- Inline edit/delete actions
- Clickable email links
- Search-friendly layout
- Bootstrap responsive design

---

## 🔐 Security Notes

- All form inputs are **HTML escaped** to prevent XSS
- CSRF protection enabled on all POST/PUT/DELETE routes
- Email fields are **unique in DB** to prevent duplicates
- Server-side validation prevents invalid data storage
- Use HTTPS in production

---

## 📦 Dependencies

- **laravel/framework** ^12.0
- **Bootstrap** 5.3.0 (CDN)

---

## 🛠️ Troubleshooting

**Issue:** "Could not open input file: artisan"
- Run `composer install` first

**Issue:** "SQLSTATE[HY000]: General error: 1030 Got error"
- Check MySQL is running: `mysql -u root -p`
- Verify DB credentials in `.env`

**Issue:** "Email already exists"
- Emails must be unique; delete duplicate in DB first

---

## 📄 License

This project is open source and available under the MIT License.

---

**Created:** January 4, 2026  
**Version:** 1.0.0
# task-matrix-laravel