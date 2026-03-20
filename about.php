# Arogya - Mental Health Support Platform

Arogya is a comprehensive web platform designed to provide accessible mental health support. It offers self-screening tools, professional counseling connections, and AI-driven emotional support.

## 🚀 Features

- **Self-Screening Tools**: Clinically validated tests (PHQ-9, GAD-7) to help users understand their mental state.
- **Expert Counseling**: Connection with licensed psychologists for professional therapy.
- **AI Support**: An AI companion for immediate emotional support and guidance.
- **User Dashboard**: Personalized tracking of mood and screening results.
- **Secure Authentication**: Safe and private user registration and login.

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3 (Vanilla), JavaScript (ES6+), Bootstrap 5
- **Backend**: PHP 8.x
- **Database**: MySQL
- **Icons**: Font Awesome

## 💻 Local Setup

1. **Clone the repository**:
   ```bash
   git clone https://github.com/YOUR_USERNAME/arogya.git
   ```
   Alternatively, download and extract the project into your web server's root directory.

2. **Database Setup**:
   - Create a database named `arogya_db` in PHPMyAdmin.
   - Import the `database/schema.sql` file.

3. **Configuration**:
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Open `.env` and configure your settings:
     ```env
     DB_HOST=localhost
     DB_PORT=3307
     DB_USER=root
     DB_PASS=
     DB_NAME=arogya_db
     BASE_URL=/Arogya
     APP_ENV=development
     ```
   - The project uses a secure configuration system. Ensure `config/db.php` (if it exists) is updated to use the `env()` helper as shown in `config/db.php.example`.

4. **Run the Project**:
   - Move the project folder to your `htdocs` directory (XAMPP).
   - Open your browser and navigate to `http://localhost/Arogya`.

## 🌐 Deployment

This project is designed to be hosted on PHP-compatible environments.

### Recommended Free Hosting:
- **InfinityFree**
- **000webhost**

### Steps to Deploy:
1. Export your local MySQL database.
2. Create a new database on your hosting provider.
3. Update environment variables on the server (or create a `.env` file).
4. Upload all project files.
5. Ensure `APP_ENV` is set to `production` in your environment to enable security hardening and disable detailed error reporting.

## 📄 License

This project is open-source and available under the MIT License.
