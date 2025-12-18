<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fa-solid fa-bolt-lightning logo-icon"></i>
        <span class="logo-text">PERFORM.IO</span>
    </div>
    <ul class="nav-links">
        <li>
            <a href="#" class="dropdown-btn">
                <span><i class="fa-solid fa-chart-line"></i> PMS</span>
                <i class="fa-solid fa-chevron-down dropdown-icon"></i>
            </a>
            <ul class="dropdown-container <?= (isset($_GET['page']) && ($_GET['page'] == 'dashboard' || $_GET['page'] == 'appraisal' || $_GET['page'] == 'upload')) ? 'show' : '' ?>">
                <li class="<?= (!isset($_GET['page']) || $_GET['page'] == 'dashboard' || $_GET['page'] == 'upload') ? 'active' : '' ?>"><a href="index.php?page=dashboard">Dashboard</a></li>
                <li class="<?= (isset($_GET['page']) && $_GET['page'] == 'appraisal') ? 'active' : '' ?>"><a href="index.php?page=appraisal">Yearly Appraisal</a></li>
            </ul>
        </li>
        <li class="<?= (isset($_GET['page']) && $_GET['page'] == 'hr') ? 'active' : '' ?>">
            <a href="index.php?page=hr"><i class="fa-solid fa-users-viewfinder"></i> HR Module</a>
        </li>
        <li><a href="#"><i class="fa-solid fa-calendar-check"></i> Weekly Status</a></li>
        <li><a href="#"><i class="fa-solid fa-bullseye"></i> Goals</a></li>
        <li><a href="#"><i class="fa-solid fa-comments"></i> Feedback</a></li>
        <li><a href="#"><i class="fa-solid fa-users"></i> Team</a></li>
        <li><a href="#"><i class="fa-solid fa-gear"></i> Settings</a></li>
    </ul>
    <div class="sidebar-footer">
        <div class="user-info">
            <img src="https://ui-avatars.com/api/?name=Admin+User&background=4f46e5&color=fff" alt="User" style="width: 40px; height: 40px; border-radius: 50%;">
            <div class="user-details" style="margin-left: 0.75rem;">
                <p class="name" style="font-size: 0.875rem; font-weight: 600;">Admin User</p>
                <p class="role" style="font-size: 0.75rem; color: #94a3b8;">Administrator</p>
            </div>
        </div>
        <button class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button>
    </div>
</nav>
