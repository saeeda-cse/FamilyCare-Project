<?php
include('includes/header.php');
include('includes/navbar.php');
?>
<section id="home" class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-left">
                <div class="hero-badge">
                    <i class="fa-solid fa-shield-heart"></i>
                    Trusted by Families
                </div>
                <h1>
                    Your Family's Health,
                    <span>Organized Beautifully.</span>
                </h1>
                <p>Keep every medicine, reminder, prescription and family member in one secure place. FamilyCare helps you stay organized, never miss a dose, and care for your loved ones with confidence.</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-primary-custom">
                        Create Family Account
                    </a>
                    <a href="login.php" class="btn btn-outline-custom">
                        Login
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-card"> 
                        <h3><i class="fa-solid fa-pills"></i></h3> 
                        <p>Medicine Management</p>
                    </div>
                    <div class="stat-card"> 
                        <h3><i class="fa-solid fa-pills"></i></h3> 
                        <p>Daily Reminder</p>
                    </div>
                    <div class="stat-card"> 
                        <h3><i class="fa-solid fa-pills"></i></h3> 
                        <p>Family Profiles</p>
                    </div>
                </div>
            </div>
        <div class="col-lg-6 reveal-right">
            <div class="hero-image-wrapper">
                <div class="floating-card card-one">
                    <i class="fa-solid fa-pills"></i>
                    <span>Medicine Reminder</span>
                </div>
                <div class="floating-card card-two">
                    <i class="fa-solid fa-heart-pulse"></i>
                    <span>Health Records</span>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="features" class="features">
    <div class="container">
        <div class="section-title reveal">
            <div class="hero-badge">
                <i class="fa-solid fa-heart-pulse"></i>
                Our Features
            </div>
            <h2>Everything You Need In One Place</h2>
            <p>Simple tools designed to make caring for your family's health easier.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card reveal reveal-delay-1">
                    <div class="feature-icon">
                        <i class="fa-solid fa-pills"></i>
                    </div>
                    <h4>Medicine Tracking</h4>
                    <p>Organize medicines and keep everything updated effortlessly.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card reveal reveal-delay-2">
                    <div class="feature-icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <h4>Smart Reminders</h4>
                    <p>Receive timely reminder so no important dose is ever missed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card reveal reveal-delay-3">
                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h4>Family Members</h4>
                    <p>Manage Medications separately for every member of your family.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <i class="fa-solid fa-file-medical"></i>
                    </div>
                    <h4>Medical Records</h4>
                    <p>Store prescriptions and health information in one place.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="about" class="why-us">
<div class="container">
<div class="row align-items-center g-5">
<div class="col-lg-6 reveal-left">
<div class="why-image">
<img src="assets/images/family-care.png" alt="FamilyCare">
</div>
</div>
<div class="col-lg-6 reveal-right">
<div class="why-content">
<div class="hero-badge">
<i class="fa-solid fa-heart-pulse"></i>
Why FamilyCare?
</div>
<h2>Healthcare Made Simpler For Every Family</h2>
<p>
FamilyCare helps you organize medicines, receive reminders, and care for your loved ones through one secure and easy-to-use platform.
</p>
<div class="why-list">
<div class="why-item">
<div class="why-icon">
<i class="fa-solid fa-user-shield"></i>
</div>
<div class="why-text">
<h5>Secure & Private</h5>
<p>Your family's medical information stays protected and accessible only to you.</p>
</div>
</div>
<div class="why-item">
<div class="why-icon">
<i class="fa-solid fa-clock"></i>
</div>
<div class="why-text">
<h5>Never Miss a Dose</h5>
<p>Automatic reminders help everyone stay on schedule with medications.</p>
</div>
</div>
<div class="why-item">
<div class="why-icon">
<i class="fa-solid fa-users"></i>
</div>
<div class="why-text">
<h5>Built For Families</h5>
<p>Manage parents, children, and loved ones from one beautiful dashboard.</p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="dashboard-preview">
<div class="container">
<div class="section-title">
<div class="hero-badge">
<i class="fa-solid fa-table-columns"></i>
Dashboard Preview
</div>
<h2>Your Family's Health At A Glance</h2>
<p>
Monitor medicines, reminders and your loved ones from one clean dashboard.
</p>
</div>
<div class="row g-4 align-items-start">
<div class="col-lg-8">
<div class="dashboard-box reveal-left">
<div class="dashboard-header">
<h3>Family Dashboard</h3>
<span>Today</span>
</div>
<div class="dashboard-grid">
<div class="dashboard-card">
<div class="dashboard-icon">
<i class="fa-solid fa-pills"></i>
</div>
<h5>Morning Medicine</h5>
<p>Vitamin D - 8:00 AM</p>
<div class="dashboard-status status-success">
Completed
</div>
</div>
<div class="dashboard-card">
<div class="dashboard-icon">
<i class="fa-solid fa-bell"></i>
</div>
<h5>Next Reminder</h5>
<p>Blood Pressure Tablet - 2:00 PM</p>
<div class="dashboard-status status-warning">
Upcoming
</div>
</div>
<div class="dashboard-card">
<div class="dashboard-icon">
<i class="fa-solid fa-heart-pulse"></i>
</div>
<h5>Health Status</h5>
<p>Everything is on schedule today.</p>
<div class="dashboard-status status-info">
Healthy
</div>
</div>
<div class="dashboard-card">
<div class="dashboard-icon">
<i class="fa-solid fa-users"></i>
</div>
<h5>Family Members</h5>
<p>4 Profiles Active</p>
<div class="dashboard-status status-success">
Active
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-4">
<div class="dashboard-side reveal-right">
<div class="side-card">
<h5>Today's Schedule</h5>
<div class="side-item">
<div class="side-icon">
<i class="fa-solid fa-capsules"></i>
</div>
<div>
<h6>Vitamin D</h6>
<small>08:00 AM</small>
</div>
</div>
<div class="side-item">
<div class="side-icon">
<i class="fa-solid fa-syringe"></i>
</div>
<div>
<h6>Insulin</h6>
<small>02:00 PM</small>
</div>
</div>
<div class="side-item">
<div class="side-icon">
<i class="fa-solid fa-moon"></i>
</div>
<div>
<h6>Night Tablet</h6>
<small>09:00 PM</small>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="stats">
<div class="container">
<div class="row g-4">
<div class="col-md-6 col-lg-3">
<div class="stat-card reveal">
<h2 class="counter" data-target="150">0</h2>
<span>+</span>
<p>Medicines Managed</p>
</div>
</div>
<div class="col-md-6 col-lg-3">
<div class="stat-card reveal reveal-delay-1">
<h2>24/7</h2>
<p>Medicine Reminders</p>
</div>
</div>
<div class="col-md-6 col-lg-3">
<div class="stat-card reveal reveal-delay-2">
<h2 class="counter" data-target="99">0</h2>
<span>%</span>
<p>On-Time Doses</p>
</div>
</div>
<div class="col-md-6 col-lg-3">
<div class="stat-card reveal reveal-delay-3">
<h2 class="counter" data-target="6">0</h2>
<p>Family Profiles</p>
</div>
</div>
</div>
</div>
</section>
<section class="cta">
<div class="container reveal">
<div class= "cta-icons">
    <div class="cta-decoration">
        <i class="fa-solid fa-heart-pulse"></i>
    </div>
    <div class="cta-decoration">
        <i class="fa-solid fa-pills"></i>
    </div>
    <div class="cta-decoration">
        <i class="fa-solid fa-hand-holding-heart"></i>
    </div>
    <div class="cta-decoration">
        <i class="fa-solid fa-bell"></i>
    </div>
</div>
<h2>Take Better Care Of Your Family Today</h2>
<p>
Keep every medicine organized, receive timely reminders, and make caring for your loved ones simpler with FamilyCare.
</p>
<div class="cta-buttons">
<a href="register.php" class="btn btn-primary-custom">
Create Family Account
</a>
<a href="login.php" class="btn btn-outline-custom">
Login
</a>
</div>
</div>
</section>
<section id="contact" class="py-5">
    <div class="container">
        <div class="section-title">
            <div class="hero-badge">
                <i class="fa-solid fa-envelope"></i>
                Contact Us
            </div>
            <h2>Get In Touch</h2>
            <p>
                We'd love to hear from you.
            </p>
        </div>
        <div class="row text-center">
            <div class="col-md-4">
                <i class="fa-solid fa-envelope fa-2x mb-3"></i>
                <h5>Email</h5>
                <p>support@familycare.com</p>
            </div>
            <div class="col-md-4">
                <i class="fa-solid fa-phone fa-2x mb-3"></i>
                <h5>Phone</h5>
                <p>+880 1621-108900</p>
            </div>
            <div class="col-md-4">
                <i class="fa-solid fa-location-dot fa-2x mb-3"></i>
                <h5>Location</h5>
                <p>Sylhet, Bangladesh</p>
            </div>
        </div>
    </div>
</section>
<?php
include('includes/footer.php');
?>