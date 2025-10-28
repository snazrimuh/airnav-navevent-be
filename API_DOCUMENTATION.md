# AirNav Event Management API Documentation

## Setup Project

### 2. Installation

```bash
# Clone repository
git clone https://github.com/Event-Management-airnav/Backend-EM.git
cd Backend-EM

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Install Laravel Sanctum (if not already installed)
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. Environment Configuration

Update `.env` file dengan konfigurasi berikut:

```env
# Application
APP_NAME=EM-app
APP_ENV=local
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=true
APP_URL=http://backend-em.test  # Sesuaikan dengan domain Anda

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=em_db
DB_USERNAME=mysql
DB_PASSWORD=lokal

# Mail Configuration (untuk OTP email)
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1    # Gunakan Mailpit untuk development
MAIL_PORT=1025         # Port Mailpit
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@airnav.co.id"
MAIL_FROM_NAME="AirNav Event Management"
```

### 4. Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE em_db;
exit

# Run migrations
php artisan migrate
```

### 5. Email Testing Setup (Optional)

Install Mailpit untuk testing email di development:

```bash
# Download Mailpit dari https://github.com/axllent/mailpit/releases
# Atau gunakan Go install
go install github.com/axllent/mailpit@latest

# Run Mailpit
mailpit

# Mailpit web interface: http://localhost:8025
```

### 6. Start Development Server

```bash
# Jika menggunakan Laravel Herd
# Domain otomatis: http://backend-em.test

# Atau menggunakan artisan serve
php artisan serve --host=0.0.0.0 --port=8000
```

---

## API Endpoints

### Base URL
```
Production: https://your-domain.com/api
Development: http://backend-em.test/api
Local: http://localhost:8000/api
```

### Authentication Flow

```mermaid
graph TD
A[Register] --> B[Send OTP Email]
B --> C[Verify OTP]
C --> D[Get Access Token]
D --> E[Login with Credentials]
E --> F[Access Protected Routes]
F --> G[Logout]
```

---

## 1. 📋 Register

Mendaftarkan user baru dan mengirim OTP ke email.

**Endpoint:** `POST /api/auth/register`

### Request Body
```json
{
    "name": "Abdul Azis",
    "username": "amawan",
    "email": "abdulazis@gmail.com",
    "telp": "081234567890",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "peserta"
}
```

### Request Fields
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| name | string | ✅ | Nama lengkap user |
| username | string | ✅ | Username unik |
| email | string | ✅ | Email unik |
| telp | string | ✅ | Nomor telepon |
| password | string | ✅ | Password minimal 8 karakter |
| password_confirmation | string | ✅ | Konfirmasi password |
| role | string | ❌ | Default: 'peserta', Options: 'superadmin', 'peserta' |

### Success Response (200)
```json
{
    "message": "Registrasi berhasil. Kode OTP telah dikirim ke email Anda. Periksa inbox dan folder spam.",
    "data": {
        "user_id": 1,
        "name": "Abdul Azis",
        "username": "amawan",
        "email": "abdulazis@gmail.com",
        "role": "peserta",
        "otp_expires_at": "2025-10-28T14:30:00.000000Z"
    }
}
```

### Error Response (404)
```json
{
    "message": "Error occurred"
}
```

---

## 2. ✅ Verify OTP

Memverifikasi kode OTP yang dikirim ke email.

**Endpoint:** `POST /api/auth/verify-otp`

### Request Body
```json
{
    "email": "abdulazis@gmail.com",
    "otp_code": "123456"
}
```

### Request Fields
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| email | string | ✅ | Email user yang sudah register |
| otp_code | string | ✅ | Kode OTP 6 digit dari email |

### Success Response (200)
```json
{
    "message": "Email berhasil diverifikasi. Selamat datang!",
    "data": {
        "user": {
            "id": 1,
            "name": "Abdul Azis",
            "username": "amawan",
            "email": "abdulazis@gmail.com",
            "telp": "081234567890",
            "role": "peserta",
            "email_verified_at": "2025-10-28T14:00:00.000000Z"
        },
        "access_token": "1|eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "Bearer"
    }
}
```

### Error Response (400)
```json
{
    "message": "Kode OTP tidak valid atau sudah kedaluwarsa"
}
```

---

## 3. 🔄 Resend OTP

Mengirim ulang kode OTP ke email.

**Endpoint:** `POST /api/auth/resend-otp`

### Request Body
```json
{
    "email": "abdulazis@gmail.com"
}
```

### Success Response (200)
```json
{
    "message": "Kode OTP baru telah dikirim ke email Anda"
}
```

### Error Response (400)
```json
{
    "message": "Email sudah terverifikasi"
}
```

---

## 4. Login

Login dengan email/username dan password.

**Endpoint:** `POST /api/auth/login`

### Request Body
```json
{
    "login": "abdulazis@gmail.com",  // atau username
    "password": "password123"
}
```

### Request Fields
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| login | string | ✅ | Email atau username |
| password | string | ✅ | Password user |

### Success Response (200)
```json
{
    "message": "Login berhasil. Selamat datang kembali!",
    "data": {
        "user": {
            "id": 1,
            "name": "Abdul Azis",
            "username": "amawan",
            "email": "abdulazis@gmail.com",
            "telp": "081234567890",
            "role": "peserta",
            "email_verified_at": "2025-10-28T14:00:00.000000Z"
        },
        "access_token": "2|eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "Bearer"
    }
}
```

### Error Response (401)
```json
{
    "message": "Email/username atau password salah"
}
```

### Error Response (403) - Email Not Verified
```json
{
    "message": "Email belum diverifikasi. Silakan verifikasi terlebih dahulu.",
    "requires_verification": true,
    "email": "abdulazis@gmail.com"
}
```

---

## 5. 👤 Test Token /user

Mengambil data user yang sedang login (default Laravel endpoint).

**Endpoint:** `GET /api/user`

### Headers
```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Success Response (200)
```json
{
    "id": 1,
    "name": "Abdul Azis",
    "username": "amawan",
    "telp": "081234567890",
    "role": "peserta",
    "email": "abdulazis@gmail.com",
    "email_verified_at": "2025-10-28T14:00:00.000000Z",
    "otp_expires_at": null,
    "created_at": "2025-10-28T13:00:00.000000Z",
    "updated_at": "2025-10-28T14:00:00.000000Z"
}
```

---

## 6. 👤 Test Token /profile

Mengambil profil user dengan format response yang lebih terstruktur.

**Endpoint:** `GET /api/auth/profile`

### Headers
```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Success Response (200)
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "Abdul Azis",
            "username": "amawan",
            "email": "abdulazis@gmail.com",
            "telp": "081234567890",
            "role": "peserta",
            "email_verified_at": "2025-10-28T14:00:00.000000Z",
            "created_at": "2025-10-28T13:00:00.000000Z",
            "updated_at": "2025-10-28T14:00:00.000000Z"
        }
    }
}
```

---

## 7. 🚪 Logout

Logout dan menghapus token saat ini.

**Endpoint:** `POST /api/auth/logout`

### Headers
```
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Success Response (200)
```json
{
    "message": "Logout berhasil. Sampai jumpa lagi!"
}
```

---

## Error Handling

### Validation Errors (422)
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": [
            "The email field is required."
        ],
        "password": [
            "The password field is required."
        ]
    }
}
```

### Unauthorized (401)
```json
{
    "message": "Unauthenticated."
}
```

### Not Found (404)
```json
{
    "message": "Not Found"
}
```

---

## Postman Collection Setup

### 1. Import Collection
1. Buka Postman
2. Klik **Import**
3. Pilih file `EM-API.postman_collection.json`
4. Collection akan muncul di sidebar

### 2. Setup Environment Variables
Buat environment baru dengan variables:

| Variable | Value |
|----------|--------|
| `base_url` | `http://backend-em.test/api` |
| `access_token` | (akan diisi setelah login) |

### 3. Update Requests

#### Register Request
- Method: `POST`
- URL: `{{base_url}}/auth/register`
- Headers: `Content-Type: application/json`
- Body (raw JSON):
```json
{
    "name": "Test User",
    "username": "testuser",
    "email": "test@example.com",
    "telp": "081234567890",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "peserta"
}
```

#### Verify OTP Request
- Method: `POST`
- URL: `{{base_url}}/auth/verify-otp`
- Headers: `Content-Type: application/json`
- Body (raw JSON):
```json
{
    "email": "test@example.com",
    "otp_code": "123456"
}
```

#### Login Request
- Method: `POST`
- URL: `{{base_url}}/auth/login`
- Headers: `Content-Type: application/json`
- Body (raw JSON):
```json
{
    "login": "test@example.com",
    "password": "password123"
}
```

#### Protected Requests (Profile, User, Logout)
- Headers: `Authorization: Bearer {{access_token}}`

### 4. Auto-Set Token Script

Tambahkan script di **Tests** tab untuk request Login dan Verify OTP:

```javascript
// Auto-set access token dari response
if (pm.response.code === 200) {
    const response = pm.response.json();
    if (response.data && response.data.access_token) {
        pm.environment.set("access_token", response.data.access_token);
        console.log("Access token saved:", response.data.access_token);
    }
}
```

---

## Testing Flow

### 1. Complete Authentication Flow
1. **Register** → Dapat OTP di email
2. **Verify OTP** → Dapat access token
3. **Test Token** → Akses endpoint protected
4. **Logout** → Token dihapus

### 2. Login Flow (User sudah terverifikasi)
1. **Login** → Dapat access token
2. **Test Token** → Akses endpoint protected
3. **Logout** → Token dihapus

### 3. Resend OTP Flow
1. **Register** (jika OTP expired)
2. **Resend OTP** → Dapat OTP baru
3. **Verify OTP** → Lanjutkan proses

---

## Security Notes

1. **OTP Expiry**: OTP berlaku selama 10 menit
2. **Token Security**: Access token menggunakan Sanctum
3. **Password Hashing**: Password di-hash menggunakan bcrypt
4. **Rate Limiting**: Implementasikan rate limiting untuk production
5. **HTTPS**: Selalu gunakan HTTPS di production
6. **Email Verification**: User harus verifikasi email sebelum login


---
