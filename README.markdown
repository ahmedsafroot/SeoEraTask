SeoEra

SeoEra is a Laravel 12 web application designed for user and post management with a focus on role-based access control, real-time notifications, and API-driven functionality. It features a modern AdminLTE dashboard, JWT authentication, Egyptian mobile number validation, and daily reporting capabilities. The project is built for developers seeking a robust, scalable platform with a clean user interface and secure API endpoints.

## Table of Contents

-   Features
-   Prerequisites
-   Installation
-   Configuration
-   API Endpoints
-   Testing
-   Commands
-   Troubleshooting
-   Contributing
-   License

## Features

-   **AdminLTE Dashboard**: Responsive frontend interface for admin users.
-   **JWT Authentication**: Secure API authentication using JSON Web Tokens.
-   **Role-Based Access Control**: Powered by `spatie/laravel-permission` with an `admin` role.
-   **Egyptian Mobile Number Validation**: Ensures mobile numbers match the pattern `^01[0-2,5]{1}[0-9]{8}$`.
-   **Post Management**: Create and view posts with a 2048-character description limit.
-   **Daily Reporting**: Scheduled `report:daily` command emails admins with new users and posts.
-   **Custom Installation**: `install:seoara` command for quick project setup.
-   **API Endpoints**: Secure endpoints for user and post management.
-   **Unit Tests**: Comprehensive tests for all API endpoints using SQLite in-memory database.
-   **Localization**: Supports Arabic date formats (e.g., `٩ أغسطس ٢٠٢٥، ٧:٠٦ م`).

## Prerequisites

-   **PHP**: 8.1 or higher
-   **Composer**: Latest version
-   **Node.js and NPM**: For frontend asset compilation
-   **WAMP**: Configured with PHP 8.1+ and SQLite support
-   **Mailtrap (Optional)**: For email testing (currently facing SMTP issues)
-   **Git**: For version control

## Installation

1. **Clone the Repository**:

    ```bash
    git clone <https://github.com/ahmedsafroot/SeoEraTask>
    cd SeoEra
    ```

2. **Install Dependencies**:

    ```bash
    composer install
    npm install
    ```

3. **Copy Environment File**:

    ```bash
    copy .env.example .env
    ```

4. **Generate Application Key**:

    ```bash
    php artisan key:generate
    ```

5. **Generate JWT Secret**:

    ```bash
    php artisan jwt:secret
    ```

6. **Run Migrations and Seeders**:

    ```bash
    php artisan migrate
    php artisan db:seed --class=UserAndAdminRoleSeeder
    ```

7. **Compile Frontend Assets**:

    ```bash
    npm run build
    ```

8. **Start WAMP Server**:

    - Ensure WAMP is running at `C:\wamp64`.
    - Configure `php.ini` to enable `extension=sqlite3` and `extension=pdo_sqlite`.

9. **Run Laravel Development Server**:

    ```bash
    php artisan serve
    ```

## Configuration

1. **Testing Environment**: Create `.env.testing`:

    ```env
    APP_ENV=testing
    APP_KEY=your_app_key_here
    DB_CONNECTION=sqlite
    DB_DATABASE=:memory:
    JWT_SECRET=your_jwt_secret_here
    ```

2. **SMTP (Optional)**: If using Mailtrap for emails, update `.env`:

    ```env
    MAIL_MAILER=smtp
    MAIL_HOST=sandbox.smtp.mailtrap.io
    MAIL_PORT=2525
    MAIL_USERNAME=your_mailtrap_username
    MAIL_PASSWORD=your_mailtrap_password
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS="noreply@seoenra.com"
    MAIL_FROM_NAME="${APP_NAME}"
    ```

    Note: Resolve SMTP issues by verifying credentials or switching to `log` driver for testing.

## API Endpoints

| Method | Endpoint              | Description                         | Authentication |
| ------ | --------------------- | ----------------------------------- | -------------- |
| POST   | `/api/auth/register`  | Register a new user                 | None           |
| POST   | `/api/auth/login`     | Log in and receive JWT token        | None           |
| POST   | `/api/auth/logout`    | Log out and invalidate JWT token    | JWT            |
| POST   | `/api/posts`          | Create a new post                   | JWT            |
| GET    | `/api/posts/my-posts` | Retrieve authenticated user's posts | JWT            |
| GET    | `/api/posts/others`   | Retrieve other users' posts         | JWT            |

### Example Requests

-   **Register**:

    ```bash
    curl -X POST "http://localhost:8000/api/auth/register" \
    -H "Content-Type: application/json" \
    -d '{"name":"Test User","username":"testuser","email":"test@example.com","mobile_number":"01012345679","password":"test12345"}'
    ```

-   **Login**:

    ```bash
    curl -X POST "http://localhost:8000/api/auth/login" \
    -H "Content-Type: application/json" \
    -d '{"mobile_number":"01012345679","password":"test12345"}'
    ```

-   **Create Post**:

    ```bash
    curl -X POST "http://localhost:8000/api/posts" \
    -H "Authorization: Bearer <jwt_token>" \
    -H "Content-Type: application/json" \
    -d '{"title":"Test Post","description":"This is a test post"}'
    ```

## Testing

1. **Setup Testing Environment**:

    ```bash
    php artisan migrate:fresh --seed --env=testing
    ```

2. **Run Tests**:

    ```bash
    php artisan test --env=testing
    ```

3. **Run Specific Test**:

    ```bash
    php artisan test --filter MyPostsApiTest --env=testing
    ```

4. **View Coverage**: Install `pcov`:

    ```bash
    composer require --dev pcov/clobber
    ```

    Run:

    ```bash
    php artisan test --coverage --env=testing
    ```

5. **Test Files**:

    - `tests/Feature/Api/RegisterApiTest.php`
    - `tests/Feature/Api/LoginApiTest.php`
    - `tests/Feature/Api/LogoutApiTest.php`
    - `tests/Feature/Api/CreatePostApiTest.php`
    - `tests/Feature/Api/MyPostsApiTest.php`
    - `tests/Feature/Api/OthersPostsApiTest.php`

## Commands

-   **Install Project**:

    ```bash
    php artisan install:seoara
    ```

    Sets up the project with initial configurations, migrations, and seeders.

-   **Daily Report**:

    ```bash
    php artisan report:daily
    ```

    Sends a daily email to the admin with new users and posts. Requires SMTP configuration.

## Troubleshooting

1. **No Such Table: users**:

    - Ensure migrations run before seeding:

        ```bash
        php artisan migrate --database=sqlite --env=testing
        php artisan db:seed --class=UserAndAdminRoleSeeder --env=testing
        ```

    - Verify SQLite extensions in `C:\wamp64\bin\php\php8.1.x\php.ini`:

        ```ini
        extension=sqlite3
        extension=pdo_sqlite
        ```

    - Restart WAMP:

        ```bash
        C:\wamp64\wampmanager.exe restart
        ```

2. **Test Failure (assertJsonCount)**:

    - If `MyPostsApiTest::test_get_my_posts_success` returns 3 posts instead of 1, check for extra posts:

        ```bash
        php artisan tinker --env=testing
        >>> App\Models\Post::all()->toArray();
        ```

    - Ensure `RefreshDatabase` trait is used in all tests.

3. **SMTP Issues**:

    - If Mailtrap fails, switch to `log` driver:

        ```env
        MAIL_MAILER=log
        ```

    - Test email:

        ```bash
        php artisan report:daily
        type storage\logs\laravel.log
        ```

4. **Logs**:

    - Check `storage/logs/laravel.log` for errors:

        ```bash
        type storage\logs\laravel.log
        ```

## Contributing

1. Fork the repository.
2. Create a feature branch (`git checkout -b feature/YourFeature`).
3. Commit changes (`git commit -m 'Add YourFeature'`).
4. Push to the branch (`git push origin feature/YourFeature`).
5. Create a Pull Request.

## License

This project is licensed under the MIT License.
