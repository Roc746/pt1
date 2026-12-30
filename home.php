<?php
ob_start();
?>

<style>
/* ===== AEROVA MINIMAL LUXURY ===== */

.aerova-home {
    --gold: #d9b979;
    --gold-light: #f0dcae;
    --white: #f7f3e9;
    --muted: #bdb7aa;
    --line: rgba(217,185,121,.22);

    min-height: 100vh;
    padding: 30px !important;
    color: var(--white) !important;
    background:
        radial-gradient(ellipse at 95% 10%, rgba(125,91,40,.13), transparent 35%),
        linear-gradient(135deg, #10110f, #191914 65%, #211b12) !important;

    font-family: Arial, Helvetica, sans-serif;
}

.aerova-home * {
    box-sizing: border-box;
}

/* Header */

.aerova-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 22px;
    margin-bottom: 28px;
    border-bottom: 1px solid var(--line);
}

.aerova-logo {
    font-size: 17px;
    font-weight: 700;
    letter-spacing: 5px;
    color: var(--white) !important;
}

.aerova-logo span {
    color: var(--gold);
}

.aerova-header-caption {
    color: var(--muted);
    font-size: 11px;
    letter-spacing: 2px;
    text-align: right;
}

/* Main split layout */

.aerova-main {
    display: grid;
    grid-template-columns: 1fr 0.85fr;
    min-height: 350px;
    border: 1px solid var(--line);
    border-radius: 6px;
    overflow: hidden;
    background: linear-gradient(120deg, #1c1c17, #141512);
}

.aerova-main-copy {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 45px;
}

.aerova-overline {
    color: var(--gold);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 22px;
}

.aerova-main h1 {
    color: var(--white) !important;
    font-size: clamp(36px, 4vw, 57px);
    line-height: 1.12;
    letter-spacing: -1.5px;
    font-weight: 600;
    margin: 0 0 22px;
}

.aerova-main h1 span {
    color: var(--gold-light);
}

.aerova-main-copy p {
    max-width: 430px;
    color: #cbc5b8 !important;
    font-size: 14px;
    line-height: 1.9;
    margin: 0 0 28px;
}

.aerova-button {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    align-self: flex-start;
    padding: 13px 20px;

    background: linear-gradient(110deg, #ecd39d, #c19b5b);
    color: #18150e !important;
    text-decoration: none !important;
    border-radius: 3px;

    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    transition: .25s ease;
}

.aerova-button:hover {
    background: linear-gradient(110deg, #f7e8c2, #d6b675);
    color: #18150e !important;
    transform: translateY(-2px);
}

/* Product visual */

.aerova-visual {
    position: relative;
    min-height: 350px;
    background:
        linear-gradient(
            0deg,
            rgba(12,13,11,.35),
            rgba(12,13,11,.05)
        ),
        url('https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85')
        center / cover no-repeat;
}

.aerova-visual::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(20,20,16,.28),
        transparent 40%,
        rgba(20,20,16,.05)
    );
}

.aerova-visual-tag {
    position: absolute;
    left: 24px;
    bottom: 24px;
    padding: 14px 18px;

    background: rgba(16,17,14,.86);
    border: 1px solid rgba(217,185,121,.4);
    backdrop-filter: blur(8px);
}

.aerova-visual-tag small {
    display: block;
    color: var(--gold);
    font-size: 10px;
    letter-spacing: 2px;
    margin-bottom: 5px;
}

.aerova-visual-tag strong {
    color: var(--white);
    font-size: 15px;
    font-weight: 500;
}

/* Brand values strip */

.aerova-values {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    margin: 26px 0 34px;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}

.aerova-value {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 22px 18px;
}

.aerova-value + .aerova-value {
    border-left: 1px solid var(--line);
}

.aerova-value-icon {
    flex-shrink: 0;
    color: var(--gold);
    font-size: 23px;
}

.aerova-value h3 {
    color: var(--white) !important;
    font-size: 14px;
    font-weight: 600;
    margin: 0 0 5px;
}

.aerova-value p {
    color: var(--muted) !important;
    font-size: 11px;
    line-height: 1.6;
    margin: 0;
}

/* Management */

.aerova-workspace-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 15px;
    margin-bottom: 17px;
}

.aerova-workspace-heading h2 {
    color: var(--white) !important;
    font-size: 22px;
    font-weight: 600;
    margin: 0;
}

.aerova-workspace-heading p {
    color: var(--muted) !important;
    font-size: 12px;
    margin: 0;
}

.aerova-workspace {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
}

.aerova-workspace-link {
    display: flex;
    flex-direction: column;
    min-height: 120px;
    padding: 20px;

    background: linear-gradient(145deg, #22221c, #191a16);
    border: 1px solid var(--line);
    border-radius: 4px;

    color: var(--white) !important;
    text-decoration: none !important;
    transition: .25s ease;
}

.aerova-workspace-link:hover {
    border-color: var(--gold);
    background: linear-gradient(145deg, #30291c, #1e1d17);
    transform: translateY(-3px);
}

.aerova-workspace-link i {
    color: var(--gold);
    font-size: 21px;
    margin-bottom: 18px;
}

.aerova-workspace-link strong {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 7px;
}

.aerova-workspace-link span {
    color: var(--muted);
    font-size: 11px;
}

/* Footer */

.aerova-footer {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-top: 24px;
    margin-top: 25px;
    border-top: 1px solid var(--line);

    color: #aa9a79 !important;
    font-size: 10px;
    letter-spacing: 1.5px;
}

/* Responsive */

@media (max-width: 1000px) {
    .aerova-workspace {
        grid-template-columns: repeat(2, 1fr);
    }

    .aerova-main-copy {
        padding: 30px;
    }

    .aerova-value {
        padding: 18px 12px;
    }
}

@media (max-width: 650px) {
    .aerova-home {
        padding: 16px !important;
    }

    .aerova-header-caption {
        max-width: 130px;
        line-height: 1.7;
    }

    .aerova-main {
        grid-template-columns: 1fr;
    }

    .aerova-main-copy {
        padding: 30px 24px;
    }

    .aerova-visual {
        min-height: 230px;
    }

    .aerova-values {
        grid-template-columns: 1fr;
    }

    .aerova-value + .aerova-value {
        border-left: none;
        border-top: 1px solid var(--line);
    }

    .aerova-workspace {
        grid-template-columns: repeat(2, 1fr);
    }

    .aerova-workspace-heading {
        align-items: start;
        flex-direction: column;
    }

    .aerova-footer {
        flex-direction: column;
        line-height: 1.8;
    }
}
</style>

<div class="container-fluid aerova-home">

    <!-- Brand Header -->
    <header class="aerova-header">
        <div class="aerova-logo">
            AEROVA<span>.</span>
        </div>

        <div class="aerova-header-caption">
            SMART AIR &nbsp; / &nbsp; SMART LIVING
        </div>
    </header>

    <!-- Main Feature -->
    <section class="aerova-main">

        <div class="aerova-main-copy">

            <div class="aerova-overline">
                A MORE THOUGHTFUL HOME
            </div>

            <h1>
                Breathe<br>
                in a better<br>
                <span>way of living.</span>
            </h1>

            <p>
                Discover smart air purifiers that bring together
                everyday comfort, thoughtful design and a fresher
                indoor environment.
            </p>

            <a href="products.php" class="aerova-button">
                EXPLORE PRODUCTS
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>

        <div class="aerova-visual">
            <div class="aerova-visual-tag">
                <small>THE AIR SERIES</small>
                <strong>Designed for everyday living</strong>
            </div>
        </div>

    </section>

    <!-- Brand Values -->
    <section class="aerova-values">

        <div class="aerova-value">
            <div class="aerova-value-icon">
                <i class="bi bi-wind"></i>
            </div>

            <div>
                <h3>Pure Air</h3>
                <p>Thoughtful indoor air care.</p>
            </div>
        </div>

        <div class="aerova-value">
            <div class="aerova-value-icon">
                <i class="bi bi-moon-stars"></i>
            </div>

            <div>
                <h3>Quiet Comfort</h3>
                <p>Comfort made part of your routine.</p>
            </div>
        </div>

        <div class="aerova-value">
            <div class="aerova-value-icon">
                <i class="bi bi-sliders"></i>
            </div>

            <div>
                <h3>Smart Design</h3>
                <p>Simple, considered living solutions.</p>
            </div>
        </div>

    </section>

    <!-- Management Workspace -->
    <section class="aerova-workspace-section">

        <div class="aerova-workspace-heading">
            <h2>Workspace</h2>
            <p>Manage your store in one place.</p>
        </div>

        <div class="aerova-workspace">

            <a href="products.php" class="aerova-workspace-link">
                <i class="bi bi-box-seam"></i>
                <strong>Products</strong>
                <span>Product collection</span>
            </a>

            <a href="customers.php" class="aerova-workspace-link">
                <i class="bi bi-people"></i>
                <strong>Customers</strong>
                <span>Customer records</span>
            </a>

            <a href="staffs.php" class="aerova-workspace-link">
                <i class="bi bi-person-badge"></i>
                <strong>Staffs</strong>
                <span>Team information</span>
            </a>

            <a href="orders.php" class="aerova-workspace-link">
                <i class="bi bi-receipt"></i>
                <strong>Orders</strong>
                <span>Order management</span>
            </a>

        </div>

    </section>

    <!-- Footer -->
    <footer class="aerova-footer">
        <span>AEROVA SMART LIVING</span>
        <span>BREATHING ROOM FOR BETTER LIVING.</span>
    </footer>

</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
