<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title> VS Products</title>

    <meta name="description"
        content="LDTECS provides innovative diamond detection machines, software development, AI and machine learning solutions, 3D printing and engineering services in Surat, Gujarat, India.">

    <meta name="robots" content="index, follow">

    <meta name="author" content="LDTECS">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="canonical" href="https://ldtecs.com/">

    <meta property="og:type" content="website">
    <meta property="og:title"
        content="LDTECS | Diamond Detection & Technology Solutions">
    <meta property="og:description"
        content="Explore LDTECS diamond detection technology, software development, AI solutions and engineering services.">
    <meta property="og:url" content="https://ldtecs.com/">
    <meta property="og:site_name" content="LDTECS">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title"
        content="LDTECS | Diamond Detection & Technology Solutions">
    <meta name="twitter:description"
        content="Innovative diamond detection and technology solutions by LDTECS.">
    <link rel="icon" type="image/png" href="/logo1.png?v=15">
    <link rel="shortcut icon" href="/logo1.png?v=15">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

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
            margin-right:20px; 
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

        @media (max-width: 820px) {
            .header {
                padding: 12px 20px;
            }

            .navbar {
                position: fixed;
                top: 70px;
                right: 20px;
                left: 20px;
                /* background: #9b0101; */
                border: 1px solid var(--bg-1);
                border-radius: 10px;
                box-shadow: 0 8px 24px rgba(25, 27, 25, 0.15);
                flex-direction: column;
                gap: 6px;
                padding: 14px;
                display: none;
            }

            .navbar.open {
                display: flex;
            }

            .navbar a {
                width: 100%;
                padding: 10px 6px;
            }

            .product-menu {
                width: 100%;
            }

            .product-popup,.product-popup1,
            .product-popup2,
            .product-popup3{
                position: absolute;
                width:200%;
                margin-top: 4px;
                transform: none;
                box-shadow: none;
                border: 1px solid var(--bg-1);
            }

            .product-menu:hover .product-popup,.product-popup1,
            .product-popup2,
            .product-popup3 {
                transform: none;
            }

            .menu-toggle {
                display: flex;
            }

            .menu-toggle span {
                transition: transform 0.25s ease, opacity 0.25s ease;
            }

        }

        .product-menu {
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

        .page1{
            position:relative;
            width:100%;
            min-height:100vh;
            display:flex;
            flex-direction:column;
            isolation:isolate;
        }

        .page2 {
            width: 100%;
            min-height: 90vh;
            padding: 70px 35px 80px;
            background-color: #fff;
            text-align: center;
            overflow: hidden;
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

        @media (max-width: 900px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }

            .footer-bottom {
                justify-content: flex-start;
            }
        }

        @media (max-width: 600px) {
            .footer {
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
            }
        }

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

        @media (max-width: 820px) {
            .header {
                position: relative;
                width: 100%;
                padding: 10px 18px;
                min-height: 74px;
                gap: 12px;
                background: #fff;
            }

            .logo { flex: 0 0 auto; }
            .img {
                width: 62px;
                height: 62px;
                object-fit: contain;
            }

            .menu-toggle { display: flex; }

            .navbar {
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
                background: #fff;
                border: 0;
                border-top: 1px solid rgba(255,255,255,.15);
                border-radius: 0 0 12px 12px;
                box-shadow: 0 12px 25px rgba(0,0,0,.25);
                z-index: 1100;
            }

            .navbar.open { display: flex; }

            .navbar > a,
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

            .navbar a::after { display: none; }
            .navbar a:hover,
            .navbar a.active {
                border-radius: 8px;
                /* background: #9b0101; */
                color: #fff; }
            .product-menu { width: 100%; }

            .product-popup,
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
                background: #ffffff;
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
            .header { padding: 8px 14px; min-height: 68px; }
            .img { width: 54px; height: 54px; }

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

        @keyframes popupOpen {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 480px) {
            .contact-box {
                padding: 28px 20px;
                
            }

            .contact-box h2 {
                font-size: 24px;
            }
        }

        .product-menu {
            position: relative;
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

        @media (max-width: 600px) {
            .floating-whatsapp {
                right: 100px;
                bottom: 25px;
                width: 55px;
                height: 55px;
                font-size: 35px;
            }
        }

        .page1 {
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 25%, rgba(155, 1, 1, 0.07), transparent 30%),
                radial-gradient(circle at 85% 75%, rgba(155, 1, 1, 0.06), transparent 30%),
                linear-gradient(135deg, #ffffff, #fff8f7);
        }

        @keyframes heroReveal {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page2 {
            min-height: auto;
            padding: 85px 30px 100px;
            background: linear-gradient(
                180deg,
                #ffffff 0%,
                #fffafa 100%
            );
        }

        .products-title {
            font-size: clamp(32px, 4vw, 42px);
            font-weight: 750;
            color: #9b0101;
            margin-bottom: 65px;
            position: relative;
        }

        .products-title::after {
            content: "";
            display: block;
            width: 65px;
            height: 4px;
            background: #9b0101;
            border-radius: 10px;
            margin: 15px auto 0;
        }

        .products-container {
            width: 94%;
            max-width: 1450px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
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

        .product-image {
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.09);
        }

        .diem {
            margin-top: 18px;
            padding: 10px;
        }

        .diem h2 {
            font-size: clamp(25px, 2.5vw, 30px);
            letter-spacing: 2px;
            font-weight: 600;
        }

        .diem h3 {
            font-size: 20px;
            letter-spacing: 2px;
            margin: 8px 0 20px;
        }

        .diem p {
            font-size: 16px;
            font-weight: 600;
            line-height: 1.6;
        }

        @media (max-width: 1000px) {
            .products-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .product-card {
                min-height: 430px;
            }
        }

        @media (max-width: 700px) {

            .page2 {
                padding: 55px 15px;
            }

            .products-container {
                grid-template-columns: 1fr;
                max-width: 450px;
                gap: 25px;
            }

            .product-card {
                min-height: 420px;
                padding: 20px 15px;
            }

            .product-image-link {
                height: 260px;
            }
        }

        @media (max-width: 450px) {

            .product-card {
                min-height: 400px;
            }

            .product-image-link {
                height: 230px;
            }
        }

        #introLoader {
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
        }

        #introLoader img {
            width: 150px;
            max-width: 60%;
            height: auto;
            opacity: 0;
            animation: logoIntro 1.5s ease forwards;
        }

        #introLoader.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        @keyframes logoIntro {
            0% {
                opacity: 0;
                transform: scale(0.3) rotate(-25deg);
            }

            60% {
                opacity: 1;
                transform: scale(1.15) rotate(5deg);
            }

            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @media (max-width: 576px) {
            #introLoader img {
                width: 120px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #introLoader img {
                animation: none;
                opacity: 1;
                transform: none;
            }
        }

        /* ==================================
        HEADER & NAVBAR
        ================================== */

        .header {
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
        }

        .logo {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            cursor: pointer;
            transition: transform .25s ease;
        }

        .img:hover {
            transform: scale(1.05);
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: clamp(55px, 2vw, 30px);
        }

        .navbar a {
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
        }

        .navbar a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #9b0101;
            transition: width .25s ease;
        }

        .navbar a:hover,
        .navbar a.active {
            color: #9b0101;
        }

        

        .navbar a:hover::after,
        .navbar a.active::after {
            width: 100%;
        }

        /* Hamburger Button */

        .menu-toggle {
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
        }

        .menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: .25s ease;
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

        /* Dropdown Menus */

        .product-menu {
            position: relative;
        }

        .product-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .product-popup,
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
        }

        .product-popup  { width: 160px; }
        .product-popup1 { width: 240px; }
        .product-popup2 { width: 200px; }
        .product-popup3 { width: 120px; }

        .product-menu:hover .product-popup,
        .product-menu:hover .product-popup1,
        .product-menu:hover .product-popup2,
        .product-menu:hover .product-popup3 {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .product-popup a,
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
        }

        .product-popup a:hover,
        .product-popup1 a:hover,
        .product-popup2 a:hover,
        .product-popup3 a:hover,
        .product-popup a.active,
        .product-popup1 a.active,
        .product-popup2 a.active,
        .product-popup3 a.active {
            background: #9b0101;
            color: #fff;
        }

        .product-popup a::after,
        .product-popup1 a::after,
        .product-popup2 a::after,
        .product-popup3 a::after {
            display: none;
        }

        /* Tablet */

        @media (max-width: 1024px) {

            .header {
                min-height: 75px;
                padding: 8px 22px;
            }

            .img {
                width: 62px;
                height: 62px;
            }

            .menu-toggle {
                display: flex;
            }

            .navbar {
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
            }

            .navbar.open {
                display: flex;
            }

            .navbar > a,
            .navbar .product-menu > .product-link {
                display: flex;
                justify-content: space-between;
                width: 100%;
                padding: 13px 5px;
                font-size: 15px;
                border-bottom: 1px solid #eee;
            }

            .navbar a::after {
                display: none;
            }

            .product-menu {
                width: 100%;
            }

            .product-popup,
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
            }

            .product-menu.mobile-open .product-popup,
            .product-menu.mobile-open .product-popup1,
            .product-menu.mobile-open .product-popup2,
            .product-menu.mobile-open .product-popup3 {
                display: flex;
            }

            .product-popup a,
            .product-popup1 a,
            .product-popup2 a,
            .product-popup3 a {
                font-size: 14px;
            }
        }

        /* Mobile */

        @media (max-width: 576px) {

            .header {
                min-height: 65px;
                padding: 6px 14px;
            }

            .img {
                width: 52px;
                height: 52px;
            }

            .menu-toggle {
                width: 40px;
                height: 40px;
            }

            .navbar {
                padding: 10px 15px 18px;
                max-height: calc(100dvh - 65px);
            }

            .navbar > a,
            .navbar .product-menu > .product-link {
                font-size: 14px;
                padding: 12px 5px;
            }
        }

        /* Small Mobile */

        @media (max-width: 360px) {

            .header {
                padding: 6px 10px;
            }

            .img {
                width: 46px;
                height: 46px;
            }

            .menu-toggle {
                width: 38px;
                height: 38px;
            }

            .navbar {
                padding-left: 12px;
                padding-right: 12px;
            }
        }

/* About us */

.about-page {
    font-family: 'Poppins', sans-serif;
    color: #252525;
    overflow: hidden;
}

.about-page * {
    box-sizing: border-box;
}

.about-container {
    width: 90%;
    max-width: 1250px;
    margin: auto;
}

.about-subtitle {
    color: #c39755;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    display: inline-block;
    margin-bottom: 15px;
}

.about-heading {
    font-size: clamp(30px, 4vw, 45px);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 22px;
    color: #222;
}

.about-heading span {
    color: #bd9254;
}

.about-description {
    font-size: 15px;
    line-height: 1.9;
    color: #777;
}

/* HERO */

.about-hero {
    min-height: 460px;
    position: relative;
    display: flex;
    align-items: center;
    background:
    linear-gradient(90deg, rgba(10,10,10,.86), rgba(10,10,10,.3)),
    url("{{ asset('images/about-banner.jpg') }}") center/cover no-repeat;
}

.about-hero-content {
    max-width: 720px;
    padding: 100px 0;
    color: #fff;
}

.about-hero .about-subtitle {
    color: #e3bd83;
}

.about-hero h1 {
    font-size: clamp(42px, 6vw, 68px);
    line-height: 1.12;
    font-weight: 700;
    margin: 0 0 22px;
}

.about-hero h1 span {
    color: #e3bd83;
}

.about-hero p {
    max-width: 620px;
    color: #e2e2e2;
    line-height: 1.9;
    font-size: 15px;
}

.about-breadcrumb {
    margin-top: 28px;
    font-size: 13px;
    color: #ddd;
}

.about-breadcrumb span {
    color: #e3bd83;
    margin: 0 10px;
}

/* INTRODUCTION */

.about-intro {
    padding: 100px 0;
}

.about-intro-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: center;
}

.about-image-wrapper {
    position: relative;
    padding: 0 25px 25px 0;
}

.about-main-image {
    width: 100%;
    height: 440px;
    object-fit: cover;
    border-radius: 5px;
    display: block;
    position: relative;
    z-index: 1;
}

.about-image-wrapper::after {
    content: "";
    position: absolute;
    width: 75%;
    height: 75%;
    right: 0;
    bottom: 0;
    border: 4px solid #c39755;
    border-radius: 5px;
}

.about-experience {
    position: absolute;
    z-index: 2;
    left: -15px;
    bottom: 45px;
    background: #bd9254;
    color: #fff;
    padding: 20px 27px;
    border-radius: 4px;
    box-shadow: 0 10px 30px #0002;
}

.about-experience h3 {
    font-size: 35px;
    margin: 0;
    font-weight: 700;
}

.about-experience p {
    margin: 0;
    font-size: 12px;
}

.about-intro-text p {
    margin-bottom: 16px;
}

/* VALUES */

.about-values {
    padding: 85px 0;
    background: #f7f6f3;
}

.about-section-title {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 50px;
}

.about-values-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.about-value-card {
    background: #fff;
    padding: 38px 30px;
    border-radius: 6px;
    border-bottom: 3px solid transparent;
    transition: .35s ease;
    box-shadow: 0 5px 25px rgba(0,0,0,.035);
}

.about-value-card:hover {
    transform: translateY(-10px);
    border-color: #bd9254;
    box-shadow: 0 15px 35px rgba(0,0,0,.08);
}

.about-value-icon {
    width: 60px;
    height: 60px;
    background: #f5eee3;
    color: #bd9254;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
    border-radius: 50%;
    margin-bottom: 22px;
}

.about-value-card h3 {
    font-size: 19px;
    margin-bottom: 13px;
}

.about-value-card p {
    font-size: 14px;
    line-height: 1.8;
    color: #777;
    margin: 0;
}

/* PRODUCTS */

.about-products {
    padding: 100px 0;
}

.about-products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.about-product-card {
    background: #fff;
    border: 1px solid #eee;
    overflow: hidden;
    transition: .35s;
    border-radius: 5px;
}

.about-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,.09);
    border-color: #c39755;
}

.about-product-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    display: block;
    background: #f5f5f5;
}

.about-product-info {
    padding: 24px 20px;
}

.about-product-info h3 {
    font-size: 17px;
    margin: 0 0 12px;
    color: #222;
}

.about-product-info p {
    color: #777;
    font-size: 13px;
    line-height: 1.8;
    margin: 0;
}

/* PROCESS */

.about-process {
    padding: 95px 0;
    background: #1d1d1d;
    color: #fff;
}

.about-process .about-heading {
    color: #fff;
}

.about-process .about-description {
    color: #bdbdbd;
}

.about-process-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 35px;
    margin-top: 55px;
}

.about-process-card {
    padding: 30px;
    border: 1px solid #444;
    border-radius: 5px;
    transition: .3s;
}

.about-process-card:hover {
    background: #292929;
    border-color: #bd9254;
}

.about-process-number {
    font-size: 43px;
    font-weight: 700;
    color: #bd9254;
    margin-bottom: 25px;
}

.about-process-card h3 {
    font-size: 20px;
    margin-bottom: 15px;
}

.about-process-card p {
    font-size: 14px;
    line-height: 1.8;
    color: #bdbdbd;
    margin: 0;
}

/* STATISTICS */

.about-stats {
    padding: 85px 0;
    background: #f8f6f2;
}

.about-stats-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 20px;
    text-align: center;
}

.about-stat-item {
    padding: 15px 5px;
}

.about-stat-item h3 {
    font-size: 37px;
    font-weight: 700;
    color: #bd9254;
    margin: 0 0 10px;
}

.about-stat-item p {
    color: #555;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    margin: 0;
}

/* CTA */

.about-cta {
    padding: 85px 20px;
    text-align: center;
    background: linear-gradient(110deg, #252525, #111);
    color: #fff;
}

.about-cta h2 {
    font-size: clamp(28px, 4vw, 42px);
    margin-bottom: 18px;
}

.about-cta h2 span {
    color: #d1a66c;
}

.about-cta p {
    color: #ccc;
    font-size: 14px;
    margin-bottom: 30px;
}

.about-cta a {
    display: inline-block;
    padding: 15px 35px;
    background: #bd9254;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1px;
    border-radius: 3px;
    transition: .3s;
}

.about-cta a:hover {
    background: #fff;
    color: #222;
}

/* RESPONSIVE */

@media(max-width: 991px) {
    .about-intro-grid {
        gap: 40px;
    }

    .about-products-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .about-stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width: 767px) {
    .about-hero {
        min-height: 400px;
    }

    .about-intro {
        padding: 65px 0;
    }

    .about-intro-grid {
        grid-template-columns: 1fr;
    }

    .about-main-image {
        height: 320px;
    }

    .about-values,
    .about-products,
    .about-process {
        padding: 65px 0;
    }

    .about-values-grid,
    .about-process-grid {
        grid-template-columns: 1fr;
    }

    .about-products-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .about-product-card img {
        height: 150px;
    }

    .about-product-info {
        padding: 17px 12px;
    }

    .about-product-info h3 {
        font-size: 14px;
    }

    .about-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .about-stat-item h3 {
        font-size: 30px;
    }

    .about-experience {
        left: 0;
    }
}

@media(max-width: 400px) {
    .about-products-grid {
        grid-template-columns: 1fr;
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
                    <a href="/yellow" > Yellow Alloys </a>
                    <a href="/pink"> Pink Alloys </a>
                    <a href="/white"> White Alloys </a>
                    <a href="/silver"> Silver Alloys </a>
                    <a href="/platinum"> Platinum Alloys </a>
                    <a href="/solder"> Solder Alloys </a>
                </div>
            </div>
            <div class="product-menu">
                <a href="#equipment" class="product-link"> Equipment<i class="fa-solid fa-chevron-down"></i></a>
                <div class="product-popup1">
                    <a href="/casting-equipment"> Casting Equipment </a>
                    <!-- <a href="/filing-equipment"> Filing Equipment </a> -->
                    <a href="/electro-polish"> Electro Polish </a>
                    <!-- <a href="/polishing-machine"> Polishing Machine </a> -->
                    <!-- <a href="/micro-setting-machine"> Micro Setting Machine </a> -->
                    <a href="/rhodium-machine"> Rhodium Machine </a>
                    <!-- <a href="/refinery-machine"> Refinery Machine </a> -->
                    <!-- <a href="/ultrasonic-handwash"> UltraSonic Handwash </a> -->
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
                    <a href="/microscope"> Microscope </a>
                    <a href="/micro-motor"> Micro Motor </a>
                </div>
            </div>
            
            <a href="/"> Diamond Testing Machine </a>
            <a href="/"> Gold Testing Machine </a>
            <div class="product-menu">
                <a href="#cansumables" class="product-link active">
                    About <i class="fa-solid fa-chevron-down"></i>
                </a>
                <div class="product-popup3">
                    <a href="/chemical-cansumables" class="active"> About Us </a>
                    <a class="contact-btn" id="openContact">Contact Us</a>
                </div>
            </div>
        </nav>
        
    </header>

<div class="about-page">

    <!-- HERO SECTION -->
    <section class="about-hero">
        <div class="about-container">
            <div class="about-hero-content">
                <span class="about-subtitle">Get To Know Us</span>
                <h1>Crafting Innovation.<br>
                    <span>Powering Jewellery.</span>
                </h1>
                <p>
                    Your trusted partner in advanced jewellery machinery
                    and manufacturing solutions. We combine technology,
                    precision and quality to help your business grow.
                </p>
                <div class="about-breadcrumb">
                    Home <span>/</span> About Us
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT INTRODUCTION -->
    <section class="about-intro">
        <div class="about-container">
            <div class="about-intro-grid">

                <div class="about-image-wrapper">
                    <img src="{{ asset('rhodium machine.png') }}"
                         alt="VS Product Jewellery Machinery"
                         class="about-main-image">

                    <div class="about-experience">
                        <h3>2010</h3>
                        <p>Our Foundation</p>
                    </div>
                </div>

                <div class="about-intro-text">
                    <span class="about-subtitle">About VS PRODUCT</span>
                    <h2 class="about-heading">
                        Engineering Excellence For The
                        <span>Jewellery Industry</span>
                    </h2>

                    <p class="about-description">
                        VS PRODUCT is a manufacturer and supplier of
                        advanced equipment and machinery for the jewellery
                        industry. Since our foundation in 2010, we have
                        focused on delivering reliable, efficient and
                        high-quality solutions for jewellery manufacturers.
                    </p>

                    <p class="about-description">
                        Our product range includes jewellery dust burnout
                        machines, burnout furnaces, CAM machines, jewellery
                        wax and other specialised machinery designed to
                        support modern jewellery manufacturing.
                    </p>

                    <p class="about-description">
                        We believe that precision, innovation and customer
                        satisfaction are the foundation of long-term
                        success. Our goal is to help jewellery businesses
                        improve their production processes with dependable
                        technology and practical solutions.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="about-values">
        <div class="about-container">

            <div class="about-section-title">
                <span class="about-subtitle">Why Choose Us</span>
                <h2 class="about-heading">
                    What Makes Us <span>Different</span>
                </h2>
                <p class="about-description">
                    We combine technical expertise, product quality and
                    customer-focused service to deliver machinery solutions
                    that support your business.
                </p>
            </div>

            <div class="about-values-grid">

                <div class="about-value-card">
                    <div class="about-value-icon">✦</div>
                    <h3>Quality Excellence</h3>
                    <p>
                        We focus on quality, reliability and precision
                        in every machine we offer, helping businesses
                        achieve dependable production results.
                    </p>
                </div>

                <div class="about-value-card">
                    <div class="about-value-icon">⚙</div>
                    <h3>Advanced Technology</h3>
                    <p>
                        Our machinery solutions are designed to support
                        modern jewellery manufacturing with efficient
                        technology and practical features.
                    </p>
                </div>

                <div class="about-value-card">
                    <div class="about-value-icon">♡</div>
                    <h3>Customer Commitment</h3>
                    <p>
                        We understand your requirements and work towards
                        providing suitable solutions with dependable
                        customer support.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- OUR PRODUCTS -->
    <section class="about-products">
        <div class="about-container">

            <div class="about-section-title">
                <span class="about-subtitle">Our Expertise</span>
                <h2 class="about-heading">
                    Machinery That Makes <span>A Difference</span>
                </h2>
                <p class="about-description">
                    Explore our range of equipment designed to support
                    different stages of jewellery production.
                </p>
            </div>

            <div class="about-products-grid">

                <div class="about-product-card">
                    <img src="{{ asset('images/dust-burnout.jpg') }}"
                         alt="Jewellery Dust Burnout Machine">
                    <div class="about-product-info">
                        <h3>Jewellery Dust Burnout</h3>
                        <p>
                            Designed to support jewellery finishing
                            and cleaning processes by removing unwanted
                            residue and impurities.
                        </p>
                    </div>
                </div>

                <div class="about-product-card">
                    <img src="{{ asset('images/burnout-furnace.jpg') }}"
                         alt="Burnout Furnace">
                    <div class="about-product-info">
                        <h3>Burnout Furnace</h3>
                        <p>
                            Provides controlled heating for mould
                            preparation and reliable lost-wax
                            casting workflows.
                        </p>
                    </div>
                </div>

                <div class="about-product-card">
                    <img src="{{ asset('images/cam-machine.jpg') }}"
                         alt="Jewellery CAM Machine">
                    <div class="about-product-info">
                        <h3>CAM Machine</h3>
                        <p>
                            Supports precision-based jewellery
                            designing and manufacturing with
                            advanced machining technology.
                        </p>
                    </div>
                </div>

                <div class="about-product-card">
                    <img src="{{ asset('images/jewellery-wax.jpg') }}"
                         alt="Jewellery Wax">
                    <div class="about-product-info">
                        <h3>Jewellery Wax</h3>
                        <p>
                            Suitable for lost-wax casting processes,
                            helping jewellery makers create detailed
                            patterns and designs.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- OUR PROCESS -->
    <section class="about-process">
        <div class="about-container">

            <div class="about-section-title">
                <span class="about-subtitle">How We Work</span>
                <h2 class="about-heading">
                    Our Process, <span>Your Success</span>
                </h2>
                <p class="about-description">
                    From understanding your requirements to delivering
                    the right machinery, we make the entire experience
                    simple and convenient.
                </p>
            </div>

            <div class="about-process-grid">

                <div class="about-process-card">
                    <div class="about-process-number">01</div>
                    <h3>Initial Consultation</h3>
                    <p>
                        Our team connects with you to understand your
                        specific requirements, production goals and
                        machinery needs.
                    </p>
                </div>

                <div class="about-process-card">
                    <div class="about-process-number">02</div>
                    <h3>Tailored Solutions</h3>
                    <p>
                        We provide suitable product recommendations
                        and solutions based on your requirements
                        and business objectives.
                    </p>
                </div>

                <div class="about-process-card">
                    <div class="about-process-number">03</div>
                    <h3>Hassle-Free Delivery</h3>
                    <p>
                        We coordinate the delivery process to help
                        ensure your selected machinery reaches you
                        smoothly and on time.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- COMPANY STATISTICS -->
    <section class="about-stats">
        <div class="about-container">

            <div class="about-section-title">
                <span class="about-subtitle">Our Achievements</span>
                <h2 class="about-heading">
                    Growing Together, <span>Moving Forward</span>
                </h2>
            </div>

            <div class="about-stats-grid">

                <div class="about-stat-item">
                    <h3>2010</h3>
                    <p>FOUNDING YEAR</p>
                </div>

                <div class="about-stat-item">
                    <h3>2000+</h3>
                    <p>HAPPY CUSTOMERS</p>
                </div>

                <div class="about-stat-item">
                    <h3>190+</h3>
                    <p>COMPANIES WORKED WITH</p>
                </div>

                <div class="about-stat-item">
                    <h3>02</h3>
                    <p>OFFICES</p>
                </div>

                <div class="about-stat-item">
                    <h3>21+</h3>
                    <p>TEAM MEMBERS</p>
                </div>

                <div class="about-stat-item">
                    <h3>750+</h3>
                    <p>PROJECTS COMPLETED</p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="about-cta">
        <div class="about-container">
            <span class="about-subtitle">Let's Work Together</span>
            <h2>Planning Your Next <span>Big Project?</span></h2>
            <p>
                Let's find the right jewellery machinery solution
                to take your business to the next level.
            </p>

            <a href="{{ url('/contact') }}">
                GET IN TOUCH &nbsp; →
            </a>
        </div>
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
                <a href="/"> Jewellery</a>
                <a href="/">Our Product</a>

                <a href="/about">About Us</a>
                <a href="/" id="footerContact">Contact Us</a>
            </div>

            <!-- Contact -->
            <div class="footer-column contact" id="contect">
                <h3>CONTACT US</h3>

                <h4>SALES INQUIRY</h4>
                <p>
                    Phone : +91 9321116437<br>
                    Email : vsproduct7@gmail.com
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

    <script>
        gsap.registerPlugin(ScrollTrigger);
    </script>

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
            document.getElementById("enquireNow")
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

        // Contact form submission
        const contactForm = document.getElementById("contactForm");

        if (contactForm) {
            contactForm.addEventListener("submit", async event => {
                event.preventDefault();

                const submitButton = contactForm.querySelector(".submit-btn");
                const status = document.getElementById("formStatus");

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.textContent = "Sending...";
                }

                try {
                    const response = await fetch("/contact-submit", {
                        method: "POST",
                        headers: { "Accept": "application/json" },
                        body: new FormData(contactForm)
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.message || "Something went wrong.");
                    }

                    if (status) {
                        status.textContent = result.message || "Message sent successfully.";
                        status.style.color = "#25D366";
                    }

                    contactForm.reset();

                    setTimeout(() => {
                        closeContactPopup();
                        if (status) status.textContent = "";
                    }, 2000);
                } catch (error) {
                    if (status) {
                        status.textContent = error.message;
                        status.style.color = "red";
                    }
                } finally {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = "Send Message";
                    }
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

        // Hero slider
        const slides = document.querySelectorAll(".slide");
        const dots = document.querySelectorAll(".dot");
        let slideIndex = 0;
        let sliderTimer;

        function showSlide(index) {
            if (!slides.length) return;

            slides.forEach(slide => slide.classList.remove("active"));
            dots.forEach(dot => dot.classList.remove("active"));

            slideIndex = (index + slides.length) % slides.length;
            slides[slideIndex].classList.add("active");
            if (dots[slideIndex]) dots[slideIndex].classList.add("active");
        }

        function startSlider() {
            if (slides.length < 2) return;
            sliderTimer = setInterval(() => showSlide(slideIndex + 1), 5000);
        }

        function restartSlider() {
            clearInterval(sliderTimer);
            startSlider();
        }

        function changeSlide(direction) {
            showSlide(slideIndex + direction);
            restartSlider();
        }

        function currentSlide(index) {
            showSlide(index);
            restartSlider();
        }

        if (slides.length) {
            showSlide(0);
            startSlider();
        }

    </script>

    <a href="https://wa.me/917240713574"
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
