@extends('website.layouts.master')
@section('title', 'Privacy Policy - QC Lab')
@section('description', 'Learn how QC Lab collects, uses, protects, and secures your personal information. Read our official Privacy Policy to understand your data rights and our security practices.')
@section('keyword', 'QC Lab privacy policy, QC Lab data protection, privacy Bangladesh, QC Lab personal data, QC Lab information security')
@section('image', asset('frontend/images/background/4.jpg'))
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>Privacy Policy</h1>
        </div>

    </section>
    <!--End Page Title-->

    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Privacy Policy</li>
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
                        <h2>Company Policy</h2>

                        <div class="text">
                            At QC Lab, we are committed to protecting your privacy and ensuring the security of any personal
                            information you share with us. This Privacy Policy outlines how we collect, use, and protect
                            your information when you interact with our website, services, or communication platforms.

                            1. Information We Collect
                            We may collect the following types of information:

                            Personal Information: Name, phone number, email address, organization details, and shipping or
                            billing addresses.

                            Usage Data: IP address, browser type, pages visited, and time spent on our website.

                            Order and Inquiry Information: Details of products or services you have requested, purchased, or
                            asked about.

                            2. How We Use Your Information
                            We use your information to:

                            Process orders, quotes, and inquiries

                            Provide customer support and after-sales service

                            Send updates, product information, or promotional offers (only if you opt-in)

                            Improve our website, services, and communication

                            3. Sharing Your Information
                            We do not sell or rent your personal information. Your data may be shared only with:

                            Trusted third-party service providers (e.g., courier services, payment processors)

                            Government or legal authorities if required by law

                            4. Data Protection and Security
                            We take reasonable administrative and technical measures to secure your personal data from
                            unauthorized access, loss, or misuse. Our website uses secure encryption protocols to protect
                            online data transmissions.

                            5. Your Rights
                            You have the right to:

                            Access or correct your personal data

                            Request deletion of your information

                            Opt-out of marketing communications at any time

                            To exercise any of these rights, please contact us at: [Your email/contact form link]

                            6. Changes to This Policy
                            QC Lab may update this Privacy Policy as necessary to reflect changes in our practices or legal
                            requirements. Any changes will be posted on this page with the updated effective date.

                            Contact: info@qclab.com.bd +8801303643303 </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Company Section-->


@endsection
