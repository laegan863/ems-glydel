# Debug Guide - Proctor Availability Error

## Steps to Debug

### 1. Check Browser Console
Open the page where you're getting the error, then:
1. Press **F12** to open Developer Tools
2. Go to the **Console** tab
3. Try selecting a time slot
4. Look for the error details - it should show:
   ```
   Error loading proctor availability: {
       status: ...,
       error: ...,
       response: ...,
       statusCode: ...
   }
   ```
5. **Copy the full error message and share it**

### 2. Check Laravel Logs
Open: `c:\xampp\htdocs\scheduling-system\storage\logs\laravel.log`

Look for the most recent error (scroll to bottom). It should show something like:
```
[2025-10-12 ...] local.ERROR: Error getting available proctors: ...
```

### 3. Test the Route Directly

Open **browser console** (F12) and paste this code:
```javascript
fetch('/admin/schedules/available-proctors', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Accept': 'application/json'
    },
    body: JSON.stringify({
        exam_date: '2025-10-13',
        start_time: '09:00',
        duration_hours: 2,
        duration_minutes: 30
    })
})
.then(response => {
    console.log('Status:', response.status);
    return response.json();
})
.then(data => {
    console.log('Response:', data);
})
.catch(error => {
    console.error('Error:', error);
});
```

### 4. Check if Route Exists

Run in PowerShell:
```powershell
cd c:\xampp\htdocs\scheduling-system
php artisan route:list --name=available-proctors
```

Expected output:
```
POST  admin/schedules/available-proctors  admin.schedules.available-proctors
```

### 5. Verify Database Connection

Check if you can access proctors:
```powershell
php artisan tinker
```

Then type:
```php
\App\Models\Proctor::count()
```

Should return a number > 0.

Type `exit` to quit tinker.

## Common Error Messages & Solutions

### Error: "Route [admin.schedules.available-proctors] not found"
**Solution:**
```bash
php artisan route:clear
php artisan route:cache
```
Then refresh browser with Ctrl+Shift+R

### Error: "CSRF token mismatch"
**Solution:** 
1. Check if you have in your layout file:
   ```html
   <meta name="csrf-token" content="{{ csrf_token() }}">
   ```
2. Refresh the page

### Error: "Call to undefined method"
**Solution:** Make sure `getAvailableProctors` method exists in ScheduleController

### Error: 500 Internal Server Error
**Solution:** Check `storage/logs/laravel.log` for the actual error

### Error: 404 Not Found
**Solution:** 
1. Clear route cache: `php artisan route:clear`
2. Verify route exists: `php artisan route:list --name=available-proctors`

## Quick Fix Checklist

- [ ] Route cache cleared (`php artisan route:clear`)
- [ ] Route exists (`php artisan route:list --name=available-proctors`)
- [ ] CSRF token meta tag exists in layout
- [ ] Browser cache cleared (Ctrl+Shift+R)
- [ ] Laravel logs checked (`storage/logs/laravel.log`)
- [ ] Browser console checked for detailed error
- [ ] Database has proctor records

## Need More Help?

Run this diagnostic command:
```bash
php artisan route:list --name=schedules | findstr "available"
```

It should show:
```
POST  admin/schedules/available-times
POST  admin/schedules/available-proctors
```

If you see both routes, the route setup is correct and the issue is elsewhere.

## Next Steps

Please provide:
1. The full error from browser console
2. The last few lines from `storage/logs/laravel.log`
3. The output of `php artisan route:list --name=available-proctors`

This will help identify the exact issue!
