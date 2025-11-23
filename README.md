# Laravel Notification Email Project

A Laravel application to manage clients and send scheduled email notifications.

## Features

- **SQLite Database**: Lightweight database for development
- **Client Management**: Full CRUD operations with validation
- **Scheduled Email Notifications**: Automatic emails sent on scheduled dates
- **Modern UI**: Clean, gradient-based design with TailwindCSS
- **Email Tracking**: Prevents duplicate email sends
- **Comprehensive Tests**: Feature tests for all functionality

## Requirements

- PHP 8.1+
- Composer
- Node.js & NPM (optional, for frontend assets)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd notification-email
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Database Setup

The project uses SQLite by default. Create the database file:

```bash
touch database/database.sqlite
```

Run migrations:

```bash
php artisan migrate
```

### 5. Configure Email (Mailtrap for Testing)

Update your `.env` file with Mailtrap credentials:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**To get Mailtrap credentials:**
1. Sign up at [mailtrap.io](https://mailtrap.io)
2. Go to **Email Testing** → **Inboxes** → **My Inbox**
3. Click **SMTP Settings**
4. Select **Laravel 7+** from the integrations dropdown
5. Copy the `MAIL_USERNAME` and `MAIL_PASSWORD` values

### 6. Set Timezone (Optional)

Add your timezone to `.env`:

```env
APP_TIMEZONE=America/La_Paz
```

## Usage

### Starting the Application

Start the development server:

```bash
php artisan serve
```

Visit `http://localhost:8000` to access the application.

### Managing Clients

1. **View Clients**: Navigate to `/clients` to see all clients
2. **Add Client**: Click "Add New Client" and fill in:
   - Name
   - Email
   - Scheduled Date (date when notification should be sent)
3. **Edit Client**: Click the edit icon next to any client
4. **Delete Client**: Click the delete icon (requires confirmation)

### Running Scheduled Notifications

The application checks every minute for clients whose `scheduled_date` matches today and sends them an email (only once per client).

#### Option A: Continuous Scheduler (Recommended for Development)

Run the scheduler worker that checks every minute:

```bash
php artisan schedule:work
```

Keep this terminal open. It will automatically run the job every minute.

#### Option B: Manual Execution (For Testing)

Force run the scheduler immediately:

```bash
php artisan schedule:run
```

#### Option C: Production Setup (Cron Job)

For production, add this cron entry:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### How Email Tracking Works

- When a client is created with a `scheduled_date`, they are eligible for notification
- The job runs and finds all clients where:
  - `scheduled_date` equals today's date
  - `notified_at` is `null` (not yet notified)
- After sending the email, the client's `notified_at` field is set to the current timestamp
- This prevents the same client from receiving duplicate emails

### Checking Sent Emails

Since the project uses Mailtrap for development:

1. Log in to your Mailtrap account
2. Go to **Email Testing** → **Inboxes** → **My Inbox**
3. You'll see all emails sent by the application

## Testing

Run the test suite:

```bash
php artisan test
```

The tests cover:
- Client CRUD operations
- Email notification job execution
- Duplicate prevention

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ClientController.php      # CRUD operations
│   └── Requests/
│       ├── StoreClientRequest.php    # Create validation
│       └── UpdateClientRequest.php   # Update validation
├── Jobs/
│   └── SendScheduledNotifications.php # Email job
├── Mail/
│   └── NotificationEmail.php         # Email template
└── Models/
    └── Client.php                    # Client model

database/
├── migrations/
│   ├── *_create_clients_table.php
│   └── *_add_notified_at_to_clients_table.php
└── factories/
    └── ClientFactory.php             # Test data factory

resources/views/
├── layouts/
│   └── app.blade.php                 # Main layout
├── clients/
│   ├── index.blade.php               # Client list
│   ├── create.blade.php              # Create form
│   └── edit.blade.php                # Edit form
└── emails/
    └── notification.blade.php        # Email template

routes/
├── web.php                           # Web routes
└── console.php                       # Scheduled tasks

tests/Feature/
├── ClientTest.php                    # CRUD tests
└── NotificationTest.php              # Email job tests
```

## Configuration Details

### Schedule Configuration

The job is configured in `routes/console.php`:

```php
Schedule::job(new SendScheduledNotifications)->everyMinute();
```

**Note**: For production, you might want to change this to `->daily()` to run once per day at midnight.

### Email Configuration Options

**For Production (Gmail Example):**

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

**Note**: For Gmail, you need to generate an "App Password" from your Google Account settings.

## Troubleshooting

### Emails Not Sending

1. **Check Mailtrap credentials**: Ensure `MAIL_USERNAME` and `MAIL_PASSWORD` are correct
2. **Clear config cache**: Run `php artisan config:clear`
3. **Check logs**: Look at `storage/logs/laravel.log` for errors
4. **Verify date**: Ensure client's `scheduled_date` matches today's date (in server timezone)

### Scheduler Not Running

1. **Check if scheduler is running**: Look for the `php artisan schedule:work` process
2. **Manual test**: Run `php artisan schedule:run` to test immediately
3. **Check timezone**: Ensure `APP_TIMEZONE` in `.env` matches your local timezone

### Database Issues

1. **Reset database**: `php artisan migrate:fresh`
2. **Check permissions**: Ensure `database/database.sqlite` is writable

## License

This project is open-sourced software licensed under the MIT license.
