<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <title>Micro Motor | Jewellery Finishing Machine | VS Products</title>

    <meta name="description" content="Explore micro motor machines for jewellery making, polishing, grinding, drilling and precision finishing applications from VS Products.">

    <meta name="robots" content="index, follow">

    <meta name="author" content="VS Products">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <meta property="og:type" content="website">
    <meta property="og:title"
        content="Plating Solutions | VS Products">
    <meta property="og:description"
        content="Explore micro motor machines for jewellery making, polishing, grinding and precision finishing applications from VS Products.">
    <meta property="og:site_name" content="VS Products">

    <meta name="twitter:card" content="summary">
    <meta name="twitter:title"
        content="Plating Solutions | VS Products">
    <meta name="twitter:description"
        content="Micro motor machines for precision jewellery manufacturing and finishing by VS Products.">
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
}* {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }html {
            scroll-behavior: smooth;
        }html, body {
            touch-action: auto;
        }body {
            text-align: center;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            flex-direction: column;
        }.header {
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
        }.logo {
            display: flex;
            align-items: center;
        }.img {
            width: 100px;
            height: 100px;
            cursor: pointer;
            object-fit: cover;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }.img:hover {
            transform: scale(1.06);
        }.navbar {
            display: flex;
            align-items: center;
            gap:60px;
            margin-right: 20px; 
        }.navbar a {
            position: relative;
            text-decoration: none;
            font-size: 16px; 
            font-weight: 600;
            color: #000;
            padding: 8px 2px;
            transition: color 0.25s ease;
        }.navbar a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0%;
            height: 2px;
            background: #9b0101;
            border-radius: 2px;
            transition: width 0.25s ease;
        }.navbar a:hover {
            color: #9b0101;
        }.navbar a:hover::after,
        .navbar a.active::after {
            width: 100%;
        }.navbar a.active {
            color: #9b0101;
        }.menu-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 6px;
        }.menu-toggle span {
            width: 26px;
            height: 3px;
            background: #9b0101;
            border-radius: 2px;
        }@media (max-width: 820px) {.header {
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
        }.product-link {
            text-decoration: none;
            color: #222;
            display: block;
        }.product-popup {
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
        }.product-popup1 {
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
        }.product-popup2 {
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
        }.product-popup3 {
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
        }.product-menu:hover .product-popup {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }.product-menu:hover .product-popup1{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }.product-menu:hover .product-popup2{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }.product-menu:hover .product-popup3{
            opacity:1;
            visibility:visible;
            transform:translate(-50%,0)
        }.product-popup a {
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }.product-popup1 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }.product-popup2 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }.product-popup3 a{
            display: block;
            padding: 8px 15px;
            margin: 0;
            line-height: 1.4;
            text-decoration: none;
        }.product-popup a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }.product-popup a.active{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }.product-popup1 a.active{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }.product-popup1 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }
        /* .product-popup2 a:active{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        } */
        .product-popup2 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }.product-popup3 a:hover{
            background: #9b0101;
            color: #fff;
            border-radius: 8px;
        }.footer {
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
        }.footer::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
        }.footer-cta {
            text-align: center;
            margin-bottom: 45px;
        }.footer-cta h1 {
            font-size: 36px;
            line-height: 1.65;
            font-weight: 700;
            margin-bottom: 24px;
        }.contact-btn {
            display: inline-block;
            color: #fff;
            text-decoration: none;
            padding: 10px 18px;
            font-size: 16px;
            transition: 0.3s;
        }.contact-btn:hover {
            color: #160039;
        }.footer-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 0.8fr 0.7fr;
            gap: 60px;
            padding: 0 10px 55px;
        }.footer-column h3 {
            font-size: 18px;
            margin-bottom: 22px;
            font-weight: 700;
            text-align: left;
        }.footer-column h4 {
            text-align:left;
            font-size: 16px;
            margin: 25px 0 20px;
        }.footer-column p {
            text-align:left;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 14px;
        }.quick-links a {
            display: block;
            color: #fff;
            text-decoration: none;
            font-size: 15px;
            margin-bottom: 11px;
            transition: 0.3s;
            text-align:left;
        }.quick-links a:hover,
        .footer-policy a:hover {
            color: #b9a8e8;
        }.footer-bottom {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            font-size: 14px;
        }.footer-policy {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }.footer-policy a {
            color: #fff;
            text-decoration: none;
        }.copyright {
            font-weight: 600;
            line-height: 1.6;
        }@media (max-width: 900px) {.footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }.footer-bottom {
                justify-content: flex-start;
            }}@media (max-width: 600px) {.footer {
                padding: 40px 22px 25px;
            }.footer-cta h1 {
                font-size: 24px;
                line-height: 1.5;
            }.footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
                padding-bottom: 35px;
            }.footer-column h3 {
                font-size: 16px;
            }.footer-column p,
            .quick-links a {
                font-size: 14px;
                overflow-wrap: anywhere;
            }.footer-bottom {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }.footer-policy {
                gap: 10px;
                font-size: 12px;
            }.copyright {
                font-size: 12px;
            }}.menu-toggle {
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
        }.menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #fff;
            border-radius: 3px;
            transition: transform .25s ease, opacity .25s ease;
        }.menu-toggle.active span:nth-child(1) {
            transform: translateY(9px) rotate(45deg);
        }.menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }.menu-toggle.active span:nth-child(3) {
            transform: translateY(-9px) rotate(-45deg);
        }@media (max-width: 820px) {.header {
                position: relative;
                width: 100%;
                padding: 10px 18px;
                min-height: 74px;
                gap: 12px;
                background: #fff;
            }.logo { flex: 0 0 auto; }.img {
                width: 62px;
                height: 62px;
                object-fit: contain;
            }.menu-toggle { display: flex; }.navbar {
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
            }.navbar.open { display: flex; }.navbar > a,
            .navbar .product-menu > .product-link {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                padding: 14px 4px;
                color: #000;
                border-bottom: 1px solid rgba(255,255,255,.14);
                font-size: 16px;
            }.navbar a::after { display: none; }.navbar a:hover,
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
            }.product-menu.mobile-open .product-popup,
            .product-menu.mobile-open .product-popup1,
            .product-menu.mobile-open .product-popup2,
            .product-menu.mobile-open .product-popup3 {
                display: flex;
            }.product-menu:hover .product-popup,
            .product-menu:hover .product-popup1,
            .product-menu:hover .product-popup2,
            .product-menu:hover .product-popup3 {
                opacity: 1;
                visibility: visible;
                transform: none;
            }}@media (max-width: 480px) {.header { padding: 8px 14px; min-height: 68px; }.img { width: 54px; height: 54px; }}.contact-btn {
            background: transparent;
            color: white;
            padding: 9px 18px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }.contact-btn:hover {
            color: #111;
        }.contact-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(5px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }.contact-box {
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
        }.contact-box h2 {
            color: #a1e1eb;
            margin: 0 0 10px;
            font-size: 28px;
        }.contact-box p {
            color: #ccc;
            margin-bottom: 22px;
        }.contact-box input,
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
        }.contact-box input:focus,
        .contact-box textarea:focus {
            border-color: #a1e1eb;
        }.contact-box input::placeholder,
        .contact-box textarea::placeholder {
            color: #bbb;
        }.contact-box textarea {
            resize: vertical;
        }.close-btn {
            position: absolute;
            top: 10px;
            right: 16px;
            background: transparent;
            border: none;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }.close-btn:hover {
            color: #a1e1eb;
        }.submit-btn {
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
        }.submit-btn:hover {
            background: white;
        }@keyframes popupOpen {from {
                opacity: 0;
                transform: translateY(20px) scale(0.96);
            }to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }}@media (max-width: 480px) {.contact-box {
                padding: 28px 20px;
            }.contact-box h2 {
                font-size: 24px;
            }}.floating-whatsapp {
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
        }.floating-whatsapp:hover {
            background: #25D366;
            color: #fff;
            transform: scale(1.1);
        }@media (max-width: 600px) {.floating-whatsapp {
                right: 100px;
                bottom: 25px;
                width: 55px;
                height: 55px;
                font-size: 35px;
            }}@keyframes heroReveal {from {
        opacity: 0;
        transform: translateY(30px);
    }to {
        opacity: 1;
        transform: translateY(0);
    }}.product-card {
    width: 100%;
    min-height: 470px;
    padding: 25px 20px;
    border: 1px solid #eadada;
    border-radius: 22px;
    background: #ffffff;
    box-shadow: 0 8px 30px rgba(80, 0, 0, 0.06);
    transition: all 0.4s ease;
}.product-card:hover {
    transform: translateY(-12px);
    border-color: #9b0101;
    box-shadow: 0 20px 45px rgba(155, 1, 1, 0.13);
}.product-image-link {
    height: 270px;
    background: linear-gradient(145deg, #fffafa, #ffffff);
    border-radius: 16px;
    padding: 12px;
}.product-card:hover .product-image {
    transform: scale(1.09);
}@media (max-width: 1000px) {.product-card {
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
      url("powder1.png") center/cover no-repeat;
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
}.casting-intro img {
    width: 100%;
    height: 500 px;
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
    padding-left: 30px; 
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
    }.process-grid {
        grid-template-columns: repeat(2, 1fr);
    }}@media(max-width: 600px) {.casting-hero {
        min-height: 470px;
        padding: 60px 6%;
    }.casting-intro,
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

    
/* ================= ELECTRO POLISH PAGE ================= */
.electro-page {
    --ep-red: #9b0101;
    --ep-red-dark: #740000;
    --ep-ink: #191b20;
    --ep-muted: #69717b;
    --ep-line: #ece7e7;
    width: 100%;
    overflow: hidden;
    background: #fff;
    color: var(--ep-ink);
    font-family: "Segoe UI", Arial, sans-serif;
    text-align: left;
}
.electro-container { width: min(1160px, calc(100% - 44px)); margin: 0 auto; }
.electro-hero {
    position: relative;
    padding: 76px 0;
    background:
        radial-gradient(circle at 90% 15%, rgba(155,1,1,.11), transparent 28%),
        linear-gradient(120deg, #fff 0%, #fff9f8 55%, #f8eded 100%);
}
.electro-hero-grid {
    display: grid;
    grid-template-columns: 1.02fr .98fr;
    gap: 55px;
    align-items: center;
}
.electro-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--ep-red);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}
.electro-eyebrow::before { content: ""; width: 30px; height: 2px; background: currentColor; }
.electro-hero h1 {
    margin: 18px 0 12px;
    font-size: clamp(39px, 5vw, 64px);
    line-height: 1.08;
    letter-spacing: -2px;
    font-weight: 800;
}
.electro-hero h1 em { color: var(--ep-red); font-style: normal; }
.electro-hero h2 { margin: 0 0 14px; color: var(--ep-red); font-size: clamp(19px, 2vw, 25px); line-height: 1.35; }
.electro-hero-copy > p { max-width: 570px; color: var(--ep-muted); font-size: 16px; line-height: 1.85; }
.electro-hero-actions { display: flex; flex-wrap: wrap; gap: 13px; margin-top: 27px; }
.electro-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    min-height: 49px;
    padding: 0 23px;
    border: 1px solid var(--ep-red);
    border-radius: 7px;
    background: var(--ep-red);
    color: #fff !important;
    text-decoration: none;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .5px;
    transition: .25s ease;
}
.electro-btn:hover { background: var(--ep-red-dark); border-color: var(--ep-red-dark); transform: translateY(-3px); box-shadow: 0 10px 24px rgba(155,1,1,.18); }
.electro-btn-outline { color: var(--ep-red) !important; background: transparent; }
.electro-btn-outline:hover { color: #fff !important; background: var(--ep-red); }
.electro-hero-image {
    position: relative;
    padding: 13px;
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 19px;
    background: #fff;
    box-shadow: 0 18px 48px rgba(40,20,20,.11);
}
.electro-hero-image img { width: 100%; border-radius: 11px; }
.electro-image-caption {
    display: block;
    padding: 12px 5px 2px;
    color: #7b2226;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
}
.electro-section { padding: 82px 0; }
.electro-section-soft { background: #faf8f8; }
.electro-heading { max-width: 720px; margin: 0 auto 40px; text-align: center; }
.electro-heading .electro-eyebrow { justify-content: center; }
.electro-heading h2 {
    margin: 13px 0 10px;
    font-size: clamp(28px, 4vw, 42px);
    line-height: 1.2;
    letter-spacing: -1px;
    font-weight: 800;
}
.electro-heading p { margin: 0; color: var(--ep-muted); line-height: 1.8; }
.electro-product-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 25px; }
.electro-product-card {
    overflow: hidden;
    border: 1px solid var(--ep-line);
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 10px 32px rgba(20,20,25,.055);
    transition: transform .3s ease, box-shadow .3s ease;
}
.electro-product-card:hover { transform: translateY(-7px); box-shadow: 0 18px 42px rgba(20,20,25,.11); }
.electro-product-image { display: grid; place-items: center; min-height: 280px; padding: 14px; background: #f6f8fb; }
.electro-product-image img { width: 100%; height: 280px; object-fit: contain; }
.electro-product-content { padding: 25px 27px 28px; }
.electro-tag {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 30px;
    background: #fff0f0;
    color: var(--ep-red);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
}
.electro-product-content h3 { margin: 13px 0 9px; font-size: 22px; line-height: 1.3; font-weight: 800; }
.electro-product-content p { color: var(--ep-muted); font-size: 14px; line-height: 1.8; }
.electro-mini-benefits { display: grid; gap: 8px; margin-top: 17px; }
.electro-mini-benefits span { color: #343a42; font-size: 13px; font-weight: 600; }
.electro-mini-benefits i { margin-right: 8px; color: var(--ep-red); }
.electro-benefit-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 18px; }
.electro-benefit-card {
    padding: 25px 23px;
    border: 1px solid var(--ep-line);
    border-radius: 13px;
    background: #fff;
    transition: .25s ease;
}
.electro-benefit-card:hover { transform: translateY(-5px); border-color: #d9aaaa; box-shadow: 0 12px 28px rgba(60,20,20,.07); }
.electro-benefit-icon {
    display: grid;
    place-items: center;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    background: #fff0f0;
    color: var(--ep-red);
    font-size: 19px;
}
.electro-benefit-card h3 { margin: 15px 0 6px; font-size: 17px; font-weight: 800; }
.electro-benefit-card p { margin: 0; color: var(--ep-muted); font-size: 13px; line-height: 1.75; }
.electro-feature-panel {
    display: grid;
    grid-template-columns: .95fr 1.05fr;
    gap: 42px;
    align-items: center;
    padding: 30px;
    border: 1px solid #f0dddd;
    border-radius: 18px;
    background: linear-gradient(135deg, #fff6f5, #fff);
}
.electro-feature-image { padding: 10px; border-radius: 12px; background: #fff; }
.electro-feature-image img { width: 100%; border-radius: 8px; }
.electro-feature-copy h2 { margin: 12px 0; font-size: clamp(27px, 3vw, 38px); line-height: 1.2; font-weight: 800; }
.electro-feature-copy p { color: var(--ep-muted); line-height: 1.85; }
.electro-feature-copy ul { display: grid; gap: 12px; padding: 0; margin: 20px 0 0; list-style: none; }
.electro-feature-copy li { display: flex; gap: 10px; align-items: flex-start; color: #343a42; font-size: 14px; font-weight: 600; }
.electro-feature-copy li i { margin-top: 4px; color: var(--ep-red); }
.electro-cta-section { padding-top: 15px; }
.electro-cta {
    padding: 54px 25px;
    border-radius: 18px;
    background: linear-gradient(120deg, #790000, #ad1010);
    color: #fff;
    text-align: center;
}
.electro-cta .electro-eyebrow { color: #ffd9d9; justify-content: center; }
.electro-cta h2 { margin: 13px 0 10px; font-size: clamp(27px, 4vw, 39px); line-height: 1.2; font-weight: 800; }
.electro-cta p { max-width: 680px; margin: 0 auto 23px; color: rgba(255,255,255,.83); line-height: 1.8; }
.electro-cta .electro-btn { color: var(--ep-red) !important; background: #fff; border-color: #fff; }
.electro-cta .electro-btn:hover { color: #fff !important; background: transparent; }
@media (max-width: 900px) {
    .electro-hero-grid { grid-template-columns: 1fr; gap: 32px; }
    .electro-hero-image { max-width: 650px; margin: 0 auto; }
    .electro-feature-panel { grid-template-columns: 1fr; gap: 25px; }
    .electro-feature-image { max-width: 620px; margin: auto; }
}
@media (max-width: 650px) {
    .electro-container { width: calc(100% - 30px); }
    .electro-hero { padding: 48px 0; }
    .electro-hero h1 { font-size: clamp(36px, 10vw, 48px); letter-spacing: -1.2px; }
    .electro-hero-copy > p { font-size: 14px; }
    .electro-hero-actions { flex-direction: column; }
    .electro-btn { width: 100%; }
    .electro-section { padding: 58px 0; }
    .electro-product-grid, .electro-benefit-grid { grid-template-columns: 1fr; }
    .electro-product-image { min-height: 220px; }
    .electro-product-image img { height: 230px; }
    .electro-product-content { padding: 21px; }
    .electro-feature-panel { padding: 17px; }
    .electro-cta { padding: 40px 18px; }
}
@media (prefers-reduced-motion: reduce) {
    .electro-page *, .electro-page *::before, .electro-page *::after { transition: none !important; }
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
                    <a href="#equipment"> Equipment <i class="fa-solid fa-chevron-down"></i></a>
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
                    <a href="#cansumables" class="product-link active"> Cansumables<i class="fa-solid fa-chevron-down"></i></a>
                    <div class="product-popup2">
                        <!-- <a href="/chemical-cansumables"> Chemical Cansumables </a> -->
                        <a href="/elctro-polish-chemical"> Elctro Polish Chemical </a>
                        <a href="/plating-solution"> Plating Solutions </a>
                        <!-- <a href="/burnout-furnace"> Burnout Furnace</a> -->
                        <!-- <a href="/microscope"> Microscope </a> -->
                        <a href="/micro-motor" class="active"> Micro Motor </a>
                    </div>
                </div>
                
                <a href="/diamond-testing-machine"> Diamond Testing Machine </a>
                <a href="/gold-testing-machine"> Gold Testing Machine </a>
                <div class="product-menu">
                    <a href="#cansumables" class="product-link">
                        About <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="product-popup3">
                        <a href="/about-us"> About Us </a>
                        <a href="#" class="contact-btn" id="openContact">Contact Us</a>
                    </div>
                </div>
            </nav>
            
        </header>

<div class="electro-page">

    <!-- HERO SECTION -->
    <section class="electro-hero">
        <div class="electro-container electro-hero-grid">
            <div class="electro-hero-copy">
                <span class="electro-eyebrow">PRECISION JEWELLERY TOOLS</span>
                <h1>Micro <em>Motor</em></h1>
                <h2>Powerful Precision for Jewellery Craftsmanship</h2>
                <p>
                    Achieve detailed work and refined finishing with a micro motor
                    designed for precision jewellery applications. Suitable for
                    tasks such as polishing, grinding, drilling, carving and
                    surface finishing, depending on the handpiece and accessories
                    selected for your work.
                </p>
                <div class="electro-hero-actions">
                    <a href="#micro-motor-features" class="electro-btn">
                        EXPLORE FEATURES <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#micro-motor-contact" class="electro-btn electro-btn-outline" id="enquireNow">
                        ENQUIRE NOW
                    </a>
                </div>
            </div>

            <div class="electro-hero-image">
                <img src="{{ asset('micro motor.png') }}"
                     alt="Micro motor machine for jewellery work"
                     fetchpriority="high">
                <span class="electro-image-caption">Precision Micro Motor for Jewellery Applications</span>
            </div>
        </div>
    </section>

    <!-- INTRODUCTION -->
    <section class="electro-section" id="micro-motor-features">
        <div class="electro-container">
            <div class="electro-heading">
                <span class="electro-eyebrow">ABOUT MICRO MOTOR</span>
                <h2>Precision Tools for Detailed Jewellery Work</h2>
                <p>
                    A micro motor is a versatile rotary tool used by jewellery
                    professionals for detailed workshop operations. With a
                    suitable handpiece and attachment, it can support a range
                    of finishing and fabrication tasks that require control
                    and precision.
                </p>
            </div>

            <div class="electro-product-grid">
                <article class="electro-product-card">
                    <div class="electro-product-image">
                        <img src="{{ asset('micro motor.png') }}"
                             alt="Micro motor machine"
                             loading="lazy">
                    </div>
                    <div class="electro-product-content">
                        <span class="electro-tag">JEWELLERY WORKSHOP</span>
                        <h3>Professional Micro Motor</h3>
                        <p>
                            Designed for precision rotary work in jewellery
                            workshops. Use compatible tools and attachments
                            for applications such as surface preparation,
                            polishing, grinding and detailed finishing.
                        </p>
                        <div class="electro-mini-benefits">
                            <span><i class="fa-solid fa-check"></i> Supports detailed rotary work</span>
                            <span><i class="fa-solid fa-check"></i> Multiple compatible attachments</span>
                            <span><i class="fa-solid fa-check"></i> Suitable for jewellery workshop tasks</span>
                        </div>
                    </div>
                </article>

                <article class="electro-product-card">
                    <div class="electro-product-image">
                        <img src="{{ asset('micro motor1.png') }}"
                             alt="Micro motor handpiece and rotary accessory"
                             loading="lazy">
                    </div>
                    <div class="electro-product-content">
                        <span class="electro-tag">PRECISION HANDPIECE</span>
                        <h3>Handpiece & Accessories</h3>
                        <p>
                            Select suitable handpieces, burs and polishing
                            accessories according to the operation and
                            material. Always check attachment compatibility
                            with the specific micro motor model.
                        </p>
                        <div class="electro-mini-benefits">
                            <span><i class="fa-solid fa-check"></i> Supports detailed finishing tasks</span>
                            <span><i class="fa-solid fa-check"></i> Accessory options for different applications</span>
                            <span><i class="fa-solid fa-check"></i> Check model compatibility before use</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- APPLICATIONS -->
    <section class="electro-section electro-section-soft">
        <div class="electro-container">
            <div class="electro-heading">
                <span class="electro-eyebrow">APPLICATIONS</span>
                <h2>One Tool for Multiple Jewellery Operations</h2>
                <p>
                    With the appropriate attachment and operating setup, a
                    micro motor can assist with a variety of jewellery
                    manufacturing and finishing applications.
                </p>
            </div>

            <div class="electro-benefit-grid">
                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-regular fa-gem"></i></div>
                    <h3>Jewellery Polishing</h3>
                    <p>Assist with polishing and refining jewellery surfaces using suitable polishing accessories.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-gears"></i></div>
                    <h3>Grinding</h3>
                    <p>Support controlled material removal and shaping with compatible grinding attachments.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h3>Drilling</h3>
                    <p>Perform small, detailed drilling operations with an appropriate tool and setup.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-pen-ruler"></i></div>
                    <h3>Carving & Detailing</h3>
                    <p>Work on fine details and intricate areas using suitable rotary accessories.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <h3>Surface Finishing</h3>
                    <p>Help prepare and finish surfaces as part of the jewellery production workflow.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                    <h3>Workshop Applications</h3>
                    <p>A versatile rotary tool for suitable precision tasks in jewellery workshops.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- KEY FEATURES -->
    <section class="electro-section">
        <div class="electro-container">
            <div class="electro-feature-panel">
                <div class="electro-feature-image">
                    <img src="{{ asset('micro motor.png') }}"
                         alt="Micro motor for precision jewellery finishing"
                         loading="lazy">
                </div>

                <div class="electro-feature-copy">
                    <span class="electro-eyebrow">KEY FEATURES</span>
                    <h2>Designed to Support Precision and Control</h2>
                    <p>
                        A suitable micro motor setup helps jewellery
                        professionals carry out detailed rotary operations.
                        Choose the model and accessories according to your
                        production needs and the type of work being performed.
                    </p>
                    <ul>
                        <li><i class="fa-solid fa-circle-check"></i> Suitable for precision rotary applications</li>
                        <li><i class="fa-solid fa-circle-check"></i> Supports a range of compatible accessories</li>
                        <li><i class="fa-solid fa-circle-check"></i> Useful for polishing and finishing workflows</li>
                        <li><i class="fa-solid fa-circle-check"></i> Select operating speed according to the tool and material</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- BUYER GUIDANCE -->
    <section class="electro-section electro-section-soft">
        <div class="electro-container">
            <div class="electro-heading">
                <span class="electro-eyebrow">BEFORE YOU CHOOSE</span>
                <h2>Find the Right Micro Motor for Your Work</h2>
                <p>
                    Compare the machine specifications and included accessories
                    to find a setup that matches your workshop requirements.
                </p>
            </div>

            <div class="electro-benefit-grid">
                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-gauge-high"></i></div>
                    <h3>Speed Range</h3>
                    <p>Check the available speed range and control method for your intended applications.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-hand"></i></div>
                    <h3>Handpiece Comfort</h3>
                    <p>Consider handpiece grip, handling and suitability for detailed work sessions.</p>
                </article>

                <article class="electro-benefit-card">
                    <div class="electro-benefit-icon"><i class="fa-solid fa-plug"></i></div>
                    <h3>Accessory Compatibility</h3>
                    <p>Confirm that burs, bits and other attachments match the handpiece specification.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- CONTACT CTA -->
    <section class="electro-section electro-cta-section" id="micro-motor-contact">
        <div class="electro-container">
            <div class="electro-cta">
                <span class="electro-eyebrow">CONNECT WITH VS PRODUCTS</span>
                <h2>Looking for a Micro Motor for Your Workshop?</h2>
                <p>
                    Share your jewellery work requirements with VS Products.
                    Contact our team to learn more about available micro motor
                    models, specifications and compatible accessories.
                </p>
                <a href="#" class="electro-btn" id="contactUs">
                    CONTACT VS PRODUCTS <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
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
                <a href="#" id="footerContact">Contact Us</a>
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
