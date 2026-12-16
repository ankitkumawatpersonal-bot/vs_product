<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title> VS Products</title>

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
            height: 260px;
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

        .products-title {
            margin: 0 0 55px;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: clamp(35px, 4vw, 38px);
            font-weight: 650;
            color: #9b0101;
            opacity: 1;
        }

        .products-container {
            width: 90%;
            max-width: 1500px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            align-items: stretch;
        }

        .product-card {
            width: 90%;
            min-height: 320px;
            background: #ffffff;
            border: 2px solid #111;
            border-radius: 20px;
            padding: 20px 10px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
            transition:
                transform 0.4s ease,
                box-shadow 0.4s ease,
                border-color 0.4s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
            border-color: #9b0101;
        }

        .product-image-link {
            width: 100%;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            overflow: hidden;
            border-radius: 12px;
        }

        .product-image {
            width: 90%;
            height: 100%;
            object-fit: contain;
            display: block;
            cursor: pointer;
            transform: scale(1);
            transition:
                transform 0.5s ease,
                filter 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
            filter: brightness(1.03);
        }

        .product-image.elite {
            width: 150%;
            height: 100%;
            object-fit: contain;
        }

        .product-image.lite {
            width: 90%;
            height: 85%;
            object-fit: contain;
        }

        .product-image.nano {
            width: 62%;
            height: 70%;
            object-fit: contain;
        }

        .diem {
            width: 100%;
            margin-top: 20px;
            text-align: center;
            color: #9b0101;
            font-family:
                "Bahnschrift SemiBold Condensed",
                "Segoe UI",
                Arial,
                sans-serif;
        }

        .diem h2 {
            margin: 0;
            font-family:
                "Times New Roman",
                serif;
            font-size: clamp(27px, 2.5vw, 35px);
            font-weight: 500;
            letter-spacing: 8px;
            line-height: 1.1;
            color: #9b0101;
        }

        .diem h3 {
            margin: 5px 0 15px;
            font-family:
                "Times New Roman",
                serif;
            font-size: clamp(18px, 1.5vw, 25px);
            font-weight: 500;
            letter-spacing: 6px;
            color: #9b0101;
            text-align: right;
            padding-right: 10%;
        }

        .diem p {
            margin: 5px 0;
            font-size: 18px;
            font-weight: 500;
            line-height: 1.4;
            color: #9b0101;
        }

        .diem p:first-of-type {
            margin-top: 5px;
            font-size: 18px;
        }

        .product-image-link:active {
            transform: scale(0.97);
        }

        @media (max-width: 1100px) {

            .page2 {
                padding: 25px;
            }

            .products-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .product-card {
            min-height:400px;
            }

            .product-image-link {
                height: 200px;
            }
        }

        @media (max-width: 700px) {

            .page2 {
                padding: 45px 15px 60px;
            }

            .products-title {
                margin-bottom: 35px;
                font-size: 33px;
            }

            .products-container {
                grid-template-columns: 1fr;
                gap: 25px;
                max-width: 500px;
            }

            .product-card {
                min-height: 400px;
                padding: 25px 15px;
            }

            .product-image-link {
                height: 350px;
            }

            .product-image {
                width: 90%;
            }

            .diem h2 {
                font-size: 20px;
                letter-spacing: 6px;
            }

            .diem h3 {
                font-size: 16px;
                letter-spacing: 5px;
                padding-right: 12%;
            }
        }

        @media (max-width: 450px) {

            .page2 {
                padding: 35px 10px 50px;
            }

            .products-title {
                font-size: 28px;
            }

            .product-card {
                min-height: 520px;
                border-radius: 15px;
            }

            .product-image-link {
                height: 300px;
            }

            .diem h2 {
                font-size: 20px;
                letter-spacing: 4px;
            }

            .diem h3 {
                font-size: 16px;
                letter-spacing: 4px;
            }

            .diem p {
                font-size: 16px;
            }
        }

        @media (max-width: 600px) {

        }

        @media (max-width: 1000px) {

        }

        @media (max-width: 700px) {

        }

        @media (max-width: 420px) {

        }

        .page5 {
            width: 100%;
            position: relative;
            overflow: hidden;
            background:
        radial-gradient(circle at 15% 25%, rgba(155, 1, 1, 0.07), transparent 30%),
        radial-gradient(circle at 85% 75%, rgba(155, 1, 1, 0.06), transparent 30%),
        linear-gradient(135deg, #ffffff, #fff8f7);
        }

        .clients-section {
            width: 100%;
            padding: 45px 0 65px;
            position: relative;
            overflow: hidden;
        }

        .clients-heading {
            text-align: center;
            padding: 0 20px;
            margin-bottom: 55px;
        }

        .clients-heading h2 {
            font-size: clamp(35px, 4vw, 40px);
            font-weight: 650;
            color: #9b0101;
            margin: 0 0 18px;
            letter-spacing: -1.5px;
        }

        .clients-heading h2 span {
            color: #9b0101;
        }

        .clients-heading p {
            font-size: 16px;
            line-height: 1.7;
            color: #996060;
            max-width: 550px;
            margin: 0 auto;
        }

        .marquee {
            width: 100%;
            overflow: hidden;
            position: relative;
            padding: 25px 0;
            background: #5e1919;
        }

        .marquee::before,
        .marquee::after {
            content: "";
            position: absolute;
            top: 0;
            width: 100px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .marquee::before {
            left: 0;
            background: linear-gradient(
                to right,
                #173237,
                transparent
            );
        }

        .marquee::after {
            right: 0;
            background: linear-gradient(
                to left,
                #173237,
                transparent
            );
        }

        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeMove 35s linear infinite;
            will-change: transform;
        }

        .marquee-group {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 0 12px;
            flex-shrink: 0;
        }

        .client-card,
        .client-card1 {
            width: 210px;
            height: 110px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;

            padding: 22px;
            box-sizing: border-box;

            transition:
                transform 0.35s ease,
                box-shadow 0.35s ease,
                background 0.35s ease;
        }

        .client-card img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;

            transition: transform 0.35s ease;
        }
        .client-card1 img {
            width: 120%;
            height: 120%;
            object-fit: contain;
            display: block;

            transition: transform 0.35s ease;
        }

        .client-card:hover,
        .client-card1:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
            background: #f8fffc;
        }

        .client-card:hover img {
            transform: scale(1.07);
        }

        .client-card1:hover img {
            transform: scale(1.07);
        }

        .marquee:hover .marquee-track {
            animation-play-state: paused;
        }

        @keyframes marqueeMove {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @media (max-width: 768px) {

            .clients-section {
                padding: 65px 0 45px;
            }

            .clients-heading {
                margin-bottom: 40px;
            }

            .clients-heading p {
                font-size: 14px;
            }

            .marquee-group {
                gap: 18px;
            }

            .client-card {
                width: 170px;
                height: 90px;
                padding: 18px;
                border-radius: 12px;
            }

            .marquee-track {
                animation-duration: 28s;
            }

            .marquee::before,
            .marquee::after {
                width: 50px;
            }

        }

        @media (max-width: 480px) {

            .clients-section {
                padding: 50px 0 35px;
            }

            .clients-heading {
                margin-bottom: 30px;
            }

            .clients-heading h2 {
                font-size: 32px;
                letter-spacing: -0.5px;
            }

            .clients-heading p {
                font-size: 13px;
                padding: 0 10px;
            }

            .marquee {
                padding: 20px 0;
            }

            .marquee-group {
                gap: 14px;
            }

            .client-card {
                width: 145px;
                height: 78px;
                padding: 14px;
                border-radius: 10px;
            }

            .marquee-track {
                animation-duration: 25s;
            }

            .marquee::before,
            .marquee::after {
                width: 30px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            .marquee-track {
                animation: none;
            }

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
                background: #fff;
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
    min-height: 50vh;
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

@media (prefers-reduced-motion: reduce) {
    
}

.diamond-menu {
    display: flex !important;
    flex-direction: column !important;
    gap: 0 !important;
    width: 100%;
    background: #ffffff !important;
    border-radius: 10px;
}

.diamond-item {
    width: 100%;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

.diamond-btn {
    width: 100%;
    padding: 17px 18px !important;
    background: transparent !important;
    color: #173237 !important;
    border: none !important;
    border-radius: 7px !important;
    box-shadow: none !important;
}

.diamond-item:hover > .diamond-btn {
    background: #9b0101 !important;
    color: #ffffff !important;
}

.diamond-btn i {
    transition: transform 0.3s ease;
}

.diamond-item:hover .diamond-btn i {
    transform: rotate(90deg);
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
    width: 350px;
    max-width: 90%;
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

.hero-slider {
    width: 100%;
    height: 620px;
    min-height: 500px;
    position: relative;
    overflow: hidden;
    background: #fff;
    isolation: isolate;
}

.slides {
    width: 100%;
    height: 100%;
    position: relative;
}

.slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 40px 8%;

    background:
        radial-gradient(
            circle at 80% 45%,
            rgba(169, 0, 0, 0.08),
            transparent 35%
        ),
        linear-gradient(120deg, #ffffff, #fff7f7);

    opacity: 0;
    visibility: hidden;
    transform: translateX(40px) scale(1.02);

    transition:
        opacity 0.8s ease,
        transform 0.9s ease,
        visibility 0.8s;

    z-index: 0;
}

.slide.active {
    opacity: 1;
    visibility: visible;
    transform: translateX(0) scale(1);
    z-index: 2;
}

/* Background decoration */

.slide::before {
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    background: rgba(169, 0, 0, 0.035);
    right: -100px;
    top: 50%;
    transform: translateY(-50%);
    z-index: -1;
}

/* =====================================
   FIRST SLIDE
===================================== */

.slide-content {
    width: 100%;
    max-width: 950px;
    text-align: center;
    position: relative;
    z-index: 2;
}

.slide-content h1 {
    font-size: clamp(38px, 5vw, 65px);
    font-weight: 600;
    color: #242424;
    margin-bottom: 5px;
    letter-spacing: 2px;
}

.slide-content h2 {
    font-size: clamp(55px, 7vw, 95px);
    font-weight: 900;
    color: #a90000;
    margin-bottom: 15px;
    letter-spacing: 3px;
}

.slide-content p {
    color: #666;
    font-size: 19px;
    letter-spacing: 3px;
    line-height: 1.7;
    margin-bottom: 35px;
}

/* =====================================
   PRODUCT SLIDES
===================================== */

.slide-content1 {
    width: 100%;
    max-width: 1250px;
    margin: auto;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 65px;

    position: relative;
    z-index: 2;
}

/* Product Image */

.legor {
    width: 50%;
    max-width: 570px;
    height: 380px;

    object-fit: contain;
    display: block;

    filter: drop-shadow(
        0 15px 20px rgba(0, 0, 0, 0.10)
    );

    animation: productFloat 4s ease-in-out infinite;
}

@keyframes productFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-12px);
    }
}

/* Product Details */

.alloy {
    flex: 1;
    min-width: 0;

    display: flex;
    flex-direction: column;
    align-items: flex-start;

    text-align: left;
    padding: 20px 0;
}

.alloy h1 {
    font-size: clamp(35px, 4vw, 58px);
    font-weight: 800;
    color: #202020;
    line-height: 1.15;
    margin-bottom: 18px;
}

.alloy h2 {
    font-size: clamp(22px, 2.5vw, 32px);
    font-weight: 700;
    color: #a90000;
    line-height: 1.3;
    margin-bottom: 18px;
}

.alloy p {
    max-width: 500px;
    font-size: 17px;
    line-height: 1.8;
    color: #626262;
    margin-bottom: 25px;
}

/* =====================================
   BUTTONS
===================================== */

.slider-btn,
.slide-btn1,
.slide-btn2 {

    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: fit-content;

    padding: 14px 30px;
    margin: 10px 0 0;

    background: linear-gradient(
        135deg,
        #a90000,
        #d20c0c
    );

    color: #fff;
    text-decoration: none;

    border: 1px solid #a90000;
    border-radius: 5px;

    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.5px;

    box-shadow: 0 8px 20px rgba(169, 0, 0, 0.17);

    transition: all 0.35s ease;
}

.slider-btn:hover,
.slide-btn1:hover,
.slide-btn2:hover {

    background: #fff;
    color: #a90000;

    transform: translateY(-4px);

    box-shadow: 0 12px 25px rgba(169, 0, 0, 0.15);
}

/* =====================================
   SLIDER ARROWS
===================================== */

.slider-arrow {

    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;

    width: 48px;
    height: 48px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid rgba(169, 0, 0, 0.2);
    border-radius: 50%;

    background: rgba(255, 255, 255, 0.9);
    color: #a90000;

    font-size: 19px;
    cursor: pointer;

    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);

    transition: all 0.3s ease;
}

.slider-arrow:hover {
    background: #a90000;
    color: #fff;
    transform: translateY(-50%) scale(1.1);
}

.prev {
    left: 25px;
}

.next {
    right: 25px;
}

/* =====================================
   SLIDER DOTS
===================================== */

.slider-dots {

    position: absolute;
    bottom: 28px;
    left: 50%;

    transform: translateX(-50%);

    display: flex;
    align-items: center;
    gap: 10px;

    z-index: 10;
}

.dot {
    width: 11px;
    height: 11px;

    background: #d0caca;
    border-radius: 20px;

    cursor: pointer;

    transition: all 0.35s ease;
}

.dot.active {
    width: 32px;
    background: #a90000;
}

/* =====================================
   LAPTOP RESPONSIVE
===================================== */

@media (max-width: 1200px) {

    .hero-slider {
        height: 570px;
    }

    .slide-content1 {
        gap: 35px;
    }

    .legor {
        height: 320px;
    }

    .alloy h1 {
        font-size: 42px;
    }

    .alloy h2 {
        font-size: 25px;
    }
}

/* =====================================
   TABLET RESPONSIVE
===================================== */

@media (max-width: 991px) {

    .hero-slider {
        height: 650px;
        min-height: 650px;
    }

    .slide {
        padding: 45px 40px 70px;
    }

    .slide-content1 {
        flex-direction: column;
        justify-content: center;
        gap: 15px;
    }

    .legor {
        width: 75%;
        max-width: 350px;
        height: 260px;
    }

    .alloy {
        width: 100%;
        align-items: center;
        text-align: center;
        padding: 5px 0;
    }

    .alloy h1 {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .alloy h2 {
        font-size: 23px;
        margin-bottom: 10px;
    }

    .alloy p {
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 12px;
    }

    .slider-arrow {
        width: 40px;
        height: 40px;
    }

    .prev {
        left: 10px;
    }

    .next {
        right: 10px;
    }
}

/* =====================================
   MOBILE RESPONSIVE
===================================== */

@media (max-width: 576px) {

    .hero-slider {
        height: 620px;
        min-height: 620px;
    }

    .slide {
        padding: 35px 35px 65px;
    }

    .slide-content {
        padding: 10px;
    }

    .slide-content h1 {
        font-size: 32px;
    }

    .slide-content h2 {
        font-size: 48px;
        letter-spacing: 1px;
    }

    .slide-content p {
        font-size: 13px;
        letter-spacing: 1px;
        line-height: 1.7;
    }

    .slide-content1 {
        gap: 12px;
    }

    .legor {
        width: 85%;
        max-width: 270px;
        height: 210px;
    }

    .alloy h1 {
        font-size: 29px;
        line-height: 1.2;
    }

    .alloy h2 {
        font-size: 19px;
    }

    .alloy p {
        font-size: 13px;
        line-height: 1.6;
    }

    .slider-btn,
    .slide-btn1,
    .slide-btn2 {
        padding: 11px 22px;
        font-size: 13px;
    }

    .slider-arrow {
        width: 34px;
        height: 34px;
        font-size: 14px;
    }

    .prev {
        left: 7px;
    }

    .next {
        right: 7px;
    }

    .slider-dots {
        bottom: 18px;
        gap: 7px;
    }

    .dot {
        width: 8px;
        height: 8px;
    }

    .dot.active {
        width: 23px;
    }
}

/* =====================================
   EXTRA SMALL MOBILE
===================================== */

@media (max-width: 375px) {

    .hero-slider {
        height: 580px;
        min-height: 580px;
    }

    .slide {
        padding: 30px 30px 60px;
    }

    .slide-content h1 {
        font-size: 27px;
    }

    .slide-content h2 {
        font-size: 39px;
    }

    .legor {
        height: 175px;
        width: 90%;
    }

    .alloy h1 {
        font-size: 25px;
    }

    .alloy h2 {
        font-size: 17px;
    }

    .alloy p {
        font-size: 12px;
    }
}

/* Reduced motion accessibility */

@media (prefers-reduced-motion: reduce) {
    .slide,
    .legor,
    .slider-arrow,
    .dot {
        animation: none;
        transition: none;
    }
}

        @media (max-width: 600px) {
            .page2 { padding: 45px 14px 55px; }
            .products-title { font-size: 30px; margin-bottom: 35px; }
            .products-container {
                grid-template-columns: 1fr;
                max-width: 430px;
                gap: 20px;
            }

            .product-card {
                min-height: 0;
                padding: 18px 14px;
            }

            .product-image-link { height: 230px; }
            .product-image.elite { width: 100%; }
            .product-image.lite { width: 90%; height: 90%; }
            .product-image.nano { width: 70%; height: 80%; }

            .diem { margin-top: 12px; padding: 5px; }
            .diem h2 { font-size: 20px; letter-spacing: 2px; }
            .diem h3 { font-size: 15px; letter-spacing: 1px; margin-bottom: 10px; }
            .diem p { font-size: 14px; }

            .clients-heading h2 { font-size: 29px; }
            .footer { text-align: center; }
            .footer-container {
                grid-template-columns: 1fr;
                gap: 25px;
                text-align: center;
            }
            .footer-bottom {
                flex-direction: column;
                align-items: center;
                gap: 14px;
                text-align: center;
            }
            .footer-policy { justify-content: center; }

            .contact-overlay { padding: 12px; }
            .contact-box {
                width: 100%;
                max-width: 430px;
                max-height: calc(100dvh - 24px);
                overflow-y: auto;
                padding: 30px 20px 22px;
            }

            .contact-box h2 { font-size: 23px; }
            .contact-box input,
            .contact-box textarea { font-size: 16px; }
        }

        /* Small mobile phones */
        @media (max-width: 380px) {
            .header { min-height: 62px; padding: 7px 11px; }
            .img { width: 48px; height: 48px; }
            .menu-toggle span { width: 23px; }

            .hero-slider {
                height: 580px;
                min-height: 580px;
            }

            .slide { padding: 30px 30px 60px; }
            .slide-content h1 { font-size: 27px; }
            .slide-content h2 { font-size: 39px; }
            .legor {
                width: 90%;
                max-width: 175px;
                height: 175px;
                max-height: none;
            }
            .alloy h1 { font-size: 25px; }
            .alloy h2 { font-size: 17px; }
            .alloy p { font-size: 12px; }

            .page2 { padding: 38px 10px 45px; }
            .products-title { font-size: 27px; }
            .product-image-link { height: 195px; }
            .diem h2 { font-size: 18px; }
            .diem h3 { font-size: 13px; }

            .clients-heading h2 { font-size: 25px; }
            .contact-box { padding: 28px 16px 18px; }
            .floating-whatsapp {
                width: 46px;
                height: 46px;
                right: 12px;
                bottom: 12px;
                font-size: 27px;
            }
        }


        /* Final hero-slider overrides */
        .hero-slider { width: 100%; position: relative; overflow: hidden; }
        .hero-slider .slide { box-sizing: border-box; }
        .hero-slider .slide-content1 { min-width: 0; }
        .hero-slider .legor { flex: 0 1 50%; min-width: 0; }

        @media (max-width: 991px) {
            .hero-slider { height: 650px; min-height: 650px; }
            .hero-slider .slide-content1 {
                flex-direction: column;
                justify-content: center;
                gap: 14px;
            }
            .hero-slider .legor {
                flex: 0 1 auto;
                width: min(75%, 350px);
                height: 250px;
            }
            .hero-slider .alloy {
                width: 100%;
                align-items: center;
                text-align: center;
                padding: 0;
            }
            .hero-slider .alloy h1 { font-size: clamp(26px, 4.5vw, 35px); }
            .hero-slider .alloy h2 { font-size: clamp(18px, 3vw, 23px); }
            .hero-slider .alloy p { font-size: 14px; line-height: 1.55; margin-bottom: 10px; }
        }

        @media (max-width: 576px) {
            .hero-slider { height: 620px; min-height: 620px; }
            .hero-slider .slide { padding: 35px 34px 65px; }
            .hero-slider .legor { width: min(85%, 270px); height: 205px; }
            .hero-slider .alloy h1 { font-size: clamp(24px, 7vw, 29px); }
            .hero-slider .alloy h2 { font-size: clamp(17px, 5vw, 19px); }
            .hero-slider .alloy p { font-size: 13px; }
            .hero-slider .slider-arrow { width: 34px; height: 34px; font-size: 14px; }
            .hero-slider .prev { left: 7px; }
            .hero-slider .next { right: 7px; }
        }

        @media (max-width: 380px) {
            .hero-slider { height: 580px; min-height: 580px; }
            .hero-slider .slide { padding: 30px 30px 60px; }
            .hero-slider .legor { width: min(90%, 175px); height: 175px; }
            .hero-slider .alloy h1 { font-size: 25px; }
            .hero-slider .alloy h2 { font-size: 17px; }
            .hero-slider .alloy p { font-size: 12px; }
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
.product-popup a.active {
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



    </style>
</head>
<body>
    <div class="page1">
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
                <a href="/" class="active">Home</a> 
                <div class="product-menu">
                    <a href="#alloys" class="product-link">
                        Alloys <i class="fa-solid fa-chevron-down"></i>
                    </a>

                    <div class="product-popup">
                        <a href="/yellow"> Yellow Alloys </a>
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
                        <a href="/burnout-furnace"> Burnout Furnace</a>
                        <a href="/casting-equipment"> Casting Machine</a>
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
                        <a href="/elctro-polish-chemical"> Elctro Polish Chemical </a>
                        <a href="/plating-solution"> Plating Solution </a>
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

        <!-- =====================================
            HERO SLIDER HTML
        ===================================== -->

        <section class="hero-slider">

            <div class="slides">

                <!-- SLIDE 1 -->

                <div class="slide active">

                    <div class="slide-content">

                        <h1>Welcome To</h1>

                        <h2>VS PRODUCT</h2>

                        <p>Innovation • Quality • Technology</p>

                        <a href="/about-us" class="slider-btn">
                            Explore More
                        </a>

                    </div>

                </div>


                <!-- SLIDE 2 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('legor alloy.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1>Legor Alloys</h1>

                            <h2>Advanced Alloys Solutions</h2>

                            <p>
                                Powering Precision and Innovation
                                in Jewellery Manufacturing.
                            </p>

                            <a href="/yellow" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 3 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('legor2.png') }}"
                            alt="Rhodium Plating Solutions"
                        >

                        <div class="alloy">

                            <h1> Legor Plating Solutions</h1>

                            <h2>Brilliant Shine. Lasting Protection.</h2>

                            <p>
                                Premium Rhodium Plating Solutions
                                for a Brilliant, Durable and
                                Long-Lasting Jewellery Finish.
                            </p>

                            <a href="/plating-solution" class="slide-btn2">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

            </div>


                <!-- SLIDE 4 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('master blasting.png') }}"
                            alt="SRS Spin Grinder"
                        >

                        <div class="alloy">

                            <h1> Master Blasting Machine</h1>

                            <h2>Advanced Automation for Jewellery Surface Finishing</h2>

                            <p>
                                Advanced automation for precise jewellery grinding, 
                                efficient dust management and consistent surface finishing.
                            </p>

                            <a href="/master-blasting" class="slide-btn2">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 4 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('electro-polish.png') }}"
                            alt="SRS Spin Grinder"
                        >

                        <div class="alloy">

                            <h1>SRS Electro Polish Pro+ </h1>

                            <h2> Automatic Filing and Polishing Pro+ Machine</h2>

                            <p>
                                Detachable tank for Gold, Sliver & Brass
                            </p>

                            <a href="/electro-polish" class="slide-btn2">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>


                <!-- SLIDE 5 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('powder.png') }}"
                            alt="Powder Investment Machine"
                        >

                        <div class="alloy">

                            <h1>Powder Investment Machine</h1>

                            <h2>Powerful Vacuum System</h2>

                            <p>
                                Consistent Mix. Stronger Modules.
                                Better Castings.
                            </p>

                            <a href="/powder-investment-machine" class="slide-btn2">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>


                <!-- SLIDE 6 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('burnout.png') }}"
                            alt="Burnout Furnace"
                        >

                        <div class="alloy">

                            <h1>Burnout Furnace</h1>

                            <h2>Precision Heat Technology</h2>

                            <p>
                                Reliable Heating Solutions for
                                Precision Jewellery Manufacturing.
                            </p>

                            <a href="/burnout-furnace" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 7 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('casting intro.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1> Casting Machine</h1>

                            <h2>Advanced Casting Machine</h2>

                            <p>
                                Advanced melting and casting technology designed for precision, efficiency and consistent results in jewellery manufacturing.
                            </p>

                            <a href="/casting-equipment" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 8 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('rhodium machine1.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1>Rhodium Machine</h1>

                            <h2>Advanced Rhodium Machine</h2>

                            <p>
                                Designed for precise rhodium plating, consistent 
                                finishing and brilliant shine in jewellery manufacturing.
                            </p>

                            <a href="/rhodium-machine" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 9 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('laser welding.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1>Laser Welding Machine</h1>

                            <h2>Advanced Laser Welding Solutions</h2>

                            <p>
                                Precision laser welding technology designed for accurate 
                                repairs, seamless metal joining and superior finishing in jewellery manufacturing.
                            </p>

                            <a href="/laser-welding-machine" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 10 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('elite.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1>Diamond Testing Machine</h1>

                            <h2>Advanced Diamond Detection Solutions</h2>

                            <p>
                                Advanced detection technology designed for reliable diamond identification and efficient screening in the jewellery industry.
                            </p>

                            <a href="/diamond-testing-machine" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>

                <!-- SLIDE 11 -->

                <div class="slide">

                    <div class="slide-content1">

                        <img
                            class="legor"
                            src="{{ asset('gold testing.png') }}"
                            alt="Legor Alloys"
                        >

                        <div class="alloy">

                            <h1>Gold Testing Machine</h1>

                            <h2>Advanced Gold Testing Solutions</h2>

                            <p>
                                Advanced testing technology designed for accurate 
                                gold purity analysis and reliable metal composition results.
                            </p>

                            <a href="/gold-testing-machine" class="slide-btn1">
                                Our Products
                            </a>

                        </div>

                    </div>

                </div>
            <!-- PREVIOUS BUTTON -->

            <button
                type="button"
                class="slider-arrow prev"
                onclick="changeSlide(-1)"
                aria-label="Previous slide"
            >
                &#10094;
            </button>


            <!-- NEXT BUTTON -->

            <button
                type="button"
                class="slider-arrow next"
                onclick="changeSlide(1)"
                aria-label="Next slide"
            >
                &#10095;
            </button>


            <!-- SLIDER DOTS -->

            <div class="slider-dots">

                <span class="dot active"
                    onclick="currentSlide(0)"></span>

                <span class="dot"
                    onclick="currentSlide(1)"></span>

                <span class="dot"
                    onclick="currentSlide(2)"></span>

                <span class="dot"
                    onclick="currentSlide(3)"></span>

                <span class="dot"
                    onclick="currentSlide(4)"></span>

                <span class="dot"
                    onclick="currentSlide(5)"></span>

                <span class="dot"
                    onclick="currentSlide(6)"></span>

                <span class="dot"
                    onclick="currentSlide(7)"></span>
                <span class="dot"
                    onclick="currentSlide(8)"></span>
                <span class="dot"
                    onclick="currentSlide(9)"></span>
                <span class="dot"
                    onclick="currentSlide(10)"></span>
                <span class="dot"
                    onclick="currentSlide(11)"></span>
            </div>

        </section>
    </div>

    <section class="page2" id="our-products">

        <h1 id="productsTitle" class="products-title">Our Products</h1>

        <div class="products-container">

            <div class="box1 product-card">

                <a href="/master-blasting" class="product-image-link">
                    <img class="product-image elite" src="master blasting.png" alt="Master Blasting Machine" id="zoomImage">
                </a>

                <div class="diem">
                    <h2>AUTOMATION FOR </h2>
                    <h3>JEWELLERY GRIDING & FILLING</h3>
                </div>

            </div>

            <div class="box1 product-card">

                <a href="/electro-polish" class="product-image-link">
                    <img class="product-image lite" src="electro-polish.png" alt="Electro Polish Machine" id="zoomLite">
                </a>

                <div class="diem">
                    <h2>ELECTRO</h2>
                    <h3>FILO-POLISHING PRO+</h3>
                </div>

            </div>

            <div class="box1 product-card">

                <a href="/burnout-furnace" class="product-image-link">
                    <img class="product-image nano" src="nano5.png" alt="Burnout Furnace" id="zoomNano">
                </a>

                <div class="diem">
                    <h2> AIR CIRCULATION</h2>
                    <h3> BURNOUT ELECTRIC FURNACE</h3>
                </div>

            </div>
            

        </div>
    </section>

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

    <section class="page5" id="our-clients">

        <div class="clients-section">

            <div class="clients-heading">

                <h2>
                    AUTHORISED DEALER
                </h2>
            </div>

            <div class="marquee">

                <div class="marquee-track">

                    <div class="marquee-group">

                        <div class="client-card">
                            <img src="legor.webp" alt="Legor">
                        </div>

                        <div class="client-card">
                            <p style="font-size: 25px; font-weight: 600; color: #1f388d;"> Olympus <img src="evident.png" alt="Evident"> </p>
                        </div>

                        <div class="client-card">
                            <img src="fine.png" alt="Fine">
                        </div>

                        <div class="client-card">
                            <img src="gold.png" alt="Gold Elephant">
                        </div>

                        <div class="client-card1">
                            <img src="oralux.png" alt="Oralux">
                        </div>

                        <div class="client-card">
                            <img src="precious1.png" alt="Precious">
                        </div>

                        <div class="client-card1">
                            <img src="srs.png" alt="SRS">
                        </div>

                    </div>

                    <div class="marquee-group" aria-hidden="true">

                        <div class="client-card">
                            <img src="legor.webp" alt="">
                        </div>

                        <div class="client-card">
                            <p style="font-size: 25px; font-weight: 600; color: #1f388d;"> Olympus <img src="evident.png" alt=""> </p>
                        </div>

                        <div class="client-card">
                            <img src="fine.png" alt="">
                        </div>

                        <div class="client-card">
                            <img src="gold.png" alt="">
                        </div>

                        <div class="client-card1">
                            <img src="oralux.png" alt="">
                        </div>

                        <div class="client-card">
                            <img src="precious1.png" alt="">
                        </div>

                        <div class="client-card1">
                            <img src="srs.png" alt="">
                        </div>

                    </div>

                    <div class="marquee-group" aria-hidden="true">

                        <div class="client-card">
                            <img src="legor.webp" alt="">
                        </div>

                        <div class="client-card">
                            <p style="font-size: 25px; font-weight: 600; color: #1f388d;"> Olympus <img src="evident.png" alt=""> </p>
                        </div>

                        <div class="client-card">
                            <img src="fine.png" alt="">
                        </div>

                        <div class="client-card">
                            <img src="gold.png" alt="">
                        </div>

                        <div class="client-card1">
                            <img src="oralux.png" alt="">
                        </div>

                        <div class="client-card">
                            <img src="precious1.png" alt="">
                        </div>

                        <div class="client-card1">
                            <img src="srs.png" alt="">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>
    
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
                    if (window.innerWidth <= 1024){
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
            document.getElementById("footerContact")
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

        // Hero slider
        const heroSlider = document.querySelector(".hero-slider");
        const slides = heroSlider ? heroSlider.querySelectorAll(".slide") : [];
        const dots = heroSlider ? heroSlider.querySelectorAll(".dot") : [];
        let slideIndex = 0;
        let sliderTimer = null;
        let touchStartX = 0;
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        function showSlide(index) {
            if (!slides.length) return;

            slideIndex = ((index % slides.length) + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const isActive = i === slideIndex;
                slide.classList.toggle("active", isActive);
                slide.setAttribute("aria-hidden", String(!isActive));
            });

            dots.forEach((dot, i) => {
                const isActive = i === slideIndex;
                dot.classList.toggle("active", isActive);
                dot.setAttribute("aria-current", isActive ? "true" : "false");
            });
        }

        function stopSlider() {
            if (sliderTimer) {
                clearInterval(sliderTimer);
                sliderTimer = null;
            }
        }

        function startSlider() {
            stopSlider();
            if (slides.length < 2 || prefersReducedMotion) return;
            sliderTimer = setInterval(() => showSlide(slideIndex + 1), 5000);
        }

        function restartSlider() {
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

        if (heroSlider && slides.length) {
            showSlide(0);

            heroSlider.addEventListener("mouseenter", stopSlider);
            heroSlider.addEventListener("mouseleave", startSlider);

            heroSlider.addEventListener("touchstart", event => {
                touchStartX = event.changedTouches[0].screenX;
                stopSlider();
            }, { passive: true });

            heroSlider.addEventListener("touchend", event => {
                const touchEndX = event.changedTouches[0].screenX;
                const swipeDistance = touchStartX - touchEndX;

                if (Math.abs(swipeDistance) > 45) {
                    showSlide(slideIndex + (swipeDistance > 0 ? 1 : -1));
                }

                startSlider();
            }, { passive: true });

            startSlider();
        }


       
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
