<div id="gizera-nav-progress" class="gizera-nav-progress" aria-hidden="true"></div>

<script>
    (() => {
        const bar = document.getElementById('gizera-nav-progress');
        if (!bar) {
            return;
        }

        let hideTimeout = null;

        document.addEventListener('livewire:navigating', () => {
            if (hideTimeout) {
                clearTimeout(hideTimeout);
                hideTimeout = null;
            }
            bar.classList.remove('is-complete');
            bar.classList.add('is-active');
        });

        document.addEventListener('livewire:navigated', () => {
            if (!bar.classList.contains('is-active')) {
                return;
            }
            bar.classList.remove('is-active');
            bar.classList.add('is-complete');
            hideTimeout = setTimeout(() => {
                bar.classList.remove('is-complete');
            }, 220);
        });
    })();
</script>
