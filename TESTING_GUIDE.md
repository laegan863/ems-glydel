# Testing Guide - Automatic Proctor Availability

## Prerequisites
1. Ensure you have:
   - At least 2 proctors in the database
   - At least 1 room
   - At least 1 active exam (academic year)
   - At least 2 subjects for a course
   - At least 1 section

## Test Case 1: Basic Proctor Availability

### Steps:
1. Navigate to Schedules → Select Course → Select Year → Select Section
2. Click "Add Schedule" button
3. Fill in:
   - Academic Year: Select any pending exam
   - Exam Date: Select today or future date
   - Subject: Select any subject
   - Room: Select any room
   - Duration: 1 hour, 0 minutes
4. **Observe**: Available time slots should appear
5. Select the first available time slot
6. **Observe**: 
   - Proctor list should update
   - All proctors should be enabled (available)
   - Message should show: "X proctor(s) available for this time slot"

### Expected Result:
✅ All proctors are available and can be selected

---

## Test Case 2: Proctor Conflict Detection

### Setup:
First create a schedule with:
- Date: Tomorrow
- Time: 9:00 AM - 10:00 AM
- Room: Room 101
- Proctor: Prof. John Smith

### Steps:
1. Click "Add Schedule" again
2. Fill in:
   - Academic Year: Same as before
   - Exam Date: Tomorrow (same date as first schedule)
   - Subject: Different subject
   - Room: Room 102 (different room)
   - Duration: 1 hour, 30 minutes
3. Select time slot: **9:00 AM** (overlaps with Prof. Smith's schedule)
4. **Observe**: 
   - Prof. John Smith should show as "Unavailable" with red badge
   - Other proctors should be available
   - Cannot select Prof. John Smith

### Expected Result:
✅ Prof. John Smith is disabled and marked unavailable
✅ Other proctors remain available
✅ Counter shows reduced number of available proctors

---

## Test Case 3: Time Slot Generation After Conflict

### Setup:
Schedule exists from 7:00 AM - 9:00 AM in Room 101

### Steps:
1. Click "Add Schedule"
2. Fill in:
   - Academic Year: Select any
   - Exam Date: Same date as existing schedule
   - Subject: Any subject
   - Room: **Room 101** (same room)
   - Duration: 1 hour, 0 minutes
3. **Observe**: Available time slots should start from 9:00 AM (not 7:00 AM)

### Expected Result:
✅ Time slots before 9:00 AM are not shown
✅ First available slot is 9:00 AM - 10:00 AM
✅ System automatically skips the occupied period

---

## Test Case 4: Changing Time Updates Proctors

### Steps:
1. Click "Add Schedule"
2. Set up form until you reach time selection
3. Select first time slot (e.g., 7:00 AM)
4. **Observe**: Proctor list updates
5. Change time slot to a different time (e.g., 10:00 AM)
6. **Observe**: Proctor list updates again based on new time

### Expected Result:
✅ Proctor availability changes when time slot changes
✅ Proctors busy at 7:00 AM but free at 10:00 AM become available
✅ System dynamically updates based on selection

---

## Test Case 5: Form Validation

### Steps:
1. Click "Add Schedule"
2. Fill form but don't select a proctor
3. Try to submit
4. **Observe**: Alert shows "Please select an available proctor"

### Expected Result:
✅ Form won't submit without proctor selection
✅ Clear error message shown

---

## Test Case 6: No Available Proctors

### Setup:
Schedule multiple exams at the same time using all available proctors

### Steps:
1. Try to create another schedule at the same time
2. **Observe**: 
   - All proctors marked as "Unavailable"
   - Message shows: "No proctors available for this time slot"

### Expected Result:
✅ Clear message that no proctors are available
✅ User is guided to select different time

---

## Test Case 7: Multiple Overlapping Schedules

### Setup:
- Schedule 1: 8:00 AM - 10:00 AM, Proctor A
- Schedule 2: 9:00 AM - 11:00 AM, Proctor B

### Steps:
1. Create new schedule for 9:30 AM - 10:30 AM
2. **Observe**: Both Proctor A and B should be unavailable

### Expected Result:
✅ All proctors with overlapping schedules are marked unavailable
✅ Only proctors free from 9:30 AM - 10:30 AM are available

---

## Test Case 8: Same Day, Different Time

### Setup:
Schedule exists: Tomorrow, 8:00 AM - 9:00 AM, Proctor John

### Steps:
1. Create schedule for tomorrow at 2:00 PM - 3:00 PM
2. **Observe**: Proctor John should be available (different time)

### Expected Result:
✅ Proctor is available for non-overlapping times on same day
✅ System correctly identifies time gaps

---

## Console Debugging

Open browser console (F12) to see debug information:
- Check for AJAX request logs
- Verify response data structure
- Monitor for any JavaScript errors

### Look for:
```javascript
// When selecting time
Proctor availability: {proctors: Array(5)}

// Each proctor object
{id: 1, name: "John Smith", available: true}
{id: 2, name: "Jane Doe", available: false}
```

---

## Common Issues & Solutions

### Issue: Proctors not updating when time changes
**Solution**: Check browser console for errors, ensure route is accessible

### Issue: All proctors always available
**Solution**: Verify schedules exist in database for testing

### Issue: JavaScript errors
**Solution**: Clear browser cache, check for jQuery conflicts

### Issue: Route not found (404)
**Solution**: Run `php artisan route:clear` and verify route exists

---

## Database Verification

Check the schedules table:
```sql
SELECT 
    s.id,
    s.exam_date,
    s.start_time,
    s.end_time,
    p.proctor_name,
    r.room_number,
    sub.subject_code
FROM schedules s
JOIN proctors p ON s.proctor_id = p.id
JOIN rooms r ON s.room_id = r.id
JOIN subjects sub ON s.subject_id = sub.id
ORDER BY s.exam_date, s.start_time;
```

This helps verify overlapping schedules and conflicts.
