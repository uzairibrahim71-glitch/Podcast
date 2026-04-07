// Bird & Pet Talk Podcast Studio - JavaScript

// ===== Global Variables =====
let currentSlide = 0;
let currentFormStep = 1;
const totalSlides = 3;
const totalFormSteps = 3;

// ===== Custom Cursor System =====
class CustomCursor {
    constructor() {
        this.cursorMain = document.querySelector('.cursor-main');
        this.cursorPodcast = document.querySelector('.cursor-podcast');
        this.cursorSoundwave = document.querySelector('.cursor-soundwave');
        this.cursorMic3d = document.querySelector('.cursor-mic-3d');
        this.cursorGlow = document.querySelector('.cursor-glow');
        this.cursorText = document.querySelector('.cursor-text');
        
        this.mouseX = 0;
        this.mouseY = 0;
        this.cursorX = 0;
        this.cursorY = 0;
        
        this.init();
    }
    
    init() {
        // Mouse move event
        document.addEventListener('mousemove', (e) => this.handleMouseMove(e));
        
        // Mouse down/up events
        document.addEventListener('mousedown', () => this.handleMouseDown());
        document.addEventListener('mouseup', () => this.handleMouseUp());
        
        // Hover events for interactive elements
        this.setupHoverEvents();
        
        // Start animation loop
        this.animate();
        
        // Create cursor trail
        this.createCursorTrail();
    }
    
    handleMouseMove(e) {
        this.mouseX = e.clientX;
        this.mouseY = e.clientY;
        
        // Update cursor positions with smooth following
        this.cursorMain.style.left = this.mouseX + 'px';
        this.cursorMain.style.top = this.mouseY + 'px';
        
        this.cursorPodcast.style.left = this.mouseX + 'px';
        this.cursorPodcast.style.top = this.mouseY + 'px';
        
        this.cursorSoundwave.style.left = this.mouseX + 'px';
        this.cursorSoundwave.style.top = this.mouseY + 'px';
        
        this.cursorMic3d.style.left = this.mouseX + 'px';
        this.cursorMic3d.style.top = this.mouseY + 'px';
        
        this.cursorGlow.style.left = this.mouseX + 'px';
        this.cursorGlow.style.top = this.mouseY + 'px';
        
        this.cursorText.style.left = this.mouseX + 'px';
        this.cursorText.style.top = this.mouseY + 'px';
    }
    
    handleMouseDown() {
        this.cursorMain.classList.add('clicking');
        this.createClickEffect();
    }
    
    handleMouseUp() {
        this.cursorMain.classList.remove('clicking');
    }
    
    setupHoverEvents() {
        // Links and buttons
        const interactiveElements = document.querySelectorAll('a, button, .btn, .navbar-brand');
        interactiveElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                this.cursorMain.classList.add('hovering');
                this.showCursorText(element);
            });
            
            element.addEventListener('mouseleave', () => {
                this.cursorMain.classList.remove('hovering');
                this.hideCursorText();
            });
        });
        
        // Form inputs
        const formInputs = document.querySelectorAll('input, textarea, select');
        formInputs.forEach(input => {
            input.addEventListener('mouseenter', () => {
                this.cursorMain.classList.add('hovering');
                this.showCursorText(input);
            });
            
            input.addEventListener('focus', () => {
                this.cursorMic3d.style.opacity = '1';
            });
            
            input.addEventListener('blur', () => {
                this.cursorMic3d.style.opacity = '0';
            });
            
            input.addEventListener('mouseleave', () => {
                this.cursorMain.classList.remove('hovering');
                this.hideCursorText();
            });
        });
        
        // Modals
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('mouseenter', () => {
                this.cursorSoundwave.style.opacity = '1';
            });
            
            modal.addEventListener('mouseleave', () => {
                this.cursorSoundwave.style.opacity = '0';
            });
        });
        
        // Brand logo
        const brandLogo = document.querySelector('.brand-logo');
        if (brandLogo) {
            brandLogo.addEventListener('mouseenter', () => {
                this.cursorText.textContent = 'Tales by Tmingle';
                this.cursorText.classList.add('show');
            });
            
            brandLogo.addEventListener('mouseleave', () => {
                this.cursorText.classList.remove('show');
            });
        }
    }
    
    showCursorText(element) {
        let text = '';
        
        if (element.classList.contains('btn-orange')) {
            text = 'Click to Book';
        } else if (element.classList.contains('navbar-brand')) {
            text = 'Home';
        } else if (element.tagName === 'A') {
            text = element.textContent.trim() || 'Link';
        } else if (element.tagName === 'BUTTON') {
            text = element.textContent.trim() || 'Button';
        } else if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
            text = 'Type here';
        }
        
        if (text) {
            this.cursorText.textContent = text;
            this.cursorText.classList.add('show');
        }
    }
    
    hideCursorText() {
        this.cursorText.classList.remove('show');
    }
    
    createClickEffect() {
        const particle = document.createElement('div');
        particle.className = 'cursor-particle';
        particle.style.left = this.mouseX + 'px';
        particle.style.top = this.mouseY + 'px';
        document.body.appendChild(particle);
        
        setTimeout(() => {
            particle.remove();
        }, 2000);
    }
    
    createCursorTrail() {
        setInterval(() => {
            if (Math.random() > 0.8) {
                const trail = document.createElement('div');
                trail.className = 'cursor-trail';
                trail.style.left = this.mouseX + 'px';
                trail.style.top = this.mouseY + 'px';
                document.body.appendChild(trail);
                
                setTimeout(() => {
                    trail.remove();
                }, 1000);
            }
        }, 100);
    }
    
    animate() {
        // Smooth cursor following with lag effect
        this.cursorX += (this.mouseX - this.cursorX) * 0.1;
        this.cursorY += (this.mouseY - this.cursorY) * 0.1;
        
        requestAnimationFrame(() => this.animate());
    }
}

// ===== DOM Content Loaded =====
document.addEventListener('DOMContentLoaded', function() {
    // Initialize custom cursor
    new CustomCursor();
    
    initializeCarousel();
    initializeBookingForm();
    initializeContactForm();
    initializeScrollAnimations();
    initializeSmoothScrolling();
});

// ===== Hero Carousel =====
function initializeCarousel() {
    // Auto-advance carousel
    setInterval(() => {
        changeSlide(1);
    }, 5000);
}

function changeSlide(direction) {
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');
    
    // Check if slides exist
    if (slides.length === 0 || indicators.length === 0) {
        return;
    }
    
    // Hide current slide
    if (slides[currentSlide]) {
        slides[currentSlide].classList.remove('active');
    }
    if (indicators[currentSlide]) {
        indicators[currentSlide].classList.remove('active');
    }
    
    // Calculate new slide index
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    
    // Show new slide
    if (slides[currentSlide]) {
        slides[currentSlide].classList.add('active');
    }
    if (indicators[currentSlide]) {
        indicators[currentSlide].classList.add('active');
    }
}

function goToSlide(slideIndex) {
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');
            
    // Check if slides exist
    if (slides.length === 0 || indicators.length === 0) {
        return;
    }
            
    // Hide current slide
    if (slides[currentSlide]) {
        slides[currentSlide].classList.remove('active');
    }
    if (indicators[currentSlide]) {
        indicators[currentSlide].classList.remove('active');
    }
            
    // Show new slide
    if (slides[slideIndex]) {
        slides[slideIndex].classList.add('active');
    }
    if (indicators[slideIndex]) {
        indicators[slideIndex].classList.add('active');
    }
            
    currentSlide = slideIndex;
}

// ===== Multi-Step Booking Form =====
function initializeBookingForm() {
    const form = document.getElementById('bookingForm');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    // Handle form submission
    form.addEventListener('submit', function(e) {
        if (currentFormStep < totalFormSteps) {
            e.preventDefault();
            return;
        }
        
        // Validate all steps before final submission
        if (!validateAllSteps()) {
            e.preventDefault();
            showNotification('Please complete all steps before submitting', 'warning');
            return;
        }
        
        // Allow form to submit to PHP backend
        // The PHP will handle showing the appropriate modal
    });
    
    // Add event listeners to form inputs
    const radioInputs = form.querySelectorAll('input[type="radio"]');
    radioInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.checked) {
                // Remove active class from all labels in this group
                const groupName = this.name;
                const allLabels = form.querySelectorAll(`input[name="${groupName}"] + .form-check-label`);
                allLabels.forEach(label => {
                    label.style.color = '';
                    label.style.fontWeight = '';
                });
                
                // Add active class to selected label
                const selectedLabel = this.nextElementSibling;
                selectedLabel.style.color = 'var(--primary-orange)';
                selectedLabel.style.fontWeight = '600';
            }
        });
    });
}

function changeFormStep(direction) {
    const currentStepElement = document.querySelector(`.form-step[data-step="${currentFormStep}"]`);
    
    // Validate current step before moving forward
    if (direction === 1 && !validateCurrentStep()) {
        return;
    }
    
    // Hide current step
    currentStepElement.classList.remove('active');
    
    // Update step number
    currentFormStep += direction;
    
    // Show new step
    if (currentFormStep <= totalFormSteps) {
        const nextStepElement = document.querySelector(`.form-step[data-step="${currentFormStep}"]`);
        nextStepElement.classList.add('active');
        updateFormProgress();
        updateNavigationButtons();
    }
}

function validateCurrentStep() {
    const currentStepElement = document.querySelector(`.form-step[data-step="${currentFormStep}"]`);
    
    switch(currentFormStep) {
        case 1: // Basic Info
            const name = currentStepElement.querySelector('input[name="name"]').value.trim();
            const country = currentStepElement.querySelector('select[name="country"]').value.trim();
            const email = currentStepElement.querySelector('input[name="email"]').value.trim();
            const phone = currentStepElement.querySelector('input[name="phone"]').value.trim();
            const socials = currentStepElement.querySelector('input[name="socials"]').value.trim();
            
            if (!name || !country || !email || !phone || !socials) {
                showNotification('Please fill in all basic information fields', 'warning');
                return false;
            }
            
            if (!isValidEmail(email)) {
                showNotification('Please enter a valid email address', 'warning');
                return false;
            }
            
            // Validate phone number based on country
            const countrySelect = currentStepElement.querySelector('select[name="country"]').value;
            if (!validatePhoneNumber(phone, countrySelect)) {
                showNotification('Please enter a valid phone number for ' + countrySelect, 'warning');
                return false;
            }
            
            return true;
            
        case 2: // Profile - Expertise
            const expertise = currentStepElement.querySelector('input[name="expertise"]:checked');
            if (!expertise) {
                showNotification('Please select your area of expertise', 'warning');
                return false;
            }
            return true;
            
        case 3: // Career
            const career = currentStepElement.querySelector('textarea[name="career"]').value.trim();
            if (!career) {
                showNotification('Please describe your professional career', 'warning');
                return false;
            }
            return true;
            
        default:
            return false;
    }
}

function updateFormProgress() {
    const progressBar = document.getElementById('formProgress');
    const progressPercentage = (currentFormStep / totalFormSteps) * 100;
    progressBar.style.width = progressPercentage + '%';
    
    // Update step indicators
    const steps = document.querySelectorAll('.step');
    steps.forEach((step, index) => {
        if (index < currentFormStep) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
}

function validateAllSteps() {
    // Validate Step 1
    const step1Element = document.querySelector('.form-step[data-step="1"]');
    const name = step1Element.querySelector('input[name="name"]').value.trim();
    const country = step1Element.querySelector('select[name="country"]').value.trim();
    const email = step1Element.querySelector('input[name="email"]').value.trim();
    const phone = step1Element.querySelector('input[name="phone"]').value.trim();
    const socials = step1Element.querySelector('input[name="socials"]').value.trim();
    
    if (!name || !country || !email || !phone || !socials) {
        showNotification('Please complete all basic information fields', 'warning');
        return false;
    }
    
    if (!isValidEmail(email)) {
        showNotification('Please enter a valid email address', 'warning');
        return false;
    }
    
    // Validate phone number based on country
    if (!validatePhoneNumber(phone, country)) {
        showNotification('Please enter a valid phone number for ' + country, 'warning');
        return false;
    }
    
    // Validate Step 2
    const step2Element = document.querySelector('.form-step[data-step="2"]');
    const expertise = step2Element.querySelector('input[name="expertise"]:checked');
    if (!expertise) {
        showNotification('Please select your area of expertise', 'warning');
        return false;
    }
    
    // Validate Step 3
    const step3Element = document.querySelector('.form-step[data-step="3"]');
    const career = step3Element.querySelector('textarea[name="career"]').value.trim();
    if (!career) {
        showNotification('Please describe your professional career', 'warning');
        return false;
    }
    
    return true;
}

function updateNavigationButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    // Update previous button
    prevBtn.disabled = currentFormStep === 1;
    
    // Update next button
    if (currentFormStep === totalFormSteps) {
        nextBtn.innerHTML = 'Submit <i class="fas fa-check ms-2"></i>';
        nextBtn.classList.remove('btn-orange');
        nextBtn.classList.add('btn-success');
        nextBtn.setAttribute('type', 'submit');
        nextBtn.setAttribute('name', 'btnSubmit');
        nextBtn.removeAttribute('onclick');
    } else {
        nextBtn.innerHTML = 'Next <i class="fas fa-arrow-right ms-2"></i>';
        nextBtn.classList.remove('btn-success');
        nextBtn.classList.add('btn-orange');
        nextBtn.setAttribute('type', 'button');
        nextBtn.removeAttribute('name');
        nextBtn.setAttribute('onclick', 'changeFormStep(1)');
    }
}

function showCalendly() {
    // Hide the form
    document.getElementById('bookingForm').style.display = 'none';
    document.querySelector('.progress-bar-container').style.display = 'none';
    
    // Show calendly section
    document.getElementById('calendlySection').style.display = 'block';
    
    // Scroll to calendly section
    document.getElementById('calendlySection').scrollIntoView({ 
        behavior: 'smooth',
        block: 'center'
    });
    
    showNotification('Great! Now select your preferred time slot below.', 'success');
}

// ===== Modal Helper Functions =====
function showSuccessModal() {
    const modal = new bootstrap.Modal(document.getElementById('successModal'));
    modal.show();
}

function showErrorModal(message) {
    if (message) {
        document.getElementById('errorMessage').textContent = message;
    }
    const modal = new bootstrap.Modal(document.getElementById('errorModal'));
    modal.show();
}

function hideAllModals() {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        const instance = bootstrap.Modal.getInstance(modal);
        if (instance) {
            instance.hide();
        }
    });
}

function scrollToBooking() {
    document.getElementById('booking').scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
}

// ===== Contact Form =====
function initializeContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(contactForm);
        const name = formData.get('name');
        const email = formData.get('email');
        const message = formData.get('message');
        
        // Validate form
        if (!name || !email || !message) {
            showNotification('Please fill in all fields', 'warning');
            return;
        }
        
        if (!isValidEmail(email)) {
            showNotification('Please enter a valid email address', 'warning');
            return;
        }
        
        // Submit form using fetch to prevent page refresh
        fetch('contact_process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show contact success modal
                var contactSuccessModal = new bootstrap.Modal(document.getElementById('contactSuccessModal'));
                contactSuccessModal.show();
                
                // Clear form
                contactForm.reset();
            } else {
                // Show error modal
                var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                document.getElementById('errorMessage').textContent = data.message;
                errorModal.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error submitting form. Please try again.', 'error');
        });
    });
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// ===== Scroll Animations =====
function initializeScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe all elements with animate-on-scroll class
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    animatedElements.forEach(element => {
        observer.observe(element);
    });
}

// ===== Smooth Scrolling =====
function initializeSmoothScrolling() {
    // Add smooth scrolling to all anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Update active nav link
                updateActiveNavLink(targetId);
            }
        });
    });
    
    // Update active nav link on scroll
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('section[id]');
        const scrollY = window.pageYOffset;
        
        sections.forEach(section => {
            const sectionHeight = section.offsetHeight;
            const sectionTop = section.offsetTop - 100;
            const sectionId = section.getAttribute('id');
            
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                updateActiveNavLink(sectionId);
            }
        });
    });
}

function updateActiveNavLink(sectionId) {
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + sectionId) {
            link.classList.add('active');
        }
    });
}

// ===== Notification System =====
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => {
        notification.remove();
    });
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${getNotificationIcon(type)} me-2"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Add notification styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${getNotificationColor(type)};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 300px;
        max-width: 400px;
        animation: slideInRight 0.3s ease;
    `;
    
    // Add close button styles
    const closeButton = notification.querySelector('.notification-close');
    closeButton.style.cssText = `
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        margin-left: 15px;
        font-size: 16px;
    `;
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }
    }, 5000);
}

function getNotificationIcon(type) {
    switch(type) {
        case 'success':
            return 'fa-check-circle';
        case 'warning':
            return 'fa-exclamation-triangle';
        case 'error':
            return 'fa-times-circle';
        default:
            return 'fa-info-circle';
    }
}

function getNotificationColor(type) {
    switch(type) {
        case 'success':
            return '#28a745';
        case 'warning':
            return '#ffc107';
        case 'error':
            return '#dc3545';
        default:
            return '#17a2b8';
    }
}

// ===== Add CSS animations for notifications =====
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ===== Navbar Scroll Effect =====
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.backdropFilter = 'blur(10px)';
        navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
    } else {
        navbar.style.background = '';
        navbar.style.boxShadow = '';
    }
});

// ===== Country Code and Phone Validation =====
const countryCodes = {
    "Afghanistan": "+93",
    "Albania": "+355",
    "Algeria": "+213",
    "Andorra": "+376",
    "Angola": "+244",
    "Antigua and Barbuda": "+1",
    "Argentina": "+54",
    "Armenia": "+374",
    "Australia": "+61",
    "Austria": "+43",
    "Azerbaijan": "+994",
    "Bahamas": "+1",
    "Bahrain": "+973",
    "Bangladesh": "+880",
    "Barbados": "+1",
    "Belarus": "+375",
    "Belgium": "+32",
    "Belize": "+501",
    "Benin": "+229",
    "Bhutan": "+975",
    "Bolivia": "+591",
    "Bosnia and Herzegovina": "+387",
    "Botswana": "+267",
    "Brazil": "+55",
    "Brunei": "+673",
    "Bulgaria": "+359",
    "Burkina Faso": "+226",
    "Burundi": "+257",
    "Cabo Verde": "+238",
    "Cambodia": "+855",
    "Cameroon": "+237",
    "Canada": "+1",
    "Central African Republic": "+236",
    "Chad": "+235",
    "Chile": "+56",
    "China": "+86",
    "Colombia": "+57",
    "Comoros": "+269",
    "Congo": "+242",
    "Costa Rica": "+506",
    "Croatia": "+385",
    "Cuba": "+53",
    "Cyprus": "+357",
    "Czech Republic": "+420",
    "Denmark": "+45",
    "Djibouti": "+253",
    "Dominica": "+1",
    "Dominican Republic": "+1",
    "Ecuador": "+593",
    "Egypt": "+20",
    "El Salvador": "+503",
    "Equatorial Guinea": "+240",
    "Eritrea": "+291",
    "Estonia": "+372",
    "Eswatini": "+268",
    "Ethiopia": "+251",
    "Fiji": "+679",
    "Finland": "+358",
    "France": "+33",
    "Gabon": "+241",
    "Gambia": "+220",
    "Georgia": "+995",
    "Germany": "+49",
    "Ghana": "+233",
    "Greece": "+30",
    "Grenada": "+1",
    "Guatemala": "+502",
    "Guinea": "+224",
    "Guinea-Bissau": "+245",
    "Guyana": "+592",
    "Haiti": "+509",
    "Honduras": "+504",
    "Hungary": "+36",
    "Iceland": "+354",
    "India": "+91",
    "Indonesia": "+62",
    "Iran": "+98",
    "Iraq": "+964",
    "Ireland": "+353",
    "Israel": "+972",
    "Italy": "+39",
    "Jamaica": "+1",
    "Japan": "+81",
    "Jordan": "+962",
    "Kazakhstan": "+7",
    "Kenya": "+254",
    "Kiribati": "+686",
    "Kuwait": "+965",
    "Kyrgyzstan": "+996",
    "Laos": "+856",
    "Latvia": "+371",
    "Lebanon": "+961",
    "Lesotho": "+266",
    "Liberia": "+231",
    "Libya": "+218",
    "Liechtenstein": "+423",
    "Lithuania": "+370",
    "Luxembourg": "+352",
    "Madagascar": "+261",
    "Malawi": "+265",
    "Malaysia": "+60",
    "Maldives": "+960",
    "Mali": "+223",
    "Malta": "+356",
    "Marshall Islands": "+692",
    "Mauritania": "+222",
    "Mauritius": "+230",
    "Mexico": "+52",
    "Micronesia": "+691",
    "Moldova": "+373",
    "Monaco": "+377",
    "Mongolia": "+976",
    "Montenegro": "+382",
    "Morocco": "+212",
    "Mozambique": "+258",
    "Myanmar": "+95",
    "Namibia": "+264",
    "Nauru": "+674",
    "Nepal": "+977",
    "Netherlands": "+31",
    "New Zealand": "+64",
    "Nicaragua": "+505",
    "Niger": "+227",
    "Nigeria": "+234",
    "North Korea": "+850",
    "North Macedonia": "+389",
    "Norway": "+47",
    "Oman": "+968",
    "Pakistan": "+92",
    "Palau": "+680",
    "Palestine": "+970",
    "Panama": "+507",
    "Papua New Guinea": "+675",
    "Paraguay": "+595",
    "Peru": "+51",
    "Philippines": "+63",
    "Poland": "+48",
    "Portugal": "+351",
    "Qatar": "+974",
    "Romania": "+40",
    "Russia": "+7",
    "Rwanda": "+250",
    "Saint Kitts and Nevis": "+1",
    "Saint Lucia": "+1",
    "Saint Vincent and the Grenadines": "+1",
    "Samoa": "+685",
    "San Marino": "+378",
    "Sao Tome and Principe": "+239",
    "Saudi Arabia": "+966",
    "Senegal": "+221",
    "Serbia": "+381",
    "Seychelles": "+248",
    "Sierra Leone": "+232",
    "Singapore": "+65",
    "Slovakia": "+421",
    "Slovenia": "+386",
    "Solomon Islands": "+677",
    "Somalia": "+252",
    "South Africa": "+27",
    "South Korea": "+82",
    "South Sudan": "+211",
    "Spain": "+34",
    "Sri Lanka": "+94",
    "Sudan": "+249",
    "Suriname": "+597",
    "Sweden": "+46",
    "Switzerland": "+41",
    "Syria": "+963",
    "Tajikistan": "+992",
    "Tanzania": "+255",
    "Thailand": "+66",
    "Timor-Leste": "+670",
    "Togo": "+228",
    "Tonga": "+676",
    "Trinidad and Tobago": "+1",
    "Tunisia": "+216",
    "Turkey": "+90",
    "Turkmenistan": "+993",
    "Tuvalu": "+688",
    "Uganda": "+256",
    "Ukraine": "+380",
    "United Arab Emirates": "+971",
    "United Kingdom": "+44",
    "United States": "+1",
    "Uruguay": "+598",
    "Uzbekistan": "+998",
    "Vanuatu": "+678",
    "Vatican City": "+379",
    "Venezuela": "+58",
    "Vietnam": "+84",
    "Yemen": "+967",
    "Zambia": "+260",
    "Zimbabwe": "+263"
};

// Phone number patterns for validation
const phonePatterns = {
    "Afghanistan": /^(\+93)?[0-9]{9}$/,
    "Albania": /^(\+355)?[0-9]{9}$/,
    "Algeria": /^(\+213)?[0-9]{9}$/,
    "Andorra": /^(\+376)?[0-9]{6,8}$/,
    "Angola": /^(\+244)?[0-9]{9}$/,
    "Antigua and Barbuda": /^(\+1)?[0-9]{10}$/,
    "Argentina": /^(\+54)?[0-9]{10,11}$/,
    "Armenia": /^(\+374)?[0-9]{8}$/,
    "Australia": /^(\+61)?[0-9]{9}$/,
    "Austria": /^(\+43)?[0-9]{10,12}$/,
    "Azerbaijan": /^(\+994)?[0-9]{9}$/,
    "Bahamas": /^(\+1)?[0-9]{10}$/,
    "Bahrain": /^(\+973)?[0-9]{8}$/,
    "Bangladesh": /^(\+880)?[0-9]{10}$/,
    "Barbados": /^(\+1)?[0-9]{10}$/,
    "Belarus": /^(\+375)?[0-9]{9}$/,
    "Belgium": /^(\+32)?[0-9]{9}$/,
    "Belize": /^(\+501)?[0-9]{7}$/,
    "Benin": /^(\+229)?[0-9]{8}$/,
    "Bhutan": /^(\+975)?[0-9]{8}$/,
    "Bolivia": /^(\+591)?[0-9]{8}$/,
    "Bosnia and Herzegovina": /^(\+387)?[0-9]{8}$/,
    "Botswana": /^(\+267)?[0-9]{8}$/,
    "Brazil": /^(\+55)?[0-9]{10,11}$/,
    "Brunei": /^(\+673)?[0-9]{7}$/,
    "Bulgaria": /^(\+359)?[0-9]{9}$/,
    "Burkina Faso": /^(\+226)?[0-9]{8}$/,
    "Burundi": /^(\+257)?[0-9]{8}$/,
    "Cabo Verde": /^(\+238)?[0-9]{7}$/,
    "Cambodia": /^(\+855)?[0-9]{9}$/,
    "Cameroon": /^(\+237)?[0-9]{9}$/,
    "Canada": /^(\+1)?[0-9]{10}$/,
    "Central African Republic": /^(\+236)?[0-9]{8}$/,
    "Chad": /^(\+235)?[0-9]{8}$/,
    "Chile": /^(\+56)?[0-9]{9}$/,
    "China": /^(\+86)?[0-9]{11}$/,
    "Colombia": /^(\+57)?[0-9]{10}$/,
    "Comoros": /^(\+269)?[0-9]{7}$/,
    "Congo": /^(\+242)?[0-9]{9}$/,
    "Costa Rica": /^(\+506)?[0-9]{8}$/,
    "Croatia": /^(\+385)?[0-9]{9}$/,
    "Cuba": /^(\+53)?[0-9]{8}$/,
    "Cyprus": /^(\+357)?[0-9]{8}$/,
    "Czech Republic": /^(\+420)?[0-9]{9}$/,
    "Denmark": /^(\+45)?[0-9]{8}$/,
    "Djibouti": /^(\+253)?[0-9]{8}$/,
    "Dominica": /^(\+1)?[0-9]{10}$/,
    "Dominican Republic": /^(\+1)?[0-9]{10}$/,
    "Ecuador": /^(\+593)?[0-9]{9}$/,
    "Egypt": /^(\+20)?[0-9]{10}$/,
    "El Salvador": /^(\+503)?[0-9]{8}$/,
    "Equatorial Guinea": /^(\+240)?[0-9]{9}$/,
    "Eritrea": /^(\+291)?[0-9]{7}$/,
    "Estonia": /^(\+372)?[0-9]{10}$/,
    "Eswatini": /^(\+268)?[0-9]{8}$/,
    "Ethiopia": /^(\+251)?[0-9]{9}$/,
    "Fiji": /^(\+679)?[0-9]{7}$/,
    "Finland": /^(\+358)?[0-9]{9}$/,
    "France": /^(\+33)?[0-9]{9}$/,
    "Gabon": /^(\+241)?[0-9]{8}$/,
    "Gambia": /^(\+220)?[0-9]{7}$/,
    "Georgia": /^(\+995)?[0-9]{9}$/,
    "Germany": /^(\+49)?[0-9]{10,12}$/,
    "Ghana": /^(\+233)?[0-9]{9}$/,
    "Greece": /^(\+30)?[0-9]{10}$/,
    "Grenada": /^(\+1)?[0-9]{10}$/,
    "Guatemala": /^(\+502)?[0-9]{8}$/,
    "Guinea": /^(\+224)?[0-9]{9}$/,
    "Guinea-Bissau": /^(\+245)?[0-9]{7}$/,
    "Guyana": /^(\+592)?[0-9]{7}$/,
    "Haiti": /^(\+509)?[0-9]{8}$/,
    "Honduras": /^(\+504)?[0-9]{8}$/,
    "Hungary": /^(\+36)?[0-9]{9}$/,
    "Iceland": /^(\+354)?[0-9]{7}$/,
    "India": /^(\+91)?[0-9]{10}$/,
    "Indonesia": /^(\+62)?[0-9]{9,12}$/,
    "Iran": /^(\+98)?[0-9]{10}$/,
    "Iraq": /^(\+964)?[0-9]{10}$/,
    "Ireland": /^(\+353)?[0-9]{9}$/,
    "Israel": /^(\+972)?[0-9]{9}$/,
    "Italy": /^(\+39)?[0-9]{10}$/,
    "Jamaica": /^(\+1)?[0-9]{10}$/,
    "Japan": /^(\+81)?[0-9]{10}$/,
    "Jordan": /^(\+962)?[0-9]{9}$/,
    "Kazakhstan": /^(\+7)?[0-9]{10}$/,
    "Kenya": /^(\+254)?[0-9]{9}$/,
    "Kiribati": /^(\+686)?[0-9]{5}$/,
    "Kuwait": /^(\+965)?[0-9]{8}$/,
    "Kyrgyzstan": /^(\+996)?[0-9]{9}$/,
    "Laos": /^(\+856)?[0-9]{9}$/,
    "Latvia": /^(\+371)?[0-9]{8}$/,
    "Lebanon": /^(\+961)?[0-9]{8}$/,
    "Lesotho": /^(\+266)?[0-9]{8}$/,
    "Liberia": /^(\+231)?[0-9]{8}$/,
    "Libya": /^(\+218)?[0-9]{10}$/,
    "Liechtenstein": /^(\+423)?[0-9]{7}$/,
    "Lithuania": /^(\+370)?[0-9]{9}$/,
    "Luxembourg": /^(\+352)?[0-9]{9}$/,
    "Madagascar": /^(\+261)?[0-9]{9}$/,
    "Malawi": /^(\+265)?[0-9]{9}$/,
    "Malaysia": /^(\+60)?[0-9]{9,10}$/,
    "Maldives": /^(\+960)?[0-9]{7}$/,
    "Mali": /^(\+223)?[0-9]{8}$/,
    "Malta": /^(\+356)?[0-9]{8}$/,
    "Marshall Islands": /^(\+692)?[0-9]{7}$/,
    "Mauritania": /^(\+222)?[0-9]{8}$/,
    "Mauritius": /^(\+230)?[0-9]{8}$/,
    "Mexico": /^(\+52)?[0-9]{10}$/,
    "Micronesia": /^(\+691)?[0-9]{7}$/,
    "Moldova": /^(\+373)?[0-9]{8}$/,
    "Monaco": /^(\+377)?[0-9]{8}$/,
    "Mongolia": /^(\+976)?[0-9]{8}$/,
    "Montenegro": /^(\+382)?[0-9]{8}$/,
    "Morocco": /^(\+212)?[0-9]{9}$/,
    "Mozambique": /^(\+258)?[0-9]{9}$/,
    "Myanmar": /^(\+95)?[0-9]{9}$/,
    "Namibia": /^(\+264)?[0-9]{9}$/,
    "Nauru": /^(\+674)?[0-9]{7}$/,
    "Nepal": /^(\+977)?[0-9]{10}$/,
    "Netherlands": /^(\+31)?[0-9]{9}$/,
    "New Zealand": /^(\+64)?[0-9]{9}$/,
    "Nicaragua": /^(\+505)?[0-9]{8}$/,
    "Niger": /^(\+227)?[0-9]{8}$/,
    "Nigeria": /^(\+234)?[0-9]{10}$/,
    "North Korea": /^(\+850)?[0-9]{9}$/,
    "North Macedonia": /^(\+389)?[0-9]{8}$/,
    "Norway": /^(\+47)?[0-9]{8}$/,
    "Oman": /^(\+968)?[0-9]{8}$/,
    "Pakistan": /^(\+92)?[0-9]{10}$/,
    "Palau": /^(\+680)?[0-9]{7}$/,
    "Palestine": /^(\+970)?[0-9]{9}$/,
    "Panama": /^(\+507)?[0-9]{8}$/,
    "Papua New Guinea": /^(\+675)?[0-9]{8}$/,
    "Paraguay": /^(\+595)?[0-9]{9}$/,
    "Peru": /^(\+51)?[0-9]{9}$/,
    "Philippines": /^(\+63)?[0-9]{10}$/,
    "Poland": /^(\+48)?[0-9]{9}$/,
    "Portugal": /^(\+351)?[0-9]{9}$/,
    "Qatar": /^(\+974)?[0-9]{8}$/,
    "Romania": /^(\+40)?[0-9]{9}$/,
    "Russia": /^(\+7)?[0-9]{10}$/,
    "Rwanda": /^(\+250)?[0-9]{9}$/,
    "Saint Kitts and Nevis": /^(\+1)?[0-9]{10}$/,
    "Saint Lucia": /^(\+1)?[0-9]{10}$/,
    "Saint Vincent and the Grenadines": /^(\+1)?[0-9]{10}$/,
    "Samoa": /^(\+685)?[0-9]{7}$/,
    "San Marino": /^(\+378)?[0-9]{10}$/,
    "Sao Tome and Principe": /^(\+239)?[0-9]{7}$/,
    "Saudi Arabia": /^(\+966)?[0-9]{9}$/,
    "Senegal": /^(\+221)?[0-9]{9}$/,
    "Serbia": /^(\+381)?[0-9]{9}$/,
    "Seychelles": /^(\+248)?[0-9]{7}$/,
    "Sierra Leone": /^(\+232)?[0-9]{8}$/,
    "Singapore": /^(\+65)?[0-9]{8}$/,
    "Slovakia": /^(\+421)?[0-9]{9}$/,
    "Slovenia": /^(\+386)?[0-9]{9}$/,
    "Solomon Islands": /^(\+677)?[0-9]{7}$/,
    "Somalia": /^(\+252)?[0-9]{9}$/,
    "South Africa": /^(\+27)?[0-9]{9}$/,
    "South Korea": /^(\+82)?[0-9]{9}$/,
    "South Sudan": /^(\+211)?[0-9]{9}$/,
    "Spain": /^(\+34)?[0-9]{9}$/,
    "Sri Lanka": /^(\+94)?[0-9]{9}$/,
    "Sudan": /^(\+249)?[0-9]{9}$/,
    "Suriname": /^(\+597)?[0-9]{7}$/,
    "Sweden": /^(\+46)?[0-9]{9}$/,
    "Switzerland": /^(\+41)?[0-9]{9}$/,
    "Syria": /^(\+963)?[0-9]{9}$/,
    "Tajikistan": /^(\+992)?[0-9]{9}$/,
    "Tanzania": /^(\+255)?[0-9]{9}$/,
    "Thailand": /^(\+66)?[0-9]{9}$/,
    "Timor-Leste": /^(\+670)?[0-9]{7}$/,
    "Togo": /^(\+228)?[0-9]{8}$/,
    "Tonga": /^(\+676)?[0-9]{7}$/,
    "Trinidad and Tobago": /^(\+1)?[0-9]{10}$/,
    "Tunisia": /^(\+216)?[0-9]{8}$/,
    "Turkey": /^(\+90)?[0-9]{10}$/,
    "Turkmenistan": /^(\+993)?[0-9]{8}$/,
    "Tuvalu": /^(\+688)?[0-9]{5}$/,
    "Uganda": /^(\+256)?[0-9]{9}$/,
    "Ukraine": /^(\+380)?[0-9]{9}$/,
    "United Arab Emirates": /^(\+971)?[0-9]{8}$/,
    "United Kingdom": /^(\+44)?[0-9]{10,11}$/,
    "United States": /^(\+1)?[0-9]{10}$/,
    "Uruguay": /^(\+598)?[0-9]{8}$/,
    "Uzbekistan": /^(\+998)?[0-9]{9}$/,
    "Vanuatu": /^(\+678)?[0-9]{7}$/,
    "Vatican City": /^(\+379)?[0-9]{10}$/,
    "Venezuela": /^(\+58)?[0-9]{10}$/,
    "Vietnam": /^(\+84)?[0-9]{9}$/,
    "Yemen": /^(\+967)?[0-9]{9}$/,
    "Zambia": /^(\+260)?[0-9]{9}$/,
    "Zimbabwe": /^(\+263)?[0-9]{9}$/
};

function updateCountryCode() {
    const countrySelect = document.getElementById('country');
    const phoneInput = document.querySelector('input[name="phone"]');
    const selectedCountry = countrySelect.value;
    
    if (selectedCountry && countryCodes[selectedCountry]) {
        const countryCode = countryCodes[selectedCountry];
        let currentPhone = phoneInput.value;
        
        // Remove existing country code if present
        currentPhone = currentPhone.replace(/^\+\d+\s*/, '');
        
        // Set new country code
        phoneInput.value = countryCode + ' ' + currentPhone;
        phoneInput.placeholder = countryCode + ' 1234567890';
    }
}

function validatePhoneNumber(phone, country) {
    if (!phonePatterns[country]) {
        return true; // If no pattern exists, accept any format
    }
    
    // Remove country code for validation
    const cleanPhone = phone.replace(/^\+\d+\s*/, '');
    const fullPhone = phone.replace(/\s/g, '');
    
    return phonePatterns[country].test(fullPhone) || phonePatterns[country].test(cleanPhone);
}

// ===== Form Input Animations =====
document.addEventListener('DOMContentLoaded', function() {
    const formInputs = document.querySelectorAll('.form-control');
    
    formInputs.forEach(input => {
        // Add focus animation
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
        
        // Check if input has value on load
        if (input.value) {
            input.parentElement.classList.add('focused');
        }
    });
    
    // Add country change listener
    const countrySelect = document.getElementById('country');
    if (countrySelect) {
        countrySelect.addEventListener('change', updateCountryCode);
        // Initialize with Pakistan's country code
        updateCountryCode();
    }
    
    // Add phone input validation
    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            const countrySelect = document.getElementById('country');
            const selectedCountry = countrySelect.value;
            
            if (selectedCountry && !validatePhoneNumber(this.value, selectedCountry)) {
                this.style.borderColor = '#dc3545';
                this.title = 'Invalid phone number format for ' + selectedCountry;
            } else {
                this.style.borderColor = '';
                this.title = '';
            }
        });
    }
});

// Test function
function testScroll() {
    console.log('Test function called');
    const scrollToTop = document.getElementById('scrollToTop');
    console.log('Element found:', scrollToTop);
    
    if (scrollToTop) {
        scrollToTop.style.display = scrollToTop.style.display === 'none' ? 'flex' : 'none';
        console.log('Toggled display');
    }
}

// ===== Scroll to Top Functionality =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    
    const scrollToTop = document.getElementById('scrollToTop');
    console.log('Scroll to top element:', scrollToTop);
    
    if (!scrollToTop) {
        console.log('Scroll to top element not found');
        return;
    }
    
    // Show the icon immediately for testing
    scrollToTop.style.display = 'flex';
    scrollToTop.style.opacity = '1';
    scrollToTop.style.visibility = 'visible';
    
    // Show/hide scroll to top icon based on scroll position
    window.addEventListener('scroll', function() {
        console.log('Scroll position:', window.pageYOffset);
        if (window.pageYOffset > 300) {
            scrollToTop.classList.add('show');
        } else {
            scrollToTop.classList.remove('show');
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
    if (window.pageYOffset > 300) {
        scrollToTop.classList.add('show');
    }
});

// ===== Add focused input styles =====
const focusedStyle = document.createElement('style');
focusedStyle.textContent = `
    .form-control:focus {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 122, 0, 0.2);
    }
    
    .form-control.focused {
        border-color: var(--primary-orange);
    }
    
    .form-check:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
`;
document.head.appendChild(focusedStyle);
