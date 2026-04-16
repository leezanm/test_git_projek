<style>
    .permohonan-form-page {
        --permohonan-dark-surface: #1e293b;
        --permohonan-dark-surface-strong: #0f172a;
        --permohonan-dark-border: #475569;
        --permohonan-dark-border-soft: #334155;
        --permohonan-dark-text: #f8fafc;
        --permohonan-dark-muted: #94a3b8;
        --permohonan-dark-disabled: #111827;
        --permohonan-dark-blue-start: #1d4ed8;
        --permohonan-dark-blue-end: #1e3a8a;
    }

    body[data-theme='dark'] .permohonan-form-page .permohonan-form-wizard {
        background: linear-gradient(180deg, rgba(30, 41, 59, 0.98), rgba(15, 23, 42, 0.98)) !important;
        border: 1px solid var(--permohonan-dark-border-soft);
        box-shadow: 0 24px 48px rgba(2, 6, 23, 0.32);
    }

    body[data-theme='dark'] .permohonan-form-page h1,
    body[data-theme='dark'] .permohonan-form-page h2,
    body[data-theme='dark'] .permohonan-form-page h3,
    body[data-theme='dark'] .permohonan-form-page label,
    body[data-theme='dark'] .permohonan-form-page th {
        color: var(--permohonan-dark-text) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .text-gray-500,
    body[data-theme='dark'] .permohonan-form-page .text-gray-600,
    body[data-theme='dark'] .permohonan-form-page .text-gray-700 {
        color: var(--permohonan-dark-muted) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .bg-red-50 {
        background-color: rgba(127, 29, 29, 0.22) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .border-red-200 {
        border-color: rgba(248, 113, 113, 0.28) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .text-red-700,
    body[data-theme='dark'] .permohonan-form-page .text-red-800 {
        color: #fecaca !important;
    }

    body[data-theme='dark'] .permohonan-form-page .bg-yellow-50 {
        background-color: rgba(120, 53, 15, 0.24) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .border-yellow-200 {
        border-color: rgba(251, 191, 36, 0.28) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .text-yellow-700,
    body[data-theme='dark'] .permohonan-form-page .text-yellow-800 {
        color: #fde68a !important;
    }

    body[data-theme='dark'] .permohonan-form-page input:not([type='checkbox']):not([type='radio']):not([type='file']),
    body[data-theme='dark'] .permohonan-form-page select,
    body[data-theme='dark'] .permohonan-form-page textarea {
        background-color: var(--permohonan-dark-surface-strong) !important;
        border-color: var(--permohonan-dark-border) !important;
        color: var(--permohonan-dark-text) !important;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.02);
    }

    body[data-theme='dark'] .permohonan-form-page input::placeholder,
    body[data-theme='dark'] .permohonan-form-page textarea::placeholder {
        color: var(--permohonan-dark-muted) !important;
    }

    body[data-theme='dark'] .permohonan-form-page select {
        color-scheme: dark;
    }

    body[data-theme='dark'] .permohonan-form-page select option {
        background-color: var(--permohonan-dark-surface-strong);
        color: var(--permohonan-dark-text);
    }

    body[data-theme='dark'] .permohonan-form-page input:focus,
    body[data-theme='dark'] .permohonan-form-page select:focus,
    body[data-theme='dark'] .permohonan-form-page textarea:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.16) !important;
    }

    body[data-theme='dark'] .permohonan-form-page input[readonly],
    body[data-theme='dark'] .permohonan-form-page input:disabled,
    body[data-theme='dark'] .permohonan-form-page select:disabled,
    body[data-theme='dark'] .permohonan-form-page textarea:disabled,
    body[data-theme='dark'] .permohonan-form-page .bg-gray-100 {
        background-color: var(--permohonan-dark-disabled) !important;
        color: #cbd5e1 !important;
        border-color: var(--permohonan-dark-border-soft) !important;
    }

    body[data-theme='dark'] .permohonan-form-page input[type='file'] {
        background-color: var(--permohonan-dark-surface-strong) !important;
        border-color: var(--permohonan-dark-border) !important;
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .permohonan-form-page input[type='file']::file-selector-button {
        margin-right: 0.9rem;
        border: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, var(--permohonan-dark-blue-start), var(--permohonan-dark-blue-end));
        color: #ffffff;
        padding: 0.7rem 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }

    body[data-theme='dark'] .permohonan-form-page input[type='file']::file-selector-button:hover {
        opacity: 0.92;
    }

    .cv-file-picker {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-height: 3.5rem;
        background-color: #ffffff;
    }

    .cv-file-trigger {
        border: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
        color: #ffffff;
        padding: 0.7rem 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: filter 0.2s ease;
        flex-shrink: 0;
    }

    .cv-file-trigger:hover {
        filter: brightness(1.03);
    }

    .cv-file-name {
        min-width: 0;
        flex: 1 1 auto;
    }

    body[data-theme='dark'] .permohonan-form-page .cv-file-picker {
        background-color: var(--permohonan-dark-surface-strong) !important;
        border-color: var(--permohonan-dark-border) !important;
    }

    body[data-theme='dark'] .permohonan-form-page .cv-file-name {
        color: #cbd5e1 !important;
    }

    body[data-theme='dark'] .permohonan-form-page .overflow-x-auto,
    body[data-theme='dark'] .permohonan-form-page table {
        border-color: var(--permohonan-dark-border-soft) !important;
    }

    body[data-theme='dark'] .permohonan-form-page thead,
    body[data-theme='dark'] .permohonan-form-page .bg-gray-100.border-b,
    body[data-theme='dark'] .permohonan-form-page tr.bg-gray-100 {
        background-color: var(--permohonan-dark-surface) !important;
        color: var(--permohonan-dark-text) !important;
    }

    body[data-theme='dark'] .permohonan-form-page tbody tr,
    body[data-theme='dark'] .permohonan-form-page .border-b-2,
    body[data-theme='dark'] .permohonan-form-page .border-b {
        border-color: var(--permohonan-dark-border-soft) !important;
    }
</style>