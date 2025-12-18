<?php
$activePage = 'about';
$pageTitle = 'About | FruityDay';
require_once __DIR__ . '/config/app.php';
include __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="about-header text-center">
            <h1 class="title">About Us</h1>
            <p class="subtitle">Discover the story behind FruityDay</p>
        </div>

        <div class="about-grid">
            <div class="about-content">
                <h2 class="title" style="font-size:32px;">Our Story</h2>
                <p>
                    FruityDay was born from a simple idea: healthy should taste incredible. We cold-press real fruits to
                    capture their vitamins, aroma, and natural sweetness—nothing artificial.
                </p>
                <p>
                    Founded in 2020, we started as a small juice bar in Jakarta with a passion for creating the freshest,
                    most delicious juices possible. Today, we deliver our cold-pressed juices across Indonesia, bringing
                    wellness and joy to thousands of customers every day.
                </p>

                <div class="mission-vision">
                    <div class="mv-card">
                        <span class="tagline">Mission</span>
                        <p>To make wellness effortless with ready-to-drink juices that fuel energy, immunity, and joy.</p>
                    </div>
                    <div class="mv-card">
                        <span class="tagline">Vision</span>
                        <p>A world where choosing health is as easy and exciting as grabbing your favorite FruityDay bottle.</p>
                    </div>
                </div>
            </div>

            <div class="about-image">
                <img src="<?= asset('assets/img/about.jpg') ?>" alt="FruityDay team">
            </div>
        </div>

        <div class="values-section">
            <h2 class="title text-center">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <h4>100% Natural</h4>
                    <p>No preservatives, no artificial flavors—just pure fruit goodness.</p>
                </div>
                <div class="value-card">
                    <h4>Cold-Pressed</h4>
                    <p>Our unique process preserves vitamins and enzymes for maximum health benefits.</p>
                </div>
                <div class="value-card">
                    <h4>Sustainable</h4>
                    <p>We source locally and use eco-friendly packaging to protect our planet.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
