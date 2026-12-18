
@props(['title' => 'Management System'])

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    :root {
        --app-green: #083419;
        --app-sidebar-width: 255px;
    }

    .app-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: var(--app-sidebar-width);
        background: var(--app-green);
        color: #fff;
        z-index: 1050;
        padding: 25px 15px;
        overflow-y: auto;
        transition: transform .25s ease;
    }

    .app-brand {
        padding: 8px 12px 24px;
        border-bottom: 1px solid rgba(255,255,255,.15);
        margin-bottom: 20px;
    }

    .app-brand strong {
        display: block;
        font-size: 19px;
        letter-spacing: .5px;
    }

    .app-brand span {
        font-size: 12px;
        color: #b7d1c1;
    }

    .app-nav-heading {
        font-size: 11px;
        letter-spacing: 1.5px;
        color: #93b7a0;
        padding: 12px;
        margin-bottom: 5px;
    }

    .app-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        margin-bottom: 5px;
        color: #d6e6dc;
        text-decoration: none;
        border-radius: 9px;
        font-size: 14px;
        transition: .2s;
    }

    .app-nav-link:hover,
    .app-nav-link.active {
        background: rgba(255,255,255,.15);
        color: #fff;
    }

    .app-nav-link i {
        width: 22px;
        font-size: 18px;
    }

    .app-page-shell {
        margin-left: var(--app-sidebar-width);
        min-height: 100vh;
        padding: 25px 30px;
        background: #f6f8fa;
    }

    .app-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 14px 18px;
        background: #fff;
        border: 1px solid #e8ecf0;
        border-radius: 12px;
    }

    .app-topbar-title {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .app-mobile-toggle {
        display: none;
    }

    .app-mobile-overlay {
        display: none;
    }

    @media (max-width: 991px) {
        .app-sidebar {
            transform: translateX(-100%);
        }

        .app-sidebar.is-open {
            transform: translateX(0);
        }

        .app-page-shell {
            margin-left: 0;
            padding: 15px;
        }

        .app-mobile-toggle {
            display: inline-flex;
        }

        .app-mobile-overlay.is-open {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1040;
        }

        .app-topbar {
            flex-wrap: wrap;
        }
    }


.app-page-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: #789080;
    margin-bottom: 3px;
}

.app-topbar-title {
    font-size: 19px;
    font-weight: 700;
    color: #183c28;
    margin: 0;
}

.app-topbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.app-topbar .btn {
    border-radius: 7px;
    padding: 7px 12px;
    font-weight: 500;
}

@media (max-width: 575px) {
    .app-topbar {
        padding: 12px;
        gap: 12px;
    }

    .app-topbar-title {
        font-size: 16px;
    }

    .app-topbar-actions {
        margin-left: auto;
    }
}



</style>

<div class="app-mobile-overlay" id="appMobileOverlay"></div>

<aside class="app-sidebar" id="appSidebar">

    <div class="app-brand">
        <strong>LAUDABLE</strong>
        <span>INTERNATIONAL</span>

        <div class="small text-white-50 mt-2">
            Management System
        </div>
    </div>

    <div class="app-nav-heading">MAIN MENU</div>

    <nav>
        <a href="{{ route('dashboard') }}"
           class="app-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            Dashboard
        </a>
<a href="{{ route('shipments.index') }}"
   class="app-nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam"></i>
    <span>Shipments / Stock Out</span>
</a>
@php
    $isSalariesSection = request()->routeIs(
        'employees.*',
        'attendances.*',
        'salary-advances.*',
        'payroll.*'
    );
@endphp

<button
    class="app-nav-link w-100 border-0 text-start {{ $isSalariesSection ? 'active' : '' }}"
    type="button"
    data-bs-toggle="collapse"
    data-bs-target="#salariesSubmenu"
    aria-expanded="{{ $isSalariesSection ? 'true' : 'false' }}"
    aria-controls="salariesSubmenu"
    style="background: {{ $isSalariesSection ? 'rgba(255,255,255,.15)' : 'transparent' }}; cursor:pointer;"
>
    <i class="bi bi-cash-coin"></i>
    <span class="flex-grow-1">Salaries</span>
    <i class="bi bi-chevron-down" style="font-size:12px; width:auto;"></i>
</button>

<div class="collapse {{ $isSalariesSection ? 'show' : '' }} ps-3" id="salariesSubmenu">
    <a href="{{ route('employees.index') }}"
       class="app-nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i>
        Employees
    </a>

    <a href="{{ route('attendances.index') }}"
       class="app-nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i>
        Attendance
    </a>

    <a href="{{ route('salary-advances.index') }}"
       class="app-nav-link {{ request()->routeIs('salary-advances.*') ? 'active' : '' }}">
        <i class="bi bi-wallet2"></i>
        Salary Advances
    </a>

    <a href="{{ route('payroll.index') }}"
       class="app-nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
        <i class="bi bi-cash-stack"></i>
        Payroll
    </a>
</div>

        <a href="{{ route('vendors.index') }}"
           class="app-nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Vendors
        </a>

        <a href="{{ route('items.index') }}"
           class="app-nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            Items Master
        </a>

        <a href="{{ route('purchase-orders.index') }}"
           class="app-nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            Purchase Orders
        </a>

        <a href="{{ route('goods-receipts.index') }}"
           class="app-nav-link {{ request()->routeIs('goods-receipts.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            Goods Receiving
        </a>

        <a href="{{ route('inventory.index') }}"
           class="app-nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i>
            Inventory
        </a>

        <a href="{{ route('repairs.index') }}"
           class="app-nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">

            <i class="bi bi-tools"></i>
            <span>مرمت / Repairs</span>

        </a>
    </nav>
<div class="mt-4 pt-3 border-top border-secondary">

    <div class="px-3 mb-3">
        <div class="text-white fw-semibold">
            {{ auth()->user()->name }}
        </div>

        <small class="text-white-50">
            {{ auth()->user()->email }}
        </small>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit"
                class="app-nav-link w-100 border-0 text-start"
                style="background:rgba(255,255,255,.08);">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </button>
    </form>

</div>
</aside>

<div class="app-page-shell">

 
@php
    $routeName = request()->route()?->getName() ?? '';

    $parentRoute = match (true) {
        str_starts_with($routeName, 'vendors.') => 'vendors.index',
        str_starts_with($routeName, 'items.') => 'items.index',
        str_starts_with($routeName, 'purchase-orders.') => 'purchase-orders.index',
        str_starts_with($routeName, 'goods-receipts.') => 'goods-receipts.index',
        str_starts_with($routeName, 'inventory.') => 'inventory.index',
        str_starts_with($routeName, 'repairs.') => 'repairs.index',
        str_starts_with($routeName, 'shipments.') => 'shipments.index',
        str_starts_with($routeName, 'payroll.') => 'payroll.index',
        default => 'dashboard',
    };

    $isListPage = in_array($routeName, [
        'dashboard',
        'vendors.index',
        'items.index',
        'purchase-orders.index',
        'goods-receipts.index',
        'inventory.index',
        'repairs.index',
        'shipments.index',
        'payroll.index',
    ]);

    $backRoute = $isListPage ? 'dashboard' : $parentRoute;

    $backUrl = route($backRoute);
@endphp

<header class="app-topbar">

    <div class="d-flex align-items-center gap-3">

        <button type="button"
                class="btn btn-outline-secondary btn-sm app-mobile-toggle"
                id="appMenuToggle"
                aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        @if($routeName !== 'dashboard')
            <a href="{{ $backUrl }}"
               class="btn btn-outline-secondary btn-sm"
               id="appBackButton">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>
        @endif

        <div>
            <div class="app-page-label">
                LAUDABLE INTERNATIONAL
            </div>

            <h1 class="app-topbar-title">
                {{ $title }}
            </h1>
        </div>

    </div>

    <div class="app-topbar-actions">

        @if($routeName !== 'dashboard')
            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-success btn-sm">
                <i class="bi bi-house"></i>
                Dashboard
            </a>
        @endif

    </div>

</header>


    {{ $slot }}

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('appSidebar');
    const toggle = document.getElementById('appMenuToggle');
    const overlay = document.getElementById('appMobileOverlay');

    function closeMenu() {
        sidebar?.classList.remove('is-open');
        overlay?.classList.remove('is-open');
    }

    toggle?.addEventListener('click', function () {
        sidebar?.classList.toggle('is-open');
        overlay?.classList.toggle('is-open');
    });

    overlay?.addEventListener('click', closeMenu);

    document.querySelectorAll('.app-nav-link').forEach(function(link) {
        link.addEventListener('click', closeMenu);
    });

});
</script>

