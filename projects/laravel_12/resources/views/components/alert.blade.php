@props(['type' => 'info'])

@php
$classes = [
'success' => 'alert-success',
'error' => 'alert-error',
'warning' => 'alert-warning',
'info' => 'alert-info',
][$type] ?? 'alert-info';

$icons = [
'success' => '✓',
'error' => '✕',
'warning' => '⚠',
'info' => 'ℹ',
][$type] ?? 'ℹ';
@endphp

<div class="alert {{ $classes }}">
    <span class="alert-icon">{{ $icons }}</span>
    <div class="alert-content">
        {{ $slot }}
    </div>
</div>

<style>
    .alert {
        padding: 16px 20px;
        margin-bottom: 24px;
        border-radius: 8px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-weight: 500;
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-icon {
        font-size: 20px;
        line-height: 1;
    }

    .alert-content {
        flex: 1;
    }

    .alert-success {
        background: #d1fae5;
        border-left: 4px solid #10b981;
        color: #065f46;
    }

    .alert-error {
        background: #fee;
        border-left: 4px solid #e53e3e;
        color: #c53030;
    }

    .alert-warning {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        color: #92400e;
    }

    .alert-info {
        background: #dbeafe;
        border-left: 4px solid #3b82f6;
        color: #1e40af;
    }
</style>