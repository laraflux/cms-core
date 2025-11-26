<!-- Sidebar Start -->
<div class="res-sidebar-sign">
    <span class="sidebar-arrow">
    </span>
</div>
<div class="sidebar">
    <div class="sidebar-wrapper">
        <div class="sidebar-brand text-center py-3">
            <a href="{{ route('admin.dashboard') }}" class="d-inline-block">
                @php
                    $logoSrc = load_image(file_by_id(get_option('dark_bg_logo')));
                    if (empty($logoSrc)) {
                        $logoSrc = asset('assets/global/logo/logo.png');
                    }
                @endphp
                <img src="{{ $logoSrc }}" alt="Logo" style="max-height: 42px; width: auto;" />
            </a>
        </div>
        <div class="sidebar-menu-area">
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="{{ menuActive('admin.dashboard')[0] }}">
                        <i class="fas fa-home"></i>
                        <span class="sidebar-menu-title">@lang('Dashboard')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.addon.index') }}" class="{{ menuActive('admin.addon*')[0] }}">
                        <i class="fas fa-puzzle-piece"></i>
                        <span class="sidebar-menu-title">@lang('Addon Manager')</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.theme.list') }}" class="{{ menuActive('admin.theme.list*')[0] }}">
                        <i class="fas fa-puzzle-piece"></i>
                        <span class="sidebar-menu-title">@lang('Themes')</span>
                    </a>
                </li>


                @php
                    $menus = \LaraFlux\CmsCore\Lib\Admin\Sidenav::sortedMenus();
                @endphp
                @foreach ($menus as $menu)
                    @if(!@$menu['is_divider'])
                    <li class="sidebar-menu-item @if(@$menu['submenus']) has-child-menu @endif">
                        <a href="{{ @$menu['route'] ? !@$menu['route_param'] ? route($menu['route']) : route($menu['route'],$menu['route_param']) : '#'}}" class="{{ menuActive(@$menu['route'] ? @$menu['route'] : @$menu['menu_active'])[0] }}">
                            @php
                                echo $menu['icon']
                            @endphp
                            <span class="sidebar-menu-title">{{ __($menu['name']) }}</span>
                            @if(@$menu['badge']) @php echo $menu['badge'] @endphp @endif
                            @if(@$menu['submenus'])
                            <span class="fa-arrow"></span>
                            @endif
                        </a>
                        @if(@$menu['submenus'])
                        <div class="sidebar-child-menu {{ menuActive(@$menu['menu_active'])[1] }}">
                            <ul>
                            @foreach($menu['submenus'] as $submenu)
                            <li class="sidebar-menu-item">
                                <a href="@if(!@$submenu['route_param']){{ route($submenu['route']) }} @else {{ route($submenu['route'],$submenu['route_param']) }} @endif" class="{{ menuActive($submenu['route'])[0] }}">
                                <span class="sidebar-menu-title"><i class="fas fa-caret-right me-0"></i> @lang($submenu['name'])</span>
                                @php
                                    echo @$submenu['badge'] ?? '';
                                @endphp
                                </a>
                            </li>
                            @endforeach
                            </ul>
                        </div>
                        @endif
                    </li>
                    @else
                    <li class="text-white nav-section">@lang($menu['name'])</li>
                    @endif
                @endforeach
                <li class="sidebar-menu-item has-child-menu">
                    <a href="#" class="{{ menuActive('admin.account.*')[0] }}">
                        <i class="fas fa-user-cog"></i>
                        <span class="sidebar-menu-title">@lang('Account')</span>
                        <span class="fa-arrow"></span>
                    </a>
                    <div class="sidebar-child-menu {{ menuActive('admin.account.*')[1] }}">
                        <ul>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('admin.account.profile.edit') }}" class="{{ menuActive('admin.account.profile.edit')[0] }}">
                                    <span class="sidebar-menu-title"><i class="fas fa-id-badge me-0"></i> @lang('Profile')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item">
                                <a href="{{ route('admin.account.password.edit') }}" class="{{ menuActive('admin.account.password.edit')[0] }}">
                                    <span class="sidebar-menu-title"><i class="fas fa-key me-0"></i> @lang('Change Password')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.logout') }}">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="sidebar-menu-title">@lang('Logout')</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Sidebar End
