<footer class="border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; {{ date('Y') }} PinLocate - Pin'Located
    </div>
</footer>

<script>
    (function () {
        const clock = document.getElementById('live-clock');
        if (!clock) return;

        function updateClock() {
            const now = new Date();
            clock.textContent = now.toLocaleString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        updateClock();
        setInterval(updateClock, 1000);
    })();
</script>
