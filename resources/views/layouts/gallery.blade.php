<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Gallery - Sri Padmavathi Crackers</title>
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
    <style>
        /* 4. Navigation Menu */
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

        /* 5. Table Styling */
        .mass-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #111;
            /* Dark body for table */
            margin-top: 20px;
        }

        .mass-table thead th {
            background-color: #cc0000 !important;
            /* Red Header */
            color: white;
            padding: 15px;
            text-align: center;
            border: 1px solid #333;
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
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" style="width: 100%;" class="animated-logo"
                        style="width: 100%; height: 100%; object-fit: cover;">>
                </div>
                <div>
                    <h1 style="color: #cc0000; font-weight: 900; margin: 0; font-size: 24px;">SRI PADMAVATHI</h1>
                    <p style="color: #003366; font-weight: bold; margin: 0; letter-spacing: 2px; font-size: 10px;">
                        CRACKERS</p>
                </div>
            </div>
            <nav class="nav-links d-none d-lg-block">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="/price-list">Price list</a>
                <a href="/family-pack">Family Pack</a>
                <a href="/gallery">Gallery</a>
                <a href="/gallery">Blog</a>
                <a href="/contact">Contact</a>
            </nav>
        </div>
    </header>
    <style>
        @keyframes logoPulse {
            0% {
                transform: scale(1.1);
            }

            50% {
                transform: scale(1.2);
            }

            /* Kunchum zoom aagum */
            100% {
                transform: scale(1.1);
            }
        }

        .animated-logo {
            animation: logoPulse 3s infinite ease-in-out;
            display: inline-block;
        }
    </style>

    <script>
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('input', function () {
                let price = parseFloat(this.dataset.price);
                let qty = parseInt(this.value) || 0;
                let total = price * qty;
                this.closest('tr').querySelector('.row-total').innerText = total.toLocaleString('en-IN', { minimumFractionDigits: 2 });

                let grandTotal = 0;
                document.querySelectorAll('.row-total').forEach(s => {
                    grandTotal += parseFloat(s.innerText.replace(/,/g, '')) || 0;
                });
                document.getElementById('final-total').innerText = '₹' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
            });
        });
    </script>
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
    <div
        style="max-width: 1200px; margin: 40px auto; padding: 0 20px; font-family: sans-serif; line-height: 1.6; color: #444;">
        <p>
            <a href="#" style="color: #007bff; text-decoration: none;">Online crackers in sivakasi</a> is becoming
            increasingly popular among locals and other district people. The convenience of being able to buy online
            crackers without having to go out and search for them is one of the main reasons why people prefer buying
            them online. Sri Padmavathi Crackers is a leading best <a href="#"
                style="color: #007bff; text-decoration: none;">online crackers sivakasi</a> which offer great discounts
            and deals on all crackers, this is the reason for to buy a best <a href="#"
                style="color: #007bff; text-decoration: none;">sivakasi crackers online</a>
        </p>
    </div>
    <style>
        .gallery-box {
            border: 1px solid #ddd;
            padding: 15px;
            background: #fff;
            border-radius: 12px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 300px;
            transition: all 0.4s ease;
            /* Animation Speed */
            cursor: pointer;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .gallery-box:hover {
            transform: translateY(-10px);
            /* Mela thookki kaatum */
            border-color: #ffcc00;
            /* Border color maarum */
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            /* Shadow perusaagum */
        }

        .gallery-img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            background: #fdfdfd;
            transition: transform 0.5s ease;
        }

        .gallery-box:hover .gallery-img {
            transform: scale(1.1);
            /* Image mella zoom aagum */
        }
    </style>

    <div
        style="max-width: 1200px; margin: 20px auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; padding: 0 20px;">

        <div class="gallery-box">
            <img src="{{ asset('images/icon1.jpg') }}" class="gallery-img">
        </div>

        <div class="gallery-box">
            <img src="{{ asset('images/icon2.jpg') }}" class="gallery-img">
        </div>

        <div class="gallery-box">
            <img src="{{ asset('images/icon3.jpg') }}" class="gallery-img">
        </div>

        <div class="gallery-box">
            <img src="{{ asset('images/icon4.jpg') }}" class="gallery-img">
        </div>

    </div>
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

            <p style="margin: 10px 0;">© 2026 Copyright <span style="color: #e32a2a; font-weight: bold;">Sri padmavathi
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