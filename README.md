# Event Booking System - Backend API

A complete Event Booking System built with Laravel for AutomatedPros PHP Laravel Developer position.

## 🚀 Features

- **User Authentication** (Sanctum Token-based)
- **Role-based Access Control** (Admin, Organizer, Customer)
- **Event Management** (CRUD with search/filter)
- **Ticket Management** 
- **Booking System** with double booking prevention
- **Payment Processing** (Mock)
- **Notifications & Queues**
- **Caching** 
- **Comprehensive Testing** (85%+ coverage)

## 📋 API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login  
- `POST /api/logout` - User logout
- `GET /api/me` - Get current user

### Events
- `GET /api/events` - List events (paginated)
- `GET /api/events/{id}` - Get event details
- `POST /api/events` - Create event (Organizer/Admin)
- `PUT /api/events/{id}` - Update event (Organizer/Admin)
- `DELETE /api/events/{id}` - Delete event (Organizer/Admin)

### Tickets
- `POST /api/events/{id}/tickets` - Create ticket (Organizer/Admin)
- `PUT /api/tickets/{id}` - Update ticket (Organizer/Admin) 
- `DELETE /api/tickets/{id}` - Delete ticket (Organizer/Admin)

### Bookings
- `POST /api/tickets/{id}/bookings` - Book tickets (Customer)
- `GET /api/bookings` - Get user bookings (Customer)
- `PUT /api/bookings/{id}/cancel` - Cancel booking (Customer)

### Payments
- `POST /api/bookings/{id}/payment` - Process payment (Customer)
- `GET /api/payments/{id}` - Get payment details

## 🛠️ Installation

```bash
# Clone repository
git clone <repository-url>
cd event-booking-system

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Start server
php artisan serve
php artisan queue:work