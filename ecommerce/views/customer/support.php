<?php include ROOT_PATH . '/views/layouts/header.php'; ?>
<h1 class="text-center mb-4 text-blue"><i class="fas fa-headset"></i> Customer Support</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="text-blue">Contact Us</h5>
                <p class="text-light">Need help with your ROG gaming gear? Our support team is here to assist you 24/7.</p>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-dark border-blue mb-3">
                            <div class="card-body text-center">
                                <i class="fas fa-envelope fa-3x text-blue mb-3"></i>
                                <h6 class="text-blue">Email Support</h6>
                                <p class="text-light">akbar24trk@mahasiswa.pcr.ac.id</p>
                                <small class="text-muted">Response within 24 hours</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-dark border-blue mb-3">
                            <div class="card-body text-center">
                                <i class="fas fa-phone fa-3x text-blue mb-3"></i>
                                <h6 class="text-blue">Phone Support</h6>
                                <p class="text-light">+6282164481510</p>
                                <small class="text-muted">Mon-Fri 9AM-6PM PST</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-dark border-warning mb-3">
                            <div class="card-body text-center">
                                <i class="fas fa-comments fa-3x text-blue mb-3"></i>
                                <h6 class="text-blue">Live Chat</h6>
                                <p class="text-light">Available Now</p>
                                <button class="btn btn-warning btn-sm">Start Chat</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-dark border-blue mb-3">
                            <div class="card-body text-center">
                                <i class="fas fa-question-circle fa-3x text-blue mb-3"></i>
                                <h6 class="text-blue">FAQ</h6>
                                <p class="text-light">Find quick answers</p>
                                <a href="#faq" class="btn btn-outline-warning btn-sm">View FAQ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4" id="faq">
            <div class="card-body">
                <h5 class="text-blue">Frequently Asked Questions</h5>

                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item bg-dark border-warning">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-dark text-light border-blue" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I track my order?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-light">
                                You can track your order by logging into your account and visiting the Orders section. You'll find tracking information and delivery updates there.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-dark border-warning">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-dark text-blue border-blue collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What is your return policy?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-light">
                                We offer a 30-day return policy for all ROG products. Items must be in original condition with all accessories and packaging. Contact our support team to initiate a return.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-dark border-warning">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-dark text-blue border-blue collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I warranty my ROG products?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-light">
                                All ROG products come with a 3-year warranty. Register your product online within 30 days of purchase to activate warranty coverage. Visit our warranty portal for more details.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-dark border-warning">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-dark text-blue border-blue collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Do you offer technical support for software?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-light">
                                Yes, we provide comprehensive technical support for all ROG software including Armoury Crate, GameFirst VI, and Sonic Studio. Our technical team can help with installation, configuration, and troubleshooting.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="text-blue">Quick Support</h5>
                <form>
                    <div class="mb-3">
                        <label for="subject" class="form-label text-light">Subject</label>
                        <select class="form-select bg-dark text-light border-warning" id="subject">
                            <option selected>Choose a topic</option>
                            <option>Order Issues</option>
                            <option>Product Questions</option>
                            <option>Technical Support</option>
                            <option>Warranty Claims</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label text-light">Message</label>
                        <textarea class="form-control bg-dark text-light border-warning" id="message" rows="4" placeholder="Describe your issue..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Send Message</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="text-blue">Support Hours</h5>
                <div class="text-light">
                    <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM </p>
                    <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM </p>
                    <p><strong>Sunday:</strong> Closed</p>
                    <p><strong>Holidays:</strong> Limited support</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/views/layouts/footer.php'; ?>