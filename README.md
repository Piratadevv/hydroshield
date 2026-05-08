# HydroShield

A water network monitoring dashboard built with Laravel 11. It tracks sensor data, flags leaks and anomalies, generates consumption reports, and lets operators estimate ROI on leak detection infrastructure.

The interface ships with a dark and light theme, interactive charts, and real-time filtering -- all rendered server-side with Blade templates and enhanced client-side with Alpine.js.

---

## Tech Stack

| Layer | Tool |
|-------|------|
| Backend | Laravel 11 (PHP 8.2+) |
| Templates | Blade |
| Styling | Tailwind CSS (CDN) |
| Interactivity | Alpine.js |
| Charts | Chart.js 4 |

No build step required. Everything loads from CDN in development.

---

## Requirements

- PHP 8.2 or higher
- Composer
- Git

That's it. No Node.js, no database, no Docker. The app uses hardcoded demo data so there's nothing to seed or migrate.

---

## Getting Started

Clone the repo and install PHP dependencies:

```bash
git clone https://github.com/Piratadevv/hydroshield.git
cd hydroshield
composer install
```

Copy the environment file and generate an app key:

```bash
cp .env.example .env
php artisan key:generate
```

Start the development server:

```bash
php artisan serve
```

Open your browser at `http://127.0.0.1:8000`. You should see the dashboard.

---

## Pages

The app has five pages, all accessible from the sidebar:

**Dashboard** (`/`) -- KPI cards with animated counters, a 24-hour flow rate chart, zone consumption comparison, network topology map, and a live alert feed.

**Sensors** (`/capteurs`) -- Filterable table of all deployed sensors. Click any row to open a detail drawer with battery level, signal strength, and a 24-hour history chart.

**Alerts** (`/alertes`) -- Full alert feed with tabs for severity filtering (critical, moderate, low). Hover over an active alert to reveal the acknowledge button.

**Reports** (`/rapports`) -- Consumption trends, daily breakdown, and zone-level horizontal bar chart. Includes a date range selector and PDF export trigger.

**ROI Simulator** (`/roi`) -- Five sliders to configure water bill, leak percentage, detection efficiency, installation cost, and subscription. Results update in real time with animated values and a 3-year financial projection table.

---

## Theme Toggle

There's a toggle switch in the top-right corner of the header bar. It switches between dark mode and light mode. The preference is saved to `localStorage` and persists across page loads.

---

## Project Structure

```
app/Http/Controllers/DashboardController.php   -- all page data
resources/views/layouts/app.blade.php           -- master layout, sidebar, theme system
resources/views/dashboard/index.blade.php       -- dashboard page
resources/views/dashboard/capteurs.blade.php    -- sensors page
resources/views/dashboard/alertes.blade.php     -- alerts page
resources/views/dashboard/rapports.blade.php    -- reports page
resources/views/dashboard/roi.blade.php         -- ROI simulator page
routes/web.php                                  -- route definitions
```

---

## Notes

- All data is hardcoded in `DashboardController.php`. There's no database connection needed.
- Charts re-render automatically when you switch themes.
- The sidebar collapses to 72px on desktop (click the collapse icon in the header). On mobile it slides in from the left.

---

## License

MIT
