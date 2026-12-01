
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EP Logistics Global | Delivering Beyond Boundaries</title>
    <meta name="description" content="EP Logistics Global provides professional logistics, freight forwarding, cargo transportation and supply chain solutions.">

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #243f78;
            --navy-dark: #14294e;
            --gold: #d9a441;
            --light: #f4f8fc;
            --text: #526176;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: white;
        }

        h1, h2, h3, h4 {
            color: var(--navy-dark);
            font-weight: 800;
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: auto;
        }

        /* NAVIGATION */

        .navbar {
            background: rgba(255,255,255,0.97);
            padding: 17px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--navy);
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--gold);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: #34445c;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--gold);
        }

        .nav-button, .primary-button {
            background: var(--navy);
            color: white !important;
            padding: 14px 25px;
            border-radius: 40px;
            text-decoration: none;
            display: inline-block;
            font-weight: 700;
            transition: .3s;
        }

        .nav-button:hover, .primary-button:hover {
            background: var(--navy-dark);
            transform: translateY(-3px);
        }

        .mobile-menu {
            display: none;
            background: none;
            border: none;
            color: var(--navy);
            font-size: 27px;
            cursor: pointer;
        }

        /* HERO */

        .hero {
            background: var(--light);
            padding: 85px 0 95px;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 55px;
        }

        .hero-tag {
            color: var(--gold);
            font-weight: 800;
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(43px, 5.2vw, 72px);
            line-height: 1.12;
            letter-spacing: -2.8px;
            margin: 0 0 25px;
        }

        .hero h1 span {
            color: var(--navy);
        }

        .hero-description {
            font-size: 17px;
            line-height: 1.9;
            max-width: 560px;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .text-link {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }

        .hero-image {
            height: 470px;
            width: 100%;
            border-radius: 4px 70px 4px 4px;
            object-fit: cover;
            box-shadow: 0 25px 60px rgba(20,41,78,.15);
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 55px;
        }

        .note-icon {
            width: 48px;
            height: 48px;
            background: white;
            color: var(--navy);
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-size: 22px;
            font-weight: 800;
        }

        .hero-note strong {
            color: var(--navy-dark);
            font-size: 13px;
        }

        .hero-note p {
            margin: 4px 0 0;
            font-size: 12px;
        }

        /* GENERAL SECTIONS */

        .section {
            padding: 95px 0;
        }

        .section-heading {
            max-width: 650px;
            margin-bottom: 48px;
        }

        .section-label {
            color: var(--gold);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.2;
            margin: 15px 0;
            letter-spacing: -1.5px;
        }

        .section-heading p {
            line-height: 1.8;
            font-size: 15px;
        }

        /* SERVICES */

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .service-card {
            padding: 35px 30px;
            border: 1px solid #e9edf3;
            border-radius: 12px;
            transition: .3s;
            background: white;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(20,41,78,.09);
            border-color: transparent;
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #edf2fa;
            color: var(--navy);
            display: grid;
            place-items: center;
            font-size: 26px;
            margin-bottom: 25px;
        }

        .service-card h3 {
            font-size: 20px;
            margin-bottom: 13px;
        }

        .service-card p {
            font-size: 14px;
            line-height: 1.8;
        }

        .service-card a {
            color: var(--navy);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
            margin-top: 12px;
        }

        /* ABOUT */

        .about {
            background: var(--light);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .about-image {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border-radius: 8px 65px 8px 8px;
        }

        .about-content h2 {
            font-size: clamp(32px, 4vw, 45px);
            line-height: 1.2;
            margin: 15px 0 20px;
        }

        .about-content p {
            line-height: 1.9;
            font-size: 15px;
        }

        .about-points {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin: 28px 0;
        }

        .about-point {
            font-weight: 700;
            color: var(--navy-dark);
            font-size: 14px;
        }

        .about-point span {
            color: var(--gold);
            margin-right: 8px;
        }

        /* WHY US */

        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .why-card {
            padding: 28px 20px;
            border-left: 3px solid var(--gold);
        }

        .why-card h3 {
            font-size: 19px;
        }

        .why-card p {
            line-height: 1.8;
            font-size: 14px;
        }

        /* PROCESS */

        .process {
            background: var(--navy-dark);
            color: white;
        }

        .process h2 {
            color: white;
        }

        .process .section-heading p {
            color: #c7d2e4;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .process-card {
            border-top: 1px solid rgba(255,255,255,.25);
            padding-top: 25px;
        }

        .process-number {
            color: var(--gold);
            font-size: 30px;
            font-weight: 800;
        }

        .process-card h3 {
            color: white;
            font-size: 18px;
            margin-top: 18px;
        }

        .process-card p {
            color: #c7d2e4;
            font-size: 14px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            padding: 75px 0;
            background: #edf2fa;
        }

        .cta-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .cta h2 {
            font-size: clamp(28px, 4vw, 42px);
            margin: 0 0 12px;
        }

        .cta p {
            margin: 0;
            line-height: 1.8;
        }

        /* FOOTER */

        footer {
            background: #101f3a;
            color: #c4cee0;
            padding: 70px 0 25px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
        }

        .footer-brand span {
            color: var(--gold);
        }

        footer h4 {
            color: white;
            font-size: 16px;
            margin-bottom: 20px;
        }

        footer p, footer a {
            color: #c4cee0;
            font-size: 13px;
            line-height: 2;
            text-decoration: none;
        }

        footer a {
            display: block;
        }

        footer a:hover {
            color: var(--gold);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 22px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .nav-links {
                gap: 16px;
            }

            .hero-grid, .about-grid {
                grid-template-columns: 1fr;
            }

            .hero-image {
                height: 380px;
            }

            .services-grid, .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .process-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .container {
                width: 91%;
            }

            .navbar {
                padding: 14px 0;
            }

            .brand {
                font-size: 19px;
            }

            .mobile-menu {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 68px;
                left: 0;
                width: 100%;
                padding: 25px 5%;
                background: white;
                flex-direction: column;
                align-items: flex-start;
                box-shadow: 0 12px 20px rgba(0,0,0,.08);
            }

            .nav-links.active {
                display: flex;
            }

            .hero {
                padding: 65px 0;
            }

            .hero h1 {
                font-size: 44px;
                letter-spacing: -1.8px;
            }

            .hero-image {
                height: 300px;
                border-radius: 5px 45px 5px 5px;
            }

            .hero-note {
                margin-top: 35px;
            }

            .section {
                padding: 70px 0;
            }

            .services-grid, .why-grid,
            .process-grid, .footer-grid {
                grid-template-columns: 1fr;
            }

            .about-image {
                height: 330px;
            }

            .about-points {
                grid-template-columns: 1fr;
            }

            .cta-content {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="container nav-content">

        <a href="#home" class="brand">
            EP LOGISTICS<span>.</span>
        </a>

        <button class="mobile-menu" onclick="toggleMenu()" aria-label="Open navigation">
            &#9776;
        </button>

        <nav class="nav-links" id="navLinks">
            <a href="#home" onclick="closeMenu()">Home</a>
            <a href="#about" onclick="closeMenu()">About Us</a>
            <a href="#services" onclick="closeMenu()">Services</a>
            <a href="#why-us" onclick="closeMenu()">Why Choose Us</a>
            <a href="#contact" onclick="closeMenu()">Contact</a>
            <a href="#contact" class="nav-button" onclick="closeMenu()">Get a Quote</a>
        </nav>

    </div>
</header>


<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="container hero-grid">

        <div>
            <div class="hero-tag">Connecting businesses worldwide</div>

            <h1>
                Moving Your World.
                <span>Delivering Beyond Boundaries.</span>
            </h1>

            <p class="hero-description">
                From local deliveries to international freight solutions,
                EP Logistics Global is committed to making the movement of
                goods simpler, smarter and more reliable.
            </p>

            <div class="hero-actions">
                <a href="#contact" class="primary-button">
                    CONTACT US &nbsp; &#8599;
                </a>

                <a href="#services" class="text-link">
                    Explore Our Services &rarr;
                </a>
            </div>

            <div class="hero-note">
                <div class="note-icon">&#10148;</div>
                <div>
                    <strong>LOGISTICS WITHOUT BOUNDARIES</strong>
                    <p>Connecting destinations. Supporting businesses.</p>
                </div>
            </div>
        </div>

        <div>
            <img
                class="hero-image"
                src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1200&q=85"
                alt="Cargo containers and international freight logistics">
        </div>

    </div>
</section>


<!-- SERVICES SECTION -->
<section class="section" id="services">
    <div class="container">

        <div class="section-heading">
            <div class="section-label">What We Do</div>
            <h2>Logistics Solutions Designed Around Your Business</h2>
            <p>
                We aim to simplify the movement of goods through practical
                logistics solutions built around your shipping needs.
            </p>
        </div>

        <div class="services-grid">

            <div class="service-card">
                <div class="service-icon">&#9992;</div>
                <h3>Air Freight</h3>
                <p>
                    Air cargo solutions for businesses that need efficient
                    transportation across international destinations.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

            <div class="service-card">
                <div class="service-icon">&#9875;</div>
                <h3>Sea Freight</h3>
                <p>
                    Ocean freight options for transporting commercial goods
                    and larger shipments across borders.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

            <div class="service-card">
                <div class="service-icon">&#128666;</div>
                <h3>Road Transportation</h3>
                <p>
                    Road transportation solutions to support the movement
                    of goods between locations.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

            <div class="service-card">
                <div class="service-icon">&#128230;</div>
                <h3>Cargo Handling</h3>
                <p>
                    Cargo coordination and handling support for shipments
                    throughout the logistics process.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

            <div class="service-card">
                <div class="service-icon">&#127760;</div>
                <h3>Import & Export Support</h3>
                <p>
                    Logistics support for businesses moving goods into
                    and out of international markets.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

            <div class="service-card">
                <div class="service-icon">&#128666;</div>
                <h3>Supply Chain Solutions</h3>
                <p>
                    Coordinated logistics support designed to help businesses
                    manage the movement of their goods.
                </p>
                <a href="#contact">Discuss your shipment &rarr;</a>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT SECTION -->
<section class="section about" id="about">
    <div class="container about-grid">

        <div>
            <img
                class="about-image"
                src="https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1100&q=85"
                alt="Logistics warehouse and cargo operations">
        </div>

        <div class="about-content">
            <div class="section-label">About EP Logistics Global</div>

            <h2>We Move More Than Cargo. We Move Possibilities.</h2>

            <p>
                At EP Logistics Global, we understand that every shipment
                represents something important: a business opportunity,
                a customer commitment or a step towards growth.
            </p>

            <p>
                Our focus is to provide practical, professional and
                customer-focused logistics solutions that help connect
                businesses, people and markets.
            </p>

            <div class="about-points">
                <div class="about-point"><span>&#10003;</span> Customer-focused service</div>
                <div class="about-point"><span>&#10003;</span> Professional coordination</div>
                <div class="about-point"><span>&#10003;</span> Flexible solutions</div>
                <div class="about-point"><span>&#10003;</span> Global outlook</div>
            </div>

            <a href="#contact" class="primary-button">Work With Us &rarr;</a>
        </div>

    </div>
</section>


<!-- WHY CHOOSE US -->
<section class="section" id="why-us">
    <div class="container">

        <div class="section-heading">
            <div class="section-label">Why Choose Us</div>
            <h2>A Logistics Partner That Understands Your Priorities</h2>
            <p>
                We believe good logistics goes beyond moving goods.
                It means communication, coordination and putting customers first.
            </p>
        </div>

        <div class="why-grid">

            <div class="why-card">
                <h3>Customer Commitment</h3>
                <p>
                    We place your requirements at the centre of every
                    logistics conversation and solution.
                </p>
            </div>

            <div class="why-card">
                <h3>Professional Approach</h3>
                <p>
                    We value clear communication, careful planning and
                    responsible shipment coordination.
                </p>
            </div>

            <div class="why-card">
                <h3>Flexible Solutions</h3>
                <p>
                    We understand that different shipments require
                    different logistics arrangements.
                </p>
            </div>

            <div class="why-card">
                <h3>Global Perspective</h3>
                <p>
                    We are focused on helping businesses navigate
                    logistics needs across markets and destinations.
                </p>
            </div>

            <div class="why-card">
                <h3>Business-Oriented Service</h3>
                <p>
                    Our approach is built around helping customers
                    move goods in support of their business goals.
                </p>
            </div>

            <div class="why-card">
                <h3>Reliable Communication</h3>
                <p>
                    We believe customers should have clear information
                    and a point of contact throughout the process.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- OUR PROCESS -->
<section class="section process">
    <div class="container">

        <div class="section-heading">
            <div class="section-label">How We Work</div>
            <h2>Simple Steps. Smarter Logistics.</h2>
            <p>
                A straightforward approach to understanding your
                requirements and coordinating your shipment.
            </p>
        </div>

        <div class="process-grid">

            <div class="process-card">
                <div class="process-number">01</div>
                <h3>Tell Us What You Need</h3>
                <p>Share your cargo details, destination and logistics requirements.</p>
            </div>

            <div class="process-card">
                <div class="process-number">02</div>
                <h3>Get a Suitable Solution</h3>
                <p>We discuss the available logistics options for your shipment.</p>
            </div>

            <div class="process-card">
                <div class="process-number">03</div>
                <h3>Coordinate Your Shipment</h3>
                <p>We work towards coordinating the agreed logistics arrangements.</p>
            </div>

            <div class="process-card">
                <div class="process-number">04</div>
                <h3>Stay Connected</h3>
                <p>Keep in contact with our team for shipment-related updates.</p>
            </div>

        </div>
    </div>
</section>


<!-- CONTACT CTA -->
<section class="cta" id="contact">
    <div class="container cta-content">

        <div>
            <div class="section-label">Let's Get Moving</div>
            <h2>Have a Shipment to Move?</h2>
            <p>
                Tell us about your logistics needs. Let's discuss
                a solution that works for your business.
            </p>
        </div>

        <a href="mailto:info@eplogisticsglobal.com" class="primary-button">
            CONTACT OUR TEAM &nbsp; &#8599;
        </a>

    </div>
</section>


<!-- FOOTER -->
<footer>
    <div class="container">

        <div class="footer-grid">

            <div>
                <div class="footer-brand">EP LOGISTICS<span>.</span></div>
                <p>
                    Connecting businesses and destinations through
                    professional logistics solutions.
                </p>
            </div>

            <div>
                <h4>Quick Links</h4>
                <a href="#home">Home</a>
                <a href="#about">About Us</a>
                <a href="#services">Our Services</a>
                <a href="#why-us">Why Choose Us</a>
            </div>

            <div>
                <h4>Our Services</h4>
                <a href="#services">Air Freight</a>
                <a href="#services">Sea Freight</a>
                <a href="#services">Road Transportation</a>
                <a href="#services">Cargo Handling</a>
            </div>

            <div>
                <h4>Get In Touch</h4>
                <p>Email: Contact details to be confirmed</p>
                <p>Phone: Contact details to be confirmed</p>
                <a href="#contact">Send an Enquiry</a>
            </div>

        </div>

        <div class="footer-bottom">
            <span>&copy; <span id="year"></span> EP Logistics Global. All Rights Reserved.</span>
            <span>Professional Logistics. Global Connections.</span>
        </div>

    </div>
</footer>


<script>
    function toggleMenu() {
        document.getElementById('navLinks').classList.toggle('active');
    }

    function closeMenu() {
        document.getElementById('navLinks').classList.remove('active');
    }

    document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>
