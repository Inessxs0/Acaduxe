<style>
    .nav-bar {
        background: rgba(15, 20, 40, 0.7);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .nav-logo img {
        height: 36px;
        width: auto;
        filter: drop-shadow(0 0 12px rgba(124,58,237,0.3));
    }

    .nav-link {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 10px;
        transition: all 0.2s ease;
    }
    .nav-link:hover { 
        color: #fff; 
        background: rgba(255,255,255,0.08);
    }
    .nav-link.active { 
        color: #a78bfa; 
        background: rgba(139, 92, 246, 0.15);
    }

    .nav-dropdown-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 40px;
        padding: 6px 16px 6px 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: rgba(255,255,255,0.8);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .nav-dropdown-btn:hover { 
        background: rgba(255,255,255,0.1); 
        border-color: rgba(255,255,255,0.2);
        color: #fff;
    }

    .nav-avatar {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #7c3aed, #0d9488);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        flex-shrink: 0;
    }

    .dropdown-menu {
        background: rgba(20, 25, 45, 0.95);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 8px;
        backdrop-filter: blur(20px);
        min-width: 200px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }

    .dropdown-item {
        display: block;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        transition: all 0.15s ease;
        cursor: pointer;
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        font-family: 'DM Sans', sans-serif;
    }
    .dropdown-item:hover { 
        background: rgba(255,255,255,0.08); 
        color: #fff;
    }
    .dropdown-item.danger:hover { 
        background: rgba(239,68,68,0.15); 
        color: #f87171;
    }

    .mobile-menu {
        background: rgba(10, 15, 30, 0.98);
        backdrop-filter: blur(20px);
        border-top: 1px solid rgba(255,255,255,0.08);
        padding: 20px;
    }

    .mobile-nav-link {
        display: block;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 500;
        color: rgba(255,255,255,0.6);
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .mobile-nav-link:hover, .mobile-nav-link.active { 
        background: rgba(139, 92, 246, 0.15); 
        color: #a78bfa;
    }

    .hamburger-btn {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        padding: 8px;
        cursor: pointer;
        color: rgba(255,255,255,0.6);
        transition: all 0.2s ease;
    }
    .hamburger-btn:hover { 
        background: rgba(255,255,255,0.1); 
        color: #fff;
    }
</style>

<nav x-data="{ open: false }" class="nav-bar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="nav-logo">
                    <img src="{{ asset('logoAcaduxe.png') }}" alt="Acaduxe" />
                </a>

                {{-- Nav links desktop --}}
                <div class="hidden sm:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        {{ __('Dashboard') }}
                    </a>
                </div>
            </div>

            {{-- Right side desktop --}}
            <div class="hidden sm:flex items-center gap-3">

                {{-- Language switcher --}}
                <x-language-switcher />

                {{-- User dropdown --}}
                <div class="relative" x-data="{ dropOpen: false }">
                    <button @click="dropOpen = !dropOpen" class="nav-dropdown-btn">
                        <div class="nav-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        {{ Auth::user()->name }}
                        <svg style="width:14px;height:14px;fill:currentColor;transition:transform 0.2s;" :style="dropOpen ? 'transform:rotate(180deg)' : ''" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div x-show="dropOpen" @click.outside="dropOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="dropdown-menu absolute right-0 mt-2 top-full"
                         style="display:none;">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <span>👤</span> {{ __('Profile') }}
                        </a>
                        <div style="height:1px;background:rgba(255,255,255,0.08);margin:6px 0;"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item danger">
                                <span>🚪</span> {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Hamburger mobile --}}
            <div class="sm:hidden">
                <button @click="open = !open" class="hamburger-btn">
                    <svg style="width:20px;height:20px;" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden mobile-menu">
        <a href="{{ route('dashboard') }}"
           class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            📊 {{ __('Dashboard') }}
        </a>

        <div style="height:1px;background:rgba(255,255,255,0.08);margin:16px 0;"></div>

        {{-- Language switcher mobile --}}
        <div style="padding:4px 0 12px;">
            <x-language-switcher />
        </div>

        <div style="height:1px;background:rgba(255,255,255,0.08);margin-bottom:16px;"></div>

        {{-- User info --}}
        <div style="padding:8px 16px;margin-bottom:12px;">
            <div style="font-weight:600;font-size:16px;color:#fff;">{{ Auth::user()->name }}</div>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:4px;">{{ Auth::user()->email }}</div>
        </div>

        <a href="{{ route('profile.edit') }}" class="mobile-nav-link">👤 {{ __('Profile') }}</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mobile-nav-link" style="width:100%;text-align:left;color:#f87171;">
                🚪 {{ __('Log Out') }}
            </button>
        </form>
    </div>
</nav>