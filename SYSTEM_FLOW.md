# System Flow Diagram - Automatic Proctor Availability

## Flow Chart

```
┌─────────────────────────────────────────────────────────────┐
│                    USER OPENS ADD SCHEDULE MODAL            │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 1: Select Academic Year, Exam Date, Subject          │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 2: Select Room & Set Duration (hours + minutes)      │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼ (Triggers updateAvailableTimes())
                           │
    ┌──────────────────────▼─────────────────────┐
    │  Query Schedules Table for Room Conflicts  │
    │  WHERE room_id = ? AND exam_date = ?       │
    └──────────────────────┬─────────────────────┘
                           │
                           ▼
    ┌──────────────────────────────────────────────────┐
    │  Generate Time Slots (7 AM - 5 PM)               │
    │  • Skip occupied periods                         │
    │  • Consider exam duration                        │
    │  • Show in 30-minute intervals                   │
    └──────────────────────┬─────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  DISPLAY: Available Time Slots Dropdown                     │
│  Example: 9:00 AM - 10:30 AM, 9:30 AM - 11:00 AM, ...      │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 3: User Selects a Time Slot                          │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼ (Triggers updateAvailableProctors())
                           │
    ┌──────────────────────▼──────────────────────────┐
    │  Query Schedules Table for Proctor Conflicts    │
    │  WHERE exam_date = ?                             │
    │  AND time overlaps with selected slot            │
    └──────────────────────┬──────────────────────────┘
                           │
                           ▼
    ┌──────────────────────────────────────────────────┐
    │  Get List of ALL Proctors                        │
    │  Mark Busy Proctors as Unavailable               │
    └──────────────────────┬─────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  UPDATE UI:                                                 │
│  ✓ Available Proctors: Enabled radio buttons               │
│  ✗ Busy Proctors: Disabled + "Unavailable" badge           │
│  ℹ Message: "X proctor(s) available for this time slot"    │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 4: User Selects an Available Proctor                 │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 5: User Submits Form                                 │
└──────────────────────────┬──────────────────────────────────┘
                           │
                           ▼ (Form Validation)
                           │
    ┌──────────────────────▼───────────────────────┐
    │  CLIENT-SIDE VALIDATION                      │
    │  • Is time slot selected?                    │
    │  • Is duration set?                          │
    │  • Is proctor selected?                      │
    │  • Is selected proctor available (enabled)?  │
    └──────────────────────┬───────────────────────┘
                           │
                           ▼ (If validation passes)
                           │
    ┌──────────────────────▼───────────────────────┐
    │  AJAX: Verify Time Slot Still Available      │
    │  (Final check before database insert)        │
    └──────────────────────┬───────────────────────┘
                           │
                 ┌─────────┴─────────┐
                 │                   │
           ✓ Available         ✗ Conflict
                 │                   │
                 ▼                   ▼
    ┌────────────────────┐  ┌──────────────────┐
    │ Save to Database   │  │ Show Error       │
    │ Redirect with      │  │ Refresh Times    │
    │ Success Message    │  │ Try Again        │
    └────────────────────┘  └──────────────────┘
```

## Time Overlap Detection Logic

```
Scenario 1: New schedule starts during existing schedule
─────────────────────────────────────────────────────
Existing:  [==========]
New:            [==========]
Result: CONFLICT ✗

Scenario 2: New schedule ends during existing schedule
─────────────────────────────────────────────────────
Existing:       [==========]
New:       [==========]
Result: CONFLICT ✗

Scenario 3: New schedule completely contains existing
─────────────────────────────────────────────────────
Existing:    [======]
New:       [==========]
Result: CONFLICT ✗

Scenario 4: Existing schedule completely contains new
─────────────────────────────────────────────────────
Existing:  [==========]
New:         [====]
Result: CONFLICT ✗

Scenario 5: No overlap - Before
─────────────────────────────────────────────────────
Existing:            [==========]
New:       [====]
Result: NO CONFLICT ✓

Scenario 6: No overlap - After
─────────────────────────────────────────────────────
Existing:  [==========]
New:                    [====]
Result: NO CONFLICT ✓

Scenario 7: Exact boundary (end = start)
─────────────────────────────────────────────────────
Existing:  [==========]
New:                  [====]
Result: NO CONFLICT ✓ (9:00 AM end, 9:00 AM start is OK)
```

## Database Query for Conflict Detection

```sql
-- Check if time slot conflicts with existing schedules
SELECT * FROM schedules
WHERE exam_date = '2025-10-12'
AND proctor_id = 1
AND (
    -- New start time falls during existing schedule
    (start_time BETWEEN '2025-10-12 09:00:00' AND '2025-10-12 10:30:00')
    OR 
    -- New end time falls during existing schedule
    (end_time BETWEEN '2025-10-12 09:00:00' AND '2025-10-12 10:30:00')
    OR 
    -- Existing schedule is completely within new schedule
    (start_time <= '2025-10-12 09:00:00' AND end_time >= '2025-10-12 10:30:00')
);

-- If any rows returned: CONFLICT
-- If zero rows: AVAILABLE
```

## API Endpoints Flow

```
┌─────────────────────────────────────────────────────────┐
│ POST /admin/schedules/available-times                   │
├─────────────────────────────────────────────────────────┤
│ Request:                                                │
│   - room_id                                             │
│   - exam_date                                           │
│   - duration_hours                                      │
│   - duration_minutes                                    │
├─────────────────────────────────────────────────────────┤
│ Response:                                               │
│ {                                                       │
│   "available_times": [                                  │
│     {                                                   │
│       "value": "09:00",                                 │
│       "label": "09:00 AM",                              │
│       "end_time": "10:30 AM"                            │
│     },                                                  │
│     ...                                                 │
│   ]                                                     │
│ }                                                       │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│ POST /admin/schedules/available-proctors                │
├─────────────────────────────────────────────────────────┤
│ Request:                                                │
│   - exam_date                                           │
│   - start_time                                          │
│   - duration_hours                                      │
│   - duration_minutes                                    │
├─────────────────────────────────────────────────────────┤
│ Response:                                               │
│ {                                                       │
│   "proctors": [                                         │
│     {                                                   │
│       "id": 1,                                          │
│       "name": "Prof. John Smith",                       │
│       "available": true                                 │
│     },                                                  │
│     {                                                   │
│       "id": 2,                                          │
│       "name": "Prof. Jane Doe",                         │
│       "available": false                                │
│     }                                                   │
│   ]                                                     │
│ }                                                       │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│ POST /admin/schedules/verify-time                       │
├─────────────────────────────────────────────────────────┤
│ Request:                                                │
│   - room_id                                             │
│   - exam_date                                           │
│   - start_time                                          │
│   - duration_hours                                      │
│   - duration_minutes                                    │
├─────────────────────────────────────────────────────────┤
│ Response:                                               │
│ {                                                       │
│   "available": true,                                    │
│   "message": "Time slot is available"                   │
│ }                                                       │
└─────────────────────────────────────────────────────────┘
```

## Example Timeline

```
Time: 7:00 AM ─────────────────────────────────── 5:00 PM

Room 101 Schedule:
     [Exam 1: 7-9 AM]     [Exam 2: 1-3 PM]
     ████████             ████████

Proctor John Schedule:
     [Exam 1: 7-9 AM]  [Exam 3: 11-1 PM]  [Exam 2: 1-3 PM]
     ████████          ████████             ████████

Proctor Jane Schedule:
                       [Exam 3: 11-1 PM]
                       ████████

New Schedule Request:
- Room: 101
- Duration: 1h 30m
- Time: ?

Available Times for Room 101:
✓ 9:00 AM - 10:30 AM
✓ 9:30 AM - 11:00 AM
✓ 10:00 AM - 11:30 AM
✓ 10:30 AM - 12:00 PM
✓ 11:00 AM - 12:30 PM
✓ 11:30 AM - 1:00 PM
✗ 12:00 PM - 1:30 PM  (conflicts with Exam 2)
✗ 12:30 PM - 2:00 PM  (conflicts with Exam 2)
✓ 3:00 PM - 4:30 PM
✓ 3:30 PM - 5:00 PM

If user selects 9:00 AM - 10:30 AM:
- Proctor John: ✓ Available
- Proctor Jane: ✓ Available

If user selects 11:00 AM - 12:30 PM:
- Proctor John: ✗ Unavailable (has Exam 3: 11-1 PM)
- Proctor Jane: ✗ Unavailable (has Exam 3: 11-1 PM)

If user selects 3:00 PM - 4:30 PM:
- Proctor John: ✓ Available
- Proctor Jane: ✓ Available
```
