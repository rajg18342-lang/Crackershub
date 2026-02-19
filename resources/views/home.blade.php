<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

@extends('layouts.app')

@section('content')
    <link rel="icon" type="image/x-icon" href="images/logo2.png">

    <div class="hero-wrapper">
        <div class="hero-bg" style="background-image: url('{{ asset('images/images.jpg') }}');"></div>
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title">Online<br>Pattasu Kadai</h1>
            <p class="hero-subtitle">Leading online crackers in Sivakasi with 80% Discount</p>
            <a href="/price-list" class="hero-btn">Learn More →</a>
        </div>
    </div>

    <div class="container about-container">
        <div class="about-box">
            <div class="about-img" style="background-image: url('{{ asset('images/about-couple.jpg') }}');"></div>
            <div class="about-text">
                <h6 class="about-label">We are known for</h6>
                <h2 class="about-title">Online Pattasu Kadai</h2>
                <p class="about-desc">Sri Padmavathi Crackers is the best online shop with 80% discount. Quality crackers
                    direct from Sivakasi.</p>
                <p>Quality online crackers in sivakasi</p>
                <p>Best online crackers purchanase</p>
                <p> This is best crackers in a purchanase</p>
                <a href="/about" class="view-more-btn">View More →</a>
            </div>
        </div>
    </div>

    <div class="categories-section">
        <div class="container">
            <div class="section-header">
                <h6>Have a look our</h6>
                <h2>Categories</h2>
            </div>

            <div class="category-grid">
                <div class="cat-card dark-card">
                    <img src="{{ asset('images/rocket-icon.png') }}" class="cat-icon">
                    <h3>Rockets</h3>
                    <p>Get quality rocket crackers from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link">Read More</a>
                </div>

                <div class="cat-card red-card">
                    <img src="{{ asset('images/chakra-icon.png') }}" class="cat-icon">
                    <h3>Ground Chakras</h3>
                    <p>Get quality Ground Chakras from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link-white">Read More</a>
                </div>

                <div class="cat-card dark-card">
                    <img src="{{ asset('images/sparkler-icon.png') }}" class="cat-icon">
                    <h3>Sparklers</h3>
                    <p>Get quality Sparklers from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link">Read More</a>
                </div>

                <div class="cat-card dark-card">
                    <img src="{{ asset('images/flowerpot-icon.png') }}" class="cat-icon">
                    <h3>Flowerpots</h3>
                    <p>Get quality Flowerpots from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link">Read More</a>
                </div>

                <div class="cat-card dark-card">
                    <img src="{{ asset('images/wala-icon.png') }}" class="cat-icon">
                    <h3>Wala Crackers</h3>
                    <p>Get quality Wala Crackers from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link">Read More</a>
                </div>

                <div class="cat-card dark-card">
                    <img src="{{ asset('images/bomb-icon.png') }}" class="cat-icon">
                    <h3>One Sound</h3>
                    <p>Get quality One Sound crackers from Sri Padmavathi Crackers</p>
                    <a href="#" class="cat-link">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-7">
                    <h6 class="text-danger fw-bold mb-2">About Us</h6>
                    <h2 class="display-4 fw-bold mb-4">Sri Padmavathi Crackers</h2>
                    <p class="text-muted mb-4">
                        Sri Padmavathi Crackers is a leading Online Crackers shop in sivakasi.
                        All crackers in our shop are quality and we get crackers direct from
                        good factory. Some of benefits to choose us are:
                    </p>

                    <div class="row g-4 mb-4">
                        <div class="col-6 d-flex align-items-center gap-3">
                            <div class="icon-circle bg-light p-2 rounded shadow-sm">👨‍💼</div>
                            <span class="fw-bold">Customer Support</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-3">
                            <div class="icon-circle bg-light p-2 rounded shadow-sm">🎁</div>
                            <span class="fw-bold">Good Packaging</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-3">
                            <div class="icon-circle bg-light p-2 rounded shadow-sm">💰</div>
                            <span class="fw-bold">80% Discount</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-3">
                            <div class="icon-circle bg-light p-2 rounded shadow-sm">👍</div>
                            <span class="fw-bold">Trust Worthy</span>
                        </div>
                    </div>

                    <a href="#" class="text-danger fw-bold text-decoration-none border-bottom border-2 border-danger pb-1">
                        Learn more about our benefit →
                    </a>
                </div>

                <div class="col-md-5 text-center position-relative mt-5 mt-md-0">
                    <div class="main-graphic-wrapper">
                        <div class="big-sale-circle shadow-lg">
                            <div class="circle-content">
                                <span class="big-text">BIG</span>
                                <span class="diwali-text">DIWALI</span>
                                <span class="sale-text">SALE</span>
                                <div class="diya-icon">🪔</div>
                            </div>
                        </div>

                        <div class="bubble purple-bubble shadow">🏮</div>

                        <div class="bubble pink-bubble shadow">🎆</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="counter-grand py-5" style="background-color: #fdf2f2; border-top: 1px solid #f9e2e2;">
        <div class="container py-4">
            <div class="row text-center align-items-center">

                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-item">
                        <div class="icon-wrap mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/3502/3502601.png" width="120" alt="deliveries">
                        </div>
                        <div class="stat-divider mb-3"><span></span></div>
                        <h2 class="display-4 fw-black m-0">5000</h2>
                        <p class="text-muted fw-bold mt-2" style="letter-spacing: 2px;">FINISHED DELIVERIES</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-item">
                        <div class="icon-wrap mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/1067/1067555.png" width="120" alt="orders">
                        </div>
                        <div class="stat-divider mb-3"><span></span></div>
                        <h2 class="display-4 fw-black m-0">6000</h2>
                        <p class="text-muted fw-bold mt-2" style="letter-spacing: 2px;">MORE THAN ORDERS</p>
                    </div>
                </div>

                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="stat-item">
                        <div class="icon-wrap mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/2838/2838912.png" width="120" alt="location">
                        </div>
                        <div class="stat-divider mb-3"><span></span></div>
                        <h2 class="display-4 fw-black m-0">5240</h2>
                        <p class="text-muted fw-bold mt-2" style="letter-spacing: 2px;">ALL OVER TAMILNADU</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="icon-wrap mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/1533/1533913.png" width="120" alt="customers">
                        </div>
                        <div class="stat-divider mb-3"><span></span></div>
                        <h2 class="display-4 fw-black m-0">500</h2>
                        <p class="text-muted fw-bold mt-2" style="letter-spacing: 2px;">HAPPY CUSTOMERS</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="news-section py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-danger fw-bold mb-1">News & Events</h6>
                <h2 class="fw-bold" style="font-size: 2.5rem; color: #222;">Latest News Posts</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="news-card-v4 shadow-sm">
                        <div class="news-img-holder">
                            <img src="images/blog1.jpg" alt="Price List 2025">
                        </div>
                        <div class="p-4 bg-white">
                            <small class="text-muted">by Admin, 1 week ago</small>
                            <h5 class="fw-bold my-3">Online Crackers Price List 2025</h5>
                            <p class="text-muted small">Welcome to Sri Padmavathi Crackers to know more about the Online
                                Crackers Price List 2025</p>
                            <a href="#" class="read-more-btn">READ MORE →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card-v4 shadow-sm">
                        <div class="news-img-holder">
                            <img src="images/blog2.jpg" alt="Sivakasi Crackers">
                        </div>
                        <div class="p-4 bg-white">
                            <small class="text-muted">by Admin, 1 week ago</small>
                            <h5 class="fw-bold my-3">Online Crackers In Sivakasi</h5>
                            <p class="text-muted small">Sivakasi is known for crackers. Read our blog and news to know more
                                about Online Crackers</p>
                            <a href="#" class="read-more-btn">READ MORE →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="news-card-v4 shadow-sm">
                        <div class="news-img-holder">
                            <img src="images/blog3.jpg" alt="Shopping">
                        </div>
                        <div class="p-4 bg-white">
                            <small class="text-muted">by Admin, 1 week ago</small>
                            <h5 class="fw-bold my-3">Online Crackers Shopping</h5>
                            <p class="text-muted small">You cant imagine a diwali festival without crackers make your online
                                cracker shopping special</p>
                            <a href="#" class="read-more-btn">READ MORE →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </section>
    <footer class="footer-section">
        <div class="container">

            <div class="final-red-box">

                <div class="contact-item">
                    <div class="icon-circle">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-text">
                        <span style="opacity: 0.9;">Padmavathi</span><br>
                        <strong>8760844501</strong>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-circle">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-text">
                        <span style="opacity: 0.9;">Office</span><br>
                        <strong>8870308502</strong>
                    </div>
                </div>

                <div class="social-group" style="display: flex; gap: 15px; margin-top: 20px;">
                    <a href="#" class="social-link"
                        style="width:45px; height:45px; border:1px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; transition:0.3s;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link"
                        style="width:45px; height:45px; border:1px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; transition:0.3s;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link"
                        style="width:45px; height:45px; border:1px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; transition:0.3s;">
                        <i class="fab fa-google-plus-g"></i>
                    </a>
                    <a href="#" class="social-link"
                        style="width:45px; height:45px; border:1px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; transition:0.3s;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link"
                        style="width:45px; height:45px; border:1px solid #fff; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; transition:0.3s;">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="container" style="margin-top: -200px; position: relative; z-index: 10;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">

                        <div style="width: 35%; text-align: left;">
                            <h5 style="color: #ffffff; font-weight: bold; font-size: 22px; margin-bottom: 15px;">Tags</h5>
                            <div style="color: #ffffff; opacity: 1; line-height: 2; font-size: 15px;">
                                Online Pattasu Kadai in Sivakasi<br>
                                Best Crackers Online Shop<br>
                                Online Crackers in Sivakasi
                            </div>
                        </div>

                        <div style="width: 30%;"></div>

                        <div style="width: 20%; text-align: left;">
                            <h5 style="color: #ffffff; font-weight: bold; font-size: 22px; margin-bottom: 15px;">Short Notes
                            </h5>
                            <p style="color: #ffffff; opacity: 1; line-height: 1.8; font-size: 15px; margin: 0;">
                                Sri padmavathi Crackers is a leading online pattasu kadai in Sivakasi.
                                We deliver quality crackers at 80% discounted price, direct from Sivakasi.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-secondary text-center">
                    <p style="color: #ffffff; font-size: 14px; opacity: 0.8; margin-bottom: 10px;">
                        © 2026 Copyright **Sri Padmavathi Crackers**. All rights reserved.
                    </p>

                    <div class="bottom-nav-links">
                        <a href="#">Home</a>
                        <a href="#">About</a>
                        <a href="#">Blog</a>
                        <a href="#">Contact</a>
                    </div>
                </div>

            </div>
    </footer>
    <style>
        /* Footer Section */
        .footer-section {
            background-color: #000;
            padding-bottom: 30px;
            margin-top: 150px;
            color: #ffffff !important;
            /* Forcefully white */
            font-family: 'Poppins', sans-serif;
            position: relative;
        }

        /* RED BOX */
        .final-red-box {
            background-color: #e31e24;
            max-width: 480px;
            width: 95%;
            margin: -200px auto 60px auto;
            padding: 60px 20px;
            border-radius: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 480px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6);
        }

        /* Icon Touch/Hover Effect */
        .icon-circle {
            width: 65px;
            height: 65px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 25px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }

        .icon-circle:hover {
            transform: scale(1.15) rotate(15deg);
            background: rgba(255, 255, 255, 0.2);
            border-color: #fff;
        }

        .icon-circle i {
            font-size: 28px;
            color: #ffffff;
            transform: rotate(90deg);
            /* Icon direction fix */
        }

        /* Phone Text in Red Box */
        .contact-item {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 320px;
            margin-bottom: 40px;
            color: #ffffff;
        }

        .contact-text strong {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
            color: #ffffff;
        }

        /* Footer Text Styling */
        .footer-title {
            color: #ffffff !important;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .footer-text {
            color: #ffffff !important;
            opacity: 0.9;
            font-size: 14px;
            line-height: 1.6;
        }

        /* BOTTOM NAV (Home, About...) */
        .bottom-nav-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 20px;
        }

        .bottom-nav-links a {
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.7;
            transition: 0.3s;
        }

        .bottom-nav-links a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        /* Social Link Hover */
        .social-link:hover {
            background: #fff;
            color: #e31e24 !important;
            transform: translateY(-5px);
        }
    </style>
    <style>
        /* Green Screenshot Style Graphics */
        .main-graphic-wrapper {
            position: relative;
            display: inline-block;
            padding: 50px;
        }

        .big-sale-circle {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #ffcc00 0%, #00a651 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 10px solid #fff;
            animation: floatAnim 4s infinite ease-in-out;
        }

        .circle-content {
            color: #000;
            font-weight: 900;
            line-height: 0.9;
            text-align: center;
        }

        .big-text {
            font-size: 3rem;
            display: block;
        }

        .diwali-text {
            font-size: 2.2rem;
            display: block;
            color: #333;
        }

        .sale-text {
            font-size: 3rem;
            display: block;
            color: #d61e1e;
        }

        .diya-icon {
            font-size: 3rem;
            margin-top: 10px;
        }

        /* Floating Bubbles */
        .bubble {
            position: absolute;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            animation: floatAnim 5s infinite ease-in-out;
        }

        .purple-bubble {
            background: #9c27b0;
            top: 0;
            right: 0;
            animation-delay: 1s;
        }

        .pink-bubble {
            background: #e91e63;
            bottom: 0;
            left: 20px;
            animation-delay: 2s;
        }

        @keyframes floatAnim {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        <style>

        /* Card Design */
        .news-card-v4 {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: transform 0.3s ease;
            height: 100%;
        }

        /* Image Holder Fix */
        .news-img-holder {
            width: 100%;
            height: 250px;
            background-color: #eee;
            overflow: hidden;
        }

        .news-img-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Image alignment fix */
            transition: 0.5s;
        }

        /* Hover Animation */
        .news-card-v4:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .news-card-v4:hover img {
            transform: scale(1.05);
        }

        /* Button Style */
        .read-more-btn {
            color: #d61e1e;
            font-weight: 800;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
            margin-top: 10px;
        }
    </style>

    <style>
        /* Slider Movement Animation */
        .hero-wrapper {
            height: 100vh;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            animation: moveSlow 15s infinite alternate ease-in-out;
            z-index: 1;
        }

        @keyframes moveSlow {
            from {
                transform: scale(1) translate(0, 0);
            }

            to {
                transform: scale(1.1) translate(-2%, -2%);
            }
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            color: white;
        }

        .hero-title {
            font-size: 5rem;
            font-weight: 900;
            line-height: 1.1;
            margin: 0;
            text-shadow: 2px 2px 15px rgba(0, 0, 0, 0.5);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin: 25px 0;
        }

        .hero-btn {
            background: #ffcc00;
            color: black;
            padding: 18px 45px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            display: inline-block;
            transition: 0.3s;
        }

        /* About Box Styles - Resized for compact look */
        .about-container {
            margin-top: -50px;
            /* Reduced from -90px to fit better */
            position: relative;
            z-index: 10;
        }

        .about-box {
            background: white;
            display: flex;
            flex-wrap: wrap;
            box-shadow: 0 30px 40px rgba(0, 0, 0, 0.1);
            /* Shadow soft-ah mathiten */
            border-radius: 20px;
            /* Radius konjam kuraichuten */
            overflow: hidden;
            max-width: 1000px;
            /* Box width restrict panna */
            margin: 0 auto;
        }

        .about-img {
            flex: 1;
            min-width: 300px;
            /* Adjusted width */
            min-height: 500px;
            /* Height 500px-la irundhu 350px-ku kuraichuten - IDHU DHAAN MAIN */
            background-size: cover;
            background-position: center;
        }

        .about-text {
            flex: 1.2;
            padding: 40px;
            /* Padding 90px-la irundhu 40px-ku kuraichuten - Ippo box chinna dagi neat-ah irukum */
            min-width: 300px;
        }

        .about-label {
            color: #d61e1e;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .about-title {
            font-size: 2rem;
            /* Title size-ah 3rem-la irundhu kuraichuten */
            font-weight: 1000;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .about-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        /* Categories Grid */
        .categories-section {
            background-color: #e8e6df;
            padding: 100px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h6 {
            color: #d61e1e;
            font-weight: bold;
            text-transform: uppercase;
        }

        .section-header h2 {
            font-size: 3.5rem;
            font-weight: 800;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .cat-card {
            padding: 50px 30px;
            border-radius: 20px;
            text-align: center;
            color: white;
            transition: 0.4s;
            cursor: pointer;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }

        .cat-icon {
            width: 80px;
            filter: invert(1);
            margin-bottom: 20px;
        }

        .dark-card {
            background-color: #2c2c2c;
        }

        .red-card {
            background-color: #d61e1e;
        }

        .cat-link {
            background: #ffcc00;
            color: black;
            padding: 10px 25px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .cat-link-white {
            background: white;
            color: #d61e1e;
            padding: 10px 25px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        /* Hover Transitions */
        .dark-card:hover {
            background-color: #d61e1e;
            transform: translateY(-15px);
        }

        .dark-card:hover .cat-link {
            background: white;
            color: #d61e1e;
        }

        .red-card:hover {
            background-color: #2c2c2c;
            transform: translateY(-15px);
        }

        .red-card:hover .cat-link-white {
            background: #ffcc00;
            color: black;
        }
    </style>

@endsection