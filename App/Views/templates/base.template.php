<header class="navbar container-row ">
    <a href="/" class="nav-brand">
        <span class="">My App</span>
    </a>

    <nav class="nav-list">
        <a href="/perusahaan" class="nav-item">Perusahaan</a>
        <a href="/customer" class="nav-item">Customer</a>
        <a href="/penjualan" class="nav-item">Penjualan</a>
    </nav>
</header>

<?php require BASE_PATH . "/App/Views/$content"; ?>

<style>
    .navbar {
        position: sticky;
        top: 0;
        background: var(--color-bg);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        border-bottom: 1px solid var(--color-border);
        z-index: 50;
    }

    .nav-brand {
        font-weight: 700;
        color: var(--color-primary);
        transition: color var(--transition-fast);
    }

    .nav-brand:hover {
        color: var(--color-primary-600);
    }

    .nav-list {
        display: flex;
        gap: 1.5rem;
    }

    .nav-item {
        color: var(--color-text-light);
        position: relative;
        padding: 0.5rem 0;
        transition: color var(--transition-fast);
    }

    .nav-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--color-primary);
        transition: width var(--transition-normal);
    }

    .nav-item:hover {
        color: var(--color-primary);
    }

    .nav-item:hover::after {
        width: 100%;
    }

    .nav-item.active {
        color: var(--color-primary);
    }

    .nav-item.active::after {
        width: 100%;
    }
</style>