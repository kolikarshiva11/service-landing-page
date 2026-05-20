<?php
/**
 * Template Name: Packers And Movers Landing Page
 *
 * @package WordPress
 * @subpackage Packers_And_Movers
 */

get_header(); ?>

<!-- Packers And Movers Landing Page -->
<div class="packers-movers-landing-page">
    
    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Professional Packers And Movers</h1>
            <p class="hero-subtitle">Safe, Reliable, and Affordable Relocation Services Across India</p>
            <a href="#contact" class="btn btn-primary hero-btn">Get Free Quote</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title fade-in">Our Services</h2>
            <p class="section-subtitle fade-in">We provide comprehensive packing and moving solutions for all your needs</p>
            
            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <h3 class="service-title">Household Shifting</h3>
                            <p class="service-description">Complete household relocation services with careful packing, loading, transportation, and unpacking of your belongings with utmost safety.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3 class="service-title">Office Relocation</h3>
                            <p class="service-description">Professional office moving services ensuring minimal downtime. We handle furniture, equipment, and documents with care and precision.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-car"></i>
                            </div>
                            <h3 class="service-title">Vehicle Transportation</h3>
                            <p class="service-description">Safe and secure car and bike transportation services using specialized carriers to ensure your vehicle reaches without any damage.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-box-open"></i>
                            </div>
                            <h3 class="service-title">Packing Services</h3>
                            <p class="service-description">Expert packing services using high-quality materials to ensure your valuables are protected during transit with multi-layer packaging.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service 5 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <h3 class="service-title">Warehousing</h3>
                            <p class="service-description">Secure warehousing facilities for short-term and long-term storage needs with climate control and 24/7 security monitoring.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Service 6 -->
                <div class="col-lg-4 col-md-6 fade-in">
                    <div class="card service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h3 class="service-title">International Moving</h3>
                            <p class="service-description">Complete international relocation services with customs clearance, documentation support, and door-to-door delivery worldwide.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title fade-in">Get A Free Quote</h2>
            <p class="section-subtitle fade-in">Fill out the form below and we'll get back to you within 24 hours</p>
            
            <div class="row justify-content-center">
                <div class="col-lg-8 fade-in">
                    <form class="contact-form" id="contactForm" method="post">
                        <?php wp_nonce_field('packers_movers_contact_form', 'pm_contact_nonce'); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="text" id="name" name="name" class="form-control" required>
                                    <label class="form-label" for="name">Full Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="tel" id="phone" name="phone" class="form-control" pattern="[0-9]{10}" required>
                                    <label class="form-label" for="phone">Phone Number</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <input type="email" id="email" name="email" class="form-control" required>
                                    <label class="form-label" for="email">Email Address</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-outline">
                                    <select id="service" name="service" class="form-control" required>
                                        <option value="">Select Service</option>
                                        <option value="household">Household Shifting</option>
                                        <option value="office">Office Relocation</option>
                                        <option value="vehicle">Vehicle Transportation</option>
                                        <option value="packing">Packing Services</option>
                                        <option value="warehousing">Warehousing</option>
                                        <option value="international">International Moving</option>
                                    </select>
                                    <label class="form-label" for="service">Service Required</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-outline">
                                    <textarea id="message" name="message" class="form-control" rows="4"></textarea>
                                    <label class="form-label" for="message">Additional Details (Optional)</label>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" name="submit_contact" class="btn btn-primary submit-btn">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Request
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <?php
                    // Handle form submission
                    if (isset($_POST['submit_contact']) && isset($_POST['pm_contact_nonce']) && wp_verify_nonce($_POST['pm_contact_nonce'], 'packers_movers_contact_form')) {
                        $name = sanitize_text_field($_POST['name']);
                        $phone = sanitize_text_field($_POST['phone']);
                        $email = sanitize_email($_POST['email']);
                        $service = sanitize_text_field($_POST['service']);
                        $message = sanitize_textarea_field($_POST['message']);
                        
                        // Send email notification
                        $to = get_option('admin_email');
                        $subject = 'New Contact Request - Packers And Movers';
                        $body = "Name: $name\n";
                        $body .= "Phone: $phone\n";
                        $body .= "Email: $email\n";
                        $body .= "Service: $service\n";
                        $body .= "Message: $message\n";
                        
                        $headers = array('Content-Type: text/plain; charset=UTF-8');
                        
                        if (wp_mail($to, $subject, $body, $headers)) {
                            echo '<div class="alert alert-success mt-3">Thank you! Your request has been submitted successfully. We will contact you within 24 hours.</div>';
                        } else {
                            echo '<div class="alert alert-danger mt-3">There was an error submitting your request. Please try again.</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">About Us</h5>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.8;">
                        We are a leading packers and movers company with over 10 years of experience in providing safe, reliable, and affordable relocation services across India.
                    </p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <a href="#home" class="footer-link">Home</a>
                    <a href="#services" class="footer-link">Services</a>
                    <a href="#contact" class="footer-link">Contact</a>
                    <a href="<?php echo home_url(); ?>" class="footer-link">About Us</a>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Our Services</h5>
                    <a href="#services" class="footer-link">Household Shifting</a>
                    <a href="#services" class="footer-link">Office Relocation</a>
                    <a href="#services" class="footer-link">Vehicle Transportation</a>
                    <a href="#services" class="footer-link">Warehousing</a>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Contact Info</h5>
                    <p style="color: rgba(255,255,255,0.8); margin-bottom: 0.8rem;">
                        <i class="fas fa-map-marker-alt me-2" style="color: var(--primary-color);"></i>
                        123 Moving Street, City, India
                    </p>
                    <p style="color: rgba(255,255,255,0.8); margin-bottom: 0.8rem;">
                        <i class="fas fa-phone me-2" style="color: var(--primary-color);"></i>
                        +91 98765 43210
                    </p>
                    <p style="color: rgba(255,255,255,0.8);">
                        <i class="fas fa-envelope me-2" style="color: var(--primary-color);"></i>
                        info@packersandmovers.com
                    </p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Packers And Movers. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
</div>

<?php get_footer(); ?>
