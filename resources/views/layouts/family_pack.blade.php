<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Price List - Sri padmavathi Crackers</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
    <div style="background: #cc0000; color: white; padding: 12px 0; z-index: 100;">
        <marquee behavior="scroll" direction="left" scrollamount="8" style="font-weight: bold; font-size: 16px;">
            🚀 Booking open for all india delivery !!! Order Now and Get the Best Crackers !!! 🚀
        </marquee>
    </div>
    <style>
        .header-logo-container {
            /* Page load aagum pothu logo mela irundhu kulla vizhum */
            animation: logoDropBounce 1.5s ease-out forwards;
            opacity: 0;
            position: relative;
        }

        @keyframes logoDropBounce {
            0% {
                transform: translateY(-100px);
                opacity: 0;
            }

            60% {
                transform: translateY(15px);
                opacity: 1;
            }

            80% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Wholesale Text-ukkum animation sethurukaen */
        .center-text-mass {
            animation: textGlow 2s infinite alternate;
        }

        @keyframes textGlow {
            from {
                text-shadow: 0 0 10px #fff, 0 0 20px #ffcc00;
            }

            to {
                text-shadow: 0 0 20px #fff, 0 0 40px #ff4d4d;
            }
        }
    </style>

    <header style="background: white; border-bottom: 1px solid #ddd; padding: 10px 0;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="header-logo-container"
                    style="background: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden; margin-right: 15px;">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" style="width: 100%;">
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

    <div
        style="background: #00bcd4; color: white; text-align: center; padding: 12px; font-size: 13px; font-weight: bold;">
        Minimum Order ₹2000 (Tamilnadu) | Other States ₹4000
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
    <style>
        /* 1. Logo Animation (Top Header Logo) */
        .header-logo {
            animation: dropAndGlow 2s ease-out forwards;
            filter: drop-shadow(0 0 5px rgba(255, 204, 0, 0.5));
        }

        @keyframes dropAndGlow {
            0% {
                transform: translateY(-50px);
                opacity: 0;
            }

            60% {
                transform: translateY(10px);
            }

            100% {
                transform: translateY(0);
                opacity: 1;
                filter: drop-shadow(0 0 15px #ffcc00);
            }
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
    <div class="banner-full-yellow">
        <h1 class="center-text-mass">Wholesale Crackers Sivakasi</h1>
        <img src="{{ asset('images/logo.png') }}" class="circle-zoom-bg" alt="Diwali Sale">
    </div>
    <div class="grand-total-bar" style="background: #330033; color: #ffcc00; text-align: center; padding: 5px;">
        Grand Total: <span id="grand-total-val">0.00</span>
    </div>

    <div class="table-section-wrapper">
        <table class="mass-table">
            <thead>
                <tr style="background-color: #ff1a1a; color: white;">
                    <th style="padding: 15px; border: 1px solid #444;">Image</th>
                    <th style="padding: 15px; border: 1px solid #444;">Video</th>
                    <th style="padding: 15px; border: 1px solid #444;">Product Name</th>
                    <th style="padding: 15px; border: 1px solid #444;">Content</th>
                    <th style="padding: 15px; border: 1px solid #444;">Actual Price</th>
                    <th style="padding: 15px; border: 1px solid #444;">Discount</th>
                    <th style="padding: 15px; border: 1px solid #444;">Amount</th>
                    <th style="padding: 15px; border: 1px solid #444;">Quantity</th>
                    <th style="padding: 15px; border: 1px solid #444;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background-color: #ffcc00; color: black; font-weight: 900; text-align: center;">
                    <td colspan="9" style="padding: 12px; font-size: 20px;">SPARKLERS</td>
                </tr>
                <tr style="text-align: center; border-bottom: 1px solid #333;">
                    <td style="padding: 10px;"><img src="{{ asset('images/logo.png') }}" width="45"></td>
                    <td><img src="{{ asset('images/logo.png') }}" width="45"></td>
                    <td style="color: white;">Test Product</td>
                    <td style="color: white;">Box</td>
                    <td style="color: #00cccc;">₹ 500.00</td>
                    <td style="color: #ff00ff;">80%</td>
                    <td style="color: #ffcc00; font-weight: bold; font-size: 18px;">₹ 100.00</td>
                    <td><input type="number" style="width: 60px; text-align: center;" value="0"></td>
                    <td style="color: #00cccc;">0.00</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div
        style="background: #e32a2a; padding: 40px; border-radius: 10px; width: 80%; margin: 80px auto 20px auto; color: white; font-family: sans-serif; position: relative; z-index: 200;">

        <h2
            style="text-align: center; margin: auto color: white; margin-bottom: 30px; font-size: 32px; font-weight: bold;">
            Customer Details
        </h2>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: center;">
            <label>Customer Name</label> <input type="text" style="padding: 8px; border-radius: 5px; border: none;">
            <label>Mobile Number</label> <input type="text" style="padding: 8px; border-radius: 5px; border: none;">
            <label>Mobile (Optional)</label> <input type="text" style="padding: 8px; border-radius: 5px; border: none;">
            <label>Email Address</label> <input type="email" style="padding: 8px; border-radius: 5px; border: none;">
            <label>Address</label> <textarea
                style="padding: 8px; border-radius: 5px; border: none; height: 60px;"></textarea>
            <label>State</label>
            <select style="padding: 8px; border-radius: 5px; border: none;">
                <option>Select State</option>
                <option>Tamil Nadu</option>
                <option>Kerala</option>
            </select>

            <label>Total</label>
            <input type="text" id="form-total" readonly
                style="padding: 8px; border-radius: 5px; border: none; background: #eee;">

            <label>Discount</label>
            <input type="text" id="form-discount" readonly
                style="padding: 8px; border-radius: 5px; border: none; background: #eee;">

            <label>Grand Total</label>
            <input type="text" id="form-grand-total" readonly
                style="padding: 8px; border-radius: 5px; border: none; background: #eee; font-weight: bold;">
        </div>

        <button
            style="width: 100%; background: #ffcc00; color: black; padding: 15px; border: none; border-radius: 5px; font-weight: bold; font-size: 18px; margin-top: 20px; cursor: pointer;">
            Order Now
        </button>
    </div>
    <script>
        document.addEventListener('input', function (e) {
            if (e.target.type === 'number') {
                const row = e.target.closest('tr');

                // 1. Row Calculation
                // Actual Price (Cell 4) and Discounted Amount (Cell 6)
                const actualPrice = parseFloat(row.cells[4].innerText.replace(/[^\d.-]/g, '')) || 0;
                const finalAmount = parseFloat(row.cells[6].innerText.replace(/[^\d.-]/g, '')) || 0;
                const qty = parseInt(e.target.value) || 0;

                // Row Total
                const rowTotal = finalAmount * qty;
                row.cells[8].innerText = rowTotal.toFixed(2);

                // 2. Full Form Update
                updateFullSummary();
            }
        });

        function updateFullSummary() {
            let totalActualAmount = 0;
            let totalFinalAmount = 0;

            const rows = document.querySelectorAll('.mass-table tbody tr');
            rows.forEach(row => {
                // Check if it's a product row (not a category row)
                if (row.cells.length > 5 && row.cells[8]) {
                    const qty = parseInt(row.querySelector('input').value) || 0;
                    const actual = parseFloat(row.cells[4].innerText.replace(/[^\d.-]/g, '')) || 0;
                    const final = parseFloat(row.cells[6].innerText.replace(/[^\d.-]/g, '')) || 0;

                    totalActualAmount += (actual * qty);
                    totalFinalAmount += (final * qty);
                }
            });

            const totalDiscount = totalActualAmount - totalFinalAmount;

            // Form fields update
            document.getElementById('form-total').value = totalActualAmount.toFixed(2);
            document.getElementById('form-discount').value = totalDiscount.toFixed(2);
            document.getElementById('form-grand-total').value = totalFinalAmount.toFixed(2);

            // Mela irukkara Grand Total bar-ukkum update
            const topGrand = document.getElementById('grand-total-val');
            if (topGrand) topGrand.innerText = totalFinalAmount.toFixed(2);
        }
    </script>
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
                    Sri padmavathi Crackers is a leading Best online wholesale crackers sivakasi.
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


</body>

</html>