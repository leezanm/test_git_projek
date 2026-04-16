<style>
    .supporting-docs-shell {
        --support-doc-start: #2563eb;
        --support-doc-end: #1d4ed8;
        --support-doc-accent: #2563eb;
        --support-doc-soft: #dbeafe;
        --support-doc-soft-border: #bfdbfe;
        --support-doc-accent-rgb: 37, 99, 235;
    }

    .supporting-docs-summary,
    .supporting-doc-card {
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
    }

    .supporting-docs-summary:hover,
    .supporting-doc-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
    }

    .supporting-doc-accent {
        color: var(--support-doc-accent);
    }

    .supporting-doc-soft-pill {
        background-color: rgba(var(--support-doc-accent-rgb), 0.08);
        color: var(--support-doc-accent);
    }

    .supporting-doc-primary {
        background: linear-gradient(135deg, var(--support-doc-start), var(--support-doc-end));
        color: #ffffff;
    }

    .supporting-doc-primary:hover {
        filter: brightness(1.03);
    }

    .supporting-doc-outline {
        background-color: rgba(var(--support-doc-accent-rgb), 0.08);
        color: var(--support-doc-accent);
    }

    .supporting-doc-outline:hover {
        background-color: rgba(var(--support-doc-accent-rgb), 0.14);
    }

    .supporting-doc-upload-panel {
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .supporting-doc-upload-panel:focus-within,
    .supporting-doc-upload-panel-active {
        border-color: var(--support-doc-accent) !important;
        background-color: rgba(var(--support-doc-accent-rgb), 0.08) !important;
        box-shadow: 0 0 0 4px rgba(var(--support-doc-accent-rgb), 0.08);
    }

    .supporting-doc-file-picker {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-height: 4.5rem;
    }

    .supporting-doc-file-trigger {
        background: linear-gradient(135deg, var(--support-doc-start), var(--support-doc-end));
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.18);
        transition: filter 0.2s ease;
        flex-shrink: 0;
    }

    .supporting-doc-file-trigger:hover {
        filter: brightness(1.03);
    }

    .supporting-doc-file-name {
        min-width: 0;
        flex: 1 1 auto;
    }

    .supporting-doc-progress-track {
        background-color: #e2e8f0;
    }

    .supporting-doc-progress-bar {
        background: linear-gradient(90deg, rgba(var(--support-doc-accent-rgb), 0.88), var(--support-doc-accent), var(--support-doc-end));
    }

    body[data-theme='dark'] .supporting-docs-summary,
    body[data-theme='dark'] .supporting-doc-card {
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.98), rgba(15, 23, 42, 0.98)) !important;
        border-color: rgba(var(--support-doc-accent-rgb), 0.16) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
    }

    body[data-theme='dark'] .supporting-doc-outline {
        background-color: rgba(var(--support-doc-accent-rgb), 0.12) !important;
        color: #e2e8f0 !important;
        border: 1px solid rgba(var(--support-doc-accent-rgb), 0.16);
    }

    body[data-theme='dark'] .supporting-doc-outline:hover {
        background-color: rgba(var(--support-doc-accent-rgb), 0.2) !important;
    }

    body[data-theme='dark'] .supporting-doc-soft-pill {
        background-color: rgba(var(--support-doc-accent-rgb), 0.12) !important;
        color: #bfdbfe !important;
    }

    body[data-theme='dark'] .supporting-doc-upload-panel {
        background-color: rgba(15, 23, 42, 0.7) !important;
        border-color: #475569 !important;
    }

    body[data-theme='dark'] .supporting-doc-file-picker {
        background-color: rgba(15, 23, 42, 0.92) !important;
        border-color: #475569 !important;
    }

    body[data-theme='dark'] .supporting-doc-file-name {
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .supporting-doc-upload-panel:focus-within,
    body[data-theme='dark'] .supporting-doc-upload-panel-active {
        background-color: rgba(15, 23, 42, 0.94) !important;
    }

    body[data-theme='dark'] .supporting-doc-progress-track {
        background-color: #1e293b !important;
    }
</style>