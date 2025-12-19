@extends('layouts.app')

@section('title', 'Privacy & Cookie Policy')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h1 class="mb-4" style="color: #a34b56;">Privacy & Cookie Policy</h1>
            <p class="text-muted">Last Updated: {{ date('F d, Y') }}</p>
            
            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">1. Introduction</h2>
                <p>At Pinky, we are committed to protecting your privacy and ensuring the security of your personal information. This Privacy & Cookie Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and use our services.</p>
                <p>By using our website, you consent to the collection and use of information in accordance with this policy.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">2. Information We Collect</h2>
                <h4 class="mt-4" style="color: #a34b56;">Personal Information:</h4>
                <ul>
                    <li>Name and contact information (email address, phone number, mailing address)</li>
                    <li>Payment information (credit card details, billing address)</li>
                    <li>Account credentials (username, password)</li>
                    <li>Order history and purchase preferences</li>
                    <li>Customer service communications</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Automatically Collected Information:</h4>
                <ul>
                    <li>IP address and browser type</li>
                    <li>Device information and operating system</li>
                    <li>Website usage data and browsing patterns</li>
                    <li>Cookies and similar tracking technologies</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">3. How We Use Your Information</h2>
                <p>We use the information we collect for the following purposes:</p>
                <ul>
                    <li>To process and fulfill your orders</li>
                    <li>To communicate with you about your orders and account</li>
                    <li>To send you marketing communications (with your consent)</li>
                    <li>To improve our website and services</li>
                    <li>To prevent fraud and ensure security</li>
                    <li>To comply with legal obligations</li>
                    <li>To personalize your shopping experience</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">4. Information Sharing and Disclosure</h2>
                <p>We do not sell your personal information. We may share your information in the following circumstances:</p>
                <ul>
                    <li><strong>Service Providers:</strong> With third-party service providers who assist us in operating our website and conducting business</li>
                    <li><strong>Payment Processors:</strong> With payment processors to handle transactions</li>
                    <li><strong>Shipping Partners:</strong> With shipping companies to deliver your orders</li>
                    <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                    <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">5. Cookies and Tracking Technologies</h2>
                <h4 class="mt-4" style="color: #a34b56;">What Are Cookies?</h4>
                <p>Cookies are small text files that are placed on your device when you visit our website. They help us provide you with a better experience and allow certain features to function properly.</p>
                <h4 class="mt-4" style="color: #a34b56;">Types of Cookies We Use:</h4>
                <ul>
                    <li><strong>Essential Cookies:</strong> Required for the website to function properly (e.g., shopping cart, login)</li>
                    <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our website</li>
                    <li><strong>Marketing Cookies:</strong> Used to deliver relevant advertisements and track campaign effectiveness</li>
                    <li><strong>Preference Cookies:</strong> Remember your preferences and settings</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Managing Cookies:</h4>
                <p>You can control and manage cookies through your browser settings. However, disabling certain cookies may affect the functionality of our website.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">6. Data Security</h2>
                <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. These measures include:</p>
                <ul>
                    <li>SSL encryption for data transmission</li>
                    <li>Secure servers and databases</li>
                    <li>Regular security assessments</li>
                    <li>Access controls and authentication</li>
                </ul>
                <p>However, no method of transmission over the Internet is 100% secure, and we cannot guarantee absolute security.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">7. Your Rights</h2>
                <p>You have the following rights regarding your personal information:</p>
                <ul>
                    <li><strong>Access:</strong> Request access to your personal information</li>
                    <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                    <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                    <li><strong>Objection:</strong> Object to processing of your information</li>
                    <li><strong>Portability:</strong> Request transfer of your information</li>
                    <li><strong>Withdrawal:</strong> Withdraw consent for marketing communications</li>
                </ul>
                <p>To exercise these rights, please contact us at <a href="mailto:privacy@pinky.com" style="color: #a34b56;">privacy@pinky.com</a>.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">8. Data Retention</h2>
                <p>We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law. When we no longer need your information, we will securely delete or anonymize it.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">9. Children's Privacy</h2>
                <p>Our website is not intended for children under the age of 18. We do not knowingly collect personal information from children. If you believe we have collected information from a child, please contact us immediately.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">10. Third-Party Links</h2>
                <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices of these external sites. We encourage you to review their privacy policies before providing any personal information.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">11. Changes to This Policy</h2>
                <p>We may update this Privacy & Cookie Policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last Updated" date. We encourage you to review this policy periodically.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">12. Contact Us</h2>
                <p>If you have any questions or concerns about this Privacy & Cookie Policy or our data practices, please contact us:</p>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:privacy@pinky.com" style="color: #a34b56;">privacy@pinky.com</a></li>
                    <li><strong>Address:</strong> Pinky Fashion Store, 123 Fashion Street, Colombo 05, Sri Lanka</li>
                    <li><strong>Phone:</strong> +94 11 234 5678</li>
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
