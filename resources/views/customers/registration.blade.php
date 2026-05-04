@extends('website.layouts.master')
@section('description', 'Tools Banbladesh')
@section('title', 'Tools Banbladesh')
@section('content')

    <div id="site_contain">
        <div id="category-banner" style="margin-bottom: 1rem;">
            <h1 class="static_head">Humboldt Website Account</h1>
            <p>Sign-in or create your free account.</p>
        </div>

        <p class="static_blurb">By creating an account, you can save time during ordering online by having billing
            and shipping information automatically filled into the checkout process. Saved shopping carts, shopping cart
            sharing and order history reports are all included features of opening a Humboldt website&nbsp;account.</p>



        <main class="static_content border-box">
            <img class="static_img_stretch" src="sc-skins/humboldt/img/billboards/Accounts_Billboard.jpg"
                alt="Account Login" width="1232" height="272">

            <div class="sb-login">

                <ul class="account_tabs">
                    <li class="active" id="loginform-tab"><a href="javascript:;"
                            onclick="hmcJs.accountLoginPage.toggleTab('loginform');">Account Sign In<span>(required for
                                purchases)</span></a></li>
                    <li id="createact-tab"><a>&nbsp;</a></li>
                </ul>
                <div class="clear"></div>

                <form id="loginform" name="loginform" method="post" action="https://www.humboldtmfg.com/account/login">
                    <p><label for="login_email">Humboldt ID (Email Address)</label><input type="text"
                            placeholder="Email Address" id="login_email" name="email" tabindex="1"></p>
                    <p><label for="login_password"><a href="account/passwordReset.html">Forgot
                                Password?</a>Password</label><input type="password" placeholder="Password"
                            id="login_password" name="password" tabindex="2"></p>
                    <p class="error_msg"></p>
                    <input tabindex="3" type="submit" class="site-button semibold" value="Sign In" id="login_button">
                    <div class="clear"></div>
                    <div id="v-divider">OR</div>
                </form>
                <div class="create-act">
                    <div id="h-divider" class="divider" style="margin-top: 0;"><span>Or Create an Account!</span></div>
                    <p>Start receiving all of the benefits<br>of having a FREE Humboldtmfg.com account!</p>
                    <ul>
                        <li>Faster Checkouts using saved information</li>
                        <li>Saved Carts</li>
                        <li>Order History</li>
                        <li>Repeat Previous Orders</li>
                    </ul>
                    <a class="site-button semibold" href="account/create.html">Create a Free Account</a>
                    <div class="clear"></div>
                </div>
            </div>

            <div id="login-spacer" style="height: 300px;"></div>
        </main>


        <script type="text/javascript">
            jQueryReady(function () { hmcJs.accountLoginPage.initIndex() });


        </script>

        <footer id="footer">

            <h2 class="sr-only">Site Footer</h2>

            <div class="footer-desktop">
                <div class="footer-top-bar">
                    <h3 class="sr-only">Humboldt Newsletter Signup</h3>
                    <div class="top-bar-contain">
                        <div class="column-left">
                            <img src="sc-skins/humboldt/img/envelop_icon-reversed.svg" width="722" height="714"
                                alt="Envelope Icon">
                        </div>
                        <div class="column-center">
                            <p>Get the latest deals and news from Humboldt.</p>
                        </div>
                        <div class="column-right">
                            <button class="site-button semibold" onclick="hmcJs.overlays.openOverlay('nlsu');">Sign
                                Up</button>
                        </div>
                    </div>

                </div>

                <div class="padded-content" id="footer_content">

                    <div class="footer-quick-response wow fadeInDown">
                        <p>Need Help? Call Sales at 1.800.544.7220 or use <a href="javascript:"
                                class="accent italic underline:hover"
                                onclick="hmcJs.overlays.openOverlay('qrform');">Ask Humboldt </a></p>
                    </div>

                    <div class="flex-wrap">
                        <div class="foot-sub-contain">

                            <div class="flex-links" style="width:auto;flex:auto;">


                                <div id="contact_footer">
                                    <h3>Company Info</h3>
                                    <ul>
                                        <li><a class="underline:hover" href="contact.html">Contact Us / Sales</a></li>
                                        <li><a class="underline:hover" href="https://www.humboldtscientific.com/"
                                                target="_blank">Nuclear Gauge</a></li>
                                        <li><a class="underline:hover" href="about.html">About Humboldt</a></li>
                                        <li><a class="underline:hover" href="terms.html">Terms &amp; Conditions</a></li>
                                        <li><a class="underline:hover" href="privacy.html">Privacy Policy</a></li>
                                    </ul>
                                </div>

                                <div id="support_footer">
                                    <h3>Get Support</h3>
                                    <ul>
                                        <li><a class="underline:hover" href="support/create-ticket.html">Create Support
                                                Ticket</a></li>
                                        <li><a class="underline:hover" href="astm.html">ASTM Product Guide</a></li>
                                        <li><a class="underline:hover" href="javascript:;"
                                                onclick="hmcJs.overlays.openOverlay('catreq');">Request Catalog</a></li>
                                        <li><a class="underline:hover" href="industry-links.html">Industry Links</a>
                                        </li>
                                    </ul>
                                </div>

                                <div id="account_footer">
                                    <h3 class="sr-only">Other Important Links</h3>
                                    <p class="big-link"><a class="underline:hover" href="account.html">Account Sign In<i
                                                class="fas fa-angle-right" role="presentation"></i></a></p>
                                    <p class="big-link"><a class="underline:hover" href="dealers.html">Dealers Only
                                            Login<i class="fa fa-angle-right" role="presentation"></i></a></p>
                                    <p class="big-link"><a class="underline:hover" href="blog.html">Humboldt Blog<i
                                                class="fa fa-angle-right" role="presentation"></i></a></p>
                                    <p class="big-link"><a class="underline:hover"
                                            href="humboldt-merchandise.html">Humboldt Merch<i class="fa fa-angle-right"
                                                role="presentation"></i></a></p>
                                </div>
                            </div>
                            <div id="msocial-icons">
                                <div style="display:flex;flex-direction:column;">
                                    <h3 class="follow-headline">Follow Us<span class="sr-only"> on social media!</span>
                                    </h3>
                                    <div class="foot-social">
                                        <a href="https://www.facebook.com/humboldtmfgcom" target="_blank"
                                            class="site-button fab foot-social-icon" title="facebook"><span
                                                class="sr-only">Facebook</span><i class="fab fa-facebook-f"
                                                role="presentation"></i></a>
                                        <a href="https://www.instagram.com/humboldt_mfg.co" target="_blank"
                                            class="site-button fab foot-social-icon" title="instagram"><span
                                                class="sr-only">Instagram</span><i class="fab fa-instagram"
                                                role="presentation"></i></a>
                                        <a href="https://www.linkedin.com/company/humboldt-mfg-co" target="_blank"
                                            class="site-button fab foot-social-icon" title="linked in"><span
                                                class="sr-only">Linked In</span><i class="fab fa-linkedin-in"
                                                role="presentation"></i></a>
                                        <a href="https://www.youtube.com/channel/UCJAZC56wsWGzCHCu7TqfYbg"
                                            target="_blank" class="site-button fab foot-social-icon"
                                            title="youtube"><span class="sr-only">YouTube</span><i
                                                class="fab fa-youtube" role="presentation"></i></a>
                                        <a href="https://www.tiktok.com/@humboldt_mfg" target="_blank"
                                            class="site-button fab foot-social-icon" title="tiktok"><span
                                                class="sr-only">TikTok</span><i class="fab fa-tiktok"
                                                role="presentation"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-wrap" style="width: 100%;">
                        <div id="footer_footer">

                            <div id="basic_footer">
                                <div class="copyright">
                                    <img class="cards" src="sc-skins/humboldt/img/footer/cards-b-w.png" width="298"
                                        height="46" alt="Credit Cards Accepted">
                                    <p>&copy; 2025 Humboldt Mfg. Co.</p>
                                </div>
                                <div class="ssl-cert">
                                    <span id="ss_img_wrapper_110-55_image_en"><a href="https://www.globalsign.com/ssl"
                                            target="_blank" title="SSL"><img alt="SSL Certificate" border="0"
                                                id="ss_img" src="sc-skins/humboldt/img/footer/footer-SSL.jpg"
                                                width="110" height="55"></a></span>
                                    <script type="text/javascript"
                                        src="../seal.globalsign.com/SiteSeal/gs_image_110-55_en.js" defer></script>
                                </div>
                            </div>

                            <div id="footer_icons">
                                <a href="pdf/2025_Humboldt_Mfg_Single-site_ISO-9001_2015_SM.pdf" target="_blank"><img
                                        src="sc-skins/humboldt/img/footer/ISO_9001_2010.png" alt="ISO 9001" width="60"
                                        height="60"></a>
                                <a href="https://customer.a2la.org/index.cfm?event=directory.detail&amp;labPID=07DAD338-568F-467F-9A3C-58A023C4868E"
                                    target="_blank" style="display: inline-block;">
                                    <picture>
                                        <source type="image/webp"
                                            srcset="/sc-skins/humboldt/img/footer/a2la-cert-logo@2x.webp 2x, /sc-skins/humboldt/img/footer/a2la-cert-logo@1x.webp 1x">
                                        <source type="image/png"
                                            srcset="/sc-skins/humboldt/img/footer/a2la-cert-logo@2x.png 2x, /sc-skins/humboldt/img/footer/a2la-cert-logo@1x.png 1x">
                                        <img src="sc-skins/humboldt/img/footer/a2la-cert-logo%401x.png"
                                            alt="Accreditation logos" width="70" height="60">
                                    </picture>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-mobile">
                <div id="mfooter_qrbar">
                    <p>Have a Question?<br>Use <a href="javascript:" class="white underline italic"
                            onclick="hmcJs.overlays.openOverlay('qrform');">Ask Humboldt</a>
                        or call sales at: 1.800.544.7220</p>
                </div>

                <p id="top-link"><a href="javascript:;" onclick="hmcJs.utility.toTop();">Top of Page <img
                            src="sc-skins/humboldt/img/footer/up-arrow.jpg" width="21" height="20" alt="up arrow"></a>
                </p>

                <div id="m_informed_footer">
                    <h3 class="sr-only">Humboldt Newsletter Signup</h3>
                    <p class="title">Stay Informed</p>
                    <p>Get the latest deals and news from&nbsp;Humboldt.</p>
                    <a class="site-button bold" href="javascript:" onclick="hmcJs.overlays.openOverlay('nlsu');">Sign
                        Up</a>
                </div>

                <div id="mfooter_icons">
                    <a href="pdf/Humboldt-2024.5.31-Single-Site-ISO-9001-2015-Letter.pdf" target="_blank"><img
                            src="sc-skins/humboldt/img/footer/ISO_9001_2010.png" alt="ISO 9001" width="85"
                            height="85"></a>
                    <a href="https://customer.a2la.org/index.cfm?event=directory.detail&amp;labPID=07DAD338-568F-467F-9A3C-58A023C4868E"
                        target="_blank">
                        <picture>
                            <source type="image/webp"
                                srcset="/sc-skins/humboldt/img/services/A2LA-Cert-Humboldt-02@2x.webp 2x, /sc-skins/humboldt/img/services/A2LA-Cert-Humboldt-02@2x.webp 1x">
                            <source type="image/png"
                                srcset="/sc-skins/humboldt/img/services/A2LA-Cert-Humboldt-02@2x.png 2x, /sc-skins/humboldt/img/services/A2LA-Cert-Humboldt-02@1x.png 1x">
                            <img src="sc-skins/humboldt/img/services/A2LA-Cert-Humboldt-02%401x.png"
                                alt="Accreditation logos" width="103" height="89">
                        </picture>
                    </a>
                </div>

                <p class="blog-link"><a class="underline:hover" href="blog.html">Humboldt Blog<i
                            class="fa fa-angle-right" role="presentation"></i></a></p>

                <p id="mterms-copy"><a class="gray accent:hover underline" href="terms.html">terms and conditions</a> |
                    <a class="gray accent:hover underline" href="privacy.html">privacy policy</a><br>&copy;2025 Humboldt
                    Mfg. Co.</p>

                <div id="msocial-icons">
                    <div>
                        <h3 class="follow-headline">Follow Us<span class="sr-only"> on social media!</span></h3>
                        <div class="foot-social">
                            <a href="https://www.facebook.com/humboldtmfgcom" target="_blank"
                                class="site-button fab foot-social-icon" title="facebook"><span
                                    class="sr-only">Facebook</span><i class="fab fa-facebook-f"
                                    role="presentation"></i></a>
                            <a href="https://www.instagram.com/humboldt_mfg.co" target="_blank"
                                class="site-button fab foot-social-icon" title="instagram"><span
                                    class="sr-only">Instagram</span><i class="fab fa-instagram"
                                    role="presentation"></i></a>
                            <a href="https://www.linkedin.com/company/humboldt-mfg-co" target="_blank"
                                class="site-button fab foot-social-icon" title="linked in"><span class="sr-only">Linked
                                    In</span><i class="fab fa-linkedin-in" role="presentation"></i></a>
                            <a href="https://www.youtube.com/channel/UCJAZC56wsWGzCHCu7TqfYbg" target="_blank"
                                class="site-button fab foot-social-icon" title="youtube"><span
                                    class="sr-only">YouTube</span><i class="fab fa-youtube" role="presentation"></i></a>
                            <a href="https://www.tiktok.com/@humboldt_mfg" target="_blank"
                                class="site-button fab foot-social-icon" title="tiktok"><span
                                    class="sr-only">TikTok</span><i class="fab fa-tiktok" role="presentation"></i></a>
                        </div>
                    </div>
                </div>

                <div style="text-align: center;">
                    <span id="ss_img_wrapper_110-55_image_en"><a href="https://www.globalsign.com/en/ssl"
                            target="_blank" title="SSL"><img alt="SSL Certificate" border="0" id="ss_img"
                                src="../seal.globalsign.com/SiteSeal/images/gs_noscript_110-55_en.gif" width="110"
                                height="55" /></a></span>
                    <script type="text/javascript" src="../seal.globalsign.com/SiteSeal/gs_image_110-55_en.js"
                        defer></script>
                </div>

                <div style="text-align: center"><img style="margin-top: 12px;"
                        src="sc-skins/humboldt/img/checkout/ccards.png" alt="Checkout"></div>

            </div>
        </footer>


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


@push('js')
    <script>
        function togglePassword(el, targetId) {
            const input = document.getElementById(targetId);
            if (input.type === "password") {
                input.type = "text";
                el.classList.remove("fa-eye");
                el.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                el.classList.remove("fa-eye-slash");
                el.classList.add("fa-eye");
            }
        }
    </script>
@endpush
