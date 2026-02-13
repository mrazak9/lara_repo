<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - INABA Repository</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        :root {
            --dash-bg: #f4f7fb;
            --dash-surface: #ffffff;
            --dash-border: #e6ebf2;
            --dash-primary: #0b3a67;
            --dash-primary-soft: #e7eef6;
            --dash-text: #0f1f33;
            --dash-muted: #5d6b7d;
        }

        body.dashboard-body {
            background: var(--dash-bg);
            color: var(--dash-text);
        }

        .dashboard-sidebar {
            background: linear-gradient(180deg, #0b3a67 0%, #082b4d 100%);
            color: #dbe7f3;
        }

        .dashboard-sidebar .sidebar-title {
            color: #fff;
            letter-spacing: 0.2px;
        }

        .dashboard-sidebar .nav-link {
            color: #d0dfef;
            border-radius: 10px;
            padding: 0.5rem 0.65rem;
            margin-bottom: 0.15rem;
            transition: all 0.15s ease-in-out;
        }

        .dashboard-sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .dashboard-sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-weight: 600;
        }

        .dashboard-sidebar .sidebar-section {
            color: #9fb7d0;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-top: 0.8rem;
            margin-bottom: 0.25rem;
            padding-inline: 0.65rem;
        }

        .dashboard-main {
            min-height: 100vh;
        }

        .dashboard-topbar {
            background: var(--dash-surface);
            border: 1px solid var(--dash-border);
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
        }

        .dashboard-role-badge {
            background: var(--dash-primary-soft);
            color: var(--dash-primary);
            border: 1px solid #cfdced;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .dashboard-page-title {
            margin-bottom: 0.2rem;
            font-weight: 650;
            letter-spacing: 0.1px;
        }

        .dashboard-page-subtitle {
            color: var(--dash-muted);
            margin-bottom: 0;
        }

        .card.shadow-sm {
            border: 1px solid var(--dash-border);
            box-shadow: 0 2px 10px rgba(11, 58, 103, 0.06) !important;
            border-radius: 12px;
        }

        .table > :not(caption) > * > * {
            border-color: var(--dash-border);
        }

        .table thead.table-light th {
            background: #f8fafc;
            color: #3b4c63;
            font-size: 0.8rem;
            letter-spacing: 0.02em;
        }

        .form-actions {
            border-top: 1px solid var(--dash-border);
            margin-top: 0.5rem;
            padding-top: 0.85rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }

        .form-actions .btn {
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .table-empty {
            text-align: center;
            color: var(--dash-muted);
            padding: 1.25rem 1rem;
        }

        .table-empty strong {
            color: var(--dash-text);
            display: block;
            margin-bottom: 0.2rem;
        }
    </style>
    @yield('head')
</head>
<body class="dashboard-body">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="dashboard-sidebar col-md-3 col-lg-2 p-0">
            <div class="p-3 border-bottom">
                <h1 class="sidebar-title h6 mb-0">INABA Dashboard</h1>
            </div>
            <nav class="nav flex-column p-2">
                @php($role = auth()->user()?->role?->value)
                <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.index') }}">Dashboard</a>
                @if (in_array($role, ['depositor', 'admin_perpus', 'super_admin'], true))
                    <a class="nav-link {{ request()->routeIs('dashboard.deposits.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.deposits.index') }}">My Deposits</a>
                @endif
                @if (in_array($role, ['reviewer', 'admin_perpus', 'super_admin'], true))
                    <a class="nav-link {{ request()->routeIs('dashboard.review.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.review.index') }}">Review Queue</a>
                @endif
                @if (in_array($role, ['admin_perpus', 'super_admin'], true))
                    <a class="nav-link {{ request()->routeIs('dashboard.records.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.records.index') }}">Manage Records</a>

                    <div class="sidebar-section">Admin</div>
                    <a class="nav-link {{ request()->routeIs('dashboard.admin.users.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.admin.users.index') }}">Users & Roles</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.admin.units.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.admin.units.index') }}">Units</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.admin.subjects.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.admin.subjects.index') }}">Subjects</a>
                    <a class="nav-link {{ request()->routeIs('dashboard.admin.audit-logs.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.admin.audit-logs.index') }}">Audit Logs</a>
                @endif

                <div class="sidebar-section">Account</div>
                <a class="nav-link {{ request()->routeIs('dashboard.profile.*') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard.profile.edit') }}">Profile</a>
            </nav>
        </aside>
        <main class="dashboard-main col-md-9 col-lg-10 p-4">
            <div class="dashboard-topbar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <div class="dashboard-page-title h5 mb-0">@yield('title', 'Dashboard')</div>
                    <div class="dashboard-page-subtitle small">Operational workspace</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge dashboard-role-badge text-uppercase">{{ str_replace('_', ' ', (string) auth()->user()?->role?->value) }}</span>
                    <span class="small text-muted">{{ auth()->user()?->email }}</span>
                </div>
                <div>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Logout</button>
                </form>
                </div>
            </div>
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const method = (form.getAttribute('method') || 'get').toLowerCase();
                if (method === 'get' || form.dataset.submitting === '1') {
                    if (form.dataset.submitting === '1') {
                        event.preventDefault();
                    }
                    return;
                }

                form.dataset.submitting = '1';

                const submitter = event.submitter;
                if (submitter && submitter.dataset.loadingText) {
                    submitter.dataset.originalText = submitter.innerHTML;
                    submitter.innerHTML = submitter.dataset.loadingText;
                }

                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
                    button.disabled = true;
                });
            });
        });
    });
</script>
</body>
</html>
