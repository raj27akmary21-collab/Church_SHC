<?php include __DIR__ . '/includes/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,700;1,600&family=Outfit:wght@100;400;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --crimson: #7f1d1d;
        --gold: #d4af37;
        --dark: #020617;
        --glass: rgba(255, 255, 255, 0.03);
    }

    * { cursor: default; }

    body {
        margin: 0;
        padding: 0;
        font-family: 'Outfit', sans-serif;
        background-color: var(--dark);
        color: #fff;
        overflow-x: hidden;
    }

    /* --- OUT OF CONTROL: Animated Mesh Background --- */
    .bg-mesh {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at 0% 0%, #1e1b4b 0%, transparent 50%),
                    radial-gradient(circle at 100% 100%, #7f1d1d 0%, transparent 50%);
        filter: blur(80px);
        z-index: -1;
        opacity: 0.5;
        animation: meshMove 20s infinite alternate;
    }

    @keyframes meshMove {
        0% { transform: scale(1) translate(0,0); }
        100% { transform: scale(1.2) translate(5%, 5%); }
    }

    /* --- CINEMATIC HERO --- */
    .hero {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        perspective: 1000px;
    }

    .hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(4rem, 12vw, 8rem);
        margin: 0;
        line-height: 0.8;
        background: linear-gradient(to bottom, #fff, var(--gold));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: heroReveal 2s cubic-bezier(0.77, 0, 0.175, 1);
    }

    @keyframes heroReveal {
        0% { transform: rotateX(-90deg); opacity: 0; filter: blur(20px); }
        100% { transform: rotateX(0); opacity: 1; filter: blur(0); }
    }

    /* --- THE GLASS BOXES --- */
    .content-wrapper {
        max-width: 1200px;
        margin: -10vh auto 100px;
        padding: 0 20px;
    }

    .glass-panel {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 40px;
        padding: 80px 60px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .glass-panel:hover {
        border-color: var(--gold);
        transform: scale(1.01);
    }

    /* --- OUT OF CONTROL: Mission Grid --- */
    .grid-pro {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 100px;
    }

    .card-3d {
        background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
        padding: 50px 30px;
        border-radius: 30px;
        text-align: center;
        border: 1px solid rgba(255,255,255,0.05);
        transition: all 0.5s ease;
        position: relative;
        overflow: hidden;
    }

    .card-3d:hover {
        background: var(--crimson);
        transform: translateY(-20px) rotateY(10deg);
        box-shadow: -20px 20px 50px rgba(0,0,0,0.5);
    }

    .card-3d i {
        font-size: 3rem;
        color: var(--gold);
        margin-bottom: 20px;
        transition: 0.5s;
    }

    .card-3d:hover i {
        color: #fff;
        transform: scale(1.2) rotate(360deg);
    }

    /* --- PROFILE BLADE --- */
    .minister-blade {
        display: flex;
        background: #fff;
        color: #000;
        border-radius: 50px;
        overflow: hidden;
        margin-top: 100px;
        height: 450px;
        transition: 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .minister-blade:hover {
        transform: scale(1.02);
        box-shadow: 0 0 80px rgba(212, 175, 55, 0.3);
    }

    .blade-img {
        flex: 1;
        background: url("images/priest.jpg") center/cover no-repeat;
        clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);
        transition: 1s;
    }

    .minister-blade:hover .blade-img {
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
    }

    .blade-content {
        flex: 1.2;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* --- TEXT ANIMATION --- */
    .reveal-text {
        opacity: 0;
        transform: translateY(30px);
        transition: 1s all ease;
    }

    .reveal-text.active {
        opacity: 1;
        transform: translateY(0);
    }

</style>

<div class="bg-mesh"></div>

<section class="hero">
    <div class="animate__animated animate__fadeIn">
        <p style="letter-spacing: 10px; font-weight: 100; margin-bottom: 20px;">ESTABLISHED 1951</p>
        <h1>SACRED HEART<br><span style="font-style: italic;">  SHRINE</span></h1>
    </div>
</section>

<div class="content-wrapper">
    <div class="glass-panel animate__animated animate__fadeInUp">
        <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 40px;">
            <div style="width: 50px; height: 2px; background: var(--gold);"></div>
            <h2 style="font-family: 'Cormorant Garamond'; font-size: 3rem; margin: 0;">Our Sanctuary</h2>
        </div>
        <p style="font-size: 1.4rem; line-height: 1.8; font-weight: 300; color: #b13a0b;">
            Experience a place where <span style="color: var(--gold); font-weight: 600;">Faith</span> transcends boundaries. 
            Sacred Heart Shrine stands as a lighthouse of spiritual resilience, guiding the youth of 
            Tirupattur towards a life of higher purpose and communal harmony.
        </p>
    </div>

    <div class="grid-pro">
        <div class="card-3d">
            <i class="fas fa-dove"></i>
            <h3>Peace</h3>
            <p>Cultivating an inner sanctuary of silence and prayer.</p>
        </div>
        <div class="card-3d">
            <i class="fas fa-heart"></i>
            <h3>Service</h3>
            <p>Living out the gospel through radical acts of kindness.</p>
        </div>
        <div class="card-3d">
            <i class="fas fa-church"></i>
            <h3>Unity</h3>
            <p>A home for everyone, regardless of their journey.</p>
        </div>
    </div>

    <div class="minister-blade">
        <div class="blade-img"></div>
        <div class="blade-content">
            <h4 style="color: var(--crimson); font-weight: 900; letter-spacing: 2px;">CAMPUS MINISTER</h4>
            <h2 style="font-family: 'Cormorant Garamond'; font-size: 3.5rem; margin: 10px 0;">Rev. Fr. Xavier</h2>
            <p style="color: #64748b; font-size: 1.1rem; border-left: 3px solid var(--gold); padding-left: 20px;">
                "Leading with a heart of service, we aim to transform lives through the power of prayer and education."
            </p>
        </div>
    </div>
</div>

<div style="text-align: center; padding: 100px 20px; background: rgba(212, 5, 5, 0.02);">
    <h2 class="animate__animated animate__pulse animate__infinite" style="font-family: 'Cormorant Garamond'; font-size: 2.5rem; color: var(--gold);">
        “Faith, Service and Love — The Heart of Our Community”
    </h2>
</div>

<script>
    window.addEventListener('scroll', () => {
        const reveals = document.querySelectorAll('.reveal-text');
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const revealTop = el.getBoundingClientRect().top;
            if (revealTop < windowHeight - 100) {
                el.classList.add('active');
            }
        });
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>