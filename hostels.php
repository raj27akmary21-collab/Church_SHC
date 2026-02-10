<?php
include __DIR__ . '/includes/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700;800&family=Outfit:wght@500;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary-brand: #88ab14;
        --dark-slate: #0f172a;
        --glass-bg: rgba(255, 255, 255, 0.9);
        --accent-gold: #c5a059;
    }

    body {
        background: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--dark-slate);
    }

    .hub-container {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 20px;
    }

    /* --- DASHBOARD HEADER --- */
    .dashboard-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .dashboard-title h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 3rem;
        font-weight: 900;
        color: var(--dark-slate);
        text-transform: uppercase;
        letter-spacing: -1px;
        margin: 0;
    }

    .dashboard-title .underline {
        width: 80px;
        height: 6px;
        background: var(--primary-brand);
        margin: 15px auto;
        border-radius: 10px;
    }

    /* --- HOSTEL GRID SYSTEM --- */
    .hostels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    .hostel-card {
        background: white;
        padding: 40px 30px;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .hostel-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-brand);
    }

    .hostel-card i.bg-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 6rem;
        color: #f1f5f9;
        z-index: 1;
        transition: 0.5s;
    }

    .hostel-card:hover i.bg-icon {
        color: rgba(136, 171, 20, 0.1);
        transform: scale(1.2) rotate(-10deg);
    }

    .hostel-card h3 {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 25px;
        position: relative;
        z-index: 2;
    }

    /* --- ACTION BUTTONS --- */
    .hostel-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .btn-portal {
        padding: 14px;
        border-radius: 15px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-login {
        background: var(--dark-slate);
        color: white;
    }

    .btn-login:hover {
        background: #1e293b;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
    }

    .btn-attendance {
        background: white;
        color: var(--dark-slate);
        border: 2px solid #e2e8f0;
    }

    .btn-attendance:hover {
        border-color: var(--primary-brand);
        color: var(--primary-brand);
    }

    /* --- SERVICES SECTION --- */
    .services-header {
        margin-top: 100px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 40px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 20px;
    }

    .service-card {
        background: var(--dark-slate);
        color: white;
        padding: 30px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: 0.4s;
    }

    .service-card:hover {
        background: #1e293b;
        transform: scale(1.02);
    }

    .service-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary-brand);
    }

    .btn-view {
        margin-left: auto;
        color: white;
        text-decoration: none;
        font-size: 1.5rem;
        opacity: 0.5;
        transition: 0.3s;
    }

    .service-card:hover .btn-view {
        opacity: 1;
        transform: translateX(5px);
    }

</style>

<div class="hub-container">
    
    <div class="dashboard-title animate__animated animate__fadeInDown">
        <h2>Hostel Hub</h2>
        <div class="underline"></div>
        <p style="color: #64748b;">SHC hoste Management Portal</p>
    </div>

    <div class="hostels-grid">
        <?php 
        $hostels = [
            ['name' => 'Guezou', 'icon' => 'fa-building-columns'],
            ['name' => 'Rinaldi', 'icon' => 'fa-landmark'],
            ['name' => 'Murphy', 'icon' => 'fa-house-chimney-window'],
            ['name' => 'Amalgam', 'icon' => 'fa-hotel']
        ];
        
        $delay = 0;
        foreach ($hostels as $hostel): 
        ?>
        <div class="hostel-card animate__animated animate__fadeInUp" style="animation-delay: <?php echo $delay; ?>s">
            <i class="fas <?php echo $hostel['icon']; ?> bg-icon"></i>
            <h3><?php echo $hostel['name']; ?> Hostel</h3>
            
            <div class="hostel-actions">
                <a href="hostel_login.php?hostel=<?php echo strtolower($hostel['name']); ?>" class="btn-portal btn-login">
                    <i class="fas fa-fingerprint"></i> Admin Login
                </a>
                <a href="hostel_attendance.php?hostel=<?php echo strtolower($hostel['name']); ?>" class="btn-portal btn-attendance">
                    <i class="fas fa-clipboard-user"></i> Attendance
                </a>
            </div>
        </div>
        <?php 
        $delay += 0.1;
        endforeach; 
        ?>
    </div>

    <div class="services-header animate__animated animate__fadeIn" style="animation-delay: 0.6s">
        <h3 style="font-weight: 800; font-size: 1.5rem;">Centralized Services</h3>
        <div style="flex-grow: 1; height: 1px; background: #e2e8f0;"></div>
    </div>

    <div class="services-grid">
        <div class="service-card animate__animated animate__fadeInLeft" style="animation-delay: 0.7s">
            <div class="service-icon"><i class="fas fa-book-bible"></i></div>
            <div>
                <h4 style="margin: 0;">Daily Mass Readings</h4>
                <p style="margin: 5px 0 0; font-size: 0.85rem; opacity: 0.6;">Monthly scriptural liturgy</p>
            </div>
            <a href="hostel_mass_readings.php" class="btn-view"><i class="fas fa-circle-arrow-right"></i></a>
        </div>

        <div class="service-card animate__animated animate__fadeInLeft" style="animation-delay: 0.8s">
            <div class="service-icon"><i class="fas fa-clock"></i></div>
            <div>
                <h4 style="margin: 0;">Mass Timings</h4>
                <p style="margin: 5px 0 0; font-size: 0.85rem; opacity: 0.6;">Schedules for all units</p>
            </div>
            <a href="hostel_mass_timing.php" class="btn-view"><i class="fas fa-circle-arrow-right"></i></a>
        </div>

        <div class="service-card animate__animated animate__fadeInLeft" style="animation-delay: 0.9s">
            <div class="service-icon"><i class="fas fa-music"></i></div>
            <div>
                <h4 style="margin: 0;">Mass Choir</h4>
                <p style="margin: 5px 0 0; font-size: 0.85rem; opacity: 0.6;">Members and rehearsal times</p>
            </div>
            <a href="hostel_mass_choir.php" class="btn-view"><i class="fas fa-circle-arrow-right"></i></a>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>