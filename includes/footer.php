    <script>
        // Tab highlight logic
        const currentPath = window.location.search;
        const menuLinks = document.querySelectorAll('.sidebar-menu li a');
        menuLinks.forEach(link => {
            if (currentPath.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>
