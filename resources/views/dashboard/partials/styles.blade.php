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

    body[data-theme='dark'] .dashboard-table-head {
        background-color: #0f172a !important;
    }
    
</style>