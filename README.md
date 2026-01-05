# Smart Medical Inventory System

A comprehensive, "world-class fintech" styled hospital supply chain management system. This application provides real-time stock tracking, predictive alerts, procurement workflows, and premium UI/UX design.

## Key Features

### Core Inventory Management
- **Dashboard**: Real-time analytics with Glassmorphism design and Chart.js visualization
- **Stock Control**: Add, consume, and transfer stock with approval workflows
- **Smart Alerts**: Automated low stock and expiry notifications
- **Inventory Management**: Searchable, filterable item catalog with detailed views
- **User Management**: Role-based access control (SuperAdmin/Admin/Staff/Supplier)
- **Export Center**: Export inventory data to CSV, Excel, and PDF

### Advanced Features (Phases 3-4)
- **Blood Bank & Donor Management**: Track blood inventory and donor records
- **Department Management**: Organize hospital departments with specialized workflows
- **Return Management**: Handle damaged/incorrect supply returns
- **Emergency & Crisis Panel**: Critical supply management during emergencies
- **Inventory Timeline**: Calendar view for tracking expiry dates
- **CMS Pages**: Content management for public-facing pages
- **Internal Chat/Messaging**: Real-time communication between staff
- **Notice Board**: Announcements and task reminders
- **Supplier Feedback & Rating**: Rate suppliers after deliveries
- **Help & Support Center**: FAQ and contact information
- **Maintenance Mode**: Temporarily restrict access during updates

### Procurement Features (Phase 5) ✨
- **Purchase Requisitions**: Staff can submit supply requests with priority levels
- **Purchase Orders**: Admins create formal orders from approved requisitions
- **Auto-Inventory Updates**: Stock automatically increments when orders are delivered
- **Supplier Integration**: Ready for supplier portal expansion

## Technology Stack

- **Backend**: Laravel 9.x (PHP 8.0+)
- **Frontend**: Blade Templates, Tailwind CSS v3, Alpine.js
- **Charts**: Chart.js with auto plugin
- **Build Tool**: Vite
- **Database**: MySQL

## Installation & Setup

1.  **Clone the repository** into your local server directory (e.g., `xampp/htdocs`).
2.  **Install PHP Dependencies**:
    ```bash
    composer install
    ```
3.  **Install JavaScript Dependencies**:
    ```bash
    npm install
    ```
4.  **Environment Setup**:
    - Copy `.env.example` to `.env`.
    - Configure your database credentials in `.env`.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
5.  **Database Migration & Seeding**:
    Run migrations and seed the database with default roles, users, and inventory items:
    ```bash
    php artisan migrate --seed
    ```
    *Note: This will create Super Admin, Hospital Admin, Staff, and Supplier accounts along with sample inventory data.*

## Development & Building

The project uses **Vite** for asset compilation.

-   **Start Development Server** (Hot Module Replacement):
    ```bash
    npm run dev
    ```
-   **Build for Production** (Minified Assets):
    ```bash
    npm run build
    ```

## Running the Application

1.  Start the Laravel development server:
    ```bash
    php artisan serve
    ```
2.  Open your browser and navigate to `http://localhost:8000`.

## Default Credentials
The application comes seeded with the following users for testing:

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| **Super Admin** | `admin@smartmedical.com` | `password` | **Full Access**: All features, Settings, Users, Export |
| **Staff Member** | `staff@smartmedical.com` | `password` | **Restricted**: View Only, Stock Ops, Requisitions |
| **Supplier** | `supplier@smartmedical.com` | `password` | Supplier Portal (View assigned orders) |

## Procurement Workflow

### Staff Requisition Flow
1. Login as `staff@smartmedical.com`
2. Navigate to "My Requisitions" → "New Requisition"
3. Fill form with item name, quantity, priority (Low/Medium/High/Emergency), and notes
4. Submit and track status in real-time

### Admin Purchase Order Flow
1. Login as `admin@smartmedical.com`
2. Navigate to "Manage Requests" → Approve requisitions
3. Go to "Purchase Orders" → "Create Purchase Order"
4. Select supplier, add items (from approved requisitions or manually)
5. Submit order → Track status → Mark as "Delivered" to auto-update inventory

## Security & RBAC
The system enforces strict access control:
*   **SuperAdmin**: Full system access including settings and maintenance mode
*   **Admin**: Manage inventory, approve requisitions, create purchase orders, manage users
*   **Staff**: View items, perform stock operations, submit requisitions
*   **Supplier**: View assigned purchase orders (future expansion)
*   **Protection**: Restricted routes return `403 Forbidden` for unauthorized users

## UI/UX Features
- **Premium Design**: Glassmorphism, gradient accents, micro-animations
- **Card-Based Layouts**: Modern interfaces replacing traditional tables
- **Visual Indicators**: Color-coded priority and status badges
- **Dark Mode**: Full dark theme support
- **Multi-Language**: English and Bengali translations
- **Responsive**: Mobile-friendly layouts

## Testing
- **Manual Verification**: Detailed user flow verification steps are documented in `walkthrough.md`
- **Database Reset**: Use `php artisan migrate:fresh --seed` to reset with sample data

## Project Statistics
- **Total Features**: 24+ major features across 5 phases
- **Database Tables**: 20+ tables with proper relationships
- **User Roles**: 4 distinct roles with granular permissions
- **UI Components**: Premium card-based interfaces throughout
- **Lines of Code**: Comprehensive Laravel application with Blade templates

---

**Built with ❤️ for modern healthcare facilities**
