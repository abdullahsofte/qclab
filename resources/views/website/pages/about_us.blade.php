@extends('website.layouts.master')
@section('title', 'About Us - QC Lab')
@section('description', 'Learn about QC Lab, a trusted supplier of civil and electrical testing instruments in
    Bangladesh. Discover our vision, mission, and commitment to quality, accuracy, and customer support.')
@section('keyword', 'QC Lab, about QC Lab, QC Lab Bangladesh, civil testing instruments Bangladesh, electrical testing
    tools, QC Lab vision, QC Lab company info')
@section('image', asset('frontend/images/background/4.jpg'))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

    <!--Page Title-->
    <section class="page-title" style="background-image:url({{ asset('frontend/images/background/4.jpg') }});">
        <div class="auto-container">
            <h1>About Us</h1>
        </div>

    </section>
    <!--End Page Title-->

    <!--Page Info-->
    <div class="page-info">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <ul class="bread-crumb pull-left">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>About us</li>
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
                        <h2>Company Vision</h2>

                        <div class="text">
                            QC Lab is a trusted name in Bangladesh for supplying high-quality civil and electrical testing
                            instruments. Since our inception, we have been committed to empowering engineers, contractors,
                            researchers, and industry professionals with reliable tools that ensure accuracy, safety, and
                            performance across every project.

                            With a deep understanding of the technical needs of the construction, power, infrastructure, and
                            laboratory sectors, we offer a wide range of internationally recognized instruments and
                            equipment — from soil and concrete testing tools to high-voltage electrical testers, calibration
                            devices, and lab-grade precision instruments.

                            What sets QC Lab apart is our focus on quality assurance, after-sales support, and technical
                            guidance. Our experienced team ensures that each product meets industry standards and that
                            clients receive full support in installation, operation, and training if required.

                            Whether you’re building infrastructure, monitoring power systems, or running a materials testing
                            lab, QC Lab is your dependable partner for testing, measurement, and calibration solutions in
                            Bangladesh. </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Company Section-->


    <!--Clients Section-->
    <section class="clients-section">
        <div class="auto-container">

            <div class="sponsors-outer">
                <!--Sponsors Carousel-->
                <ul class="sponsors-carousel owl-carousel owl-theme">
                    @foreach ($clientList as $client)
                        <li class="slide-item">
                            <figure class="image-box"><a href="#"><img src="{{ asset($client->logo) }}"
                                        alt="{{ $client->name }}"></a></figure>
                        </li>
                    @endforeach

                </ul>
            </div>

        </div>
    </section>
    <!--End Clients Section-->

    <!--Team Section-->
    <section class="team-section style-two">
        <div class="auto-container">
            <div class="row clearfix">

                <!--Title Column-->
                <div class="title-column col-md-3 col-sm-12 col-xs-12">
                    <h2>Our Team</h2>
                </div>

                <!--Team Column-->
                <div class="team-column col-md-9 col-sm-12 col-xs-12">
                    <div class="inner-column">
                        <div class="text">Bring to the table win-win survival strategies to ensure proactive domination.
                            At the end of the day, going forward, a new normal that has evolved from generation X is on the
                            runway heading towards a streamlined cloud solution. User generated content in real-time will
                            have multiple touchpoints for offshoring.</div>
                        <div class="row clearfix">

                            <!--Team Block-->
                            <div class="team-block col-md-4 col-sm-6 col-xs-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="team.html"><img src="{{ 'frontend/images/resource/team-1.jpg' }}"
                                                alt="" /></a>
                                        <div class="overlay-box">
                                            <ul class="social-icons">
                                                <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                                                <li><a href="#"><span class="fa fa-linkedin-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-facebook-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-skype"></span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-box">
                                        <h3><a href="team.html">Michale Joe</a></h3>
                                        <div class="title">Junior Engineer</div>
                                    </div>
                                </div>
                            </div>

                            <!--Team Block-->
                            <div class="team-block col-md-4 col-sm-6 col-xs-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="team.html"><img src="{{ 'frontend/images/resource/team-2.jpg' }}"
                                                alt="" /></a>
                                        <div class="overlay-box">
                                            <ul class="social-icons">
                                                <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                                                <li><a href="#"><span class="fa fa-linkedin-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-facebook-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-skype"></span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-box">
                                        <h3><a href="team.html">Michale Joe</a></h3>
                                        <div class="title">Maintainance Head</div>
                                    </div>
                                </div>
                            </div>

                            <!--Team Block-->
                            <div class="team-block col-md-4 col-sm-6 col-xs-12">
                                <div class="inner-box">
                                    <div class="image">
                                        <a href="team.html"><img src="{{ 'frontend/images/resource/team-3.jpg' }}"
                                                alt="" /></a>
                                        <div class="overlay-box">
                                            <ul class="social-icons">
                                                <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                                                <li><a href="#"><span class="fa fa-linkedin-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-facebook-square"></span></a></li>
                                                <li><a href="#"><span class="fa fa-skype"></span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="lower-box">
                                        <h3><a href="team.html">Michale Joe</a></h3>
                                        <div class="title">Main Supervisor</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--End Team Section-->

@endsection
