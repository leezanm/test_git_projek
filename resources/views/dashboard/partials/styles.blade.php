<style>
    .dashboard-shell {
        background:
            radial-gradient(circle at top left, rgba(59, 130, 246, 0.08), transparent 26%),
            radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.08), transparent 24%);
    }

    .dashboard-hero,
    .dashboard-stat-card,
    .dashboard-surface-card {
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
    }

    .dashboard-stat-card:hover,
    .dashboard-surface-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .dashboard-hero-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.75rem;
        border-radius: 1rem;
        padding: 0.7rem 1.3rem;
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .dashboard-hero-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
    }

    .dashboard-record-table-wrap {
        overflow-x: auto;
        background: linear-gradient(180deg, rgba(248, 250, 252, 0.92), rgba(255, 255, 255, 1));
    }

    .dashboard-inline-table {
        min-width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dashboard-inline-header {
        background: #f1f5f9;
        color: #475569;
    }

    .dashboard-inline-cell {
        color: #334155;
    }

    .dashboard-inline-cell-muted {
        color: #64748b;
    }

    .dashboard-inline-row {
        border-top: 1px solid #e2e8f0;
    }

    .dashboard-inline-row:hover {
        background: rgba(241, 245, 249, 0.7);
    }

    .dashboard-inline-link {
        color: #1d4ed8;
        font-weight: 700;
    }

    .dashboard-inline-link:hover {
        text-decoration: underline;
    }

    .dashboard-inline-empty {
        margin-top: 0.75rem;
        font-size: 0.875rem;
        color: #64748b;
    }

    .dashboard-back-button {
        border-color: #cbd5e1;
        color: #334155;
        background: #ffffff;
    }

    .dashboard-back-button:hover {
        background: #f1f5f9;
    }

    .dashboard-legend-row {
        color: #334155;
    }

    .dashboard-legend-row:hover {
        background: rgba(241, 245, 249, 0.7);
    }

    .dashboard-legend-label {
        color: #64748b;
    }

    .dashboard-legend-value {
        color: #0f172a;
    }

    .dashboard-record-table {
        min-width: 100%;
        table-layout: fixed;
    }

    .dashboard-record-table thead th {
        padding: 0.95rem 1.5rem;
        text-align: left;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #64748b;
    }

    .dashboard-record-table tbody td {
        padding: 1.15rem 1.5rem;
        vertical-align: top;
    }

    .dashboard-record-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .dashboard-record-table tbody tr:hover {
        background-color: rgba(248, 250, 252, 0.9);
    }

    .dashboard-record-chip {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        padding: 0.55rem 0.9rem;
        background: #f1f5f9;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .dashboard-record-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 6.5rem;
        min-height: 2.1rem;
        border-radius: 9999px;
        padding: 0.55rem 0.9rem;
        line-height: 1;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
        transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .dashboard-record-button:hover {
        transform: translateY(-1px);
    }

    .dashboard-module-menu {
        position: relative;
    }

    .dashboard-module-summary {
        list-style: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-width: 6.5rem;
        min-height: 2.1rem;
        border-radius: 9999px;
        padding: 0.55rem 0.9rem;
        line-height: 1;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    .dashboard-module-summary:hover {
        transform: translateY(-1px);
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .dashboard-module-summary::-webkit-details-marker {
        display: none;
    }

    .dashboard-module-count {
        display: inline-flex;
        min-width: 1.25rem;
        justify-content: center;
        border-radius: 9999px;
        background: #e2e8f0;
        color: #334155;
        padding: 0 0.35rem;
        line-height: 1.15rem;
        font-size: 0.72rem;
    }

    .dashboard-module-list {
        position: absolute;
        right: 0;
        top: calc(100% + 0.4rem);
        z-index: 30;
        width: 10rem;
        border-radius: 0.85rem;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        padding: 0.35rem;
    }

    .dashboard-module-link {
        display: block;
        border-radius: 0.65rem;
        padding: 0.55rem 0.7rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
        transition: background-color 0.2s ease;
    }

    .dashboard-module-link:hover {
        background: #f1f5f9;
    }

    .dashboard-record-title {
        font-weight: 700;
        color: #0f172a;
    }

    .dashboard-record-meta {
        margin-top: 0.3rem;
        font-size: 0.78rem;
        color: #94a3b8;
    }

    body[data-theme='dark'] .dashboard-shell {
        background:
            radial-gradient(circle at top left, rgba(59, 130, 246, 0.14), transparent 28%),
            radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.14), transparent 26%);
    }

    body[data-theme='dark'] .dashboard-stat-card,
    body[data-theme='dark'] .dashboard-surface-card {
        border-color: #334155 !important;
        box-shadow: none;
    }

    /* Keep general KPI cards readable in dark mode, excluding explicit action cards. */
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-green-50'],
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-rose-50'],
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-cyan-50'],
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-amber-50'],
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-indigo-50'],
    body[data-theme='dark'] .dashboard-stat-card:not(.sek-action-card)[class*='bg-emerald-50'] {
        background-color: #1e293b !important;
    }

    body[data-theme='dark'] .dashboard-stat-card .text-green-700,
    body[data-theme='dark'] .dashboard-stat-card .text-emerald-700,
    body[data-theme='dark'] .dashboard-stat-card .text-teal-700,
    body[data-theme='dark'] .dashboard-stat-card .text-cyan-700,
    body[data-theme='dark'] .dashboard-stat-card .text-blue-700,
    body[data-theme='dark'] .dashboard-stat-card .text-indigo-700,
    body[data-theme='dark'] .dashboard-stat-card .text-amber-700,
    body[data-theme='dark'] .dashboard-stat-card .text-rose-700,
    body[data-theme='dark'] .dashboard-stat-card .text-fuchsia-700 {
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .dashboard-stat-card .text-green-900,
    body[data-theme='dark'] .dashboard-stat-card .text-emerald-900,
    body[data-theme='dark'] .dashboard-stat-card .text-teal-900,
    body[data-theme='dark'] .dashboard-stat-card .text-cyan-900,
    body[data-theme='dark'] .dashboard-stat-card .text-blue-900,
    body[data-theme='dark'] .dashboard-stat-card .text-indigo-900,
    body[data-theme='dark'] .dashboard-stat-card .text-amber-900,
    body[data-theme='dark'] .dashboard-stat-card .text-rose-900,
    body[data-theme='dark'] .dashboard-stat-card .text-fuchsia-900 {
        color: #f8fafc !important;
    }

    /* Preserve alert contrast for sekretariat action cards in dark mode. */
    body[data-theme='dark'] .sek-action-card[data-action-state='active'][data-action-tone='rose'] {
        background-color: rgba(127, 29, 29, 0.3) !important;
        border-color: rgba(251, 113, 133, 0.55) !important;
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='active'][data-action-tone='amber'] {
        background-color: rgba(120, 53, 15, 0.3) !important;
        border-color: rgba(251, 191, 36, 0.5) !important;
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .text-rose-700,
    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .text-amber-700 {
        color: #fecdd3 !important;
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .text-rose-900,
    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .text-amber-900 {
        color: #fff1f2 !important;
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .bg-rose-600,
    body[data-theme='dark'] .sek-action-card[data-action-state='active'] .bg-amber-600 {
        filter: brightness(1.05);
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='idle'] {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    body[data-theme='dark'] .sek-action-card[data-action-state='idle'] .text-slate-500,
    body[data-theme='dark'] .sek-action-card[data-action-state='idle'] .text-slate-400 {
        color: #94a3b8 !important;
    }

    body[data-theme='dark'] .dashboard-table-head {
        background-color: #0f172a !important;
    }

    body[data-theme='dark'] .dashboard-record-table-wrap {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.94));
        border: 1px solid rgba(71, 85, 105, 0.45);
        border-radius: 0.85rem;
    }

    body[data-theme='dark'] .dashboard-record-table thead th {
        color: #cbd5e1;
    }

    body[data-theme='dark'] .dashboard-record-table tbody tr {
        border-top-color: rgba(71, 85, 105, 0.45);
    }

    body[data-theme='dark'] .dashboard-inline-header {
        background: #243247 !important;
        color: #e2e8f0 !important;
    }

    body[data-theme='dark'] .dashboard-inline-row {
        border-top: 1px solid rgba(71, 85, 105, 0.45);
    }

    body[data-theme='dark'] .dashboard-inline-row:hover {
        background: rgba(30, 41, 59, 0.72);
    }

    body[data-theme='dark'] .dashboard-inline-cell {
        color: #f8fafc !important;
    }

    body[data-theme='dark'] .dashboard-inline-cell-muted {
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .dashboard-inline-link {
        color: #7dd3fc !important;
    }

    body[data-theme='dark'] .dashboard-inline-empty {
        color: #94a3b8;
    }

    body[data-theme='dark'] .dashboard-back-button {
        border-color: #475569;
        color: #e2e8f0;
        background: #1e293b;
    }

    body[data-theme='dark'] .dashboard-back-button:hover {
        background: #334155;
    }

    body[data-theme='dark'] .dashboard-legend-row:hover {
        background: rgba(30, 41, 59, 0.72);
    }

    body[data-theme='dark'] .dashboard-legend-label {
        color: #cbd5e1;
    }

    body[data-theme='dark'] .dashboard-legend-value {
        color: #f8fafc;
    }

    body[data-theme='dark'] [id^='donut-detail-view-'],
    body[data-theme='dark'] [id^='agency-detail-view-'],
    body[data-theme='dark'] [id^='pipeline-detail-view-'] {
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.98), rgba(2, 6, 23, 0.96)) !important;
        border-color: #334155 !important;
        opacity: 1 !important;
    }

    body[data-theme='dark'] [id^='donut-detail-table-'],
    body[data-theme='dark'] [id^='agency-detail-table-'],
    body[data-theme='dark'] [id^='pipeline-detail-table-'] {
        color: #f8fafc !important;
        opacity: 1 !important;
    }

    body[data-theme='dark'] .dashboard-record-table tbody tr:hover {
        background-color: rgba(30, 41, 59, 0.8);
    }

    body[data-theme='dark'] .dashboard-record-chip {
        background: #0f172a;
        color: #e2e8f0;
    }

    body[data-theme='dark'] .dashboard-module-summary {
        border-color: #475569;
        background: #1e293b;
        color: #e2e8f0;
    }

    body[data-theme='dark'] .dashboard-module-summary:hover {
        border-color: #64748b;
        background: #334155;
    }

    body[data-theme='dark'] .dashboard-module-count {
        background: #475569;
        color: #f8fafc;
    }

    body[data-theme='dark'] .dashboard-module-list {
        border-color: #334155;
        background: #0f172a;
        box-shadow: 0 18px 34px rgba(2, 6, 23, 0.45);
    }

    body[data-theme='dark'] .dashboard-module-link {
        color: #cbd5e1;
    }

    body[data-theme='dark'] .dashboard-module-link:hover {
        background: #1e293b;
    }

    body[data-theme='dark'] .dashboard-hero-action {
        background: #e2e8f0;
        box-shadow: none;
    }

    body[data-theme='dark'] .dashboard-record-title {
        color: #f8fafc;
    }

    body[data-theme='dark'] .dashboard-record-meta {
        color: #94a3b8;
    }

</style>
