<?php get_header();

while (have_posts()) {
    the_post(); ?>

     <main class="program-page program-page-toddler">
      <section class="program-hero" data-node-id="385:1484" data-name="Header">
        <div class="container program-hero-grid">
          <div class="program-hero-copy">
            <div class="program-age-row">
              <span class="program-icon-bubble"><i class="ri-user-heart-line" aria-hidden="true"></i></span>
              <span class="program-age-pill">19-35 months</span>
            </div>
            <h1><span>Toddler</span> Program</h1>
            <p>A safe, engaging, and play-based environment where toddlers build confidence, develop independence, strengthen communication skills, and explore the world through hands-on learning and meaningful play.</p>
          </div>
          <div class="program-hero-media" aria-hidden="true">
            <picture>
              <source media="(max-width: 700px)" srcset="<?php echo esc_url(get_theme_file_uri('/assets/program-toddler-banner-mobile.jpg')); ?>" />
              <img src="<?php echo esc_url(get_theme_file_uri('/assets/program-toddler-banner.jpg')); ?>" alt="" />
            </picture>
          </div>
        </div>
      </section>

      <section class="section-brand" aria-label="Program highlights">
        <div class="brand-item">
          <span><img src="<?php echo esc_url(get_theme_file_uri('/assets/icon-care.svg')); ?> " alt="" /></span>
          <p>Licensed Alberta Child Care</p>
        </div>
        <div class="brand-item">
          <span><img src="<?php echo esc_url(get_theme_file_uri('/assets/align-justify.svg')); ?>" alt="" /></span>
          <p>Full-day Program</p>
        </div>
        <div class="brand-item">
          <span><img src="<?php echo esc_url(get_theme_file_uri('/assets/icon-ratio.svg')); ?>" alt="" /></span>
          <p>Low Teacher-to-Child Ratio</p>
        </div>
        <div class="brand-item">
          <span><img src="<?php echo esc_url(get_theme_file_uri('/assets/icon-playground.svg')); ?>" alt="" /></span>
          <p>Flexible Full &amp; Part-Time Programs</p>
        </div>
      </section>

      <section class="program-focus" data-node-id="385:1534" data-name="Seaction - Programs">
        <div class="container program-focus-grid">
          <div>
            <h2>Key Developmental Focus</h2>
            <div class="focus-card-grid">
              <article class="focus-card focus-card-purple">
                <span class="focus-icon"><i class="ri-eye-line" aria-hidden="true"></i></span>
                <h3>Exploration &amp; Curiosity</h3>
                <p>Learning through play and discovery</p>
              </article>
              <article class="focus-card focus-card-orange">
                <span class="focus-icon"><i class="ri-service-line" aria-hidden="true"></i></span>
                <h3>Social Skills &amp; Independence</h3>
                <p>Learning through play and discovery</p>
              </article>
              <article class="focus-card focus-card-teal">
                <span class="focus-icon"><i class="ri-user-settings-line" aria-hidden="true"></i></span>
                <h3>Gross &amp; Fine Motor Skills</h3>
                <p>Walking, climbing, and coordination</p>
              </article>
              <article class="focus-card focus-card-yellow">
                <span class="focus-icon"><i class="ri-bear-smile-line" aria-hidden="true"></i></span>
                <h3>Early Communication</h3>
                <p>Speaking, listening, and following instructions</p>
              </article>
            </div>
          </div>
          <aside class="program-cta-panel">
            <h2>Give Your Child a Caring Start</h2>
            <p>Don't miss the opportunity to provide your child with high-quality early childhood education. Enroll them in Bright Future U Early Learning Academy and watch them grow with confidence.</p>
            <h3>Ready to Visit Bright Future U?</h3>
            <p>Visit our classrooms, meet our caring educators, and discover how our Toddler Program encourages curiosity, independence, communication, and confidence through play-based learning.</p>
            <div class="program-panel-actions">
              <a class="button" href="<?php echo esc_url(home_url('/book-a-tour/')); ?>">Book a Tour <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
              <a class="button button-outline" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact Us <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            </div>
          </aside>
        </div>
      </section>

      <section class="program-why" data-node-id="385:1576" data-name="Seaction - Programs">
        <div class="container program-why-grid">
          <div class="program-why-copy">
            <h2>Why This Program</h2>
            <p>Toddlers are naturally curious and eager to explore. Our program encourages independence, creativity, language development, and social skills through hands-on activities, guided play, and caring support. Every day is designed to build confidence while helping children reach important developmental milestones.</p>
            <h3>A Day in Our Toddlers Classroom</h3>
            <ul class="program-check-grid">
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Morning Welcome</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Outdoor Exploration</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Creative Play</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Nap Time</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Music &amp; Movement</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Story Time</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Snack Time</li>
              <li><i class="ri-checkbox-circle-fill" aria-hidden="true"></i>Group Activities</li>
            </ul>
          </div>
          <img class="program-why-image" src="<?php echo esc_url(get_theme_file_uri('/assets/why-this-program-toddler.jpg')); ?>" alt="Toddlers learning through guided play in a classroom" />
        </div>
      </section>

      <section class="program-awards" data-node-id="385:1611" data-name="Section-Marketing">
        <div class="container awards-card">
          <div class="award-item">
            <img src="<?php echo esc_url(get_theme_file_uri('/assets/about-award.png')); ?>" alt="Consumer Choice Award 2026 Southern Alberta" />
            <div>
              <h2>Consumer<br />Choice Award 2026</h2>
              <p>Proud recipient of the 2026 Consumer Choice Award for Child Care in Southern Alberta</p>
            </div>
          </div>
          <div class="award-item license-item">
            <span class="icon-bubble"><img src="<?php echo esc_url(get_theme_file_uri('/assets/icon-shield-check.svg')) ?>" alt="" /></span>
            <div>
              <h2>Licensed Child Care</h2>
              <p>Bright Future U is licensed and approved by Alberta Child Care</p>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php }
get_footer();  ?>
