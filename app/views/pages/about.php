<?php
require_once dirname(__DIR__, 2) . '/config/config.php';

if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header('Location: /grocery_store/index.php?page=login');
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us</title>


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">


    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">


    <link rel="stylesheet" href="/grocery_store/public/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<?php include dirname(__DIR__) . '/layouts/header.php'; ?>


<section class="about-section">
    
 
    <div class="about-hero is-small">
        <h1 class="about-main-title">About <span>FreshMart</span></h1>
        <p class="about-subtitle">Fresh. Organic. Delivered.</p>
    </div>

  
    <div class="about-content-wrapper">
        
     
        <div class="mission-simple">
            <h2 class="section-title">Our Mission</h2>
            <p class="simple-text">
                To provide fresh, organic, and affordable groceries to every household, ensuring quality and convenience in every delivery.
            </p>
        </div>

        <!-- 3 Key Features Only -->
        <div class="about-features-grid compact">
            
            <div class="feature-card mini">
                <div class="feature-icon small"><i class="fas fa-leaf"></i></div>
                <h3 class="feature-title">100% Fresh</h3>
                <p class="feature-desc">Farm-fresh produce sourced daily from local growers.</p>
            </div>

            <div class="feature-card mini">
                <div class="feature-icon small"><i class="fas fa-truck-fast"></i></div>
                <h3 class="feature-title">Fast Delivery</h3>
                <p class="feature-desc">Order before noon for same-day delivery to your door.</p>
            </div>

            <div class="feature-card mini">
                <div class="feature-icon small"><i class="fas fa-tags"></i></div>
                <h3 class="feature-title">Best Prices</h3>
                <p class="feature-desc">Premium quality groceries at unbeatable market prices.</p>
            </div>

        </div>

    </div>

</section>


<section class="reviews-section">

    <h2 class="reviews-main-title">What Our Customers Say</h2>
    <p class="reviews-subtitle">Real experiences from real customers who love shopping with us</p>

    <div class="reviews-grid">

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-1.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">Sarah Johnson</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"The freshness of the vegetables and fruits is outstanding! I've been ordering from FreshMart for 6 months now and never been disappointed. Delivery is always on time."</p>
        </div>

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-2.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">Michael Chen</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"Best grocery shopping experience! The app is easy to use, prices are competitive, and the quality is top-notch. Customer service is also very responsive."</p>
        </div>

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-3.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">Emily Rodriguez</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"Love the variety of organic products available. As a health-conscious mom, I appreciate that FreshMart offers so many healthy options for my family."</p>
        </div>

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-4.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">David Patel</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"Incredible service! Same-day delivery actually means same-day. The packaging is excellent and everything arrives in perfect condition. Highly recommended!"</p>
        </div>

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-5.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">Lisa Thompson</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"The prices are unbeatable and the quality is amazing. I've saved so much money since switching to FreshMart. Plus, the loyalty rewards program is a great bonus!"</p>
        </div>

        <div class="review-card">
            <div class="review-header">
                <img src="/grocery_store/public/images/pic-6.png" alt="Customer">
                <div class="reviewer-info">
                    <h4 class="reviewer-name">James Wilson</h4>
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
            </div>
            <p class="review-text">"Great selection of international products. As someone who loves cooking different cuisines, I can find all the specialty ingredients I need in one place."</p>
        </div>

    </div>

</section>

<?php include dirname(__DIR__) . '/layouts/footer.php'; ?>

<!-- Custom JS -->
<script src="/grocery_store/public/js/script.js"></script>

</body>
</html>

