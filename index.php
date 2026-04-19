<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script type="module" src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://cdn.jsdelivr.net/npm/ionicons@latest/dist/ionicons/ionicons.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <link rel="shortcut icon" href="./Assets/images//favicon/android-chrome-192x192.png" type="image/x-icon">
  <link rel="shortcut icon" href="./Assets/images//favicon/android-chrome-512x512.png" type="image/x-icon">
  <link rel="shortcut icon" href="./Assets/images//favicon/apple-touch-icon.png" type="image/x-icon">
  <link rel="shortcut icon" href="./Assets/images//favicon/favicon-16x16.png" type="image/x-icon">
  <link rel="shortcut icon" href="./Assets/images//favicon/favicon-32x32.png" type="image/x-icon">
  <link rel="shortcut icon" href="./Assets/images//favicon/favicon.ico" type="image/x-icon">
  <title>Home - SAMI IRSHAD Installation & Maintenance</title>
  <link rel="stylesheet" href="./Assets/css/style.css">
</head>

<body>

  <!-- Header  -->

  <header class="header" data-header>
    <div class="container">
      <div class="overlay" data-overlay></div>

      <a href="#">
        <h1 id="logo" class="logo">Sami Irshad <span class="logo-internel-text">Interiors</span></h1>
      </a>

      <nav class="navbar" data-navbar>
        <div class="navbar-top">
          <a href="#" class="logo">Sami Irshad <span class="logo-internel-text">Interiors</span></a>

          <button
            class="nav-close-btn"
            aria-label="Close Menu"
            data-nav-close-btn>
            <ion-icon name="close-outline"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">
          <li class="navbar-item">
            <a href="#home" class="navbar-link" data-navbar-link>Home</a>
          </li>

          <li class="navbar-item">
            <a href="#about" class="navbar-link" data-navbar-link>About</a>
          </li>

          <li class="navbar-item">
            <a href="#services" class="navbar-link" data-navbar-link>Services</a>
          </li>

          <li class="navbar-item">
            <a href="#features" class="navbar-link" data-navbar-link>Features</a>
          </li>

          <li class="navbar-item">
            <a href="#testimonial" class="navbar-link" data-navbar-link>Testimonial</a>
          </li>

          <li class="navbar-item">
            <a href="./pages/team.php" class="navbar-link" data-navbar-link>Team</a>
          </li>
        </ul>
      </nav>

      <a href="#contact" class="btn">
        <ion-icon name="chevron-forward-outline" aria-hidden="true"></ion-icon>

        <span>Contact us</span>
      </a>

      <button class="nav-open-btn" aria-label="Open Menu" data-nav-open-btn>
        <ion-icon name="menu-outline"></ion-icon>
      </button>
    </div>
  </header>

  <!-- Main Section  -->
  <main>
    <section class="hero" id="home">
      <div class="container">
        <div class="hero-content" data-aos="fade-right" data-aos-delay="300">
          <p class="hero-subtitle">We are Home Installation & Maintenance Experts from the UAE</p>

          <h2 class="h2 hero-title">Transforming Spaces with Expertise and Precision</h2>

          <p class="hero-text">
            Your Trusted Partner for Ceilings, Partitions, and Professional Installations
          </p>

          <a href="./pages/works_in.php"> <button class="btn">Our Communities</button></a>
        </div>

        <figure class="hero-banner" data-aos="fade-up" data-aos-delay="500">
          <img
            src="./Assets/images/bg1.png"
            width="694"
            height="529"
            loading="lazy"
            alt="hero-banner"
            class="w-100 banner-animation" />
        </figure>
      </div>
    </section>

    <!-- 
        - #ABOUT
      -->

    <section class="section about" id="about">
      <div class="container">
        <figure class="about-banner" data-aos="fade-right" data-aos-delay="400">
          <img
            src="./Assets/images/about.jpg"
            width="700"
            height="532"
            loading="lazy"
            alt="about banner"
            class="w-100 banner-animation"
            style="border-radius: 12px;" />
        </figure>

        <div class="about-content" data-aos="fade-up" data-aos-delay="600">
          <h2 class="h2 section-title underline">Why Sami Irshad Interiors</h2>

          <p class="about-text">
            Sami Irshad Interiors Installation & Maintenance, where innovation meets craftsmanship. Our website is designed to provide you with a seamless and exceptional experience, showcasing our expertise in ceilings, partitions, and maintenance solutions. Explore our services, browse our latest projects, and learn how we bring professionalism and quality to every project. Stay connected with us.
          </p>

          <p class="about-text">
            contact us through our below contact form, and follow us on social media for updates and offers. Your satisfaction is our priority—let's build something extraordinary together.
          </p>

          <ul class="stats-list">
            <li class="stats-card" data-aos="fade-up" data-aos-delay="400">
              <p class="h3 stats-title">5000+</p>

              <p class="stats-text">Happy Clients</p>
            </li>

            <li class="stats-card" data-aos="fade-up" data-aos-delay="500">
              <p class="h3 stats-title">500+</p>

              <p class="stats-text">Home Installations</p>
            </li>

            <li class="stats-card" data-aos="fade-up" data-aos-delay="600">
              <p class="h3 stats-title">3+</p>

              <p class="stats-text">Branches</p>
            </li>
          </ul>
        </div>
      </div>
    </section>

    <!-- 
        - #SERVICE
      -->

    <section class="section service" id="services">
      <div class="container">
        <h2 class="h2 section-title underline" data-aos="fade-up" data-aos-delay="300">Our Services</h2>

        <ul class="service-list">
          <li data-aos="fade-up" data-aos-delay="400">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="brush-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Painting</h3>

              <p class="text">
                Professional painting services for interiors and exteriors.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="500">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="build-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Plumbing</h3>

              <p class="text">
                Comprehensive plumbing solutions, including installations and repairs.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="600">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="bulb-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Electric Work</h3>

              <p class="text">
                Electrical services such as wiring, repairs, and installations.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="700">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="hammer-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Handyman</h3>

              <p class="text">
                General repair and maintenance tasks for homes and offices.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="800">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="thermometer-outline"></ion-icon>
              </div>

              <h3 class="h3 title">A/C Services</h3>

              <p class="text">
                Air conditioning installation, maintenance, and repair.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="900">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="grid-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Tiles Work</h3>

              <p class="text">
                Tiling services for floors, walls, and other surfaces.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="1000">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="home-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Indoor Works</h3>

              <p class="text">
                Interior projects including furniture, fittings, and renovations.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="1100">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="construct-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Renovation</h3>

              <p class="text">
                Remodeling Redesigning and upgrading existing structures
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="1200">
            <div class="service-card">
              <div class="card-icon">
                <ion-icon name="layers-outline"></ion-icon>
              </div>

              <h3 class="h3 title">Extensions</h3>

              <p class="text">
                Construction of new extensions to existing buildings.
              </p>

              <button class="card-btn" aria-label="Show More">
                <ion-icon name="chevron-forward-outline"></ion-icon>
              </button>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- 
        - #FEATURES
      -->

    <section class="section features" id="features">
      <div class="container">
        <h2 class="h2 section-title underline" data-aos="fade-up" data-aos-delay="300">Our Features</h2>

        <ul class="features-list">
          <li data-aos="fade-up" data-aos-delay="300">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="shield-checkmark-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Durable Materials</h3>

                <p class="text">
                  Built with long-lasting and high-quality materials for reliability.
                </p>
              </div>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="400">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="color-palette-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Modern Aesthetics</h3>

                <p class="text">
                  Stylish and contemporary designs for a visually appealing finish.
                </p>
              </div>
            </div>
          </li>


          <li data-aos="fade-up" data-aos-delay="500">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="timer-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Quick Installation</h3>

                <p class="text">
                  Fast and efficient setup to save time.
                </p>
              </div>
            </div>
          </li>


          <li data-aos="fade-up" data-aos-delay="600">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="home-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Enhanced Comfort</h3>

                <p class="text">
                  Features that maximize convenience and livability.
                </p>
              </div>
            </div>
          </li>
        </ul>

        <figure class="features-banner" data-aos="fade-up" data-aos-delay="400">
          <img
            src="./Assets/images/features.jpg"
            width="369"
            height="318"
            loading="lazy"
            alt="Features Banner"
            class="w-100 banner-animation" />
        </figure>

        <ul class="features-list">
          <li data-aos="fade-up" data-aos-delay="300">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="options-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Customizable Options</h3>

                <p class="text">
                  Tailored solutions to meet your specific requirements.
                </p>
              </div>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="400">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="construct-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Skilled Craftsmanship</h3>

                <p class="text">
                  Expert workmanship ensuring precision and excellence.
                </p>
              </div>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="500">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="leaf-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Eco-Friendly</h3>

                <p class="text">
                  Sustainable practices and materials for a greener future.
                </p>
              </div>
            </div>
          </li>

          <li data-aos="fade-up" data-aos-delay="600">
            <div class="features-card">
              <div class="icon">
                <ion-icon name="wallet-outline"></ion-icon>
              </div>

              <div class="content">
                <h3 class="h3 title">Affordable Pricing</h3>

                <p class="text">
                  Competitive pricing without compromising quality.
                </p>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- 
        - #Get In Touch
      -->

    <section class="section contact" id="contact">
      <div class="container">
        <h2 class="h2 section-title underline" data-aos="fade-up" data-aos-delay="300">Get In Touch</h2>
        <div class="contact-content">
          <div class="contact-left-side">
            <div class="address details" data-aos="fade-up" data-aos-delay="300">
              <ion-icon name="location"></ion-icon>
              <div class="topic">Address</div>
              <div class="text-one">SAMI IRSHAD FALSE CEILING & LIGHT PARTITIONS INSTALLATION EST UAE</div>
              <!-- <div class="text-two"></div> -->
            </div>
            <div class="phone details" data-aos="fade-up" data-aos-delay="400">
              <ion-icon name="call"></ion-icon>
              <div class="topic">Phone</div>
              <div class="text-one">+971 50 610 6332</div>
              <div class="text-two">+971 58 952 6508</div>
            </div>
            <div class="email details" data-aos="fade-up" data-aos-delay="500">
              <ion-icon name="mail-open"></ion-icon>
              <div class="topic">Email</div>
              <div class="text-one"><a href="mailto:haziqafzal800@gmail.com">haziqafzal800@gmail.com</a></div>
              <!-- <div class="text-two"></div> -->
            </div>
          </div>
          <div class="contact-right-side">
            <div class="topic-text" data-aos="fade-up" data-aos-delay="300">Avail Service</div>
            <p data-aos="fade-up" data-aos-delay="500">If you have any want any work from us or any types of quries related to our services, you can send message from here. It's our pleasure to provide Home Services to you.</p>
            <form action="./Backend/service_request.php" method="POST" data-aos="fade-up" data-aos-delay="700">
              <div class="input-box">
                <input name="name" type="text" placeholder="Enter your name" required>
              </div>
              <div class="input-box">
                <input name="address" type="text" placeholder="Enter your address" required>
              </div>
              <div class="input-box">
                <input name="phone" type="phone" placeholder="Enter your phone number" required>
              </div>
              <div class="input-box">
                <input name="email" type="text" placeholder="Enter your email">
              </div>
              <div class="input-box">
                <select name="service" required>
                  <option value="">Select Service</option>
                  <option value="Painting">Painting</option>
                  <option value="Plumbing">Plumbing</option>
                  <option value="Electric Work">Electric Work</option>
                  <option value="Handyman">Handyman</option>
                  <option value="A/C Services">A/C Services</option>
                  <option value="Tile Work">Tile Work</option>
                  <option value="Indoor Works">Indoor Works</option>
                  <option value="Renovation">Renovation</option>
                  <option value="Extensions">Extensions</option>
                </select>
              </div>
              <div class="input-box message-box">
                <textarea name="query" placeholder="Enter query"></textarea>
              </div>
              <div class="button" data-aos="fade-up" data-aos-delay="600">
                <input type="submit" class="btn" value="Send Now">
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>


    <!-- testimonial section -->

    <section class="section carousel-testimonial" id="testimonial">
      <div class="container">
        <h2 class="h2 section-title underline" data-aos="fade-up" data-aos-delay="300">Clients Testimonials</h2>
        <div class="carousel-inner">
          <!-- Slide 1 -->
          <div class="item">
            <div class="testimonial-box" data-aos="fade-up" data-aos-delay="300">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t1.webp);"></div>
              <div class="text">
                <p>Exceptional work! The attention to detail transformed my interiors. Highly professional and timely...</p>
                <p class="name">Ahmed</p>
                <span class="position">Client</span>
              </div>
            </div>
          </div>
          <!-- Slide 2 -->
          <div class="item">
            <div class="testimonial-box" data-aos="fade-up" data-aos-delay="700">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t2.png);"></div>
              <div class="text">
                <ion-icon name="quote" class="quote-icon"></ion-icon>
                <p>Perfectly aligned tiles with a beautiful finish. The team showed great craftsmanship!...</p>
                <p class="name">Titana maam</p>
                <span class="position">Client</span>
              </div>
            </div>
          </div>
          <!-- Slide 3 -->
          <div class="item">
            <div class="testimonial-box" data-aos="fade-up" data-aos-delay="500">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t1.webp);"></div>
              <div class="text">
                <ion-icon name="quote" class="quote-icon"></ion-icon>
                <p>The team ensured safe and efficient electrical repairs. I couldn't be happier with the results...</p>
                <p class="name">Alexgir</p>
                <span class="position">Client</span>
              </div>
            </div>
          </div>
          <!-- Slide 4 -->
          <div class="item">
            <div class="testimonial-box" data-aos="fade-up" data-aos-delay="600">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t1.webp);"></div>
              <div class="text">
                <ion-icon name="quote" class="quote-icon"></ion-icon>
                <p>Very skilled and courteous staff. They handled my home repairs quickly and exceeded expectations...</p>
                <p class="name">Andrey</p>
                <span class="position">Client</span>
              </div>
            </div>
          </div>
          <!-- Slide 5 -->
          <div class="item" data-aos="fade-up" data-aos-delay="400">
            <div class="testimonial-box">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t1.webp);"></div>
              <div class="text">
                <ion-icon name="quote-outline" class="quote-icon"></ion-icon>
                <p>Fast and reliable plumbing service. Resolved my issue in no time with minimal hassle...</p>
                <p class="name">Aman</p>
                <span class="position">Entrepreneur</span>
              </div>
            </div>
          </div>
          <!-- Slide 6 -->
          <div class="item">
            <div class="testimonial-box" data-aos="fade-up" data-aos-delay="800">
              <img src="./Assets/images/quote.png" alt="quote img">
              <div class="user-img" style="background-image: url(./Assets/images/t2.png);"></div>
              <div class="text">
                <ion-icon name="quote" class="quote-icon"></ion-icon>
                <p>Outstanding service! My AC is running better than ever. The team was knowledgeable and efficient...</p>
                <p class="name">Alahe maam</p>
                <span class="position">Client</span>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-buttons">
          <button data-aos="fade-right" data-aos-delay="300" class="btn" id="prev">Prev</button>
          <button data-aos="fade-up" data-aos-delay="400" class="btn" id="next">Next</button>
        </div>
      </div>
    </section>


    <!-- Find Us Google Map Section  -->

    <section class="google-map" id="googleMap">
      <div class="responsive-map container">
        <h2 class="section-title underline h2" data-aos="fade-up" data-aos-delay="300">Find US</h2>
        <iframe data-aos="fade-up" data-aos-delay="500" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1861093.4530496637!2d52.62905306139492!3d24.348298726411972!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5e48dfb1ab12bd%3A0x33d32f56c0080aa7!2sUnited%20Arab%20Emirates!5e0!3m2!1sen!2s!4v1732733240998!5m2!1sen!2s" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
      </div>
    </section>

  </main>

  <!-- 
    - #FOOTER
  -->

  <footer class="footer">
    <div class="footer-top section">
      <div class="container">
        <div class="footer-brand">
          <a href="#" class="logo">Sami Irshad <span class="logo-internel-text">Interiors</span></a>

          <p class="text">
            Sami Irshad Interiors Installation & Maintenance, where innovation meets craftsmanship. Our website is designed to provide you with a seamless and exceptional experience
          </p>

          <ul class="social-list">
            <li>
              <a target="_blank" href="https://www.facebook.com/share/19XApUyE8o/" class="social-link">
                <ion-icon name="logo-facebook"></ion-icon>
              </a>
            </li>

            <li>
              <a target="_blank" href="https://www.instagram.com/muhammadumar8734/profilecard/?igsh=MTJodmZmZ3d5ZGNkcQ== " class="social-link">
                <ion-icon name="logo-instagram"></ion-icon>
              </a>
            </li>

            <li>
              <a href="https://api.whatsapp.com/send?phone=+971506106332&text=Hello" target="_blank" class="social-link">
                <ion-icon name="logo-whatsapp"></ion-icon>
              </a>
            </li>
          </ul>
        </div>

        <ul class="footer-list">
          <li>
            <p class="footer-list-title">USF links</p>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon> <a style="display: inline-block;" href="#home" class="footer-link">Home</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#about" class="footer-link">About Us</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#services" class="footer-link">Services</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#features" class="footer-link">Features</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#contact" class="footer-link">Contact</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#testimonial" class="footer-link">Testimonial</a>
          </li>
        </ul>

        <ul class="footer-list">
          <li>
            <p class="footer-list-title">Our Services</p>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block; cursor:pointer;" class="footer-link">Painting</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Plumbing</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Electric Work</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Handyman</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Extensions</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Renovation</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Indoor Works</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">Tile Work</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a href="#services" style="display: inline-block;" class="footer-link">A/C Services</a>
          </li>
        </ul>

        <ul class="footer-list">
          <li>
            <p class="footer-list-title">Support</p>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="./pages/faqs.php" class="footer-link">FAQ's</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="./pages/team.php" class="footer-link">Team</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="./pages/feedback.php" class="footer-link">Feedback</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="#googleMap" class="footer-link">Google Map</a>
          </li>

          <li>
            <ion-icon style="display: inline-block; position: relative; top: 4px; background-image: var(--gradient-2); margin-right: 8px; border-radius: 50%; padding: 3px;" name="exit"></ion-icon><a style="display: inline-block;" href="./pages/works_in.php" class="footer-link">Communities</a>
          </li>
        </ul>

        <ul class="footer-list">
          <li>
            <p class="footer-list-title">Contact Us</p>
          </li>

          <li class="footer-item">
            <div class="footer-item-icon">
              <ion-icon name="call"></ion-icon>
            </div>

            <div>
              <a href="#" class="footer-item-link">+971 50 610 6332</a>
              <a href="#" class="footer-item-link">+971 58 952 6508</a>
            </div>
          </li>

          <li class="footer-item">
            <div class="footer-item-icon">
              <ion-icon name="mail"></ion-icon>
            </div>
            <div>
              <a href="mailto:haziqafzal800@gmail.com" class="footer-item-link">haziqafzal800@gmail.com</a>
            </div>
          </li>

          <li class="footer-item">
            <div class="footer-item-icon">
              <ion-icon name="location"></ion-icon>
            </div>

            <address class="footer-item-link">
              SAMI IRSHAD FALSE CEILING & LIGHT PARTITIONS INSTALLATION EST UAE
            </address>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p class="copywrite">&copy; <?= date("Y"); ?> SAMI IRSHAD Installation & Maintenance. All rights reserved.</p>
    </div>
  </footer>


  <!-- 
    - #GO TO TOP
  -->

  <a href="#top" class="go-top active" aria-label="Go To Top" data-go-top>
    <ion-icon name="arrow-up-outline"></ion-icon>
  </a>

  <!-- Whatsapp Button  -->

  <div class="wh-api">
    <div class="wh-fixed whatsapp-pulse">
      <a href="https://api.whatsapp.com/send?phone=+971506106332&text=Hello" target="_blank">
        <button class="wh-ap-btn"></button>
      </a>
    </div>
  </div>

  <!-- Links  -->
  <script src="./Assets/js/script.js"></script>

  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>

  <script>
    const header = document.querySelector("[data-header]");
    const logo = document.getElementById('logo');

    window.addEventListener("scroll", function() {
      if (window.scrollY >= 100) {
        header.classList.add("active");
        logo.style.color = "hsl(220, 30%, 25%)";
      } else {
        header.classList.remove("active");
        logo.style.color = "#fff";
      }
    });
  </script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/67703ecfaf5bfec1dbe415a8/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

</body>

</html>