# Tech Stack and Features

## Stack

- **Laravel 11** -- handles routing, controllers, and Blade template rendering. A single `DashboardController` serves all five pages with hardcoded demo data.
- **Tailwind CSS** -- loaded via CDN, extended with custom colors and a DM Mono / IBM Plex Sans font stack. No build process.
- **Alpine.js** -- powers all client-side interactivity: sidebar toggle, sensor drawer, alert filtering, theme switching, and ROI slider calculations.
- **Chart.js 4** -- renders every chart (sparklines, line, bar, horizontal bar). Charts are theme-aware and re-initialize when the user toggles between dark and light mode.

## Design System

The interface follows a strict set of rules:

- 2px border-radius on everything. No rounded corners above 4px.
- No box shadows. Depth comes from border colors and background layering.
- No gradients. Flat colors only.
- Monospace font (DM Mono) for all data values, labels, and navigation. Sans-serif (IBM Plex Sans) for body text.
- Color palette: near-black backgrounds, cyan/teal/amber/red accents, muted gray text hierarchy.

Both dark and light themes follow this system. The light theme swaps backgrounds to white/gray and darkens the accent colors slightly for contrast.

## Features by Page

### Dashboard
- Four KPI cards with count-up animation and inline sparkline charts.
- 24-hour flow rate line chart.
- Monthly zone consumption bar chart with previous month comparison.
- SVG network topology map with animated alert node.
- Live alert feed with severity borders and hover-reveal acknowledge button.

### Sensors
- Data table with search, type filter, and status filter (all client-side via Alpine.js).
- Battery level progress bars with color thresholds.
- Status badges (online / offline) with pulse animation.
- Slide-in detail drawer showing sensor metadata and a 24-hour history chart.

### Alerts
- Tab bar filtering by severity: all, active, critical, moderate, low, resolved.
- Count badges on each tab.
- Confidence score bar per alert.
- Acknowledge flow: hover to reveal button, click to resolve, fade-out animation, toast notification.

### Reports
- Segmented date range selector (7 days, 30 days, 90 days, 1 year).
- Five summary KPI cards.
- Trend line chart with dashed comparison series for the previous period.
- Daily consumption bar chart (30 days).
- Horizontal bar chart for zone-level breakdown.
- PDF export button with success toast.

### ROI Simulator
- Five range sliders: annual water bill, leak percentage, detection efficiency, installation cost, annual subscription.
- Animated result values that ease between calculations.
- ROI payback period displayed in months.
- Financial projection table (year 1, year 2, cumulative 3-year).
- Year-by-year visual breakdown bars.
