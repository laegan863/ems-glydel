# Quick Reference - Automatic Proctor Availability Feature

## 🎯 What It Does
Automatically shows which proctors are available based on:
- Selected exam date
- Selected time slot
- Exam duration

## 📋 User Steps

### Creating a Schedule
1. **Select** Academic Year
2. **Select** Exam Date
3. **Select** Subject
4. **Select** Room
5. **Set** Duration (hours + minutes)
6. ✨ **System generates** available time slots
7. **Select** a time slot
8. ✨ **System shows** available proctors
9. **Select** an available proctor
10. **Submit** the form

## 🔍 What Happens Behind the Scenes

### When You Select Room + Duration:
```javascript
updateAvailableTimes()
↓
Checks room availability in database
↓
Shows time slots avoiding conflicts
↓
Automatically updates proctors for first slot
```

### When You Select a Time Slot:
```javascript
updateAvailableProctors()
↓
Checks which proctors are busy at that time
↓
Disables busy proctors
↓
Shows availability count
```

## 🎨 Visual Indicators

| Indicator | Meaning |
|-----------|---------|
| ⚪ Regular radio button | Proctor is available - can select |
| 🔴 Disabled radio button | Proctor is busy - cannot select |
| 🔴 Red "Unavailable" badge | Proctor has conflicting schedule |
| ✅ Green message | Shows count of available proctors |
| ❌ Red message | No proctors available |

## ⏰ Time Calculation Example

**Scenario:**
- Existing schedule: 7:00 AM - 9:00 AM
- New exam duration: 1 hour 30 minutes

**Available start times:**
- ✅ 9:00 AM (ends 10:30 AM) - After existing schedule
- ✅ 9:30 AM (ends 11:00 AM)
- ✅ 10:00 AM (ends 11:30 AM)
- ❌ 7:00 AM - Conflicts with existing schedule
- ❌ 8:00 AM - Would end at 9:30 AM (overlaps)

## 🚫 Conflict Detection

### Room Conflicts
Same room cannot be used at overlapping times.

**Example:**
```
Room 101:
Existing: 8:00 AM ─── 10:00 AM
New:          9:00 AM ─── 11:00 AM ❌ CONFLICT
New:                      10:00 AM ─── 12:00 PM ✅ OK
```

### Proctor Conflicts
Same proctor cannot supervise multiple exams at the same time.

**Example:**
```
Prof. Smith:
Schedule 1: 9:00 AM ─── 11:00 AM
New:            10:00 AM ─── 12:00 PM ❌ Unavailable
New:                        11:00 AM ─── 1:00 PM ✅ Available
```

## 📊 Data Sources

All availability checks query the `schedules` table:

| Field | Description |
|-------|-------------|
| `exam_date` | Date of the exam |
| `start_time` | When exam starts (DateTime) |
| `end_time` | When exam ends (DateTime) |
| `room_id` | Which room is used |
| `proctor_id` | Which proctor supervises |

## 🔗 API Endpoints

### Get Available Times
```
POST /admin/schedules/available-times
Body: {room_id, exam_date, duration_hours, duration_minutes}
Returns: {available_times: [{value, label, end_time}]}
```

### Get Available Proctors
```
POST /admin/schedules/available-proctors
Body: {exam_date, start_time, duration_hours, duration_minutes}
Returns: {proctors: [{id, name, available}]}
```

### Verify Time Slot
```
POST /admin/schedules/verify-time
Body: {room_id, exam_date, start_time, duration_hours, duration_minutes}
Returns: {available: true/false, message: "..."}
```

## ⚙️ Configuration

### Operating Hours
- **Start:** 7:00 AM
- **End:** 5:00 PM
- **Interval:** 30 minutes

### Duration Limits
- **Hours:** 0-4
- **Minutes:** 0-59
- **Total:** Must be greater than 0

## 🐛 Troubleshooting

### Issue: Proctors not updating
✅ **Solution:** Check browser console for errors, refresh page

### Issue: All times unavailable
✅ **Solution:** Check if room is already fully booked, try different date

### Issue: Cannot submit form
✅ **Solution:** Ensure time slot and available proctor are selected

### Issue: "No proctors available"
✅ **Solution:** Choose different time slot or date

## 📱 Browser Compatibility

Tested and working on:
- ✅ Chrome/Edge (v90+)
- ✅ Firefox (v88+)
- ✅ Safari (v14+)

## 💾 Database Considerations

### Performance
- Indexes on: `exam_date`, `room_id`, `proctor_id`
- Queries use date range filtering
- AJAX requests are debounced

### Data Integrity
- Server-side validation before saving
- Client-side validation for UX
- Final availability check on submit

## 🔒 Security

- CSRF token on all AJAX requests
- Server-side authorization checks
- Input validation and sanitization
- Prepared statements prevent SQL injection

## 📞 Support

If you encounter issues:
1. Check browser console (F12)
2. Verify database has test data
3. Check Laravel logs in `storage/logs/`
4. Clear browser cache
5. Run `php artisan route:clear`

## 💡 Tips

- **Tip 1:** Create schedules in chronological order for easier management
- **Tip 2:** Use shorter durations for more time slot options
- **Tip 3:** Check proctor count before selecting time
- **Tip 4:** Save frequently used time slots for reference
- **Tip 5:** Plan schedules in advance to avoid conflicts

## 🎓 Best Practices

1. **Review existing schedules** before creating new ones
2. **Check proctor availability** message before selecting
3. **Use realistic exam durations** (1-3 hours typical)
4. **Avoid last-minute scheduling** to prevent conflicts
5. **Verify room capacity** matches section size
