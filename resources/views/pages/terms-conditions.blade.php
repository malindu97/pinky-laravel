@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <h1 class="mb-4" style="color: #a34b56;">Terms & Conditions</h1>
            <p class="text-muted">Last Updated: {{ date('F d, Y') }}</p>
            
            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">1. Acceptance of Terms</h2>
                <p>By accessing and using the Pinky website, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms & Conditions, please do not use our website or services.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">2. Use of Website</h2>
                <h4 class="mt-4" style="color: #a34b56;">Eligibility:</h4>
                <p>You must be at least 18 years old to use this website and make purchases. By using this website, you represent and warrant that you are at least 18 years of age.</p>
                <h4 class="mt-4" style="color: #a34b56;">Account Responsibility:</h4>
                <ul>
                    <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                    <li>You are responsible for all activities that occur under your account</li>
                    <li>You must notify us immediately of any unauthorized use of your account</li>
                    <li>You must provide accurate and complete information when creating an account</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">3. Products and Pricing</h2>
                <h4 class="mt-4" style="color: #a34b56;">Product Information:</h4>
                <ul>
                    <li>We strive to provide accurate product descriptions and images</li>
                    <li>Product colors may vary due to monitor settings</li>
                    <li>We reserve the right to correct any errors in pricing or product information</li>
                    <li>Product availability is subject to change without notice</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Pricing:</h4>
                <ul>
                    <li>All prices are displayed in the local currency</li>
                    <li>Prices are subject to change without notice</li>
                    <li>Prices include applicable taxes unless otherwise stated</li>
                    <li>We reserve the right to refuse or cancel orders at any time</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">4. Orders and Payment</h2>
                <h4 class="mt-4" style="color: #a34b56;">Order Process:</h4>
                <ul>
                    <li>Placing an order constitutes an offer to purchase</li>
                    <li>We reserve the right to accept or reject any order</li>
                    <li>Order confirmation does not guarantee product availability</li>
                    <li>We may cancel orders due to pricing errors or product unavailability</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Payment:</h4>
                <ul>
                    <li>Payment must be made at the time of order placement</li>
                    <li>We accept various payment methods as listed on our website</li>
                    <li>All payments are processed securely through encrypted payment gateways</li>
                    <li>You authorize us to charge your payment method for the total amount of your order</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">5. Shipping and Delivery</h2>
                <ul>
                    <li>Shipping costs and delivery times are provided at checkout</li>
                    <li>Delivery times are estimates and not guaranteed</li>
                    <li>We are not responsible for delays caused by shipping carriers</li>
                    <li>Risk of loss passes to you upon delivery</li>
                    <li>You are responsible for providing accurate shipping addresses</li>
                    <li>We are not liable for packages lost due to incorrect addresses</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">6. Returns and Refunds</h2>
                <h4 class="mt-4" style="color: #a34b56;">Return Policy:</h4>
                <ul>
                    <li>Items must be returned within 30 days of delivery</li>
                    <li>Items must be unworn, unwashed, and in original condition with tags attached</li>
                    <li>Sale items and clearance items are final sale</li>
                    <li>Return shipping costs are the customer's responsibility unless the item is defective</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Refunds:</h4>
                <ul>
                    <li>Refunds are processed within 5-10 business days after we receive returned items</li>
                    <li>Refunds are issued to the original payment method</li>
                    <li>Shipping charges are non-refundable unless the return is due to our error</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">7. Intellectual Property</h2>
                <p>All content on this website, including text, graphics, logos, images, and software, is the property of Pinky or its content suppliers and is protected by copyright and trademark laws. You may not:</p>
                <ul>
                    <li>Reproduce, distribute, or modify any content without permission</li>
                    <li>Use our trademarks or logos without authorization</li>
                    <li>Copy or download content for commercial use</li>
                    <li>Remove any copyright or proprietary notices</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">8. Prohibited Uses</h2>
                <p>You agree not to use the website:</p>
                <ul>
                    <li>For any unlawful purpose or to solicit others to perform unlawful acts</li>
                    <li>To violate any international, federal, provincial, or state regulations, rules, or laws</li>
                    <li>To infringe upon or violate our intellectual property rights or the rights of others</li>
                    <li>To harass, abuse, insult, harm, defame, slander, disparage, or discriminate</li>
                    <li>To submit false or misleading information</li>
                    <li>To upload or transmit viruses or any other type of malicious code</li>
                    <li>To collect or track personal information of others</li>
                    <li>To spam, phish, pharm, pretext, spider, crawl, or scrape</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">9. Limitation of Liability</h2>
                <p>To the fullest extent permitted by law, Pinky shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly, or any loss of data, use, goodwill, or other intangible losses resulting from:</p>
                <ul>
                    <li>Your use or inability to use the website</li>
                    <li>Any unauthorized access to or use of our servers</li>
                    <li>Any interruption or cessation of transmission to or from the website</li>
                    <li>Any bugs, viruses, trojan horses, or similar items transmitted through the website</li>
                    <li>Any errors or omissions in any content</li>
                </ul>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">10. Indemnification</h2>
                <p>You agree to defend, indemnify, and hold harmless Pinky and its officers, directors, employees, and agents from and against any claims, liabilities, damages, losses, and expenses, including reasonable attorney's fees, arising out of or in any way connected with your use of the website or violation of these Terms & Conditions.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">11. Dispute Resolution</h2>
                <p>Any disputes arising out of or relating to these Terms & Conditions or your use of the website shall be resolved through binding arbitration in accordance with the rules of the applicable arbitration association. You waive any right to a jury trial or to participate in a class action lawsuit.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">12. Governing Law</h2>
                <p>These Terms & Conditions shall be governed by and construed in accordance with the laws of Sri Lanka, without regard to its conflict of law provisions. Any legal action or proceeding arising under these Terms & Conditions will be brought exclusively in the courts of Sri Lanka.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">13. Changes to Terms</h2>
                <p>We reserve the right to modify these Terms & Conditions at any time. We will notify users of any material changes by posting the new Terms & Conditions on this page and updating the "Last Updated" date. Your continued use of the website after such changes constitutes acceptance of the new Terms & Conditions.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">14. Severability</h2>
                <p>If any provision of these Terms & Conditions is found to be unenforceable or invalid, that provision shall be limited or eliminated to the minimum extent necessary, and the remaining provisions shall remain in full force and effect.</p>
            </section>

            <section class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">15. Contact Information</h2>
                <p>If you have any questions about these Terms & Conditions, please contact us:</p>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:legal@pinky.com" style="color: #a34b56;">legal@pinky.com</a></li>
                    <li><strong>Address:</strong> Pinky Fashion Store, 123 Fashion Street, Colombo 05, Sri Lanka</li>
                    <li><strong>Phone:</strong> +94 11 234 5678</li>
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
