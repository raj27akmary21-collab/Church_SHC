<?php 
include __DIR__ . '/includes/header.php';
include __DIR__ . '/db.php';

$selectedMonth = intval($_GET['month'] ?? date('n'));
$selectedYear = intval($_GET['year'] ?? date('Y'));
$monthNames = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --glass: rgba(255, 255, 255, 0.1);
        --border: rgba(255, 255, 255, 0.2);
    }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Outfit', sans-serif;
        /* Animated Aurora Background */
        background: linear-gradient(-45deg, #0f172a, #1e1b4b, #312e81, #1e1b4b);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        color: #fff;
        min-height: 100vh;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px 120px; }

    /* Glassmorphism Title */
    .hero-section {
        text-align: center;
        margin-bottom: 50px;
        padding: 40px;
        background: var(--glass);
        backdrop-filter: blur(10px);
        border-radius: 30px;
        border: 1px solid var(--border);
    }

    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: 900;
        margin: 0;
        background: linear-gradient(to right, #fff, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* The "Out of Control" Grid */
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    /* NEON PRO CARDS */
    .liturgy-card {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(15px);
        border-radius: 24px;
        padding: 30px;
        border: 1px solid var(--border);
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        position: relative;
        overflow: hidden;
    }

    .liturgy-card:hover {
        transform: translateY(-15px) scale(1.03);
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Dynamic Neon Glows based on Liturgical Colors */
    .glow-violet { box-shadow: 0 0 20px rgba(139, 92, 246, 0.3); border-left: 6px solid #8b5cf6; }
    .glow-green { box-shadow: 0 0 20px rgba(34, 197, 94, 0.3); border-left: 6px solid #22c55e; }
    .glow-red { box-shadow: 0 0 20px rgba(239, 68, 68, 0.3); border-left: 6px solid #ef4444; }
    .glow-white { box-shadow: 0 0 20px rgba(255, 255, 255, 0.2); border-left: 6px solid #f8fafc; }

    .date-tag {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 2px;
        color: #94a3b8;
        text-transform: uppercase;
    }

    .event-title {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 15px 0;
        line-height: 1.2;
    }

    .desc {
        font-size: 0.95rem;
        color: #cbd5e1;
        line-height: 1.6;
        opacity: 0.8;
    }

    /* FLOATING NAVIGATOR (The "Control" upgrade) */
    .bottom-nav {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        padding: 10px 20px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: flex;
        gap: 10px;
        z-index: 1000;
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }

    .nav-item {
        color: #fff;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: 0.3s;
    }

    .nav-item.active {
        background: #fff;
        color: #0f172a;
    }

    .nav-item:hover:not(.active) { background: rgba(255,255,255,0.1); }

</style>

<div class="container">
    <div class="hero-section animate__animated animate__zoomIn">
        <h1>Liturgical Calendar</h1>
        <p style="color: #94a3b8; margin-top: 10px;">Sacred Heart College Project • Next-Gen Interface</p>
    </div>

    <div class="events-grid">
    <?php
    $stmt = $conn->prepare("SELECT * FROM liturgical_calendar WHERE MONTH(event_date) = ? AND YEAR(event_date) = ? ORDER BY event_date");
    $stmt->bind_param('ii', $selectedMonth, $selectedYear);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            $color = strtolower($row['color'] ?? 'green');
            $i++;
            ?>
            <div class="liturgy-card glow-<?= $color ?> animate__animated animate__fadeInUp" style="animation-delay: <?= $i * 0.1 ?>s">
                <div class="date-tag"><?= date('D | M d, Y', strtotime($row['event_date'])) ?></div>
                <h2 class="event-title"><?= htmlspecialchars($row['event_title']) ?></h2>
                <p class="desc"><?= htmlspecialchars($row['description'] ?? 'Day of liturgical reflection and prayer.') ?></p>
                
                <div style="margin-top: 20px; font-size: 0.7rem; font-weight: 900; color: <?= $color == 'white' ? '#fff' : $color ?>; text-transform: uppercase;">
                    <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:currentColor; margin-right:5px;"></span>
                    Season: <?= $color ?>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div style='grid-column: 1/-1; text-align: center; padding: 100px;' class='animate__animated animate__fadeIn'>
                <h2 style='opacity: 0.5;'>No Events This Month</h2>
              </div>";
    }
    ?>
    </div>
</div>

<div class="bottom-nav animate__animated animate__fadeInUp">
    <?php foreach($monthNames as $num => $abbr): ?>
        <a href="?month=<?= $num ?>" class="nav-item <?= $selectedMonth == $num ? 'active' : '' ?>">
            <?= $abbr ?>
        </a>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>