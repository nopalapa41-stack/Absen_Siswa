import './bootstrap';

/**
 * Countdown + polling for the live class-session screen.
 * Reads data-remaining / data-session-url from the #passcode-timer element
 * rendered in class-sessions/show.blade.php.
 */
document.addEventListener('DOMContentLoaded', () => {
    const timerEl = document.getElementById('passcode-timer');
    if (!timerEl) return;

    let remaining = parseInt(timerEl.dataset.remaining, 10) || 0;
    const statusUrl = timerEl.dataset.statusUrl;

    const tick = () => {
        remaining = Math.max(0, remaining - 1);
        timerEl.textContent = remaining;

        if (remaining <= 0 && statusUrl) {
            refreshStatus();
        }
    };

    const refreshStatus = async () => {
        try {
            const res = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            remaining = data.remaining_seconds;

            document.getElementById('stat-hadir')?.replaceChildren(document.createTextNode(data.hadir));
            document.getElementById('stat-sakit-izin')?.replaceChildren(document.createTextNode(data.sakit_izin));
            document.getElementById('stat-alpa')?.replaceChildren(document.createTextNode(data.alpa));
        } catch (e) {
            // fail silently, keep counting down locally
        }
    };

    setInterval(tick, 1000);
    if (statusUrl) setInterval(refreshStatus, 5000);
});
