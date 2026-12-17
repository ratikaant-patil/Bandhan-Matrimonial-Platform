
    </main>

    <!-- Footer -->
    <footer class="admin-footer">
        <span>
            &copy; <?= date('Y') ?> Marriage.Bureau. All rights reserved.
        </span>

        <span>
            Made with <i class="fa-solid fa-heart text-danger"></i>
            for Marriage.Bureau
        </span>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const adminSidebar = document.getElementById('adminSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleAdminSidebar() {
        adminSidebar.classList.toggle('show');
        sidebarOverlay.classList.toggle('show');
    }

    function closeAdminSidebar() {
        adminSidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) {
            closeAdminSidebar();
        }
    });
</script>

</body>
</html>
