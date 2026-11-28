# Hotel Management System

A web-based Hotel Management System built with **Laravel**, designed to simplify hotel operations and improve the management of daily activities.

The application provides tools to manage room reservations, customers, employees, rooms, restaurant services, café orders, and invoices through an organized interface.

## Features

### Room Management

- Add, edit, and manage hotel rooms.
- Manage room types and equipment.
- Display room information and availability.

### Reservation Management

- Create and manage reservations.
- Check room availability.
- Manage reservation details and customer information.

### Customer Management

- Register and manage customers.
- View customer information.
- Track customer reservations.

### Employee Management

- Manage hotel employees.
- Organize employee information.

### Restaurant & Café Management

- Manage restaurant services.
- Handle restaurant orders.
- Manage café orders.

### Invoice Management

- Generate and manage invoices.
- Access invoice information.

### Admin Dashboard

- Centralized administration interface.
- Manage hotel operations from one place.

## Technologies Used

| Technology   | Purpose                   |
| ------------ | ------------------------- |
| PHP          | Backend development       |
| Laravel      | Web application framework |
| MySQL        | Database management       |
| HTML5        | Page structure            |
| CSS3         | Styling                   |
| JavaScript   | Interactive functionality |
| Blade        | Laravel templating engine |
| Vite         | Frontend asset management |
| Git & GitHub | Version control           |

## Project Structure

```text
hotel/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Helpers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   ├── images/
│   └── js/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── .env.example
├── artisan
├── composer.json
└── package.json
```

## Installation

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/ayyoubboss7-sudo/hotel.git
```

### 2. Navigate to the Project Directory

```bash
cd hotel
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

Configure your database credentials in the `.env` file.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Build Frontend Assets

```bash
npm run build
```

### 9. Start the Development Server

```bash
php artisan serve
```

Open your browser and visit:

```text
http://127.0.0.1:8000
```

## Screenshots

Screenshots of the application will be added here.

## Author

**Ayyoub El-Araby**

Web Developer

- GitHub: [ayyoubboss7-sudo](https://github.com/ayyoubboss7-sudo)

## License

This project is developed for educational and portfolio purposes.

## Screenshots

### Home Page

![Home Page](public/images/screenshots/home.png)

### Rooms Page

![Rooms Page](public/images/screenshots/chambre.png)

### Contact Page

![Contact Page](public/images/screenshots/contact.png)
