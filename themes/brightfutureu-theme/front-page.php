<?php get_header(); ?>

<main>
    <section class="hero home-hero" style="--hero-image: url('<?php echo esc_url(get_theme_file_uri('/assets/hero-banner-2.jpg')); ?>');">
        <div class="hero-copy">
            <h1>Start the New Year with 3 Months of <span>FREE Daycare Tuition!</span></h1>
            <p>Give your little one a bright start at Bright Future U Early Learning Academy! Register and start daycare this January to enjoy your first three months tuition-free, with total savings of $978.75..</p>
            <div class="hero-actions">
                <a class="button" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Register Now</a>
                <!-- <a class="button button-outline" href="#programs">View Programs</a> -->
            </div>
            <div class="award">
                <img src="<?php echo esc_url(get_theme_file_uri('/assets/award.png')); ?>" alt="Consumer Choice Award 2026" />
                <div>
                    <strong>Consumer Choice Award 2026</strong>
                    <span>Southern Alberta</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section-brand" aria-label="Program highlights">
        <div class="brand-item">
            <span><img src="<?php echo get_theme_file_uri('/assets/icon-care.svg') ?>" alt="" /></span>
            <p>Licensed Alberta Child Care</p>
        </div>
        <div class="brand-item">
            <span><img src="<?php echo get_theme_file_uri('/assets/align-justify.svg') ?>" alt="" /></span>
            <p>Full-day Program</p>
        </div>
        <div class="brand-item">
            <span><img src="<?php echo get_theme_file_uri('/assets/icon-ratio.svg') ?>" alt="" /></span>
            <p>Low Teacher-to-Child Ratio</p>
        </div>
        <div class="brand-item">
            <span><img src="<?php echo get_theme_file_uri('/assets/icon-playground.svg') ?>" alt="" /></span>
            <p>Flexible Full &amp; Part-Time Programs</p>
        </div>
    </section>

    <section class="about section-band" id="about">
        <div class="container two-col">
            <div>
                <p class="eyebrow">About Bright Future U</p>
                <h2>Why Parents Choose Bright Future U</h2>
                <ul class="check-list">
                    <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Play-Based Learning</li>
                    <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Quality Christian-Based Childcare Centre</li>
                    <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Safe &amp; Nurturing Environment</li>
                    <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Small Class Sizes</li>
                    <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Flexible Care Options</li>
                </ul>
                <p class="muted">At Bright Future U Early Learning, we offer high-quality early education and care for
                    children ages 0 to 6.</p>
            </div>
            <img class="rounded-media" src="<?php echo get_theme_file_uri('/assets/about-intro.png') ?>" alt="Child playing in a bright classroom tunnel" />
        </div>
    </section>

    <section class="video-feature" id="tour">
        <div class="container feature-card">
            <div>
                <h2>See Bright Future U in Action</h2>
                <p>Take a look inside our classrooms, activities, and nurturing learning environment.</p>
                <a class="button" href="#contact">Virtual Tour</a>
            </div>
            <div class="video-thumb">
                <img src="<?php echo get_theme_file_uri('/assets/video.jpg') ?>" alt="Teacher working with children at a classroom table" />
                <button class="video-play" type="button" aria-label="Play virtual tour video"
                    data-video-url="https://www.youtube.com/embed/qvI9dQvm3SU?si=iwsRa55Yt_b7j004">
                    <span></span>
                </button>
            </div>
        </div>
    </section>

    <section class="programs" id="programs">
        <div class="container">
            <div class="section-heading">
                <h2>Our Programs</h2>
                <p>Discover a lifetime of learning at Bright Future U Early Learning Academy Child Care.</p>
            </div>
            <div class="program-grid">
                <article class="program-card">
                    <img src="<?php echo get_theme_file_uri('/assets/program-infant.svg') ?>" alt="" />
                    <h3>Infant</h3>
                    <p>12 to 18 months old</p>
                    <a class="program-cta" href="<?php echo esc_url(home_url('/programs/infant/')); ?>">Learn more <i class="ri-arrow-right-line"
                            aria-hidden="true"></i></a>
                </article>
                <article class="program-card">
                    <img src="<?php echo get_theme_file_uri('/assets/program-toddler.svg') ?>" alt="" />
                    <h3>Toddler</h3>
                    <p>19 months - 2 years old</p>
                    <a class="program-cta" href="<?php echo esc_url(home_url('/programs/toddler/')); ?>">Learn more <i class="ri-arrow-right-line"
                            aria-hidden="true"></i></a>
                </article>
                <article class="program-card">
                    <img src="<?php echo get_theme_file_uri('/assets/program-preschool.svg') ?>" alt="" />
                    <h3>Preschool</h3>
                    <p>3 to 4 years old</p>
                    <a class="program-cta" href="<?php echo esc_url(home_url('/programs/preschool/')); ?>">Learn more <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </article>
                <article class="program-card">
                    <img src="<?php echo get_theme_file_uri('/assets/program-kindergarten.svg') ?>" alt="" />
                    <h3>Kindergarten</h3>
                    <p>Ages 5 and 6</p>
                    <a class="program-cta" href="<?php echo esc_url(home_url('/programs/kindergarten/')); ?>">Learn more <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </article>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container cta-card">
            <div>
                <h2>Ready to Visit Bright Future U?</h2>
                <p>Schedule a tour today.</p>
            </div>
            <div class="cta-actions">
                <a class="button" href="<?php echo esc_url(home_url('/book-a-tour/')); ?>">Book a Tour</a>
                <a class="button button-light" href="tel:8254384482">Call Us</a>
            </div>
            <ul>
                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>No obligation</li>
                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Meet our Teachers</li>
                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Ask Questions</li>
                <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>See our classrooms</li>
            </ul>
        </div>
    </section>

    <section class="testimonials">
        <div class="container">
            <div class="section-heading">
                <h2>What Parents Say</h2>
                <p>Hear from families who have experienced the LittleMinds difference.</p>
            </div>
            <div class="testimonial-grid">
                <!-- Elfsight Google Reviews | BFU Google Reviews -->
                <script src="https://static.elfsight.com/platform/platform.js" async></script>
                <div class="elfsight-app-52872b35-2120-4747-91c0-fca02c038962" data-elfsight-app-lazy></div>
            </div>
        </div>
    </section>
    
    <!-- Annoucement Section -->
    <section class="events announcement-poster" aria-labelledby="announcement-title">
        <div class="container">
            <div class="section-heading">
                <h2 id="announcement-title">Events &amp; Announcement</h2>
            </div>
            <div class="announcement-grid">
                <article class="announcement-card">
                    <h3>Start the New Year with 3 Months of FREE Daycare Tuition!</h3>
                    <div class="announcement-copy">
                        <p>Give your little one a bright start at Bright Future U Early Learning Academy! Register and start daycare this January to enjoy your first three months tuition-free, with total savings of <strong>$978.75</strong>.</p>
                        <p>Present this promotional poster at our centre to redeem the offer.</p>
                        <p class="announcement-terms">Offer applies to children who register and start daycare in January.</p>
                    </div>
                    <a class="announcement-cta" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                        Register Now
                        <img src="<?php echo esc_url(get_theme_file_uri('/assets/announcement-arrow-right.svg')); ?>" alt="" width="24" height="23.5563" aria-hidden="true" />
                    </a>
                </article>
                <a class="announcement-image" href="<?php echo esc_url(get_theme_file_uri('/assets/promotional-poster.jpg')); ?>" aria-label="View announcement poster in full size" aria-haspopup="dialog" aria-controls="announcement-image-dialog">
                    <img src="<?php echo esc_url(get_theme_file_uri('/assets/promotional-poster.jpg')); ?>" alt="Bright Future U: Register now for the first three months tuition free, with $978.75 total tuition savings. Bring this poster to the centre to redeem the promotion for children starting daycare in January." width="237" height="316" loading="lazy" />
                </a>
            </div>
        </div>
    </section>

    <dialog class="announcement-dialog" id="announcement-image-dialog" aria-label="Announcement poster">
        <button class="announcement-dialog-close" type="button" aria-label="Close announcement poster" autofocus>&times;</button>
        <img src="<?php echo esc_url(get_theme_file_uri('/assets/promotional-poster.jpg')); ?>" alt="Bright Future U promotional poster: first three months tuition free for children registering and starting daycare in January, with $978.75 total tuition savings. Present this poster at the centre to redeem the offer." loading="lazy" />
    </dialog>

    <!-- <section class="blog" id="blog">
        <div class="container">
            <div class="row-heading">
                <h2>Blog</h2><a href="#">View All Articles <i class="ri-arrow-right-line"></i></a>
            </div>
            <div class="blog-grid">
                <article class="blog-card">
                    <img src="<?php echo get_theme_file_uri('/assets/blog-1.jpg')?>" alt="" />
                    <div>
                        <h3>5 Ways Play Builds Early Literacy</h3>
                        <p class="mb-20">Foundational skills for reading, writing, and much more.</p>
                        <a class="blog-cta" href="#">Learn More <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </article>
                <article class="blog-card"><img src="<?php echo get_theme_file_uri('/assets/blog-2.jpg') ?>" alt="" />
                    <div>
                        <h3>Preparing Your Child for Kindergarten</h3>
                        <p class="mb-20">Practical skills for routines, confidence, and school day steps.</p><a class="blog-cta"
                            href="#">Learn More <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </article>
                <article class="blog-card"><img src="<?php echo get_theme_file_uri('/assets/blog-3.jpg') ?>" alt="" />
                    <div>
                        <h3>Choosing the Right Preschool</h3>
                        <p class="mb-20">What to look for when choosing a nurturing early learning program.</p><a class="blog-cta"
                            href="#">Learn More <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section> -->

    <section class="faq-map">
        <div class="container faq-map-grid">
            <div>
                <div class="section-heading">
                    <h2>Frequently Asked Questions</h2>
                    <p>Find answers to common questions about our program and services.</p>
                </div>
                <div class="accordion">

                    <button type="button">
                        <span class="accordion-question">What are your hours of operation?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">We are open Monday through Friday from 6:30am to 6:00pm.</span>
                    </button>

                    <button type="button">
                        <span class="accordion-question">What age range of children do you care for?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">We care for children from 12 months to 6 years old.</span>
                    </button>
                    <button type="button" class="is-open_">
                        <span class="accordion-question">Do you offer part-time care?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">Yes, we offer part-time care options for families who need it.</span>
                    </button>
                    <button type="button">
                        <span class="accordion-question">What is the monthly tuition rate?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">
                            Full-time students: $326.25 (flat rate)<br>
                            Part-time students: $230 (flat rate)
                        </span>
                    </button>
                    <button type="button">
                        <span class="accordion-question">Are there any additional fees?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">
                            Yes, the following fees apply:<br>
                            Registration Fee: $100 (one-time fee)<br>
                            Deposit: $250
                        </span>
                    </button>
                    <button type="button">
                        <span class="accordion-question">Are meals provided?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">
                            No, meals are not provided. Parents are asked to pack healthy snacks and lunch for their child each day.
                        </span>
                    </button>
                    <button type="button">
                        <span class="accordion-question">How do you communicate with parents?</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                        <span class="accordion-answer">
                            We use the Brightwheel app to send updates and communicate with parents throughout the day.
                        </span>
                    </button>
                </div>
            </div>
            <div>
                <div class="section-heading">
                    <h2>Our Locations</h2>
                    <p>Get directions</p>
                </div>
                <iframe class="map" title="Google map showing Bright Future U location in Calgary"
                    src="https://www.google.com/maps?q=505%204th%20Ave%20SW%2C%20Calgary%2C%20AB%20T2P%200J8%2C%20Canada&output=embed"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </section>
</main>

<div class="video-modal" id="video-modal" aria-hidden="true">
    <div class="video-modal-backdrop" data-video-close></div>
    <div class="video-modal-dialog" role="dialog" aria-modal="true" aria-label="Bright Future U virtual tour video">
        <button class="video-modal-close" type="button" aria-label="Close video" data-video-close>
            <i class="ri-close-line" aria-hidden="true"></i>
        </button>
        <div class="video-modal-frame" data-video-frame></div>
    </div>
</div>


<?php get_footer(); ?>
