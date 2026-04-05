<?php include 'includes/header.php'; ?>

    <!-- Contact Content -->
    <section class="section" style="padding-top: 10rem;">
        <div class="container">
            <div class="grid-3" style="grid-template-columns: 1fr 1fr;">
                <div class="contact-info animate-up">
                    <h1 class="hero-title" style="font-size: 3rem; margin-bottom: 1rem;">Let's <span class="text-gradient">Connect</span></h1>
                    <p style="color: var(--text-secondary); margin-bottom: 2rem; max-width: 400px;">
                        Have questions about the platform? Need help setting up your company profile? Our support team is here to assist you.
                    </p>
                    
                    <div class="glass-card" style="margin-bottom: 1rem; padding: 1.5rem;">
                        <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">Email Us</h4>
                        <p style="color: var(--accent-blue);">support@internconnect.saas</p>
                    </div>
                    <div class="glass-card" style="padding: 1.5rem;">
                        <h4 style="color: var(--text-primary); margin-bottom: 0.5rem;">Office</h4>
                        <p style="color: var(--text-secondary);">123 Innovation Drive<br>Tech Hub City, 90210</p>
                    </div>
                </div>

                <div class="contact-form glass-card animate-up delay-1">
                    <h3 style="margin-bottom: 2rem; font-size: 1.5rem;">Send us a message</h3>
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" placeholder="John Doe">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" placeholder="john@example.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <select class="form-control" style="appearance: none;">
                                <option value="general">General Inquiry</option>
                                <option value="support">Technical Support</option>
                                <option value="sales">Partnership/Sales</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
