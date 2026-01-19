# Route Troubleshooting - Available Proctors

## ✅ Route is Confirmed to Exist

The route `admin.schedules.available-proctors` has been verified and is registered correctly:

```
POST /admin/schedules/available-proctors
Name: admin.schedules.available-proctors
Controller: Admin\ScheduleController@getAvailableProctors
```

## 🔧 Steps Completed

1. ✅ Route added to `routes/web.php`
2. ✅ Controller method `getAvailableProctors()` created
3. ✅ Route cache cleared with `php artisan route:clear`
4. ✅ All caches cleared with `php artisan optimize:clear`
5. ✅ Route verified with `php artisan route:list`

## 🌐 To Fix "Undefined Route" Error

### Step 1: Hard Refresh Browser
Press `Ctrl + Shift + R` (or `Cmd + Shift + R` on Mac) to clear browser cache

### Step 2: Clear Browser Cache Manually
1. Open Developer Tools (F12)
2. Right-click the refresh button
3. Select "Empty Cache and Hard Reload"

### Step 3: Verify in Browser Console
1. Open the page with the Add Schedule modal
2. Press F12 to open Developer Tools
3. Go to the Console tab
4. Type this command:
```javascript
console.log("{{ route('admin.schedules.available-proctors') }}");
```
Expected output: `http://localhost/admin/schedules/available-proctors`

### Step 4: Test the Route Manually
Open a new browser tab and test in console:
```javascript
fetch('/admin/schedules/available-proctors', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
        exam_date: '2025-10-13',
        start_time: '09:00',
        duration_hours: 1,
        duration_minutes: 30
    })
})
.then(r => r.json())
.then(data => console.log(data))
.catch(e => console.error(e));
```

## 🐛 If Still Getting Error

### Check 1: Verify Server is Running
Make sure your XAMPP Apache and MySQL are running:
- Open XAMPP Control Panel
- Check if Apache is running (green)
- Check if MySQL is running (green)

### Check 2: Check Laravel Logs
Open: `c:\xampp\htdocs\scheduling-system\storage\logs\laravel.log`
Look for recent errors

### Check 3: Verify .env File
Open: `c:\xampp\htdocs\scheduling-system\.env`
Check:
```
APP_URL=http://localhost
APP_ENV=local
APP_DEBUG=true
```

### Check 4: Restart PHP Server
If using `php artisan serve`:
1. Stop the server (Ctrl + C)
2. Restart with: `php artisan serve`

If using XAMPP:
1. Stop Apache
2. Start Apache again

## 📝 Quick Test

After clearing caches, try this minimal test:

1. Go to the schedules page
2. Click "Add Schedule"
3. Open Browser Console (F12)
4. You should NOT see any 404 errors
5. Select Academic Year, Date, Subject, Room, and Duration
6. Watch the console - you should see:
   ```
   Checking inputs: {roomId: "1", examDate: "2025-10-13", ...}
   Received response: {available_times: [...]}
   ```

## 🎯 Expected Behavior After Fix

When you:
1. Select a time slot from the dropdown
2. The JavaScript function `updateAvailableProctors()` fires
3. You should see in console:
   ```
   Proctor availability: {proctors: Array(X)}
   ```
4. Proctor list updates with availability status

## ⚠️ Common Issues

### Issue: Route still not found after cache clear
**Solution:** 
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Issue: 419 CSRF Token Mismatch
**Solution:** Make sure you have this in your layout:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```

### Issue: 500 Internal Server Error
**Solution:** Check `storage/logs/laravel.log` for details

### Issue: Method Not Allowed
**Solution:** Verify you're using POST method in AJAX call

## ✨ Final Verification Command

Run this to confirm everything is set up:

```bash
php artisan route:list --name=admin.schedules.available-proctors
```

Expected output:
```
POST  admin/schedules/available-proctors  admin.schedules.available-proctors › Admin\ScheduleController@getAvailableProctors
```

## 📞 If Nothing Works

1. Check if the file was saved: `app\Http\Controllers\Admin\ScheduleController.php`
2. Check if the route file was saved: `routes\web.php`
3. Restart your IDE (VS Code)
4. Restart XAMPP
5. Clear browser cookies and cache completely
6. Try in Incognito/Private browsing mode

---

**Note:** All caches have been cleared and the route is confirmed to exist. The most likely cause is browser cache. Please do a hard refresh (Ctrl + Shift + R).
