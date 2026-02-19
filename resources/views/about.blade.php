<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>About Us | Sri Padmavathi Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800;900&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* --- ANIMATIONS --- */

        /* 1. Hero Circle Floating */
        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* 2. Circle Pulse Effect */
        @keyframes pulse-border {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }

            70% {
                box-shadow: 0 0 0 30px rgba(255, 255, 255, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        /* 3. Top Logo Continuous Pulse */
        @keyframes logo-pulse {
            0% {
                transform: scale(1.4);
            }

            50% {
                transform: scale(1.6);
            }

            /* Innum konjam zoom */
            100% {
                transform: scale(1.4);
            }
        }

        .top-red-info {
            background: #e31e24;
            color: white;
            padding: 10px 0;
            font-size: 13px;
            clip-path: polygon(8% 0%, 100% 0%, 100% 100%, 0% 100%);
            margin-left: auto;
            width: 70%;
            position: relative;
            z-index: 1001;
        }

        .navbar-custom {
            background: #ffffff;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        /* Applying Animation to Logo */
        .logo-img-animate {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: scale(1.4);
            animation: logo-pulse 2.5s ease-in-out infinite !important;
            transition: 0.5s;
        }

        .logo-container:hover .logo-img-animate {
            animation: none !important;
            transform: scale(1.8) rotate(10deg) !important;
        }

        .nav-link {
            color: white !important;
            background: #3b5998;
            padding: 10px 22px !important;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            margin: 0 5px;
            transition: 0.3s;
        }

        .nav-link.active {
            background: #e31e24 !important;
        }

        .hero-yellow-mass {
            background: #ffcc00;
            min-height: 720px;
            display: flex;
            align-items: center;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        /* Applying Animation to Hero Circle */
        .diwali-circle-main {
            width: 600px;
            height: 600px;
            background: #4a148c;
            border: 25px solid #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.3);
            z-index: 10;
            overflow: hidden;
            animation: floating 4s ease-in-out infinite, pulse-border 2s infinite;
        }

        .diwali-img {
            width: 130%;
            height: 130%;
            object-fit: cover;
            filter: brightness(1.1);
        }
    </style>
</head>

<body>

    <div class="top-red-info">
        <div class="container text-end" style="padding-right: 40px;">
            📍 2/552 H1, Sivakasi to Sattur Road, Mettamalai <br>
            📞 Padma: +91 8760844501 | Office: +91 8438738784
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/"
                style="text-decoration: none; margin-left: 30px;">
                <div class="logo-container"
                    style="width: 100px; height: 100px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 4px solid #f8f9fa; overflow: hidden; margin-right: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <img src="{{ asset('images/logo2.png') }}" class="logo-img-animate" alt="Sri padma Logo">
                </div>

                <div style="display: flex; flex-direction: column; line-height: 1.1; margin-left: 10px;">
                    <span style="font-size: 32px; font-weight: 900; color: #e31e24; letter-spacing: 1px;">SRI
                        Padmavathi</span>
                    <span
                        style="font-size: 18px; font-weight: 700; color: #3b5998; letter-spacing: 4px;">CRACKERS</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/price-list">Price List</a></li>
                    <li class="nav-item"><a class="nav-link" href="/family-pack">Family Pack</a></li>
                    <li class="nav-item"><a class="nav-link" href="/family-pack">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="/blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-yellow-mass">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <h1 style="font-size: 95px; color: white; font-weight: 900; line-height: 0.9;">About Us</h1>
                    <p style="color: white; font-size: 24px; font-weight: 600; margin-top: 15px;">Home | About Us</p>
                </div>

                <div class="col-md-7 d-flex justify-content-center">
                    <div class="diwali-circle-main">
                        <img src="{{ asset('images/logo.png') }}" class="diwali-img" alt="Diwali Sale">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0; background: #fdfdfd;">
        <div class="container">
            <div class="row align-items-center bg-white shadow-lg"
                style="border-radius: 20px; overflow: hidden; border: 1px solid #eee;">

                <div class="col-md-6 p-0 position-relative" style="cursor: pointer;">
                    <div class="video-thumbnail-container" style="position: relative; overflow: hidden;">
                        <img src="{{ asset('images/about-couple.jpg') }}" alt="Sri Padma Family"
                            style="width: 100%; height: 500px; object-fit: cover; transition: 0.5s;">
                        <div class="play-btn-wrapper"
                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                            <div class="play-pulse-circle"></div>
                            <div
                                style="width: 80px; height: 80px; background: #e31e24; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 20px rgba(227, 30, 36, 0.5); position: relative; z-index: 2;">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="white">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 p-5">
                    <h6
                        style="color: #e31e24; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 15px;">
                        About Us
                    </h6>
                    <h2
                        style="font-size: 42px; font-weight: 900; color: #1a1a1a; line-height: 1.2; margin-bottom: 25px;">
                        Online Crackers <br> <span style="color: #3b5998;">Purchase</span>
                    </h2>

                    <p style="color: #666; font-size: 17px; line-height: 1.8; margin-bottom: 30px;">
                        Order your <span style="color: #e31e24; font-weight: 700;">online crackers purchase
                            sivakasi</span> through Sri Padmavathi Crackers.
                        Make your shopping special with quality crackers. We are known for:
                    </p>

                    <div style="margin-bottom: 35px;">
                        <div class="d-flex align-items-center mb-3">
                            <div
                                style="width: 25px; height: 25px; background: #4caf50; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <span style="color: white; font-size: 14px;">✔</span>
                            </div>
                            <span style="font-weight: 700; color: #333;">Cracker online shopping</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div
                                style="width: 25px; height: 25px; background: #4caf50; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                <span style="color: white; font-size: 14px;">✔</span>
                            </div>
                            <span style="font-weight: 700; color: #333; font-family: 'Mukta Malar', sans-serif;">ஆன்லைன்
                                கிராக்கர்ஸ் பர்சேஸ் சிவகாசி</span>
                        </div>
                    </div>

                    <a href="/gallery" class="view-more-btn">
                        View More <span style="margin-left: 10px;">➔</span>
                    </a>
                </div>

            </div>
        </div>
    </section>
    <section style="padding: 100px 0; background: #1a1a1a; color: white; overflow: hidden;">
        <div class="container">
            <div class="row text-center">

                <div class="col-md-4 mb-5 reveal">
                    <div class="feature-card">
                        <div class="icon-circle mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/3081/3081912.png"
                                style="width: 50px; filter: invert(1);">
                        </div>
                        <h4 style="font-weight: 800; margin-bottom: 20px;">Online Crackers Purchase Sivakasi</h4>
                        <p style="color: #aaa; font-size: 15px;">Looking to buy crackers online? Sri Padmavathi Crackers
                            is
                            there for you we make <span style="color: #ffcc00;">crackers online shopping</span> special.
                        </p>
                        <a href="/about" class="small-red-btn">➔</a>
                    </div>
                </div>

                <div class="col-md-4 mb-5 reveal" style="transition-delay: 0.4s;">
                    <div class="feature-card">
                        <div class="icon-circle mb-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/1067/1067557.png"
                                style="width: 50px; filter: invert(1);">
                        </div>
                        <h4 style="font-weight: 800; margin-bottom: 20px;">Online Crackers Price List</h4>
                        <p style="color: #aaa; font-size: 15px;">Diwali is near, do you need to know the crackers price
                            list, click the link below to know the <span style="color: #ffcc00;">Online Price List
                                2026</span>.</p>
                        <a href="/price-list" class="small-red-btn">➔</a>
                    </div>
                </div>

                <div class="col-md-4 mb-5 reveal" style="transition-delay: 0.4s;">
                    <div class="feature-card">
                        <div class="icon-circle mb-4" style="background: #e31e24;">
                            <img src="https://cdn-icons-png.flaticon.com/512/1157/1157044.png"
                                style="width: 50px; filter: invert(1);">
                        </div>
                        <h4 style="font-weight: 800; margin-bottom: 20px; color: #e31e24;">Crackers Online Shopping in
                            Sivakasi</h4>
                        <p style="color: #aaa; font-size: 15px;">Diwali is not fulfill with crackers shopping, make your
                            <span style="color: #ffcc00;">online crackers shopping</span> with Sri Gokulam Crackers.
                        </p>
                        <a href="/contact" class="small-red-btn">➔</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section style="padding: 100px 0; background: #ffffff; overflow: hidden;">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-md-8 text-start reveal">
                    <h6
                        style="color: #e31e24; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; margin: 0;">
                        Testimonials</h6>
                    <h2 style="font-size: 45px; font-weight: 900; color: #1a1a1a;">Why People Believe in Us!</h2>
                </div>

                <div class="col-md-4 text-end reveal">
                    <div class="arrow-container"
                        style="display: inline-flex; align-items: center; position: relative; gap: 10px;">
                        <button class="nav-btn" onclick="slideReview('left')">
                            < </button>
                                <button class="nav-btn" onclick="slideReview('right')"> > </button>

                                <div class="hover-info-box">
                                    <p style="margin:0; font-weight: 800; color: #1a1a1a;">Read 1000+ customer stories
                                    </p>
                                    <p style="margin:0; font-size: 13px; font-weight: bold; color: #e31e24;">Shop with
                                        confidence!</p>
                                </div>
                    </div>
                </div>
            </div>

            <div id="slider-wrapper" style="overflow: hidden; width: 100%; padding: 20px 0;">
                <div id="testimonial-slider" style="display: flex; transition: transform 0.5s ease-in-out; gap: 30px;">

                    <div class="col-md-6 flex-shrink-0 testimonial-card" style="width: calc(50% - 15px);">
                        <div class="review-card"
                            style="padding: 40px; border: 1px solid #eee; border-radius: 20px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05); min-height: 350px; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span
                                    style="font-size: 50px; color: #e31e24; display: block; margin-bottom: 10px; font-family: serif; line-height: 1;">“</span>
                                <p
                                    style="color: #333; font-size: 18px; line-height: 1.6; font-weight: 500; margin-bottom: 20px;">
                                    "I am Anbu, Tiruchengode, Namakkal. 3 years customer for Sri Gokulam Crackers. All
                                    crackers and packaging products superb. Best service <span
                                        style="color: #3b5998; font-weight: 700;">online crackers purchase</span>
                                    experience."
                                </p>
                            </div>
                            <div class="d-flex align-items-center">
                                <div
                                    style="width:55px; height:55px; background:#3b5998; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:800; font-size: 20px;">
                                    A</div>
                                <div class="ms-3">
                                    <h5 style="margin: 0; font-weight: 800; color: #e31e24;">Anbu Anbu</h5>
                                    <small style="color: #888;">Customer</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 flex-shrink-0 testimonial-card" style="width: calc(50% - 15px);">
                        <div class="review-card"
                            style="padding: 40px; border: 1px solid #eee; border-radius: 20px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05); min-height: 350px; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <span
                                    style="font-size: 50px; color: #e31e24; display: block; margin-bottom: 10px; font-family: serif; line-height: 1;">“</span>
                                <p
                                    style="color: #333; font-size: 18px; line-height: 1.6; font-weight: 500; margin-bottom: 20px;">
                                    "First time online purchasing the crackers. Really happy value for money. Sri
                                    Padmavathi Crackers is <span style="color: #3b5998; font-weight: 700;">best online
                                        crackers shopping</span> site in sivakasi with quality crackers."
                                </p>
                            </div>
                            <div class="d-flex align-items-center">
                                <div
                                    style="width: 60px; height: 60px; border-radius: 50%; background-image: url('{{ asset('images/user-padma.jpg') }}'); background-size: cover; background-position: center; border: 3px solid #e31e24;">
                                </div>
                                <div class="ms-3">
                                    <h5 style="margin: 0; font-weight: 800; color: #e31e24;">Vishal VJ</h5>
                                    <small style="color: #888;">Customer</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <section class="cracker-gallery-wrapper">
            <button class="nav-circle-btn prev-btn" onclick="galleryMove('prev')">←</button>

            <div class="gallery-flex-container" id="galleryContainer">
                <div class="gallery-card">
                    <img src="{{ asset('images/box.jpg') }}" alt="Crackers">
                </div>

                <div class="gallery-card">
                    <img src="{{ asset('images/box2.jpg') }}" alt="Diwali Crackers">
                    <div class="diwali-label-box"
                        style="position: absolute !important; bottom: 0 !important; left: 0 !important; width: 100% !important; margin: 0 !important; transform: none !important;">
                        <div class="text-group">
                            <p class="sub-text">— CRACKERS</p>
                            <h2 class="main-title">Diwali Crackers</h2>
                        </div>
                        <div class="next-arrow-btn">→</div>
                    </div>
                </div>

                <div class="gallery-card">
                    <img src="{{ asset('images/box3.jpg') }}" alt="Crackers Pack">
                </div>
            </div>

            <button class="nav-circle-btn next-btn" onclick="galleryMove('next')">→</button>
        </section>
        <footer class="site-footer">
            <div class="footer-container">
                <div class="footer-col">
                    <h3>Tags</h3>
                    <ul style="list-style:none; padding:0;">
                        <li style="margin-bottom:12px;"><a href="#" style="color:#bbb; text-decoration:none;">Online
                                Crackers Purchase</a></li>
                        <li style="margin-bottom:12px;"><a href="#" style="color:#bbb; text-decoration:none;">Online
                                Crackers Shopping</a></li>
                        <li style="margin-bottom:12px;"><a href="#" style="color:#bbb; text-decoration:none;">Online
                                Crackers Price list 2026</a></li>
                    </ul>
                </div>

                <div class="contact-float-card">
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-info">
                            <span>Padma</span>
                            <p>8760844501</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-info">
                            <span>Office</span>
                            <p>8870308502</p>
                        </div>
                    </div>
                    <div class="footer-socials">
                        <a href="#" class="social-btn">f</a>
                        <a href="#" class="social-btn">t</a>
                        <a href="#" class="social-btn">g+</a>
                        <a href="#" class="social-btn">w</a>
                        <a href="#" class="social-btn">p</a>
                    </div>
                </div>

                <div class="footer-col right-notes">
                    <h3>Short Notes</h3>
                    <p class="short-notes-p">
                        Order your <b style="color:#fff">online crackers purchase in sivakasi</b> through Sri Padmavathi
                        Crackers. And make your <b style="color:#fff">online crackers shopping</b> special with quality
                        crackers.
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2025 Copyright Sri padmavathi Crackers. All rights reserved.</p>
                <div style="display:flex; gap:25px;">
                    <a href="#" class="footer-nav-link">Home</a>
                    <a href="#" class="footer-nav-link">About</a>
                    <a href="#" class="footer-nav-link">Blog</a>
                    <a href="#" class="footer-nav-link">Contact</a>
                </div>
            </div>
        </footer>
        <style>
            .site-footer {
                background: #111111 !important;
                color: #ffffff;
                padding: 100px 0 40px 0;
                width: 100%;
                position: relative;
                margin-top: 100px;
                font-family: 'Poppins', sans-serif;
            }

            .footer-container {
                max-width: 1400px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 0 80px;
            }

            .contact-float-card {
                background: #e31e24 !important;
                padding: 45px 35px;
                border-radius: 25px;
                width: 380px;
                margin-top: -160px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
                z-index: 10;
                text-align: center;
            }

            .contact-item {
                display: flex;
                align-items: center;
                gap: 20px;
                margin-bottom: 30px;
                text-align: left;
                padding-left: 20px;
            }

            .contact-icon {
                background: rgba(255, 255, 255, 0.2);
                width: 55px;
                height: 55px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                font-size: 22px;
                filter: brightness(0) invert(1) !important;
            }

            .contact-info p {
                margin: 0;
                font-size: 20px;
                font-weight: 800;
                color: #fff;
            }

            .footer-col {
                flex: 1;
                padding-top: 30px;
            }

            .footer-col.right-notes {
                padding-left: 80px;
            }

            .footer-col h3 {
                font-size: 20px;
                margin-bottom: 25px;
                color: #fff;
                font-weight: 700;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .footer-col h3::before {
                content: '';
                width: 4px;
                height: 20px;
                background: #e31e24;
                display: block;
            }

            .short-notes-p {
                color: #999;
                line-height: 1.8;
                font-size: 15px;
            }

            .footer-bottom {
                border-top: 1px solid rgba(255, 255, 255, 0.05);
                margin-top: 70px;
                padding: 30px 80px;
                display: flex;
                justify-content: space-between;
                font-size: 14px;
            }

            /* 🚫 No Blue Color Fix */
            .footer-nav-link {
                color: #aaaaaa !important;
                text-decoration: none !important;
                transition: 0.3s;
                font-weight: 500;
            }

            .footer-nav-link:hover {
                color: #ffffff !important;
            }

            .footer-socials {
                display: flex;
                gap: 12px;
                justify-content: center;
                margin-top: 20px;
            }

            .social-btn {
                width: 40px;
                height: 40px;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
                text-decoration: none;
                transition: 0.3s;
            }

            .social-btn:hover {
                background: #fff;
                color: #e31e24;
            }

            /* Gallery Styles */
            .cracker-gallery-wrapper {
                padding: 50px 0;
                max-width: 2000px;
                margin: 0 auto;
                display: flex;
                justify-content: center;
            }

            .gallery-flex-container {
                display: flex;
                width: 100%;
                gap: 20px;
                justify-content: center;
            }

            .gallery-card {
                position: relative;
                flex: 1;
                height: 500px;
                border-radius: 15px;
                overflow: hidden;
            }

            .gallery-card img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .diwali-label-box {
                position: absolute !important;
                bottom: -100px !important;
                left: 50% !important;
                transform: translateX(-50%) !important;
                width: 88% !important;
                background: #e31e24 !important;
                padding: 20px 25px !important;
                border-radius: 15px !important;
                color: #fff !important;
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                z-index: 10 !important;
                transition: 0.5s ease-in-out;
                opacity: 0;
            }

            .gallery-card:hover .diwali-label-box {
                bottom: 20px !important;
                opacity: 1 !important;
            }

            /* Hide the Error Code text if it still persists from other sources */
            .main-title {
                display: none !important;
            }
        </style>

        <script>
            function galleryMove(direction) {
                const container = document.getElementById('galleryContainer');
                const cards = document.querySelectorAll('.gallery-card');
                if (direction === 'next') {
                    container.appendChild(cards[0]);
                } else {
                    container.insertBefore(cards[cards.length - 1], cards[0]);
                }
            }
        </script>
        <style>
            /* 1. Gallery-ah screen-la nalla perusaaka */
            /*mm*/
            .cracker-gallery-wrapper {
                padding: 50px 0;
                max-width: 2000px;
                /* Idhu dhaan image-ah nalla perusaaka tharum */
                margin: 0 auto;
                display: flex;
                justify-content: center;
            }

            .gallery-flex-container {
                display: flex;
                width: 100%;
                gap: 20px;
                /* Images-ku naduvula chinna space */
                justify-content: center;
            }

            /* 2. Image height-ah yethuna dhaan full image theryum */
            .gallery-card {
                position: relative;
                flex: 1;
                height: 500px;
                /* ↕️ Height-ah 600px veinga, appo dhaan image perusa theryum */
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 px 25px rgba(0, 0, 0, 0.1);
            }

            /* 🖼️ Image cut aagaama irukka indha property mukkiyam */
            .gallery-card img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                /* Idhu dhaan image-ah full-aa, cut aagaama kaatum */
            }

            /* 🔴 Red Box - Default-aa Hide panni vachirukkaen */
            .diwali-label-box {
                position: absolute !important;
                bottom: -100px !important;
                /* ⬅️ Arambathula box keezha hide aagi irukkum */
                left: 50% !important;
                transform: translateX(-50%) !important;

                width: 88% !important;
                /* Small width */
                background: #e31e24 !important;
                padding: 20px 25px !important;
                border-radius: 15px !important;
                color: #fff !important;
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                z-index: 10 !important;

                /* ✨ Smooth-aa mela vara transition */
                transition: bottom 0.5s ease-in-out, opacity 0.5s ease !important;
                opacity: 0 !important;
                /* Arambathula theriyaadhu */
            }

            /* 🖱️ Mouse-ah Card mela vacha (Hover), Red Box mela varum */
            .gallery-card:hover .diwali-label-box {
                bottom: 20px !important;
                /* ⬅️ Hover pannum bodhu mela varum */
                opacity: 1 !important;
                /* Ippo clear-aa theryum */
            }

            .main-title {
                font-size: 18px !important;
                font-weight: 800 !important;
                margin: 0;
            }
        </style>
        <script>
            // Click panna image shift aagura logic
            function galleryMove(direction) {
                const container = document.getElementById('galleryContainer');
                const cards = document.querySelectorAll('.gallery-card');

                if (direction === 'next') {
                    container.appendChild(cards[0]);
                } else {
                    container.insertBefore(cards[cards.length - 1], cards[0]);
                }
            }
        </script>

        <style>
            /* Navigation Buttons */
            .nav-btn {
                width: 45px;
                height: 45px;
                border: 1px solid #ddd;
                background: #fff;
                border-radius: 50%;
                color: #888;
                font-weight: bold;
                cursor: pointer;
                transition: 0.3s;
            }

            .nav-btn:hover {
                background: #e31e24;
                color: #fff;
                border-color: #e31e24;
            }

            /* POP-UP BOX SIDE ALIGNMENT (Left of Arrows) */
            .hover-info-box {
                position: absolute;
                top: 50%;
                right: 120%;
                /* Right Side-la arrows irukuradhala, box-ah left side thallirukaen */
                transform: translateY(-50%) translateX(-20px);
                width: 260px;
                background: #fff;
                border: 2px solid #3b5998;
                padding: 15px;
                border-radius: 12px;
                text-align: left;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                opacity: 0;
                visibility: hidden;
                transition: 0.4s ease-in-out;
                z-index: 999;
            }

            .arrow-container:hover .hover-info-box {
                opacity: 1;
                visibility: visible;
                transform: translateY(-50%) translateX(0);
            }
        </style>

        <script>
            let pos = 0;
            function slideReview(dir) {
                const slider = document.getElementById('testimonial-slider');
                const cardWidth = document.querySelector('.flex-shrink-0').offsetWidth + 30;
                if (dir === 'right') {
                    pos -= cardWidth;
                    if (Math.abs(pos) >= slider.scrollWidth - (cardWidth)) pos = 0;
                } else {
                    pos += cardWidth;
                    if (pos > 0) pos = 0;
                }
                slider.style.transform = `translateX(${pos}px)`;
            }
        </script>

        <style>
            padma4 .review-card {
                background: #fff;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
                border: 1px solid #f0f0f0;
                position: relative;
                transition: 0.4s;
                height: 100%;
            }

            .review-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 50px rgba(227, 30, 36, 0.1);
                border-color: #e31e24;
            }

            .avatar-circle {
                width: 55px;
                height: 55px;
                background: #3b5998;
                color: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 900;
                font-size: 20px;
            }

            .avatar-img {
                width: 55px;
                height: 55px;
                background-size: cover;
                background-position: center;
                border-radius: 50%;
                border: 2px solid #e31e24;
            }

            <style>.nav-btn {
                width: 45px;
                height: 45px;
                border: 1px solid #ddd;
                background: #fff;
                border-radius: 5px;
                color: #888;
                font-weight: bold;
                cursor: pointer;
                transition: 0.3s;
            }

            .nav-btn:hover {
                background: #e31e24;
                color: #fff;
                border-color: #e31e24;
            }

            .hover-info-box {
                position: absolute;
                top: 50%;
                right: 120%;
                transform: translateY(-50%) translateX(-20px);
                width: 260px;
                background: #fff;
                border: 2px solid #3b5998;
                padding: 15px;
                border-radius: 12px;
                text-align: left;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                opacity: 0;
                visibility: hidden;
                transition: 0.4s ease-in-out;
                z-index: 999;
            }

            .arrow-container:hover .hover-info-box {
                opacity: 1;
                visibility: visible;
                transform: translateY(-50%) translateX(0);
            }
        </style>

        <script>
            const slider = document.getElementById('testimonial-slider');
            let currentIndex = 0;

            // --- CLONE LOGIC ---
            // Inga dhaan neenga ketta maadhiri cards-ah duplicate panrom
            const originalCards = document.querySelectorAll('.testimonial-card');
            originalCards.forEach(card => {
                const clone = card.cloneNode(true);
                slider.appendChild(clone); // Duplicate card-ah pinnadi ottidhum
            });

            function slideReview(direction) {
                const cards = document.querySelectorAll('.testimonial-card');
                const cardWidth = cards[0].offsetWidth + 30; // Card width + gap
                const totalCards = cards.length;
                const originalCount = originalCards.length;

                if (direction === 'right') {
                    currentIndex++;
                    slider.style.transition = "transform 0.5s ease-in-out";
                    slider.style.transform = `translateX(${-currentIndex * cardWidth}px)`;

                    // Infinite loop logic
                    if (currentIndex >= originalCount) {
                        setTimeout(() => {
                            slider.style.transition = "none";
                            currentIndex = 0;
                            slider.style.transform = `translateX(0px)`;
                        }, 500);
                    }
                } else {
                    if (currentIndex <= 0) {
                        slider.style.transition = "none";
                        currentIndex = originalCount;
                        slider.style.transform = `translateX(${-currentIndex * cardWidth}px)`;
                    }
                    setTimeout(() => {
                        currentIndex--;
                        slider.style.transition = "transform 0.5s ease-in-out";
                        slider.style.transform = `translateX(${-currentIndex * cardWidth}px)`;
                    }, 10);
                }
            }
        </script>
        </style>

        <style>
            /* Navigation Buttons */
            .nav-btn {
                width: 45px;
                height: 45px;
                border: 1px solid #ddd;
                background: #fff;
                border-radius: 5px;
                color: #888;
                font-weight: bold;
                transition: 0.3s;
                margin-left: 10px;
                cursor: pointer;
            }

            .nav-btn:hover {
                background: #e31e24;
                color: #fff;
                border-color: #e31e24;
            }

            /* The Secret Pop-up Box Style */
            .arrow-container {
                position: relative;
                display: inline-block;
            }

            .hover-info-box {
                position: absolute;
                bottom: 60px;
                right: 0;
                width: 250px;
                background: #fff;
                border: 2px solid #3b5998;
                padding: 15px;
                border-radius: 10px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                opacity: 0;
                visibility: hidden;
                transition: 0.4s ease-in-out;
                transform: translateY(10px);
                z-index: 100;
            }

            /* Arrow mela touch panna box varum */
            .arrow-container:hover .hover-info-box {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            /* Review Card Styling */
            .review-card-modern {
                padding: 40px;
                border-radius: 15px;
                background: #fff;
                border: 1px solid #f0f0f0;
                transition: 0.3s;
            }

            .review-card-modern:hover {
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
                transform: translateY(-5px);
            }
        </style>





        <style>
            /* Reveal Animation CSS */
            .reveal {
                position: relative;
                transform: translateY(50px);
                opacity: 0;
                transition: all 0.8s ease-out;
            }

            .reveal.active {
                transform: translateY(0px);
                opacity: 1;
            }

            /* Icon & Card Hover */
            .icon-circle {
                width: 100px;
                height: 100px;
                background: #333;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto;
                transition: 0.4s;
            }

            .feature-card:hover .icon-circle {
                transform: translateY(-10px) rotate(10deg);
                background: #e31e24;
                box-shadow: 0 10px 20px rgba(227, 30, 36, 0.4);
            }

            .small-red-btn {
                display: inline-flex;
                width: 40px;
                height: 40px;
                background: #333;
                color: white;
                border-radius: 50%;
                align-items: center;
                justify-content: center;
                text-decoration: none;
                margin-top: 20px;
                transition: 0.3s;
            }

            .feature-card:hover .small-red-btn {
                background: #e31e24;
            }
        </style>

        <script>
            function reveal() {
                var reveals = document.querySelectorAll(".reveal");
                for (var i = 0; i < reveals.length; i++) {
                    var windowHeight = window.innerHeight;
                    var elementTop = reveals[i].getBoundingClientRect().top;
                    var elementVisible = 150;
                    if (elementTop < windowHeight - elementVisible) {
                        reveals[i].classList.add("active");
                    }
                }
            }
            window.addEventListener("scroll", reveal);
            // Trigger once on load
            reveal();
        </script>

        <style>
            /* Play Button Pulse Animation */
            @keyframes pulse-red {
                0% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(227, 30, 36, 0.7);
                }

                70% {
                    transform: scale(1);
                    box-shadow: 0 0 0 20px rgba(227, 30, 36, 0);
                }

                100% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(227, 30, 36, 0);
                }
            }

            .play-pulse-circle {
                position: absolute;
                top: 0;
                left: 0;
                width: 80px;
                height: 80px;
                background: rgba(227, 30, 36, 0.3);
                border-radius: 50%;
                animation: pulse-red 2s infinite;
            }

            .view-more-btn {
                display: inline-block;
                padding: 15px 40px;
                background: #ffcc00;
                color: #000;
                font-weight: 800;
                border-radius: 50px;
                text-decoration: none;
                transition: 0.3s;
                box-shadow: 0 5px 15px rgba(255, 204, 0, 0.3);
            }

            .view-more-btn:hover {
                background: #e31e24;
                color: #fff;
                transform: translateY(-3px);
            }
        </style>
</body>

</html>