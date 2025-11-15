# Quick Testing Guide

## ✅ System Status

- **Database**: ✅ Created and initialized
- **Tables**: ✅ All 9 tables created successfully
- **Application**: ✅ Accessible and running
- **WAMP**: ✅ MySQL and Apache running

## 🚀 Quick Start Testing

### Step 1: Access Application
Open your browser and go to:
```
http://localhost/issp_attendance/public/
```

### Step 2: Create Admin Account
1. Click "Admin" or go to: `http://localhost/issp_attendance/public/?route=setup_admin`
2. Fill in the form:
   - **Name**: Test Admin
   - **Email**: admin@test.com
   - **Password**: password123 (minimum 8 characters)
3. Click "Create Admin"

### Step 3: Login
1. Use the credentials you just created
2. You should see the Admin Dashboard with statistics

### Step 4: Create an Event (Quick Test)
1. From Admin Dashboard, click "Manage Events"
2. Create a new event:
   - **Name**: Test Event 2025
   - **Category**: Workshop
   - **Start Date**: 2025-11-15
   - **End Date**: 2025-11-15
3. Save the event

### Step 5: Test Registration
1. Open a new incognito/private browser window
2. Go to: `http://localhost/issp_attendance/public/?route=register`
3. Fill the registration form:
   - **Select Event**: Test Event 2025
   - **Name**: John Doe
   - **Email**: john@test.com
   - **Department**: IT
   - **Position**: Developer
   - Solve the math captcha
4. Submit - you should see a QR code
5. **IMPORTANT**: Copy the QR token (long string of letters/numbers)

### Step 6: Create Organizer Account
1. Go back to admin dashboard
2. Look for "Create Organizer" section
3. Create organizer:
   - **Name**: Test Organizer
   - **Email**: organizer@test.com
   - **Password**: password123
4. Submit

### Step 7: Test Attendance Recording
1. Logout from admin
2. Login as organizer (organizer@test.com / password123)
3. You should see the "Scan" page
4. Enter the QR token you saved from Step 5
5. Select "AM" as attendance type
6. Submit - you should see success

### Step 8: Test Reports
1. Logout and login as admin again
2. Go to Reports page (`?route=reports`)
3. Select fields: users.name, users.email, events.name, attendance.attended_at
4. Click "Export CSV" or "View Report"
5. You should see John Doe's attendance record

## 📊 Database Verification

You can verify data in MySQL:

```sql
-- Check users
SELECT * FROM users;

-- Check events
SELECT * FROM events;

-- Check registrations
SELECT * FROM registrations;

-- Check attendance records
SELECT a.*, u.name, e.name as event_name, at.name as type_name
FROM attendance a
JOIN registrations r ON a.registration_id = r.id
JOIN users u ON r.user_id = u.id
JOIN events e ON r.event_id = e.id
JOIN attendance_types at ON a.attendance_type_id = at.id;

-- Check audit logs
SELECT * FROM audit_logs ORDER BY created_at DESC;
```

## 🔍 What to Look For

### Things That Should Work:
- ✅ Admin can create events
- ✅ Users can register for events
- ✅ QR tokens are generated
- ✅ Organizers can record attendance
- ✅ Duplicate attendance on same day is prevented
- ✅ Reports can be generated and exported
- ✅ Audit logs track all actions
- ✅ Login/logout works correctly
- ✅ CSRF protection (forms have csrf field)
- ✅ Math captcha on registration

### Things to Test:
1. **Security**: Try accessing admin pages without login
2. **Validation**: Submit forms with invalid data
3. **Duplicate Prevention**: Record same attendance twice
4. **Reports**: Export in different formats (CSV, Excel, PDF)
5. **Custom Fields**: Add custom registration fields
6. **Date Filtering**: Use date ranges in reports

## 🐛 Common Issues & Solutions

### Issue: "Database connection error"
**Solution**: Check WAMP MySQL is running, verify credentials in `config/app.php`

### Issue: "Redirect loop"
**Solution**: Clear browser cache and cookies

### Issue: "Cannot record attendance"
**Solution**: Make sure you're logged in as organizer, not admin

### Issue: "QR token not found"
**Solution**: Copy the exact token, check for extra spaces

### Issue: "Excel export downloads empty file"
**Solution**: PhpSpreadsheet not installed (CSV export should work)

## ✅ After Testing

Once testing is complete and everything works:

1. **Add all files to git**:
   ```bash
   git add .
   ```

2. **Commit changes**:
   ```bash
   git commit -m "Initial commit - ISSP Attendance System"
   ```

3. **Push to GitHub**:
   ```bash
   git push -u origin main
   ```

4. **Prepare for Hostinger deployment**:
   - Update `config/app.php` with production database credentials
   - Enable SSL/HTTPS
   - Update base URLs if needed
   - Consider enabling email notifications

## 📝 Test Results Template

Use this to document your testing:

```
Date: ___________
Tester: ___________

[ ] Admin account creation
[ ] Admin login/logout
[ ] Event creation
[ ] Event editing
[ ] User registration
[ ] QR code generation
[ ] Organizer account creation
[ ] Organizer login
[ ] Attendance recording
[ ] Duplicate prevention
[ ] CSV export
[ ] Excel export
[ ] PDF export
[ ] Audit logs
[ ] Custom fields

Notes:
_________________________________
_________________________________
_________________________________

Issues Found:
_________________________________
_________________________________
_________________________________
```

## 🎯 Next Steps

1. Complete full testing using checklist
2. Document any bugs or issues
3. Test all export formats
4. Test with multiple events and users
5. Review security (try unauthorized access)
6. Once satisfied, push to GitHub
7. Deploy to Hostinger staging environment
8. Production deployment
