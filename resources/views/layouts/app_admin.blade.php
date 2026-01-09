<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — Atelier')</title>

    <!-- Google Fonts - Inter & Crimson Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">

    <style>
        /* ===== RESET & BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #FAF8F5;
            color: #3E3834;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ===== ADMIN HEADER ===== */
        .admin-header-bar {
            background: rgba(250, 248, 245, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-header-content {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-logo {
            font-family: 'Crimson Pro', serif;
            font-size: 28px;
            font-weight: 600;
            color: #3E3834;
            text-decoration: none;
            position: relative;
        }

        .admin-logo::after {
            content: 'Admin';
            position: absolute;
            top: -8px;
            right: -45px;
            font-size: 10px;
            background: #3E3834;
            color: #FAF8F5;
            padding: 2px 8px;
            letter-spacing: 1px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
        }

        .admin-nav-links {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .admin-nav-links a {
            color: #3E3834;
            text-decoration: none;
            padding: 8px 20px;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            position: relative;
        }

        .admin-nav-links a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 1px;
            background: #9B8B7E;
            transition: width 0.3s ease;
        }

        .admin-nav-links a:hover {
            color: #9B8B7E;
        }

        .admin-nav-links a:hover::before {
            width: 60%;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 60px 40px;
        }

        h1 {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            margin-bottom: 50px;
            font-size: 48px;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        h2 {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            margin-bottom: 32px;
            font-size: 32px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        /* ===== NAVIGATION (in content) ===== */
        .nav {
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .nav a {
            color: #3E3834;
            text-decoration: none;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
            background: white;
            border: 1px solid rgba(62, 56, 52, 0.08);
            display: inline-block;
        }

        .nav a:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        .logout-btn {
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
            padding: 10px 24px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }

        .logout-btn:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 16px 24px;
            margin-bottom: 30px;
            font-weight: 500;
            background: white;
            border-left: 3px solid #9B8B7E;
            font-size: 14px;
            letter-spacing: 0.2px;
        }

        .alert-success {
            border-left-color: #8A9A7E;
            background: #F4F6F2;
            color: #3E3834;
        }

        .alert-error {
            border-left-color: #C97676;
            background: #FDF5F5;
            color: #3E3834;
        }

        /* ===== HEADER ===== */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 12px 32px;
            background: #3E3834;
            color: #FAF8F5;
            text-decoration: none;
            border: 1px solid #3E3834;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .btn:hover {
            background: transparent;
            color: #3E3834;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(62, 56, 52, 0.15);
        }

        .btn-danger {
            background: #C97676;
            border-color: #C97676;
            color: white;
            padding: 10px 20px;
        }

        .btn-danger:hover {
            background: transparent;
            color: #C97676;
        }

        .btn-warning {
            background: #E8DED1;
            color: #3E3834;
            border-color: #E8DED1;
            padding: 10px 20px;
        }

        .btn-warning:hover {
            background: #D4C5B9;
            border-color: #D4C5B9;
        }

        .btn-secondary {
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
        }

        .btn-secondary:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== TABLES ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            background: white;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        th, td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(62, 56, 52, 0.06);
            color: #3E3834;
        }

        th {
            background: #FAF8F5;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 11px;
        }

        tr:hover {
            background: #FAF8F5;
        }

        /* ===== IMAGES ===== */
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .no-image {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #E8DED1 0%, #D4C5B9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9B8B7E;
            font-size: 10px;
            font-weight: 600;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        /* ===== FORMS ===== */
        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            color: #3E3834;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid rgba(62, 56, 52, 0.15);
            background: #FAF8F5;
            color: #3E3834;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9B8B7E;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #9B8B7E;
            background: white;
        }

        .form-group select option {
            background: white;
            color: #3E3834;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 140px;
        }

        .error {
            color: #C97676;
            font-size: 13px;
            margin-top: 8px;
            font-weight: 500;
        }

        /* ===== ACTIONS ===== */
        .actions {
            display: flex;
            gap: 10px;
        }

        /* ===== STOCK STATUS ===== */
        .stock-low {
            color: #C97676;
            font-weight: 700;
        }

        .stock-ok {
            color: #6B7A5E;
            font-weight: 600;
        }

        .price {
            font-family: 'Crimson Pro', serif;
            font-weight: 600;
            color: #3E3834;
        }

        /* ===== STATUS BADGES ===== */
        .status-badge {
            padding: 6px 16px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            border: 1px solid;
        }

        .status-pending {
            background: #FFF8E6;
            color: #A68548;
            border-color: #E8D9A6;
        }

        .status-processing {
            background: #E6F2F5;
            color: #5A8591;
            border-color: #B8D8E0;
        }

        .status-shipped {
            background: #F4F0E8;
            color: #9B8B7E;
            border-color: #D4C5B9;
        }

        .status-delivered {
            background: #F4F6F2;
            color: #6B7A5E;
            border-color: #C8D4BC;
        }

        /* ===== STATISTICS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            margin-bottom: 50px;
        }

        .stat-card {
            background: white;
            padding: 40px 32px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(62, 56, 52, 0.08);
            position: relative;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 2px;
            background: #9B8B7E;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(62, 56, 52, 0.1);
            border-color: rgba(155, 139, 126, 0.2);
        }

        .stat-number {
            font-family: 'Crimson Pro', serif;
            font-size: 48px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #3E3834;
        }

        .stat-label {
            font-size: 11px;
            color: #9B8B7E;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ===== ORDER STATS ===== */
        .order-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 50px;
        }

        .order-stat-card {
            background: white;
            padding: 36px 28px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(62, 56, 52, 0.08);
            position: relative;
        }

        .order-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
        }

        .order-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(62, 56, 52, 0.1);
        }

        .order-stat-card h3 {
            font-family: 'Crimson Pro', serif;
            font-size: 42px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .order-stat-card.pending::before { background: #E8D9A6; }
        .order-stat-card.pending h3 { color: #A68548; }

        .order-stat-card.processing::before { background: #B8D8E0; }
        .order-stat-card.processing h3 { color: #5A8591; }

        .order-stat-card.shipped::before { background: #D4C5B9; }
        .order-stat-card.shipped h3 { color: #9B8B7E; }

        .order-stat-card.delivered::before { background: #C8D4BC; }
        .order-stat-card.delivered h3 { color: #6B7A5E; }

        .order-stat-card p {
            color: #6B6660;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* ===== SECTION ===== */
        .section {
            background: white;
            padding: 40px;
            margin-bottom: 40px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        /* ===== FILTERS ===== */
        .filters {
            background: white;
            padding: 36px;
            margin-bottom: 40px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .filters form {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            flex: 1;
            min-width: 240px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            font-size: 12px;
            color: #3E3834;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .filter-group input, .filter-group select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid rgba(62, 56, 52, 0.15);
            background: #FAF8F5;
            color: #3E3834;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-group input:focus, .filter-group select:focus {
            outline: none;
            border-color: #9B8B7E;
            background: white;
        }

        .filter-group button {
            padding: 14px 32px;
            background: #3E3834;
            color: #FAF8F5;
            border: 1px solid #3E3834;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }

        .filter-group button:hover {
            background: transparent;
            color: #3E3834;
        }

        .clear-btn {
            padding: 14px 32px;
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }

        .clear-btn:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== ADMIN DASHBOARD SPECIFIC ===== */
        .admin-header {
            background: white;
            padding: 48px 40px;
            margin-bottom: 40px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .admin-header h1 {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            margin-bottom: 12px;
            font-size: 42px;
        }

        .admin-header p {
            color: #6B6660;
            font-size: 16px;
            font-weight: 500;
        }

        .admin-nav {
            background: white;
            padding: 32px;
            margin-bottom: 40px;
            border: 1px solid rgba(62, 56, 52, 0.08);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .admin-nav a {
            display: inline-block;
            padding: 14px 28px;
            background: #3E3834;
            color: #FAF8F5;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #3E3834;
        }

        .admin-nav a:hover {
            background: transparent;
            color: #3E3834;
        }

        .admin-nav a.secondary {
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
        }

        .admin-nav a.secondary:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== ORDER MANAGEMENT ===== */
        .layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 32px;
        }

        .box {
            background: white;
            padding: 40px;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 16px 0;
            border-bottom: 1px solid rgba(62, 56, 52, 0.06);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #9B8B7E;
            font-weight: 500;
            font-size: 14px;
        }

        .info-value {
            color: #3E3834;
            font-weight: 600;
        }

        .item-row {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid rgba(62, 56, 52, 0.06);
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #3E3834;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .item-qty {
            color: #9B8B7E;
            font-size: 14px;
            font-weight: 500;
        }

        .item-price {
            font-family: 'Crimson Pro', serif;
            font-weight: 600;
            color: #3E3834;
            text-align: right;
            font-size: 20px;
        }

        .status-form {
            background: #FAF8F5;
            padding: 28px;
            margin-top: 28px;
            border-left: 3px solid #9B8B7E;
        }

        .status-form label {
            color: #3E3834;
            font-weight: 600;
            display: block;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 12px;
        }

        .status-form select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid rgba(62, 56, 52, 0.15);
            background: white;
            color: #3E3834;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .status-form button {
            width: 100%;
            padding: 16px;
            background: #3E3834;
            color: #FAF8F5;
            border: 1px solid #3E3834;
            cursor: pointer;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-form button:hover {
            background: transparent;
            color: #3E3834;
        }

        /* ===== EMPTY STATE ===== */
        .empty {
            text-align: center;
            padding: 80px 40px;
            color: #9B8B7E;
            font-size: 15px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 992px) {
            .order-stats { grid-template-columns: repeat(2, 1fr); }
            .layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .nav { flex-direction: column; align-items: stretch; }
            .nav a { margin-right: 0; }
            h1 { font-size: 36px; }
            .container { padding: 50px 24px; }
            .admin-header-content { padding: 0 24px; }
            .admin-nav { flex-direction: column; }
            .admin-nav a { width: 100%; text-align: center; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .order-stats { grid-template-columns: 1fr; }
        }

        /* ===== SMOOTH SCROLL ===== */
        html {
            scroll-behavior: smooth;
        }

        /* ===== CUSTOM SELECTION ===== */
        ::selection {
            background: #E8DED1;
            color: #3E3834;
        }

        ::-moz-selection {
            background: #E8DED1;
            color: #3E3834;
        }
    </style>
    @stack('styles')
</head>
<body>
<!-- Admin Header Bar -->
<div class="admin-header-bar">
    <div class="admin-header-content">
        <a href="{{ route('admin.dashboard') }}" class="admin-logo">Atelier</a>
        <div class="admin-nav-links">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.products.index') }}">Products</a>
            <a href="{{ route('admin.orders.index') }}">Orders</a>
            <a href="{{ route('home') }}">View Store</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline; margin-left: 12px;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    @yield('content')
</div>

@stack('scripts')
</body>
</html>
