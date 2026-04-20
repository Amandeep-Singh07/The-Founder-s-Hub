{{-- Main layout template used across the application views --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Founder's Hub</title>
    <!-- Modern Font Pairings: Plus Jakarta Sans (Headers) & Inter (Body) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-brand">The Founder's Hub</a>
        <div class="nav-links">
            <form action="{{ route('home') }}" method="GET" style="display:inline-flex; align-items:center; margin-right: 1rem;">
                <input type="text" name="search" placeholder="Search videos..." value="{{ request('search') }}" class="form-control" style="padding: 0.5rem 1rem; border-radius: 99px; width: 220px; font-size: 0.9rem; background: rgba(255,255,255,0.8); color: var(--text-main); border: 1px solid var(--border); box-shadow: none;">
            </form>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">Explore</a>
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a>
            <div style="width: 1px; height: 24px; background: var(--border); margin: 0 0.5rem;"></div>
            @auth
                <span style="font-size: 0.9rem; font-weight: 500; color: var(--text-main);">Hi, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="margin-left: 0.5rem;">Log Out</button>
                </form>
                <a href="{{ route('videos.create') }}" class="btn" style="margin-left: 0.5rem;">+ Submit Video</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary" style="margin-left: 0.5rem;">Log In</a>
                <a href="{{ route('register') }}" class="btn" style="margin-left: 0.5rem;">Sign Up</a>
            @endauth
        </div>
    </nav>

    <div class="app-wrapper">
        <aside class="sidebar">
            <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                Home
            </a>
            <a href="{{ route('explore') }}" class="sidebar-link {{ request()->routeIs('explore') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Trending
            </a>
            <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Categories
            </a>
            <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid var(--border);">
            <a href="{{ route('videos.create') }}" class="sidebar-link">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                Submit Video
            </a>
        </aside>
        
        <main class="main-content">
            <div class="container">
                @if(session('success'))
                    <div class="alert-success reveal">
                        {{ session('success') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scroll Animation Observer Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observerOptions = {
                root: null,
                rootMargin: "0px",
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        // Optional: observer.unobserve(entry.target); 
                        // Leaving it observed allows re-triggering, 
                        // but generally we just want it to trigger once.
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const revealElements = document.querySelectorAll('.reveal');
            revealElements.forEach(el => observer.observe(el));
            
            // Immediately reveal items firmly in viewport on load
            setTimeout(() => {
                revealElements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if(rect.top < window.innerHeight) {
                        el.classList.add('active');
                    }
                });
            }, 50);
        });
    </script>
</body>
</html>
