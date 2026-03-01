<header class="topbar{{ request()->is('/') ? ' transparent-topbar' : '' }}">
    <nav class="nav-container">
        <a href="/" class="logo">
            @if(isset($settings) && $settings->logo)
                <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" style="height: 60px;">
            @else
                NexManage
            @endif
        </a>
        <ul class="nav-menu">
            @php
                $menuItems = \App\Models\MenuItem::getHierarchicalMenuItems();
            @endphp

            @if($menuItems && $menuItems->count())
                @php
                    $hasDoctorsInMenu = $menuItems->contains(function($item){ return $item->url === '/doctors'; });
                @endphp
                @foreach($menuItems as $menuItem)
                    @php
                        $hasChildren = isset($menuItem->children) && $menuItem->children->count() > 0;
                        $isActive = request()->is(ltrim($menuItem->url, '/')) || request()->is(ltrim($menuItem->url, '/') . '*');
                        
                        // Check if any child is active
                        $hasActiveChild = false;
                        if ($hasChildren) {
                            foreach ($menuItem->children as $child) {
                                if (request()->is(ltrim($child->url, '/')) || request()->is(ltrim($child->url, '/') . '*')) {
                                    $hasActiveChild = true;
                                    break;
                                }
                            }
                        }
                        
                        $parentActive = $isActive || $hasActiveChild;
                    @endphp
                    <li class="{{ $hasChildren ? 'dropdown' : '' }}">
                        <a href="{{ $menuItem->url }}"
                           class="{{ $parentActive ? 'active' : '' }} {{ $hasChildren ? 'dropdown-toggle' : '' }}">
                            {{ $menuItem->name }}
                            @if($hasChildren)
                                <i class="fas fa-chevron-down"></i>
                            @endif
                        </a>
                        @if($hasChildren)
                            <ul class="dropdown-menu">
                                @foreach($menuItem->children as $childItem)
                                    @php
                                        $childActive = request()->is(ltrim($childItem->url, '/')) || request()->is(ltrim($childItem->url, '/') . '*');
                                    @endphp
                                    <li>
                                        <a href="{{ $childItem->url }}" class="{{ $childActive ? 'active' : '' }}">{{ $childItem->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            @else
                {{-- Fallback menu if no menu items are configured --}}
                <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                <li><a href="/aboutus" class="{{ request()->is('aboutus') ? 'active' : '' }}">About Us</a></li>
                <li><a href="/aboutme" class="{{ request()->is('aboutme') ? 'active' : '' }}">About Me</a></li>
                <li><a href="/portfolio" class="{{ request()->is('portfolio*') ? 'active' : '' }}">Portfolio</a></li>
                <li><a href="/doctors" class="{{ request()->is('doctors*') ? 'active' : '' }}">Doctors</a></li>
                <li><a href="/service" class="{{ request()->is('service') ? 'active' : '' }}">Services</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle">Pages <i class="fas fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="/insurance">Insurance</a></li>
                        <li><a href="/blog">Blog</a></li>
                        <li><a href="/video">Video</a></li>
                        <li><a href="/gallery">Image Gallery</a></li>
                        <li><a href="/testimonial">Testimonial</a></li>
                        <li><a href="/case-study">Case Study</a></li>
                        <li><a href="/pricing">Pricing</a></li>
                        <li><a href="/product">Product</a></li>
                    </ul>
                </li>
                <li><a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
            @endif

            {{-- Language dropdown (always visible) --}}
            <li class="dropdown language-dropdown">
                <a href="#" class="dropdown-toggle">
                    <i class="fas fa-globe"></i> EN <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a href="#" data-lang="en">English</a></li>
                </ul>
            </li>
        </ul>
        <button class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
</header>

{{-- No Blade condition here; JS will detect home page --}}
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname === "/") {
      const header = document.querySelector('.topbar');
      window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
          header.classList.add('scrolled');
          header.classList.remove('transparent-topbar');
        } else {
          header.classList.remove('scrolled');
          header.classList.add('transparent-topbar');
        }
      });
    }
  });
</script>
