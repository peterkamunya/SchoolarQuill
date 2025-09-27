
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BlueSharpen - Expert Academic Writing Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
       
</head>
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
             
            
            <a class="navbar-brand" href="#home">Scholar<span>Quill</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="scholar.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="scholar.php">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="scholar.php">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="order.php">Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="scholar.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="scholar.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="scholar.php">Contact</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="follow-up">Follow-up </a>
                    </li>
                </ul>
                <div class="ms-3">
                    <button class="btn btn-outline-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#authModal">Login / Sign Up</button>
                </div>
            </div>
        </div>
    </nav>
<body data-bs-spy="scroll" data-bs-target=".navbar">
<section id="order" class="order-form">
        <div class="container">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold">Place Your Order</h2>
                    <p class="lead text-muted">Fill out the form below to get started with your academic project</p>
                </div>
            </div>
            <!--  added name -->
              <div class="row mt-3">
    <div class="col-md-6 form-group">
        <label for="name" class="form-label">Your Name *</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="col-md-6 form-group">
        <label for="email" class="form-label">Your Email *</label>
        <input type="email" class="form-control" id="email" name="email" required>
        <div class="name format">
        
        </div>
    </div>
</div>

            <div class="row justify-content-center">
                <div class="col-lg-10" data-aos="fade-up">
                    <div class="form-card">
                        <div class="form-card-header">
                            <h3 class="m-0">Order Details</h3>
                        </div>
                        <div class="form-card-body">
                            <div class="step-indicator mb-4">
                                <div class="step active">
                                    <div class="step-title">Paper Details</div>
                                </div>
                                <div class="step">
                                    <div class="step-title">Additional Info</div>
                                </div>
                                <div class="step">
                                    <div class="step-title">Payment</div>
                                </div>
                            </div>
                            <form id="orderForm">
                                <div class="form-step active" id="step1">
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="academicLevel" class="form-label">Academic Level</label>
                                            <select class="form-select" id="academicLevel" required>
                                                <option value="" selected disabled>Select level</option>
                                                <option value="highschool">High School</option>
                                                <option value="undergraduate">Undergraduate</option>
                                                <option value="masters">Master's</option>
                                                <option value="phd">PhD</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="paperType" class="form-label">Paper Type</label>
                                            <select class="form-select" id="paperType" required>
                                                <option value="" selected disabled>Select type</option>
                                                <option value="essay">Essay</option>
                                                <option value="research">Research Paper</option>
                                                <option value="thesis">Thesis/Dissertation</option>
                                                <option value="editing">Editing/Proofreading</option>
                                                <option value="literature">Literature Review</option>
                                                <option value="cv">Academic CV/Statement</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6 form-group">
                                            <label for="subject" class="form-label">Subject Area</label>
                                            <select class="form-select" id="subject" required>
                                                <option value="" selected disabled>Select subject</option>
                                                <option value="english">English Literature</option>
                                                <option value="business">Business & Management</option>
                                                <option value="psychology">Psychology</option>
                                                <option value="nursing">Nursing & Healthcare</option>
                                                <option value="sociology">Sociology</option>
                                                <option value="history">History</option>
                                                <option value="computer">Computer Science</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="deadline" class="form-label">Deadline</label>
                                            <select class="form-select" id="deadline" required>
                                                <option value="" selected disabled>Select deadline</option>
                                                <option value="6hours">6 Hours</option>
                                                <option value="12hours">12 Hours</option>
                                                <option value="24hours">24 Hours</option>
                                                <option value="2days">2 Days</option>
                                                <option value="3days">3 Days</option>
                                                <option value="5days">5 Days</option>
                                                <option value="7days">7 Days</option>
                                                <option value="14days">14 Days</option>
                                                <option value ="15days">15 Days</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6 form-group">
                                            <label for="pageCount" class="form-label">Number of Pages</label>
                                            <div class="input-group">
                                                <button type="button" class="btn btn-outline-secondary" id="decreasePages">-</button>
                                                <input type="number" class="form-control text-center" id="pageCount" value="1" min="1" max="100" required>
                                                <button type="button" class="btn btn-outline-secondary" id="increasePages">+</button>
                                            </div>
                                            <small class="text-muted">1 page ≈ 275 words</small>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="citationStyle" class="form-label">Citation Style</label>
                                            <select class="form-select" id="citationStyle">
                                                <option value="apa">APA</option>
                                                <option value="mla">MLA</option>
                                                <option value="chicago">Chicago/Turabian</option>
                                                <option value="harvard">Harvard</option>
                                                <option value="other">Other (specify in instructions)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-4">
                                        
                                        <button type="button" class="btn btn-primary" id="nextToStep2">Continue</button>
                                    </div>
                                </div>
                                <div class="form-step" id="step2">
                                    <div class="form-group">
                                        <label for="title" class="form-label">Paper Title</label>
                                        <input type="text" class="form-control" id="title" placeholder="Enter the title of your paper">
                                    </div>
                                    <div class="form-group mt-3">
                                        <label for="instructions" class="form-label">Special Instructions</label>
                                        <textarea class="form-control" id="instructions" rows="5" placeholder="Include any specific requirements, sources to use, or other instructions"></textarea>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="form-label">Additional Files</label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" id="fileUpload" multiple>
                                            <label class="input-group-text" for="fileUpload">Upload</label>
                                        </div>
                                        <small class="text-muted">Upload relevant materials, guidelines, or references (Max 10MB per file)</small>
                                    </div>
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-outline-primary" id="backToStep1">Back</button>
                                        <button type="button" class="btn btn-primary" id="nextToStep3">Continue</button>
                                    </div>
                                </div> 
                                <div class="form-step" id="step3">
                                    <div class="order-summary mb-4">
                                        <h4 class="mb-3">Order Summary</h4>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row mb-2">
                                                    <div class="col-6 text-muted">Academic Level:</div>
                                                    <div class="col-6" id="summaryLevel">Undergraduate</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 text-muted">Paper Type:</div>
                                                    <div class="col-6" id="summaryType">Research Paper</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 text-muted">Subject:</div>
                                                    <div class="col-6" id="summarySubject">Psychology</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 text-muted">Deadline:</div>
                                                    <div class="col-6" id="summaryDeadline">3 Days</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 text-muted">Number of Pages:</div>
                                                    <div class="col-6" id="summaryPages">5</div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-6 fw-bold">Total Price:</div>
                                                    <div class="col-6 fw-bold" id="summaryPrice">$114.95</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="payment-options">
                                        <h4 class="mb-3">Payment Method</h4>
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="paymentMethod" id="creditCard" checked>
                                                    <label class="form-check-label" for="creditCard">
                                                        Credit Card
                                                        <div class="mt-2">
                                                            <img src="https://cdn.pixabay.com/photo/2015/05/26/09/37/paypal-784404_1280.png" alt="Payment Methods" height="30">
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypal">
                                                    <label class="form-check-label" for="paypal">
                                                        PayPal
                                                        <div class="mt-2">
                                                            <img src="https://cdn.pixabay.com/photo/2015/05/26/09/37/paypal-784404_1280.png" alt="PayPal" height="30">
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-outline-primary" id="backToStep2">Back</button>
                                        <button type="submit" class="btn btn-primary">Complete Order</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    // Initialize AOS animation
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 100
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
    
    // Form submission
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('This is a prototype. In the full version, your order would be submitted and processed.');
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
        const basePrice = 22.99;
        const totalPrice = basePrice * pages.value;
        document.getElementById('summaryPrice').textContent = '$' + totalPrice.toFixed(2);
    }
</script>
</body>
