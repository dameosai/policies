<?php
/**
 * Dameosai - Account Deletion Policy & Request Guide
 */
$page_title       = "Account Deletion";
$page_description = "Learn how to permanently delete your Dameosai account and associated personal data across connected workspaces.";
$page_keywords    = "Dameosai, account deletion, delete account, data removal, GDPR, privacy";
include 'assets/php/header.php';
?>

<!-- Banner -->
<section class="policy-hero" data-aos="fade-up">
    <div class="policy-hero-inner">
        <span class="policy-eyebrow">Data &amp; Privacy Rights</span>
        <h1 class="policy-title">Account Deletion Policy</h1>
        <p class="policy-updated">Last Updated: <?php echo date('F Y'); ?></p>
    </div>
</section>

<!-- Content Block -->
<section class="policy-section" data-aos="fade-up">
    <div class="policy-container">
        <div class="policy-card" data-aos="fade-up">
            <div class="policy-block">
                <h2>1. How to Delete Your Account</h2>
                <p>
                    You may permanently delete your <strong>Dameosai</strong> account at any time using either of the following methods:
                </p>
                <ul class="policy-list">
                    <li><strong>From Account Settings:</strong> Sign in to your Dameosai account, open <strong>Settings</strong>, navigate to account management, and confirm permanent account deletion.</li>
                    <li><strong>By Email Request:</strong> Send a deletion request from your registered email address to <a href="mailto:support@dameosai.com">support@dameosai.com</a> with the subject line <strong>Account Deletion Request</strong> and include your username or email.</li>
                </ul>
            </div>

            <div class="policy-block">
                <h2>2. What Data Is Deleted</h2>
                <p>Once your deletion request is verified and completed, the following data is permanently removed from our active systems:</p>
                <ul class="policy-list">
                    <li>Your user profile, username, email address, phone number, and uploaded avatar.</li>
                    <li>Active login sessions, JWT refresh/session records, and connected OAuth links.</li>
                    <li>Saved preferences, cart items, and wishlist entries.</li>
                </ul>
            </div>

            <div class="policy-block">
                <h2>3. Data Retained for Legal &amp; Security Reasons</h2>
                <p>
                    Certain limited records may be retained strictly as required by law, tax regulations, fraud prevention, or dispute resolution—such as completed financial invoices and anonymized security audit logs. Retained records are never used for marketing.
                </p>
            </div>

            <div class="policy-block">
                <h2>4. Processing Timeframe</h2>
                <p>
                    Self-service deletions are processed immediately. Email deletion requests are verified for security and completed within <strong>7 business days</strong>. Please note that account deletion is permanent and cannot be undone.
                </p>
            </div>

            <div class="policy-block">
                <h2>5. Contact Us</h2>
                <p>
                    If you have questions about deleting your account or data, contact us at <a href="mailto:support@dameosai.com">support@dameosai.com</a> or visit our <a href="<?php echo h(policies_base_url('privacy-policy')); ?>">Privacy Policy</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'assets/php/footer.php'; ?>
