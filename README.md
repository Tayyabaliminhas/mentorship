# Broadcasting & Biodata Management System (SP25)

A modern, high-performance starter kit built with **Laravel 12** and **Vue 3**, designed for managing large-scale broadcasts (SMS/WhatsApp/Email) and student/employee biodata.

## 🚀 Key Features

- **Advanced Broadcasting**: Integrated with **Telnyx** and **Twilio** for bulk SMS, WhatsApp, and Email campaigns.
- **Biodata Management**: Comprehensive module for tracking personal, academic, and family details.
- **Performance Optimized**: Dashboard statistics using database aggregations (PostgreSQL compatible).
- **Modern Tech Stack**:
  - **Backend**: Laravel 12, Spatie Permission (RBAC), Laravel Fortify.
  - **Frontend**: Vue 3 (Composition API), Pinia (State Management), PrimeVue UI, Vite.
- **Robust RBAC**: Granular permission management with role-based dashboard redirects.
- **Security Ready**: Sanitized inputs, CSRF protection, and hardened exception handling.

## 🛠️ Installation

1. **Clone the repository**:
   ```bash
   git clone [repository-url]
   cd sp25
   ```

2. **Backend Setup**:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```

3. **Frontend Setup**:
   ```bash
   npm install
   npm run dev
   ```

## 📈 Performance Monitoring
The system uses native SQL aggregations for dashboard trends to ensure OOM (Out of Memory) issues are avoided during large-scale operations.

## 🔒 Security & Best Practices
- **Exception Handling**: Uses `\Throwable` catch blocks for complete error capture.
- **Build**: Vite with code splitting and console removal for production.

---
*Created with Starter Kit Vue L12*
"# mentorship" 
