<script>
    (function () {
        var stored = null;

        try {
            stored = localStorage.getItem('theme');
        } catch (error) {
            // Ignore storage access errors and fall back to system preference.
        }

        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var isDark = stored ? stored === 'dark' : prefersDark;

        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
    })();
</script>
