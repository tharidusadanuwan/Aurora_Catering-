<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foods</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<section class="hero-section">
    <div class="container">

        <h2 class="text-center">Contact Us</h2>
        <p class="text-center contact-subtitle">
            We'd love to hear from you. Get in touch with us anytime.
        </p>

        <div class="contact-wrapper">

            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Contact Information</h3>

                <p>📍 <strong>Location:</strong> Sri Lanka</p>
                <p>📞 <strong>Phone:</strong> +94 77 123 4567</p>
                <p>✉️ <strong>Email:</strong> AuroraCatering@foodorder.lk</p>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3>Send Us a Message</h3>

                <form method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn-form">Send Message</button>
                </form>
            </div>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
