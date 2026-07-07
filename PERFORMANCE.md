# Performance optimization

## Reducing Application + Booting time

Your timings showed **Application (~54%)** and **Booting (~46%)**. Use these steps to improve both.

### 1. Bootstrap (reduce Booting time)

Run these in **production** so Laravel doesn’t re-read config/routes/views on every request:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache   # Laravel 8+
```

After code/config changes, clear and rebuild:

```bash
php artisan config:clear && php artisan config:cache
php artisan route:clear && php artisan route:cache
```

Also ensure **OPcache** is enabled in PHP (`opcache.enable=1`) so compiled PHP is cached.

### 2. Application (dashboard / widget APIs)

Already applied in code:

- **User widgets list** – Cached 5 min per user (`user_widgets_{user_id}_{roles}`). Fewer DB hits when loading the dashboard.
- **Today’s attendance** – Cached 60 s (`widget_today_attendance_{date}`). One shared computation for TodayOverviewGraph, TotalPresentUsers, TotalAbsentUsers, and LeaveApplicantList instead of four separate `User::get()` + `processAttendance()` calls.
- **Widget lookup** – For known widget identifiers, the extra `Widget::where('identifier')->first()` query is skipped in `getWidgetData()`.

Cache TTLs:

- User widgets: 300 s (5 min). If you change widget ↔ role assignments, users may see the new list within 5 min, or restart cache to clear.
- Today attendance: 60 s. Slightly delayed updates (e.g. after punch-in) are acceptable for dashboard tiles.

### 3. Optional: cache driver

For production, use **Redis** or **Memcached** as `CACHE_DRIVER` in `.env` instead of `file` so cache read/write is faster and you can use tags if needed later.
