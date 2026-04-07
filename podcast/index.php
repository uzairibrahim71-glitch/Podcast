<?php
include "NiceAdmin/conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- SEO Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Tales by Tmingle | Pet Podcast Recording Services | Book Podcast Session Online</title>
    <meta name="description" content="Professional bird and pet podcast studio. Record high-quality podcasts for bird lovers and pet enthusiasts. Book your podcast session online today.">
    <meta name="keywords" content="bird podcast studio, podcast for bird lovers, parrot podcast recording, pet podcast studio, animal podcast recording, podcast recording services, book podcast session online">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Bird & Pet Talk Podcast Studio - Professional Recording Services">
    <meta property="og:description" content="Record high-quality podcasts for bird lovers and pet enthusiasts in our professional studio.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🦜</text></svg>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Custom Cursor Elements -->
    <div class="cursor-main"></div>
    <div class="cursor-podcast"><i class="fas fa-podcast"></i></div>
    <div class="cursor-soundwave"></div>
    <div class="cursor-mic-3d"><i class="fas fa-microphone-alt"></i></div>
    <div class="cursor-glow"></div>
    <div class="cursor-text"></div>
    
    <!-- Sticky Navigation -->
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="#home">
                    <i class="fas fa-microphone-alt text-orange me-2 fs-4"></i>
                    <div class="brand-logo">
                        <span class="brand-main">Tales</span>
                        <span class="brand-by">by</span>
                        <span class="brand-secondary">Tmingle</span>
                    </div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#booking">Booking</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                    <button class="btn btn-orange ms-lg-3" onclick="scrollToBooking()">
                        Book Session
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <!-- 3D Studio Banner -->
        <div class="hero-3d-banner">
            <div class="banner-3d-container">
                <!-- Studio Equipment Slider -->
                <div class="themed-slider studio-slider active">
                    <div class="slider-3d-item active" data-index="0">
                        <div class="banner-3d-card">
                            <div class="banner-3d-face banner-3d-front">
                                <img src="https://picsum.photos/seed/recording-studio/800/400.jpg" alt="professional podcast recording studio">
                            </div>
                            <div class="banner-3d-face banner-3d-back">
                            </div>
                        </div>
                    </div>
                    
                    <div class="slider-3d-item" data-index="1">
                        <div class="banner-3d-card">
                            <div class="banner-3d-face banner-3d-front">
                                <img src="https://picsum.photos/seed/video-production/800/400.jpg" alt="video podcast production">
                            </div>
                            <div class="banner-3d-face banner-3d-back">
                            </div>
                        </div>
                    </div>
                    
                    <div class="slider-3d-item" data-index="2">
                        <div class="banner-3d-card">
                            <div class="banner-3d-face banner-3d-front">
                                <img src="https://picsum.photos/seed/podcast-equipment/800/400.jpg" alt="podcast recording equipment">
                            </div>
                            <div class="banner-3d-face banner-3d-back">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Podcast Types Slider -->
            </div>
        </div>
        
        
        <!-- 3D Floating Icons -->
        <div class="floating-elements">
            <div class="floating-icon icon-1">
                <div class="icon-3d">
                    <i class="fas fa-microphone-alt"></i>
                </div>
            </div>
            <div class="floating-icon icon-2">
                <div class="icon-3d">
                    <i class="fas fa-headphones"></i>
                </div>
            </div>
            <div class="floating-icon icon-3">
                <div class="icon-3d">
                    <i class="fas fa-video"></i>
                </div>
            </div>
            <div class="floating-icon icon-4">
                <div class="icon-3d">
                    <i class="fas fa-broadcast-tower"></i>
                </div>
            </div>
            <div class="floating-icon icon-5">
                <div class="icon-3d">
                    <i class="fas fa-podcast"></i>
                </div>
            </div>
            <div class="floating-icon icon-6">
                <div class="icon-3d">
                    <i class="fas fa-mixer"></i>
                </div>
            </div>
        </div>
        
        <!-- Hero Content -->
        <div class="hero-content">
            <div class="container text-center">
                <div class="hero-text-wrapper">
                    <h1 class="display-3 fw-bold text-white mb-4 animate-fade-in">
                        <span class="text-3d">Tales by Tmingle <br></span>Professional Podcast
                    </h1>
                    <p class="lead text-white mb-5 animate-fade-in-delay">
                         Tales by Tmingle is a knowledge sharing platform connecting professionals in aviculture, pet care, business, and marketing to share insights, experiences, and success stories for learning and growth
                    </p>
                    <div class="hero-buttons animate-fade-in-delay-2">
                        <button class="btn btn-orange btn-lg pulse-animation" onclick="scrollToBooking()">
                            <i class="fas fa-calendar-check me-2"></i> Book Studio Session
                        </button>
                        <button class="btn btn-outline-light btn-lg ms-3" onclick="playDemoVideo()">
                            <i class="fas fa-play-circle me-2"></i> Studio Tour
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        
        <!-- Scroll Indicator -->
        <div class="scroll-indicator">
            <div class="scroll-mouse">
                <div class="scroll-wheel"></div>
            </div>
            <!-- <p class="scroll-text">Scroll to explore</p> -->
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-content animate-on-scroll">
                        <h2 class="display-5 fw-bold text-dark mb-4">
                            Your <span class="text-orange">Tales by Tmingle</span> Studio
                        </h2>
                        <p class="lead text-muted mb-4">
                             Tales by Tmingle is a global podcast and knowledge platform for pet lovers, breeders, and professionals in pet care, aviculture, and agriculture. We share expert insights, real-world experiences, veterinary advice, business strategies, marketing tips, and brand-building guidance to help you grow and succeed. We create high-quality content for business, education, entertainment, and niche topics. T-Mag by Tmingle, where passion meets purpose.
                        </p>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="feature-card d-flex align-items-start">
                                    <i class="fas fa-microphone-alt text-orange fs-4 me-3"></i>
                                    <div>
                                        <h5 class="fw-bold">Professional Recording</h5>
                                        <p class="text-muted small">High-quality audio and video equipment for crystal clear sound</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card d-flex align-items-start">
                                    <i class="fas fa-video text-orange fs-4 me-3"></i>
                                    <div>
                                        <h5 class="fw-bold">Video Production</h5>
                                        <p class="text-muted small">4K video recording and professional editing services</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card d-flex align-items-start">
                                    <i class="fas fa-broadcast-tower text-orange fs-4 me-3"></i>
                                    <div>
                                        <h5 class="fw-bold">Live Streaming</h5>
                                        <p class="text-muted small">Professional live broadcast and streaming capabilities</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="feature-card d-flex align-items-start">
                                    <i class="fas fa-users text-orange fs-4 me-3"></i>
                                    <div>
                                        <h5 class="fw-bold">Expert Support</h5>
                                        <p class="text-muted small">Professional guidance from recording to publishing</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="about-images animate-on-scroll">
                        <div class="image-grid">
                            <img src="https://picsum.photos/seed/studio-equipment/400/300.jpg" alt="podcast recording equipment" class="img-fluid rounded-3 shadow mb-3">
                            <img src="https://picsum.photos/seed/recording-session/400/300.jpg" alt="professional podcast recording session" class="img-fluid rounded-3 shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Book Your Podcast Session</h2>
                <p class="lead text-muted">Answer a few questions to get started with your bird or pet podcast</p>
            </div>
            
            <!-- Multi-step Booking Form -->
            <div class="booking-form-container">
                <div class="progress-bar-container mb-4">
                    <div class="progress">
                        <div class="progress-bar bg-orange" id="formProgress" style="width: 20%"></div>
                    </div>
                    <div class="progress-steps d-flex justify-content-between mt-2">
                        <span class="step active" data-step="1">1</span>
                        <span class="step" data-step="2">2</span>
                        <span class="step" data-step="3">3</span>
                        <!-- <span class="step" data-step="4">4</span>
                        <span class="step" data-step="5">5</span> -->
                    </div>
                </div>
<?php


if(isset($_POST['btnSubmit']))
{
    // Get all form data with validation
    $name = isset($_POST['name']) ? mysqli_real_escape_string($conn, trim($_POST['name'])) : '';
    $country = isset($_POST['country']) ? mysqli_real_escape_string($conn, trim($_POST['country'])) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
    $socials = isset($_POST['socials']) ? mysqli_real_escape_string($conn, trim($_POST['socials'])) : '';
    $expertise = isset($_POST['expertise']) ? mysqli_real_escape_string($conn, trim($_POST['expertise'])) : '';
    $career = isset($_POST['career']) ? mysqli_real_escape_string($conn, trim($_POST['career'])) : '';
    
    // Validate required fields
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (empty($country)) $errors[] = "Country is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($expertise)) $errors[] = "Area of expertise is required";
    if (empty($career)) $errors[] = "Career description is required";
    
    // Validate email format
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // If there are validation errors, show them
    if (!empty($errors)) {
        $error_message = implode(", ", $errors);
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('errorMessage').textContent = 'Validation Error: " . str_replace("'", "\'", $error_message) . "';
            var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        });
        </script>";
    } else {
        // Check if table exists, create if not
        $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'infopodcast'");
        if (mysqli_num_rows($table_check) == 0) {
            $create_table = "CREATE TABLE infopodcast (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                country VARCHAR(100) NOT NULL,
                email VARCHAR(255) NOT NULL,
                phone VARCHAR(50) NOT NULL,
                socials TEXT,
                expertise VARCHAR(100) NOT NULL,
                career TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            if (!mysqli_query($conn, $create_table)) {
                $error = "Error creating table: " . mysqli_error($conn);
                echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('errorMessage').textContent = '" . str_replace("'", "\'", $error) . "';
                    var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                    errorModal.show();
                });
                </script>";
            }
        }
        
        // Insert data with proper column names
        $query1 = "INSERT INTO infopodcast(name, country, email, phone, socials, expertise, career) 
                   VALUES('$name','$country','$email','$phone','$socials','$expertise','$career')";
        
        $result1 = mysqli_query($conn, $query1);
    
    if($result1) {
            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                // Clear form after successful submission
                document.getElementById('bookingForm').reset();
                currentFormStep = 1;
                changeFormStep(0);
                
                // Show success modal
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
            </script>";
        } else {
            $error = mysqli_error($conn);
            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                // Set error message
                document.getElementById('errorMessage').textContent = 'Error: " . str_replace("'", "\'", $error) . "';
                
                // Show error modal
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            });
            console.log('SQL Error: " . str_replace("'", "\'", $error) . "');
            </script>";
        }
    }
} 
?>
                <form id="bookingForm" class="booking-form" method="POST" enctype="multipart/form-data">
                    <!-- Step 1: Pet Type -->
                    <div class="form-step active" data-step="1">
                        <div class="form-content">
                            <h3 class="mb-4">BASIC INFO</h3>
                            <div class="form-check-group">
                                <label class="form-check-label" for="parrot">
                                    Enter your Full Name
                                </label>
                            <input type="text" class="form-control" id="info" placeholder="Anna Khan" name="name">
 
                        </div>
                              <div class="form-check-group">
                                <label class="form-check-label" for="country">
                                    Select your Country
                                </label>
                            <select class="form-control" id="country" name="country" required>
                                <option value="">-- Select Country --</option>
                                <option value="Afghanistan">Afghanistan</option>
                                <option value="Albania">Albania</option>
                                <option value="Algeria">Algeria</option>
                                <option value="Andorra">Andorra</option>
                                <option value="Angola">Angola</option>
                                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                <option value="Argentina">Argentina</option>
                                <option value="Armenia">Armenia</option>
                                <option value="Australia">Australia</option>
                                <option value="Austria">Austria</option>
                                <option value="Azerbaijan">Azerbaijan</option>
                                <option value="Bahamas">Bahamas</option>
                                <option value="Bahrain">Bahrain</option>
                                <option value="Bangladesh">Bangladesh</option>
                                <option value="Barbados">Barbados</option>
                                <option value="Belarus">Belarus</option>
                                <option value="Belgium">Belgium</option>
                                <option value="Belize">Belize</option>
                                <option value="Benin">Benin</option>
                                <option value="Bhutan">Bhutan</option>
                                <option value="Bolivia">Bolivia</option>
                                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                <option value="Botswana">Botswana</option>
                                <option value="Brazil">Brazil</option>
                                <option value="Brunei">Brunei</option>
                                <option value="Bulgaria">Bulgaria</option>
                                <option value="Burkina Faso">Burkina Faso</option>
                                <option value="Burundi">Burundi</option>
                                <option value="Cabo Verde">Cabo Verde</option>
                                <option value="Cambodia">Cambodia</option>
                                <option value="Cameroon">Cameroon</option>
                                <option value="Canada">Canada</option>
                                <option value="Central African Republic">Central African Republic</option>
                                <option value="Chad">Chad</option>
                                <option value="Chile">Chile</option>
                                <option value="China">China</option>
                                <option value="Colombia">Colombia</option>
                                <option value="Comoros">Comoros</option>
                                <option value="Congo">Congo</option>
                                <option value="Costa Rica">Costa Rica</option>
                                <option value="Croatia">Croatia</option>
                                <option value="Cuba">Cuba</option>
                                <option value="Cyprus">Cyprus</option>
                                <option value="Czech Republic">Czech Republic</option>
                                <option value="Denmark">Denmark</option>
                                <option value="Djibouti">Djibouti</option>
                                <option value="Dominica">Dominica</option>
                                <option value="Dominican Republic">Dominican Republic</option>
                                <option value="Ecuador">Ecuador</option>
                                <option value="Egypt">Egypt</option>
                                <option value="El Salvador">El Salvador</option>
                                <option value="Equatorial Guinea">Equatorial Guinea</option>
                                <option value="Eritrea">Eritrea</option>
                                <option value="Estonia">Estonia</option>
                                <option value="Eswatini">Eswatini</option>
                                <option value="Ethiopia">Ethiopia</option>
                                <option value="Fiji">Fiji</option>
                                <option value="Finland">Finland</option>
                                <option value="France">France</option>
                                <option value="Gabon">Gabon</option>
                                <option value="Gambia">Gambia</option>
                                <option value="Georgia">Georgia</option>
                                <option value="Germany">Germany</option>
                                <option value="Ghana">Ghana</option>
                                <option value="Greece">Greece</option>
                                <option value="Grenada">Grenada</option>
                                <option value="Guatemala">Guatemala</option>
                                <option value="Guinea">Guinea</option>
                                <option value="Guinea-Bissau">Guinea-Bissau</option>
                                <option value="Guyana">Guyana</option>
                                <option value="Haiti">Haiti</option>
                                <option value="Honduras">Honduras</option>
                                <option value="Hungary">Hungary</option>
                                <option value="Iceland">Iceland</option>
                                <option value="India">India</option>
                                <option value="Indonesia">Indonesia</option>
                                <option value="Iran">Iran</option>
                                <option value="Iraq">Iraq</option>
                                <option value="Ireland">Ireland</option>
                                <option value="Israel">Israel</option>
                                <option value="Italy">Italy</option>
                                <option value="Jamaica">Jamaica</option>
                                <option value="Japan">Japan</option>
                                <option value="Jordan">Jordan</option>
                                <option value="Kazakhstan">Kazakhstan</option>
                                <option value="Kenya">Kenya</option>
                                <option value="Kiribati">Kiribati</option>
                                <option value="Kuwait">Kuwait</option>
                                <option value="Kyrgyzstan">Kyrgyzstan</option>
                                <option value="Laos">Laos</option>
                                <option value="Latvia">Latvia</option>
                                <option value="Lebanon">Lebanon</option>
                                <option value="Lesotho">Lesotho</option>
                                <option value="Liberia">Liberia</option>
                                <option value="Libya">Libya</option>
                                <option value="Liechtenstein">Liechtenstein</option>
                                <option value="Lithuania">Lithuania</option>
                                <option value="Luxembourg">Luxembourg</option>
                                <option value="Madagascar">Madagascar</option>
                                <option value="Malawi">Malawi</option>
                                <option value="Malaysia">Malaysia</option>
                                <option value="Maldives">Maldives</option>
                                <option value="Mali">Mali</option>
                                <option value="Malta">Malta</option>
                                <option value="Marshall Islands">Marshall Islands</option>
                                <option value="Mauritania">Mauritania</option>
                                <option value="Mauritius">Mauritius</option>
                                <option value="Mexico">Mexico</option>
                                <option value="Micronesia">Micronesia</option>
                                <option value="Moldova">Moldova</option>
                                <option value="Monaco">Monaco</option>
                                <option value="Mongolia">Mongolia</option>
                                <option value="Montenegro">Montenegro</option>
                                <option value="Morocco">Morocco</option>
                                <option value="Mozambique">Mozambique</option>
                                <option value="Myanmar">Myanmar</option>
                                <option value="Namibia">Namibia</option>
                                <option value="Nauru">Nauru</option>
                                <option value="Nepal">Nepal</option>
                                <option value="Netherlands">Netherlands</option>
                                <option value="New Zealand">New Zealand</option>
                                <option value="Nicaragua">Nicaragua</option>
                                <option value="Niger">Niger</option>
                                <option value="Nigeria">Nigeria</option>
                                <option value="North Korea">North Korea</option>
                                <option value="North Macedonia">North Macedonia</option>
                                <option value="Norway">Norway</option>
                                <option value="Oman">Oman</option>
                                <option value="Pakistan" selected>Pakistan</option>
                                <option value="Palau">Palau</option>
                                <option value="Palestine">Palestine</option>
                                <option value="Panama">Panama</option>
                                <option value="Papua New Guinea">Papua New Guinea</option>
                                <option value="Paraguay">Paraguay</option>
                                <option value="Peru">Peru</option>
                                <option value="Philippines">Philippines</option>
                                <option value="Poland">Poland</option>
                                <option value="Portugal">Portugal</option>
                                <option value="Qatar">Qatar</option>
                                <option value="Romania">Romania</option>
                                <option value="Russia">Russia</option>
                                <option value="Rwanda">Rwanda</option>
                                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                <option value="Saint Lucia">Saint Lucia</option>
                                <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                                <option value="Samoa">Samoa</option>
                                <option value="San Marino">San Marino</option>
                                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                <option value="Saudi Arabia">Saudi Arabia</option>
                                <option value="Senegal">Senegal</option>
                                <option value="Serbia">Serbia</option>
                                <option value="Seychelles">Seychelles</option>
                                <option value="Sierra Leone">Sierra Leone</option>
                                <option value="Singapore">Singapore</option>
                                <option value="Slovakia">Slovakia</option>
                                <option value="Slovenia">Slovenia</option>
                                <option value="Solomon Islands">Solomon Islands</option>
                                <option value="Somalia">Somalia</option>
                                <option value="South Africa">South Africa</option>
                                <option value="South Korea">South Korea</option>
                                <option value="South Sudan">South Sudan</option>
                                <option value="Spain">Spain</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="Sudan">Sudan</option>
                                <option value="Suriname">Suriname</option>
                                <option value="Sweden">Sweden</option>
                                <option value="Switzerland">Switzerland</option>
                                <option value="Syria">Syria</option>
                                <option value="Tajikistan">Tajikistan</option>
                                <option value="Tanzania">Tanzania</option>
                                <option value="Thailand">Thailand</option>
                                <option value="Timor-Leste">Timor-Leste</option>
                                <option value="Togo">Togo</option>
                                <option value="Tonga">Tonga</option>
                                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                <option value="Tunisia">Tunisia</option>
                                <option value="Turkey">Turkey</option>
                                <option value="Turkmenistan">Turkmenistan</option>
                                <option value="Tuvalu">Tuvalu</option>
                                <option value="Uganda">Uganda</option>
                                <option value="Ukraine">Ukraine</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="United States">United States</option>
                                <option value="Uruguay">Uruguay</option>
                                <option value="Uzbekistan">Uzbekistan</option>
                                <option value="Vanuatu">Vanuatu</option>
                                <option value="Vatican City">Vatican City</option>
                                <option value="Venezuela">Venezuela</option>
                                <option value="Vietnam">Vietnam</option>
                                <option value="Yemen">Yemen</option>
                                <option value="Zambia">Zambia</option>
                                <option value="Zimbabwe">Zimbabwe</option>
                            </select>
                            </div>
                            <div class="form-check-group">
                                <label class="form-check-label" for="parrot">
                                    Enter your Email
                                </label>
                            <input type="email" class="form-control" id="info"  placeholder="abc@gmail.com" name="email">
 
                               
                            </div>
                            <div class="form-check-group">
                                <label class="form-check-label" for="parrot">
                                    Enter your Phone/WhatsApp number
                                </label>
                            <input type="text" class="form-control" id="info"  placeholder="03443434344" name="phone">
 
                               
                            </div>
                            <div class="form-check-group">
                                <label class="form-check-label" for="parrot">
                                    Enter your Social/Website Link
                                </label>
                            <input type="text" class="form-control" id="info"  placeholder="https://elevoratech.us/" name="socials">
 
                               
                            </div>



                        </div>
                    </div>
                    
                    <!-- Step 2: Podcast Topic -->
                    <div class="form-step" data-step="2">
                        <div class="form-content">
                            <h3 class="mb-4">PROFILE</h3>
                                <label class="form-check-label" for="parrot">
                                    Area of Expertise
                                </label>
                                 <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expertise" id="entrepreneurship" value="Entrepreneurship">
                                    <label class="form-check-label" for="entrepreneurship">
                                        Entrepreneurship
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expertise" id="marketing" value="Marketing">
                                    <label class="form-check-label" for="marketing">
                                        Marketing
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expertise" id="aviculture" value="Aviculture">
                                    <label class="form-check-label" for="aviculture">
                                        Aviculture
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expertise" id="veterinary" value="Veterinary / Pet Care">
                                    <label class="form-check-label" for="veterinary">
                                        Veterinary / Pet Care
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expertise" id="other" value="Other">
                                    <label class="form-check-label" for="other">
                                        Other
                                    </label>
                                </div>

 
                        </div>
                    </div>
                    
                    <!-- Step 3: Experience -->
                    <div class="form-step" data-step="3">
                        <div class="form-content">
                            <div class="form-check-group">
                                 <label class="form-check-label" for="parrot">
                                    Briefly explain your professional career
                                </label>
                                <textarea class="form-control" name="career" id="podcastTopic" rows="4" placeholder="Species / Pets you work with and your area of expertise"></textarea>

                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Navigation Buttons -->
                    <div class="form-navigation d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary" id="prevBtn" onclick="changeFormStep(-1)" disabled>
                            <i class="fas fa-arrow-left me-2"></i> Previous
                        </button>
                        <button type="button" class="btn btn-orange" id="nextBtn"   onclick="changeFormStep(1)">
                            Next <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Calendly Embed (Hidden initially) -->
                <div id="calendlySection" class="calendly-section" style="display: none;">
                    <h3 class="text-center mb-4">Book Your Bird or Pet Podcast Session</h3>
                    <div class="calendly-placeholder bg-light p-5 rounded-3 text-center">
                        <i class="fas fa-calendar-alt fs-1 text-orange mb-3"></i>
                        <p class="lead">Select your preferred time slot</p>
                        <p class="text-muted">Calendly integration would go here</p>
                        <small class="text-muted d-block mt-3"><a href="https://calendly.com/angelinaasmith223/30min">https://calendly.com/angelinaasmith223/30min</a></small>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <?php
// Contact form is now handled by contact_process.php
?>
    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Get In Touch</h2>
                <p class="lead text-muted">Have questions? We'd love to hear from you</p>
            </div>
            
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-form bg-white p-4 rounded-3 shadow-sm">
                        <form id="contactForm" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="contactName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="contactName" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="contactEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="contactEmail" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" name="btnSubmits" class="btn btn-orange w-100">
                                <i class="fas fa-paper-plane me-2"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="contact-info">
                        <div class="info-card bg-white p-4 rounded-3 shadow-sm mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope text-orange fs-4 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Email</h5>
                                    <p class="text-muted mb-0">info@tmingle.com</p>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <div class="info-card bg-white p-4 rounded-3 shadow-sm mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-orange fs-4 me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">Location</h5>
                                    <p class="text-muted mb-0">Toronto, ON, Canada</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media -->
                        <div class="social-links bg-white p-4 rounded-3 shadow-sm">
                            <h5 class="fw-bold mb-3">Follow Us</h5>
                            <div class="d-flex gap-3">
                                <a href="https://www.facebook.com/tminglepets/" class="social-link">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://x.com/tminglepets" class="social-link">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.instagram.com/tminglepets/" class="social-link">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <!-- <a href="#" class="social-link">
                                    <i class="fab fa-youtube"></i>
                                </a> -->
                                <!-- <a href="#" class="social-link">
                                    <i class="fab fa-spotify"></i>
                                </a> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-modern">
            <div class="modal-content neon-modal">
                <div class="modal-header neon-header-success">
                    <div class="neon-border"></div>
                    <h5 class="modal-title neon-title" id="successModalLabel">
                        <div class="neon-icon-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <span class="neon-text">Booking Successful!</span>
                    </h5>
                    <button type="button" class="neon-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body neon-body">
                    <div class="text-center py-4">
                        <div class="neon-animation-success">
                            <div class="neon-circle">
                                <i class="fas fa-calendar-check neon-icon-main"></i>
                            </div>
                        </div>
                        <h4 class="neon-heading mb-3">Thank You for Your Booking!</h4>
                        <p class="neon-text-muted mb-4">Your podcast session request has been successfully submitted. We'll contact you soon to confirm your booking details.</p>
                        <div class="neon-card-next">
                            <h6 class="neon-subtitle mb-3">What happens next?</h6>
                            <div class="neon-steps">
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <span>Our team will review your booking request</span>
                                </div>
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <span>You'll receive a confirmation email within 24 hours</span>
                                </div>
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <span>We'll contact you to schedule your podcast session</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer neon-footer">
                    <button type="button" class="neon-btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="neon-btn-primary" onclick="scrollToBooking(); bootstrap.Modal.getInstance(document.getElementById('successModal')).hide();">
                        <i class="fas fa-plus me-2"></i>Book Another Session
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Success Modal -->
    <div class="modal fade" id="contactSuccessModal" tabindex="-1" aria-labelledby="contactSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-modern">
            <div class="modal-content neon-modal">
                <div class="modal-header neon-header-success">
                    <div class="neon-border"></div>
                    <h5 class="modal-title neon-title" id="contactSuccessModalLabel">
                        <div class="neon-icon-success">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <span class="neon-text">Message Sent Successfully!</span>
                    </h5>
                    <button type="button" class="neon-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body neon-body">
                    <div class="text-center py-4">
                        <div class="neon-animation-success">
                            <div class="neon-circle">
                                <i class="fas fa-paper-plane neon-icon-main"></i>
                            </div>
                        </div>
                        <h4 class="neon-heading mb-3">Thank You for Contacting Us!</h4>
                        <p class="neon-text-muted mb-4">Your message has been successfully sent. We'll get back to you soon.</p>
                        <div class="neon-card-next">
                            <h6 class="neon-subtitle mb-3">What happens next?</h6>
                            <div class="neon-steps">
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <span>We review your message</span>
                                </div>
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-reply"></i>
                                    </div>
                                    <span>We respond within 24 hours</span>
                                </div>
                                <div class="neon-step">
                                    <div class="neon-step-icon">
                                        <i class="fas fa-comments"></i>
                                    </div>
                                    <span>We'll contact you soon</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer neon-footer">
                    <button type="button" class="neon-btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="neon-btn-primary" onclick="bootstrap.Modal.getInstance(document.getElementById('contactSuccessModal')).hide();">
                        <i class="fas fa-edit me-2"></i>Send Another Message
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern 3D Neon Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-modern">
            <div class="modal-content neon-modal">
                <div class="modal-header neon-header-error">
                    <div class="neon-border"></div>
                    <h5 class="modal-title neon-title" id="errorModalLabel">
                        <div class="neon-icon-error">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <span class="neon-text">Submission Error</span>
                    </h5>
                    <button type="button" class="neon-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body neon-body">
                    <div class="text-center py-4">
                        <div class="neon-animation-error">
                            <div class="neon-circle-error">
                                <i class="fas fa-times-circle neon-icon-main-error"></i>
                            </div>
                        </div>
                        <h4 class="neon-heading mb-3">Oops! Something went wrong</h4>
                        <p class="neon-text-muted mb-4" id="errorMessage">There was an error submitting your booking. Please try again or contact our support team.</p>
                        <div class="neon-help-card">
                            <h6 class="neon-subtitle mb-2">Need Help?</h6>
                            <p class="neon-help-text small">If the problem persists, please contact our support team at info@tmingle.com</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer neon-footer">
                    <button type="button" class="neon-btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="neon-btn-error" onclick="bootstrap.Modal.getInstance(document.getElementById('errorModal')).hide();">
                        <i class="fas fa-redo me-2"></i>Try Again
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-microphone-alt text-orange me-2 fs-4"></i>
                        <div class="brand-logo">
                            <span class="brand-main" style="color:white">Tales</span>
                            <span class="brand-by">by</span>
                            <span class="brand-secondary">Tmingle</span>
                        </div>
                    </div>
                    <p style="color: white">Professional podcast recording services for all creators and storytellers.</p>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end gap-4">
                        <a href="#home" class="text-white text-decoration-none small">Home</a>
                        <a href="#about" class="text-white text-decoration-none small">About</a>
                        <a href="#booking" class="text-white text-decoration-none small">Booking</a>
                        <a href="#contact" class="text-white text-decoration-none small">Contact</a>
                    </div>
                </div>
            </div>
            <hr class="bg-secondary my-3">
            <div class="text-center">
                <p style="color: white">&copy; 2026 Tales by Tmingle. All rights reserved. Developed By <a href="https://elevoratech.us/" style="text-decoration: none; color: #ff7a00">ElevoraTech</a></p>
            </div>
        </div>
    </footer>

    <!-- Animated Scroll to Top Icon -->
    <div class="scroll-to-top" id="scrollToTop" style="position: fixed !important; bottom: 60px !important; right: 30px !important; z-index: 999999 !important; background: linear-gradient(135deg, #ff7a00 0%, #ff8f33 100%); width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; color: white; border-radius: 50%; cursor: pointer; box-shadow: 0 8px 25px rgba(255, 122, 0, 0.4); opacity: 0; visibility: hidden; transition: all 0.4s ease;">
        <i class="fas fa-microphone-alt" style="font-size: 24px; color: white;"></i>
    </div>

    <!-- Scroll to Top Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollToTop = document.getElementById('scrollToTop');
            
            if (!scrollToTop) {
                console.log('Scroll to top element not found');
                return;
            }
            
            console.log('Scroll to top element found:', scrollToTop);
            
            // Show/hide scroll to top icon based on scroll position
            window.addEventListener('scroll', function() {
                console.log('Scroll position:', window.pageYOffset);
                
                if (window.pageYOffset > 300) {
                    scrollToTop.style.opacity = '1';
                    scrollToTop.style.visibility = 'visible';
                    console.log('Showing scroll to top icon');
                } else {
                    scrollToTop.style.opacity = '0';
                    scrollToTop.style.visibility = 'hidden';
                    console.log('Hiding scroll to top icon');
                }
            });
            
            // Scroll to top when clicked
            scrollToTop.addEventListener('click', function(e) {
                console.log('Scroll to top clicked');
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Check initial scroll position
            console.log('Initial scroll position:', window.pageYOffset);
            if (window.pageYOffset > 300) {
                scrollToTop.style.opacity = '1';
                scrollToTop.style.visibility = 'visible';
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="script.js"></script>
</body>
</html>
