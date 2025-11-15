# ISSP Attendance System

A comprehensive event attendance tracking system with QR code-based check-ins, role-based access control, and advanced reporting capabilities.

## Features

- **Event Management**: Create and manage events with categories, start/end dates
- **User Registration**: Pre-register for events with automatic QR code generation
- **QR-Based Attendance**: Scan QR codes to record attendance (AM, PM, Meal, Snack sessions)
- **Role-Based Access Control**: 
  - Admin: Full system management
  - Organizer: Scan and record attendance
  - User: Register for events
- **Custom Fields**: Add custom registration fields per event or globally
- **Digital Signatures**: Capture attendee signatures during check-in
- **Advanced Reporting**: Export attendance data in multiple formats (CSV, Excel, PDF)
- **Audit Logging**: Track all admin and organizer actions
- **Report Templates**: Save and reuse custom report configurations

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- WAMP/XAMPP/LAMP server
- Optional: PhpSpreadsheet (for .xlsx export)
- Optional: Dompdf (for PDF export)

## Installation

### 1. Database Setup

The database has already been created for you. Credentials are in `config/app.php`:

```php
'db' => [
    'host' => '127.0.0.1',
    'name' => 'issp_attendance',
    'user' => 'root',
    'pass' => ''
]
```

### 2. Access the Application

Open your browser and navigate to:
```
http://localhost/issp_attendance/public/
```

Or if you configured a virtual host:
```
http://issp-attendance.local/
```

### 3. First-Time Setup

On first access, you'll be redirected to create an admin account:
```
http://localhost/issp_attendance/public/?route=setup_admin
```

Create your admin credentials:
- Name: Your name
- Email: Your email (used for login)
- Password: Minimum 8 characters

## Testing Checklist

### ✅ Phase 1: Admin Setup & Login
1. [ ] Access the application in browser
2. [ ] Create admin account via setup page
3. [ ] Login with admin credentials
4. [ ] Verify admin dashboard loads with statistics

### ✅ Phase 2: Event Management
1. [ ] Create a new event
   - Name: "Test Workshop"
   - Category: "Training"
   - Start Date: Today
   - End Date: Today
2. [ ] Edit the event
3. [ ] View events list
4. [ ] Create attendance types (if needed beyond AM/PM/Meal/Snack)

### ✅ Phase 3: Custom Fields
1. [ ] Create a global custom field (e.g., "Phone Number" - text)
2. [ ] Create an event-specific field (e.g., "Dietary Restrictions" - select)
3. [ ] Verify fields appear in registration form

### ✅ Phase 4: User Registration
1. [ ] Navigate to registration page (`?route=register`)
2. [ ] Fill out registration form:
   - Select event
   - Enter name, email, department, position
   - Fill custom fields
3. [ ] Submit registration
4. [ ] Verify QR code is displayed
5. [ ] Save/screenshot the QR code for testing

### ✅ Phase 5: Organizer Management
1. [ ] As admin, create an organizer account
2. [ ] Logout from admin
3. [ ] Login as organizer
4. [ ] Verify organizer can access scan page

### ✅ Phase 6: Attendance Recording
1. [ ] As organizer, go to scan page
2. [ ] Enter the QR token from registration
3. [ ] Select attendance type (AM/PM/Meal/Snack)
4. [ ] Submit attendance record
5. [ ] Verify success message
6. [ ] Try recording duplicate attendance (should prevent)

### ✅ Phase 7: Reports & Export
1. [ ] Login as admin
2. [ ] Navigate to Reports page (`?route=reports`)
3. [ ] Select fields to include
4. [ ] Apply filters (event, date range, type)
5. [ ] Export as CSV
6. [ ] Export as Excel
7. [ ] Export as PDF
8. [ ] Save report template
9. [ ] Load saved template

### ✅ Phase 8: Audit Logs
1. [ ] As admin, view audit logs (`?route=audit`)
2. [ ] Verify all actions are logged
3. [ ] Check timestamps and actor information

## Application Routes

### Public Routes
- `/` or `?route=home` - Home page
- `?route=register` - Event registration form
- `?route=register_token&token=XXX` - View QR code
- `?route=login` - Login page
- `?route=logout` - Logout

### Admin Routes
- `?route=admin` - Admin dashboard
- `?route=admin_events` - Manage events
- `?route=audit` - Audit logs
- `?route=reports` - Report builder
- `?route=admin_create_organizer` - Create organizer account

### Organizer Routes
- `?route=organizer` - Scan page for attendance
- `?route=attendance_save` - Record attendance

## Security Features

- CSRF protection on all forms
- Password hashing (bcrypt)
- Rate limiting (throttling)
- Simple math CAPTCHA
- Prepared statements (SQL injection prevention)
- Role-based access control
- Session security

## Configuration

### Database
Edit `config/app.php` to change database credentials.

### Email
Email notifications are disabled by default. To enable:
```php
'mail' => [
    'enabled' => true,
    'from' => 'no-reply@yourdomain.com'
]
```

## Directory Structure

```
issp_attendance/
├── config/
│   └── app.php           # Configuration file
├── database/
│   └── schema.sql        # Database schema
├── public/
│   └── index.php         # Main application entry point
├── src/
│   ├── Auth.php          # Authentication class
│   ├── bootstrap.php     # Application bootstrap
│   └── Database.php      # Database connection class
├── templates/
│   ├── admin_audit.php
│   ├── admin_dashboard.php
│   ├── admin_events.php
│   ├── home.php
│   ├── layout.php
│   ├── login.php
│   ├── organizer_scan.php
│   ├── register_event.php
│   ├── registration_success.php
│   ├── report_builder.php
│   └── setup_admin.php
└── README.md
```

## Troubleshooting

### Database Connection Error
- Verify WAMP MySQL is running
- Check credentials in `config/app.php`
- Ensure database `issp_attendance` exists

### Session Issues
- Clear browser cache and cookies
- Check PHP session configuration

### Redirect Issues
- Ensure mod_rewrite is enabled
- Check file permissions

## Next Steps

After testing locally:
1. Push to GitHub repository
2. Further testing and bug fixes
3. Deploy to Hostinger production server
4. Update configuration for production

## License

Internal use - ISSP Organization

## Support

For issues or questions, contact the development team.
