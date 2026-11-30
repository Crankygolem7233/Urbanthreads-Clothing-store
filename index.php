<?php
// Connect to the existing clothing_store database.
$conn = new mysqli("localhost", "root", "", "clothing_store");

$db_error = "";
$product = null;
$product_message = "";
$subscribe_message = "";
$subscribe_success = false;

if ($conn->connect_error) {
    $db_error = "Database connection failed. Please check your XAMPP/MySQL settings.";
} else {
    $conn->set_charset("utf8mb4");

    // Product lookup
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["prod_id"]) && $_GET["prod_id"] !== "") {
        $id = filter_input(INPUT_GET, "prod_id", FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            $product_message = "Please enter a valid product ID.";
        } else {
            $stmt = $conn->prepare(
                "SELECT product_id, product_name, category, price, stock_status
                 FROM products WHERE product_id = ?"
            );

            if ($stmt) {
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();
                $stmt->close();

                if (!$product) {
                    $product_message = "No product found with ID " . $id . ".";
                }
            } else {
                $product_message = "Unable to search right now. Please try again.";
            }
        }
    }

    // Newsletter subscription
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["subscribe_btn"])) {
        $email = filter_input(INPUT_POST, "user_email", FILTER_VALIDATE_EMAIL);

        if (!$email) {
            $subscribe_message = "Please enter a valid email address.";
        } else {
            $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");

            if ($stmt) {
                $stmt->bind_param("s", $email);

                if ($stmt->execute()) {
                    $subscribe_success = true;
                    $subscribe_message = "Thank you! You're now subscribed to Urban Threads updates.";
                } else {
                    $subscribe_message = "We couldn't save your email. Please try again.";
                }

                $stmt->close();
            } else {
                $subscribe_message = "Unable to subscribe right now. Please try again.";
            }
        }
    }
}

function escape_html($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Threads | Everyday Style</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #211f1d;
            --muted: #77716b;
            --paper: #f7f4ef;
            --white: #fff;
            --accent: #a66f4d;
            --line: #e9e2d9;
            --dark: #292522;
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: "DM Sans", Arial, sans-serif;
            line-height: 1.6;
        }

        a { color: inherit; text-decoration: none; }

        .site-header {
            background: rgba(247, 244, 239, .96);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(12px);
        }

        .nav-wrap {
            max-width: 1160px;
            margin: auto;
            padding: 15px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand span { color: var(--accent); }

        nav {
            display: flex;
            align-items: center;
            gap: 26px;
            font-size: 13px;
            font-weight: 600;
            color: #5f5953;
        }

        nav a:hover { color: var(--accent); }

        .hero {
            max-width: 1160px;
            margin: 28px auto 0;
            padding: 76px 7%;
            min-height: 390px;
            border-radius: 10px;
            box-shadow: 0 16px 40px rgba(42, 34, 27, .12);
            background:
                linear-gradient(90deg, rgba(25, 23, 21, .88), rgba(25, 23, 21, .28)),
                url("https://images.unsplash.com/photo-1675262204917-e954accf380b?auto=format&fit=crop&w=1800&q=85") center 42% / cover;
            color: white;
            display: flex;
            align-items: center;
        }

        .hero-content { max-width: 520px; }

        .eyebrow {
            color: #e3c2a8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 13px 0;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(38px, 6vw, 62px);
            line-height: 1.08;
            font-weight: 600;
        }

        .hero p {
            max-width: 430px;
            color: #eee8e2;
            font-size: 15px;
            margin-bottom: 27px;
        }

        .button {
            display: inline-block;
            border: 0;
            border-radius: 3px;
            padding: 12px 21px;
            background: var(--accent);
            color: white;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .button:hover { background: #89583c; transform: translateY(-2px); }

        main {
            max-width: 1160px;
            margin: auto;
            padding: 0 28px;
        }

        .section { padding: 70px 0 10px; }

        .section-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-heading .eyebrow { color: var(--accent); }

        .section-heading h2 {
            margin: 7px 0 8px;
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(29px, 4vw, 38px);
            line-height: 1.2;
        }

        .section-heading p {
            max-width: 580px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 14px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 10px 10px 17px;
            border-radius: 5px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(42, 34, 27, .09);
        }

        .product-card:hover img { transform: scale(1.03); }

        .product-card img {
            display: block;
            width: 100%;
            height: 265px;
            object-fit: cover;
            transition: transform .35s ease;
            background: #eee8e1;
        }

        .product-info { padding: 12px 7px 0; }

        .product-category {
            color: var(--accent);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .product-info h3 {
            margin: 4px 0;
            font-size: 15px;
            font-weight: 600;
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 9px;
        }

        .price { font-weight: 700; font-size: 14px; }

        .product-id { color: #9a928a; font-size: 11px; }

        .about-panel {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 35px;
            align-items: center;
            background: var(--white);
            border: 1px solid var(--line);
            padding: 34px;
            border-radius: 5px;
        }

        .about-panel h2 {
            margin: 0 0 13px;
            font: 600 31px/1.2 "Playfair Display", Georgia, serif;
        }

        .about-panel p { color: var(--muted); font-size: 14px; }

        .team {
            margin: 18px 0;
            padding-left: 19px;
            color: #514b45;
            font-size: 14px;
        }

        .team li { margin: 5px 0; }

        .about-points {
            background: #f5eee7;
            padding: 25px;
        }

        .about-points h3 { margin: 0 0 12px; font-size: 16px; }

        .about-points p {
            margin: 9px 0;
            color: #62584f;
        }

        .contact-line { margin: 5px 0 !important; color: var(--ink) !important; }

        .lookup-box, .newsletter {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 34px;
            text-align: center;
            border-radius: 5px;
        }

        .lookup-form, .newsletter-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        input[type="number"], input[type="email"] {
            width: min(100%, 330px);
            padding: 13px 14px;
            border: 1px solid #dcd3c9;
            border-radius: 3px;
            background: #fff;
            color: var(--ink);
            font: inherit;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid #c9a58c;
            outline-offset: 2px;
        }

        .result-wrap {
            max-width: 760px;
            margin: 24px auto 0;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }

        th, td { padding: 13px 14px; border-bottom: 1px solid var(--line); }

        th { background: var(--dark); color: white; font-weight: 600; }
        tr:nth-child(even) { background: #faf7f3; }

        .message { margin: 18px auto 0; font-size: 13px; font-weight: 600; }
        .success { color: #34734a; }
        .error { color: #b13e35; }

        .policy {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .policy-item {
            background: var(--white);
            border: 1px solid var(--line);
            padding: 23px;
            text-align: center;
        }

        .policy-item .symbol { font-size: 24px; }
        .policy-item h3 { margin: 8px 0 5px; font-size: 14px; }
        .policy-item p { margin: 0; color: var(--muted); font-size: 12px; }

        .newsletter { background: #eee5dc; }

        footer {
            margin-top: 70px;
            padding: 28px;
            background: var(--dark);
            color: #d9d0c8;
            text-align: center;
            font-size: 12px;
        }

        footer strong { color: white; letter-spacing: 2px; }

        @media (max-width: 850px) {
            .products { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .about-panel { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            .nav-wrap { padding: 13px 18px; flex-direction: column; gap: 10px; }
            nav { gap: 15px; flex-wrap: wrap; justify-content: center; }
            main { padding: 0 18px; }
            .hero { margin: 16px 18px 0; padding: 48px 25px; min-height: 350px; }
            .products { gap: 12px; }
            .product-card img { height: 190px; }
            .product-info h3 { font-size: 13px; }
            .about-panel, .lookup-box, .newsletter { padding: 23px 18px; }
            .policy { grid-template-columns: 1fr; }
            .section { padding-top: 55px; }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="nav-wrap">
        <a class="brand" href="#home">URBAN<span>THREADS.</span></a>
        <nav aria-label="Main navigation">
            <a href="#collection">Collection</a>
            <a href="#about">About</a>
            <a href="#lookup">Product Lookup</a>
            <a href="#policies">Policies</a>
        </nav>
    </div>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <div class="eyebrow">Everyday fashion · Made simple</div>
        <h1>Style that feels like you.</h1>
        <p>Discover comfortable everyday essentials and timeless pieces made to fit your personal style.</p>
        <a class="button" href="#collection">EXPLORE COLLECTION</a>
    </div>
</section>

<main>
    <section class="section" id="collection">
        <div class="section-heading">
            <div class="eyebrow">The edit</div>
            <h2>Featured Collection</h2>
            <p>Simple silhouettes, easy styling and everyday favourites. Find your next go-to piece.</p>
        </div>

        <div class="products">
            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=85" alt="Classic black hoodie">
                <div class="product-info">
                    <div class="product-category">Outerwear</div>
                    <h3>Classic Black Hoodie</h3>
                    <div class="product-bottom"><span class="price">₹1,299</span><span class="product-id">ID: 101</span></div>
                </div>
            </article>

            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85" alt="Graphic oversized T-shirt">
                <div class="product-info">
                    <div class="product-category">Tops</div>
                    <h3>Graphic Oversized T-Shirt</h3>
                    <div class="product-bottom"><span class="price">₹699</span><span class="product-id">ID: 102</span></div>
                </div>
            </article>

            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=700&q=85" alt="Slim fit denim jeans">
                <div class="product-info">
                    <div class="product-category">Bottoms</div>
                    <h3>Slim Fit Denim Jeans</h3>
                    <div class="product-bottom"><span class="price">₹1,499</span><span class="product-id">ID: 103</span></div>
                </div>
            </article>

            <article class="product-card">
                <img src="https://images.unsplash.com/photo-1517438476312-10d79c077509?auto=format&fit=crop&w=700&q=85" alt="Cargo utility pants">
                <div class="product-info">
                    <div class="product-category">Bottoms</div>
                    <h3>Cargo Utility Pants</h3>
                    <div class="product-bottom"><span class="price">₹1,799</span><span class="product-id">ID: 104</span></div>
                </div>
            </article>
        </div>
    </section>

    <section class="section" id="about">
        <div class="about-panel">
            <div>
                <div class="eyebrow">A little about us</div>
                <h2>Welcome to Urban Threads.</h2>
                <p>We are here for modern, comfortable and conscious everyday fashion. Our goal is to keep style simple, versatile and accessible.</p>
                <p><strong>Meet the team</strong></p>
                <ul class="team">
                    <li><strong>Srijan Vaid</strong></li>
                    <li><strong>Shrenik R Aradhya</strong></li>
                    <li><strong>Suprith A</strong></li>
                </ul>
                <p><strong>Get in touch</strong></p>
                <p class="contact-line">☎ Telephone: +91 97422 55187</p>
                <p class="contact-line">✉ Email: shrenikrabca26@blr.rvu.edu.in</p>
            </div>
            <div class="about-points">
                <h3>Why choose us?</h3>
                <p>✦ &nbsp; Premium craftsmanship</p>
                <p>✦ &nbsp; Inclusive styling</p>
                <p>✦ &nbsp; Customer-first approach</p>
            </div>
        </div>
    </section>

    <section class="section" id="lookup">
        <div class="lookup-box">
            <div class="section-heading">
                <div class="eyebrow">Find an item</div>
                <h2>Product Lookup</h2>
                <p>Enter a product ID to view its details directly from our store database.</p>
            </div>

            <?php if ($db_error): ?>
                <p class="message error"><?php echo escape_html($db_error); ?></p>
            <?php else: ?>
                <form class="lookup-form" method="GET" action="#lookup">
                    <input type="number" name="prod_id" min="1" placeholder="Enter product ID (e.g. 101)" value="<?php echo isset($_GET['prod_id']) ? escape_html($_GET['prod_id']) : ''; ?>" required>
                    <button class="button" type="submit">SEARCH PRODUCT</button>
                </form>

                <?php if ($product_message): ?>
                    <p class="message error"><?php echo escape_html($product_message); ?></p>
                <?php endif; ?>

                <?php if ($product): ?>
                    <div class="result-wrap">
                        <table>
                            <thead>
                                <tr><th>ID</th><th>Product</th><th>Category</th><th>Price</th><th>Stock Status</th></tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo escape_html($product["product_id"]); ?></td>
                                    <td><?php echo escape_html($product["product_name"]); ?></td>
                                    <td><?php echo escape_html($product["category"]); ?></td>
                                    <td>₹<?php echo number_format((float)$product["price"], 2); ?></td>
                                    <td><?php echo escape_html($product["stock_status"]); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="policies">
        <div class="section-heading">
            <div class="eyebrow">Good to know</div>
            <h2>Shipping & Store Policies</h2>
            <p>A few simple promises to make your shopping experience easier.</p>
        </div>
        <div class="policy">
            <div class="policy-item">
                <div class="symbol">🚚</div>
                <h3>Pan-India Delivery</h3>
                <p>Delivery within 3–5 business days.</p>
            </div>
            <div class="policy-item">
                <div class="symbol">✦</div>
                <h3>Free Shipping</h3>
                <p>Free shipping on orders above ₹999.</p>
            </div>
            <div class="policy-item">
                <div class="symbol">↺</div>
                <h3>Easy Exchange</h3>
                <p>7-day exchange window for size issues.</p>
            </div>
        </div>
    </section>

    <section class="section" id="subscribe">
        <div class="newsletter">
            <div class="eyebrow">Stay in the loop</div>
            <h2 style="font:600 31px/1.2 'Playfair Display', Georgia, serif; margin:8px 0;">A little update, now and then.</h2>
            <p style="color:var(--muted); font-size:14px;">Subscribe for new arrivals, restocks and exclusive discounts.</p>

            <?php if ($db_error): ?>
                <p class="message error"><?php echo escape_html($db_error); ?></p>
            <?php else: ?>
                <form class="newsletter-form" method="POST" action="#subscribe">
                    <input type="email" name="user_email" placeholder="Enter your email address" required>
                    <button class="button" type="submit" name="subscribe_btn">SUBSCRIBE</button>
                </form>
                <?php if ($subscribe_message): ?>
                    <p class="message <?php echo $subscribe_success ? 'success' : 'error'; ?>"><?php echo escape_html($subscribe_message); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<footer>
    <strong>URBAN THREADS</strong>
    <p>Everyday style, made simple.</p>
    <p>© <?php echo date("Y"); ?> Urban Threads. All rights reserved.</p>
</footer>

<?php
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
</body>
</html>
