<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BILUS FEST</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/bilus-fest-logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4F46E5;
            --secondary: #7C3AED;
            --accent: #F59E0B;
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --text: #0F172A;
            --muted: #64748B;
            --border: rgba(148, 163, 184, 0.18);
            --shadow-soft: 0 20px 50px rgba(15, 23, 42, 0.07);
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(124, 58, 237, 0.10), transparent 24%),
                linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
            color: var(--text);
            padding-top: 104px;
        }

        .site-navbar {
            position: fixed;
            inset: 0 0 auto 0;
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.25s ease;
        }

        .site-navbar.scrolled {
            background: rgba(248, 250, 252, 0.74);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
            box-shadow: 0 10px 34px rgba(15, 23, 42, 0.05);
        }

        .nav-shell {
            padding: 0.55rem 0.8rem;
            border-radius: 22px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            color: var(--text);
            text-decoration: none;
        }

        .brand:hover {
            color: var(--text);
        }

        .brand-logo {
            height: 58px;
            width: 58px;
            display: block;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 14px 26px rgba(15, 23, 42, 0.10);
        }

        .brand-text {
            display: inline-flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-name {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.07em;
            color: #0F172A;
        }

        .brand-subtitle {
            margin-top: 0.18rem;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: #6366F1;
        }

        .nav-link-custom {
            color: rgba(15, 23, 42, 0.76);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            color: var(--primary);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border: 0;
            border-radius: 14px;
            padding: 0.82rem 1.25rem;
            font-weight: 700;
            box-shadow: 0 14px 28px rgba(79, 70, 229, 0.20);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary-custom:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 20px 36px rgba(79, 70, 229, 0.24);
        }

        .btn-light-custom {
            background: rgba(255, 255, 255, 0.92);
            color: var(--text);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 14px;
            padding: 0.82rem 1.25rem;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        }

        .btn-light-custom:hover {
            color: var(--primary);
        }

        .page-shell {
            padding-bottom: 3rem;
        }

        .surface-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow-soft);
        }

        .pagination-shell {
            display: flex;
            justify-content: center;
            margin-top: 1.4rem;
        }

        .pagination-shell .pagination {
            margin-bottom: 0;
            padding: 0.35rem;
            gap: 0.35rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.06);
            flex-wrap: wrap;
            align-items: center;
        }

        .pagination-shell .page-item {
            margin: 0;
        }

        .pagination-shell .page-link {
            min-width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px !important;
            border: 1px solid transparent;
            color: #475569;
            font-weight: 700;
            padding: 0 0.95rem;
            background: transparent;
            box-shadow: none;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }

        .pagination-shell .page-link:hover {
            background: rgba(79, 70, 229, 0.08);
            color: #3730A3;
            transform: translateY(-1px);
        }

        .pagination-shell .page-item.active .page-link {
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            color: #fff;
            box-shadow: 0 12px 24px rgba(79, 70, 229, 0.22);
        }

        .pagination-shell .page-item.disabled .page-link {
            color: #CBD5E1;
            background: rgba(248, 250, 252, 0.9);
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 92px;
            }

            .site-navbar {
                padding: 0.8rem 0;
            }
        }

        .dropdown-item:hover {
            background-color: #F1F5F9;
        }
        .dropdown-item:active {
            background-color: var(--primary);
            color: #fff !important;
        }
    </style>
</head>

<body>
<nav class="site-navbar" id="siteNavbar">
    <div class="container">
        <div class="nav-shell d-flex align-items-center justify-content-between">
            <a class="brand" href="{{ route('landing') }}">
                <img src="{{ asset('images/bilus-fest-logo.png') }}" alt="Bilus Fest" class="brand-logo">
                <span class="brand-text">
                    <span class="brand-name">BILUS FEST</span>
                    <span class="brand-subtitle">E-Ticketing</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-3 gap-lg-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a class="nav-link-custom {{ request()->routeIs('admin.events.*') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">Event</a>
                        <a class="nav-link-custom d-none d-md-inline-flex {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}" href="{{ route('admin.tickets.index') }}">Tiket</a>
                        <a class="nav-link-custom d-none d-md-inline-flex {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a>
                    @else
                        <a class="nav-link-custom {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">Dashboard</a>
                        <a class="nav-link-custom {{ request()->routeIs('user.events.*') ? 'active' : '' }}" href="{{ route('user.events.index') }}">Event</a>
                        <a class="nav-link-custom {{ request()->routeIs('user.orders.*') ? 'active' : '' }}" href="{{ route('user.orders.index') }}">Pesanan</a>
                    @endif

                    <div class="dropdown">
                        <button class="btn btn-light-custom d-inline-flex align-items-center justify-content-center" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 48px; height: 48px; padding: 0;" title="Akun Saya">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="profileDropdown" style="border-radius: 16px; min-width: 200px; padding: 0.6rem;">
                            <li class="px-3 py-2 border-bottom" style="border-color: rgba(148, 163, 184, 0.08) !important;">
                                <div style="font-weight: 700; color: #0F172A; font-size: 0.94rem;">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ auth()->user()->email }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 mt-2 px-3 py-2" href="{{ route('profile.edit') }}" style="border-radius: 10px; font-weight: 600; color: #475569; font-size: 0.92rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.43l-1.003.828c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.43l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 0 1 0-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.645-.869l.214-1.28Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    Pengaturan Profil
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout', absolute: false) }}" class="mb-0">
                                    @csrf
                                    <button class="dropdown-item d-flex align-items-center gap-2 px-3 py-2 text-danger" type="submit" style="border-radius: 10px; font-weight: 600; font-size: 0.92rem;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="nav-link-custom" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary-custom" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="page-shell">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const navbar = document.getElementById('siteNavbar');

function updateNavbarState() {
    if (window.scrollY > 18) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
}

document.querySelectorAll('.delete-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Yakin hapus data?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});

updateNavbarState();
window.addEventListener('scroll', updateNavbarState, { passive: true });
</script>

@yield('scripts')
</body>
</html>
