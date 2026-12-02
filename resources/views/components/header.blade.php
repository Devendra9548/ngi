@php $site = new \App\Services\HomeCms(); @endphp
<header class="topbar">
    <div class="container-fluid">
        <div class="row py-1">
            <div class="col-6 d-flex align-items-center">
                <div class="social-info social-info-left d-flex">
                    <div class="icon-box me-3">
                        <a href="tel:{{ preg_replace('/[^0-9+]/','',$site->get('global','phone','')) }}" class="d-flex align-items-center">
                            <i class="fa-solid fa-phone-volume me-1"></i>
                            <p class="">{{ $site->get('global','phone','+91 91273 65136') }}</p>
                        </a>
                    </div>
                    <div class="icon-box">
                        <a href="mailto:{{ $site->get('global','email','') }}" class="d-flex align-items-center">
                            <i class="fa-regular fa-envelope me-1"></i>
                            <p>{{ $site->get('global','email','info@nextgenimpact.com') }}</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="social-info social-info-right d-flex justify-content-end">
                    <div class="social-icons me-3"><a href="{{ $site->get('global','instagram','#') }}"><i class="fa-brands fa-instagram"></i></a></div>
                    <div class="social-icons"><a href="{{ $site->get('global','youtube','#') }}"><i class="fa-brands fa-youtube"></i></a></div>
                </div>
            </div>
        </div>
    </div>
</header>
<header class="ds-header">
    <div class="container-fluid">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="col-5 col-md-2">

                <div class="logo text-start">
                    <a href="/">
                        <img src="/assets/imgs/NGI-Logo.webp" alt="NextGen Impact Logo" width="170px"
                            class="text-center" fetchpriority="high" loading="eager" decoding="async">
                    </a>
                </div>
            </div>
            <div class="col-7 col-md-10">
                <nav class="navb" id="mbnav">
                    <ul class="d-flex justify-content-end align-items-center m-0 p-0" style="list-style:none">
                        <li><a href="{{route('homepage')}}"
                                class="{{ request()->routeIs('homepage') ? 'active' : '' }}">Home</a></li>
                        <li class="p-menu" id="pmenu"><a href="{{route('about')}}"
                                class="menu-toggle">About Us
                                <i id="uparrow" class="fa-solid fa-chevron-down darrow" style="font-size:12px"></i></a>
                            <div class="submenu sub-p-1" id="submenu">
                                <ul class="m-0 p-0" style="list-style:none">
                                    <li><a href="{{route('about')}}">Our Story</a></li>
                                    <li><a href="{{route('about')}}/#WhatWeDeliver">What We Deliver</a></li>
                                    <li><a href="{{route('about')}}/#ProjectReach">Project Reach</a></li>
                                    <li><a href="{{route('about')}}/#HowWeimplemented">How We implemented</a></li>
                                    <li><a href="{{route('impact')}}">Our Impact</a></li>
                                    <li><a href="{{route('ourTeam')}}">Our Team</a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="p-menu" id="pmenu"><a href="{{route('ourWork')}}"
                                class="menu-toggle">Our Work
                                <i id="uparrow" class="fa-solid fa-chevron-down darrow" style="font-size:12px"></i></a>
                            <div class="submenu sub-p-1" id="submenu">
                                <ul class="m-0 p-0" style="list-style:none">
                                    <li><a href="{{route('ourWork')}}">Chuharpur Khadar</a></li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="{{route('gallery')}}">Gallery</a></li>
                        {{--
                        <li class="p-menu" id="pmenu"><a href="{{route('gallery')}}"
                                class="menu-toggle">Gallery
                                <i id="uparrow" class="fa-solid fa-chevron-down darrow" style="font-size:12px"></i></a>
                            <div class="submenu sub-p-1" id="submenu">
                                <ul class="m-0 p-0" style="list-style:none">
                                    <li><a href="{{route('gallery')}}">Image Gallery</a></li>
                                    <li><a href="{{route('videoGallery')}}">Video Gallery</a></li>
                                </ul>
                            </div>
                        </li>
                        --}}
                        <li><a href="{{route('blog')}}">Blogs</a></li>
                        <li><a href="{{route('contact')}}">Contact Us</a></li>
                        <li><a href="{{ $site->get('global','donate_link','javascript:void(0)') }}" class="globalbtn">Donate Now <i class="fa-solid fa-angles-right"></i></a></li>
                    </ul>

                </nav>
                <div class="text-end pe-md-2" id="menuburgar"><a href="javascript:void(0)">
                    <img src="/assets/imgs/menu-bar.png" alt="menu-bar" width="35px">
                </a></div>
                <div id="closeiconmenu" class="text-end closeiconmenu"><a href="javascript:void(0)"><img src="/assets/imgs/close.png" alt="menu-bar" width="35px"></a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const closeBtn = document.querySelector('.closeiconmenu');
  const menuBtn  = document.querySelector('#menuburgar');
  const mobNav   = document.querySelector('#mbnav');

  if (!closeBtn || !menuBtn || !mobNav) return;

  closeBtn.addEventListener('click', function (event) {
    event.preventDefault();
    mobNav.style.display = 'none';
    closeBtn.style.display = 'none';
    menuBtn.style.display = 'block';
  });

  menuBtn.addEventListener('click', function (event) {
    event.preventDefault();
    mobNav.style.display = 'block';
    menuBtn.style.display = 'none';
    closeBtn.style.display = 'block';
  });
});


document.querySelectorAll(".menu-toggle").forEach(function(toggle) {

    toggle.addEventListener("click", function(e) {
        e.preventDefault();

        const parent = this.parentElement;
        const submenu = parent.querySelector(".submenu");
        const arrow = this.querySelector(".darrow");

        // Close other menus
        document.querySelectorAll(".p-menu").forEach(function(item) {
            if (item !== parent) {
                item.querySelector(".submenu").style.display = "none";

                const otherArrow = item.querySelector(".darrow");
                if (otherArrow) {
                    otherArrow.classList.remove("drotate");
                }
            }
        });

        // Toggle current menu
        if (submenu.style.display === "block") {
            submenu.style.display = "none";
            arrow.classList.remove("drotate");
        } else {
            submenu.style.display = "block";
            arrow.classList.add("drotate");
        }

    });

});

document.addEventListener('DOMContentLoaded', function () {
  // Sirf mobile (max-width: 768px) par chalega
  if (!window.matchMedia('(max-width: 768px)').matches) return;

  const mobNav   = document.querySelector('#mbnav');
  const closeBtn = document.querySelector('.closeiconmenu');
  const menuBtn  = document.querySelector('#menuburgar');

  if (!mobNav) return;

  document.querySelectorAll('#mbnav a[href*="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      const url = new URL(this.href, window.location.href);
      const samePage = url.pathname.replace(/\/$/, '') === window.location.pathname.replace(/\/$/, '');

      // menu band karo
      mobNav.style.display = 'none';
      if (closeBtn) closeBtn.style.display = 'none';
      if (menuBtn)  menuBtn.style.display  = 'block';
      document.body.style.overflow = '';
      document.documentElement.style.overflow = '';

      // agar already same page par hain to khud scroll karo
      if (samePage && url.hash) {
        const target = document.querySelector(url.hash);
        if (target) {
          e.preventDefault();
          setTimeout(function () {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            history.pushState(null, '', url.hash);
          }, 50);
        }
      }
    });
  });
});
</script>