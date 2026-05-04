 @php
     $serviceCategories = App\Models\ServiceCategory::whereNull('deleted_at')
        ->where('status', 'Active')
        ->orderBy('sorting', 'asc')
        ->get();

@endphp
 <footer class="main-footer">
		<div class="auto-container">
        	<!--Widgets Section-->
            <div class="widgets-section">
            	<div class="row clearfix">
                    <!--big column-->
                    <div class="big-column col-md-6 col-sm-12 col-xs-12">
                        <div class="row clearfix">
                            <!--Footer Column-->
                            <div class="footer-column col-md-7 col-sm-6 col-xs-12">
                                <div class="footer-widget logo-widget">
									<div class="logo">
                                    	<a href="{{route('home')}}"><img src="{{ $siteInfo->logo }}" alt="{{$siteInfo->name}}" /></a>
                                    </div>
                                    <div class="text">QCLab offers expert repair and maintenance services for a wide range of lab equipment, ensuring high-quality performance and reliability. With a skilled team, we provide efficient solutions for both mechanical and civil lab tools.</div>
                                </div>
                            </div>

                            <!--Footer Column-->
                            <div class="footer-column col-md-5 col-sm-6 col-xs-12">
                                <div class="footer-widget links-widget">
                                	<h2>Quick Links</h2>
                                    <div class="widget-content">
										<ul class="list">
                                            <li><a href="{{route('aboutUs')}}">About Us</a></li>
                                            <li><a href="{{route('privacyPolicy')}}">Privacy Policy</a></li>
                                            <li><a href="{{route('terms-conditions')}}">Terms & Conditions</a></li>
                                            <li><a href="{{route('contactUs')}}">Contact Us</a></li>

                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!--big column-->
                    <div class="big-column col-md-6 col-sm-12 col-xs-12">
                        <div class="row clearfix">
                            <!--Footer Column-->
                            <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                <div class="footer-widget links-widget">
                                	<h2>Services</h2>
                                    <div class="widget-content">
										<ul class="list">
                                        	@foreach ($serviceCategories as $serviceCategory)
                                            <li><a href="{{ route('services.dynamic', $serviceCategory->slug) }}">{{ $serviceCategory->name }}</a></li>
                                        @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!--Footer Column-->
                            <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                <div class="footer-widget info-widget">
                                	<h2>Get In Touch</h2>
                                    <div class="widget-content">
                                    	<div class="number">{{$siteInfo->phone}}</div>
                                        <div class="text">{{$siteInfo->address}} {{$siteInfo->email}}</div>
                                        <ul class="social-icon-one">
                                        	<li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-linkedin"></span></a></li>
                                            <li><a href="#"><span class="fa fa-twitter"></span></a></li>
                                            <li><a href="#"><span class="fa fa-google-plus"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!--Footer Bottom-->
            <div class="footer-bottom">
                <div class="clearfix">
                    <div class="pull-left">
                        <div class="copyright">&copy; Copyright  <a href="#">{{$siteInfo->name}}</a> {{date('Y')}}. All right reserved.</div>
                    </div>

                </div>
            </div>

        </div>

    </footer>
