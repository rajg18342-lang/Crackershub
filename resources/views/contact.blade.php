<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Blog - Sri padmavathi Crackers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800;900&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Top Info Bar */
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

        /* Nav Links */
        .nav-links a {
            color: #333;
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 15px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #cc0000;
        }

        /* Blog Card Styles */
        .news-card-v4 {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: 0.3s;
            height: 100%;
            background: white;
        }

        .news-card-v4:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .news-img-holder {
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .news-img-holder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .news-card-v4:hover img {
            transform: scale(1.05);
        }

        /* Animation */
        @keyframes logoPulse {
            0% {
                transform: scale(1.1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1.1);
            }
        }

        .animated-logo {
            animation: logoPulse 3s infinite ease-in-out;
            display: inline-block;
        }

        /* 2. Wholesale Text Animation (Cracker Sparkle Effect) */
        .center-text-mass {
            color: white;
            font-size: 40px;
            font-weight: 900;
            text-transform: uppercase;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 100;
            text-align: center;
            width: 100%;

            /* Animation Apply Panradhu */
            animation: sparkleText 3s infinite alternate;
            letter-spacing: 2px;
        }

        @keyframes sparkleText {
            0% {
                text-shadow: 0 0 10px #fff, 0 0 20px #ffcc00, 0 0 30px #ffcc00;
                transform: translate(-50%, -50%) scale(1);
            }

            50% {
                text-shadow: 0 0 20px #fff, 0 0 40px #ff4d4d, 0 0 60px #ff4d4d;
                transform: translate(-50%, -50%) scale(1.05);
                /* Slight Zoom maari */
            }

            100% {
                text-shadow: 0 0 10px #fff, 0 0 20px #00cccc, 0 0 30px #00cccc;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* 3. Circle Image (Diwali Sale) Light Pulse */
        .circle-zoom-bg {
            animation: pulseCircle 4s infinite ease-in-out;
        }

        @keyframes pulseCircle {

            0%,
            100% {
                filter: drop-shadow(0 0 20px rgba(0, 0, 0, 0.5));
            }

            50% {
                filter: drop-shadow(0 0 50px rgba(255, 204, 0, 0.8));
            }
        }
    </style>
    </style>
</head>

<body>

    <div class="top-red-info">
        <div class="container text-end" style="padding-right: 40px;">
            📍 2/552 H1, Sivakasi to Sattur Road, Mettamalai <br>
            📞 Padma: +91 8760844501 | Office: +91 8438738784
        </div>
    </div>

    <header style="background: white; border-bottom: 1px solid #ddd; padding: 10px 0;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="header-logo-container"
                    style="background: white; width: 110px; height: 110px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden; margin-right: 15px;">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="animated-logo"
                        style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div>
                    <h1 style="color: #cc0000; font-weight: 900; margin: 0; font-size: 24px;">SRI PADMAVATHI</h1>
                    <p style="color: #003366; font-weight: bold; margin: 0; letter-spacing: 2px; font-size: 10px;">
                        CRACKERS</p>
                </div>
            </div>
            <nav class="nav-links d-none d-lg-block">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/about') }}">About</a>
                <a href="{{ url('/price-list') }}">Price list</a>
                <a href="{{ url('/family-pack') }}">Family Pack</a>
                <a href="{{ url('/gallery') }}">Gallery</a>
                <a href="{{ url('/blog') }}">Blog</a>
                <a href="{{ url('/contact') }}" style="color: #cc0000;">Contact</a>
            </nav>
        </div>
    </header>
    <div class="banner-full-yellow">
        <h1 class="center-text-mass">Wholesale Crackers Sivakasi</h1>
        <img src="{{ asset('images/logo.png') }}" class="circle-zoom-bg" alt="Diwali Sale">
    </div>
    <div class="container py-5 mt-4">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold" style="color: #d61e1e;">Visit Our Shop</h2>
                <p class="text-muted">Sri padmavathi Crackers - Sivakasi to Sattur Road, Mettamalai.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="shadow-lg" style="border-radius: 20px; overflow: hidden; border: 8px solid white;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3935.123456789!2d77.8123456!3d9.456789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMjcnMjQuNCJOIDc3wrA0OCc0NC40IkU!5e0!3m2!1sen!2sin!4v1234567890"
                        width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* 1. Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow-x: hidden;
            background-color: #fff;
        }

        /* 2. Banner Area - Idhu dhaan image-ah yellow-kulla lock pannum */
        .banner-full-yellow {
            background-color: #ffcc00 !important;
            width: 100vw !important;
            height: 500px;
            /* Circle size-ku yethapadi height */
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            display: flex;
            align-items: center;
            justify-content: center;

            /* Ippo idhu thaan image-ah yellow-ai thaandi varaama thadukkum */
            overflow: hidden !important;
        }

        /* 3. Mega Circle Zoom - Yellow-kulla mattum theriya */
        .circle-zoom-bg {
            width: 1000px;
            max-width: 160%;
            height: auto;
            border-radius: 50%;
            filter: drop-shadow(0px 20px 50px rgba(0, 0, 0, 0.4));
            position: relative;
            z-index: 10;
            margin-bottom: 0 !important;
            /* White space-ku thalli varaadhu */
            transform: translateY(20px);
            /* Konjam center alignment */
        }

        /* 4. Center Text */
        .center-text-mass {
            color: white;
            font-size: 60px;
            font-weight: 900;
            text-shadow: 4px 4px 20px rgba(0, 0, 0, 0.8);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 100;
            width: 100%;
            text-align: center;
            text-transform: uppercase;
        }

        /* 5. Table Section Start */
        .table-section-wrapper {
            margin-top: 0 !important;
            /* Yellow-ku aduthu gap illama table start aagum */
            position: relative;
            z-index: 150;
        }

        .mass-table {
            width: 100%;
            background-color: #000;
            border-collapse: collapse;
        }
    </style>
    <script>
        // Quantity change aagum pothu trigger aagum
        document.addEventListener('input', function (e) {
            if (e.target.type === 'number') {
                const row = e.target.closest('tr');

                // Amount Cell (Cell 6) and Quantity
                const price = parseFloat(row.cells[6].innerText.replace(/[^\d.-]/g, '')) || 0;
                const qty = parseInt(e.target.value) || 0;

                // Row Total Calculation (100 * 100 = 10000)
                const rowTotal = price * qty;
                row.cells[8].innerText = rowTotal.toFixed(2); // Cell 8 is 'Total'

                // Grand Total-ah ippo update pannu
                updateGrandTotal();
            }
        });

        function updateGrandTotal() {
            let grandSum = 0;
            // Table-la irukkara ella rows-aiyum eduthuko
            const rows = document.querySelectorAll('.mass-table tbody tr');

            rows.forEach(row => {
                // Category row (Sparklers) skip panna
                if (row.cells.length > 5 && !row.style.backgroundColor.includes('rgb(255, 204, 0)')) {
                    const totalText = row.cells[8].innerText;
                    const totalVal = parseFloat(totalText) || 0;
                    grandSum += totalVal;
                }
            });

            // Mela irukkara 'grand-total-val' span-la summ-ah podu
            const display = document.getElementById('grand-total-val');
            if (display) {
                display.innerText = grandSum.toFixed(2);
            }
        }
    </script>
    <div class="container-fluid py-5" style="background-color: #fdf5f5;">
        <div class="container">
            <div class="row g-0 shadow-lg" style="border-radius: 40px; overflow: hidden; min-height: 480px;">

                <div class="col-md-4 d-flex flex-column justify-content-center align-items-center text-center p-5 text-white"
                    style="background-color: #d61e1e; border-right: 1px solid rgba(255,255,255,0.2);">
                    <div class="d-flex justify-content-center align-items-center mb-4" style="width: 100%;">
                        <i class="fas fa-phone-alt me-4" style="font-size: 3.5rem; transform: rotate(90deg);"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Phone Number</h2>
                    <h4 class="mb-1" style="font-weight: 500;">+91 8760844501</h4>
                    <h4 class="mb-0" style="font-weight: 500;">+91 8870308502</h4>
                </div>

                <div class="col-md-4 d-flex flex-column justify-content-center align-items-center text-center p-5 text-white"
                    style="background-color: #d61e1e; border-right: 1px solid rgba(255,255,255,0.2);">
                    <div class="d-flex justify-content-center align-items-center mb-4" style="width: 100%;">
                        <i class="fas fa-envelope-open-text" style="font-size: 5rem; color: white !important;"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Email Address</h2>
                    <h5 class="mb-0" style="font-weight: 500;">sripadmavathicrackers@gmail.com</h5>
                </div>

                <div class="col-md-4 d-flex flex-column justify-content-center align-items-center text-center p-5 text-white"
                    style="background-color: #d61e1e;">
                    <div class="d-flex justify-content-center align-items-center mb-4" style="width: 100%;">
                        <i class="fas fa-map-marker-alt" style="font-size: 5rem; color: white !important;"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Office Address</h2>
                    <h5 class="mb-0" style="font-weight: 500; line-height: 1.6;">Perapatti, Sivakasi<br>Tamil Nadu
                        626189</h5>
                </div>

            </div>
        </div>
    </div>
    <div class="container-fluid py-5" style="background-color: #fdf5f5;">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-danger fw-bold text-uppercase" style="letter-spacing: 2px;">Contact</h6>
                <h2 class="display-5 fw-bold" style="color: #222;">Get In Touch</h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <form action="#" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="input-group bg-white shadow-sm"
                                    style="border-radius: 10px; overflow: hidden;">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Name">
                                    <span class="input-group-text bg-white border-0 pe-4 text-muted"><i
                                            class="far fa-user"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group bg-white shadow-sm"
                                    style="border-radius: 10px; overflow: hidden;">
                                    <input type="email" class="form-control border-0 p-4" placeholder="Email">
                                    <span class="input-group-text bg-white border-0 pe-4 text-muted"><i
                                            class="far fa-envelope"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group bg-white shadow-sm"
                                    style="border-radius: 10px; overflow: hidden;">
                                    <input type="tel" class="form-control border-0 p-4" placeholder="Phone">
                                    <span class="input-group-text bg-white border-0 pe-4 text-muted"><i
                                            class="fas fa-phone-alt"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group bg-white shadow-sm"
                                    style="border-radius: 10px; overflow: hidden;">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Subject">
                                    <span class="input-group-text bg-white border-0 pe-4 text-muted"><i
                                            class="far fa-file-alt"></i></span>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group bg-white shadow-sm"
                                    style="border-radius: 10px; overflow: hidden;">
                                    <textarea class="form-control border-0 p-4" rows="5"
                                        placeholder="Message"></textarea>
                                    <span
                                        class="input-group-text bg-white border-0 pe-4 align-items-start pt-4 text-muted"><i
                                            class="far fa-comment-dots"></i></span>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-5">
                                <button type="submit" class="btn btn-warning px-5 py-3 fw-bold shadow"
                                    style="background-color: #ffc107; border-radius: 5px; color: #fff; min-width: 250px; font-size: 1.1rem; border: none;">
                                    SEND MESSAGE
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control:focus {
            box-shadow: none;
            background-color: #fff;
        }

        .input-group:focus-within {
            border: 1px solid #ffc107;
        }
    </style>
    <div style="
    background-color: #e32a2a; 
    color: white; 
    padding: 30px; 
    border-radius: 20px; 
    width: 350px; 
    margin: 80px auto -100px auto; /* 80px top space, -100px to overlap footer */
    position: relative; 
    z-index: 100; 
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    text-align: left;
">

        <div style="display: flex; align-items: center; margin-bottom: 20px;">
            <i class="material-icons ring-me" style="color: white; font-size: 35px; margin-right: 15px;">call</i>
            <div>
                <div style="font-size: 14px; opacity: 0.9;">Padma</div>
                <div style="font-size: 20px; font-weight: bold; letter-spacing: 1px;">8760844501</div>
            </div>
        </div>

        <div style="display: flex; align-items: center; margin-bottom: 25px;">
            <i class="material-icons ring-me"
                style="color: white; font-size: 35px; margin-right: 15px;">phone_in_talk</i>
            <div>
                <div style="font-size: 14px; opacity: 0.9;">Office</div>
                <div style="font-size: 20px; font-weight: bold; letter-spacing: 1px;">8870308502</div>
            </div>
        </div>

        <div
            style="display: flex; justify-content: space-around; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 20px;">
            <div class="float-me"
                style="width: 35px; height: 35px; border: 1.5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span style="font-weight: bold; font-size: 14px; color: white;">f</span>
            </div>
            <div class="float-me"
                style="width: 35px; height: 35px; border: 1.5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span style="font-weight: bold; font-size: 14px; color: white;">t</span>
            </div>
            <div class="float-me"
                style="width: 35px; height: 35px; border: 1.5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <span style="font-weight: bold; font-size: 14px; color: white;">G+</span>
            </div>
            <div class="float-me"
                style="width: 35px; height: 35px; border: 1.5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <i class="material-icons" style="font-size: 18px; color: white;">language</i>
            </div>
            <div class="float-me"
                style="width: 35px; height: 35px; border: 1.5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <span style="font-weight: bold; font-size: 14px; color: white;">p</span>
            </div>
        </div>
    </div>

    <div style="background-color: #121212; padding: 180px 20px 40px 20px; color: #888;">
    </div>
    <div style="background-color: #1a1a1a; color: #999; padding: 80px 20px 30px 20px; text-align: center;">
        <div
            style="display: flex; justify-content: space-around; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; text-align: left;">

            <div style="flex: 1; min-width: 250px; padding: 20px;">
                <h3
                    style="color: white; font-size: 18px; border-bottom: 2px solid #e32a2a; display: inline-block; margin-bottom: 15px;">
                    Tags</h3>
                <ul style="list-style: none; padding: 0; font-size: 13px; line-height: 2.2; color: #ffffff;">
                    <li style="border-bottom: 1px solid #333; padding-bottom: 5px; margin-bottom: 5px;">
                        <span style="color: #e32a2a; margin-right: 8px;">➤</span> Online wholesale crackers sivakasi
                    </li>
                    <li style="border-bottom: 1px solid #333; padding-bottom: 5px; margin-bottom: 5px;">
                        <span style="color: #e32a2a; margin-right: 8px;">➤</span> Online wholesale crackers sivakasi
                        price list
                    </li>
                    <li style="border-bottom: 1px solid #333; padding-bottom: 5px; margin-bottom: 5px;">
                        <span style="color: #e32a2a; margin-right: 8px;">➤</span> Wholesale crackers
                    </li>
                </ul>
            </div>

            <div style="flex: 1; min-width: 250px;"></div>

            <div style="flex: 1; min-width: 250px; padding: 20px;">
                <h3
                    style="color: white; font-size: 18px; border-bottom: 2px solid #e32a2a; display: inline-block; margin-bottom: 15px;">
                    Short Notes</h3>
                <p style="font-size: 14px; line-height: 1.8; color: #ffffff; text-align: justify;">
                    <span style="color: #e32a2a; font-weight: bold; font-size: 18px;">“</span>
                    Sri Padmavathi Crackers is a leading Best online wholesale crackers sivakasi.
                    We deliver quality crackers at <span style="color: #ffcc00; font-weight: bold;">80% discounted
                        price</span>,
                    direct from sivakasi.
                </p>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #444; margin: 30px 0;">

        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; font-size: 13px; color: white;">

            <p style="margin: 10px 0;">© 2026 Copyright <span style="color: #e32a2a; font-weight: bold;">Sri Padmavathi
                    Crackers</span> All rights reserved</p>

            <div style="margin: 10px 0;">
                <a href="#" style="color: white; text-decoration: none; margin: 0 10px; transition: 0.3s;">Home</a>
                <span style="color: #444;">|</span>
                <a href="#" style="color: white; text-decoration: none; margin: 0 10px; transition: 0.3s;">About</a>
                <span style="color: #444;">|</span>
                <a href="#" style="color: white; text-decoration: none; margin: 0 10px; transition: 0.3s;">Blog</a>
                <span style="color: #444;">|</span>
                <a href="#" style="color: white; text-decoration: none; margin: 0 10px; transition: 0.3s;">Contact</a>
            </div>

        </div>
    </div>
    </div>
    </div>
    <style>
        /* 1. Ringing Animation (Phone-uku) */
        @keyframes ring {
            0% {
                transform: rotate(0);
            }

            10% {
                transform: rotate(15deg);
            }

            20% {
                transform: rotate(-15deg);
            }

            100% {
                transform: rotate(0);
            }
        }

        /* 2. Floating Animation (Social Icons-uku) */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Indha name-ah vachu dhaan namma mela animation apply pannuvom */
        .ring-me {
            display: inline-block;
            animation: ring 0.5s infinite;
        }

        .float-me {
            display: inline-block;
            animation: float 3s infinite ease-in-out;
        }
    </style>


</body>

</html>