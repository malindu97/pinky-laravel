@extends('layouts.app')

@section('title', 'Customer Care')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title" style="color: #a34b56;">Quick Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="#contact-us" class="text-decoration-none" style="color: #a34b56;">Contact Us</a></li>
                        <li><a href="#payment-tax" class="text-decoration-none" style="color: #a34b56;">Payment & Tax</a></li>
                        <li><a href="#bonus-point" class="text-decoration-none" style="color: #a34b56;">Bonus Point</a></li>
                        <li><a href="#recalls" class="text-decoration-none" style="color: #a34b56;">Recalls</a></li>
                        <li><a href="#coupon" class="text-decoration-none" style="color: #a34b56;">Coupon</a></li>
                        <li><a href="#faq" class="text-decoration-none" style="color: #a34b56;">FAQ</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <h1 class="mb-4" style="color: #a34b56;">Customer Care</h1>
            
            <section id="contact-us" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Contact Us</h2>
                <p>We're here to help! Our customer care team is available to assist you with any questions or concerns.</p>
                <h4 class="mt-4" style="color: #a34b56;">Contact Methods:</h4>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:support@pinky.com" style="color: #a34b56;">support@pinky.com</a></li>
                    <li><strong>Phone:</strong> +94 11 234 5678 (Monday-Friday, 9 AM - 6 PM)</li>
                    <li><strong>Live Chat:</strong> Available on our website (Monday-Friday, 9 AM - 6 PM)</li>
                    <li><strong>Address:</strong> Pinky Fashion Store, 123 Fashion Street, Colombo 05, Sri Lanka</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Response Times:</h4>
                <ul>
                    <li>Email: Within 24 hours</li>
                    <li>Phone: Immediate during business hours</li>
                    <li>Live Chat: Immediate during business hours</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Contact Form:</h4>
                <p>You can also reach us through the contact form in your account dashboard. Simply log in and navigate to "Contact Support" to submit your inquiry.</p>
            </section>

            <section id="payment-tax" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Payment & Tax</h2>
                <h4 class="mt-4" style="color: #a34b56;">Accepted Payment Methods:</h4>
                <ul>
                    <li>Credit Cards (Visa, Mastercard, American Express)</li>
                    <li>Debit Cards</li>
                    <li>PayPal</li>
                    <li>Bank Transfer</li>
                    <li>Cash on Delivery (Available for select locations)</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Payment Security:</h4>
                <p>All payments are processed through secure, encrypted payment gateways. We never store your complete credit card information on our servers. Your payment details are handled by trusted third-party payment processors.</p>
                <h4 class="mt-4" style="color: #a34b56;">Tax Information:</h4>
                <ul>
                    <li>All prices displayed on our website are inclusive of applicable taxes</li>
                    <li>Tax rates may vary based on your shipping location</li>
                    <li>Tax will be calculated and displayed at checkout before payment</li>
                    <li>International orders may be subject to customs duties and taxes, which are the responsibility of the customer</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Payment Issues:</h4>
                <p>If you experience any payment issues, please contact our customer service team immediately. Common issues include:</p>
                <ul>
                    <li>Payment declined by bank</li>
                    <li>Duplicate charges</li>
                    <li>Refund not received</li>
                    <li>Payment method not accepted</li>
                </ul>
            </section>

            <section id="bonus-point" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Bonus Point Program</h2>
                <p>Earn points with every purchase and redeem them for discounts on future orders!</p>
                <h4 class="mt-4" style="color: #a34b56;">How It Works:</h4>
                <ul>
                    <li>Earn 1 point for every Rs. 100 spent</li>
                    <li>Points are automatically added to your account after order completion</li>
                    <li>Redeem 100 points for Rs. 50 discount</li>
                    <li>Points never expire as long as your account is active</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Bonus Opportunities:</h4>
                <ul>
                    <li><strong>First Purchase:</strong> Earn 500 bonus points on your first order</li>
                    <li><strong>Birthday Bonus:</strong> Receive 200 bonus points on your birthday month</li>
                    <li><strong>Referral Bonus:</strong> Earn 300 points for each friend you refer</li>
                    <li><strong>Review Bonus:</strong> Get 50 points for each product review you submit</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">How to Redeem:</h4>
                <ol>
                    <li>Log into your account</li>
                    <li>Add items to your cart</li>
                    <li>At checkout, select "Use Bonus Points"</li>
                    <li>Enter the number of points you want to redeem</li>
                    <li>Your discount will be applied automatically</li>
                </ol>
                <p>You can check your point balance anytime in your account dashboard under "Bonus Points".</p>
            </section>

            <section id="recalls" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Product Recalls</h2>
                <p>At Pinky, we take product safety seriously. If we become aware of any safety issues with our products, we will immediately issue a recall notice.</p>
                <h4 class="mt-4" style="color: #a34b56;">What to Do If Your Product Is Recalled:</h4>
                <ol>
                    <li>Stop using the product immediately</li>
                    <li>Check your email for recall notification (if you purchased the item)</li>
                    <li>Contact our customer service team with your order number</li>
                    <li>Return the product using our prepaid return label</li>
                    <li>Receive a full refund or replacement</li>
                </ol>
                <h4 class="mt-4" style="color: #a34b56;">Current Recalls:</h4>
                <p>There are currently no active product recalls. If a recall is issued, we will notify affected customers via email and post a notice on our website.</p>
                <h4 class="mt-4" style="color: #a34b56;">Report a Safety Concern:</h4>
                <p>If you have concerns about a product's safety, please contact us immediately at <a href="mailto:safety@pinky.com" style="color: #a34b56;">safety@pinky.com</a> or call our customer service line.</p>
            </section>

            <section id="coupon" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Coupons & Promo Codes</h2>
                <p>Save more with our exclusive coupons and promotional codes!</p>
                <h4 class="mt-4" style="color: #a34b56;">How to Use Coupons:</h4>
                <ol>
                    <li>Add items to your shopping cart</li>
                    <li>Proceed to checkout</li>
                    <li>Enter your coupon code in the "Promo Code" field</li>
                    <li>Click "Apply" to see your discount</li>
                    <li>Complete your purchase</li>
                </ol>
                <h4 class="mt-4" style="color: #a34b56;">Where to Find Coupons:</h4>
                <ul>
                    <li>Email newsletters (subscribe to receive exclusive codes)</li>
                    <li>Social media promotions</li>
                    <li>Special events and sales</li>
                    <li>VIP member exclusive offers</li>
                    <li>First-time customer welcome discount</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Coupon Terms & Conditions:</h4>
                <ul>
                    <li>One coupon per order</li>
                    <li>Coupons cannot be combined with other promotions</li>
                    <li>Some coupons may have minimum purchase requirements</li>
                    <li>Coupons are valid for a limited time only</li>
                    <li>Sale items may be excluded from coupon discounts</li>
                </ul>
                <p>For questions about coupons, please contact our customer service team.</p>
            </section>

            <section id="faq" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Frequently Asked Questions</h2>
                
                <h4 class="mt-4" style="color: #a34b56;">General Questions:</h4>
                <div class="accordion mb-4" id="faqGeneral">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I create an account?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqGeneral">
                            <div class="accordion-body">
                                Click on "Register" in the top navigation, fill in your details, and verify your email address. You can also create an account during checkout.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Do you ship internationally?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
                            <div class="accordion-body">
                                Yes, we ship to select international destinations. Check at checkout if your country is available. International orders may be subject to customs duties.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I change or cancel my order?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqGeneral">
                            <div class="accordion-body">
                                Contact us immediately if you need to change or cancel your order. If your order hasn't shipped yet, we can usually accommodate changes. Once shipped, you'll need to return the item using our return process.
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4" style="color: #a34b56;">Product Questions:</h4>
                <div class="accordion mb-4" id="faqProduct">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                What if the item I want is out of stock?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqProduct">
                            <div class="accordion-body">
                                You can sign up for email notifications when the item is back in stock. Click the "Notify Me" button on the product page.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Are the product images accurate?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqProduct">
                            <div class="accordion-body">
                                We strive to provide accurate product images and descriptions. However, colors may vary slightly due to monitor settings. If you receive an item that doesn't match the description, you can return it for a full refund.
                            </div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4" style="color: #a34b56;">Still Have Questions?</h4>
                <p>If you can't find the answer to your question here, please don't hesitate to <a href="#contact-us" style="color: #a34b56;">contact us</a>. Our customer service team is happy to help!</p>
            </section>
        </div>
    </div>
</div>

<style>
    section {
        scroll-margin-top: 100px;
    }
    a[href^="#"] {
        transition: color 0.3s;
    }
    a[href^="#"]:hover {
        color: #7d3941 !important;
    }
    .accordion-button {
        background-color: #f9e6eb;
        color: #a34b56;
    }
    .accordion-button:not(.collapsed) {
        background-color: #a34b56;
        color: white;
    }
</style>
@endsection
