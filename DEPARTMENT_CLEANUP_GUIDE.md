# Department Cleanup Commands Documentation

## Overview

Three Laravel Artisan commands have been created to safely manage and clean up departments in the database:

1. **`departments:extra-report`** - Read-only report of extra departments with usage counts
2. **`departments:import-local --sync`** - Enhanced import with detailed usage reporting
3. **`departments:cleanup-extra`** - Safe cleanup of extra departments with confirmation (interactive)

---

## Command 1: Report-Only Analysis

### Command

```bash
php artisan departments:extra-report
```

### What It Does

1. **Reads** valid department codes from `database/data/departments.csv`
2. **Finds** extra departments in database not in CSV
3. **Shows** detailed usage counts for each extra department:
    - Users
    - Courses (direct and owner)
    - Rooms
    - Groups
    - Level student counts
    - Course registration counts
    - Schedules (via courses, groups, rooms)
    - Exam schedules (via courses, groups)
4. **Marks** each department as safe to delete or not
5. **Does NOT modify** any data

### Output Example

```
╔════════════════════════════════════════════════════════════════════════════════╗
║ EXTRA DEPARTMENTS REPORT (READ-ONLY)                                           ║
╚════════════════════════════════════════════════════════════════════════════════╝

Found 5 extra department(s) not in CSV:

✗ [ID: 6] [CS] Computer Science
  Safe to delete: NO
  Usage breakdown:
    • users: 0
    • courses: 5
    • rooms: 0
    • groups: 3
    • level_student_counts: 0
    • course_registration_counts: 0
    • schedules: 4
    • exam_schedules: 3
  Total usage: 15

✓ [ID: 7] [AI] Artificial Intelligence
  Safe to delete: NO
  Usage breakdown:
    • users: 0
    • courses: 1
    • rooms: 0
    • groups: 1
    • level_student_counts: 0
    • course_registration_counts: 0
    • schedules: 0
    • exam_schedules: 1
  Total usage: 3

╔════════════════════════════════════════════════════════════════════════════════╗
║ SUMMARY                                                                        ║
╚════════════════════════════════════════════════════════════════════════════════╝

Departments safe to delete: 0
Departments in use (cannot delete): 5

This is a read-only report. No data has been modified.
```

### Key Features

- ✓ **Read-only** - No modifications to database
- ✓ **Complete breakdown** - Shows all 8 usage categories
- ✓ **Safe to delete flag** - Easy to identify deletable departments
- ✓ **No side effects** - Safe to run anytime

---

## Command 2: Enhanced Import with Usage Report

### Command

```bash
php artisan departments:import-local --sync
```

### What It Does

1. **Reads** valid department codes from `database/data/departments.csv`
2. **Imports/Updates** departments in the database
3. **Detects** extra departments not in the CSV
4. **Reports** detailed usage for blocked departments including:
    - Users referencing the department
    - Courses (as department or owner_department)
    - Rooms
    - Groups
    - Level student counts
    - Course registration counts
    - Schedules (via courses, groups, rooms)
    - Exam schedules (via courses, groups)

### Output Example

```
Source file: database/data/departments.csv
Processed department codes:
 - MATH
 - PHY
 - CHEM
 - GEO
 - BOT
 - ZOOL
 - BIOCHEM
 - PETMIN
 - ASTRO
 - BIOT

Created departments: 0
Updated departments: 10

Final departments list:
 - [ASTRO] Space and Astronomy | قسم الفضاء والفلك
 - [BIOCHEM] Biochemistry | قسم الكيمياء الحيوية
 - [BIOT] Biotechnology | قسم البيوتقنية
 - [BOT] Botany | قسم النبات
 - [CHEM] Chemistry | قسم الكيمياء
 - [GEO] Geology | قسم الجيولوجيا
 - [MATH] Mathematics | قسم الرياضيات
 - [PHY] Physics | قسم الفيزياء
 - [PETMIN] Petroleum and Mining | قسم البترول والتعدين
 - [ZOOL] Zoology | قسم علم الحيوان
 - [AI] Artificial Intelligence | برنامج الذكاء الاصطناعي [BLOCKED_EXTRA] [MIGHT_BE_PROGRAM]
 - [CS] Computer Science | برنامج علوم الحاسب [BLOCKED_EXTRA] [MIGHT_BE_PROGRAM]
 ...

╔════════════════════════════════════════════════════════════════════════════════╗
║ BLOCKED EXTRA DEPARTMENTS - DETAILED USAGE REPORT                              ║
╚════════════════════════════════════════════════════════════════════════════════╝

[AI] Artificial Intelligence
  Description: برنامج الذكاء الاصطناعي [MIGHT_BE_PROGRAM]
  Usage: courses: 1, groups: 1, exam_schedules: 1
  Details:
    • courses: 1
    • groups: 1
    • exam_schedules: 1

[CS] Computer Science
  Description: برنامج علوم الحاسب [MIGHT_BE_PROGRAM]
  Usage: courses: 5, groups: 3, schedules: 4, exam_schedules: 3
  Details:
    • courses: 5
    • groups: 3
    • schedules: 4
    • exam_schedules: 3

⚠️  To safely remove these departments, use:
   php artisan departments:cleanup-extra
```

---

## Command 3: Safe Cleanup of Extra Departments

### Command

```bash
php artisan departments:cleanup-extra
```

### Options

- `--path=database/data` - Path to CSV file (default: `database/data`)
- `--force` - Skip all confirmation prompts

### What It Does

1. **Reads** valid department codes from `database/data/departments.csv`
2. **Detects** extra departments not in CSV
3. **Categorizes** departments into three groups:
    - **Departments that look like programs** (e.g., "Artificial Intelligence", "Computer Science")
    - **Departments currently in use** (has references in users, courses, etc.)
    - **Departments safe to delete** (not in use)
4. **Shows detailed usage** for each department
5. **Asks for confirmation** before any action
6. **Moves program-like departments** to the programs table
7. **Deletes** only unused departments

### Interactive Workflow

```
╔════════════════════════════════════════════════════════════════════════════════╗
║ DEPARTMENT CLEANUP ANALYSIS                                                    ║
╚════════════════════════════════════════════════════════════════════════════════╝

Found 5 extra departments not in CSV:
  • 3 might be programs/specializations
  • 1 currently in use
  • 1 safe to delete

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
DEPARTMENTS THAT LOOK LIKE PROGRAMS/SPECIALIZATIONS
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

[AI] Artificial Intelligence
  Usage: courses: 1, groups: 1, exam_schedules: 1
  Details:
    • courses: 1
    • groups: 1
    • exam_schedules: 1

 Move this to programs table? (associated records stay in departments references) (yes/no) [no]:
```

### Key Features

- **Program Detection**: Automatically identifies department names that look like programs/specializations
- **Safety First**: Always shows usage counts before asking for confirmation
- **No Data Loss**: Moving to programs table doesn't delete associations
- **Selective Deletion**: Only deletes unused departments
- **Manual Review**: Warns when departments are in use and cannot be deleted

---

## Usage Scenarios

### Scenario 1: Report Only (Read-Only, No Changes)

```bash
php artisan departments:extra-report
```

This shows a detailed read-only report of all extra departments with usage breakdown. Safe to run anytime, no data is modified.

### Scenario 2: Check Current State During Import

```bash
php artisan departments:import-local --sync
```

This shows you what's in the database and what's extra without making changes.

### Scenario 3: Clean Up Extra Departments (Interactive)

```bash
php artisan departments:cleanup-extra
```

Review each department and answer prompts to decide what to do.

### Scenario 3: Clean Up Extra Departments (Automated)

```bash
php artisan departments:cleanup-extra --force
```

Automatically move program-like departments and delete unused ones (no prompts).

---

## Important Notes

1. **Program-Like Departments**: These departments will be moved to the `programs` table, not deleted
    - Examples: "Artificial Intelligence", "Computer Science", "Cyber Security", "Information Systems", "Bioinformatics"

2. **In-Use Departments**: Departments with active references cannot be deleted
    - The command shows usage counts and warns you
    - Manually reassign data before deletion

3. **No Database Reset**: These commands:
    - ❌ Do NOT run `migrate:fresh`
    - ❌ Do NOT reset the database
    - ✅ Only modify the departments table

4. **Safe Operations**: All operations require confirmation unless `--force` is used

5. **Relationship Tracking**: Usage is tracked through:
    - Direct references (users, courses, rooms, groups)
    - Indirect references (schedules and exam_schedules via courses/groups/rooms)

---

## Table Reference

| Table                      | Columns Checked                    | Notes                                         |
| -------------------------- | ---------------------------------- | --------------------------------------------- |
| users                      | department_id                      | Direct user assignments                       |
| courses                    | department_id, owner_department_id | Owned and associated courses                  |
| rooms                      | department_id                      | Department rooms                              |
| groups                     | department_id                      | Department groups/sections                    |
| schedules                  | N/A                                | Tracked via course, group, room relationships |
| exam_schedules             | N/A                                | Tracked via course and group relationships    |
| level_student_counts       | department_id                      | Student count statistics                      |
| course_registration_counts | department_id                      | Registration statistics                       |

---

## Example Workflow

```bash
# Step 1: Check current state
php artisan departments:import-local --sync

# Step 2: Review output - see which departments are blocked
# Output shows Computer Science has 5 courses, needs attention

# Step 3: Run cleanup
php artisan departments:cleanup-extra

# Step 4: For each department, decide:
# - Move to programs? (for AI, CS, Cyber Security, etc.)
# - Confirm deletion? (for unused departments)

# Step 5: Review summary and confirm final actions
```
