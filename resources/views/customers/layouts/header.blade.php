<!-- Top Header -->
<div class="dashboard_top_header py-3 px-4 bg-light border-bottom">
    <div class="d-flex justify-content-between align-items-center">
        <div class="dashboard_title">
            <h3 class="mb-0">My Panel</h3>
        </div>

        <div class="profile_widget position-relative">
            <div class="d-flex align-items-center profile-toggle" style="cursor: pointer;">
                <div class="me-2 text-end">
                    <h5 class="mb-0">{{ auth('customer')->user()->name ?? '' }}</h5>
                    <small class="text-muted">Customer</small>
                </div>
                <div class="img rounded-circle overflow-hidden" style="width: 40px; height: 40px;">
                    <img src="{{ auth('customer')->user()->photo ?? userPhoto() }}" alt="Profile"
                         class="w-100 h-100 object-fit-cover">
                </div>
            </div>

            <div class="hover_dropdown_menu shadow rounded position-absolute bg-white end-0 mt-2 d-none">
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('customer.profile.details') }}"><i class="fa-solid fa-user me-2"></i> Profile</a></li>
                    <li><a href="{{ route('customer.profile.details') }}"><i class="fa-regular fa-pen-to-square me-2"></i> Edit Profile</a></li>
                    <li><a href="{{ route('customer.profile.change.password') }}"><i class="fa-solid fa-lock me-2"></i> Change Password</a></li>
                    <li><a href="{{ route('customer.logout') }}"><i class="fa-solid fa-right-from-bracket me-2"></i> Log out</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
