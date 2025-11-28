<div class="header_area " id="header_contents">
                <div class="header_boxed style_four">
                <div class="row">
                    <div class="auto-container">
                        <div class="top_bar style_one">
                            <div class="col-lg-12">
                            <div class="top_inner">
                                <div class="left_side common_css">
                                    <!-- <div class="contntent address">
                                        <i class="icon-placeholder"></i>
                                        <div class="text">
                                        <span>61W Business Str Hobert, LA </span>
                                        </div>
                                    </div> -->
                                    <div class="contntent email">
                                        <i class="icon-email"></i>
                                        <div class="text">
                                            @php
                                            $email = \App\Models\SiteDetails::where('key', 'email')->first();
                                            @endphp
                                            <a href="mailto:{{$email->value}}">{{$email->value}}</a>
                                        </div>
                                    </div>
                                    <div class="contntent phone">
                                        <i class="icon-phone-call"></i>
                                        <div class="text">
                                        @php
                                        $phone_number = \App\Models\SiteDetails::where('key', 'phone_number')->first();
                                        @endphp
                                            <a href="tel:{{$phone_number->value}}">{{$phone_number->value}}</a>
                                        </div>
                                    </div>
                                    <div class="contntent phone">
                                        <i class="icon-phone-call"></i>
                                        <div class="text">
                                        @php
                                        $landline_number = \App\Models\SiteDetails::where('key', 'landline_number')->first();
                                        @endphp
                                            <a href="tel:{{$landline_number->value}}">{{$landline_number->value}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="right_side common_css">
                                    <div class="contntent media">
                                        <div class="text">
                                        @php
                                        $whatsapp_number = \App\Models\SiteDetails::where('key', 'whatsapp_number')->first();
                                        @endphp
                                            <a href="https://wa.me/{{ $whatsapp_number->value }}" target="_blank" rel="nofollow">
                                            <i class="fa fa-whatsapp"></i>
                                            </a>
                                            @php
                                            $facebook = \App\Models\SiteDetails::where('key', 'facebook_url')->first();
                                            @endphp
                                            <a href="{{$facebook->value}}" target="_blank" rel="nofollow">
                                            <i class="fa fa-facebook"></i>
                                            </a>
                                            @php
                                            $instagram = \App\Models\SiteDetails::where('key', 'instagram_url')->first();
                                            @endphp
                                            <a href="{{$instagram->value}}" target="_blank" rel="nofollow">
                                            <i class="fa fa-instagram"></i>
                                            </a>
                                            <a href="mailto:{{$email->value}}" target="_blank" rel="nofollow">
                                            <i class="fa fa-envelope"></i>
                                            </a>
                                        <!-- <a href="#" target="_blank" rel="nofollow">
                                            <i class="fa fa-skype"></i>
                                        </a>
                                        <a href="#" target="_blank" rel="nofollow">
                                            <i class="fa fa-telegram"></i>
                                        </a> -->
                                        </div>
                                    </div>
                                    <div class="contntent button">
                                        <a href="{{route('contact')}}"  rel="nofollow" class="theme-btn one"> Get In Touch <i
                                            class="icon-right-arrow-1"></i> </a>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                        <header class="header header_default style_four get_sticky_header">
                            <div class="auto-container">
                            <div class="row align-items-center">
                                <div class="col-lg-2 col-md-9 col-sm-9 col-xs-9 logo_column">
                                    <div class="header_logo_box">
                                        <a href="{{ route('home') }}" class="logo navbar-brand">
                                        <img src="{{ asset('front/assets/images/logo-tasheel.png') }}" alt="Tasheel Elementor"
                                            class="logo_default">
                                        <img src="{{ asset('front/assets/images/logo-tasheel.png') }}" alt="Tasheel Elementor"
                                            class="logo__sticky">
                                        </a>
                                    </div>
                                </div>
                                <div class="col-lg-10 col-md-3 col-sm-3 col-xs-3 menu_column">
                                    <div class="navbar_togglers hamburger_menu">
                                        <span class="line"></span>
                                        <span class="line"></span>
                                        <span class="line"></span>
                                    </div>
                                    <div class="header_content_collapse">
                                        <div class="header_menu_box">
                                        <div class="navigation_menu">
                                            <ul id="myNavbar" class="navbar_nav">
                                                <li
                                                    class="menu-item active nav-item">
                                                    <a href="{{ route('home') }}" class="nav-link">
                                                    <span>Home</span>
                                                    </a>
                                                </li>
                                                <li
                                                    class="menu-item nav-item">
                                                    <a href="{{ route('aboutus') }}" class="nav-link">
                                                    <span>About Us</span>
                                                    </a>
                                                </li>
                                                <li
                                                    class="menu-item nav-item">
                                                    <a href="{{ route('services') }}" class="nav-link">
                                                    <span>Our Services</span>
                                                    </a>
                                                </li>
                                                <li
                                                    class="menu-item nav-item">
                                                    <a href="{{ route('faq') }}" class="nav-link">
                                                    <span>FAQs</span>
                                                    </a>
                                                </li>
                                                <li
                                                    class="menu-item nav-item track-no-mob">
                                                    <a href="{{ route('trackstatus') }}" class="nav-link">
                                                    <span>Track Status</span>
                                                    </a>
                                                </li>
                                                <li
                                                    class="menu-item nav-item">
                                                    <a href="{{route('contact')}}" class="nav-link">
                                                    <span>Contact Us</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        </div>
                                        <div class="header_right_content">
                                        <ul>
                                            <!-- <li>
                                                <button type="button" class="search-toggler"><i
                                                    class="icon-search"></i></button>
                                            </li> -->
                                            <li>
                                                <a href="{{ route('trackstatus') }}">
                                                <button type="button" class="theme-btn one">
                                                    Track Status
                                                    <i class="icon-right-arrow ms-2"></i>
                                                </button>
                                            </a>
                                            </li>
                                            <!-- <li>
                                                <button type="button" class="contact-toggler"><i
                                                    class="icon-key"></i></button>
                                            </li> -->
                                        </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </header>
                    </div>
                </div>
                </div>
            </div>