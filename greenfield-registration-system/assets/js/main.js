/* ============================================================
   FILE: assets/js/main.js
   PURPOSE: Global JavaScript for Greenfield Institute
   HANDLES:
     - Countdown timer (registration deadline)
     - Unit selection counter (Register Units page)
     - Auto-dismiss flash messages
     - Confirm dialogs for destructive actions
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── 1. Countdown Timer ─────────────────────────────────────
    // Looks for a <div id="gf-countdown"> with a data-deadline attribute.
    // Format of data-deadline: "2025-05-31 23:59:59"
    // The timer updates every second.

    const countdownEl = document.getElementById('gf-countdown');

    if (countdownEl) {
        const deadlineStr = countdownEl.getAttribute('data-deadline');
        const deadline    = new Date(deadlineStr).getTime();

        const daysEl    = document.getElementById('cd-days');
        const hoursEl   = document.getElementById('cd-hours');
        const minsEl    = document.getElementById('cd-mins');
        const secsEl    = document.getElementById('cd-secs');
        const expiredEl = document.getElementById('cd-expired');

        function updateCountdown() {
            const now  = new Date().getTime();
            const diff = deadline - now;

            if (diff <= 0) {
                // Registration has closed
                countdownEl.style.display = 'none';
                if (expiredEl) expiredEl.style.display = 'block';
                return;
            }

            const days  = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const mins  = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const secs  = Math.floor((diff % (1000 * 60)) / 1000);

            if (daysEl)  daysEl.textContent  = String(days).padStart(2, '0');
            if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
            if (minsEl)  minsEl.textContent  = String(mins).padStart(2, '0');
            if (secsEl)  secsEl.textContent  = String(secs).padStart(2, '0');
        }

        updateCountdown();                    // Run immediately
        setInterval(updateCountdown, 1000);   // Then every second
    }


    // ── 2. Unit Selection Counter ──────────────────────────────
    // On the Register Units page, each unit is a card the student
    // can click to select. This updates the counter in real time
    // and disables submission when max units reached.

    const unitCards  = document.querySelectorAll('.gf-unit-card.selectable');
    const counterEl  = document.getElementById('unit-counter');
    const submitBtn  = document.getElementById('btn-submit-registration');
    const maxUnits   = parseInt(document.getElementById('max-units')?.value || '8', 10);
    const alreadyReg = parseInt(document.getElementById('already-registered')?.value || '0', 10);

    if (unitCards.length > 0) {

        function updateCounter() {
            const selected   = document.querySelectorAll('.gf-unit-card.selectable.selected').length;
            const total      = selected + alreadyReg;

            if (counterEl) {
                counterEl.textContent = `${total} / ${maxUnits} units selected`;
                counterEl.classList.toggle('text-danger', total > maxUnits);
                counterEl.classList.toggle('text-green',  total <= maxUnits);
            }

            if (submitBtn) {
                submitBtn.disabled = selected === 0 || total > maxUnits;
            }
        }

        unitCards.forEach(function (card) {
            card.addEventListener('click', function () {
                const checkbox = card.querySelector('input[type="checkbox"]');
                if (!checkbox) return;

                const selected   = document.querySelectorAll('.gf-unit-card.selectable.selected').length;
                const alreadyIn  = alreadyReg;

                if (!card.classList.contains('selected')) {
                    // Trying to select: check if limit reached
                    if (selected + alreadyIn >= maxUnits) {
                        showToast(`You can only register up to ${maxUnits} units this semester.`, 'warning');
                        return;
                    }
                    card.classList.add('selected');
                    checkbox.checked = true;
                    card.querySelector('.unit-check').innerHTML = '&#10003;';
                } else {
                    card.classList.remove('selected');
                    checkbox.checked = false;
                    card.querySelector('.unit-check').innerHTML = '';
                }

                updateCounter();
            });
        });

        updateCounter(); // Set initial state
    }


    // ── 3. Auto-dismiss Flash Messages ────────────────────────
    // Flash alerts disappear automatically after 5 seconds.

    const flashAlerts = document.querySelectorAll('.gf-flash');
    flashAlerts.forEach(function (alert) {
        setTimeout(function () {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 400);
        }, 5000); // 5 seconds
    });


    // ── 4. Confirm Dialogs for Destructive Actions ─────────────
    // Any button or link with data-confirm="message" will show
    // a confirmation dialog before proceeding.
    // Example: <a href="delete.php?id=1" data-confirm="Delete this unit?">Delete</a>

    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const message = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });


    // ── 5. Toast notification helper ──────────────────────────
    // showToast(message, type) — creates a small dismissible toast.
    // type: 'success' | 'warning' | 'error' | 'info'

    function showToast(message, type = 'info') {
        const colors = {
            success: '#2D6A4F',
            warning: '#C9A84C',
            error:   '#C0392B',
            info:    '#2C2C2C',
        };

        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            background: ${colors[type] || colors.info};
            color: #fff;
            padding: 0.85rem 1.5rem;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
            z-index: 9999;
            max-width: 320px;
            line-height: 1.4;
            animation: slideUp 0.25s ease;
        `;
        toast.textContent = message;

        // Slide-up animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideUp {
                from { opacity: 0; transform: translateY(16px); }
                to   { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    }

    // Expose globally so PHP-rendered pages can call it
    window.showToast = showToast;

});
