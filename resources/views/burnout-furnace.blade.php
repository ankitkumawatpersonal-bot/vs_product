<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title>VS Products | Jewellery Machinery & Equipment</title>

    <meta name="description"
    content="VS Products offers advanced diamond testing machines, jewellery manufacturing machines, laser soldering machines, 3D printers and innovative jewellery technology solutions in Surat, Gujarat, India.">

    <meta name="robots" content="index, follow">

    <meta name="author" content="VS Products">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="canonical" href="https://vsproducts.com/">

    <meta property="og:type" content="website">
    <meta property="og:title"
        content="VS Products | Diamond Testing & Jewellery Machinery">

    <meta property="og:description"
        content="Explore VS Products' advanced diamond testing machines, jewellery manufacturing equipment, laser soldering machines and innovative jewellery technology solutions.">

    <meta property="og:url" content="https://vsproducts.com/">
    <meta property="og:site_name" content="VS Products">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title"
        content="VS Products | Diamond Testing & Jewellery Machinery">

    <meta name="twitter:description"
        content="Advanced diamond testing machines and jewellery manufacturing solutions by VS Products.">

    <link rel="icon" type="image/png" href="/logo1.png">
    <link rel="shortcut icon" href="/logo.webp">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        :root {
            --bg-1: #C0C4C4;
            --bg-2: #FFFFFF;
            --bg-3: #8D8E8E;
            --bg-4: #696969;
            --accent: #24A19C;
            --text: #191B19;
            --text-soft: #4B4F4B;
        }
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        html, body {
            touch-action: auto;
        }
        body {
            text-align: center;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
        }
        .header {
            position: sticky;
            margin-top:0px;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            background: #ffffff;
            justify-content: space-between;
            padding: 20px 90px;
            box-shadow: 0 2px 12px rgba(25, 27, 25, 0.08);
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .img {
            width: 100px;
            height: 100px;
            cursor: pointer;
            object-fit: cover;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .img:hover {
            transform: scale(1.06);
        }
        .navbar {
            display: flex;
            align-items: center;
            gap:60px;
            margin-right: 20px; 
        }
        .navbar a {
            position: relative;
            text-decoration: none;
            font-size: 16px; 
            font-weight: 600;
            color: #000;
            padding: 8px 2px;
            transition: color 0.25s ease;
        }
        .navbar a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0%;
            height: 2px;
            background: #9b0101;
            border-radius: 2px;
            transition: width 0.25s ease;
        }
        .navbar a:hover {
            color: #9b0101;
        }
        .navbar a:hover::after,
        .navbar a.active::after {
            width: 100%;
        }
        .navbar a.active {
            color: #9b0101;
        }
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 6px;
        }
        .menu-toggle span {
            width: 26px;
            height: 3px;
            background: #9b0101;
            border-radius: 2px;
        }
        @media (max-width: 820px) {.header {
                padding: 12px 20px;
            }.navbar {
                position: fixed;
                top: 70px;
                right: 20px;
                left: 20px;
                background: #9b0101;
                border: 1px solid var(--bg-1);
                border-radius: 10px;
                box-shadow: 0 8px 24px rgba(25, 27, 25, 0.15);
                flex-direction: column;
                gap: 6px;
                padding: 14px;
                display: none;
            }.navbar.open {
                display: flex;
            }.navbar a {
                width: 100%;
                padding: 10px 6px;
            }.product-menu {
                width: 100%;
            }.product-popup,.product-popup1,
            .product-popup2,
            .product-popup3{
                position: absolute;
                width:200%;
                margin-top: 4px;
                transform: none;
                box-shadow: none;
                border: 1px solid var(--bg-1);
            }.product-menu:hover .product-popup,.product-popup1,
            .product-popup2,
            .product-popup3 {
                transform: none;
            }.menu-toggle {
                display: flex;
            }.menu-toggle span {
                transition: transform 0.25s ease, opacity 0.25s ease;
            }}.product-menu {
            position: relative;
        }
        .product-link {
            text-decoration: none;
            color: #222;
            display: block;
        }
        .product-popup {
            position: absolute;
            top: calc(70% + 20px);
            left: 30px;
            width: 190px;
            height: 315px;
            border-radius: 8px;
            padding: 15px 20px;
            background-color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 10px);
            transition: opacity 0.3s ease,
                        transform 0.3s ease,
                        visibility 0.3s ease;
            z-index: 1000;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
        }
        .product-popup1 {
            position: absolute;
            top: calc(70% + 20px);
            left: 50px;
            width: 280px;
            height: 505px;
            border-radius: 8px;
            padding: 15px 20px;
            background-color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 10px);
            transition: opacity 0.3s ease,
                        transform 0.3s ease,
                        visibility 0.3s ease;
            z-index: 1000;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
        }
        .product-popup2 {
            position: absolute;
            top: calc(70% + 20px);
            left: 60px;
            width: 250px;
            height: 310px;
            border-radius: 8px;
            padding: 15px 20px;
            background-color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 10px);
            transition: opacity 0.3s ease,
                        transform 0.3s ease,
                        visibility 0.3s ease;
            z-index: 1000;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
        }
        .product-popup3 {
            position: absolute;
            top: calc(70% + 20px);
            left: 60px;
            width: 150px;
            height: 120px;
            border-radius: 8px;
            padding: 15px 20px;
            background-color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 10px);
            transition: opacity 0.3s ease,
                        transform 0.3s ease,
                        visibility 0.3s ease;
            z-index: 1000;
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
        }
        .product-menu:hover .product-popup {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }
        .product-menu:hover .product-popup1{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }
        .product-menu:hover .product-popup2{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }
        .product-menu:hover .product-popup3{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }
        .product-popup a {
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }
        .product-popup1 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }
        .product-popup2 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }
        .product-popup3 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }
        .product-popup a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .product-popup a.active{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .product-popup1 a.active{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .product-popup1 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .product-popup2 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .product-popup3 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        .footer {
            position: relative;
            width: 100%;
            background: #9b0101;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: #ffffff;
            padding: 60px 5% 25px;
            overflow: hidden;
            z-index: 1;
        }
        .footer::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
        }
        .footer-cta {
            text-align: center;
            margin-bottom: 45px;
        }
        .footer-cta h1 {
            font-size: 36px;
            line-height: 1.65;
            font-weight: 700;
            margin-bottom: 24px;
        }
        .contact-btn {
            display: inline-block;
            color: #fff;
            text-decoration: none;
            padding: 10px 18px;
            font-size: 16px;
            transition: 0.3s;
        }
        .contact-btn:hover {
            color: #160039;
        }
        .footer-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 0.8fr 0.7fr;
            gap: 60px;
            padding: 0 10px 55px;
        }
        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 22px;
            font-weight: 700;
            text-align: left;
        }
        .footer-column h4 {
            text-align:left;
            font-size: 16px;
            margin: 25px 0 20px;
        }
        .footer-column p {
            text-align:left;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 14px;
        }
        .quick-links a {
            display: block;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            margin-bottom: 11px;
            transition: 0.3s;
            text-align:left;
        }
        .quick-links a:hover,
        .footer-policy a:hover {
            color: #b9a8e8;
        }
        .footer-bottom {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            font-size: 14px;
        }
        .footer-policy {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .footer-policy a {
            color: #fff;
            text-decoration: none;
        }
        .copyright {
            font-weight: 600;
            line-height: 1.6;
        }
        @media (max-width: 900px) {.footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
            .footer-bottom {
                justify-content: flex-start;
            }}
            @media (max-width: 600px) {.footer {
                padding: 40px 22px 25px;
            }
            .footer-cta h1 {
                font-size: 24px;
                line-height: 1.5;
            }
            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
                padding-bottom: 35px;
            }
            .footer-column h3 {
                font-size: 16px;
            }
            .footer-column p,
            .quick-links a {
                font-size: 14px;
                overflow-wrap: anywhere;
            }
            .footer-bottom {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            .footer-policy {
                gap: 10px;
                font-size: 12px;
            }
            .copyright {
                font-size: 12px;
            }}
        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 6px;
            width: 44px;
            height: 44px;
            padding: 8px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 8px;
            background: #9b0101;
            cursor: pointer;
            flex-shrink: 0;
        }
        .menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: transform .25s ease, opacity .25s ease;
        }
        .menu-toggle.active span:nth-child(1) {
            transform: translateY(9px) rotate(45deg);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: translateY(-9px) rotate(-45deg);
        }
        @media (max-width: 820px) {.header {
                position: relative;
                width: 100%;
                padding: 10px 18px;
                min-height: 74px;
                gap: 12px;
                background: #fff;
            }
            .logo { flex: 0 0 auto; }.img {
                width: 62px;
                height: 62px;
                object-fit: contain;
            }
            .menu-toggle { display: flex; }.navbar {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                width: 100%;
                max-height: calc(100dvh - 80px);
                overflow-y: auto;
                margin: 0;
                padding: 12px 20px 20px;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                background: #9b0101;
                border: 0;
                border-top: 1px solid rgba(255,255,255,.15);
                border-radius: 0 0 12px 12px;
                box-shadow: 0 12px 25px rgba(0,0,0,.25);
                z-index: 1100;
            }
            .navbar.open { display: flex; }.navbar > a,
            .navbar .product-menu > .product-link {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                padding: 14px 4px;
                color: #000;
                border-bottom: 1px solid rgba(255,255,255,.14);
                font-size: 16px;
            }
            .navbar a::after { display: none; }.navbar a:hover,
            .navbar a.active { color: #fff; }.product-menu { width: 100%; }.product-popup,
            .product-popup1,
            .product-popup2,
            .product-popup3 {
                display: none;
                position: static;
                width: 100%;
                height: auto;
                margin: 0 0 8px;
                padding: 8px 12px;
                flex-direction: column;
                gap: 0;
                border: 0;
                border-radius: 8px;
                box-shadow: none;
                opacity: 1;
                visibility: visible;
                transform: none;
            }
            .product-menu.mobile-open .product-popup,
            .product-menu.mobile-open .product-popup1,
            .product-menu.mobile-open .product-popup2,
            .product-menu.mobile-open .product-popup3 {
                display: flex;
            }
            .product-menu:hover .product-popup,
            .product-menu:hover .product-popup1,
            .product-menu:hover .product-popup2,
            .product-menu:hover .product-popup3 {
                opacity: 1;
                visibility: visible;
                transform: none;
            }
        }
        @media (max-width: 480px) {
            .header { 
                padding: 8px 14px; 
                min-height: 68px; 
            }
            .img { 
                width: 54px; 
                height: 54px; 
            }
        }
        .contact-btn {
            background: transparent;
            color: white;
            padding: 9px 18px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        .contact-btn:hover {
            color: #111;
        }
        .contact-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(5px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .contact-box {
            position: relative;
            background: #102b2d;
            color: white;
            width: 100%;
            max-width: 450px;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid rgba(102, 211, 213, 0.5);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
            animation: popupOpen 0.3s ease;
        }
        .contact-box h2 {
            color: #a1e1eb;
            margin: 0 0 10px;
            font-size: 28px;
        }
        .contact-box p {
            color: #ccc;
            margin-bottom: 22px;
        }
        .contact-box input,
        .contact-box textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 14px;
            background: #19383a;
            border: 1px solid #496263;
            border-radius: 5px;
            color: white;
            font-size: 15px;
            box-sizing: border-box;
            outline: none;
        }
        .contact-box input:focus,
        .contact-box textarea:focus {
            border-color: #a1e1eb;
        }
        .contact-box input::placeholder,
        .contact-box textarea::placeholder {
            color: #bbb;
        }
        .contact-box textarea {
            resize: vertical;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 16px;
            background: transparent;
            border: none;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }
        .close-btn:hover {
            color: #a1e1eb;
        }
        .submit-btn {
            width: 100%;
            padding: 13px;
            background: #61cfe0d2;
            color: #111;
            font-weight: bold;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn:hover {
            background: white;
        }
        @keyframes popupOpen {from {
                opacity: 0;
                transform: translateY(20px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @media (max-width: 480px) {.contact-box {
                padding: 28px 20px;
            }
            .contact-box h2 {
                font-size: 24px;
            }
        }
        .floating-whatsapp {
            position: fixed;
            right: 100px;
            bottom: 25px;
            width: 60px;
            height: 60px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            text-decoration: none;
            z-index: 9998;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }
        .floating-whatsapp:hover {
            background: #25D366;
            color: #fff;
            transform: scale(1.1);
        }
        @media (max-width: 600px) {.floating-whatsapp {
                right: 100px;
                bottom: 25px;
                width: 55px;
                height: 55px;
                font-size: 35px;
            }
        }
        @keyframes heroReveal {from {
                opacity: 0;
                transform: translateY(30px);
            }to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .product-card {
            width: 100%;
            min-height: 470px;
            padding: 25px 20px;
            border: 1px solid #eadada;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(80, 0, 0, 0.06);
            transition: all 0.4s ease;
        }
        .product-card:hover {
            transform: translateY(-12px);
            border-color: #9b0101;
            box-shadow: 0 20px 45px rgba(155, 1, 1, 0.13);
        }
        .product-image-link {
            height: 270px;
            background: linear-gradient(145deg, #fffafa, #ffffff);
            border-radius: 16px;
            padding: 12px;
        }
        .product-card:hover .product-image {
            transform: scale(1.09);
        }
        @media (max-width: 1000px) {.product-card {
                min-height: 430px;
            }}@media (max-width: 700px) {.product-card {
                min-height: 420px;
                padding: 20px 15px;
            }.product-image-link {
                height: 260px;
            }}@media (max-width: 450px) {.product-card {
                min-height: 400px;
            }.product-image-link {
                height: 230px;
            }}#introLoader {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100vh;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999999;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }#introLoader img {
            width: 150px;
            max-width: 60%;
            height: auto;
            opacity: 0;
            animation: logoIntro 1.5s ease forwards;
        }#introLoader.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }@keyframes logoIntro {0% {
                opacity: 0;
                transform: scale(0.3) rotate(-25deg);
            }60% {
                opacity: 1;
                transform: scale(1.15) rotate(5deg);
            }100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }}@media (max-width: 576px) {#introLoader img {
                width: 120px;
            }}@media (prefers-reduced-motion: reduce) {#introLoader img {
                animation: none;
                opacity: 1;
                transform: none;
            }}.casting-page {
            font-family: "Poppins", sans-serif;
            color: #222;
            background: #fff;
        }.casting-hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            color: #fff;
            background:
            linear-gradient(90deg, #111 5%, rgba(0,0,0,.85) 40%, rgba(0,0,0,.15)),
            url("burnout.png") center/cover no-repeat;
        }.hero-content {
            max-width: 620px;
        }.hero-content span {
            color: #d4ae65;
            letter-spacing: 4px;
            font-size: 13px;
            font-weight: 600;
        }.hero-content h1 {
            font-size: clamp(42px, 6vw, 70px);
            line-height: 1.2;
            margin: 20px 0;
            font-weight: 700;
        }.hero-content h1 em {
            color: #d4ae65;
            font-style: normal;
        }.hero-content p {
            color: #ddd;
            line-height: 1.9;
            font-size: 15px;
        }.gold-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 14px 30px;
            background: #c7a15e;
            color: #111;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }.gold-btn:hover {
            background: #fff;
            transform: translateY(-4px);
        }.casting-intro {
            padding: 100px 8%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;  
        }
        .casting-intro img {
            width: 80%;
            height: 620px;
            object-fit: cover;
            border-radius: 5px;
        }
        .casting-intro1 {
            padding: 100px 8%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            background-color: #f1ece4;
        }.casting-intro1 img {
            width: 50%;
            height: 500px;
            object-fit: cover;
            border-radius: 5px;
        }.section-label {
            color: #bd9149;
            font-size: 13px;
            letter-spacing: 3px;
            font-weight: 700;
        }.intro-text h2,
        .section-heading h2 {
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.3;
            margin: 18px 0;
        }.intro-text p,
        .section-heading p {
            color: #777;
            font-size: 14px;
            line-height: 2;
        }.casting-products {
            background: #f7f6f2;
            padding: 90px 8%;
        }.section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 50px;
        }.product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }.product-card {
            background: white;
            overflow: hidden;
            border: 1px solid #e9e4d9;
            transition: .4s;
        }.product-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 18px 35px rgba(0,0,0,.12);
        }.product-img {
            height: 270px;
            overflow: hidden;
            background: #fff;
            padding: 12px;
        }.product-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: .5s;
        }.product-card:hover .product-img img {
            transform: scale(1.07);
        }.product-info {
            padding: 25px;
        }.product-info small {
            color: #b18a49;
            letter-spacing: 2px;
            font-weight: 600;
        }.product-info h3 {
            font-size: 19px;
            margin: 12px 0;
        }.product-info p {
            font-size: 13px;
            line-height: 1.9;
            color: #777;
        }.product-info a {
            display: inline-block;
            margin-top: 18px;
            color: #a47d3c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }.casting-process {
            padding: 90px 8%;
            background: #171717;
            color: white;
        }.casting-process .section-heading p {
            color: #aaa;
        }.process-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }.process-card {
            padding: 25px 20px;
            border-top: 2px solid #c7a15e;
        }.process-card span {
            color: #c7a15e;
            font-size: 32px;
            font-weight: 700;
        }.process-card h3 {
            margin: 15px 0;
            font-size: 18px;
        }.process-card p {
            color: #aaa;
            font-size: 13px;
            line-height: 1.9;
        }.casting-contact {
            margin: 80px 8%;
            padding: 65px 25px;
            background: #f4f0e8;
            text-align: center;
        }.casting-contact h2 {
            font-size: clamp(25px, 4vw, 38px);
            margin-bottom: 15px;
        }.casting-contact p {
            color: #777;
            font-size: 14px;
        }@media(max-width: 900px) {.product-grid {
                grid-template-columns: repeat(2, 1fr);
            }.casting-intro {
                grid-template-columns: 1fr;
            }
            .casting-intro1 {
                grid-template-columns: 1fr;
            }.process-grid {
                grid-template-columns: repeat(2, 1fr);
            }}@media(max-width: 600px) {.casting-hero {
                min-height: 470px;
                padding: 60px 6%;
            }.casting-intro,
            .casting-intro1,
            .casting-products,
            .casting-process {
                padding: 65px 6%;
            }.product-grid,
            .process-grid {
                grid-template-columns: 1fr;
            }.casting-contact {
                margin: 50px 6%;
            }}.product-image-link {
            display: block;
            text-decoration: none;
        }.product-title {
            color: #222;
            text-decoration: none;
        }.product-title:hover {
            color: #b18a49;
        }.product-card {
            cursor: pointer;
        }.header {
            position: sticky;
            top: 0;
            z-index: 9999;
            width: 100%;
            min-height: 85px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px clamp(20px, 5vw, 75px);
            background: #fff;
            box-shadow: 0 2px 12px rgba(25, 27, 25, 0.08);
            gap: 20px;
        }.logo {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }.img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            cursor: pointer;
            transition: transform .25s ease;
        }.img:hover {
            transform: scale(1.05);
        }.navbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: clamp(55px, 2vw, 30px);
        }.navbar a {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 2px;
            color: #000;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: color .25s ease;
        }.navbar a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #9b0101;
            transition: width .25s ease;
        }.navbar a:hover,
        .navbar a.active {
            color: #9b0101;
        }.navbar a:hover::after,
        .navbar a.active::after {
            width: 100%;
        }.menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 6px;
            width: 44px;
            height: 44px;
            padding: 8px;
            border: none;
            border-radius: 8px;
            background: #9b0101;
            cursor: pointer;
            flex-shrink: 0;
        }.menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: .25s ease;
        }.product-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }.product-popup,
        .product-popup1,
        .product-popup2,
        .product-popup3 {
            position: absolute;
            top: 100%;
            left: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
            height: auto;
            max-height: 75vh;
            overflow-y: auto;
            padding: 12px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .15);
            text-align: left;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: .25s ease;
            z-index: 1000;
        }.product-popup  { width: 160px; }.product-popup1 { width: 240px; }.product-popup2 { width: 200px; }.product-popup3 { width: 120px; }.product-menu:hover .product-popup,
        .product-menu:hover .product-popup1,
        .product-menu:hover .product-popup2,
        .product-menu:hover .product-popup3 {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }.product-popup a,
        .product-popup1 a,
        .product-popup2 a,
        .product-popup3 a {
            display: block;
            padding: 9px 12px;
            margin: 0;
            color: #222;
            font-size: 14px;
            text-decoration: none;
            border-radius: 6px;
        }.product-popup a:hover,
        .product-popup1 a:hover,
        .product-popup2 a:hover,
        .product-popup3 a:hover,
        .product-popup a.active,
        .product-popup1 a.active,
        .product-popup2 a.active,
        .product-popup3 a.active{
            background: #9b0101;
            color: #fff;
        }
        #navbar .product-popup1 a.active {
            display: block;
            background-color: #9b0101 !important;
            color: #ffffff !important;
            font-size: 14px;
            line-height: 1.4;
            padding: 9px 12px;
            border-radius: 6px;
            opacity: 1;
            visibility: visible;
        }
        .product-popup a::after,
        .product-popup1 a::after,
        .product-popup2 a::after,
        .product-popup3 a::after {
            display: none;
        }@media (max-width: 1024px) {.header {
                min-height: 75px;
                padding: 8px 22px;
            }.img {
                width: 62px;
                height: 62px;
            }.menu-toggle {
                display: flex;
            }.navbar {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                max-height: calc(100dvh - 75px);
                overflow-y: auto;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 12px 22px 20px;
                margin: 0;
                background: #fff;
                box-shadow: 0 10px 20px rgba(0, 0, 0, .12);
            }.navbar.open {
                display: flex;
            }.navbar > a,
            .navbar .product-menu > .product-link {
                display: flex;
                justify-content: space-between;
                width: 100%;
                padding: 13px 5px;
                font-size: 15px;
                border-bottom: 1px solid #eee;
            }.navbar a::after {
                display: none;
            }.product-menu {
                width: 100%;
            }.product-popup,
            .product-popup1,
            .product-popup2,
            .product-popup3 {
                display: none;
                position: static;
                width: 100%;
                max-height: none;
                overflow: visible;
                padding: 5px 12px;
                background: #fff8f8;
                box-shadow: none;
                opacity: 1;
                visibility: visible;
                transform: none;
            }.product-menu.mobile-open .product-popup,
            .product-menu.mobile-open .product-popup1,
            .product-menu.mobile-open .product-popup2,
            .product-menu.mobile-open .product-popup3 {
                display: flex;
            }.product-popup a,
            .product-popup1 a,
            .product-popup2 a,
            .product-popup3 a {
                font-size: 14px;
            }}@media (max-width: 576px) {.header {
                min-height: 65px;
                padding: 6px 14px;
            }.img {
                width: 52px;
                height: 52px;
            }.menu-toggle {
                width: 40px;
                height: 40px;
            }.navbar {
                padding: 10px 15px 18px;
                max-height: calc(100dvh - 65px);
            }.navbar > a,
            .navbar .product-menu > .product-link {
                font-size: 14px;
                padding: 12px 5px;
            }}@media (max-width: 360px) {.header {
                padding: 6px 10px;
            }.img {
                width: 46px;
                height: 46px;
            }.menu-toggle {
                width: 38px;
                height: 38px;
            }.navbar {
                padding-left: 12px;
                padding-right: 12px;
            }}
            
        /* RHODIUM MACHINE KEY FEATURES */
        .rhodium-features {
            position: relative;
            padding: 95px 8%;
            background: #ececea;
            overflow: hidden;
        }
        .rhodium-features::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            right: -150px;
            top: -150px;
            border-radius: 50%;
            background: rgba(199,161,94,.10);
        }
        .rhodium-features .section-heading { position: relative; z-index: 1; }
        .rhodium-features .section-heading p { padding-left: 0; }
        .rhodium-feature-grid {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        .rhodium-feature-card {
            position: relative;
            min-height: 235px;
            padding: 28px 24px;
            text-align: left;
            background: #fff;
            border: 1px solid #e9e2d5;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(30,25,15,.035);
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }
        .rhodium-feature-card:hover {
            transform: translateY(-7px);
            border-color: #c7a15e;
            box-shadow: 0 18px 35px rgba(30,25,15,.10);
        }
        .rhodium-feature-number {
            position: absolute;
            top: 19px;
            right: 21px;
            color: #e8e0d1;
            font-size: 25px;
            font-weight: 800;
        }
        .rhodium-feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin-bottom: 22px;
            border-radius: 50%;
            color: #a47d3c;
            background: #f5efe3;
            font-size: 22px;
        }
        .rhodium-feature-card h3 {
            margin: 0 0 10px;
            color: #222;
            font-size: 17px;
        }
        .rhodium-feature-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.85;
        }
        @media (max-width: 1050px) {
            .rhodium-feature-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            .rhodium-features { padding: 65px 6%; }
            .rhodium-feature-grid { grid-template-columns: 1fr; gap: 15px; }
            .rhodium-feature-card { min-height: 0; padding: 24px 21px; }
        }

        .bf-spec-panel{width:100%; height: 45vh;}
        .bf-feature-panel h4,.bf-spec-panel h4{font-size:25px;margin:40px 0 18px;color: #122544 }
        .bf-feature-panel h4 i,.bf-spec-panel h4 i{color:var(--bf-blue);margin-right:8px}
        .bf-feature-list{list-style:none;padding:0;margin:0;display:grid;gap:0}
        .bf-feature-list li{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #edf1f6;color: #46546a;font-size:16px;line-height:1.6}
        .bf-feature-list li>i{flex:0 0 28px;width:28px;height:28px;border-radius:7px;display:grid;place-items:center;background: #fcf8ea;color: var(--bf-blue);font-size:13px}
        .bf-table-wrap{width:100%;overflow-x:auto;border:1px solid var(--bf-line);border-radius:9px; padding-left:200px;padding-right:200px; padding-top:30px;}
        .bf-table{width:100%;min-width:650px;border-collapse:collapse;text-align:center;font-size:13px}
        .bf-table th{background: #d3b685;color: #fff;padding:13px 10px;font-size:13px;text-transform:uppercase;letter-spacing:.3px}
        .bf-table td{padding:13px 9px;border:1px solid #e3e9f1;color: #263a59;white-space:nowrap}
        .bf-table tbody tr:nth-child(even){background: #fcf9f2; }
        .bf-table tbody tr:hover{background: #e9e3d5 }
        .thead{ background: #c7a15e; color: #fff; }
        .thead th{font-size:14px;}

        /* Burnout Furnace Image - Mobile Responsive */
.casting-intro img {
    width: 100%;
    max-width: 500px;
    height: auto;
    max-height: 550px;
    object-fit: contain;
    display: block;
    margin: 0 auto;
    border-radius: 5px;
}

@media (max-width: 768px) {
    .casting-intro {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 40px 20px;
    }

    .casting-intro img {
        width: 100%;
        height: auto;
        max-height: 480px;
        object-fit: contain;
    }
}

.casting-intro1 img {
    width: 100%;
    max-width: 500px;
    height: auto;
    max-height: 550px;
    object-fit: contain;
    display: block;
    margin: 0 auto;
    border-radius: 5px;
}

@media (max-width: 768px) {
    .casting-intro1 {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 40px 20px;
    }

    .casting-intro1 img {
        width: 100%;
        height: auto;
        max-height: 480px;
        object-fit: contain;
    }
}
    </style>
</head>
<body>
        
        <header class="header">
            <div class="logo">
                <img class="img" src="logo1.png" alt="logo" onerror="this.style.background='var(--text)'">
            </div>

            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>   
            </button>

            <nav class="navbar" id="navbar">
                <a href="/" >Home</a> 
                <div class="product-menu">
                    <a href="#alloys" class="product-link">
                        Alloys <i class="fa-solid fa-chevron-down"></i>
                    </a>

                    <div class="product-popup">
                        <a href="/yellow"> Yellow Alloys </a>
                        <a href="/pink"> Pink Alloys </a>
                        <a href="/white"> White Alloys </a>
                        <a href="/silver" > Silver Alloys </a>
                        <a href="/platinum"> Platinum Alloys </a>
                        <a href="/solder"> Solder Alloys </a>
                    </div>
                </div>
                <div class="product-menu">
                    <a href="#equipment" class="product-link active"> Equipment <i class="fa-solid fa-chevron-down"></i></a>
                    <div class="product-popup1">
                        <a href="/burnout-furnace" class="active"> Burnout Furnace</a>
                        <a href="/casting-equipment"> Casting Machine </a>
                        <a href="/master-blasting"> Master Blasting</a>
                        <a href="/electro-polish"> Electro Polish </a>
                        <a href="/rhodium-machine"> Rhodium Machine </a>
                        <a href="/laser-welding-machine"> Laser Welding Machine </a>
                        <a href="/powder-investment-machine"> Powder Investment Machine </a>                        
                    </div>
                </div>

                <div class="product-menu">
                    <a href="#cansumables" class="product-link"> Cansumables<i class="fa-solid fa-chevron-down"></i></a>
                    <div class="product-popup2">
                        <!-- <a href="/chemical-cansumables"> Chemical Cansumables </a> -->
                        <a href="/elctro-polish-chemical"> Elctro Polish Chemical </a>
                        <a href="/plating-solution"> Plating Solution </a>
                        <!-- <a href="/burnout-furnace"> Burnout Furnace</a> -->
                        <!-- <a href="/microscope"> Microscope </a> -->
                        <a href="/micro-motor"> Micro Motor </a>
                    </div>
                </div>
                
                <a href="/diamond-testing-machine"> Diamond Testing Machine </a>
                <a href="/gold-testing-machine"> Gold Testing Machine </a>
                <div class="product-menu">
                    <a href="#about" class="product-link">
                        About <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="product-popup3">
                        <a href="/about-us"> About Us </a>
                        <a class="contact-btn" id="openContact">Contact Us</a>
                    </div>
                </div>
            </nav>
            
        </header>

<div class="casting-page">

<section class="casting-hero">
    <div class="hero-content">
        <span>ADVANCED JEWELLERY MACHINERY</span>

        <h1>
            Precision <em>Burnout Furnaces</em>
            
        </h1>

        <p>
           Reliable electric burnout solutions designed for 
           investment mould preparation, wax elimination 
           and consistent results in jewellery casting.
        </p>

        <a href="#key-features" class="gold-btn">
            EXPLORE KEY FEATURES →
        </a>
    </div>
</section>

<section class="casting-intro">

    <div>
        <img
        src="burnout.png"
        alt="Professional Jewellery Vacuum Casting Machine"
        loading="lazy">
    </div>

    <div class="intro-text">
        <span class="section-label"> Burnout Fernance</span>

        <h2>Advanced Electric Burnout Furnace for Precision Jewellery Casting</h2>

        <p>
            Our Electric Burnout Furnace is designed to deliver uniform heating and 
            reliable performance for professional jewellery casting applications. 
            Engineered with advanced heating technology and durable insulation, it 
            ensures efficient wax elimination, consistent temperature control and 
            proper investment mould preparation.
        </p>

        <p>
            Ideal for jewellery manufacturers and casting workshops, our burnout 
            furnace helps achieve dependable results and smooth production workflows.
        </p>

        <a href="#equipment" class="gold-btn">
            VIEW MACHINERY →
        </a>
    </div>

</section>


<section class="rhodium-features" id="key-features">
    <div class="section-heading">
        <span class="section-label">MACHINE HIGHLIGHTS</span>
        <h2>Key Features of Our Burnout Furnace Machine</h2>
        <p>
            Designed to support a controlled electro polishing process, 
            smooth surface finishing and enhanced shine for jewellery components.
        </p>
    </div>

    <div class="rhodium-feature-grid">
        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">01</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-fan"></i></div>
            <h3> Advanced Hot Air Circulation </h3>
            <p> In this type fan will rotate forcaed hot air into chambar with the help of 3 to 4 sides heating elements for uniform flask heating. </p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">02</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-flask"></i></div>
            <h3> Ideal for Wax Setting </h3>
            <p> Manily suitable for wax setting, plain casting of 92 - 95.</p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">03</span>
            <div class="rhodium-feature-icon"><i class="fa-regular fa-clock"></i></div>
            <h3> Timer Facility </h3>
            <p> 99 hours delay facility. </p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">04</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-temperature-half"></i></div>
            <h3>Temperature Control</h3>
            <p> Temperature controller, which will be operated remotely also. </p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">05</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-fan"></i></div>
            <h3>Efficient Air Circulation System</h3>
            <p> S.S. Air circulation fan with S.S. cone, Maffle and Grill for even heat distribution. </p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">06</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-sliders"></i></div>
            <h3> Control Panel </h3>
            <p> Control Panel consist of 5 program 16 step PID along with Safety.</p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">07</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <h3> High-Quality Thermal Insulation</h3>
            <p> Durable heating insulation for minimum heat loss. </p>
        </article>

        <article class="rhodium-feature-card">
            <span class="rhodium-feature-number">08</span>
            <div class="rhodium-feature-icon"><i class="fa-solid fa-cube"></i></i></div>
            <h3>Space-Saving Design</h3>
            <p> Space saving technology for maximum utilisation of space. </p>
        </article>
    </div>
</section>

<section>
    <div class="bf-spec-panel">
        <h4><i class="fa-solid fa-ruler-combined"></i> Technical Specifications</h4>
        <div class="bf-table-wrap">
            <table class="bf-table">
                <tbody>
                    <thead class="thead"><tr><th>Model No.</th><th>Flask No.</th><th>Chamber Size</th><th>Body Size</th><th>Phase</th><th>Max. Temp.</th></tr></thead>
                    <tr><td>BF 06</td><td>6</td><td>12"W × 17"D × 12"H</td><td>29"W × 29"D × 26"H</td><td>Single</td><td>750°C</td></tr>
                    <tr><td>BF 09</td><td>9</td><td>17"W × 17"D × 12"H</td><td>35"W × 29"D × 26"H</td><td>Three</td><td>750°C</td></tr>
                    <tr><td>BF 12</td><td>12</td><td>17"W × 23"D × 12"H</td><td>35"W × 35"D × 26"H</td><td>Three</td><td>750°C</td></tr>
                    <tr><td>BF 15</td><td>15</td><td>17"W × 28"D × 12"H</td><td>35"W × 40"D × 26"H</td><td>Three</td><td>750°C</td></tr>
                    <tr><td>BF 16</td><td>16</td><td>22"W × 23"D × 12"H</td><td>40"W × 35"D × 26"H</td><td>Three</td><td>750°C</td></tr>
                    <tr><td>BF 21</td><td>21 (12+9)</td><td>17"W × 23"D × 18"H</td><td>35"W × 35"D × 32"H</td><td>Three</td><td>750°C</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="casting-intro1">

    <div>
        <img
        src="dust.png"
        alt="Professional Jewellery Vacuum Casting Machine"
        loading="lazy">
    </div>

    <div class="intro-text">
        <span class="section-label"> Dust Burnout Fernance</span>

        <h2>Advanced Electric Dust Burnout Furnace for Precision Jewellery Casting</h2>

        <p>
            Our Electric Dust Burnout Furnace is designed to provide efficient heating 
            and reliable performance for professional jewellery casting applications. 
            Its advanced heating system supports uniform temperature distribution, 
            effective wax elimination and proper investment mould preparation.
        </p>

        <p>
            Designed for jewellery manufacturers and casting workshops, it 
            helps maintain a controlled burnout process and supports 
            consistent casting quality.
        </p>

        <a href="#equipment" class="gold-btn">
            VIEW MACHINERY →
        </a>
    </div>

</section>

<section>
    <div class="bf-spec-panel">
        <h4><i class="fa-solid fa-ruler-combined"></i> Technical Specifications</h4>
        <div class="bf-table-wrap">
            <table class="bf-table">
                <tbody>
                    <thead class="thead"><tr><th>Model No.</th><th>Capacity</th><th>No. of Trays</th><th>Tray Size</th><th>Chamber Size</th><th>Body Size</th></tr></thead>
                    <tr><td>DB05</td><td>5 kg</td><td>1</td><td>10"W × 15"D × 4"H</td><td>16"W × 20"D × 10"H</td><td>32.5"W × 28"D × 22"H</td></tr>
                    <tr><td>DB09</td><td>9 kg</td><td>2</td><td>10"W × 15"D × 3.5"H</td><td>16"W × 20"D × 15"H</td><td>32.5"W × 28"D × 26"H</td></tr>
                    <tr><td>DB12</td><td>12 kg</td><td>3</td><td>10"W × 15"D × 3"H</td><td>16"W × 20"D × 18"H</td><td>32.5"W × 28"D × 29"H</td></tr>
                    <tr><td>DB15</td><td>15 kg</td><td>4</td><td>10"W × 15"D × 4"H</td><td>16"W × 20"D × 22"H</td><td>32.5"W × 28"D × 33"H</td></tr>
                    <tr><td>DB18</td><td>18 kg</td><td>5</td><td>10"W × 15"D × 4"H</td><td>16"W × 20"D × 27"H</td><td>32.5"W × 28"D × 38"H</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="casting-products" id="equipment">

    <div class="section-heading">
        <span class="section-label">OUR MACHINERY</span>
        <h2>Casting Equipment Solutions</h2>

        <p>
            Explore professional equipment for jewellery casting,
            metal melting and mould preparation.
        </p>
    </div>

    <div class="product-grid">

        <div class="product-card">

            <a href="{{ url('/casting-equipment') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('casting intro.png') }}"
                        alt="Electro Polishing Machine"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>01 / JEWELLERY CASTING</small><br>

                <a href="{{ url('/casting-equipment') }}"
                class="product-title">

                    <h3> Casting Machine</h3>

                </a>

                <p>
                    Advanced jewellery casting machine designed for precision, 
                    consistent performance and high-quality casting results, 
                    ensuring efficiency in jewellery manufacturing.
                </p>

            </div>

        </div>

        <div class="product-card">

            <a href="{{ url('/electro-polish') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('electro-polish.png') }}"
                        alt="Induction Melting Furnace"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>02 / SURFACE FINISHING</small><br>

                <a href="{{ url('/electro-polish') }}"
                class="product-title">

                    <h3> Electro Polishing Machine</h3>

                </a>

                <p>
                    Designed for precision electrochemical polishing
                    of jewellery components, delivering smooth surfaces,
                    enhanced shine and refined finishing.
                </p>

            </div>

        </div>

        <div class="product-card">

            <a href="{{ url('/rhodium-machine') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('/rhodium machine1.png') }}"
                        alt="Induction Melting Furnace"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>03 / SURFACE FINISHING</small><br>

                <a href="{{ url('/rhodium-machine') }}"
                class="product-title">

                    <h3> Rhodium Machine</h3>

                </a>

                <p>
                    Provides precise rhodium plating with a brilliant white finish, 
                    enhanced shine and long-lasting surface protection for jewellery.
                </p>

            </div>

        </div>

        <div class="product-card">

            <a href="{{ url('/master-blasting') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('master blasting.png') }}"
                        alt="Centrifugal Casting Machine"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>04 / PRECISION FINISHING</small><br>

                <a href="{{ url('/centrifugal-casting-machine') }}"
                class="product-title">
                    <h3> Master Blasting Machine </h3>
                </a>

                <p>
                    Designed for efficient abrasive blasting and uniform 
                    surface treatment of jewellery components, helping 
                    achieve consistent texture, effective cleaning and 
                        professional finishing.
                </p>

            </div>

        </div>

        <div class="product-card">

            <a href="{{ url('/laser-welding-machine') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('laser welding.png') }}"
                        alt="Centrifugal Casting Machine"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>05 / LASER TECHNOLOGY</small><br>

                <a href="{{ url('/laser-welding-machine') }}"
                class="product-title">
                    <h3> Laser Welding Machine </h3>
                </a>

                <p>
                    Designed for precision laser welding of jewellery
                    components, ensuring strong joints, accurate
                    detailing and professional finishing.
                </p>

            </div>

        </div>

        <div class="product-card">

            <a href="{{ url('/powder-investment-machine') }}"
            class="product-image-link">

                <div class="product-img">
                    <img
                        src="{{ asset('powder1.png') }}"
                        alt="Centrifugal Casting Machine"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <small>06 / CASTING TECHNOLOGY</small><br>

                <a href="{{ url('/powder-investment-machine') }}"
                class="product-title">
                    <h3> Powder Investment Machine </h3>
                </a>

                <p>
                    Designed for jewellery casting, delivering smooth, 
                    bubble-free slurry for high-quality investment moulds.
                </p>

            </div>

        </div>
        

    </div>

</section>

<section class="casting-process">

    <div class="section-heading">
        <span class="section-label">OUR PROCESS</span>
        <h2>From Design to Final Burnout Furnace</h2>

        <p>
            Precision Heating. Clean Burnout. Better Casting Results.   
        </p>
    </div>

    <div class="process-grid">

        <div class="process-card">
            <span>01</span>
            <h3>Wax Pattern</h3>
            <p>
                Prepare wax patterns according to the required jewellery design.
            </p>
        </div>

        <div class="process-card">
            <span>02</span>
            <h3>Investment Mould</h3>
            <p>
                Place the wax pattern in an investment flask and prepare the mould.
            </p>
        </div>

        <div class="process-card">
            <span>03</span>
            <h3>Burnout Process</h3>
            <p>
                Heat the investment mould in the burnout furnace to eliminate wax and prepare the cavity.
            </p>
        </div>

        <div class="process-card">
            <span>04</span>
            <h3>Final Finishing</h3>
            <p>
                Prepare the mould for molten metal pouring and the next casting stage.
            </p>
        </div>

    </div>

</section>

<section class="casting-contact">

    <span class="section-label">LET'S CONNECT</span>

    <h2>Find the Right Burnout Solution</h2>

    <p>
        Looking for advanced jewellery casting equipment?
        Contact our team to discuss your requirements.
    </p>

    <a href="#" class="gold-btn" id="contactUs">
        CONTACT US →
    </a>

</section>

</div>
<div class="contact-overlay" id="contactPopup">
        <div class="contact-box">
            <button type="button" class="close-btn" id="closecontact">&times;</button>

            <h2>Contact Us</h2>
            <p>Let's discuss your project and ideas.</p>

            <form id="contactForm">
                @csrf

                <input type="text" id="name" name="name" placeholder="Your Name" required>

                <input type="email" id="email" name="email" placeholder="Your Email" required>

                <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>

                <textarea id="message" name="message" placeholder="Your Message" rows="4" required></textarea>

                <button type="submit" class="submit-btn"> Send Message </button>
            </form>
            <p id="formStatus"></p>
        </div>
    </div>
<footer class="footer">

        <div class="footer-cta">
            <h1>Let's put our minds into motion,<br>
                Let's grow together</h1>
        </div>

        <div class="footer-container">

            <div class="footer-column company" id="footer-column">
                <h3>CORPORATE HEADQUARTERS:</h3>

                <p>
                    VS PRODUCTS 
                </p>

                <p>
                    Address: Ground Floor, R.S.No. 401/1-2 Plot No.9 <br>
                    Kiran Medical Store Lane, Vasta Devdi Road, <br>North Zone Library,<br>
                    Katargam, Surat - 395004.
                </p>

            </div>

            <div class="footer-column quick-links" id="quick-links">
                <h3>QUICK LINK</h3>

                <a href="/">Home</a>
                <a href="/yellow"> Yellow Alloys </a>
                <a href="/burnout-furnace"> Burnout Furnace</a>
                <a href="/elctro-polish-chemical"> Elctro Polish Chemical </a>
                <a href="/diamond-testing-machine"> Diamond Testing Machine </a>
                <a href="/gold-testing-machine"> Gold Testing Machine </a>
                <a href="/about-us">About Us</a>
                <a href="/" id="footerContact">Contact Us</a>
            </div>

            <!-- Contact -->
            <div class="footer-column contact" id="contect">
                <h3>CONTACT US</h3>

                <h4>SALES INQUIRY</h4>
                <p>
                    Phone : +91 2613178288<br>
                    Email : info@vsproduct.in
                </p>

                <!-- <h4>FOLLOW US</h4>

                <div class="social-icons">
                    <a href="https://www.youtube.com/@LDTECS" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://www.instagram.com/ld_tecs/" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/authwall?trk=bf&trkInfo=AQF6SVfDW8dMpQAAAaGgRYjQDDWKlkCxtYSNKhF1yF23BYZARKJpU-uVm1s6s28WnW9_c-7nLmx5buf2Q9Yxv0JXgiVC_K0sQmz0BFS_A6KRG4uwJWtbZ191Nsi2ch4PtaQ2G-s=&original_referer=&sessionRedirect=https%3A%2F%2Fwww.linkedin.com%2Fcompany%2Fldtecs%2F%3FviewAsMember%3Dtrue" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div> -->
            </div>

        </div>

        <div class="footer-bottom">

            <div class="footer-policy">
                <a href="#privacy">Privacy Policy</a>
                <span>-</span>
                <a href="#terms">Terms and Conditions</a>
                
            </div>

            <p class="copyright">
                © 2026 VS PRODUCTS INDIA. All rights reserved.
            </p>

        </div>

    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.13.0/ScrollTrigger.min.js"></script>
<script src="{{ secure_asset('script.js') }}"></script>
    
    <script>

        // Mobile navigation and product dropdowns
        const menuToggle = document.getElementById("menuToggle");
        const navbar = document.getElementById("navbar");
        const productMenus = document.querySelectorAll(".product-menu");

        function closeMobileMenu() {
            if (!navbar || !menuToggle) return;
            navbar.classList.remove("open");
            menuToggle.classList.remove("active");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Open navigation menu");
            productMenus.forEach(menu => menu.classList.remove("mobile-open"));
        }

        if (menuToggle && navbar) {
            menuToggle.addEventListener("click", () => {
                const isOpen = navbar.classList.toggle("open");
                menuToggle.classList.toggle("active", isOpen);
                menuToggle.setAttribute("aria-expanded", String(isOpen));
                menuToggle.setAttribute(
                    "aria-label",
                    isOpen ? "Close navigation menu" : "Open navigation menu"
                );
            });

            productMenus.forEach(menu => {
                const link = menu.querySelector(":scope > .product-link");
                if (!link) return;

                link.addEventListener("click", event => {
                    if (window.innerWidth <= 1024) {
                        event.preventDefault();
                        const wasOpen = menu.classList.contains("mobile-open");
                        productMenus.forEach(item => item.classList.remove("mobile-open"));
                        if (!wasOpen) menu.classList.add("mobile-open");
                    }
                });
            });

            navbar.querySelectorAll("a").forEach(link => {
                link.addEventListener("click", () => {
                    const isDropdownHeading =
                        link.classList.contains("product-link");
                    if (window.innerWidth <= 1024 && !isDropdownHeading) {
                        closeMobileMenu();
                    }
                });
            });

            window.addEventListener("resize", () => {
                if (window.innerWidth > 1024) closeMobileMenu();
            });
        }

        // Contact popup
        const contactPopup = document.getElementById("contactPopup");
        const closeContactButton = document.getElementById("closecontact");
        const contactTriggers = [
            document.getElementById("openContact"),
            document.getElementById("footerContact"),
            document.getElementById("enquireNow"),
            document.getElementById("contactUs")
        ].filter(Boolean);

        function openContactPopup(event) {
            if (event) event.preventDefault();
            if (!contactPopup) return;
            contactPopup.style.display = "flex";
            document.body.style.overflow = "hidden";
        }

        function closeContactPopup() {
            if (!contactPopup) return;
            contactPopup.style.display = "none";
            document.body.style.overflow = "";
        }

        contactTriggers.forEach(trigger => {
            trigger.addEventListener("click", openContactPopup);
        });

        if (closeContactButton) {
            closeContactButton.addEventListener("click", closeContactPopup);
        }

        if (contactPopup) {
            contactPopup.addEventListener("click", event => {
                if (event.target === contactPopup) closeContactPopup();
            });
        }

        document.addEventListener("keydown", event => {
            if (event.key === "Escape") closeContactPopup();
        });

        // Contact form submission - WhatsApp
        const contactForm = document.getElementById("contactForm");

        if (contactForm) {
            contactForm.addEventListener("submit", function(event) {
                event.preventDefault();

                const name = document.getElementById("name").value.trim();
                const email = document.getElementById("email").value.trim();
                const phone = document.getElementById("phone").value.trim();
                const message = document.getElementById("message").value.trim();

                const whatsappNumber = "912613178288";

                const whatsappMessage = `New Website Enquiry - VS PRODUCTS

                    Name: ${name}
                    Email: ${email}
                    Phone: ${phone}

                    Message: ${message}`;

                const whatsappURL =
                    `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(whatsappMessage)}`;

                // Open WhatsApp
                const newTab = window.open("about:blank", "_blank");

                if (newTab) {
                    newTab.location.href = whatsappURL;
                } else {
                    window.location.href = whatsappURL;
                }

                const status = document.getElementById("formStatus");

                if (status) {
                    status.textContent = "WhatsApp is opening...";
                    status.style.color = "#25D366";
                }
            });
        }

        // Intro loader
        window.addEventListener("load", () => {
        const loader = document.getElementById("introLoader");

            if (loader) {
                setTimeout(() => {
                    loader.classList.add("hide");
                }, 700);
            }
        });
</script>

    <a href="https://wa.me/912613178288"
    class="floating-whatsapp"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Chat on WhatsApp">

        <i class="fa-brands fa-whatsapp"></i>

    </a>

    <div id="introLoader">
        <img src="{{ asset('logo1.png') }}" alt="VS PRODUCT">
    </div>
</body>
</html>
