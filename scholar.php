<?php
session_start();

// --- Initialize Variables ---
$message = "";

// --- DATABASE CONNECTION & AUTHENTICATION LOGIC ---
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "scholarquill";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Handle Signup Form Submission ---
if (isset($_POST['signup_submit'])) {
    $firstName = $conn->real_escape_string($_POST['firstName']);
    $lastName = $conn->real_escape_string($_POST['lastName']);
    $email = $conn->real_escape_string($_POST['email']);
    $plain_password = $_POST['password'];

    // Check if email already exists
    $check_email_sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_email_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = "<div class='alert alert-danger'>An account with this email already exists.</div>";
    } else {
        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
        // Default new users to the 'client' user_type
        $sql = "INSERT INTO users (first_name, last_name, email, password, user_type) VALUES (?, ?, ?, ?, 'client')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashed_password);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Account created successfully! You can now log in.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error creating account: " . $stmt->error . "</div>";
        }
    }
    $stmt->close();
}

// --- Handle Login Form Submission ---
if (isset($_POST['login_submit'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $plain_password = $_POST['password'];

    // Select the user_type column for authentication
    $sql = "SELECT id, first_name, password, user_type FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($plain_password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'];
            $_SESSION['user_type'] = $user['user_type'];

            // Conditional redirect based on user type
            if ($user['user_type'] === 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: order.php"); // Redirect regular users to their dashboard
                exit();
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Opps! No user found with that email.</div>";
    }
    $stmt->close();
}

// --- Handle Logout ---
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: scholar.php");
    exit();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SchoolarQuill- Expert Academic Writing Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <link rel="stylesheet" href="style.css">
   
// Check for the 'action' parameter in the URL

    
</head>
<body data-bs-spy="scroll" data-bs-target=".navbar">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
             
            
            <a class="navbar-brand" href="#home">Scholar<span>Quill</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="order.php">Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="follow-up.php">Follow-up </a>
                    </li>
                </ul>
                <div class="ms-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="navbar-text me-2">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
                    <a href="?logout=true" class="btn btn-outline-primary rounded-pill">Logout</a>
                <?php else: ?>
                    <button class="btn btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#authModal">Login / Sign Up</button>
                <?php endif; ?>
                <!---<div class="ms-3">
                    <button class="btn btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#authModal">Login / Sign Up</button>
                </div>--->
            </div>
        </div>
    </nav>

    <?php
    
// Check for the 'action' parameter in the URL
if (isset($_GET['action']) && $_GET['action'] == 'login') {

    $error_message = "";
    
    // Check if the form has been submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
        // Database connection details
        $servername = "localhost";
        $username = "root"; // Replace with your database username
        $password = ""; // Replace with your database password
        $dbname = "scholarquill";

        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $email = $_POST['email'];
        $user_password = $_POST['password'];

        $sql = "SELECT id, email, password FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            // Verify the provided password against the hashed password
            if (password_verify($user_password, $user['password'])) {
                session_start(); // Start the session here
                $_SESSION['client_id'] = $user['id'];
                header("Location: follow-up.php");
                exit();
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }

        $stmt->close();
        $conn->close();
    }

    // This is the HTML for your login form
    
}
?>
echo '<br><br><br><br><br>
    <div class="login-container">
        <h2>Login to ScholarQuill follow-up page</h2> 
        <form action="scholar.php?action=login" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
    

    
    

    <!-- Home Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="fw-bold mb-4">Get Expert Help With Your Papers</h1>
                    <p class="lead mb-4">Premium academic writing services tailored to your needs. Our team of PhD-level experts is ready to help you achieve academic excellence.</p>
                    <div class="d-flex flex-wrap gap-3">
                        
                        <a href="order.php" class="btn btn-primary cta-btn"> lets Get Started</a>
                        <a href="#services" class="btn btn-outline-primary cta-btn">Our Services</a>
                    </div>
                    <br>
                    <p class="lead text-muted">Dont struggle ! </p><br> </p>
                    <div>
                        <img src="note.png" alt="" height="70"> please create  account  for you to make an order...<br> feel free to chat with us  directly we Got your covered
                    </div>

                </div>
                <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
                    <img src="https://cdn.pixabay.com/photo/2017/08/06/22/01/books-2596809_1280.jpg" alt="Academic Writing" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>
    

    <!-- Benefits -->
    <section class="benefits">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Why Choose
                        <a class="navbar-brand" href="#home">Scholar<span>Quill</span></a>
                    </h2>
                    <p class="lead text-muted">We deliver excellence through our core values and commitments</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="benefit-item text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Plagiarism-free</h4>
                        <p>Every paper is written from scratch and checked with advanced plagiarism detection tools.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="benefit-item text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h4>Confidential</h4>
                        <p>Your personal information is protected with military-grade encryption. We never share your details.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="benefit-item text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4>PhD Writers</h4>
                        <p>Our team consists of subject matter experts with advanced degrees from top universities.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="benefit-item text-center">
                        <div class="benefit-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>24/7 Support</h4>
                        <p>Our dedicated customer support team is available round-the-clock to assist you.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">What Our Clients Say</h2>
                    <p class="lead text-muted">Don't just take our word for it</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12" data-aos="fade-up">
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="testimonial-item">
                                            <div class="testimonial-text">
                                                <p>I was struggling with my dissertation until I found ScholarQuill. Their writer helped me refine my research questions and methodology. I couldn't be happier with the results!</p>
                                            </div>
                                            <div class="testimonial-author">
                                                <img src="https://cdn.pixabay.com/photo/2018/11/08/23/52/man-3803551_640.jpg" alt="Student" class="testimonial-avatar">
                                                <div>
                                                    <h5 class="mb-0">Michael T.</h5>
                                                    <small class="text-muted">PhD Candidate, Psychology</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="testimonial-item">
                                            <div class="testimonial-text">
                                                <p>As an international student, I sometimes struggle with academic writing in English. ScholarQuill has been invaluable in helping me improve my papers and maintain excellent grades.</p>
                                            </div>
                                            <div class="testimonial-author">
                                                <img src="https://cdn.pixabay.com/photo/2018/01/15/07/51/woman-3083383_640.jpg" alt="Student" class="testimonial-avatar">
                                                <div>
                                                    <h5 class="mb-0">Sarah K.</h5>
                                                    <small class="text-muted">MBA Student</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="testimonial-item">
                                            <div class="testimonial-text">
                                                <p>The literature review ScholarQuill delivered was comprehensive and well-organized. It significantly accelerated my research project and helped me identify gaps I hadn't considered.</p>
                                            </div>
                                            <div class="testimonial-author">
                                                <img src="https://cdn.pixabay.com/photo/2016/11/21/12/42/beard-1845166_640.jpg" alt="Student" class="testimonial-avatar">
                                                <div>
                                                    <h5 class="mb-0">David R.</h5>
                                                    <small class="text-muted">Doctoral Researcher</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="testimonial-item">
                                            <div class="testimonial-text">
                                                <p>Meeting deadlines was always my weakness until I started using ScholarQuill. Their team delivered my research paper two days ahead of schedule, giving me plenty of time for review.</p>
                                            </div>
                                            <div class="testimonial-author">
                                                <img src="https://cdn.pixabay.com/photo/2017/02/16/23/10/smile-2072907_640.jpg" alt="Student" class="testimonial-avatar">
                                                <div>
                                                    <h5 class="mb-0">Emma L.</h5>
                                                    <small class="text-muted">Undergraduate, Economics</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                            <button class="btn btn-sm btn-outline-primary mx-1" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary mx-1" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="services">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Our Services</h2>
                    <p class="lead text-muted">Comprehensive academic writing solutions for every need</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-pen-fancy"></i>
                        </div>
                        <h4>Essay Writing</h4>
                        <p>From argumentative essays to critical analyses, our writers craft compelling, well-structured essays that showcase your understanding of the subject.</p>
                        <div class="service-price">Starting at $9.99 per page</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                        
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h4>Research Papers</h4>
                        <p>Comprehensive research papers backed by credible sources, proper citations, and in-depth analysis to meet your academic requirements.</p>
                        <div class="service-price">Starting at $15.99 per page</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h4>Thesis & Dissertations</h4>
                        <p>Expert guidance and writing assistance for your thesis or dissertation, from proposal to final defense preparation.</p>
                        <div class="service-price">Starting at $17.99 per page</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-spell-check"></i>
                        </div>
                        <h4>Editing & Proofreading</h4>
                        <p>Professional editing and proofreading services to polish your existing work, eliminate errors, and enhance clarity.</p>
                        <div class="service-price">Starting at $8.99 per page</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Literature Reviews</h4>
                        <p>Comprehensive analysis of existing research, identifying patterns, gaps, and relationships in the literature relevant to your topic.</p>
                        <div class="service-price">Starting at $16.99 per page</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Academic CVs & Statements</h4>
                        <p>Tailored academic CVs and personal statements that highlight your strengths and achievements to stand out in applications.</p>
                        <div class="service-price">Starting at $50.99</div>
                        <a href="order.php" class="btn btn-outline-primary mt-3">Order Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">How It Works</h2>
                    <p class="lead text-muted">Our simple 4-step process to academic excellence</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h4>Submit Requirements</h4>
                        <p>Fill out our detailed order form with your paper requirements, deadline, and any special instructions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4>Get Matched</h4>
                        <p>We'll match you with a qualified writer who specializes in your subject area.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h4>Track Progress</h4>
                        <p>Monitor your order's progress and communicate directly with your writer through our platform.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <h4>Download Paper</h4>
                        <p>Review, request revisions if needed, and download your completed paper.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center" data-aos="fade-up" data-aos-delay="500">
                    <a href="#order" class="btn btn-primary cta-btn">Get Started Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Form -->
    

    <!-- About Us -->
    <section id="about" class="about">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">About ScholarQuill</h2>
                    <p class="lead text-muted">Our mission is to empower academic success</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="about-img">
                        <img src="logo.png" alt="Our Team" class="img-fluid rounded">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h3>Our Story</h3>
                    <p>Founded in 2020 by a group of academics and PhD holders, ScholarQuill was born from a shared vision: to provide high-quality academic support that genuinely helps students achieve their goals while maintaining academic integrity.</p>
                    <p>We understand the challenges of balancing academic demands, work commitments, and personal life. Our service bridges the gap between what you need to learn and the time constraints you face.</p>
                    <h4 class="mt-4">Our Values</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Academic Excellence: We maintain the highest standards in research and writing.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Integrity: We uphold ethical practices in all our interactions.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Confidentiality: Your privacy is our priority.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Educational Support: We aim to educate, not just complete assignments.</li>
                    </ul>
                    <div class="guarantee-badge mt-4">
                        <i class="fas fa-shield-alt"></i> 100% Plagiarism-Free Guarantee
                    </div>
                </div>
            </div>
            <div class="row mt-5" data-aos="fade-up">
                <div class="col-12">
                    <h3 class="text-center mb-4">Our Expert Team</h3>
                    <p class="text-center mb-5">ScholarQuill is powered by a diverse team of 200+ writers with advanced degrees from prestigious universities worldwide. Our rigorous selection process ensures we work with only the top 2% of academic talent.</p>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-users fa-3x text-primary"></i>
                                    </div>
                                    <h5>PhD-Level Experts</h5>
                                    <p class="mb-0">Over 80% of our writers hold doctoral degrees in their fields, ensuring expert-level knowledge for your projects.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-globe fa-3x text-primary"></i>
                                    </div>
                                    <h5>Subject Coverage</h5>
                                    <p class="mb-0">Our team spans over 50 academic disciplines, from humanities to STEM fields, business, and beyond.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-award fa-3x text-primary"></i>
                                    </div>
                                    <h5>Quality Assurance</h5>
                                    <p class="mb-0">Each paper undergoes a three-step quality review process before delivery to ensure excellence.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog -->
    <section id="blog" class="blog">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Academic Resources</h2>
                    <p class="lead text-muted">Helpful guides and tips for academic success</p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-8" data-aos="fade-right">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search articles...">
                        <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <select class="form-select">
                        <option selected>All Categories</option>
                        <option value="1">Writing Tips</option>
                        <option value="2">Citation Guides</option>
                        <option value="3">Research Methods</option>
                        <option value="4">Productivity</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://cdn.pixabay.com/photo/2015/01/08/18/25/desk-593327_1280.jpg" alt="APA Citation Guide">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> May 15, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Citation Guides</span>
                            </div>
                            <h4>Mastering APA 7th Edition: A Complete Guide</h4>
                            <p>Learn the ins and outs of the latest APA citation style, with examples and common mistakes to avoid.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://cdn.pixabay.com/photo/2015/07/28/22/01/office-865091_1280.jpg" alt="Research Methods">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> May 10, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Research Methods</span>
                            </div>
                            <h4>How to Craft a Strong Research Methodology</h4>
                            <p>A step-by-step approach to developing a robust methodology section for your research paper or thesis.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="logo.png" alt="Writing Tips">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> May 2, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Writing Tips</span>
                            </div>
                            <h4>Overcoming Writer's Block: 7 Proven Techniques</h4>
                            <p>Practical strategies to break through writer's block and maintain productivity in your academic writing.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://cdn.pixabay.com/photo/2014/07/06/13/55/calculator-385506_1280.jpg" alt="Academic Success">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> April 28, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Academic Success</span>
                            </div>
                            <h4>Time Management Strategies for Busy Students</h4>
                            <p>Effective time management techniques to help you balance coursework, research, and personal commitments.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://cdn.pixabay.com/photo/2016/03/26/22/21/books-1281581_1280.jpg" alt="Literature Reviews">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> April 21, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Research Methods</span>
                            </div>
                            <h4>Writing a Literature Review That Stands Out</h4>
                            <p>How to structure, synthesize, and critically analyze existing research for a compelling literature review.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="https://cdn.pixabay.com/photo/2017/11/26/15/16/smiley-2979107_1280.jpg" alt="Productivity">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt me-1"></i> April 15, 2025</span>
                                <span class="ms-3"><i class="far fa-folder me-1"></i> Productivity</span>
                            </div>
                            <h4>The Science of Motivation: Stay Focused on Your Goals</h4>
                            <p>Research-backed strategies to maintain motivation throughout your academic journey and beyond.</p>
                            <a href="javascript:void(0)" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center" data-aos="fade-up">
                    <a href="javascript:void(0)" class="btn btn-outline-primary">View All Articles</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Get in Touch</h2>
                    <p class="lead text-muted">Have questions? We're here to help 24/7</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
                    <h4>Contact Information</h4>
                    <p class="mb-4">Our customer support team is available 24/7 to answer your questions and provide assistance.</p>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5>Email Us</h5>
                            <p class="mb-0">kenmaina257@gmail.com <br> kamunyapeter92@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                            
                            
                        </div>
                        <div>
                            <h5>Call Us</h5>
                            <p class="mb-0">+254757556131</p>
                            <p class="mb-0">+254714396925</p>
                        </div>
                    </div>
                     <div class="contact-info-item">
   
                       
                    <a href="https://wa.me/0714396925" target="_blank" > 
                    <img src="whatsap.png" alt="WhatsApp US" style="width:50px;height:50px;">
                     </a>
                      <div>
                            <h5> click the Icon to talk to us US On</h5>
                            
                        </div>
                        <br>
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h5>Working Hours</h5>
                            <p class="mb-0">24/7, 365 days a year</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h5>Stay Updated</h5>
                        <p>Subscribe to our newsletter for writing tips and exclusive offers.</p>
                        <form class="d-flex">
                            <input type="email" class="form-control me-2" placeholder="Your email address">
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq bg-light py-5">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Frequently Asked Questions</h2>
                    <p class="lead text-muted">Find answers to common questions about our services</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10" data-aos="fade-up">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How does your service work?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Our service follows a simple four-step process. First, you submit your requirements through our order form. We then match you with a qualified writer who specializes in your subject area. You can track the progress of your order and communicate with your writer throughout the process. Once completed, you can review the work and request revisions if needed before downloading the final paper.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Is using your service considered plagiarism?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>We provide custom-written papers intended to be used as research and reference material to assist you in developing your own original work. Our papers are meant to guide you in understanding complex topics and improving your writing skills. We strongly advise against submitting our work as your own, as that would constitute plagiarism. Instead, use our papers to enhance your understanding and create your own unique academic work.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    How do you ensure the quality of the papers?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>We maintain high-quality standards through our rigorous three-step quality assurance process. First, we carefully select qualified writers with advanced degrees and subject expertise. Second, each paper undergoes thorough plagiarism checking using premium detection software. Finally, our quality assurance team reviews the paper for content accuracy, adherence to requirements, and proper formatting before delivery. Additionally, we offer free revisions to ensure your complete satisfaction.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    What if I'm not satisfied with the paper?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Customer satisfaction is our priority. If you're not completely satisfied with your paper, you can request free revisions within 14 days of delivery. Your revision request should clearly state the changes needed, and we'll make the necessary adjustments promptly. In rare cases where revisions don't resolve the issue, we offer a partial or full refund based on our money-back guarantee policy.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    How do you protect my privacy?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>We take privacy and confidentiality very seriously. Your personal information is protected with military-grade encryption, and we have a strict no-sharing policy. We never disclose your identity to writers or third parties. All payment transactions are processed through secure payment gateways. Additionally, we don't store your payment details on our servers. You can also opt to use our service anonymously by creating an account with a pseudonym.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h3 class="navbar-brand text-white mb-4">Scholar<span>Quill</span></h3>
                    <p>Professional academic writing services for students and researchers worldwide. Quality, confidentiality, and originality guaranteed.</p>
                    <div class="guarantee-badge">
                        <i class="fas fa-shield-alt"></i> 100% Plagiarism-Free Guarantee
                    </div>
                    <div class="social-links mt-4">
                        <a href="javascript:void(0)"><i class="fab fa-facebook-f"></i></a>
                        <a href="javascript:void(0)"><i class="fab fa-twitter"></i></a>
                        <a href="javascript:void(0)"><i class="fab fa-instagram"></i></a>
                        <a href="javascript:void(0)"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="order.php">Order Now</a></li>
                        <li><a href="#blog">Blog</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="follow-up.php">follow-up</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
                    <h5 class="footer-title">Services</h5>
                    <ul class="footer-links">
                        <li><a href="#services">Essay Writing</a></li>
                        <li><a href="#services">Research Papers</a></li>
                        <li><a href="#services">Thesis & Dissertations</a></li>
                        <li><a href="#services">Editing & Proofreading</a></li>
                        <li><a href="#services">Literature Reviews</a></li>
                        <li><a href="#services">Academic CVs & Statements</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h5 class="footer-title">Contact Us</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope me-2"></i> kamunyapeter92@gmail.com.com<br> kenamaina257@gmail.com</li>
                        <li><i class="fas fa-phone-alt me-2"></i> +254714396925 <br> +25457556131</li>
                        
                    

                        <li><i class="fas fa-clock me-2"></i> 24/7 Customer Support</li>
                    </ul>
                    <h5 class="footer-title mt-4">We Accept</h5>
                    <div>
                        <img src="https://cdn.pixabay.com/photo/2015/05/26/09/37/paypal-784404_1280.png" alt="Payment Methods" height="30">
                    </div>
                </div>
            </div>
            <div class="copyright text-center">
                <p>&copy; 2025 ScholarQuill. All Rights Reserved.</p>
                <div class="mt-2">
                    <a href="javascript:void(0)" class="text-white me-3">Terms of Service</a>
                    <a href="javascript:void(0)" class="text-white me-3">Privacy Policy</a>
                    <a href="javascript:void(0)" class="text-white">Money Back Guarantee</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chat Widget -->
    <div class="chat-widget">
        <div class="chat-btn" id="chatBtn">
            <i class="fas fa-comment-alt"></i>
        </div>
    </div>

    <!-- Login/Signup Modal -->
    <!--<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-pills nav-justified auth-tabs mb-4" id="authTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-content" type="button" role="tab" aria-controls="login-content" aria-selected="true">Login</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-content" type="button" role="tab" aria-controls="register-content" aria-selected="false">Sign Up</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="authTabContent">
                        <div class="tab-pane fade show active" id="login-content" role="tabpanel" aria-labelledby="login-tab">
                            <form>
                                <div class="mb-3">
                                    <label for="loginEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="loginEmail" required>
                                </div>
                                <div class="mb-3">
                                    <label for="loginPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="loginPassword" required>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">Remember me</label>
                                    <a href="javascript:void(0)" class="float-end">Forgot password?</a>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Login</button>
                                <div class="text-center mt-3">
                                    <span class="text-muted">Or login with</span>
                                </div>
                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <button type="button" class="btn btn-outline-primary"><i class="fab fa-google"></i> Google</button>
                                    <button type="button" class="btn btn-outline-primary"><i class="fab fa-facebook-f"></i> Facebook</button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="register-content" role="tabpanel" aria-labelledby="register-tab">
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="registerEmail" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="registerEmail" required>
                                </div>
                                <div class="mb-3">
                                    <label for="registerPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="registerPassword" required>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" required>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                    <label class="form-check-label" for="agreeTerms">I agree to the <a href="javascript:void(0)">Terms of Service</a> and <a href="javascript:void(0)">Privacy Policy</a></label>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->
    <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="auth-message-box">
                    <?php echo $message; ?>
                </div>
                <ul class="nav nav-pills nav-justified auth-tabs mb-4" id="authTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-content" type="button" role="tab" aria-controls="login-content" aria-selected="true">Login</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-content" type="button" role="tab" aria-controls="register-content" aria-selected="false">Sign Up</button>
                    </li>
                </ul>
                <div class="tab-content" id="authTabContent">
                    <div class="tab-pane fade show active" id="login-content" role="tabpanel" aria-labelledby="login-tab">
                        <form action="scholar.php" method="POST">
                            <input type="hidden" name="login_submit" value="1">
                            <div class="mb-3">
                                <label for="loginEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="loginEmail" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="loginPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="loginPassword" name="password" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember me</label>
                                <a href="javascript:void(0)" class="float-end">Forgot password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="register-content" role="tabpanel" aria-labelledby="register-tab">
                        <form action="scholar.php" method="POST">
                            <input type="hidden" name="signup_submit" value="1">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="registerEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="registerEmail" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="registerPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="registerPassword" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">I agree to the <a href="javascript:void(0)">Terms of Service</a> and <a href="javascript:void(0)">Privacy Policy</a></label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>







    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script id="app-script">
        // Initialize AOS animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
        
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('action') === 'signup') {
        // Open the modal
        var authModal = new bootstrap.Modal(document.getElementById('authModal'));
        authModal.show();

        // Switch to the 'Sign Up' tab
        var registerTab = new bootstrap.Tab(document.getElementById('register-tab'));
        registerTab.show();
    }
        // Navbar active state and smooth scrolling
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href').startsWith('#')) {
                        e.preventDefault();
                        
                        // Remove active class from all nav links
                        navLinks.forEach(item => item.classList.remove('active'));
                        
                        // Add active class to clicked nav link
                        this.classList.add('active');
                        
                        // Smooth scroll to target
                        const targetId = this.getAttribute('href');
                        const targetSection = document.querySelector(targetId);
                        
                        if (targetSection) {
                            window.scrollTo({
                                top: targetSection.offsetTop - 90,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
            
            // Multi-step form navigation
            const nextToStep2 = document.getElementById('nextToStep2');
            const backToStep1 = document.getElementById('backToStep1');
            const nextToStep3 = document.getElementById('nextToStep3');
            const backToStep2 = document.getElementById('backToStep2');
            
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const step3 = document.getElementById('step3');
            
            if (nextToStep2) {
                nextToStep2.addEventListener('click', function() {
                    step1.classList.remove('active');
                    step2.classList.add('active');
                    
                    document.querySelectorAll('.step-indicator .step')[0].classList.remove('active');
                    document.querySelectorAll('.step-indicator .step')[1].classList.add('active');
                });
            }
            
            if (backToStep1) {
                backToStep1.addEventListener('click', function() {
                    step2.classList.remove('active');
                    step1.classList.add('active');
                    
                    document.querySelectorAll('.step-indicator .step')[1].classList.remove('active');
                    document.querySelectorAll('.step-indicator .step')[0].classList.add('active');
                });
            }
            
            if (nextToStep3) {
                nextToStep3.addEventListener('click', function() {
                    step2.classList.remove('active');
                    step3.classList.add('active');
                    
                    document.querySelectorAll('.step-indicator .step')[1].classList.remove('active');
                    document.querySelectorAll('.step-indicator .step')[2].classList.add('active');
                    
                    // Update order summary
                    updateOrderSummary();
                });
            }
            
            if (backToStep2) {
                backToStep2.addEventListener('click', function() {
                    step3.classList.remove('active');
                    step2.classList.add('active');
                    
                    document.querySelectorAll('.step-indicator .step')[2].classList.remove('active');
                    document.querySelectorAll('.step-indicator .step')[1].classList.add('active');
                });
            }
            
            // Page counter functionality
            const pageCount = document.getElementById('pageCount');
            const increasePages = document.getElementById('increasePages');
            const decreasePages = document.getElementById('decreasePages');
            
            if (increasePages) {
                increasePages.addEventListener('click', function() {
                    pageCount.value = parseInt(pageCount.value) + 1;
                });
            }
            
            if (decreasePages) {
                decreasePages.addEventListener('click', function() {
                    if (parseInt(pageCount.value) > 1) {
                        pageCount.value = parseInt(pageCount.value) - 1;
                    }
                });
            }
            
            // Chat button
            const chatBtn = document.getElementById('chatBtn');
            if (chatBtn) {
                chatBtn.addEventListener('click', function() {
                    alert('Live chat feature will be available in the full version.');
                });
            }
            
            // Form submission
            const orderForm = document.getElementById('orderForm');
            if (orderForm) {
                orderForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('This is a prototype. In the full version, your order would be submitted and processed.');
                });
            }
            
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('This is a prototype. In the full version, your message would be sent to our support team.');
                });
            }
            
            // Update order summary function
            function updateOrderSummary() {
                // Get selected values
                const level = document.getElementById('academicLevel');
                const type = document.getElementById('paperType');
                const subject = document.getElementById('subject');
                const deadline = document.getElementById('deadline');
                const pages = document.getElementById('pageCount');
                
                // Update summary fields
                document.getElementById('summaryLevel').textContent = level.options[level.selectedIndex]?.text || 'Undergraduate';
                document.getElementById('summaryType').textContent = type.options[type.selectedIndex]?.text || 'Research Paper';
                document.getElementById('summarySubject').textContent = subject.options[subject.selectedIndex]?.text || 'Psychology';
                document.getElementById('summaryDeadline').textContent = deadline.options[deadline.selectedIndex]?.text || '3 Days';
                document.getElementById('summaryPages').textContent = pages.value || '5';
                
                // Calculate price (simplified for prototype)
                const basePrice = 9.99;
                const totalPrice = basePrice * pages.value;
                document.getElementById('summaryPrice').textContent = '$' + totalPrice.toFixed(2);
            }
        });
    </script>
</body>
</html>