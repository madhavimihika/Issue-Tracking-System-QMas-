# Registration Troubleshooting Guide

## Common Issues and Solutions

### Issue 1: Database Connection
**Check if MySQL is running:**
1. Open XAMPP Control Panel
2. Make sure MySQL is started (green highlight)
3. Check `.env` file for correct database credentials:
   ```
   DB_HOST=127.0.0.1
   DB_DATABASE=SlPostal_Db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### Issue 2: Password Confirmation Mismatch
**The form expects:**
- Field name: `password`
- Confirmation field name: `password_confirmation` (NOT `confirm_password`)
- Both passwords must match

### Issue 3: Validation Failing
**Check these requirements:**
- First Name: Minimum 2 characters
- Last Name: Minimum 2 characters
- Email: Valid email format (must contain @)
- NIC: Minimum 5 characters
- Password: Minimum 8 characters
- Password & Confirmation: Must match exactly

### Issue 4: Form Not Submitting
**Check:**
1. Browser console for JavaScript errors (F12)
2. All required fields are filled
3. Form action is set to `/register`
4. POST route exists in `routes/web.php`

### How to Test Registration Manually

**Option 1: Via Browser**
1. Start server: `php artisan serve --port=8000`
2. Go to http://localhost:8000/createAccount
3. Fill in the form with test data:
   - First Name: John
   - Last Name: Doe
   - Email: john.doe@slpostal.lk
   - NIC: 123456789V
   - Password: Test@1234
   - Confirm Password: Test@1234
4. Click "Create Account"
5. Check browser console (F12) for errors

**Option 2: Via Laravel Tinker**
```bash
php artisan tinker

# Create a user manually
User::create([
    'name' => 'Test User',
    'email' => 'test@slpostal.lk',
    'nic' => '987654321V',
    'password' => bcrypt('Test@1234'),
    'role' => 'branch_staff'
]);

# Check if user was saved
User::all();
```

**Option 3: Check phpMyAdmin**
1. Open http://localhost/phpmyadmin
2. Select database: `SlPostal_Db`
3. Click table: `users`
4. Click "Browse" tab
5. You should see newly created accounts

## What the Registration Process Does

1. User submits form to `/register`
2. AuthController validates input
3. If validation fails → Shows error messages
4. If validation passes → Creates user in database
5. Redirects to login page with success message

## Database Schema Check

The users table should have these columns:
- id (INT, Primary Key)
- name (VARCHAR)
- email (VARCHAR, Unique)
- nic (VARCHAR, Unique) ← Added by migration
- password (VARCHAR)
- email_verified_at (TIMESTAMP)
- remember_token (VARCHAR)
- role (VARCHAR)
- employee_id (VARCHAR)
- branch_id (INT)
- status (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)

## Debug Mode

To see detailed error messages:
1. Make sure `.env` has `APP_DEBUG=true`
2. Check `storage/logs/laravel.log` for errors
3. Open browser DevTools (F12) and check Network tab
4. Check Console tab for JavaScript errors

## If Still Not Working

1. **Clear cache**: `php artisan cache:clear`
2. **Migrate fresh**: `php artisan migrate:fresh` (WARNING: Deletes all data)
3. **Check logs**: `cat storage/logs/laravel.log`
4. **Verify routes**: `php artisan route:list` | grep register
