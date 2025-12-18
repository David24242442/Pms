<div class="page-title">
    <h1>Yearly Appraisal</h1>
</div>

<div class="section-card appraisal-card">
    <div class="card-header">
        <h2>Employee Performance Review</h2>
        <div class="header-tools">
            <select class="year-selector" style="padding: 0.5rem; border-radius: 6px; border: 1px solid var(--border);">
                <option>Select Year: 2025</option>
                <option>2024</option>
                <option>2023</option>
            </select>
        </div>
    </div>
    
    <div class="table-container" style="margin-top: 1.5rem;">
        <table id="appraisalTable">
            <thead>
                <tr>
                    <th>Goal</th>
                    <th>Weight (%)</th>
                    <th>Achievement / Rating</th>
                    <th>Manager Review</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" placeholder="Enter Goal" style="width: 100%; border: none; background: transparent;" value="Increase sales by 20%"></td>
                    <td><input type="number" value="30" style="width: 60px; border: none; background: transparent;"></td>
                    <td>
                        <select style="width: 100%; border: none; background: transparent;">
                            <option>Exceeds Expectations</option>
                            <option selected>Meets Expectations</option>
                            <option>Needs Improvement</option>
                        </select>
                    </td>
                    <td><textarea style="width: 100%; border: none; background: transparent; resize: vertical;" placeholder="Add review details...">Consistently met sales targets throughout the quarter.</textarea></td>
                </tr>
                <tr>
                    <td><input type="text" placeholder="Enter Goal" style="width: 100%; border: none; background: transparent;" value="Launch new product feature"></td>
                    <td><input type="number" value="40" style="width: 60px; border: none; background: transparent;"></td>
                    <td>
                        <select style="width: 100%; border: none; background: transparent;">
                            <option selected>Exceeds Expectations</option>
                            <option>Meets Expectations</option>
                            <option>Needs Improvement</option>
                        </select>
                    </td>
                    <td><textarea style="width: 100%; border: none; background: transparent; resize: vertical;" placeholder="Add review details...">Delivered the module ahead of schedule with zero major bugs.</textarea></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="appraisal-actions" style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
        <button class="btn-draft" style="padding: 0.75rem 1.5rem; border: 1px solid var(--primary); color: var(--primary); background: transparent; border-radius: 8px; cursor: pointer; font-weight: 600;">Save as Draft</button>
        <button class="btn-save" style="padding: 0.75rem 1.5rem; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Submit Appraisal</button>
    </div>
</div>

<script>
    document.querySelector('.btn-draft')?.addEventListener('click', () => alert('Appraisal saved as draft!'));
    document.querySelector('.btn-save')?.addEventListener('click', () => {
        alert('Appraisal submitted successfully! Moving to next record...');
        window.location.href = 'index.php?page=hr';
    });
</script>
