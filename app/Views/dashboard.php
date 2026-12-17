


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <header class="topbar">

            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="ms-auto">
                <i class="fa-solid fa-circle-user fs-4 me-2"></i>
                <?= esc(session()->get('admin_name') ?? 'Admin') ?>
            </div>

        </header>

        <!-- Dashboard -->
        <main class="content">

            <div class="welcome mb-5">
                <h1>Welcome Back, Admin!</h1>
                <p>Here's what's happening with your Marriage Bureau today.</p>
            </div>

            <div class="row g-4">

                <!-- Male Users -->
                
                <div class="col-xl-3 col-md-6 col-12">
                    <a href="#" style="text-decoration:none">
                    <div class="stat-card male">
                        <div class="stat-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <h5>Total Male Users</h5>
                        <h2>0</h2>
                    </div>
                    </a>
                </div>


                <!-- Female Users -->
                <div class="col-xl-3 col-md-6 col-12">
                    <a href="#" style="text-decoration:none">
                    <div class="stat-card female">
                        <div class="stat-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <h5>Total Female Users</h5>
                        <h2>0</h2>
                    </div>
                    </a>
                </div>

                <!-- Inactive Users -->
                <div class="col-xl-3 col-md-6 col-12">
                    <a href="#" style="text-decoration:none">
                    <div class="stat-card inactive">
                        <div class="stat-icon">
                            <i class="fa-solid fa-user-slash"></i>
                        </div>
                        <h5>Inactive Users</h5>
                        <h2>0</h2>
                    </div>
                    </a>
                </div>

                <!-- Advertisements -->
                <div class="col-xl-3 col-md-6 col-12">
                    <a href="#" style="text-decoration:none">
                    <div class="stat-card advertisements">
                        <div class="stat-icon">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <h5>Advertisements</h5>
                        <h2>0</h2>
                    </div>
                    </a>
                </div>

            </div>

        </main>

        <!-- Footer -->
        <footer>
            <div>
                © <?= date('Y') ?> <strong>Marriage.Bureau</strong>.
                All rights reserved.
            </div>

            <div>
                Made with <span style="color:#e9369b;">♥</span>
                for a better community
            </div>
        </footer>

    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
    </script>

</body>
</html>
