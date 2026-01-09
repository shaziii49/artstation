<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Atelier — Art Supplies & Creative Tools')</title>

    <!-- Google Fonts - Inter (Elegant & Modern) -->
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

        /* ===== NAVIGATION ===== */
        .top-bar {
            background: rgba(250, 248, 245, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .top-bar.scrolled {
            box-shadow: 0 2px 20px rgba(62, 56, 52, 0.04);
        }

        .top-bar-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Crimson Pro', serif;
            font-size: 28px;
            font-weight: 600;
            color: #3E3834;
            text-decoration: none;
            letter-spacing: 0.5px;
            position: relative;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 30px;
            height: 2px;
            background: #9B8B7E;
        }

        .top-links {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .top-links a {
            color: #3E3834;
            text-decoration: none;
            padding: 8px 20px;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            position: relative;
        }

        .top-links a::before {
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

        .top-links a:hover {
            color: #9B8B7E;
        }

        .top-links a:hover::before {
            width: 60%;
        }

        .logout-btn {
            background: transparent;
            color: #3E3834;
            border: 1px solid rgba(62, 56, 52, 0.2);
            padding: 8px 24px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            margin-left: 12px;
        }

        .logout-btn:hover {
            background: #3E3834;
            color: #FAF8F5;
            border-color: #3E3834;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 40px;
        }

        h1 {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            margin-bottom: 60px;
            font-size: 52px;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        h2 {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            font-size: 36px;
            font-weight: 600;
            margin-bottom: 40px;
            letter-spacing: -0.3px;
        }

        /* ===== DECORATIVE ELEMENTS ===== */
        .section-divider {
            width: 60px;
            height: 1px;
            background: #9B8B7E;
            margin: 60px 0;
        }

        /* ===== ALERT MESSAGES ===== */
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

        /* ===== BUTTONS ===== */
        .btn {
            padding: 14px 36px;
            background: #3E3834;
            color: #FAF8F5;
            border: 1px solid #3E3834;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 12px;
        }

        .btn:hover {
            background: transparent;
            color: #3E3834;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(62, 56, 52, 0.15);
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

        .btn-danger {
            background: #C97676;
            border-color: #C97676;
            color: white;
        }

        .btn-danger:hover {
            background: transparent;
            color: #C97676;
        }

        /* ===== PRODUCT GRID ===== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 80px;
        }

        .product-box {
            background: white;
            text-decoration: none;
            color: #3E3834;
            display: block;
            transition: all 0.4s ease;
            border: 1px solid rgba(62, 56, 52, 0.08);
            position: relative;
            overflow: hidden;
        }

        .product-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, transparent 0%, rgba(62, 56, 52, 0.02) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
        }

        .product-box:hover::before {
            opacity: 1;
        }

        .product-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 40px rgba(62, 56, 52, 0.12);
            border-color: rgba(155, 139, 126, 0.3);
        }

        .product-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: grayscale(10%);
        }

        .product-box:hover .product-img {
            transform: scale(1.05);
            filter: grayscale(0%);
        }

        .no-img {
            width: 100%;
            height: 320px;
            background: linear-gradient(135deg, #E8DED1 0%, #D4C5B9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9B8B7E;
            font-weight: 500;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .product-details {
            padding: 28px 24px;
            background: white;
        }

        .category-tag {
            font-size: 11px;
            color: #9B8B7E;
            text-transform: uppercase;
            margin-bottom: 12px;
            font-weight: 600;
            letter-spacing: 1.2px;
        }

        .product-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            line-height: 1.4;
            letter-spacing: -0.2px;
        }

        .product-price {
            font-family: 'Crimson Pro', serif;
            font-size: 24px;
            font-weight: 600;
            color: #3E3834;
            margin-bottom: 12px;
        }

        .product-stock {
            font-size: 13px;
            color: #9B8B7E;
            font-weight: 500;
        }

        .low-stock {
            color: #C97676;
            font-weight: 600;
        }

        /* ===== FILTERS ===== */
        .filters {
            background: white;
            padding: 36px;
            margin-bottom: 60px;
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
            color: #3E3834;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .filter-group input, .filter-group select {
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

        .filter-group input::placeholder {
            color: #9B8B7E;
        }

        .filter-group input:focus, .filter-group select:focus {
            outline: none;
            border-color: #9B8B7E;
            background: white;
        }

        .filter-group select option {
            background: white;
            color: #3E3834;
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

        /* ===== SECTIONS ===== */
        .cart-box, .order-box, .delivery-box, .section, .product-section {
            background: white;
            padding: 48px;
            border: 1px solid rgba(62, 56, 52, 0.08);
            margin-bottom: 40px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .cart-table th {
            background: #FAF8F5;
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid rgba(62, 56, 52, 0.1);
            color: #3E3834;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 11px;
        }

        .cart-table td {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(62, 56, 52, 0.06);
            color: #3E3834;
        }

        .cart-table tr:hover {
            background: #FAF8F5;
        }

        .item-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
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

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 120px 40px;
            background: white;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .empty-state h2 {
            color: #3E3834;
            margin-bottom: 16px;
            font-size: 32px;
        }

        .empty-state p {
            color: #9B8B7E;
            font-size: 16px;
            font-weight: 500;
        }

        /* ===== ORDER CARDS ===== */
        .order-card {
            background: white;
            padding: 36px;
            margin-bottom: 32px;
            border: 1px solid rgba(62, 56, 52, 0.08);
            transition: all 0.3s ease;
        }

        .order-card:hover {
            box-shadow: 0 8px 24px rgba(62, 56, 52, 0.08);
            border-color: rgba(155, 139, 126, 0.2);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(62, 56, 52, 0.08);
        }

        .order-number {
            font-family: 'Crimson Pro', serif;
            font-size: 26px;
            font-weight: 600;
            color: #3E3834;
        }

        .order-date {
            font-size: 14px;
            color: #9B8B7E;
            font-weight: 500;
        }

        .order-items {
            margin: 24px 0;
        }

        .order-item {
            display: flex;
            gap: 24px;
            padding: 20px 0;
            border-bottom: 1px solid rgba(62, 56, 52, 0.06);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #3E3834;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .item-qty {
            font-size: 14px;
            color: #9B8B7E;
            font-weight: 500;
        }

        .item-price {
            font-family: 'Crimson Pro', serif;
            font-weight: 600;
            color: #3E3834;
            font-size: 20px;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(62, 56, 52, 0.08);
        }

        .order-total {
            font-size: 18px;
            font-weight: 600;
            color: #3E3834;
        }

        .order-total span {
            font-family: 'Crimson Pro', serif;
            color: #3E3834;
            font-size: 28px;
            font-weight: 600;
        }

        /* ===== PRODUCT DETAIL ===== */
        .breadcrumb {
            margin-bottom: 40px;
            color: #9B8B7E;
            font-weight: 500;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #3E3834;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .breadcrumb a:hover {
            color: #9B8B7E;
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
        }

        .product-image {
            max-width: 100%;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .category-badge {
            display: inline-block;
            background: #FAF8F5;
            color: #9B8B7E;
            padding: 8px 18px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 24px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            border: 1px solid rgba(155, 139, 126, 0.2);
        }

        .price {
            font-family: 'Crimson Pro', serif;
            font-size: 42px;
            font-weight: 600;
            color: #3E3834;
            margin-bottom: 28px;
        }

        .stock-info {
            background: #FAF8F5;
            padding: 14px 20px;
            margin-bottom: 32px;
            display: inline-block;
            border-left: 2px solid #9B8B7E;
            font-size: 14px;
        }

        .stock-ok {
            color: #6B7A5E;
            font-weight: 600;
        }

        .description {
            color: #6B6660;
            line-height: 1.8;
            margin-bottom: 40px;
            font-weight: 400;
            font-size: 15px;
        }

        /* ===== CHECKOUT ===== */
        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
        }

        .payment-info {
            background: #FFF8E6;
            padding: 24px;
            margin-bottom: 32px;
            border-left: 3px solid #D4C5B9;
        }

        .payment-info strong {
            color: #3E3834;
            font-weight: 600;
        }

        .payment-info p {
            color: #6B6660;
            font-weight: 500;
            margin-top: 4px;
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

        /* ===== DASHBOARD STATS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            margin-bottom: 60px;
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

        /* ===== NAV CARDS ===== */
        .nav-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
            margin-bottom: 60px;
        }

        .nav-card {
            background: white;
            padding: 48px 36px;
            text-align: center;
            text-decoration: none;
            color: #3E3834;
            transition: all 0.3s ease;
            border: 1px solid rgba(62, 56, 52, 0.08);
        }

        .nav-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(62, 56, 52, 0.12);
            border-color: rgba(155, 139, 126, 0.2);
        }

        .nav-card .icon {
            font-size: 52px;
            margin-bottom: 24px;
            display: block;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .nav-card:hover .icon {
            filter: grayscale(0%);
            opacity: 1;
        }

        .nav-card h3 {
            color: #3E3834;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 600;
        }

        .nav-card p {
            color: #9B8B7E;
            font-size: 14px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .products-grid { grid-template-columns: repeat(3, 1fr); }
            .stats-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 992px) {
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 32px; }
            .product-layout { grid-template-columns: 1fr; gap: 50px; }
            .checkout-layout { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .nav-cards { grid-template-columns: repeat(2, 1fr); }
            .container { padding: 60px 30px; }
            .top-bar-content { padding: 18px 30px; }
            h1 { font-size: 42px; }
        }

        @media (max-width: 768px) {
            .products-grid { grid-template-columns: 1fr; }
            .nav-cards {grid-template-columns: 1fr; }
            .top-bar-content { flex-direction: column; gap: 16px; }
            .top-links { flex-wrap: wrap; justify-content: center; }
            h1 { font-size: 36px; margin-bottom: 40px; }
            h2 { font-size: 28px; }
            .container { padding: 50px 24px; }
            .cart-box, .order-box, .delivery-box, .section, .product-section { padding: 32px 24px; }
            .stats-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .logo { font-size: 24px; }
            h1 { font-size: 32px; }
            .product-img { height: 280px; }
        }

        /* ===== SMOOTH ANIMATIONS ===== */
        html {
            scroll-behavior: smooth;
        }

        /* Fade in animation for content */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container > * {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== TEXTURED BACKGROUND (subtle) ===== */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background-image:
                repeating-linear-gradient(45deg, transparent, transparent 2px, #3E3834 2px, #3E3834 4px);
            pointer-events: none;
            z-index: -1;
        }

        /* ===== LOADING STATES ===== */
        .loading-shimmer {
            background: linear-gradient(90deg, #FAF8F5 25%, #F0EDE8 50%, #FAF8F5 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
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
<!-- Navigation -->
<div class="top-bar">
    <div class="top-bar-content">
        <a href="{{ route('home') }}" class="logo">Atelier</a>
        <div class="top-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('home') }}?browse=true">Shop</a>
            <a href="{{ route('cart.index') }}">
                Cart
                @if(session('cart'))
                    ({{ count(session('cart')) }})
                @endif
            </a>
            @auth
                <a href="{{ route('orders.index') }}">Orders</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <a href="{{ route('dashboard') }}">Account</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</div>
<!-- Main Content -->
<div class="container">
    @yield('content')
</div>

<!-- Scroll behavior script (minimal JS) -->
<script>
    // Add scrolled class to navbar on scroll
    window.addEventListener('scroll', function() {
        const topBar = document.querySelector('.top-bar');
        if (window.scrollY > 50) {
            topBar.classList.add('scrolled');
        } else {
            topBar.classList.remove('scrolled');
        }
    });
</script>

@stack('scripts')
</body>
</html>

