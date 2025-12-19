@extends('layouts.app')

@section('title', 'Help & Support')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title" style="color: #a34b56;">Quick Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="#shipping-info" class="text-decoration-none" style="color: #a34b56;">Shipping Info</a></li>
                        <li><a href="#returns" class="text-decoration-none" style="color: #a34b56;">Returns</a></li>
                        <li><a href="#refunds" class="text-decoration-none" style="color: #a34b56;">Refunds</a></li>
                        <li><a href="#how-to-order" class="text-decoration-none" style="color: #a34b56;">How to Order</a></li>
                        <li><a href="#how-to-track" class="text-decoration-none" style="color: #a34b56;">How to Track</a></li>
                        <li><a href="#size-guide" class="text-decoration-none" style="color: #a34b56;">Size Guide</a></li>
                        <li><a href="#pinky-vip" class="text-decoration-none" style="color: #a34b56;">Pinky VIP</a></li>
                        <li><a href="#sell-on-pinky" class="text-decoration-none" style="color: #a34b56;">Sell on Pinky</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <h1 class="mb-4" style="color: #a34b56;">Help & Support</h1>
            
            <section id="shipping-info" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Shipping Information</h2>
                <h4 class="mt-4" style="color: #a34b56;">Shipping Methods & Rates:</h4>
                <ul>
                    <li><strong>Standard Shipping:</strong> 5-7 business days - Free on orders over Rs. 2,000</li>
                    <li><strong>Express Shipping:</strong> 2-3 business days - Rs. 500</li>
                    <li><strong>Overnight Shipping:</strong> Next business day - Rs. 1,000</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Shipping Destinations:</h4>
                <p>We currently ship to all major cities in the country. International shipping is available to select countries. Please check at checkout if your location is eligible for delivery.</p>
                <h4 class="mt-4" style="color: #a34b56;">Processing Time:</h4>
                <p>Orders are typically processed within 1-2 business days. During peak seasons or sales, processing may take 3-5 business days. You will receive an email confirmation once your order has been shipped.</p>
            </section>

            <section id="returns" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Returns</h2>
                <p>We want you to be completely satisfied with your purchase. If you're not happy with your order, you can return it within 30 days of delivery.</p>
                <h4 class="mt-4" style="color: #a34b56;">Return Policy:</h4>
                <ul>
                    <li>Items must be unworn, unwashed, and in original condition with tags attached</li>
                    <li>Returns must be initiated within 30 days of delivery</li>
                    <li>Original packaging should be included when possible</li>
                    <li>Sale items and clearance items are final sale and cannot be returned</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">How to Return:</h4>
                <ol>
                    <li>Log into your account and go to "My Orders"</li>
                    <li>Select the order you want to return</li>
                    <li>Click "Return Items" and follow the instructions</li>
                    <li>Print the return label and attach it to your package</li>
                    <li>Drop off at any authorized shipping location</li>
                </ol>
                <p>Return shipping costs are the responsibility of the customer unless the item is defective or incorrect.</p>
            </section>

            <section id="refunds" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Refunds</h2>
                <h4 class="mt-4" style="color: #a34b56;">Refund Processing:</h4>
                <ul>
                    <li>Refunds are processed within 5-10 business days after we receive your returned item</li>
                    <li>Refunds will be issued to the original payment method</li>
                    <li>Shipping charges are non-refundable unless the return is due to our error</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Refund Methods:</h4>
                <ul>
                    <li><strong>Credit/Debit Cards:</strong> Refunds appear on your statement within 5-10 business days</li>
                    <li><strong>PayPal:</strong> Refunds are processed immediately to your PayPal account</li>
                    <li><strong>Bank Transfer:</strong> May take 7-14 business days depending on your bank</li>
                </ul>
                <p>If you haven't received your refund after 10 business days, please contact our customer service team.</p>
            </section>

            <section id="how-to-order" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">How to Order</h2>
                <h4 class="mt-4" style="color: #a34b56;">Step-by-Step Guide:</h4>
                <ol>
                    <li><strong>Browse Products:</strong> Explore our catalog and find items you love</li>
                    <li><strong>Select Size & Quantity:</strong> Choose your preferred size and quantity</li>
                    <li><strong>Add to Cart:</strong> Click "Add to Cart" to add items to your shopping cart</li>
                    <li><strong>Review Cart:</strong> Review your items, quantities, and total before checkout</li>
                    <li><strong>Proceed to Checkout:</strong> Click "Checkout" when you're ready to purchase</li>
                    <li><strong>Enter Details:</strong> Fill in your shipping address and contact information</li>
                    <li><strong>Choose Payment:</strong> Select your preferred payment method</li>
                    <li><strong>Place Order:</strong> Review your order one final time and click "Place Order"</li>
                </ol>
                <h4 class="mt-4" style="color: #a34b56;">Guest Checkout:</h4>
                <p>You can place an order without creating an account. However, creating an account allows you to track orders, save addresses, and access exclusive offers.</p>
            </section>

            <section id="how-to-track" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">How to Track Your Order</h2>
                <h4 class="mt-4" style="color: #a34b56;">Tracking Methods:</h4>
                <ul>
                    <li><strong>Email Notification:</strong> You'll receive a tracking number via email once your order ships</li>
                    <li><strong>Account Dashboard:</strong> Log into your account and go to "My Orders" to see tracking information</li>
                    <li><strong>Tracking Number:</strong> Use the provided tracking number on the carrier's website</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Order Status:</h4>
                <ul>
                    <li><strong>Pending:</strong> Your order is being processed</li>
                    <li><strong>Processing:</strong> Your order is being prepared for shipment</li>
                    <li><strong>Shipped:</strong> Your order has been shipped and is on its way</li>
                    <li><strong>Delivered:</strong> Your order has been delivered</li>
                </ul>
                <p>If you have any questions about your order status, please contact our customer service team.</p>
            </section>

            <section id="size-guide" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Size Guide</h2>
                <p>Finding the perfect fit is important to us. Use our size guide to ensure you select the right size for your body measurements.</p>
                <h4 class="mt-4" style="color: #a34b56;">How to Measure:</h4>
                <ul>
                    <li><strong>Chest/Bust:</strong> Measure around the fullest part of your chest</li>
                    <li><strong>Waist:</strong> Measure around your natural waistline</li>
                    <li><strong>Hips:</strong> Measure around the fullest part of your hips</li>
                    <li><strong>Inseam:</strong> For pants, measure from crotch to ankle</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Size Chart:</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Size</th>
                                <th>Chest (inches)</th>
                                <th>Waist (inches)</th>
                                <th>Hips (inches)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>XS</td><td>32-34</td><td>24-26</td><td>34-36</td></tr>
                            <tr><td>S</td><td>36-38</td><td>28-30</td><td>38-40</td></tr>
                            <tr><td>M</td><td>40-42</td><td>32-34</td><td>42-44</td></tr>
                            <tr><td>L</td><td>44-46</td><td>36-38</td><td>46-48</td></tr>
                            <tr><td>XL</td><td>48-50</td><td>40-42</td><td>50-52</td></tr>
                        </tbody>
                    </table>
                </div>
                <p><strong>Note:</strong> Sizes may vary slightly by product. Please refer to individual product pages for specific measurements.</p>
            </section>

            <section id="pinky-vip" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Pinky VIP</h2>
                <p>Join Pinky VIP and enjoy exclusive benefits, rewards, and special offers!</p>
                <h4 class="mt-4" style="color: #a34b56;">VIP Membership Benefits:</h4>
                <ul>
                    <li><strong>Exclusive Discounts:</strong> Get 15% off on all purchases</li>
                    <li><strong>Free Shipping:</strong> Free shipping on all orders, no minimum purchase required</li>
                    <li><strong>Early Access:</strong> Be the first to shop new collections and sales</li>
                    <li><strong>Birthday Rewards:</strong> Special birthday discount and gift</li>
                    <li><strong>VIP Events:</strong> Invitations to exclusive shopping events</li>
                    <li><strong>Points Program:</strong> Earn points on every purchase and redeem for rewards</li>
                    <li><strong>Extended Returns:</strong> 45-day return window for VIP members</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">How to Join:</h4>
                <p>VIP membership is available for an annual fee of Rs. 999. You can sign up during checkout or in your account settings. Membership benefits are activated immediately upon signup.</p>
            </section>

            <section id="sell-on-pinky" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Sell on Pinky</h2>
                <p>Are you a fashion brand or designer looking to expand your reach? Join Pinky's marketplace and sell your products to our growing customer base!</p>
                <h4 class="mt-4" style="color: #a34b56;">Why Sell on Pinky?</h4>
                <ul>
                    <li>Access to millions of fashion-conscious customers</li>
                    <li>Easy-to-use seller dashboard and tools</li>
                    <li>Marketing support and promotional opportunities</li>
                    <li>Secure payment processing</li>
                    <li>Customer service support</li>
                    <li>Competitive commission rates</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Requirements:</h4>
                <ul>
                    <li>Valid business registration</li>
                    <li>Quality product images and descriptions</li>
                    <li>Reliable shipping and fulfillment capabilities</li>
                    <li>Commitment to excellent customer service</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">How to Apply:</h4>
                <p>To become a seller on Pinky, please visit our <a href="{{ route('register') }}" style="color: #a34b56;">Business Registration</a> page and select "Register as Business". Fill out the application form and our team will review your submission within 3-5 business days.</p>
                <p>For more information, contact us at <a href="mailto:sellers@pinky.com" style="color: #a34b56;">sellers@pinky.com</a>.</p>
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
</style>
@endsection
