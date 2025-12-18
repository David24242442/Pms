<div class="page-title">
    <h1>HR Management Module</h1>
</div>

<div class="dashboard-grid" style="grid-template-columns: 1fr;">
    <div class="section-card">
        <div class="card-header">
            <h2>Employee Status & Actions</h2>
            <div class="search-bar" style="width: 300px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search employees...">
            </div>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Review Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="https://ui-avatars.com/api/?name=Sarah+Jenkins&background=random" style="width: 32px; border-radius: 50%;">
                                <span>Sarah Jenkins</span>
                            </div>
                        </td>
                        <td>Design</td>
                        <td><span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600;">Active</span></td>
                        <td>
                            <div class="progress-bar" style="width: 100px;"><div class="progress" style="width: 100%; background: #10b981;"></div></div>
                        </td>
                        <td style="display: flex; gap: 0.5rem;">
                            <button title="Promote" style="color: #4f46e5; background: none; border: none; cursor: pointer;"><i class="fa-solid fa-arrow-up-right-dots"></i></button>
                            <button title="Transfer" style="color: #6366f1; background: none; border: none; cursor: pointer;"><i class="fa-solid fa-shuffle"></i></button>
                            <button title="Offboard" style="color: #ef4444; background: none; border: none; cursor: pointer;"><i class="fa-solid fa-user-minus"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="https://ui-avatars.com/api/?name=Michael+Lee&background=random" style="width: 32px; border-radius: 50%;">
                                <span>Michael Lee</span>
                            </div>
                        </td>
                        <td>Engineering</td>
                        <td><span style="background: #fef3c7; color: #92400e; padding: 0.25rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600;">Onboarding</span></td>
                        <td>
                            <div class="progress-bar" style="width: 100px;"><div class="progress" style="width: 40%; background: #f59e0b;"></div></div>
                        </td>
                        <td style="display: flex; gap: 0.5rem;">
                            <button title="Approve" style="color: #10b981; background: none; border: none; cursor: pointer;"><i class="fa-solid fa-check-double"></i></button>
                            <button title="Edit Profile" style="color: #6b7280; background: none; border: none; cursor: pointer;"><i class="fa-solid fa-pen-to-square"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="stats-grid" style="margin-top: 2rem;">
    <div class="stat-card">
        <h3>Total Headcount</h3>
        <p class="stat-value">1,240</p>
        <span style="color: #10b981; font-size: 0.875rem;">+12 this month</span>
    </div>
    <div class="stat-card">
        <h3>Review Completion</h3>
        <p class="stat-value">88.5%</p>
        <span style="color: #3b82f6; font-size: 0.875rem;">45 reviews pending</span>
    </div>
    <div class="stat-card">
        <h3>Employee Attrition</h3>
        <p class="stat-value">2.4%</p>
        <span style="color: #ef4444; font-size: 0.875rem;">-0.5% from Q3</span>
    </div>
</div>
