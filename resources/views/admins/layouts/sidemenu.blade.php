@php
$menus = App\Models\Module::with(['childrens' => function ($query) {
    $query->where('status', 'Active')->whereNull('deleted_at');
}])
    ->whereNull('deleted_at')
    ->where('status', 'Active')
    ->whereNull('parent_id')
    ->orderBy('sorting', 'asc')
    ->select('id', 'name', 'icon', 'route', 'permission_name')
    ->get();

@endphp
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow menu-dark" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto"><a class="navbar-brand" href="{{route('admin.dashboard')}}"><span class="brand-logo">
                        <img src="{{$siteInfo->logo??null}}" alt="{{$siteInfo->name??null}}">
                    </span>
                </a></li>
            <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse"><i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i><i class="d-none d-xl-block collapse-toggle-icon font-medium-4  text-primary" data-feather="disc" data-ticon="disc"></i></a></li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
    @foreach($menus as $key=>$menu)
      {{--  @if(auth('admin')->user()->can($menu->permission_name))
        --}}
            @php
                $hasChild=($menu->childrens->count()>0);
            @endphp
            <li class="nav-item @if($hasChild) getActiveMenuClass($menu->route) @endif">
                <a class="d-flex align-items-center" href="@php echo (!$hasChild && !is_null($menu->route)) ? route($menu->route):'#' @endphp">
                @if(!is_null($menu->icon))
                    <i data-feather="{{$menu->icon}}"></i>
                @endif
                    <span class="menu-title text-truncate" data-i18n="{{$menu->name}}">{{$menu->name}}</span>
                </a>
                @if($hasChild)
                <ul class="menu-content">
                    @foreach($menu->childrens as $key=>$childMenu)
                     {{--
                    @if(auth('admin')->user()->can($childMenu->permission_name))
                     --}}
                        <li class="{{getActiveMenuClass($childMenu->route)}}">
                                <a class="d-flex align-items-center" href="{{ (!is_null($childMenu->route)) ? route($childMenu->route):'#'}}">
                                @if(!is_null($childMenu->icon))
                                    <i data-feather="{{$childMenu->icon}}"></i>
                                @endif
                                    <span class="menu-item text-truncate" data-i18n="{{$childMenu->name}}">{{$childMenu->name}}</span>
                                </a>
                            </li>
                    {{--
                        @endif
                    --}}
                    @endforeach
                </ul>
                @endif
            </li>
      {{--  @endif
      --}}
    @endforeach

        </ul>
    </div>
</div>
