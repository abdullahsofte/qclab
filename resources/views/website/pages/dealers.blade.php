@extends('website.layouts.master')
@section('title', 'Contact Us')
@section('description', 'Contact Us')
@section('content')

 <div class="overlay hover"></div>
    <div id="site_contain">

        <div id="category-banner" style="margin-bottom: 1rem;">
            <h1 class="static_head">Dealer Area Login</h1>
            <p>Authorized Dealers Only</p>
        </div>

        <main class="humboldt-dealers">
            <div class="padded-content">
                <form id="center-login" method="post" action="https://www.humboldtmfg.com/account/login">
                    <input type="hidden" name="dealer_area" value="1">
                    <p><label>Humboldt ID (Email Address)</label><input type="text" placeholder="Email Address"
                            id="login_email" name="email" tabindex="1"></p>
                    <p><label><a href="account/passwordReset.html">Forgot Password?</a>Password</label><input
                            type="password" placeholder="Password" id="login_password" name="password" tabindex="2"></p>
                    <p class="error_msg"></p>
                    <div style="text-align: center;"><input tabindex="3" style="width: 100px;" type="submit"
                            class="site-button semibold" value="Sign In" id="login_button"></div>
                </form>
            </div>
        </main>
        <script type="text/javascript">
            jQueryReady(function () { $('#login_email').focus(); });
        </script>

   


        <script aria-label="gtag">

        </script>
        <script aria-label="notices">
            var userNotices = [];
            var userErrors = [];
        </script>
        <script>
            window.international = true;
            jQueryReady(function () {
                hmcJs.overlays.openOverlay('intwelcome');
            });
        </script>

    </div>

@endsection
