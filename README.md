# JWT Authentication REST API
### IPT1 – Activity 2

---

## 📋 Requirements
| Tool | Version |
|------|---------|
| PHP | 8.0 + |
| Composer | Latest |
| MySQL / MariaDB | 5.7 + |
| Apache (XAMPP/WAMP) | 2.4 + |
| Postman | Latest |

---

## 🗂️ Project Structure
```
jwt-auth-api/
├── api/
│   ├── login.php        ← POST /api/login
│   ├── logout.php       ← POST /api/logout
│   ├── protected.php    ← GET  /api/protected
│   └── register.php     ← POST /api/register
├── config/
│   ├── database.php     ← DB credentials
│   └── jwt.php          ← Secret key & settings
├── src/
│   ├── JWTHandler.php   ← Token encode / decode
│   ├── Response.php     ← JSON response helper
│   ├── TokenBlacklist.php ← Logout blacklist
│   └── User.php         ← User model
├── .htaccess            ← URL rewriting
├── composer.json        ← firebase/php-jwt dependency
├── database.sql         ← DB setup script
└── index.php            ← Front controller / router
```

---

## 🚀 Setup Instructions

### Step 1 – Place project in web root
```
Copy the folder to:
  XAMPP → C:/xampp/htdocs/jwt-auth-api/
  WAMP  → C:/wamp64/www/jwt-auth-api/
```

### Step 2 – Install dependencies
```bash
cd jwt-auth-api
composer install
```

### Step 3 – Set up the database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import** and upload `database.sql`  
   *– OR –* paste its contents into the SQL tab and click **Go**

### Step 4 – Configure credentials *(if needed)*
Edit `config/database.php`:
```php
private string $password = "";   // ← your MySQL root password
```

### Step 5 – Start Apache & MySQL in XAMPP/WAMP, then test!

---

## 🔑 API Endpoints

### Base URL
```
http://localhost/jwt-auth-api
```

---

### 1. POST /api/register
**Register a new user**

| | |
|---|---|
| Method | POST |
| URL | `http://localhost/jwt-auth-api/api/register` |
| Body (raw JSON) | `{ "username": "john", "email": "john@example.com", "password": "secret123" }` |

**Success response (201)**
```json
{
  "status": "success",
  "message": "User registered successfully.",
  "user": { "id": 1, "username": "john", "email": "john@example.com" }
}
```

---

### 2. POST /api/login
**Login and receive a JWT**

| | |
|---|---|
| Method | POST |
| URL | `http://localhost/jwt-auth-api/api/login` |
| Body (raw JSON) | `{ "username": "john", "password": "secret123" }` |

**Success response (200)**
```json
{
  "status": "success",
  "message": "Login successful.",
  "token": "eyJ0eXAiOiJKV1QiLC...",
  "token_type": "Bearer",
  "expires_in": 3600,
  "user": { "id": 1, "username": "john", "email": "john@example.com" }
}
```
> **Copy the `token` value — you need it for the next two requests.**

---

### 3. GET /api/protected  *(with token)*
**Access protected route**

| | |
|---|---|
| Method | GET |
| URL | `http://localhost/jwt-auth-api/api/protected` |
| Header | `Authorization: Bearer <paste_token_here>` |

In Postman: **Headers** tab → Key: `Authorization` → Value: `Bearer eyJ...`

**Success response (200)**
```json
{
  "status": "success",
  "message": "Access granted to protected route.",
  "user": { "id": 1, "username": "john", "email": "john@example.com", "created_at": "..." },
  "message": "Welcome, john! You are authenticated via JWT."
}
```

---

### 4. POST /api/logout
**Logout and invalidate token**

| | |
|---|---|
| Method | POST |
| URL | `http://localhost/jwt-auth-api/api/logout` |
| Header | `Authorization: Bearer <same_token>` |

**Success response (200)**
```json
{
  "status": "success",
  "message": "Logged out successfully. Token has been invalidated."
}
```

---

### 5. GET /api/protected  *(after logout)*
**Try to access protected route with the now-invalidated token**

Same request as step 3.

**Expected error response (401)**
```json
{
  "status": "error",
  "message": "Token has been invalidated. Please log in again."
}
```

---

## 🔧 Postman Quick Setup

1. Open Postman → **New Collection** → name it `JWT Auth API`
2. Add 5 requests following the table above
3. For **Authorization header**: go to the request → **Headers** tab → add:
   - Key: `Authorization`
   - Value: `Bearer <your_token>`
4. For **Body**: choose **raw** → **JSON**
