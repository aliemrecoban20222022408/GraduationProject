<!-- Topbar Start -->
<div class="container-fluid px-5 d-none border-bottom d-lg-block">
    <div class="row gx-0 align-items-center">
        <div class="col-lg-4 text-center text-lg-start mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="#" class="text-muted me-2"> Help</a><small> / </small>
                <a href="#" class="text-muted mx-2"> Support</a><small> / </small>
                <a href="#" class="text-muted ms-2"> Contact</a>

            </div>
        </div>
        <div class="col-lg-4 text-center d-flex align-items-center justify-content-center">
            <small class="text-dark">Call Us:</small>
            <a href="tel:05418737315" class="text-muted">05418737315</a>
        </div>

        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center gap-2" style="height: 45px;">
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm rounded-pill px-3">Log in</a>
                <a href="{{ route('profile') }}" class="btn btn-primary btn-sm rounded-pill px-3">User Profile</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Log out</button>
                </form>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm rounded-pill px-3">Register</a>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid px-5 py-4 d-none d-lg-block">
    <div class="row gx-0 align-items-center text-center">
        <div class="col-md-4 col-lg-3 text-center text-lg-start">
            <div class="d-inline-flex align-items-center">
                <a href="{{ route('homepage') }}" class="navbar-brand p-0">
                    <img src="{{ asset('img/intergsm-logo.png') }}" alt="Inter GSM" style="height: 112px; width: auto;">
                </a>
            </div>
        </div>
        <div class="col-md-4 col-lg-6 text-center">
            <div class="position-relative ps-4">
                <form action="{{ route('search') }}" method="GET" class="d-flex border rounded-pill">
                    <input class="form-control border-0 rounded-pill w-100 py-3"
                           type="search"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Search Looking For?"
                           required>
                    <select name="category_id"
                            class="form-select text-dark border-0 border-start rounded-0 p-3"
                            style="width: 200px;">
                        <option value="">All Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary rounded-pill py-3 px-5" style="border: 0;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="col-md-4 col-lg-3 text-center text-lg-end">
            <div class="d-inline-flex align-items-center">
                <a href="{{ route('cart.index') }}" class="text-muted d-flex align-items-center justify-content-center">
                    <span class="rounded-circle btn-md-square border"><i class="fas fa-shopping-cart"></i></span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar & Hero Start -->
<div class="container-fluid nav-bar p-0">
    <div class="row gx-0 bg-primary px-5 align-items-center">
        <div class="col-lg-3 d-none d-lg-block">
            <nav class="navbar navbar-light position-relative" style="width: 250px;">
                <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                        data-bs-toggle="collapse" data-bs-target="#allCat">
                    <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                </button>
                <div class="collapse navbar-collapse rounded-bottom" id="allCat" style="max-height: 70vh; overflow-y: auto;">
                    <div class="navbar-nav ms-auto py-0">
                        @include('home.partials.category-menu')
                    </div>
                </div>
            </nav>
        </div>
        <div class="col-12 col-lg-9">
            <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                <a href="" class="navbar-brand d-block d-lg-none">
                    <h1 class="display-5 text-secondary m-0"><i
                            class="fas fa-shopping-bag text-white me-2"></i>Electro</h1>
                    <!-- <img src="{{ asset('img/logo.png') }}" alt="Logo"> -->
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars fa-1x"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="{{ route('homepage') }}"
                           class="nav-item nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}">Home</a>
                        <a href="{{ route('aboutus') }}"
                           class="nav-item nav-link {{ request()->routeIs('aboutus') ? 'active' : '' }}">About Us</a>
                        <a href="{{ route('references') }}"
                           class="nav-item nav-link {{ request()->routeIs('references') ? 'active' : '' }}">References</a>
                        <a href="{{ route('faq') }}"
                           class="nav-item nav-link {{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
                        <a href="{{ route('contact') }}"
                           class="nav-item nav-link me-2 {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                        <div class="nav-item dropdown d-block d-lg-none mb-3">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">All Category</a>
                            <div class="dropdown-menu m-0">
                                @include('home.partials.category-menu')
                            </div>
                        </div>
                    </div>
                    <a href="tel:05418737315"
                       class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i
                            class="fa fa-mobile-alt me-2"></i> 05418737315</a>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- Navbar & Hero End -->
