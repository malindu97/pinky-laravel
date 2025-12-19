@extends('layouts.app')

@section('title', 'Company Info')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title" style="color: #a34b56;">Quick Navigation</h5>
                    <ul class="list-unstyled">
                        <li><a href="#about-pinky" class="text-decoration-none" style="color: #a34b56;">About Pinky</a></li>
                        <li><a href="#sustainability" class="text-decoration-none" style="color: #a34b56;">Sustainability</a></li>
                        <li><a href="#fashion-blogger" class="text-decoration-none" style="color: #a34b56;">Fashion Blogger</a></li>
                        <li><a href="#careers" class="text-decoration-none" style="color: #a34b56;">Careers</a></li>
                        <li><a href="#student-discount" class="text-decoration-none" style="color: #a34b56;">Student Discount</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <h1 class="mb-4" style="color: #a34b56;">Company Information</h1>
            
            <section id="about-pinky" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">About Pinky</h2>
                <p>Pinky is a leading fashion e-commerce platform dedicated to bringing you the latest trends in clothing and accessories. Founded with a passion for style and affordability, we strive to make fashion accessible to everyone.</p>
                <p>Our mission is to provide high-quality, trendy fashion items at competitive prices while maintaining excellent customer service. We believe that everyone deserves to look and feel great, regardless of their budget.</p>
                <p>Since our inception, Pinky has grown to become a trusted name in online fashion retail, serving thousands of satisfied customers worldwide. We continuously work to expand our product range and improve our services to meet the evolving needs of our customers.</p>
            </section>

            <section id="sustainability" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Sustainability</h2>
                <p>At Pinky, we are committed to sustainable and ethical fashion practices. We understand the importance of environmental responsibility and are taking steps to reduce our carbon footprint.</p>
                <h4 class="mt-4" style="color: #a34b56;">Our Sustainability Initiatives:</h4>
                <ul>
                    <li><strong>Eco-Friendly Materials:</strong> We prioritize sustainable and recycled materials in our product lines.</li>
                    <li><strong>Ethical Manufacturing:</strong> We partner with suppliers who follow fair labor practices and ethical manufacturing standards.</li>
                    <li><strong>Reduced Packaging:</strong> We use minimal, recyclable packaging materials to minimize waste.</li>
                    <li><strong>Carbon Neutral Shipping:</strong> We offset carbon emissions from shipping through various environmental programs.</li>
                    <li><strong>Recycling Programs:</strong> We encourage customers to recycle old clothing through our partnership programs.</li>
                </ul>
                <p>We are continuously working to improve our sustainability practices and are committed to making a positive impact on the environment.</p>
            </section>

            <section id="fashion-blogger" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Fashion Blogger</h2>
                <p>Join our community of fashion enthusiasts! Pinky Fashion Bloggers is a program designed for style influencers and fashion lovers who want to share their unique style with our community.</p>
                <h4 class="mt-4" style="color: #a34b56;">Benefits of Being a Pinky Fashion Blogger:</h4>
                <ul>
                    <li>Exclusive access to new collections before they launch</li>
                    <li>Special discounts and promotional codes</li>
                    <li>Featured content on our website and social media</li>
                    <li>Collaboration opportunities with our design team</li>
                    <li>Monthly style challenges and contests</li>
                    <li>Earn commissions through our affiliate program</li>
                </ul>
                <p>If you're passionate about fashion and have an active social media presence, we'd love to have you join our blogger community. Contact us at <a href="mailto:bloggers@pinky.com" style="color: #a34b56;">bloggers@pinky.com</a> to learn more.</p>
            </section>

            <section id="careers" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Careers</h2>
                <p>Join the Pinky team and be part of an exciting journey in the fashion e-commerce industry. We're always looking for talented, passionate individuals who share our vision of making fashion accessible to everyone.</p>
                <h4 class="mt-4" style="color: #a34b56;">Why Work at Pinky?</h4>
                <ul>
                    <li>Dynamic and creative work environment</li>
                    <li>Competitive salary and benefits package</li>
                    <li>Opportunities for professional growth and development</li>
                    <li>Employee discounts on all products</li>
                    <li>Flexible work arrangements</li>
                    <li>Team building activities and events</li>
                </ul>
                <h4 class="mt-4" style="color: #a34b56;">Open Positions:</h4>
                <p>We currently have openings in the following areas:</p>
                <ul>
                    <li>Fashion Design & Merchandising</li>
                    <li>Digital Marketing & Social Media</li>
                    <li>Customer Service & Support</li>
                    <li>E-commerce Development</li>
                    <li>Supply Chain & Logistics</li>
                    <li>Content Creation & Photography</li>
                </ul>
                <p>To apply, please send your resume and cover letter to <a href="mailto:careers@pinky.com" style="color: #a34b56;">careers@pinky.com</a>. We review applications on a rolling basis.</p>
            </section>

            <section id="student-discount" class="mb-5">
                <h2 class="mb-3" style="color: #a34b56;">Student Discount</h2>
                <p>We believe that students shouldn't have to compromise on style due to budget constraints. That's why we offer exclusive discounts for students!</p>
                <h4 class="mt-4" style="color: #a34b56;">How to Get Your Student Discount:</h4>
                <ol>
                    <li>Create an account on Pinky (if you haven't already)</li>
                    <li>Verify your student status by uploading a valid student ID or using your .edu email address</li>
                    <li>Once verified, you'll receive a unique discount code</li>
                    <li>Apply the code at checkout to enjoy your discount</li>
                </ol>
                <h4 class="mt-4" style="color: #a34b56;">Student Discount Benefits:</h4>
                <ul>
                    <li><strong>10% off</strong> on all regular-priced items</li>
                    <li><strong>15% off</strong> during back-to-school season</li>
                    <li>Exclusive student-only sales and promotions</li>
                    <li>Free shipping on orders over a certain amount</li>
                    <li>Early access to seasonal sales</li>
                </ul>
                <p><strong>Note:</strong> Student discounts cannot be combined with other promotional codes. Discount applies to full-priced items only.</p>
                <p>For questions about student discounts, please contact us at <a href="mailto:students@pinky.com" style="color: #a34b56;">students@pinky.com</a>.</p>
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
