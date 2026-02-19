<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sree Gokulam Crackers - Price List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Full Screen Background */
        body {
            background-color: #003333;
            color: white;
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
        }

        /* Top Navigation Bar */
        .top-red-line {
            background: #cc0000;
            height: 35px;
            color: white;
            text-align: right;
            padding: 5px 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .white-nav {
            background: white;
            padding: 10px 0;
            border-bottom: 2px solid #ddd;
        }

        .nav-links a {
            color: black;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }

        .nav-links a.active {
            color: #cc0000;
        }

        /* Scheme Table Styling */
        .scheme-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            border: 3px solid #000;
        }

        .scheme-table th {
            background: #cc0000;
            color: white;
            padding: 12px;
            border: 2px solid #000;
            text-align: center;
        }

        .scheme-table td {
            background: #ffcc00;
            color: black;
            padding: 10px;
            border: 2px solid #000;
            font-weight: bold;
            text-align: center;
        }

        /* Discount Badge */
        .discount-badge {
            position: absolute;
            right: 20px;
            top: 150px;
            background: #ffcc00;
            color: black;
            padding: 15px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px dashed #cc0000;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="top-red-line">Booking open for all india delivery</div>
    <div class="white-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="70">
            <div class="nav-links">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="/price-list" class="active">Price List</a>
                <a href="/family-pack">Family Pack</a>
                <a href="/gallery">Gallery</a>
                <a href="/contact">Contact</a>
            </div>
        </div>
    </div>

    <div class="container py-5 position-relative">
        <div class="discount-badge">80%<br>DISCOUNT</div>

        <div class="text-center">
            <h1 style="color: #ffcc00; font-weight: bold; font-size: 40px;">SREE GOKULAM CRACKERS (ஸ்ரீ கோகுலம்
                கிராக்கர்ஸ்)</h1>
            <h3 class="mb-2">Diwali Crackers Fund Scheme 2026</h3>
            <p class="fs-5">9 மாதம் தவணை திட்டம் (9 மாதம் தவணை செலுத்தினால் 1 மாத தவணை இலவசம்)</p>
            <p class="text-warning fw-bold fs-5">Mobile No: 87608 44501 | NAME : Balamurugan</p>

            <h2 class="mt-4" style="color: #ffcc00; text-decoration: underline;">திட்ட விவரங்கள்</h2>
        </div>

        <div class="table-responsive">
            <table class="scheme-table shadow-lg">
                <thead>
                    <tr>
                        <th>SCHEME</th>
                        <th>PAYMENT X MONTHS</th>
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

        <div class="mt-5 pt-4 text-center">
            <h2 style="color: #ffcc00; font-weight: bold;">🛒 ORDER CALCULATOR (80% OFF)</h2>
            <div class="table-responsive mt-3">
                <table class="table table-bordered bg-white text-dark align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>ITEM NAME</th>
                            <th>PRICE</th>
                            <th>80% OFF</th>
                            <th style="width: 100px;">QTY</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            @php $d_price = $product->price * 0.20; @endphp
                            <tr>
                                <td class="text-start"><strong>{{ $product->product_name }}</strong></td>
                                <td><del class="text-danger">₹{{ $product->price }}</del></td>
                                <td class="text-success fw-bold">₹{{ number_format($d_price, 2) }}</td>
                                <td><input type="number" class="form-control qty-input" data-price="{{ $d_price }}"
                                        value="0" min="0"></td>
                                <td class="fw-bold">₹<span class="row-total">0.00</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="bg-light p-3 border text-dark text-end shadow-sm">
                    <h3 class="m-0 text-danger">Grand Total: <span id="final-total">₹0.00</span></h3>
                </div>
            </div>
        </div>
    </div>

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

</html>