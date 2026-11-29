<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$homeController = new CocoConnect\Controllers\HomeController($app);
$homeController->run();
$viewData = $homeController->getViewData();

$currentUser = $viewData['currentUser'];
$authMessage = $viewData['authMessage'];
$authMode = $viewData['authMode'];
$authIsError = $viewData['authIsError'];
$authEmail = $viewData['authEmail'];
$csrfToken = $viewData['csrfToken'];
$view = $app->getRenderer();

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#234b35">
    <meta name="description" content="Discover coconut products and connect with local producers in San Pablo City, Laguna, with CocoConnect.">
    <title>CocoConnect — Discover Local. Connect Naturally.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin="">

    <style>
        :root {
            --green:#234b35;
            --brown:#8b5e3c;
            --cream:#fff9ed;
            --pale:#dde8d5;
            --ink:#24352a;
            --muted:#66736a;
            --line:#e7e9df;
            --shadow:0 16px 42px rgba(35,75,53,.09);
            --radius:22px;
        }

        * { box-sizing:border-box; }

        html {
            scroll-behavior:smooth;
            scroll-padding-top:85px;
        }

        body {
            margin:0;
            background:var(--cream);
            color:var(--ink);
            font-family:'DM Sans',sans-serif;
            line-height:1.6;
        }

        h1,h2,h3,.brand {
            font-family:Manrope,sans-serif;
        }

        a {
            color:inherit;
            text-decoration:none;
        }

        button,input,textarea {
            font:inherit;
        }

        .container {
            width:min(1160px,calc(100% - 44px));
            margin:auto;
        }

        .section { padding:90px 0; }

        .eyebrow {
            display:inline-flex;
            align-items:center;
            gap:8px;
            color:var(--brown);
            font-size:.76rem;
            font-weight:700;
            letter-spacing:.13em;
            text-transform:uppercase;
        }

        .eyebrow:before {
            content:"";
            width:22px;
            height:2px;
            background:currentColor;
        }

        .section-heading {
            max-width:660px;
            margin:0 auto 38px;
            text-align:center;
        }

        .section-heading h2 {
            color:var(--green);
            font-size:clamp(2rem,4vw,3rem);
            line-height:1.12;
            letter-spacing:-.045em;
            margin:12px 0;
        }

        .section-heading p {
            color:var(--muted);
            margin:0;
        }

        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:9px;
            min-height:48px;
            padding:0 21px;
            border:1px solid transparent;
            border-radius:999px;
            font-weight:700;
            cursor:pointer;
            transition:transform .2s,background .2s;
        }

        .btn:hover { transform:translateY(-2px); }

        .btn-primary {
            background:var(--green);
            color:white;
        }

        .btn-light {
            background:white;
            color:var(--green);
        }

        .btn-outline {
            border-color:rgba(35,75,53,.25);
            background:transparent;
            color:var(--green);
        }

        .btn-small {
            min-height:39px;
            padding:0 15px;
            font-size:.86rem;
        }

        /* HEADER */

        .site-header {
            position:sticky;
            z-index:1000;
            top:0;
            background:rgba(255,249,237,.95);
            border-bottom:1px solid rgba(35,75,53,.08);
            backdrop-filter:blur(14px);
        }

        .nav-wrap {
            height:74px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:24px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
            color:var(--green);
            font-size:1.2rem;
            font-weight:800;
            letter-spacing:-.04em;
        }

        .brand-mark {
            width:38px;
            height:38px;
            display:grid;
            place-items:center;
            background:var(--green);
            color:#fff;
            border-radius:13px;
            font-size:1.2rem;
        }

        .nav-links {
            display:flex;
            align-items:center;
            gap:25px;
        }

        .nav-links a {
            font-size:.9rem;
            font-weight:600;
            color:#44564a;
        }

        .nav-links a:hover { color:var(--brown); }

        .nav-links .nav-cta {
            color:white;
            background:var(--green);
            padding:10px 17px;
            border-radius:30px;
        }

        .nav-links .nav-button {
            border:0;
            font:inherit;
            cursor:pointer;
        }

        .logout-form { margin:0; }

        .account-greeting {
            color:var(--green);
            font-size:.86rem;
            font-weight:700;
        }

        .account-menu { position:relative; }
        .account-menu summary {
            color:#44564a;
            font-size:.9rem;
            font-weight:600;
            cursor:pointer;
            list-style:none;
        }
        .account-menu summary::-webkit-details-marker { display:none; }
        .account-menu-items {
            position:absolute;
            z-index:1001;
            top:calc(100% + 12px);
            right:0;
            display:grid;
            min-width:190px;
            padding:8px;
            border:1px solid var(--line);
            border-radius:12px;
            background:var(--cream);
            box-shadow:0 12px 24px rgba(35,75,53,.13);
        }
        .account-menu-items a { padding:8px 10px; white-space:nowrap; }

        .menu-toggle {
            display:none;
            border:0;
            background:none;
            color:var(--green);
            padding:8px;
            cursor:pointer;
        }

        .menu-toggle svg {
            width:26px;
            height:26px;
        }

        /* HERO */

        .hero {
            position:relative;
            min-height:650px;
            display:flex;
            align-items:center;
            overflow:hidden;
            background:var(--green);
            color:white;
        }

        .hero:before {
            content:"";
            position:absolute;
            inset:0;
            background:linear-gradient(90deg,rgba(17,45,29,.9),rgba(17,45,29,.62) 52%,rgba(17,45,29,.12)),url('https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=2000&q=85') center/cover;
        }

        .hero-content {
            position:relative;
            z-index:1;
            padding:80px 0;
            max-width:700px;
        }

        .hero .eyebrow { color:#d5e5c9; }

        .hero h1 {
            font-size:clamp(3rem,7vw,5.8rem);
            letter-spacing:-.065em;
            line-height:1;
            margin:19px 0 22px;
        }

        .hero h1 span { color:#dfc19e; }

        .hero p {
            max-width:580px;
            color:rgba(255,255,255,.86);
            font-size:1.14rem;
            line-height:1.75;
            margin-bottom:29px;
        }

        .hero-actions {
            display:flex;
            flex-wrap:wrap;
            gap:12px;
        }

        .hero-note {
            margin-top:42px;
            color:rgba(255,255,255,.8);
            font-size:.88rem;
        }

        /* ABOUT */

        .about-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:65px;
            align-items:center;
        }

        .about-art {
            position:relative;
            min-height:420px;
        }

        .about-photo {
            position:absolute;
            inset:0 38px 35px 0;
            width:calc(100% - 38px);
            height:calc(100% - 35px);
            object-fit:cover;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
        }

        .about-badge {
            position:absolute;
            right:0;
            bottom:0;
            width:190px;
            padding:22px;
            background:var(--green);
            color:white;
            border-radius:18px;
        }

        .about-badge strong {
            font:800 2rem Manrope;
            display:block;
        }

        .about-badge span {
            font-size:.87rem;
            color:#dce7d7;
        }

        .about-copy h2,.contact-copy h2 {
            font-size:clamp(2.1rem,4vw,3.1rem);
            line-height:1.1;
            letter-spacing:-.05em;
            color:var(--green);
            margin:12px 0 18px;
        }

        .about-copy p,.contact-copy>p {
            color:var(--muted);
        }

        .about-points {
            display:grid;
            gap:14px;
            margin-top:24px;
        }

        .about-point {
            display:flex;
            gap:12px;
            align-items:flex-start;
        }

        .check {
            flex:none;
            width:25px;
            height:25px;
            display:grid;
            place-items:center;
            background:var(--pale);
            color:var(--green);
            border-radius:50%;
            font-weight:800;
        }

        .about-point strong {
            display:block;
            color:var(--green);
        }

        .about-point small { color:var(--muted); }

        /* PRODUCTS */

        .products-section { background:#f5f4e9; }

        .catalog-tools {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            margin-bottom:25px;
            flex-wrap:wrap;
        }

        .filters {
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .filter-btn {
            border:1px solid #dfe4d9;
            background:transparent;
            color:#536257;
            border-radius:30px;
            padding:9px 15px;
            font-size:.86rem;
            font-weight:600;
            cursor:pointer;
        }

        .filter-btn:hover,.filter-btn.active {
            background:var(--green);
            border-color:var(--green);
            color:white;
        }

        .search-box {
            position:relative;
            width:min(290px,100%);
        }

        .search-box svg {
            position:absolute;
            left:14px;
            top:50%;
            transform:translateY(-50%);
            width:18px;
            color:#778279;
        }

        .search-box input {
            width:100%;
            height:44px;
            padding:0 14px 0 42px;
            border:1px solid #dfe4d9;
            border-radius:30px;
            background:white;
            outline:none;
        }

        .search-box input:focus,.field input:focus,.field textarea:focus {
            border-color:var(--green);
            box-shadow:0 0 0 3px rgba(35,75,53,.1);
        }

        .product-grid {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:19px;
        }

        .product-card {
            overflow:hidden;
            background:white;
            border-radius:18px;
            border:1px solid rgba(35,75,53,.07);
            box-shadow:0 8px 24px rgba(35,75,53,.045);
            transition:transform .25s,box-shadow .25s;
        }

        .product-card:hover {
            transform:translateY(-5px);
            box-shadow:var(--shadow);
        }

        .product-image-wrap {
            height:185px;
            position:relative;
            overflow:hidden;
            background:var(--pale);
        }

        .product-image {
            width:100%;
            height:100%;
            object-fit:cover;
            transition:transform .5s;
        }

        .product-card:hover .product-image { transform:scale(1.05); }

        .product-category {
            position:absolute;
            top:12px;
            left:12px;
            padding:5px 10px;
            border-radius:20px;
            background:rgba(255,249,237,.95);
            color:var(--green);
            font-size:.72rem;
            font-weight:700;
        }

        .product-content { padding:16px 17px 18px; }

        .product-content h3 {
            margin:0 0 7px;
            color:var(--green);
            font-size:1.06rem;
        }

        .product-content p {
            min-height:65px;
            margin:0 0 13px;
            color:var(--muted);
            font-size:.86rem;
            line-height:1.55;
        }

        .text-btn {
            display:inline-flex;
            align-items:center;
            gap:6px;
            border:0;
            background:transparent;
            padding:0;
            color:var(--brown);
            font-size:.86rem;
            font-weight:700;
            cursor:pointer;
        }

        .empty-state {
            grid-column:1/-1;
            text-align:center;
            padding:35px;
            color:var(--muted);
        }

        /* PRODUCERS AND MAP */

        .producer-intro {
            max-width:730px;
            margin:-18px auto 26px;
            text-align:center;
            color:var(--muted);
        }

        .notice {
            display:flex;
            gap:12px;
            margin:0 0 24px;
            padding:15px 17px;
            border:1px solid #e8d8bd;
            border-radius:14px;
            background:#fff6e6;
            color:#604a30;
            font-size:.9rem;
        }

        .producer-layout {
            display:grid;
            grid-template-columns:.92fr 1.08fr;
            gap:22px;
            align-items:stretch;
        }

        .producer-list {
            display:grid;
            gap:13px;
            align-content:start;
        }

        .producer-card {
            padding:18px;
            background:white;
            border:1px solid var(--line);
            border-radius:17px;
            box-shadow:0 8px 20px rgba(35,75,53,.04);
        }

        .sample-label {
            display:inline-block;
            margin-bottom:7px;
            color:var(--brown);
            font-size:.68rem;
            letter-spacing:.08em;
            text-transform:uppercase;
            font-weight:800;
        }

        .producer-card h3 {
            margin:0 0 6px;
            color:var(--green);
            font-size:1.04rem;
        }

        .producer-card p {
            color:var(--muted);
            font-size:.85rem;
            margin:0 0 10px;
        }

        .producer-meta {
            display:grid;
            gap:4px;
            margin-bottom:13px;
            color:#58685d;
            font-size:.8rem;
        }

        .producer-actions {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:8px;
        }

        .contact-unavailable {
            font-size:.75rem;
            color:#818980;
        }

        .map-panel {
            min-height:500px;
            position:relative;
            overflow:hidden;
            border-radius:20px;
            background:#e6eadf;
            box-shadow:var(--shadow);
        }

        #producer-map {
            position:absolute;
            inset:0;
            z-index:1;
            width:100%;
            height:100%;
        }

        .map-topbar {
            position:absolute;
            z-index:500;
            left:14px;
            right:14px;
            top:14px;
            display:flex;
            justify-content:space-between;
            gap:8px;
            pointer-events:none;
        }

        .map-topbar>* { pointer-events:auto; }

        .map-search {
            width:min(250px,65%);
            height:40px;
            padding:0 13px;
            border:1px solid rgba(35,75,53,.15);
            border-radius:10px;
            background:white;
            box-shadow:0 3px 12px #0002;
            outline:none;
        }

        .map-reset {
            height:40px;
            padding:0 13px;
            border:0;
            border-radius:10px;
            background:white;
            color:var(--green);
            font-size:.81rem;
            font-weight:700;
            box-shadow:0 3px 12px #0002;
            cursor:pointer;
        }

        .map-status {
            position:absolute;
            z-index:500;
            left:14px;
            right:14px;
            bottom:14px;
            padding:12px 15px;
            background:rgba(255,255,255,.96);
            border-radius:11px;
            color:#59675d;
            font-size:.8rem;
            box-shadow:0 3px 12px #0002;
        }

        .map-legend {
            font-size:.78rem;
            color:var(--muted);
            margin-top:12px;
        }

        .map-legend a { text-decoration:underline; }

        /* BENEFITS */

        .benefits {
            background:var(--green);
            color:white;
        }

        .benefits .section-heading h2 { color:white; }
        .benefits .section-heading p { color:#ffffffbd; }
        .benefits .eyebrow { color:#d5c09f; }

        .benefit-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        .benefit-card {
            padding:29px;
            background:#ffffff14;
            border:1px solid #ffffff24;
            border-radius:19px;
            transition:.2s;
        }

        .benefit-card:hover {
            transform:translateY(-5px);
            background:#ffffff20;
        }

        .benefit-icon {
            width:52px;
            height:52px;
            display:grid;
            place-items:center;
            border-radius:16px;
            background:#e1ead9;
            font-size:1.4rem;
            margin-bottom:21px;
        }

        .benefit-card h3 {
            font-size:1.13rem;
            margin:0 0 9px;
        }

        .benefit-card p {
            margin:0;
            color:#ffffffbf;
            font-size:.92rem;
        }

        /* CONTACT */

        .contact-grid {
            display:grid;
            grid-template-columns:.85fr 1.15fr;
            gap:60px;
            align-items:start;
        }

        .contact-details {
            display:grid;
            gap:14px;
            margin-top:26px;
        }

        .contact-detail {
            display:flex;
            gap:12px;
            align-items:center;
            color:#536257;
            font-size:.91rem;
        }

        .contact-detail span:first-child {
            width:39px;
            height:39px;
            border-radius:12px;
            display:grid;
            place-items:center;
            background:var(--pale);
        }

        .contact-form {
            padding:29px;
            background:white;
            border:1px solid var(--line);
            border-radius:20px;
            box-shadow:var(--shadow);
        }

        .form-row {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
        }

        .field { margin-bottom:15px; }

        .field label {
            display:block;
            margin-bottom:7px;
            color:var(--green);
            font-weight:700;
            font-size:.86rem;
        }

        .field input,.field textarea {
            width:100%;
            border:1px solid #dfe4d9;
            border-radius:10px;
            padding:12px 13px;
            background:#fffefa;
            outline:none;
        }

        .field textarea {
            min-height:130px;
            resize:vertical;
        }

        .form-help {
            margin:11px 0 0;
            color:var(--muted);
            font-size:.78rem;
        }

        .form-feedback {
            display:none;
            margin-top:13px;
            padding:12px;
            border-radius:10px;
            background:#edf4e9;
            color:var(--green);
            font-size:.87rem;
        }

        .form-feedback.show { display:block; }

        /* FOOTER */

        .site-footer {
            background:#183a29;
            color:white;
            padding:46px 0 19px;
        }

        .footer-main {
            display:grid;
            grid-template-columns:1.45fr 1fr 1fr;
            gap:45px;
            padding-bottom:32px;
        }

        .footer-brand p {
            max-width:340px;
            margin:15px 0 0;
            color:#ffffffb0;
            font-size:.88rem;
        }

        .footer-brand .brand { color:white; }

        .footer-col h3 {
            font:700 .93rem 'DM Sans';
            margin:5px 0 13px;
            color:#e5eddc;
        }

        .footer-links {
            display:grid;
            gap:8px;
            color:#ffffffb0;
            font-size:.86rem;
        }

        .footer-links a:hover { color:white; }

        .footer-bottom {
            display:flex;
            justify-content:space-between;
            gap:20px;
            padding-top:17px;
            border-top:1px solid #ffffff24;
            color:#ffffff99;
            font-size:.79rem;
        }

        .footer-bottom p { margin:0; }

        /* DIALOG */

        dialog {
            width:min(470px,calc(100% - 32px));
            border:0;
            border-radius:20px;
            padding:0;
            background:white;
            color:var(--ink);
            box-shadow:0 24px 80px #0004;
        }

        dialog::backdrop {
            background:#0f23178f;
            backdrop-filter:blur(3px);
        }

        .dialog-inner { padding:26px; }

        .dialog-inner h3 {
            margin:0 0 8px;
            color:var(--green);
            font-size:1.5rem;
        }

        .dialog-inner p {
            color:var(--muted);
            margin:0 0 19px;
        }

        .auth-dialog { overflow:visible; }

        .auth-tabs {
            display:flex;
            gap:8px;
            margin:0 0 19px;
            padding:4px;
            background:#f3f5ef;
            border-radius:12px;
        }

        .auth-tab {
            flex:1;
            min-height:40px;
            border:0;
            border-radius:9px;
            background:transparent;
            color:var(--muted);
            font-weight:700;
            cursor:pointer;
        }

        .auth-tab[aria-selected="true"] {
            background:white;
            color:var(--green);
            box-shadow:0 2px 8px #234b3514;
        }

        .auth-feedback:not([hidden]) {
            margin:0 0 15px;
            padding:11px 13px;
            border-radius:10px;
            background:#fff0eb;
            color:#8a3525;
            font-size:.86rem;
        }

        .auth-success {
            margin-top:14px;
            padding:12px 16px;
            border:1px solid #c9ddc0;
            border-radius:12px;
            background:#edf4e9;
            color:var(--green);
        }

        .auth-form .btn { width:100%; }

        .dialog-close {
            float:right;
            border:0;
            background:var(--pale);
            border-radius:50%;
            width:34px;
            height:34px;
            color:var(--green);
            font-size:1.2rem;
            cursor:pointer;
        }

        /* RESPONSIVE */

        @media(max-width:980px) {
            .nav-links { gap:15px; }
            .nav-links a { font-size:.83rem; }
            .product-grid { grid-template-columns:repeat(3,1fr); }
            .about-grid { gap:40px; }
            .contact-grid { gap:34px; }
        }

        @media(min-width:761px) and (max-width:1100px) {
            .nav-wrap { position:relative; }
            .menu-toggle { display:block; }
            .nav-links {
                display:none;
                position:absolute;
                top:68px;
                right:0;
                width:min(360px,calc(100vw - 44px));
                padding:13px 22px 20px;
                background:var(--cream);
                border:1px solid var(--line);
                border-radius:0 0 14px 14px;
                box-shadow:0 12px 18px #234b3514;
                align-items:stretch;
                gap:2px;
            }
            .nav-links.open {
                display:flex;
                flex-direction:column;
            }
            .nav-links a {
                padding:10px 7px;
                font-size:.95rem;
            }
            .nav-links .nav-cta {
                text-align:center;
                margin-top:5px;
            }
            .account-menu-items { right:0; }
        }

        @media(max-width:760px) {
            .container { width:min(100% - 34px,600px); }
            .section { padding:70px 0; }
            .nav-wrap { height:68px; }
            .menu-toggle { display:block; }

            .nav-links {
                display:none;
                position:absolute;
                top:68px;
                left:0;
                right:0;
                padding:13px 22px 20px;
                background:var(--cream);
                border-bottom:1px solid var(--line);
                box-shadow:0 12px 18px #234b3514;
                align-items:stretch;
                gap:2px;
            }

            .nav-links.open {
                display:flex;
                flex-direction:column;
            }

            .nav-links a {
                padding:10px 7px;
                font-size:.95rem;
            }

            .nav-links .nav-cta {
                text-align:center;
                margin-top:5px;
            }
            .account-menu-items {
                position:static;
                min-width:0;
                padding:4px 8px;
                border:0;
                box-shadow:none;
            }

            .hero { min-height:630px; }

            .hero:before {
                background:linear-gradient(90deg,#112d29e8,#112d2990),url('https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1200&q=85') center/cover;
            }

            .hero h1 { font-size:clamp(3.2rem,13vw,4.7rem); }
            .hero p { font-size:1.02rem; }

            .about-grid {
                grid-template-columns:1fr;
                gap:32px;
            }

            .about-art { min-height:350px; }
            .product-grid { grid-template-columns:repeat(2,1fr); gap:14px; }
            .product-image-wrap { height:155px; }
            .product-content { padding:13px; }
            .product-content p { min-height:unset; }

            .catalog-tools { align-items:flex-start; }
            .filters {
                width:100%;
                overflow:auto;
                flex-wrap:nowrap;
                padding-bottom:4px;
            }

            .filter-btn { white-space:nowrap; }
            .search-box { width:100%; }

            .producer-layout { grid-template-columns:1fr; }
            .producer-list { grid-row:2; }
            .map-panel { min-height:420px; }

            .benefit-grid {
                grid-template-columns:1fr;
                gap:13px;
            }

            .benefit-card { padding:22px; }

            .contact-grid {
                grid-template-columns:1fr;
                gap:27px;
            }

            .footer-main {
                grid-template-columns:1fr 1fr;
                gap:25px;
            }

            .footer-brand { grid-column:1/-1; }

            .footer-bottom {
                flex-direction:column;
                gap:7px;
            }
        }

        @media(max-width:440px) {
            .container { width:calc(100% - 28px); }

            .hero-actions {
                align-items:stretch;
                flex-direction:column;
                width:min(100%,290px);
            }

            .hero-actions .btn { width:100%; }
            .product-grid { grid-template-columns:1fr; }
            .product-image-wrap { height:205px; }

            .form-row {
                grid-template-columns:1fr;
                gap:0;
            }

            .contact-form { padding:20px; }

            .footer-main { grid-template-columns:1fr; }
            .footer-brand { grid-column:auto; }

            .producer-actions {
                align-items:flex-start;
                flex-direction:column;
            }

            .map-topbar {
                left:10px;
                right:10px;
                top:10px;
            }

            .map-status {
                left:10px;
                right:10px;
                bottom:10px;
            }
        }

        @media(prefers-reduced-motion:reduce) {
            *,*::before,*::after {
                scroll-behavior:auto!important;
                transition-duration:.01ms!important;
            }
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="#home" aria-label="CocoConnect home">
            <span class="brand-mark" aria-hidden="true">🥥</span>
            <span>CocoConnect</span>
        </a>

        <button class="menu-toggle" id="menu-toggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="main-nav">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
        </button>

        <nav class="nav-links" id="main-nav" aria-label="Main navigation">
            <a href="#about">About</a>
            <a href="#products">Products</a>
            <a href="shop.php">Shop</a>
            <a href="#producers">Producers &amp; Map</a>
            <a href="#why-local">Why Local</a>
            <a href="#contact" class="nav-cta">Get in touch</a>
            <?php if ($currentUser !== null): ?>
                <span class="account-greeting">Hi, <?= $view->escape($currentUser->getFullName()) ?></span>
                <details class="account-menu">
                    <summary>My account</summary>
                    <div class="account-menu-items">
                    <?php foreach ($currentUser->getHomeAccountMenuItems() as $menuItem): ?>
                        <a href="<?= $view->escape($menuItem['path']) ?>"><?= $view->escape($menuItem['label']) ?></a>
                    <?php endforeach; ?>
                    </div>
                </details>
                <form class="logout-form" action="auth.php" method="post">
                    <?= $view->csrfField() ?>
                    <input type="hidden" name="action" value="logout">
                    <button class="nav-cta nav-button" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="#auth" data-auth-open="login">Log in</a>
                <a href="#auth" class="nav-cta" data-auth-open="register">Create account</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($authMessage !== '' && !$authIsError): ?>
    <div class="container auth-success" role="status">
        <?= htmlspecialchars($authMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
    </div>
<?php endif; ?>

<main>

    <!-- HERO -->
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="container hero-content">
            <span class="eyebrow">Rooted in San Pablo City, Laguna</span>

            <h1 id="hero-title">
                Discover Local.<br>
                <span>Connect Naturally.</span>
            </h1>

            <p>
                Explore the richness of San Pablo City's coconut products
                and support the hardworking local producers behind them.
            </p>

            <div class="hero-actions">
                <a class="btn btn-light" href="#products">
                    Explore Products <span aria-hidden="true">→</span>
                </a>

                <a class="btn btn-outline" style="border-color:#ffffff8c;color:white" href="#producers">
                    Find Local Producers
                </a>
            </div>

            <div class="hero-note">
                🌱 &nbsp;Celebrating local makers and the many ways of the coconut
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">
        <div class="container about-grid">
            <div class="about-art">
                <img class="about-photo"
                src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=1000&q=82"
                alt="Fresh coconuts and tropical ingredients arranged on a table"
                loading="lazy">

                <div class="about-badge">
                    <strong>Local first</strong>
                    <span>Made with community in mind</span>
                </div>
            </div>

            <div class="about-copy">
                <span class="eyebrow">A community connection</span>

                <h2>Good things grow when we grow together.</h2>

                <p>
                    CocoConnect is a local product discovery platform created
                    to help people find coconut-based goods and the makers
                    behind them in San Pablo City. It brings the community
                    closer to the everyday products shaped by Filipino skill,
                    creativity, and tradition.
                </p>

                <p>
                    By making local products easier to discover, we hope to
                    help small businesses reach new customers while
                    celebrating the people and livelihoods that keep local
                    coconut culture thriving.
                </p>

                <div class="about-points">
                    <div class="about-point">
                        <span class="check" aria-hidden="true">✓</span>
                        <div>
                            <strong>Made for discovery</strong>
                            <small>Explore familiar favorites and new coconut creations.</small>
                        </div>
                    </div>

                    <div class="about-point">
                        <span class="check" aria-hidden="true">✓</span>
                        <div>
                            <strong>Grounded in community</strong>
                            <small>Connect customers with local producers and their stories.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section class="section products-section" id="products">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">From coconut, with care</span>
                <h2>Explore coconut favorites</h2>
                <p>
                    Browse a selection of products commonly made with coconut.
                    Product descriptions are illustrative; availability varies
                    by local maker.
                </p>
            </div>

            <div class="catalog-tools">
                <div class="filters" role="group" aria-label="Filter products by category">
                    <button class="filter-btn active" data-category="all" aria-pressed="true">All products</button>
                    <button class="filter-btn" data-category="food" aria-pressed="false">Food &amp; pantry</button>
                    <button class="filter-btn" data-category="beauty" aria-pressed="false">Beauty &amp; care</button>
                    <button class="filter-btn" data-category="ingredients" aria-pressed="false">Ingredients</button>
                </div>

                <label class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>
                    <input id="product-search" type="search" placeholder="Search products…" aria-label="Search coconut products">
                </label>
            </div>

            <div class="product-grid" id="product-grid" aria-live="polite"></div>

        </div>
    </section>

    <!-- PRODUCERS AND MAP -->
    <section class="section" id="producers">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">Meet the makers</span>
                <h2>Local producers, on the map</h2>
                <p>Discover the people and small businesses behind local coconut products.</p>
            </div>

            <p class="producer-intro">
                We only show a producer location on the map after its details
                and coordinates have been verified. Help us build this
                directory with accurate community information.
            </p>

            <div class="notice" role="note">
                <span aria-hidden="true">ⓘ</span>
                <span>
                    <strong>Directory note:</strong> The profiles below are
                    clearly marked sample placeholders, not actual businesses.
                    No producer location or contact details have been verified
                    yet, so there are no business markers on the map.
                </span>
            </div>

            <div class="producer-layout">

                <div class="producer-list" id="producer-list" aria-label="Local producer profiles"></div>

                <div>
                    <div class="map-panel">

                        <div class="map-topbar">
                            <input class="map-search" id="producer-search"
                            type="search" placeholder="Filter producer list…"
                            aria-label="Search producer profiles">

                            <button class="map-reset" id="reset-map" type="button">
                                ⌖ Default view
                            </button>
                        </div>

                        <div id="producer-map" role="application"
                        aria-label="OpenStreetMap centered on San Pablo City, Laguna"></div>

                        <div class="map-status" id="map-status" role="status">
                            Loading map...
                        </div>

                    </div>

                    <p class="map-legend">
                        Map data ©
                        <a href="https://www.openstreetmap.org/copyright"
                        target="_blank" rel="noopener noreferrer">
                            OpenStreetMap contributors
                        </a>.
                        The marker shows San Pablo City center for orientation;
                        sample profiles are not mapped.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="section benefits" id="why-local">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">Small choices, lasting impact</span>
                <h2>Why support local?</h2>
                <p>
                    Choosing local coconut products helps create stronger
                    connections between makers and the people they serve.
                </p>
            </div>

            <div class="benefit-grid">

                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">🤝</span>
                    <h3>Support Local Businesses</h3>
                    <p>
                        Help local coconut producers grow, sustain their
                        livelihoods, and reach more customers.
                    </p>
                </article>

                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">🥥</span>
                    <h3>Discover Filipino Products</h3>
                    <p>
                        Explore the variety of useful, delicious, and creative
                        products made from coconuts.
                    </p>
                </article>

                <article class="benefit-card">
                    <span class="benefit-icon" aria-hidden="true">🌿</span>
                    <h3>Strengthen the Community</h3>
                    <p>
                        Keep more connections and opportunities close to home,
                        building a more resilient local economy.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section" id="contact">
        <div class="container contact-grid">

            <div class="contact-copy">
                <span class="eyebrow">Let's connect</span>
                <h2>Have a question or a local story?</h2>

                <p>
                    We'd love to hear from shoppers, coconut makers, and
                    community members. Send a note using the form.
                </p>

                <div class="contact-details">
                    <div class="contact-detail">
                        <span aria-hidden="true">📍</span>
                        <span>San Pablo City, Laguna, Philippines</span>
                    </div>

                    <div class="contact-detail">
                        <span aria-hidden="true">✉️</span>
                        <span>Use the form to get in touch</span>
                    </div>
                </div>
            </div>

            <form class="contact-form" id="contact-form">

                <div class="form-row">
                    <div class="field">
                        <label for="full-name">Full Name</label>
                        <input id="full-name" name="name" type="text"
                        autocomplete="name" required minlength="2"
                        placeholder="Your name">
                    </div>

                    <div class="field">
                        <label for="email">Email Address</label>
                        <input id="email" name="email" type="email"
                        autocomplete="email" required
                        placeholder="you@example.com">
                    </div>
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required
                    minlength="10" placeholder="How can we help?"></textarea>
                </div>

                <button class="btn btn-primary" type="submit">
                    Send message <span aria-hidden="true">→</span>
                </button>

                <p class="form-help">
                    This demo form does not send or store messages.
                    Your message stays in this browser.
                </p>

                <div class="form-feedback" id="form-feedback"
                role="status" aria-live="polite"></div>

            </form>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">

        <div class="footer-main">

            <div class="footer-brand">
                <a class="brand" href="#home">
                    <span class="brand-mark" aria-hidden="true">🥥</span>
                    <span>CocoConnect</span>
                </a>

                <p>
                    Connecting Local Coconut Products to the Community.
                    Discover local coconut goods and the people who make them
                    in San Pablo City.
                </p>
            </div>

            <div class="footer-col">
                <h3>Quick links</h3>
                <div class="footer-links">
                    <a href="#about">About CocoConnect</a>
                    <a href="#products">Explore products</a>
                    <a href="#producers">Producers &amp; map</a>
                    <a href="#why-local">Why support local?</a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Our community</h3>
                <div class="footer-links">
                    <span>San Pablo City, Laguna</span>
                    <span>Philippines</span>
                    <a href="#contact">Contact CocoConnect</a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© <span id="year"></span> CocoConnect. All rights reserved.</p>
            <p>Connecting Local Coconut Products to the Community.</p>
        </div>

    </div>
</footer>

<!-- ACCOUNT DIALOG -->
<dialog id="auth-dialog" class="auth-dialog" aria-labelledby="auth-dialog-title">
    <div class="dialog-inner">
        <button class="dialog-close" id="auth-dialog-close" type="button" aria-label="Close account dialog">×</button>
        <span class="eyebrow">CocoConnect community</span>
        <h3 id="auth-dialog-title">Welcome back</h3>
        <p id="auth-dialog-description">Sign in to your account or create one to join the community.</p>

        <div class="auth-tabs" role="tablist" aria-label="Account options">
            <button class="auth-tab" type="button" role="tab" id="login-tab"
            aria-controls="login-form" aria-selected="true" data-auth-mode="login">Log in</button>
            <button class="auth-tab" type="button" role="tab" id="register-tab"
            aria-controls="register-form" aria-selected="false" data-auth-mode="register">Create account</button>
        </div>

        <div class="auth-feedback" id="auth-feedback" role="alert" aria-live="assertive"
        <?= $authIsError && $authMessage !== '' ? '' : 'hidden' ?>>
            <?= $authIsError ? htmlspecialchars($authMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>
        </div>

        <form class="auth-form" id="login-form" action="auth.php" method="post"
        role="tabpanel" aria-labelledby="login-tab">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="login">

            <div class="field">
                <label for="login-email">Email address</label>
                <input id="login-email" name="email" type="email" required maxlength="254"
                autocomplete="email" value="<?= $authMode === 'login' ? htmlspecialchars($authEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>"
                placeholder="you@example.com">
            </div>

            <div class="field">
                <label for="login-password">Password</label>
                <input id="login-password" name="password" type="password" required maxlength="72"
                autocomplete="current-password" placeholder="Your password">
            </div>

            <button class="btn btn-primary" type="submit">Log in</button>
        </form>

        <form class="auth-form" id="register-form" action="auth.php" method="post"
        role="tabpanel" aria-labelledby="register-tab" hidden>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="register">

            <div class="field">
                <label for="register-name">Full name</label>
                <input id="register-name" name="name" type="text" required minlength="2" maxlength="100"
                autocomplete="name" placeholder="Your name">
            </div>

            <div class="field">
                <label for="register-email">Email address</label>
                <input id="register-email" name="email" type="email" required maxlength="254"
                autocomplete="email" value="<?= $authMode === 'register' ? htmlspecialchars($authEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>"
                placeholder="you@example.com">
            </div>

            <div class="field">
                <label for="register-password">Password</label>
                <input id="register-password" name="password" type="password" required minlength="8" maxlength="72"
                autocomplete="new-password" aria-describedby="password-help" placeholder="At least 8 characters">
                <p class="form-help" id="password-help">Use at least 8 characters.</p>
            </div>

            <button class="btn btn-primary" type="submit">Create account</button>
        </form>
    </div>
</dialog>

<!-- PRODUCT DIALOG -->
<dialog id="product-dialog" aria-labelledby="dialog-title">
    <div class="dialog-inner">
        <button class="dialog-close" id="dialog-close" aria-label="Close product details">×</button>
        <span class="eyebrow">Product overview</span>
        <h3 id="dialog-title"></h3>
        <p id="dialog-description"></p>
        <button class="btn btn-primary btn-small" id="dialog-done" type="button">Done</button>
    </div>
</dialog>

<!-- LEAFLET LIBRARY -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
crossorigin=""></script>

<script>

    // ==========================================
    // COCOCONNECT FRONTEND OOP MODULES
    // ==========================================

    class AbstractModal {
        #dialog;

        constructor(dialogId, closeButtonId) {
            if (new.target === AbstractModal) {
                throw new Error('AbstractModal cannot be instantiated directly.');
            }
            this.#dialog = document.getElementById(dialogId);
            const closeBtn = document.getElementById(closeButtonId);
            closeBtn.addEventListener('click', () => this.close());
            this.#dialog.addEventListener('click', event => {
                if (event.target === this.#dialog) {
                    this.close();
                }
            });
        }

        open() {
            this.#dialog.showModal();
        }

        close() {
            this.#dialog.close();
        }

        isOpen() {
            return this.#dialog.open;
        }
    }

    class ProductModal extends AbstractModal {
        #titleEl;
        #descriptionEl;

        constructor() {
            super('product-dialog', 'dialog-close');
            this.#titleEl = document.getElementById('dialog-title');
            this.#descriptionEl = document.getElementById('dialog-description');
            document.getElementById('dialog-done').addEventListener('click', () => this.close());
        }

        showProduct(name, description) {
            this.#titleEl.textContent = name;
            this.#descriptionEl.textContent =
                description +
                ' This is general product information, not a listing from a specific verified producer.';
            this.open();
        }
    }

    class AuthModal extends AbstractModal {
        #loginForm;
        #registerForm;
        #tabs;
        #titleEl;
        #descriptionEl;

        constructor() {
            super('auth-dialog', 'auth-dialog-close');
            this.#loginForm = document.getElementById('login-form');
            this.#registerForm = document.getElementById('register-form');
            this.#tabs = document.querySelectorAll('.auth-tab');
            this.#titleEl = document.getElementById('auth-dialog-title');
            this.#descriptionEl = document.getElementById('auth-dialog-description');
            this.#bindEvents();
        }

        #bindEvents() {
            document.querySelectorAll('[data-auth-open]').forEach(button => {
                button.addEventListener('click', event => {
                    event.preventDefault();
                    this.openWithMode(button.dataset.authOpen);
                });
            });

            this.#tabs.forEach(tab => {
                tab.addEventListener('click', () => this.setMode(tab.dataset.authMode));
            });
        }

        setMode(mode) {
            const registering = mode === 'register';
            this.#loginForm.hidden = registering;
            this.#registerForm.hidden = !registering;

            this.#titleEl.textContent = registering ? 'Create your account' : 'Welcome back';
            this.#descriptionEl.textContent = registering
                ? 'Create an account to join the CocoConnect community.'
                : 'Sign in to your CocoConnect account.';

            this.#tabs.forEach(tab => {
                tab.setAttribute('aria-selected', String(tab.dataset.authMode === mode));
            });
        }

        openWithMode(mode) {
            this.setMode(mode);
            this.open();
        }
    }

    class AbstractSearchableList {
        #container;
        #searchInput;
        #items;

        constructor(containerId, searchInputId, items) {
            if (new.target === AbstractSearchableList) {
                throw new Error('AbstractSearchableList cannot be instantiated directly.');
            }
            this.#container = document.getElementById(containerId);
            this.#searchInput = document.getElementById(searchInputId);
            this.#items = items;
            this.#searchInput.addEventListener('input', () => this.render());
        }

        getContainer() {
            return this.#container;
        }

        getItems() {
            return this.#items;
        }

        filterItems(query) {
            throw new Error('Subclasses must implement filterItems().');
        }

        renderItem(item, index) {
            throw new Error('Subclasses must implement renderItem().');
        }

        getEmptyStateHtml() {
            return '<p class="empty-state">No items found.</p>';
        }

        render() {
            const query = this.#searchInput.value.trim().toLowerCase();
            const found = this.filterItems(query);

            if (!found.length) {
                this.#container.innerHTML = this.getEmptyStateHtml();
                return;
            }

            this.#container.innerHTML = found
                .map((item, index) => this.renderItem(item, index))
                .join('');
        }
    }

    class ProductCatalog extends AbstractSearchableList {
        #activeCategory = 'all';
        #productModal;

        constructor(products, productModal) {
            super('product-grid', 'product-search', products);
            this.#productModal = productModal;
            this.#bindEvents();
        }

        #bindEvents() {
            document.querySelectorAll('.filter-btn').forEach(button => {
                button.addEventListener('click', () => {
                    this.#activeCategory = button.dataset.category;
                    document.querySelectorAll('.filter-btn').forEach(item => {
                        const selected = item === button;
                        item.classList.toggle('active', selected);
                        item.setAttribute('aria-pressed', String(selected));
                    });
                    this.render();
                });
            });

            this.getContainer().addEventListener('click', event => {
                const button = event.target.closest('.details-btn');
                if (!button) return;
                this.#productModal.showProduct(button.dataset.name, button.dataset.description);
            });
        }

        #imageUrl(id) {
            return `https://images.unsplash.com/${id}?auto=format&fit=crop&w=800&q=78`;
        }

        filterItems(query) {
            return this.getItems().filter(p =>
                (this.#activeCategory === 'all' || p.category === this.#activeCategory) &&
                `${p.name} ${p.description} ${p.label}`.toLowerCase().includes(query)
            );
        }

        getEmptyStateHtml() {
            return '<p class="empty-state">No products match your search. Try another name or category.</p>';
        }

        renderItem(p, i) {
            return `
            <article class="product-card">
                <div class="product-image-wrap">
                    <img class="product-image"
                    src="${this.#imageUrl(p.image)}"
                    alt="${p.name}"
                    ${i > 3 ? 'loading="lazy"' : ''}>

                    <span class="product-category">${p.label}</span>
                </div>

                <div class="product-content">
                    <h3>${p.name}</h3>
                    <p>${p.description}</p>

                    <button class="text-btn details-btn"
                    type="button"
                    data-name="${p.name}"
                    data-description="${p.description}">
                        View Details <span aria-hidden="true">→</span>
                    </button>
                </div>
            </article>
        `;
        }
    }

    class ProducerDirectory extends AbstractSearchableList {
        constructor(producers) {
            super('producer-list', 'producer-search', producers);
        }

        filterItems(query) {
            return this.getItems().filter(p =>
                `${p.name} ${p.specialty} San Pablo City`.toLowerCase().includes(query)
            );
        }

        getEmptyStateHtml() {
            return '<p class="empty-state">No sample profiles match your search.</p>';
        }

        renderItem(p, i) {
            return `

                <article class="producer-card">

                    <span class="sample-label">
                        Sample placeholder · not a real business
                    </span>

                    <h3>${p.name}</h3>

                    <p>${p.description}</p>

                    <div class="producer-meta">
                        <span><strong>Specialty:</strong> ${p.specialty}</span>
                        <span><strong>Location:</strong> San Pablo City (exact location not verified)</span>
                    </div>

                    <div class="producer-actions">

                        <button class="btn btn-outline btn-small sample-location"
                        type="button" data-index="${i}">
                            View Location <span aria-hidden="true">↗</span>
                        </button>

                        <span class="contact-unavailable">
                            Contact details not verified
                        </span>

                    </div>

                </article>

            `;
        }
    }

    class ProducerMapController {
        #defaultCenter = [14.0683, 121.3256];
        #mapStatus;
        #map = null;
        #usingFallbackTiles = false;

        constructor(producerListEl) {
            this.#mapStatus = document.getElementById('map-status');
            this.#init(producerListEl);
        }

        #init(producerListEl) {
            if (typeof L === 'undefined') {
                this.#mapStatus.textContent =
                    'Leaflet library failed to load. Please check your internet connection or browser settings.';
                console.error('Leaflet is not defined. The Leaflet JavaScript library failed to load.');
                return;
            }

            this.#map = L.map('producer-map', { scrollWheelZoom: false }).setView(this.#defaultCenter, 13);

            const tiles = L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                {
                    maxZoom: 19,
                    attribution:
                        '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>'
                }
            );

            const fallbackTiles = L.tileLayer(
                'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
                {
                    subdomains: 'abcd',
                    maxZoom: 19,
                    attribution:
                        '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a> &copy; <a href="https://carto.com/attributions" target="_blank" rel="noopener noreferrer">CARTO</a>'
                }
            );

            tiles.addTo(this.#map);

            tiles.on('loading', () => {
                this.#mapStatus.textContent = 'Loading map...';
            });

            tiles.on('load', () => {
                if (!this.#usingFallbackTiles) {
                    this.#mapStatus.textContent =
                        'Map loaded. The marker shows San Pablo City center; producer locations are not yet verified.';
                    console.log('CocoConnect map successfully loaded.');
                }
            });

            tiles.on('tileerror', event => {
                console.error('Leaflet tile error:', event);
                if (!this.#usingFallbackTiles) {
                    this.#usingFallbackTiles = true;
                    this.#map.removeLayer(tiles);
                    fallbackTiles.addTo(this.#map);
                    this.#mapStatus.textContent =
                        'OpenStreetMap tiles are unavailable. Trying the alternate map source...';
                }
            });

            fallbackTiles.on('load', () => {
                if (this.#usingFallbackTiles) {
                    this.#mapStatus.textContent =
                        'Map loaded using the alternate source. The marker shows San Pablo City center; producer locations are not yet verified.';
                }
            });

            fallbackTiles.on('tileerror', event => {
                console.error('Alternate map tile error:', event);
                this.#mapStatus.textContent =
                    'Map tiles are blocked or unavailable. Check your internet connection or browser access to map providers.';
            });

            L.circleMarker(this.#defaultCenter, {
                radius: 8,
                color: '#234b35',
                weight: 3,
                fillColor: '#fff9ed',
                fillOpacity: 1
            })
                .addTo(this.#map)
                .bindPopup('<strong>San Pablo City center</strong><br>Orientation marker only; no producer locations have been verified.');

            const markerLayer = L.layerGroup().addTo(this.#map);
            const verifiedProducers = [];

            verifiedProducers.forEach(p => {
                if (!Number.isFinite(p.lat) || !Number.isFinite(p.lng)) return;
                const marker = L.marker([p.lat, p.lng]).addTo(markerLayer);
                marker.bindPopup(`<strong>${p.name}</strong><br>${p.specialty}<br>${p.location}`);
                marker.options.producerId = p.id;
            });

            document.getElementById('reset-map').addEventListener('click', () => {
                this.#map.setView(this.#defaultCenter, 13);
                this.#mapStatus.textContent =
                    'Map centered on San Pablo City. No verified producer locations are available yet.';
            });

            producerListEl.addEventListener('click', event => {
                if (!event.target.closest('.sample-location')) return;
                this.#map.invalidateSize();
                this.#map.setView(this.#defaultCenter, 13);
                this.#mapStatus.textContent =
                    'This sample profile has no verified address or coordinates and is not shown as a map marker.';
                document.getElementById('producer-map').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

            window.addEventListener('load', () => {
                setTimeout(() => this.#map.invalidateSize(), 300);
            });

            window.addEventListener('resize', () => {
                this.#map.invalidateSize();
            });
        }
    }

    class ContactFormController {
        #form;
        #feedback;

        constructor() {
            this.#form = document.getElementById('contact-form');
            this.#feedback = document.getElementById('form-feedback');
            this.#form.addEventListener('submit', event => this.#handleSubmit(event));
        }

        #handleSubmit(event) {
            event.preventDefault();
            if (!event.currentTarget.reportValidity()) return;
            this.#feedback.textContent =
                'Thanks for your message. This demo has no message-delivery service, so nothing was sent or stored.';
            this.#feedback.classList.add('show');
            event.currentTarget.reset();
        }
    }

    class MobileNavigationController {
        #menuToggle;
        #nav;

        constructor() {
            this.#menuToggle = document.getElementById('menu-toggle');
            this.#nav = document.getElementById('main-nav');
            this.#bindEvents();
        }

        #bindEvents() {
            this.#menuToggle.addEventListener('click', () => {
                const open = this.#nav.classList.toggle('open');
                this.#menuToggle.setAttribute('aria-expanded', String(open));
                this.#menuToggle.setAttribute(
                    'aria-label',
                    open ? 'Close navigation menu' : 'Open navigation menu'
                );
            });

            this.#nav.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    this.#nav.classList.remove('open');
                    this.#menuToggle.setAttribute('aria-expanded', 'false');
                    this.#menuToggle.setAttribute('aria-label', 'Open navigation menu');
                });
            });
        }
    }

    const products = [
        {
            name: 'Virgin Coconut Oil',
            category: 'beauty',
            label: 'Beauty & care',
            description: 'A versatile oil traditionally pressed from coconut meat; often used in cooking and personal care.',
            image: 'photo-1608571423902-eed4a5ad8108'
        },
        {
            name: 'Coconut Sugar',
            category: 'food',
            label: 'Food & pantry',
            description: 'A caramel-toned sweetener made from coconut palm sap, with a rich, mellow flavor.',
            image: 'photo-1547592180-85f173990554'
        },
        {
            name: 'Coconut Macaroons',
            category: 'food',
            label: 'Food & pantry',
            description: 'Chewy, golden coconut treats often enjoyed as a snack or shared over merienda.',
            image: 'photo-1558961363-fa8fdf82db35'
        },
        {
            name: 'Buko Pie',
            category: 'food',
            label: 'Food & pantry',
            description: 'A beloved Filipino pie featuring tender young coconut in a flaky, golden crust.',
            image: 'photo-1568571780765-9276ac8b75a2'
        },
        {
            name: 'Coconut Jam',
            category: 'food',
            label: 'Food & pantry',
            description: 'A smooth, sweet coconut spread that pairs well with bread, crackers, and local snacks.',
            image: 'photo-1484723091739-30a097e8f929'
        },
        {
            name: 'Coconut Milk',
            category: 'ingredients',
            label: 'Ingredients',
            description: 'A creamy coconut ingredient used in many comforting Filipino dishes and desserts.',
            image: 'photo-1547592180-85f173990554'
        },
        {
            name: 'Coconut-Based Skincare Products',
            category: 'beauty',
            label: 'Beauty & care',
            description: 'Personal-care products made with coconut-derived ingredients. Check individual labels for details.',
            image: 'photo-1608248543803-ba4f8c70ae0b'
        }
    ];

    const producers = [
        {
            name: 'Sample Producer Profile A',
            specialty: 'Coconut food products (sample specialty)',
            description: 'Illustrative directory entry only. Replace with a real producer profile after confirming the business and details.'
        },
        {
            name: 'Sample Producer Profile B',
            specialty: 'Coconut ingredients (sample specialty)',
            description: 'Illustrative directory entry only. This is not a real business listing or verified producer.'
        },
        {
            name: 'Sample Producer Profile C',
            specialty: 'Coconut personal care (sample specialty)',
            description: 'Illustrative directory entry only. Add verified information before publishing an actual producer profile.'
        }
    ];

    const productModal = new ProductModal();
    const authModal = new AuthModal();
    const productCatalog = new ProductCatalog(products, productModal);
    const producerDirectory = new ProducerDirectory(producers);
    new ProducerMapController(producerDirectory.getContainer());
    new ContactFormController();
    new MobileNavigationController();

    <?php if ($authIsError): ?>
        authModal.openWithMode(<?= json_encode($authMode, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
    <?php endif; ?>
    if (window.location.hash === '#auth' && !authModal.isOpen()) {
        authModal.openWithMode('login');
    }

    document.getElementById('year').textContent = new Date().getFullYear();
    productCatalog.render();
    producerDirectory.render();

</script>

</body>
</html>
