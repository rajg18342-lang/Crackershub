<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="images/logo2.png">
    <title>Price List - Sri Padmavathi Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Base Styling from your screenshot */
        body {
            background-color: #003333;
            color: white;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }

        /* Top Red Bar with Curve */
        .top-red-section {
            background: #cc0000;
            height: 50px;
            position: relative;
        }

        .top-red-curve {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 70%;
            height: 100%;
            background: #cc0000;
            clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 0% 100%);
        }

        .contact-info-top {
            color: white;
            font-size: 12px;
            text-align: right;
            padding: 5px 20px;
            font-weight: bold;
        }

        /* Professional White Header */
        .white-header {
            background: white;
            padding: 15px 0;
            border-bottom: 2px solid #ddd;
        }

        .brand-name h2 {
            color: #cc0000;
            font-weight: 900;
            margin: 0;
            line-height: 1;
            font-size: 24px;
        }

        .brand-name p {
            color: #003366;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
            font-size: 12px;
        }

        /* Navigation Menu like About Page */
        .nav-links a {
            color: #333;
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: #f0f0f0;
        }

        .nav-links a.active {
            background: #4a69bd;
            color: white !important;
        }

        /* Scheme Table Styling */
        .scheme-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            border: 3px solid #000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .scheme-table th {
            background: #cc0000;
            color: white;
            padding: 15px;
            border: 2px solid #000;
            text-align: center;
            font-size: 16px;
        }

        .scheme-table td {
            background: #ffcc00;
            color: black;
            padding: 12px;
            border: 2px solid #000;
            font-weight: bold;
            text-align: center;
        }

        /* 80% Discount Badge */
        .discount-badge {
            position: absolute;
            right: 20px;
            top: 120px;
            background: #ffcc00;
            color: black;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px dashed #cc0000;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            z-index: 10;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>
    <script>
        document.addEventListener('input', function (e) {
            // Quantity box-la type panna mattum idhu work aagum
            if (e.target.classList.contains('qty-input')) {
                const row = e.target.closest('tr');

                // 1. Amount-ah edukka (class="final-amt")
                const priceCell = row.querySelector('.final-amt');
                const price = parseFloat(priceCell.innerText.replace(/[^\d.-]/g, '')) || 0;

                // 2. Quantity-ah edukka (class="qty-input")
                const qty = parseInt(e.target.value) || 0;

                // 3. Row Total-ah update panna (class="row-total")
                const rowTotal = price * qty;
                const totalCell = row.querySelector('.row-total');
                if (totalCell) {
                    totalCell.innerText = rowTotal.toFixed(2);
                }

                // 4. Mela irukkara Grand Total-ah (id="final-total") update panna
                updateGrandTotal();
            }
        });

        function updateGrandTotal() {
            let grandSum = 0;
            // Ella row-oda totals-ayum koottu
            document.querySelectorAll('.row-total').forEach(function (cell) {
                grandSum += parseFloat(cell.innerText) || 0;
            });

            // Unga ID 'final-total'-la value-ah mathu
            const grandDisplay = document.getElementById('final-total');
            if (grandDisplay) {
                grandDisplay.innerText = "₹ " + grandSum.toFixed(2);
            }
        }
    </script>

</head>

<body>
    <div style="background: #cc0000; color: white; padding: 12px 0; overflow: hidden; position: relative; z-index: 10;">
        <marquee behavior="scroll" direction="left" scrollamount="8" style="font-weight: bold; font-size: 16px;">
            🚀 Booking open for all india delivery !!! Order Now and Get the Best Crackers !!! 🚀
        </marquee>
    </div>

    <header style="background: white; border-bottom: 1px solid #ddd; position: relative; z-index: 5; padding: 10px 0;">
        <div class="container d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center">
                <div
                    style="background: white; width: 110px; height: 110px; border-radius: 50%; 
                        display: flex; align-items: center; justify-content: center; 
                        box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 2px solid #eee; 
                        overflow: hidden; margin-right: 15px; margin-top: 5px; /* Added margin to push it down from red bar */">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="animated-logo"
                        style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                <div style="display: flex; flex-direction: column;">
                    <h1 style="color: #cc0000; font-weight: 900; margin: 0; font-size: 28px; line-height: 1;">SRI
                        PADMAVATHI</h1>
                    <p style="color: #003366; font-weight: bold; margin: 0; letter-spacing: 3px; font-size: 12px;">
                        CRACKERS</p>
                </div>
            </div>

            <nav class="nav-links d-none d-lg-block">
                <a href="/" style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">Home</a>
                <a href="/about"
                    style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">About</a>
                <a href="/price-list"
                    style="text-decoration: none; color: #cc0000; border-bottom: 2px solid #cc0000; font-weight: bold; margin: 0 10px; padding-bottom: 5px;">Price
                    List</a>
                <a href="/family-pack"
                    style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">Family Pack</a>
                <a href="/gallery"
                    style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">Gallery</a>
                <a href="/blog" style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">Blog</a>
                <a href="/contact"
                    style="text-decoration: none; color: #333; font-weight: bold; margin: 0 10px;">Contact</a>
            </nav>
        </div>
    </header>

    <div
        style="background: #00bcd4; color: white; text-align: center; padding: 6px; font-size: 13px; font-weight: bold;">
        Minimum Order 2000 rs Only Tamilnadu, other states 4000 rs
    </div>

    <div class="container py-5 position-relative">
        <div class="discount-badge">80%<br>DISCOUNT</div>

        <div class="text-center">
            <h1 style="color: #ffcc00; font-weight: 900; font-size: 42px; text-shadow: 2px 2px #000;">SREE PADMAVATHI
                CRACKERS</h1>
            <h3 class="mb-2">Diwali Crackers Fund Scheme 2026</h3>
            <p class="fs-5">9 மாதம் தவணை திட்டம் (9 மாதம் தவணை செலுத்தினால் 1 மாத தவணை இலவசம்)</p>
            <p class="text-warning fw-bold fs-5">Mobile No: 87608 44501 | NAME : Balamurugan</p>

            <h2 class="mt-5" style="color: #ffcc00; text-decoration: underline; font-weight: bold;">திட்ட விவரங்கள்
            </h2>
        </div>

        <div class="table-responsive">
            <table class="scheme-table">
                <thead>
                    <tr>
                        <th>SCHEME</th>
                        <th>PAYMENT X 9 MONTHS</th>
                        <th>TOTAL INSTALLMENT + BONUS</th>
                        <th>TOTAL AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>300</td>
                        <td>300 X 9 மாதம்</td>
                        <td>2700+300</td>
                        <td>3000</td>
                    </tr>
                    <tr>
                        <td>500</td>
                        <td>500 X 9 மாதம்</td>
                        <td>4500+500</td>
                        <td>5000</td>
                    </tr>
                    <tr>
                        <td>750</td>
                        <td>750 X 9 மாதம்</td>
                        <td>6750+750</td>
                        <td>7500</td>
                    </tr>
                    <tr>
                        <td>1000</td>
                        <td>1000 X 9 மாதம்</td>
                        <td>9000+1000</td>
                        <td>10000</td>
                    </tr>
                    <tr>
                        <td>1300</td>
                        <td>1300 X 9 மாதம்</td>
                        <td>11700+1300</td>
                        <td>13000</td>
                    </tr>
                    <tr>
                        <td>1500</td>
                        <td>1500 X 9 மாதம்</td>
                        <td>13500+1500</td>
                        <td>15000</td>
                    </tr>
                    <tr>
                        <td>2000</td>
                        <td>2000 X 9 மாதம்</td>
                        <td>18000+2000</td>
                        <td>20000</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <style>
            /* 1. Body level-la side gaps-ah eliminate panna */
            body {
                margin: 0 !important;
                padding: 0 !important;
                background-color: #013220 !important;
                /* Full Dark Green Page */
                overflow-x: hidden;
                /* Side scroll varaama irukka */
            }

            /* 2. Unga code-la irukura .main-wrapper-ah ippidi update pannunga */
            .main-wrapper {
                width: 100vw !important;
                /* Viewport width: screen-oda full end-ku pogum */
                min-height: 100vh;
                margin-left: calc(-50vw + 50%);
                /* Idhu thaan side gaps-ah force panni cover pannum */
                margin-right: calc(-50vw + 50%);
                background-color: #013220 !important;
                padding: 0 !important;
            }

            /* 3. Banner Zoom (Neenga set pannadhae nalla irukku) */
            .banner-zoom-container {
                width: 100%;
                height: 600px;
                /* Height-ah koraikanum na koraichukko thala */
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #ffcc00;
            }

            .banner-zoom-container img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover;
                /* Circle center-la Zoom-ah vara */
            }
        </style>

        <div class="main-wrapper">
            <div
                style="background-color: #013220; padding: 20px 0; display: flex; flex-direction: column; align-items: center; width: 100%;">
            </div>
            <div class="banner-zoom-container" style="background-color: #ppss2;"> <img
                    src="{{ asset('images/logo.png') }}" class="banner-blink" alt="Blinking Banner">
            </div>
            <div class="table-responsive" style="width: 100%; margin: 0;">
                <table class="cracker-table" style="width: 100% !important; background-color: #1a1a1a; color: white;">
                </table>
            </div>
            <div class="main-wrapper">
                <div class="grand-total-container">
                    <div style="text-align: center;">
                        <span style="color: #ffcc00; font-weight: bold; font-size: 18px;">GRAND TOTAL:</span>
                        <span id="final-total"
                            style="color: #00ffcc; font-weight: 900; font-size: 32px; margin-left: 20px;">₹
                            0.00</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="cracker-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Video</th>
                                <th>Product Name</th>
                                <th>Actual Price</th>
                                <th>Discount OFF</th>
                                <th>Amount</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 40px;">
                                    SPARKLERS</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('mASnp45F11A')">▶</a>
                                </td>
                                <td>10 CM Electric Sparklers (10 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">65.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">52.00</td>
                                <td style="color: #ffff00; font-weight: bold;">13.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item2.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('RaEEzTnfHVA')">▶</a>
                                </td>
                                <td class="prod-name-cell">10 CM Colour Sparklers (10 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">75.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">60.00</td>
                                <td style="color: #ffff00; font-weight: bold;">15.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item3.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('mHUGdWCHxjo')">▶</a>
                                </td>
                                <td class="prod-name-cell">12 cm Electric sparklers (10 pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">95.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">76.00</td>
                                <td style="color: #ffff00; font-weight: bold;">19.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item4.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('dWmua0fczHA')">▶</a>
                                </td>
                                <td class="prod-name-cell">12 cm colour sparklers (10 pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">105.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">84.00</td>
                                <td style="color: #ffff00; font-weight: bold;">21.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item5.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('qqFtTo3paGE')">▶</a>
                                </td>
                                <td class="prod-name-cell">15 CM Electric Sparklers (10 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">150.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">120.00</td>
                                <td style="color: #ffff00; font-weight: bold;">30.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item6.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('AQBfMVLODKk')">▶</a>
                                </td>
                                <td class="prod-name-cell">15 CM Colour Sparklers (10 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">175.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">140.00</td>
                                <td style="color: #ffff00; font-weight: bold;">35.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item7.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('HglKAEuhoFw')">▶</a>
                                </td>
                                <td class="prod-name-cell">15 CM Red Sparklers (10 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">200.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">160.00</td>
                                <td style="color: #ffff00; font-weight: bold;">40.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item8.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('/30dtB_0t9dY')">▶</a>
                                </td>
                                <td class="prod-name-cell">30 cm Electric sparklers (5 pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">175.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">140.00</td>
                                <td style="color: #ffff00; font-weight: bold;">35.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item9.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('eISrhxab4wE')">▶</a>
                                </td>
                                <td class="prod-name-cell">30 CM Green Sparklers (5 Pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">225.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">180.00</td>
                                <td style="color: #ffff00; font-weight: bold;">45.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>

                            <tr>
                                <td><img src="{{ asset('images/item10.jpg') }}" width="35" class="clickable-img"
                                        alt="Product Image"></td>
                                <td>
                                    <a href=" javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('lyP3eUP4e6k')">▶</a>
                                </td>
                                <td class="prod-name-cell">Rotating sparklers (1 pcs)</td>
                                <td style="color: #00ffff; text-decoration: line-through;">900.00</td>
                                <td style="color: #ff00ff; text-decoration: line-through;">720.00</td>
                                <td style="color: #ffff00; font-weight: bold;">180.00</td>
                                <td><input type="number" class="qty-input" value="0"></td>
                                <td style="color: #00ffcc; font-weight: bold;">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 40px;">
                                    FLOWER POST</td>
                            </tr>

                            <tr class="product-row">
                                <td><img src="flower_pot_big.jpg" class="clickable-img" width="40"></td>
                                <td>
                                    <a href="javascript:void(0)" class="sri-play-btn"
                                        onclick="openVideo('0Z56JCq7Uj0')">▶</a>
                                </td>
                                <td class="prod-name-cell">Flower Pots Big (10 Pcs)</td>
                                <td class="old-price">375.00</td>
                                <td class="disc-price">300.00</td>
                                <td class="final-amt">75.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>
                                <td class="row-total">0.00</td>
                            </tr>

                            <tr class="product-row">
                                <td><img src="flower_pot_special.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Flower Pots Special (10 Pcs)</td>
                                <td class="old-price">450.00</td>
                                <td class="disc-price">360.00</td>
                                <td class="final-amt">90.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="flower_pot_special.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Flower Post Ashoka (10 Pcs)</td>
                                <td class="old-price">650.00</td>
                                <td class="disc-price">520.00</td>
                                <td class="final-amt">130.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="flower_pot_special.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Colour Koti (10 Pcs)</td>
                                <td class="old-price">900.00</td>
                                <td class="disc-price">720.00</td>
                                <td class="final-amt">180.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="flower_pot_special.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Tricolour(10 Pcs)</td>
                                <td class="old-price">1050.00</td>
                                <td class="disc-price">840.00</td>
                                <td class="final-amt">120.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    GROUND CRAKKARAS</td>
                            </tr>

                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Ground Chakkaras Big (10 Pcs)</td>
                                <td class="old-price">150.00</td>
                                <td class="disc-price">120.00</td>
                                <td class="final-amt">30.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>

                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Ground Chakkaras Ashoka (10 Pcs)</td>
                                <td class="old-price">200.00</td>
                                <td class="disc-price">160.00</td>
                                <td class="final-amt">40.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Ground Chakkaras Special (10 Pcs)</td>
                                <td class="old-price">350.00</td>
                                <td class="disc-price">280.00</td>
                                <td class="final-amt">70.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Ground Chakkaras Deluxe (10 Pcs)</td>
                                <td class="old-price">550.00</td>
                                <td class="disc-price">440.00</td>
                                <td class="final-amt">110.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Disco wheel (300 Pcs)</td>
                                <td class="old-price">300.00</td>
                                <td class="disc-price">240.00</td>
                                <td class="final-amt">60.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Planet wheeling show (500 Pcs)</td>
                                <td class="old-price">1100.00</td>
                                <td class="disc-price">880.00</td>
                                <td class="final-amt">220.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_ashoka.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">WHSHTLING WHEEL (500 Pcs)</td>
                                <td class="old-price">625.00</td>
                                <td class="disc-price">500.00</td>
                                <td class="final-amt">125.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    ONE SOUND CRACKERS</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">23/4" kuruvi Crackers (1 pkt)</td>
                                <td class="old-price">45.00</td>
                                <td class="disc-price">36.00</td>
                                <td class="final-amt">9.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">31/2" Lakshmi Crackers(1 pkt)</td>
                                <td class="old-price">65.00</td>
                                <td class="disc-price">52.00</td>
                                <td class="final-amt">13.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">4"Lakshmi Crackers(16 ply)(1 pkt)</td>
                                <td class="old-price">175.00</td>
                                <td class="disc-price">140.00</td>
                                <td class="final-amt">35.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">2 Sound Crackers(1 pkt)</td>
                                <td class="old-price">175.00</td>
                                <td class="disc-price">140.00</td>
                                <td class="final-amt">35.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    COLOUR CANDLES</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">HI TECH Candle(10 pcs)</td>
                                <td class="old-price">625.00</td>
                                <td class="disc-price">500.00</td>
                                <td class="final-amt">125.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Wonderala Candle(102 pcs)</td>
                                <td class="old-price">625.00</td>
                                <td class="disc-price">500.00</td>
                                <td class="final-amt">125.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Water Fall & Pop Corn Candle(102 pcs)</td>
                                <td class="old-price">1050.00</td>
                                <td class="disc-price">840.00</td>
                                <td class="final-amt">210.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    Bijili Crackers</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Red Bijili</td>
                                <td class="old-price">175.00</td>
                                <td class="disc-price">140.00</td>
                                <td class="final-amt">35.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    ROCKETS</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Rockets Bomb(OR)Colour Rocket(120 pcs)</td>
                                <td class="old-price">275.00</td>
                                <td class="disc-price">220.00</td>
                                <td class="final-amt">55.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Whistling Rocket</td>
                                <td class="old-price">650.00</td>
                                <td class="disc-price">520.00</td>
                                <td class="final-amt">130.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>

                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    ATOM BOMB</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Hydro bomb (150 pcs)</td>
                                <td class="old-price">300.00</td>
                                <td class="disc-price">240.00</td>
                                <td class="final-amt">60.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">King of King (150 pcs)</td>
                                <td class="old-price">400.00</td>
                                <td class="disc-price">320.00</td>
                                <td class="final-amt">80.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Classic Bomb Green and Dracer Bomb(300 pcs)</td>
                                <td class="old-price">475.00</td>
                                <td class="disc-price">380.00</td>
                                <td class="final-amt">95.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Agni Mega Bomb(300 pcs)</td>
                                <td class="old-price">1000.00</td>
                                <td class="disc-price">800.00</td>
                                <td class="final-amt">200.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    MINI FOUNTAIN</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Shower(20 pcs)</td>
                                <td class="old-price">500.00</td>
                                <td class="disc-price">400.00</td>
                                <td class="final-amt">100.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Mini Mini(500 pcs)</td>
                                <td class="old-price">750.00</td>
                                <td class="disc-price">600.00</td>
                                <td class="final-amt">150.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>

                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Poga 5 Colour(500 pcs)</td>
                                <td class="old-price">650.00</td>
                                <td class="disc-price">520.00</td>
                                <td class="final-amt">130.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    THIRUMALA SPECIAL FOUNTAIN</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Ultra Voltage(or)lollipop fountain(1000 pcs)</td>
                                <td class="old-price">500.00</td>
                                <td class="disc-price">400.00</td>
                                <td class="final-amt">100.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Thirumala peacock feather(or)moijto fountain(350 pcs)</td>
                                <td class="old-price">500.00</td>
                                <td class="disc-price">400.00</td>
                                <td class="final-amt">100.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">thirumala peacock feather(or)moijto fountain(350 pcs)</td>
                                <td class="old-price">500.00</td>
                                <td class="disc-price">400.00</td>
                                <td class="final-amt">100.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    FOUNTAIN IN COLOUR FANCY SHORT [NEW]</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Rain&shiny(4 colour mix) (700 pcs)</td>
                                <td class="old-price">950.00</td>
                                <td class="disc-price">760.00</td>
                                <td class="final-amt">190.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    ADIYAL PAPER BOMB</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Adiyal1/4kg(1120 pcs)</td>
                                <td class="old-price">550.00</td>
                                <td class="disc-price">440.00</td>
                                <td class="final-amt">110.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Adiyal1/2kg(1120 pcs)</td>
                                <td class="old-price">1000.00</td>
                                <td class="disc-price">800.00</td>
                                <td class="final-amt">200.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Adiyal 1kg(300 pcs)</td>
                                <td class="old-price">250.00</td>
                                <td class="disc-price">200.00</td>
                                <td class="final-amt">50.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="category-header">
                                <td colspan="10"
                                    style="background-color: #ffcc00; color: #000; font-weight: bold; text-align: center; height: 35px;">
                                    CHILLDREN GUN</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Emu egg(200 pcs)</td>
                                <td class="old-price">900.00</td>
                                <td class="disc-price">720.00</td>
                                <td class="final-amt">180.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Sound marrige(150 pcs)</td>
                                <td class="old-price">275.00</td>
                                <td class="disc-price">220.00</td>
                                <td class="final-amt">55.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Pistol 5G(550 pcs)</td>
                                <td class="old-price">1100.00</td>
                                <td class="disc-price">880.00</td>
                                <td class="final-amt">220.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Lollipop(550 pcs)</td>
                                <td class="old-price">1150.00</td>
                                <td class="disc-price">920.00</td>
                                <td class="final-amt">230.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">cartoon shower(450 pcs)</td>
                                <td class="old-price">900.00</td>
                                <td class="disc-price">720.00</td>
                                <td class="final-amt">180.00</td>
                                <td style="color: #ff4444; font-weight: bold; font-size: 11px;">Out of stock</td>

                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Mottu Patlu(600 pcs)</td>
                                <td class="old-price">1300.00</td>
                                <td class="disc-price">1040.00</td>
                                <td class="final-amt">260.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>
                            <tr class="product-row">
                                <td><img src="chakra_big.jpg" class="clickable-img" width="40"></td>
                                <td><a href="#" class="sri-play-btn">▶</a></td>
                                <td class="prod-name-cell">Golden peacock(750 pcs)</td>
                                <td class="old-price">675.00</td>
                                <td class="disc-price">540.00</td>
                                <td class="final-amt">135.00</td>
                                <td><input type="number" class="qty-input" value="0" min="0"></td>
                                <td class="row-total">0.00</td>
                            </tr>

                            </tbodyt>
                            <div id="imgModal" class="custom-modal" onclick="this.style.display='none'">
                                <div class="modal-white-box" onclick="event.stopPropagation()">
                                    <span class="close-btn"
                                        onclick="document.getElementById('imgModal').style.display='none'">&times;</span>

                                    <div style="position: relative; display: inline-block;">
                                        <img id="popupImg" src=""
                                            style="max-width: 100%; display: block; border-radius: 4px;">

                                        <div class="watermark-text">sree padmavathi crackers</div>
                                    </div>

                                    <div id="imgCaption" style="color:black; margin-top:10px; font-weight:bold;"></div>
                                </div>
                            </div>
                            <div id="videoModal"
                                style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); z-index:9999; text-align:center;">
                                <span onclick="closeVideo()"
                                    style="color:white; font-size:40px; position:absolute; right:20px; top:10px; cursor:pointer;">&times;</span>
                                <div id="videoContainer" style="margin-top:100px;">
                                </div>
                            </div>

                            <script>
                                function openVideo(videoId) {
                                    document.getElementById('videoModal').style.display = 'block';
                                    // Iframe code inga thaan varum
                                    document.getElementById('videoContainer').innerHTML =
                                        '<iframe width="80%" height="450" src="https://www.youtube.com/embed/' + videoId + '?autoplay=1" frameborder="0" allowfullscreen></iframe>';
                                }

                                function closeVideo() {
                                    document.getElementById('videoModal').style.display = 'none';
                                    document.getElementById('videoContainer').innerHTML = ''; // Box moodumbothu video stop aagidum
                                }
                            </script>

                            <style>
                                .product-row {
                                    background-color: #111;
                                    /* Dark background as per Srigokulam */
                                    border-bottom: 1px solid #333;
                                }

                                .prod-name-cell {
                                    color: #fff;
                                    text-align: left;
                                    padding-left: 20px;
                                    font-size: 14px;
                                }

                                .qty-input {
                                    width: 60px;
                                    text-align: center;
                                    font-weight: bold;
                                }

                                .sri-play-btn {
                                    background: #f00;
                                    color: #fff !important;
                                    border-radius: 5px;
                                    padding: 2px 10px;
                                    text-decoration: none;
                                }
                            </style>
                            <style>
                                /* Watermark Style - Text Mattum */
                                .watermark-text {
                                    position: absolute;
                                    top: 50%;
                                    left: 50%;
                                    transform: translate(-50%, -50%) rotate(-30deg);
                                    /* Chinna cross angle */
                                    font-size: 20px;
                                    /* Size unga viruppathukku mathikalam */
                                    font-weight: 800;
                                    color: rgba(255, 0, 0, 0.4);
                                    /* White color with 50% transparency */
                                    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
                                    /* Text nalla theriya light shadow */
                                    white-space: nowrap;
                                    pointer-events: none;
                                    /* Image-ah thoda thonthara irukathu */
                                    font-family: 'Arial Black', sans-serif;
                                    text-transform: lowercase;
                                    /* Screenshot-la irukkaramaari lowercase */
                                }

                                /* Close Button - Correct position-la irukka */
                                .close-btn {
                                    position: absolute;
                                    top: 5px;
                                    right: 10px;
                                    color: #888;
                                    font-size: 28px;
                                    cursor: pointer;
                                    z-index: 10;
                                }
                            </style>
                            <style>
                                .custom-modal {
                                    display: none;
                                    position: fixed;
                                    z-index: 9999;
                                    left: 0;
                                    top: 0;
                                    width: 100%;
                                    height: 100%;
                                    background: rgba(0, 0, 0, 0.85);
                                    /* Black transparent background */
                                    align-items: center;
                                    justify-content: center;
                                }

                                .modal-white-box {
                                    background: white;
                                    padding: 20px;
                                    border-radius: 10px;
                                    text-align: center;
                                    max-width: 90%;
                                    position: relative;
                                }

                                .modal-white-box img {
                                    max-width: 100%;
                                    max-height: 70vh;
                                    /* Screen-la 70% height varum */
                                    border-radius: 5px;
                                    display: block;
                                }

                                .close-btn {
                                    position: absolute;
                                    top: -10px;
                                    right: -10px;
                                    background: red;
                                    color: white;
                                    width: 30px;
                                    height: 30px;
                                    border-radius: 50%;
                                    line-height: 30px;
                                    cursor: pointer;
                                    font-weight: bold;
                                }
                            </style>
                            <style>
                                /* Table cells-ku fixed height kudukkarom */
                                .cracker-table td {
                                    height: 70px !important;
                                    /* Ella row-vum ore height-la irukkum */
                                    padding: 0px !important;
                                    vertical-align: middle;
                                    border: 2px solid #ffffff !important;
                                }

                                /* Image irukkura box-oda size fix panrom */
                                .img-box {
                                    width: 60px;
                                    /* Box width */
                                    height: 50px;
                                    /* Row height-ku match aaganum */
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                }

                                .clickable-img {
                                    max-width: 40px;
                                    /* Image size chinna-dha irukanum row viriyaama irukka */
                                    max-height: 40px;
                                    object-fit: contain;
                                    cursor: pointer;
                                    transition: 0.3s;
                                }
                            </style>
                            <script>
                                // 1. Ella clickable images-aiyum select panrom
                                const images = document.querySelectorAll('.clickable-img');
                                const modal = document.getElementById('imgModal');
                                const modalImg = document.getElementById('popupImg');
                                const captionText = document.getElementById('imgCaption');

                                images.forEach(img => {
                                    img.onclick = function () {
                                        // Modal-ah open panrom (Flex use panna dhaan center-la varum)
                                        modal.style.display = "flex";

                                        // Click panna image-oda source-ah modal image-ku mathurom
                                        modalImg.src = this.src;

                                        // Optional: Product name-ah caption-ah kaata (Row structure poruthu)
                                        let row = this.closest('tr');
                                        let prodName = row.querySelector('.prod-name-cell') ? row.querySelector('.prod-name-cell').innerText : "";
                                        captionText.innerHTML = prodName;
                                    }
                                });

                                // Close button click panna modal close aaganum
                                document.querySelector('.close-btn').onclick = function () {
                                    modal.style.display = "none";
                                }

                                // Modal-ku veliya click pannalum close aaganum
                                window.onclick = function (event) {
                                    if (event.target == modal) {
                                        modal.style.display = "none";
                                    }
                                }
                            </script>
                            <style>
                                /* Table general setting - 100% white border and center align */
                                .cracker-table td,
                                .cracker-table th {
                                    border: 1px solid #ffffff !important;
                                    /* Inga white color add pannitaen */
                                    padding: 10px 5px;
                                    text-align: center !important;
                                    /* Product name-um ippo center-la varum */
                                    vertical-align: middle;
                                    font-family: sans-serif;
                                    color: white;
                                    /* Text white-ah irundha dark green-la nalla theriyum */
                                }

                                /* Input box style */
                                .qty-input {
                                    width: 55px;
                                    height: 30px;
                                    text-align: center;
                                    font-weight: bold;
                                    border: 1px solid #ccc;
                                    border-radius: 4px;
                                    color: black;
                                    /* Input ulla adikkira number black-la theriyum */
                                }

                                /* Category header (Yellow row) */
                                .category-header {
                                    background-color: #ffcc00;
                                    color: black !important;
                                    font-weight: bold;
                                    text-align: center;
                                }
                            </style>
                            <style>
                                /* Page gaps reset */
                                * {
                                    margin: 0;
                                    padding: 0;
                                    box-sizing: border-box;
                                }

                                /* Grand Total Section */
                                .grand-total-container {
                                    background: #330033;
                                    /* Dark Purple */
                                    border-top: 5px solid #ffcc00;
                                    border-bottom: 2px solid #ffcc00;
                                    padding: 15px 0;
                                    width: 100%;
                                    margin-bottom: 0 !important;
                                    /* Table-oda otti vara margin remove panniyachu */
                                }

                                /* Table Section */
                                .table-responsive {
                                    width: 100%;
                                    margin-top: 0 !important;
                                    /* Total bar-oda otti vara margin 0 */
                                    padding: 0;
                                }

                                .cracker-table {
                                    width: 100% !important;
                                    border-collapse: collapse;
                                    /* Table lines connect panna */
                                    border: none;
                                    margin: 0;
                                }

                                /* Header Red Color (From Screenshot) */
                                .cracker-table thead th {
                                    background-color: #e31e24;
                                    color: white;
                                    padding: 12px;
                                    border: 1px solid #444;
                                    font-size: 14px;
                                }
                            </style>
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
</body>
</table>
</div>
<div class="full-width-box" style="background-color: white; padding-top: 30px; padding-bottom: 50px;">

    <h2 class="form-title"
        style="text-align: center; color: #2c3e50; font-size: 32px; font-weight: bold; margin-bottom: 20px;">Customer
        Details</h2>

    <div class="form-section"
        style="background-color: #d32f2f; padding: 40px 20px; color: white; border-radius: 10px; margin: 0 auto; width: 90%; max-width: 800px;">

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Customer Name</label>
            <input type="text" style="width: 55%; padding: 10px; border-radius: 5px; border: none;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Whatsapp Number</label>
            <input type="tel" style="width: 55%; padding: 10px; border-radius: 5px; border: none;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Mobile Number</label>
            <input type="tel" style="width: 55%; padding: 10px; border-radius: 5px; border: none;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Email Address</label>
            <input type="email" style="width: 55%; padding: 10px; border-radius: 5px; border: none;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Address</label>
            <textarea rows="3" style="width: 55%; padding: 10px; border-radius: 5px; border: none;"></textarea>
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Select State</label>
            <select style="width: 55%; padding: 10px; border-radius: 5px; border: none;">
                <option>Tamilnadu</option>
                <option>Others</option>
            </select>
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Total</label>
            <input type="text" id="form-total" readonly
                style="width: 55%; padding: 10px; border-radius: 5px; border: none; background: #eee;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Discount</label>
            <input type="text" id="form-discount" readonly
                style="width: 55%; padding: 10px; border-radius: 5px; border: none; background: #eee;">
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <label style="width: 40%; font-weight: bold;">Grand Total</label>
            <input type="text" id="form-grand-total" readonly
                style="width: 55%; padding: 10px; border-radius: 5px; border: none; background: #eee;">
        </div>

        <button type="submit"
            style="background-color: #ffcc00; color: #2c3e50; width: 100%; padding: 15px; border: none; font-weight: 900; font-size: 18px; border-radius: 5px; cursor: pointer; margin-top: 20px;">GET
            ESTIMATE NOW</button>
    </div>
</div>
<footer class="footer-section">
    <div class="footer-container">

        <div class="contact-card-red">
            <div class="contact-row">
                <span class="phone-icon-fix">📞</span>
                <div class="contact-info">
                    <p>padma</p>
                    <h4>8760844501</h4>
                </div>
            </div>

            <div class="contact-row">
                <span class="phone-icon-fix">📞</span>
                <div class="contact-info">
                    <p>Office</p>
                    <h4>8870308502</h4>
                </div>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 25px;">
                <span
                    style="border: 1.5px solid white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: bold;">f</span>
                <span
                    style="border: 1.5px solid white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: bold;">t</span>
                <span
                    style="border: 1.5px solid white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: bold;">G+</span>
                <span
                    style="border: 1.5px solid white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: bold;">in</span>
                <span
                    style="border: 1.5px solid white; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: bold;">p</span>
            </div>
        </div>

        <div class="footer-flex-grid">
            <div class="footer-column">
                <h3>Tags</h3>
                <ul>
                    <li>Online Crackers Sivakasi</li>
                    <li>Online Crackers in Sivakasi</li>
                    <li>Online Crackers Shopping</li>
                </ul>
            </div>

            <div class="footer-column">
                <h3>Short Notes</h3>
                <p style="max-width: 400px;">
                    Sri Padmavathi Crackers is a leading online pattasu kadai in sivakasi.
                    We deliver quality crackers at 80% discounted price, direct from sivakasi.
                </p>
            </div>

        </div>

    </div>
</footer>
<style>
    /* 1. Global Reset & Black Theme */

    .footer-section {
        background-color: #000000 !important;
        color: white;

        /* Modhalla 60px irundhadhai ippo 150px-ah mathiten. 
       Idhu thaan Tags and Notes-ah nalla keela thalli vidum. */
        padding: 150px 0 80px 0 !important;

        width: 100% !important;
        text-align: center;
    }

    .contact-card-red {
        background-color: #ff1a1a !important;
        /* Bright Red */
        display: inline-block;

        /* 1. Block size-ah kurikka padding-ah koraichiten */
        padding: 10px 60px !important;

        border-radius: 20px;
        text-align: left;
        min-width: 380px;
        margin-top: -100px !important;
        /* Yellow button-oda otti nikka */
        position: relative;
        z-index: 999;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8);
    }

    /* 2. Tags kulla irukkura extra gap-ah seri panna */
    .contact-row {
        display: flex;
        align-items: center;
        margin-bottom: 30px !important;
        /* Gap-ah 25px-la irundhu 15px-ah koraichiten */
    }


    .phone-icon-fix {
        font-size: 30px;
        color: #ffffff !important;
        margin-right: 20px;
        line-height: 1;
        /* Force icon visibility to White */
        filter: brightness(0) invert(1);
    }


    .contact-info h4 {
        color: #ffffff !important;
        font-size: 28px;
        font-weight: bold;
        margin: 0;
    }

    /* 4. Horizontal Alignment Fix (Tags & Notes Side-by-Side) */
    .footer-flex-grid {
        display: flex;
        /* Idhu thaan side-by-side kondu varum */
        justify-content: center;
        gap: 150px;
        flex-wrap: wrap;
        text-align: left;
        margin-top: 80px;
    }

    .footer-column h3 {
        color: #ffcc00 !important;
        /* Yellow Headings */
        font-size: 22px;
        margin-bottom: 25px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column li,
    .footer-column p {
        font-size: 15px;
        line-height: 2;
        opacity: 0.8;
    }
</style>

</html>