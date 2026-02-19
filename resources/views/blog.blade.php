<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Blog - Sri padmavathi Crackers</title>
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
                <a href="{{ url('/blog') }}" style="color: #cc0000;">Blog</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>
        </div>
    </header>
    <div class="banner-full-yellow">
        <img src="{{ asset('images/logo.png') }}" class="circle-zoom-bg" alt="Diwali Sale">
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

    <div class="container py-5">
        <div class="text-center mb-5">
            <h6 class="text-danger fw-bold mb-1">Our Blogs</h6>
            <h2 class="fw-bold" style="font-size: 2.5rem; color: #222;">Latest News Posts</h2>
        </div>

        <div class="row g-5">

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web1.jpg') }}" alt="Sivakasi"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Sivakasi Padakkam Online Shopping</h5>
                        <p class="text-muted small">Shop best sivakasi padakkam online at Sri Padmavathi Crackers! Enjoy
                            2025's best prices on quality Sivakasi crackers.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web2.jpg') }}" alt="Kerala"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers Kerala Wholesale</h5>
                        <p class="text-muted small">Get Online Crackers Kerala Wholesale from Sri Padmavathi Crackers!
                            Celebrate Diwali 2025 with authentic Sivakasi pattasu and the best in quality and value.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web3.jpg') }}" alt="Vishu"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Vishu Crackers Online</h5>
                        <p class="text-muted small">Looking for Vishu crackers online? Sri Padmavathi Crackers brings
                            you
                            trusted Sivakasi pattasu with exclusive Vishu offers.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web4.jpg') }}" alt="Karnataka"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers in Karnataka</h5>
                        <p class="text-muted small">Get online crackers in Karnataka from Sri Padmavathi Crackers!
                            Celebrate with top-quality Sivakasi pattasu and exciting offers.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web5.jpg') }}" alt="Telangana"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Wholesale Online Crackers in Telangana</h5>
                        <p class="text-muted small">Buy best wholesale online crackers in Telangana with Sri Padmavathi
                            Crackers! Enjoy Sivakasi pattasu at festive prices.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web6.jpg') }}" alt="Karur"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers in Karur</h5>
                        <p class="text-muted small">Looking for the best online crackers in Karur? Discover top picks,
                            safe pattasu, and exciting offers at Sri Padmavathi Crackers.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web7.jpg') }}" alt="Coimbatore"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers in Coimbatore</h5>
                        <p class="text-muted small">Shop online crackers in Coimbatore now! Sri Padmavathi Crackers
                            gives
                            the best festive pattasu combos with top-notch quality.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web8.jpg') }}" alt="Erode"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers in Erode</h5>
                        <p class="text-muted small">Get the best deals on online crackers in Erode! Sri Padmavathi
                            Crackers
                            delivers top Sivakasi quality with 1000+ happy customers.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card-v4 shadow-sm d-flex flex-column h-100"
                    style="border-radius: 15px; background: #fff; border: 1px solid #f0f0f0; transition: 0.3s;">
                    <div class="news-img-holder"><img src="{{ asset('images/web9.jpg') }}" alt="Chennai"
                            style="width: 100%; height: 230px; object-fit: cover;"></div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold mb-3">Online Crackers in Chennai</h5>
                        <p class="text-muted small">Celebrate smart with the best online crackers in Chennai! Sri
                            Padmavathi Crackers offers trusted Sivakasi quality at unbeatable 2025 prices.</p>
                        <div class="mt-auto"><a href="#"
                                style="color: #d61e1e; font-weight: 800; text-decoration: none; font-size: 13px;">READ
                                MORE →</a></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .news-card-v4:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15) !important;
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