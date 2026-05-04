@extends('website.layouts.master')
@section('title', 'Terms & Conditions - QC Lab')
@section('description', 'Read the Terms & Conditions of QC Lab, including product usage, orders, payments, shipping, warranty, liability, and legal guidelines.')
@section('keyword', 'QC Lab terms, QC Lab conditions, terms and conditions Bangladesh, QC Lab policy, QC Lab rules, QC Lab warranty, QC Lab return policy')
@section('image', asset('frontend/images/background/4.jpg'))
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')
    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>Terms & Conditions</h1>
        </div>

    </section>
    <!--End Page Title-->
    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Terms & Conditions</li>
                </ul>
            </div>
        </div>
    </div>
    <!--End Page Info-->
    <!--Company Section-->
    <section class="company-section">
        <div class="auto-container">
            <!--Content Column-->
            <div class="content-column">
                <div class="inner-column">
                    <div class="sec-title">
                        <h2>Terms & Conditions</h2>

                        <div class="text">
                            Welcome to QC Lab. By accessing or using our website, products, or services, you agree to comply
                            with and be bound by the following Terms and Conditions. Please read them carefully before
                            placing any order or interacting with our content.

                            1. General
                            These Terms apply to all users of the site, including browsers, customers, and vendors. QC Lab
                            reserves the right to update, modify, or replace any part of these Terms at any time without
                            prior notice.

                            2. Products & Services
                            We strive to provide accurate information on our products, specifications, pricing, and
                            availability. However, we reserve the right to correct errors or update details without
                            liability.

                            All product images are for illustrative purposes and may vary slightly.

                            Prices are subject to change without notice.

                            Availability is not guaranteed and is subject to stock.

                            3. Orders & Payments
                            Orders can be placed through our website, phone, or email.

                            All payments must be made in full before dispatch unless otherwise agreed.

                            We accept various payment methods (cash, bank transfer, mobile banking, etc.)

                            QC Lab reserves the right to cancel any order for reasons including pricing errors, product
                            unavailability, or suspected fraud.

                            4. Shipping & Delivery
                            Delivery times may vary based on location and product availability.

                            QC Lab is not responsible for delays caused by courier service or unforeseen events.

                            Any damage or shortage must be reported within 48 hours of delivery.

                            5. Warranty & Returns
                            Products are covered by manufacturer warranties as specified.

                            No returns are accepted without prior authorization.

                            Returned items must be unused, in original condition, and accompanied by proof of purchase.

                            QC Lab reserves the right to deny returns or exchanges for items damaged by misuse or
                            mishandling.

                            6. Limitation of Liability
                            QC Lab shall not be held liable for any indirect, incidental, or consequential damages resulting
                            from the use or misuse of our products or services. Our total liability shall not exceed the
                            amount paid for the product in question.

                            7. Intellectual Property
                            All content, logos, images, and materials on this website are the property of QC Lab and may not
                            be copied, reproduced, or used without written permission.

                            8. Governing Law
                            These Terms and Conditions are governed by the laws of the People’s Republic of Bangladesh. Any
                            disputes arising shall be subject to the exclusive jurisdiction of the courts in Dhaka.

                            Contact Us
                            If you have any questions about these Terms, please contact us at:
                            📧 info@qclab.com.bd
                            📞 +8801303643303
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Company Section-->
@endsection
