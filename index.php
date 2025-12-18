<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMS - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-bolt-lightning logo-icon"></i>
            <span class="logo-text">PERFORM.IO</span>
        </div>
        <ul class="nav-links">
            <li class="active"><a href="#"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="#"><i class="fa-solid fa-calendar-check"></i> Weekly Status</a></li>
            <li><a href="#"><i class="fa-solid fa-bullseye"></i> Goals</a></li>
            <li><a href="#"><i class="fa-solid fa-comments"></i> Feedback</a></li>
            <li><a href="#"><i class="fa-solid fa-users"></i> Team</a></li>
            <li><a href="#"><i class="fa-solid fa-gear"></i> Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <div class="user-info">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=4f46e5&color=fff" alt="User">
                <div class="user-details">
                    <p class="name">Admin User</p>
                    <p class="role">Administrator</p>
                </div>
            </div>
            <button class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <header class="top-header">
            <div class="search-bar">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search for employees, teams, or goals...">
            </div>
            <div class="header-actions">
                <button class="icon-btn"><i class="fa-solid fa-bell"></i></button>
                <button class="icon-btn"><i class="fa-solid fa-circle-question"></i></button>
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=4f46e5&color=fff" alt="User" class="header-avatar">
            </div>
        </header>

        <section class="dashboard-body">
            <div class="page-title">
                <h1>Admin Dashboard</h1>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Completion Rate</h3>
                    <p class="stat-value">92%</p>
                    <div class="progress-bar"><div class="progress" style="width: 92%; background: #10b981;"></div></div>
                </div>
                <div class="stat-card">
                    <h3>Happiness Score</h3>
                    <p class="stat-value">8.4 / 10</p>
                    <div class="progress-bar"><div class="progress" style="width: 84%; background: #f59e0b;"></div></div>
                </div>
                <div class="stat-card">
                    <h3>Goals Met</h3>
                    <p class="stat-value">480 / 520</p>
                    <div class="progress-bar"><div class="progress" style="width: 92%; background: #3b82f6;"></div></div>
                </div>
                <div class="stat-card">
                    <h3>Engagement</h3>
                    <p class="stat-value">95%</p>
                    <div class="progress-bar"><div class="progress" style="width: 95%; background: #8b5cf6;"></div></div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- CSV Upload & Table Section -->
                <div class="section-card upload-section">
                    <div class="card-header">
                        <h2>Employee Details</h2>
                        <form action="index.php" method="POST" enctype="multipart/form-data" class="upload-form">
                            <label for="csvFile" class="custom-file-upload">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload CSV
                            </label>
                            <input type="file" name="csvFile" id="csvFile" accept=".csv" onchange="this.form.submit()">
                        </form>
                    </div>
                    <div class="table-container">
                        <?php include 'upload.php'; ?>
                    </div>
                </div>

                <!-- Admin Form Section -->
                <div class="section-card form-section">
                    <div class="card-header">
                        <h2>Create New Employee Record</h2>
                    </div>
                    <form class="admin-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" placeholder="e.g. John">
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" placeholder="e.g. Doe">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" placeholder="john.doe@company.com">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Department</label>
                                <select>
                                    <option>Design</option>
                                    <option>Engineering</option>
                                    <option>Marketing</option>
                                    <option>Sales</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Role</label>
                                <input type="text" placeholder="e.g. Lead Designer">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Employment Type</label>
                            <div class="radio-group">
                                <label><input type="radio" name="type" checked> Full-time</label>
                                <label><input type="radio" name="type"> Part-time</label>
                                <label><input type="radio" name="type"> Contractor</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Permissions</label>
                            <div class="checkbox-group">
                                <label><input type="checkbox"> View Only</label>
                                <label><input type="checkbox"> Edit Access</label>
                                <label><input type="checkbox"> Admin Rights</label>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">Create Employee</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>
