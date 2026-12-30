<?php
ob_start();
?>

<style>
/* =========================================
   AEROVA Smart Living - Fresh Dashboard
   ========================================= */

.fresh-dashboard {
    min-height: 100vh;
    padding: 40px 36px;
    background: #F1F4EF;
    color: #26352F;
    font-family: Arial, sans-serif;
    box-sizing: border-box;
}

/* Header */
.fresh-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 42px;
}

.fresh-eyebrow {
    color: #607866;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 12px;
}

.fresh-header h1 {
    color: #24352B;
    font-size: 34px;
    font-weight: 700;
    letter-spacing: -0.8px;
    margin: 0 0 12px;
}

.fresh-header p {
    color: #59675E;
    font-size: 14px;
    line-height: 1.8;
    margin: 0;
}

/* Top decorative label */
.fresh-decoration {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 19px;
    background: #FFFFFF;
    border: 1px solid #DFE7DE;
    border-radius: 30px;
    color: #526557;
    font-size: 12px;
    box-shadow: 0 3px 12px rgba(40, 58, 43, 0.03);
}

.fresh-decoration i {
    color: #5F8B6A;
    font-size: 17px;
}

/* Section heading */
.fresh-section {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}

.fresh-section h2 {
    color: #26382D;
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.fresh-section span {
    color: #68776D;
    font-size: 12px;
}

/* Navigation layout */
.fresh-nav {
    max-width: 1200px;
}

.fresh-item {
    display: flex;
    flex-direction: column;
    position: relative;
    height: 100%;
    min-height: 235px;
    padding: 25px;
    overflow: hidden;
    text-decoration: none;
    color: #26352F;
    border: 1px solid rgba(50, 70, 55, 0.08);
    border-radius: 16px;
    box-sizing: border-box;
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease,
        border-color 0.25s ease;
}

/* Soft decorative circle */
.fresh-item::after {
    content: "";
    position: absolute;
    width: 150px;
    height: 150px;
    right: -65px;
    bottom: -75px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.32);
    pointer-events: none;
    transition: transform 0.3s ease;
}

.fresh-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(40, 58, 43, 0.12);
    border-color: rgba(70, 100, 75, 0.18);
    color: #26352F;
    text-decoration: none;
}

.fresh-item:hover::after {
    transform: scale(1.15);
}

/* Four card colours */
.fresh-products {
    background: #DFEBDD;
}

.fresh-customers {
    background: #DFE8F4;
}

.fresh-staffs {
    background: #F3E5D4;
}

.fresh-orders {
    background: #F0DFE1;
}

/* Icon box */
.fresh-icon {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    width: 50px;
    height: 50px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.88);
    font-size: 21px;
    margin-bottom: 25px;
}

.fresh-products .fresh-icon {
    color: #47764F;
}

.fresh-customers .fresh-icon {
    color: #426EAA;
}

.fresh-staffs .fresh-icon {
    color: #9B6B35;
}

.fresh-orders .fresh-icon {
    color: #A6535D;
}

/* Card title */
.fresh-item h3 {
    position: relative;
    z-index: 1;
    color: #26352F;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 10px;
}

/* Card description */
.fresh-item p {
    position: relative;
    z-index: 1;
    max-width: 230px;
    color: #4F5D54;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* Card footer */
.fresh-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: auto;
    padding-top: 24px;
    position: relative;
    z-index: 1;
}

.fresh-bottom .fresh-label {
    color: #56665B;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Arrow button */
.fresh-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    color: #354F3D;
    transition:
        transform 0.2s ease,
        background 0.2s ease;
}

.fresh-item:hover .fresh-arrow {
    transform: translateX(3px);
    background: #FFFFFF;
}

/* Footer note */
.fresh-note {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 34px;
    color: #59695E;
    font-size: 12px;
    line-height: 1.7;
}

.fresh-note i {
    color: #5F8B6A;
    font-size: 16px;
}

/* Responsive layout */
@media (max-width: 992px) {
    .fresh-dashboard {
        padding: 30px 24px;
    }

    .fresh-header h1 {
        font-size: 30px;
    }

    .fresh-item {
        min-height: 220px;
    }
}

@media (max-width: 576px) {
    .fresh-dashboard {
        padding: 24px 16px;
    }

    .fresh-header {
        margin-bottom: 30px;
    }

    .fresh-header h1 {
        font-size: 28px;
    }

    .fresh-decoration {
        display: none;
    }

    .fresh-item {
        min-height: 205px;
        padding: 22px;
    }

    .fresh-section {
        align-items: flex-start;
        flex-direction: column;
        gap: 6px;
    }
}
</style>

<div class="container-fluid fresh-dashboard">

    <!-- Header -->
    <div class="fresh-header">
        <div>
            <div class="fresh-eyebrow">YOUR WORKSPACE</div>

            <h1>Dashboard</h1>

            <p>
                Everything you need, all in one place.
            </p>
        </div>

        <div class="fresh-decoration">
            <i class="bi bi-leaf"></i>
            <span>A simpler way to manage your store</span>
        </div>
    </div>

    <!-- Navigation Section -->
    <div class="fresh-section">
        <h2>Explore your workspace</h2>
        <span>Select a section to get started.</span>
    </div>

    <!-- Navigation Cards -->
    <div class="fresh-nav">
        <div class="row g-4">

            <!-- Products -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="products.php"
                   class="fresh-item fresh-products">

                    <div class="fresh-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h3>Products</h3>

                    <p>
                        Keep your product collection organised and up to date.
                    </p>

                    <div class="fresh-bottom">
                        <span class="fresh-label">
                            PRODUCT CATALOGUE
                        </span>

                        <span class="fresh-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <!-- Customers -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="customers.php"
                   class="fresh-item fresh-customers">

                    <div class="fresh-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h3>Customers</h3>

                    <p>
                        Find customer records and keep important details organised.
                    </p>

                    <div class="fresh-bottom">
                        <span class="fresh-label">
                            CUSTOMER RECORDS
                        </span>

                        <span class="fresh-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <!-- Staffs -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="staffs.php"
                   class="fresh-item fresh-staffs">

                    <div class="fresh-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>

                    <h3>Staffs</h3>

                    <p>
                        Access staff information and manage team records.
                    </p>

                    <div class="fresh-bottom">
                        <span class="fresh-label">
                            TEAM DIRECTORY
                        </span>

                        <span class="fresh-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <!-- Orders -->
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="orders.php"
                   class="fresh-item fresh-orders">

                    <div class="fresh-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <h3>Orders</h3>

                    <p>
                        Access order information and keep track of store transactions.
                    </p>

                    <div class="fresh-bottom">
                        <span class="fresh-label">
                            ORDER MANAGEMENT
                        </span>

                        <span class="fresh-arrow">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="fresh-note">
        <i class="bi bi-flower1"></i>

        <span>
            AEROVA Smart Living · Keep things simple, keep things organised.
        </span>
    </div>

</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
