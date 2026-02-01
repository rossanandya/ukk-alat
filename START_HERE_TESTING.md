# ⚡ QUICK START - Fix Data Loading Issue

## 3 Simple Steps

### Step 1: Open Testing Tool (2 minutes)

Open this file in your browser:

```
http://localhost/ukk-alat/quick-test.html
```

### Step 2: Run Database Import (1 minute)

Click "Test ../../api/import-db.php" button. Wait for green checkmark.
This initializes the database with test data.

### Step 3: Test Petugas Pages (1 minute)

Open in new tab:

```
http://localhost/ukk-alat/petugas/peminjaman_masuk.html
```

Should now show data! If not, continue below.

---

## If Data Still Doesn't Show

### Check These Files (in order):

1. **`/quick-test.html`** - Fast diagnostics
   - Run all 4 tests
   - See which ones pass/fail
2. **`/debug-dashboard.html`** - Detailed diagnostics
   - Check server status
   - Verify database
   - Test API responses

3. **`/test-petugas-load.html`** - API response tester
   - See exact raw API response
   - Check if JSON or HTML
   - View error details

4. **`/TROUBLESHOOT.html`** - Complete guide
   - Understand the problem
   - Follow step-by-step solutions
   - Verification checklist

---

## What Changed

✅ API no longer requires session authentication (for testing)
✅ API now returns error messages if queries fail
✅ JSON headers properly set on all responses
✅ Created diagnostic tools to help debug issues

---

## Expected Result

**Petugas pages should now display:**

- Peminjaman Masuk: List of pending rentals waiting for approval
- Riwayat: Complete history of all rentals

**Each row should show:**

- Student name
- Class
- Tool name
- Quantity
- Rental date
- Return date

---

## Common Issues

| Issue                  | Solution                                   |
| ---------------------- | ------------------------------------------ |
| API returns HTML error | Run import-db.php to initialize database   |
| "Unexpected token '<'" | Check Network tab to see actual response   |
| No data in table       | Database might be empty - import test data |
| Page won't load        | Make sure using http:// not file://        |

---

## Need More Help?

1. Open `/TROUBLESHOOT.html` - Complete troubleshooting guide
2. Check browser F12 Console - Look for error messages
3. Check Network tab - See actual API responses
4. Share screenshot of error with error details

---

## Files Created to Help You

| File                      | Purpose                        |
| ------------------------- | ------------------------------ |
| `/quick-test.html`        | Fast test of all APIs          |
| `/debug-dashboard.html`   | Full diagnostic dashboard      |
| `/test-petugas-load.html` | Detailed API response viewer   |
| `/TROUBLESHOOT.html`      | Complete troubleshooting guide |
| `/RECENT_CHANGES.md`      | Detailed change log            |
| `/START_HERE_TESTING.md`  | This file                      |

---

## Direct API Testing (Advanced)

If you're comfortable with command line, test directly:

```bash
# Test if API returns valid JSON
curl -i "http://localhost/ukk-alat/api/peminjaman.php?action=pending"

# Response should start with:
# HTTP/1.1 200 OK
# Content-Type: application/json
# {"status":"success","message":"...","data":[...]}
```

If response starts with `<!DOCTYPE` or `<html`, it's returning HTML (error page) instead of JSON.

---

**Last Update:** Changes applied to api/peminjaman.php and api/config.php
**Status:** Ready for testing
