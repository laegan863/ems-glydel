# Schedule System - Automatic Proctor Availability Implementation

## Summary of Changes

This implementation adds automatic proctor availability filtering based on the selected exam date, time, and duration.

## How It Works

### 1. **User Workflow**
When creating a new schedule, users follow these steps:

1. Select **Academic Year** (from pending exams)
2. Select **Exam Date** (must be today or later)
3. Select **Subject** (only subjects not already scheduled for that exam)
4. Select **Room**
5. Set **Exam Duration** (hours and minutes)
6. System automatically generates **Available Start Times**
7. Select a **Start Time**
8. System automatically shows **Available Proctors** for that time slot

### 2. **Available Time Generation**
- Operating hours: 7:00 AM to 5:00 PM
- When a room is already occupied (e.g., 7:00 AM - 9:00 AM), the system automatically suggests the next available time (9:00 AM onwards)
- Time slots are generated in 30-minute intervals
- Example: If an exam is scheduled from 7:00-9:00 AM and you select 1h 30min duration:
  - System will show: 9:00 AM - 10:30 AM, 9:30 AM - 11:00 AM, etc.

### 3. **Automatic Proctor Availability**
- When a time slot is selected, the system checks the `schedules` table
- Proctors who are already assigned during that time period are marked as "Unavailable"
- Only available proctors can be selected
- A counter shows how many proctors are available (e.g., "3 proctor(s) available for this time slot")

### 4. **Conflict Prevention**
The system checks for conflicts in:
- **Room availability**: Same room can't be used at overlapping times
- **Proctor availability**: Same proctor can't be assigned to multiple exams at the same time
- **Time validation**: All times must be within 7:00 AM - 5:00 PM

## Files Modified

### 1. Controller: `app/Http/Controllers/Admin/ScheduleController.php`
**New Method Added:**
```php
public function getAvailableProctors(Request $request)
```
- Receives: exam_date, start_time, duration_hours, duration_minutes
- Returns: List of all proctors with availability status
- Queries the schedules table to find busy proctors during the specified time

### 2. Routes: `routes/web.php`
**New Route Added:**
```php
Route::post('schedules/available-proctors', 'getAvailableProctors')
    ->name('admin.schedules.available-proctors');
```

### 3. View: `resources/views/admin/files/schedules/view.blade.php`
**Changes Made:**

#### HTML Changes:
- Modified time select to trigger proctor update: `onchange="updateAvailableProctors()"`
- Added visual feedback with badges showing "Unavailable" status
- Added proctor message to show availability count

#### JavaScript Changes:
- **New Function**: `updateAvailableProctors()`
  - Calls the API to get proctor availability
  - Disables unavailable proctors
  - Shows visual indicators (badges)
  - Displays availability count

- **Enhanced**: `updateAvailableTimes()`
  - Automatically triggers proctor check after loading times
  - Resets proctor selection when no times are available

- **Enhanced**: Form validation
  - Checks if a proctor is selected
  - Prevents submission if selected proctor is disabled
  - Validates time slot availability before final submit

## Database Queries

The system uses the `schedules` table to check conflicts:

```sql
SELECT * FROM schedules 
WHERE exam_date = ? 
AND (
    start_time BETWEEN ? AND ? 
    OR end_time BETWEEN ? AND ?
    OR (start_time <= ? AND end_time >= ?)
)
```

This query finds all schedules that overlap with the selected time period.

## User Experience Improvements

1. **Real-time Feedback**: Users immediately see which proctors are available
2. **Visual Indicators**: Badges clearly mark unavailable proctors
3. **Automatic Updates**: Changing time slots automatically updates proctor list
4. **Prevention**: Cannot select unavailable proctors
5. **Clear Messaging**: Status messages explain what's happening at each step

## Example Scenario

**Existing Schedule:**
- Date: Oct 12, 2025
- Time: 7:00 AM - 9:00 AM
- Room: Room 101
- Proctor: Prof. John Smith

**New Schedule Being Created:**
- Date: Oct 12, 2025
- Room: Room 101
- Duration: 1h 30min

**System Behavior:**
1. Available times shown: 9:00 AM, 9:30 AM, 10:00 AM, etc. (7:00 AM is excluded)
2. User selects: 9:00 AM (end time: 10:30 AM)
3. System checks proctors during 9:00 AM - 10:30 AM
4. Prof. John Smith is available (his previous schedule ends at 9:00 AM)
5. If there was another schedule from 9:00-11:00 AM with Prof. Jane Doe, she would show as "Unavailable"

## Technical Notes

- Uses AJAX for real-time updates without page reload
- All times are stored as DateTime in the database
- Time comparisons use Carbon library for accuracy
- Form validation happens both client-side and server-side
- Schedule conflicts are checked before saving to database
