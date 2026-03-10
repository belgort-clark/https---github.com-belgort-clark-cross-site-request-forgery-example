<?php
// Include configuration and session management
require_once 'includes/config.php';

// Include header
include 'includes/header.php';
?>

<!-- Main Content -->
<main class="container my-5">

    <!-- Information Accordion -->
    <div class="accordion mb-4" id="csrfAccordion">
        <div class="accordion-item shadow-sm">
            <h2 class="accordion-header" id="headingCSRF">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCSRF" aria-expanded="false" aria-controls="collapseCSRF">
                    What is CSRF? (Simple Explanation)
                </button>
            </h2>
            <div id="collapseCSRF" class="accordion-collapse collapse" data-bs-parent="#csrfAccordion">
                <div class="accordion-body">
                    <p class="lead"><strong>Think of it like this:</strong> Imagine you're logged into your bank's website. While you're still logged in, you click a link in an email and visit a bad guy's website. That website secretly submits a form to your bank saying "transfer $1000 to the bad guy!" Your browser sends your login cookies automatically, so the bank thinks it's really you making the request.</p>

                    <h3 class="h4 mt-4 mb-3">The Attack (Without CSRF Protection):</h3>
                    <ol class="fs-5">
                        <li class="mb-2">You log into a website (like your bank or email)</li>
                        <li class="mb-2">A hacker tricks you into visiting their website</li>
                        <li class="mb-2">Their website secretly submits forms to the site where you're logged in</li>
                        <li class="mb-2">The site accepts it because you're logged in - even though YOU didn't submit the form!</li>
                    </ol>

                    <h3 class="h4 mt-4 mb-3">The Solution (CSRF Tokens):</h3>
                    <p class="fs-5">A CSRF token is like a <strong>secret password for each form</strong>. When you load this page, the server gives you a unique token. When you submit the form, you send that token back. The hacker's website can't see or steal this token, so they can't fake your form submission.</p>

                    <div class="alert alert-info mt-4" role="alert">
                        <strong>Bottom line:</strong> CSRF tokens make sure the form was actually submitted from the real website, not from a hacker's fake website.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
            <strong>The following fields are required:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $error) { ?>
                    <li><?= $error; ?></li>
                <?php } ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <!-- Success Message -->
    <?php if (!empty($message) && is_array($message)) { ?>
        <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
            <strong>Form submitted successfully!</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($message as $item) { ?>
                    <li><?= $item; ?></li>
                <?php } ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <!-- Contact Form Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>">

                <h2 class="card-title mb-4">Contact Information</h2>

                <!-- Full Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Full Name:</label>
                    <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="John Doe" value="<?= htmlspecialchars($name); ?>">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address:</label>
                    <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="john@example.com" value="<?= htmlspecialchars($email); ?>">
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone Number:</label>
                    <input type="tel" class="form-control form-control-lg" id="phone" name="phone" placeholder="(555) 123-4567" value="<?= htmlspecialchars($phone); ?>">
                </div>

                <!-- Subject -->
                <div class="mb-3">
                    <label for="subject" class="form-label fw-semibold">Subject:</label>
                    <select class="form-select form-select-lg" id="subject" name="subject">
                        <option value="">Select a subject...</option>
                        <option value="general" <?= $subject === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                        <option value="support" <?= $subject === 'support' ? 'selected' : ''; ?>>Technical Support</option>
                        <option value="feedback" <?= $subject === 'feedback' ? 'selected' : ''; ?>>Feedback</option>
                        <option value="other" <?= $subject === 'other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <!-- Message -->
                <div class="mb-4">
                    <label for="message" class="form-label fw-semibold">Message:</label>
                    <textarea class="form-control form-control-lg" id="message" name="message" rows="5" placeholder="Type your message here..."><?= htmlspecialchars($userMessage); ?></textarea>
                </div>

                <!-- Subscribe to Newsletter -->
                <fieldset class="mb-4">
                    <legend class="form-label fw-semibold">Would you like to subscribe to our newsletter?</legend>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="newsletter" id="newsletterYes" value="yes" <?= $newsletter === 'yes' ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="newsletterYes">
                            Yes, keep me updated!
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="newsletter" id="newsletterNo" value="no" <?= ($newsletter === 'no' || $newsletter === '') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="newsletterNo">
                            No, thank you
                        </label>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="clearRadioButtons()">
                        Clear Selection
                    </button>
                </fieldset>

                <!-- CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                <!-- Submit Button -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Submit Form</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php
// Include footer
include 'includes/footer.php';
?>