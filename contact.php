<?php require_once './assets/php/Header.php' ?>
<main>
    <!-- Loading modal -->
    <div class="modal" id="loading-modal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-0">
                <div class="modal-body text-center">
                    <h2 class="text-warning mt-2 mb-3">Sending Message</h2>
                    <div class="spinner-border text-warning mb-2" style="width:80px;height:80px;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Sending message to Ravago, please wait...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered rounded-0">
            <div class="modal-content rounded-0" style="border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                <div class="modal-header rounded-0" style="background-color: #fecb00; border-bottom: none; padding: 1.5rem 1.5rem 0.75rem;">
                    <h5 class="modal-title" id="confirmationModalLabel" style="font-weight: 700; color: #333;">
                        <i class="bi bi-exclamation-circle me-2"></i>Confirm Information
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="color: #333;"></button>
                </div>
                <div class="modal-body rounded-0" style="padding: 1.75rem 1.5rem; line-height: 1.6;">
                    <p class="text-secondary mb-0" style="font-size: 0.9rem;">
                        <i class="bi bi-info-circle me-2" style="color: #fecb00;"></i>
                        By clicking "Confirm", you confirm that you have read, understood, and agree to our
                        <a href="#" data-bs-toggle="modal" data-bs-target="#privacy-notice-modal" style="color: #333; text-decoration: none; border-bottom: 1px solid #fecb00;">
                            <i class="bi bi-shield-lock me-1" style="font-size: 0.8rem;"></i>Privacy Notice
                        </a>.
                        You will be sending your information to us for processing and follow-up.
                    </p>
                </div>
                <div class="modal-footer rounded-0" style="border-top: none; padding: 0.75rem 1.5rem 1.5rem;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 4px; padding: 0.4rem 1.25rem; font-size: 0.9rem;">
                        <i class="bi bi-x-lg me-1"></i>Cancel
                    </button>
                    <button type="button" class="btn" id="confirm-submit" style="background-color: #fecb00; color: #333; border-radius: 4px; padding: 0.4rem 1.5rem; font-weight: 500; font-size: 0.9rem; box-shadow: 0 2px 5px rgba(254, 203, 0, 0.3);">
                        <i class="bi bi-check-lg me-1"></i>Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="privacy-notice-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg modal-dialog-scrollable rounded-0">
            <div class="modal-content border-0 shadow rounded-0" style="border-radius: 12px; overflow: hidden;">
                <!-- Modal Header with Custom Background Color -->
                <div class="modal-header border-0 rounded-0" style="background-color: #fecb00; color: #2e3135; padding: 1.5rem;">
                    <h5 class="modal-title d-flex align-items-center fw-bold">
                        <i class="bi bi-shield-lock me-2"></i>
                        Privacy Notice
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#confirmationModal" aria-label="Close" style="color: #2e3135;"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4 rounded-0">
                    <!-- <p class="text-muted mb-4 pb-3" style="border-bottom: 1px solid #eee;">
                        <strong>Last Updated:</strong> March 26, 2025
                    </p> -->

                    <p>This Privacy Notice describes how we collect, use, and protect the personal information you provide to us through our website.</p>

                    <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-clipboard-data me-2" style="color: #fecb00;"></i>
                        1. Information We Collect
                    </h5>
                    <p>We only collect the following personal information when you contact us through our contact form:</p>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Name:</strong> To personalize our communication with you.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Email Address:</strong> To respond to your inquiries.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Email Subject:</strong> To personalize our communication with you.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Message:</strong> To personalize our communication with you.</p>
                        </li>
                    </ul>

                    <div class="alert border-start border-5 mb-4" style="border-color: #fecb00 !important; background-color: rgba(254, 203, 0, 0.1); color: #2e3135;">
                        <p class="mb-0"><strong>We do not use cookies or any other tracking technologies to collect information about your browsing activity on our website.</strong></p>
                    </div>

                    <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-chat-square-text me-2" style="color: #fecb00;"></i>
                        2. How We Use Your Information
                    </h5>
                    <p>We use the personal information you provide solely for the purpose of:</p>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Responding to your inquiries and requests.</strong></p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Communicating with you regarding your message.</strong></p>
                        </li>
                    </ul>
                    <p>We will not use your personal information for any other purpose, such as marketing or sharing it with third parties, unless required by law.</p>

                    <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-clock-history me-2" style="color: #fecb00;"></i>
                        3. Data Retention
                    </h5>
                    <p>We will retain your personal information for as long as necessary to fulfill the purpose for which it was collected, which is typically to address your inquiry. Once your inquiry has been resolved, we may securely delete or anonymize your information.</p>

                    <!-- <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-person-badge me-2" style="color: #fecb00;"></i>
                        4. Your Rights
                    </h5>
                    <p>Depending on your location and applicable data protection laws, you may have certain rights regarding your personal information, such as the right to:</p>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Access:</strong> Request a copy of the personal information we hold about you.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Correction:</strong> Request that we correct any inaccurate or incomplete personal information.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Deletion:</strong> Request that we delete your personal information.</p>
                        </li>
                        <li class="list-group-item bg-transparent px-3 py-2">
                            <p class="mb-0"><strong style="color: #2e3135;">Objection:</strong> Object to the processing of your personal information.</p>
                        </li>
                    </ul>
                    <p>To exercise any of these rights, please contact us using the information provided below.</p> -->

                    <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-envelope me-2" style="color: #fecb00;"></i>
                        4. Contact Us
                    </h5>
                    <p class="d-inline-block d-lg-none">
                        If you have any questions or concerns about this Privacy Notice or our data practices, please contact us at
                        <a href="mailto:sales@ravago.com.ph">sales@ravago.com.ph.</a>
                    </p>
                    <p class="d-none d-lg-inline-block">
                        If you have any questions or concerns about this Privacy Notice or our data practices, please contact us at
                        <a href="https://mail.google.com/mail/u/0/?fs=1&to=sales@ravago.com.ph.ph&tf=cm" target="_blank">sales@ravago.com.ph.</a>
                    </p>

                    <h5 class="mt-4 d-flex align-items-center" style="color: #2e3135;">
                        <i class="bi bi-arrow-repeat me-2" style="color: #fecb00;"></i>
                        5. Updates to this Privacy Notice
                    </h5>
                    <p>We may update this Privacy Notice from time to time. Any changes will be posted on this page with an updated "Last Updated" date. We encourage you to review this Privacy Notice periodically.</p>
                </div>

                <!-- Optional Footer -->
                <div class="modal-footer bg-light border-0">
                    <!-- <button type="button" class="btn" style="background-color: #2e3135; color: white;">Close</button> -->
                    <button type="button" class="btn" style="background-color:#fecb00;color:#2e3135;font-weight:500;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#confirmationModal">I Understand</button>
                </div>
            </div>
        </div>
    </div>

    <!-- {/* Section */} -->
    <section id="contact" class="border-bottom border-3 border-warning">
        <div class="position-fixed w-100" style="z-index:-2">
            <div class="next-img object-fit-cover" class="aspect-ratio:1.33/1">
                <img src="assets/img/clay-banks-VK-podfv2DU-unsplash.jpg" alt="in port" class="object-fit-cover vh-100">
            </div>
        </div>
        <div class="hero-overlay bg-black opacity-50 position-fixed object-fit-cover w-100 h-100" style="z-index:-1;top:0px;inset-inline-start:0px;"></div>
        <div>
            <h1
                class="oswald-bold w-100 text-center mx-auto text-white contact-us-heading"
                style="max-width:865px;"
                data-aos="fade-up"
                data-aos-duration="800"
                data-aos-once="true">
                Contact Us
            </h1>
            <div class="contact-section mx-auto">
                <div
                    class=" h-100 d-flex flex-column company-details"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true">
                    <div class="address-info d-flex" style="gap:1.75rem">
                        <div class="icon">
                            <i class="bx bx-map fs-4 bg-white rounded-circle p-2 text-dark"></i>
                        </div>
                        <div class="info-text space-y-3">
                            <p class="info-text-title mb-2 oswald-bold" style="color:#fecb00;font-size:1.5rem;line-height:2rem;">
                                Addresses
                            </p>
                            <p class="text-white mb-2">
                                <span class="fw-bolder">HEAD OFFICE</span> - 88 C3
                                Road, Kaunlaran Village, Caloocan City, Metro Manila 1409,
                                Philippines
                            </p>
                            <p class=" text-white">
                                <span class="fw-bolder">CEBU OFFICE</span> - F.
                                Zuellig Ave., North Reclamation Area, Subangdaku, Mandaue
                                City, Cebu
                            </p>
                        </div>
                    </div>
                    <div class="phone-info d-flex" style="gap:1.75rem">
                        <div class="icon">
                            <i class='bx bx-mobile fs-4 bg-white rounded-circle p-2 text-dark'></i>
                        </div>
                        <div class="info-text">
                            <p class="info-text-title mb-2 oswald-bold" style="color:#fecb00;font-size:1.5rem;line-height:2rem;">
                                Phones
                            </p>
                            <p class="text-white">+63 (939) 9372712</p>
                            <p class=" text-white">+63 (947) 9961204</p>
                            <p class="text-white">+63 (947) 9961205</p>
                            <p class=" text-white">+63 (917) 8695034</p>
                            <p class=" text-white">+63 (917) 5372140</p>
                        </div>
                    </div>
                    <div class="trunkline-info d-flex" style="gap:1.75rem">
                        <div class="icon">
                            <i class='bx bx-phone fs-4 bg-white rounded-circle p-2 text-dark'></i>
                        </div>
                        <div class="info-text">
                            <p class="info-text-title mb-2 oswald-bold" style="color:#fecb00;font-size:1.5rem;line-height:2rem;">
                                Trunkline
                            </p>
                            <p class=" text-white">+632 8981 6200</p>
                        </div>
                    </div>
                    <div class="email-info d-flex" style="gap:1.75rem">
                        <div class="icon">
                            <i class='bx bx-envelope fs-4 bg-white rounded-circle p-2 text-dark'></i>
                        </div>
                        <div class="info-text space-y-3">
                            <p class="info-text-title mb-2 oswald-bold" style="color:#fecb00;font-size:1.5rem;line-height:2rem;">
                                Email
                            </p>
                            <p class="text-white">sales@ravago.com.ph</p>
                        </div>
                    </div>
                </div>

                <div
                    class="w-100"
                    style="background-color: rgba(255, 255, 255, 1);"
                    data-aos="fade-up"
                    data-aos-duration="800"
                    data-aos-once="true"
                    data-aos-delay="100">
                    <div class="contact-form-wrapper">
                        <!-- <form id="email-form" class="custom-form">
                            <h2 class="custom-heading">Send us a message</h2>

                            <div class="form-group">
                                <label for="name" class="form-label m-0">Name</label>
                                <div class="form-input">
                                    <input type="text" id="name" name="name" class="input-field" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label m-0">Email address</label>
                                <div class="form-input">
                                    <input type="email" id="email" name="email" class="input-field" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label m-0">Contact number</label>
                                <div class="form-input">
                                    <input type="text" id="phone" name="phone" class="input-field" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="flex-container">
                                    <label for="message" class="form-label m-0">Message</label>
                                </div>
                                <div class="form-input">
                                    <textarea name="message" id="message" class="textarea-field" required></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="recaptcha_token" id="recaptcha_token" />

                            <div class="submit-button-container">
                                <button class="submit-button" style="background-color:#fecb00;color:#2e3135" type="submit" id="email-form-btn">
                                    Send
                                </button>
                            </div>
                        </form> -->
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="d-flex flex-column align-items-center justify-content-center gap-4">
                                <i class="bx bxs-message-rounded-dots mt-md-4 mt-1" style="font-size:160px;color:#fecb00;"></i>
                                <p class="info-text-title oswald-bold " style="color:#2e3135;font-size:2rem;">
                                    Get in touch
                                </p>
                                <p class="text-secondary">
                                    Have a question or need more information about our services? Our team is here to help—reach out anytime.
                                </p>
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to=sales@ravago.com.ph" target="_blank" class="submit-button py-2 mt-2 text-decoration-none" style="background-color:#fecb00;color:#2e3135;font-size:16px;" type="submit" id="email-form-btn">
                                    Email Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- {/* Section */} -->

    <section class="map w-100" style="height:80vh;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3860.198835190338!2d120.9602095748736!3d14.644651685846949!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b5c8e9d153a3%3A0x847934ae46ccfdc4!2sRavago%20Equipment%20Rentals%2C%20Inc.!5e0!3m2!1sen!2sph!4v1735181420872!5m2!1sen!2sph"
            style="border:0;width:100%;height:100%;"
            allowFullScreen
            loading=" lazy"
            referrerPolicy="no-referrer-when-downgrade"></iframe>
    </section>
</main>
<?php require_once './assets/php/Footer.php' ?>