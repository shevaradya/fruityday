<?php
$activePage = 'contact';
$pageTitle = 'Contact | FruityDay';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/app.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Thanks for reaching out! We will reply soon.'];
    header('Location: ' . url('contact.php'));
    exit;
}

include __DIR__ . '/includes/header.php';
?>

<main class="section">
    <div class="container">
        <div class="contact-header text-center">
            <h1 class="title">Contact Us</h1>
            <p class="subtitle">We'd love to hear from you!</p>
            <p class="contact-intro">
                Whether you have questions about our products, feedback on your experience, or partnership opportunities, our team is here to help.
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-info-card">
                <h3>Get in Touch</h3>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#e66f0a" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                    </svg>
                    <div>
                        <strong>Phone</strong>
                        <p>+62 21 555 1234</p>
                    </div>
                </div>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#e66f0a" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <div>
                        <strong>Email</strong>
                        <p>support@fruityday.com</p>
                    </div>
                </div>

                <h3 style="margin-top:32px;">Our Office</h3>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#e66f0a" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <div>
                        <strong>Address</strong>
                        <p>Jl. Sudirman No. 45, Jakarta, Indonesia</p>
                    </div>
                </div>
                <div class="contact-item">
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="#e66f0a" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <div>
                        <strong>Open Hours</strong>
                        <p>Monday – Friday, 08:00 AM – 05:00 PM</p>
                    </div>
                </div>

            </div>

            <div class="form-card">
                <h3>Send us a Message</h3>
                <?php if ($flash): ?>
                    <div class="alert <?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="4" required></textarea>
                    </div>
                    <button class="btn" type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
