<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
    <main class="contact-page contact-us-page">
        <section class="contact-hero" aria-labelledby="contact-title">
            <div class="container contact-hero-grid">
                <div class="contact-hero-copy">
                    <h1 id="contact-title"><?php the_title(); ?></h1>
                    <p>Have questions about our programs or enrollment? We’d love to hear from you.</p>
                </div>
                <div class="contact-hero-media">
                    <img src="<?php echo esc_url(get_theme_file_uri('/assets/contact-hero.jpg')); ?>" alt="" width="1800" height="750" />
                </div>
            </div>
        </section>

        <section class="contact-main" aria-labelledby="contact-form-title">
            <div class="container contact-card">
                <div class="contact-form-area" data-success-redirect="<?php echo esc_url(home_url('/contact-us/thank-you/')); ?>">
                    <header class="contact-form-header">
                        <h2 id="contact-form-title">Send Us a Message</h2>
                    </header>
                    <?php the_content(); ?>
                </div>

                <aside class="contact-info-panel" aria-labelledby="contact-info-title">
                    <h2 id="contact-info-title">Contact Details</h2>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <span class="contact-info-icon contact-info-orange"><i class="ri-phone-line" aria-hidden="true"></i></span>
                            <div>
                                <h3>Phone</h3>
                                <a href="tel:+18254384482">(825) 438-4482</a>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-icon contact-info-teal"><i class="ri-mail-line" aria-hidden="true"></i></span>
                            <div>
                                <h3>Email</h3>
                                <a href="mailto:hello@bfuacademy.ca">hello@bfuacademy.ca</a>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="ri-map-pin-line" aria-hidden="true"></i></span>
                            <div>
                                <h3>Address</h3>
                                <p>505 4th Ave SW<br />Calgary, AB T2P 0J8</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <span class="contact-info-icon contact-info-yellow"><i class="ri-time-line" aria-hidden="true"></i></span>
                            <div>
                                <h3>Hours</h3>
                                <p>Monday–Friday<br />6:30 a.m.–6:00 p.m.</p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </main>
<?php endwhile; ?>

<?php get_footer(); ?>
