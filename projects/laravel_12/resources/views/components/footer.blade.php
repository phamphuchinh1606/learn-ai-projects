<footer class="footer">
    <div class="footer-content">
        <div class="footer-left">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
        <div class="footer-right">
            <span>Laravel {{ app()->version() }}</span>
            <span>•</span>
            <span>PHP {{ PHP_VERSION }}</span>
        </div>
    </div>
</footer>

<style>
    .footer {
        background: white;
        border-top: 1px solid #e5e7eb;
        margin-top: auto;
    }

    .footer-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #666;
        font-size: 14px;
    }

    .footer-right {
        display: flex;
        gap: 8px;
    }

    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }
    }
</style>