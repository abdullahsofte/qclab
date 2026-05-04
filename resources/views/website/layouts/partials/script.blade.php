<script src="{{ asset('frontend/js/jquery.js') }}"></script>
<!--Revolution Slider-->
<script src="{{ asset('frontend/plugins/revolution/js/jquery.themepunch.revolution.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.actions.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.carousel.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.layeranimation.min.js') }}">
</script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.migration.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.parallax.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ asset('frontend/plugins/revolution/js/extensions/revolution.extension.video.min.js') }}"></script>
<script src="{{ asset('frontend/js/main-slider-script.js') }}"></script>

<script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery.fancybox.js') }}"></script>

<script src="{{ asset('frontend/js/owl.js') }}"></script>
<script src="{{ asset('frontend/js/wow.js') }}"></script>
<script src="{{ asset('frontend/js/appear.js') }}"></script>
<script src="{{ asset('frontend/js/script.js') }}"></script>

<script>
    $(document).ready(function () {
        // Default show first category panel
        var firstPanel = $('.sub-panel').first();
        firstPanel.show();
        $('#mainCategoryList li').first().addClass('active');

        // On hover left side main category
        $('#mainCategoryList li').hover(function () {
            var targetId = $(this).data('target');

            // Remove all active states
            $('#mainCategoryList li').removeClass('active');
            $(this).addClass('active');

            // Hide all panels
            $('.sub-panel').hide();

            // Show current
            $('#' + targetId).fadeIn(200);
        });
    });
</script>
