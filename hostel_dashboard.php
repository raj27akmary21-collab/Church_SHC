<?php
// ... [Keep your existing PHP logic at the top here] ...
?>

<style>
/* 1. Animation Keyframes */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideInLeft {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* 2. Advanced Layout & Glassmorphism */
.dashboard-wrapper {
    animation: fadeInUp 0.8s ease-out;
    font-family: 'Segoe UI', Roboto, sans-serif;
    padding: 20px;
}

.dashboard-header {
    text-align: center;
    margin-bottom: 40px;
}

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

/* 3. Stat Card "Next Level" Styling */
.stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    padding: 20px;
    text-align: center;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
}

.stat-card:hover {
    transform: translateY(-10px);
    background: rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 45px rgba(0,0,0,0.1);
}

.stat-value {
    font-size: 2.5rem;
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
    color: #2c3e50;
}

.stat-card.present .stat-value { color: #27ae60; }
.stat-card.absent .stat-value { color: #e74c3c; }

/* 4. Animated Action Buttons */
.quick-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.action-btn {
    text-decoration: none;
    color: inherit;
    background: white;
    padding: 15px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: 0.4s;
    border-left: 5px solid #3498db;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.action-btn:hover {
    transform: scale(1.02) translateX(10px);
    background: #f8f9fa;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.action-icon {
    font-size: 1.5rem;
    transition: transform 0.3s;
}

.action-btn:hover .action-icon {
    transform: rotate(20deg);
}

/* 5. Modern Table */
.attendance-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.attendance-table tr {
    transition: 0.3s;
    animation: slideInLeft 0.5s ease-out forwards;
    opacity: 0;
}

/* Staggered animation for table rows */
.attendance-table tr:nth-child(1) { animation-delay: 0.1s; }
.attendance-table tr:nth-child(2) { animation-delay: 0.2s; }
.attendance-table tr:nth-child(3) { animation-delay: 0.3s; }

.attendance-table td {
    background: white;
    padding: 15px;
}

.attendance-table td:first-child { border-radius: 10px 0 0 10px; }
.attendance-table td:last-child { border-radius: 0 10px 10px 0; }

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}
.status-present { background: #d4edda; color: #155724; }
.status-absent { background: #f8d7da; color: #721c24; }
</style>

<div class="dashboard-wrapper">
    <header class="dashboard-header">
        <h2 style="font-size: 2.5rem; color: #2c3e50;"><?php echo $hostel; ?> <span style="font-weight: 300;">Command Center</span></h2>
        <p style="color: #7f8c8d; font-size: 1.1rem;"><?php echo date('l, F d, Y'); ?></p>
    </header>

    <div class="dashboard-stats">
        <div class="stat-card">
            <span class="stat-value"><?php echo $total_students; ?></span>
            <span class="stat-label">Total Population</span>
        </div>
        <div class="stat-card present">
            <span class="stat-value"><?php echo $present_today; ?></span>
            <span class="stat-label">Checked In</span>
        </div>
        <div class="stat-card absent">
            <span class="stat-value"><?php echo $absent_today; ?></span>
            <span class="stat-label">Away</span>
        </div>
        <div class="stat-card" style="border-bottom: 4px solid #f1c40f;">
            <span class="stat-value"><?php echo $choir_members; ?></span>
            <span class="stat-label">Choir Active</span>
        </div>
    </div>

    <div class="dashboard-grid" style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
        <div class="glass-section" style="background: rgba(255,255,255,0.5); padding: 25px; border-radius: 20px;">
            <h3 style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <span>⛪</span> Today's Liturgy
            </h3>
            
            <?php if ($today_mass): ?>
                <div class="mass-info" style="display: flex; justify-content: space-between; background: #fff; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                    <div><strong>Time:</strong> <?php echo date('h:i A', strtotime($today_mass['mass_time'])); ?></div>
                    <div><strong>Priest:</strong> <?php echo $today_mass['priest_name']; ?></div>
                </div>
            <?php endif; ?>

            <?php if ($today_reading): ?>
                <div class="reading-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div style="background: white; padding: 15px; border-radius: 10px; border-top: 3px solid #3498db;">
                        <small style="color: #3498db; font-weight: bold;">FIRST READING</small>
                        <p style="margin-top: 5px; font-style: italic;"><?php echo htmlspecialchars($today_reading['first_reading']); ?></p>
                    </div>
                    <div style="background: white; padding: 15px; border-radius: 10px; border-top: 3px solid #9b59b6;">
                        <small style="color: #9b59b6; font-weight: bold;">GOSPEL</small>
                        <p style="margin-top: 5px; font-weight: 500;"><?php echo htmlspecialchars($today_reading['gospel']); ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #95a5a6;">No readings assigned today.</div>
            <?php endif; ?>
        </div>

        <div>
            <h3 style="margin-bottom: 20px;">Management Tools</h3>
            <div class="quick-actions" style="grid-template-columns: 1fr;">
                <a href="hostel_attendance.php?hostel=<?php echo strtolower($hostel); ?>" class="action-btn">
                    <div class="action-icon">📝</div>
                    <div><strong>Attendance</strong><br><small>Roll call system</small></div>
                </a>
                <a href="hostel_mass_readings.php" class="action-btn" style="border-left-color: #9b59b6;">
                    <div class="action-icon">📖</div>
                    <div><strong>Readings</strong><br><small>Update liturgy</small></div>
                </a>
            </div>
        </div>
    </div>

    <div style="margin-top: 40px;">
        <h3 style="margin-bottom: 15px;">Activity Log</h3>
        <table class="attendance-table">
            <tbody>
                <?php
                // ... [Keep your existing $recent_attendance fetch logic] ...
                if ($recent_attendance && $recent_attendance->num_rows > 0) {
                    while ($record = $recent_attendance->fetch_assoc()) {
                        $is_present = $record['status'] === 'Present';
                        $badge_class = $is_present ? 'status-present' : 'status-absent';
                        ?>
                        <tr>
                            <td width="100"><strong><?php echo date('d M', strtotime($record['date'])); ?></strong></td>
                            <td><?php echo $record['student_name']; ?></td>
                            <td><span class="status-badge <?php echo $badge_class; ?>"><?php echo $record['status']; ?></span></td>
                            <td style="color: #7f8c8d; font-size: 0.9rem;"><?php echo htmlspecialchars($record['absent_reason'] ?? '-'); ?></td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>