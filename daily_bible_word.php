<?php
include __DIR__ . '/includes/header.php';

/* Daily Bible verses */
$bible_words = [
    "The Lord is my shepherd; I shall not want. – Psalm 23:1",
    "I can do all things through Christ who strengthens me. – Philippians 4:13",
    "Trust in the Lord with all your heart. – Proverbs 3:5",
    "Be strong and courageous. Do not be afraid. – Joshua 1:9",
    "The Lord is gracious and compassionate. – Psalm 145:8",
    "Come to me, all you who are weary. – Matthew 11:28",
    "Blessed are the peacemakers. – Matthew 5:9"
];

$today_index = date('z') % count($bible_words);
$today_verse = $bible_words[$today_index];
$parts = explode("–", $today_verse);
$verse_text = trim($parts[0]);
$verse_ref = trim($parts[1]);
$today_date = date("d F Y");
?>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@600;700&family=Montserrat:wght@300;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    :root {
        --divine-gold: #c5a059;
        --holy-white: #f8f9fa;
        --soft-shadow: rgba(0, 0, 0, 0.1);
    }

    body {
        background: #0f172a; /* Deep midnight for contrast */
        margin: 0;
        overflow-x: hidden;
    }

    /* --- SUNRAY ANIMATION --- */
    .sun-rays {
        position: fixed;
        top: -100px; left: -100px;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(197, 160, 89, 0.2) 0%, transparent 70%);
        filter: blur(50px);
        z-index: 0;
        animation: rotateRay 20s infinite linear;
    }

    @keyframes rotateRay {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* --- THE SACRED CONTAINER --- */
    .divine-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
        z-index: 10;
    }

    .verse-altar {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 80px 60px;
        border-radius: 100px 10px 100px 10px; /* Asymmetric Sacred Cut */
        max-width: 800px;
        text-align: center;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        transition: transform 0.3s ease-out;
    }

    .shrine-label {
        font-family: 'Montserrat', sans-serif;
        letter-spacing: 8px;
        color: var(--divine-gold);
        text-transform: uppercase;
        font-size: 0.8rem;
        margin-bottom: 20px;
        display: block;
    }

    .date-chip {
        display: inline-block;
        padding: 5px 20px;
        background: rgba(197, 160, 89, 0.1);
        border: 1px solid var(--divine-gold);
        color: var(--divine-gold);
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 40px;
    }

    /* --- KINETIC TYPOGRAPHY --- */
    .verse-main {
        font-family: 'Cormorant Upright', serif;
        font-size: clamp(2rem, 5vw, 3.5rem);
        color: var(--holy-white);
        line-height: 1.2;
        margin-bottom: 30px;
        font-style: italic;
        text-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .verse-ref {
        font-family: 'Montserrat', sans-serif;
        color: var(--divine-gold);
        font-size: 1.2rem;
        font-weight: 300;
        letter-spacing: 2px;
    }

    /* Decorative Cross */
    .sacred-cross {
        margin-top: 50px;
        color: rgba(255, 255, 255, 0.1);
        font-size: 1.5rem;
    }

    /* Interaction */
    .verse-altar:hover {
        border-color: var(--divine-gold);
        background: rgba(255, 255, 255, 0.05);
    }

</style>

<div class="sun-rays"></div>

<div class="divine-wrapper">
    <div class="verse-altar animate__animated animate__fadeInUp" id="altar">
        <span class="shrine-label">Sacred Heart Shrine</span>
        <div class="date-chip"><?php echo $today_date; ?></div>

        <div class="bible-word-content">
            <h1 class="verse-main">
                “<?php echo $verse_text; ?>”
            </h1>
            <p class="verse-ref">— <?php echo $verse_ref; ?> —</p>
        </div>

        <div class="sacred-cross">
            <i class="fas fa-cross"></i>
        </div>
    </div>
</div>

<script>
    // MAGNETIC EFFECT
    const altar = document.getElementById('altar');
    document.addEventListener('mousemove', (e) => {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
        altar.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
    });

    // Reset position when mouse leaves
    document.addEventListener('mouseleave', () => {
        altar.style.transform = `rotateY(0deg) rotateX(0deg)`;
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>