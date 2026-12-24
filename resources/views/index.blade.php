@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
<style>
    body.Beauty .navigation-holder,
    body.Beauty #footer-layout,
    body.Beauty .mw-powered-by {
        display: none !important;
    }
    .darlla {
        background: #fff;
        color: #2b2b2b;
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .darlla h1,
    .darlla h2,
    .darlla h3,
    .darlla p,
    .darlla a,
    .darlla li,
    .darlla label,
    .darlla button {
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .darlla h1,
    .darlla h2,
    .darlla h3 {
        color: #222;
        font-weight: 600;
        letter-spacing: -0.02em;
    }
    .darlla a { text-decoration: none; }
    .darlla-header {
        background: rgb(243, 243, 243);
        border-bottom: 0;
        position: relative;
    }
    .darlla-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        width: 100%;
        max-width: none;
        margin: 0;
        min-height: 81px;
        padding: 0 69px 0 36px;
        box-sizing: border-box;
    }
    .darlla-logo img {
        width: 95px;
        height: 61px;
        display: block;
    }
    .darlla-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0;
        list-style: none;
        margin: 0 0 0 auto;
        padding: 0;
    }
    .darlla-nav a {
        color: rgb(0, 0, 0);
        font-size: 16px;
        font-weight: 400;
        display: inline-block;
        line-height: 24px;
        padding: 8px 14px;
    }
    .darlla-menu {
        display: none;
        width: 25px;
        height: 25px;
        padding: 0;
        border: 0;
        background: transparent;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
    }
    .darlla-menu span {
        display: block;
        height: 2px;
        width: 18px;
        background: #222;
    }
    .darlla-btn {
        display: inline-block;
        background: #fc768e;
        color: #fff;
        border: 0;
        border-radius: 4px;
        padding: 12px 22px;
        font-weight: 600;
    }
    .darlla-btn:hover { background: #d44772; color: #fff; }
    .darlla-btn-line {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 999px;
        padding: 10px 28px;
    }
    .darlla-hero {
        background: rgb(243, 243, 243);
        padding: 100px 0 0;
    }
    .darlla-hero h1 {
        font-size: 32px;
        line-height: 1.5;
        font-weight: 400;
        color: rgb(0, 0, 0);
        letter-spacing: 0;
        margin-bottom: 16px;
    }
    .darlla-hero p {
        color: rgb(0, 0, 0);
        font-size: 16px;
        font-weight: 400;
        line-height: 24px;
        max-width: none;
        margin-bottom: 48px;
    }
    .darlla-hero .darlla-btn {
        width: 196px;
        height: 44px;
        padding: 0;
        box-sizing: border-box;
        border: 2px solid rgb(252, 118, 142);
        border-radius: 1px;
        font-size: 16px;
        font-weight: 400;
        line-height: 40px;
        text-align: center;
    }
    .darlla-hero img {
        width: 100%;
        height: auto;
        display: block;
    }
    .darlla-treat { padding: 28px 0 64px; }
    .darlla-card img {
        width: 100%;
        height: auto;
        object-fit: cover;
        display: block;
    }
    .darlla-card h3 {
        font-size: 32px;
        font-weight: 400;
        line-height: 48px;
        color: rgb(0, 0, 0);
        margin: 12px 0 6px;
    }
    .darlla-card p { color: #8a8a8a; font-size: 14px; line-height: 1.55; }
    .darlla-price { text-align: center; margin-top: 28px; }
    .darlla-band {
        background: #fbf7f0;
        padding: 72px 0;
        text-align: center;
    }
    .darlla-band p {
        max-width: 760px;
        margin: 0 auto;
        color: #666;
        font-size: 18px;
        line-height: 1.7;
    }
    .darlla-ornament {
        display: block;
        width: 781px;
        height: 46px;
        max-width: 100%;
        margin: 0 auto 28px;
    }
    .darlla-collage {
        display: grid;
        grid-template-columns: 553px 553px;
        gap: 8px;
        width: 1114px;
        max-width: 100%;
        padding: 28px 0 10px;
    }
    .darlla-collage img { width: 553px; max-width: 100%; object-fit: cover; display: block; }
    .darlla-collage .darlla-gal-main { width: 553px; height: 553px; }
    .darlla-stack { display: grid; gap: 8px; }
    .darlla-stack img { width: 553px; height: 272px; }
    .darlla-block { padding: 72px 0; }
    .darlla-block h2 { text-align: center; font-size: 32px; margin-bottom: 8px; }
    #discounts h2 {
        font-size: 44px;
        font-weight: 400;
        line-height: 66px;
        color: rgb(0, 0, 0);
    }
    .darlla-lead { text-align: center; color: #8a8a8a; margin-bottom: 48px; }
    .darlla-slider { position: relative; overflow: hidden; height: 590px; }
    .darlla-track { display: flex; will-change: transform; }
    .darlla-slide {
        flex: 0 0 921px;
        width: 921px;
        height: 500px;
        margin-right: -24px;
        display: flex;
        align-items: flex-start;
    }
    .darlla-photo { position: relative; width: 435px; height: 500px; flex: 0 0 435px; margin-left: 11px; }
    .darlla-photo .portrait { width: 435px; height: 500px; object-fit: cover; display: block; }
    .darlla-photo .quote { position: absolute; width: 60px; height: 60px; left: calc(100% - 32px); top: 211px; }
    .darlla-copy { width: 283px; margin-left: 105px; color: #000; }
    .darlla-copy p { margin: 0 0 16px; color: #000; font-size: 16px; line-height: 24px; font-weight: 400; }
    .darlla-copy .stars { width: 85px; height: 17px; display: block; margin: 0 0 24px; }
    #discounts h5.darlla-slide-title { margin: 0; color: #000; font-size: 24px; line-height: 36px; font-weight: 400; letter-spacing: 0; }
    .darlla-arrows { position: absolute; left: 186px; top: 529px; display: flex; gap: 18px; }
    .darlla-arrows button {
        width: 50px;
        height: 50px;
        border: 0;
        border-radius: 100%;
        background: rgb(245, 245, 245);
        color: #000;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .darlla-arrows .mdi { font-size: 30px; line-height: 1; }
    .darlla-arrows .mdi::before { font-size: 30px; }
    .darlla-quote p, .darlla-list { color: #777; line-height: 1.6; }
    .darlla-person { font-weight: 700; margin: 8px 0 0; }
    .darlla-team-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        margin-top: 12px;
    }
    .darlla-team-row img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 999px;
        display: block;
        background: #fff;
        border: 10px solid #fff;
    }
    .darlla-team-row img:nth-child(2) {
        width: 190px;
        height: 190px;
    }
    .darlla-list { max-width: 720px; margin: 28px auto 0; }
    .darlla-quote {
        max-width: 760px;
        margin: 0 auto 28px;
        text-align: center;
    }
    .darlla-book {
        position: relative;
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        overflow: hidden;
    }
    .darlla-book img.darlla-book-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .darlla-book-card {
        position: relative;
        background: rgba(20, 20, 20, 0.55);
        padding: 32px 28px;
        width: min(420px, 92%);
        text-align: center;
    }
    .darlla-book h2, .darlla-book p { color: #fff; }
    .darlla-book h2 { font-size: 28px; }
    .darlla-book input {
        width: 100%;
        border: 0;
        border-radius: 4px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    .darlla-contact { padding: 0; background: #fff; }
    .darlla-contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: stretch;
    }
    .darlla-contact-copy { padding: 48px 40px 56px 132px; }
    .darlla-contact h2 {
        font-size: 52px;
        font-weight: 400;
        line-height: 78px;
        color: rgb(0, 0, 0);
        margin: 28px 0 24px;
    }
    .darlla-contact p { color: #222; display: block; margin-bottom: 8px; }
    .darlla-contact a.darlla-mail {
        color: rgb(252, 118, 142);
        display: block;
        font-size: 20px;
        font-weight: 400;
        margin-bottom: 8px;
    }
    .darlla-social-links { display: flex; gap: 21px; margin-top: 16px; padding: 0; list-style: none; }
    .darlla-social-links a {
        width: 40px;
        height: 23px;
        border-radius: 0;
        background: transparent;
        color: rgb(252, 118, 142);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        line-height: 1;
    }
    .darlla-social-links .mdi {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 23px;
        font-size: 40px;
        line-height: 23px;
        color: rgb(252, 118, 142);
    }
    .darlla-social-links .mdi::before {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        font-size: 40px;
        line-height: 1;
        color: rgb(252, 118, 142);
    }
    .darlla-map { width: 100%; height: 100%; min-height: 526px; border: 0; display: block; }
    .darlla-foot {
        background: rgb(255, 255, 255);
        color: rgb(0, 0, 0);
        text-align: center;
        padding: 50px 12px 36px;
    }
    .darlla-foot img {
        width: 200px;
        height: 128px;
        object-fit: contain;
        margin: 0 auto 40px;
        display: block;
    }
    .darlla-foot small {
        display: inline;
        font-size: 14px;
        font-weight: 400;
        color: rgb(0, 0, 0);
    }
    .darlla-ig {
        background: #fff;
        padding: 72px 20px 64px;
    }
    .darlla-ig h2 {
        text-align: center;
        font-size: 32px;
        font-weight: 400;
        margin: 0 0 36px;
    }
    .darlla-ig-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        max-width: 1114px;
        margin: 0 auto;
    }
    .darlla-ig-grid img {
        width: 100%;
        aspect-ratio: 1;
        object-fit: cover;
        display: block;
    }
    @media (max-width: 1024px) {
        .darlla { overflow-x: clip; }
        .darlla-bar { min-height: 89px; padding: 0 16px 0 8px; }
        .darlla-menu {
            display: inline-flex;
            position: absolute;
            left: 306px;
            top: 32px;
            width: 25px;
            height: 25px;
        }
        .darlla-header nav { display: none; }
        .darlla-header.is-open nav {
            display: block;
            position: absolute;
            left: 0;
            right: 0;
            top: 89px;
            background: #fff;
            border-bottom: 1px solid #f3f3f3;
            padding: 12px 20px 16px;
            z-index: 5;
        }
        .darlla-header.is-open .darlla-nav { display: flex; flex-direction: column; }
        .darlla-offer, .darlla-collage, .darlla-stack, .darlla-contact-grid { display: block; }
        .darlla-hero { padding: 28px 0 16px; }
        .darlla-hero h1 { font-size: 32px; }
        .darlla-hero p { color: rgb(0, 0, 0); }
        .darlla-card h3 { font-size: 21.57px; line-height: 32px; font-weight: 400; }
        #discounts h2 { font-size: 23.14px; line-height: 35px; font-weight: 400; }
        .darlla-contact h2 { font-size: 24.71px; line-height: 37px; width: 100%; text-align: center; margin-top: 0; }
        .darlla-contact-copy { padding: 49px 0 40px; text-align: center; }
        .darlla-contact a.darlla-mail { display: inline; font-family: Jost, sans-serif; font-size: 16px; line-height: 24px; }
        .darlla-social-links { display: block; text-align: center; }
        .darlla-social-links a { display: inline-block; margin-right: 16px; vertical-align: top; }
        .darlla-slider { height: auto; }
        .darlla-slide { flex-basis: 100%; width: 100%; height: auto; margin-right: 0; flex-direction: column; }
        .darlla-photo { width: 271px; height: 500px; flex-basis: 500px; margin: 0 0 24px 31px; }
        .darlla-photo .portrait { width: 271px; height: 500px; }
        .darlla-copy { width: 295px; margin-left: 48px; }
        #discounts h5.darlla-slide-title { font-size: 20px; line-height: 30px; }
        .darlla-arrows { position: relative; left: auto; top: auto; width: 50px; height: 50px; margin: 20px 0 0 104px; gap: 0; }
        .darlla-arrows button { position: absolute; left: 0; top: 0; }
        .darlla-arrows .darlla-next { left: -2px; }
        .darlla-map { min-height: 280px; height: 320px; }
        .darlla-collage { width: 100%; padding-top: 12px; }
        .darlla-collage .darlla-gal-main { width: 100%; height: auto; aspect-ratio: 1; }
        .darlla-stack img { width: 100%; height: auto; aspect-ratio: 2 / 1; margin-top: 8px; }
        .darlla-collage img, .darlla-offer { margin-top: 12px; }
        .darlla-team-row { flex-wrap: wrap; }
        .darlla-ig { padding: 40px 16px 32px; }
        .darlla-ig h2 { font-size: 24px; margin-bottom: 20px; }
        .darlla-ig-grid { gap: 8px; }
    }
/* mw-menu-close */
.darlla-header.is-open .darlla-menu span { visibility: hidden; }
.darlla-header.is-open .darlla-menu::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #222;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">

    <div class="darlla" id="top">
        <header class="darlla-header">
            <div class="darlla-bar">
                <a class="darlla-logo" href="#top"><img src="{{ template_asset('img/clinic/logo.png') }}" alt="" width="95" height="61"></a>
                <button class="darlla-menu" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
                <nav aria-label="Primary">
                    <ul class="darlla-nav">
                        <li><a href="#procedures">Procedures</a></li>
                        <li><a href="#salon">Salon</a></li>
                        <li><a href="#team">Team</a></li>
                        <li><a href="#clients">Clients</a></li>
                        <li><a href="#contacts">Contacts</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <section class="darlla-hero">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h1>Cosmetic beauty Clinic "Darlla"</h1>
                        <p>Beauty is our mision and we will help you achieve the desired</p>
                        <a class="darlla-btn" href="#book">Book a Consultation</a>
                    </div>
                    <div class="col-lg-6">
                        <img src="{{ template_asset('img/clinic/hero.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </section>

        <section class="darlla-treat" id="procedures">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-1.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-2.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-3.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-4.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-5.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="darlla-card">
                            <img src="{{ template_asset('img/clinic/treat-6.jpg') }}" alt="">
                            <h3>Dermal Filler Treatments</h3>
                            <p>Dermal fillers are injectable treatments used to soften wrinkles, add volume, create contours, and restore lost facial structure.</p>
                        </article>
                    </div>
                </div>
                <div class="darlla-price">
                    <a class="darlla-btn darlla-btn-line" href="#salon">Price List</a>
                </div>
            </div>
        </section>

        <section class="darlla-band" id="salon">
            <div class="container">
                <img class="darlla-ornament" src="{{ template_asset('img/clinic/ornaments.png') }}" alt="" width="781" height="46">
                <p>For more than 10 years, we have contributed to the beauty of the world. Our clinic offers more than 40 different procedures from the best specialists. We are recently in our new clinic where we will meet you with a smile and will send you this way.</p>
            </div>
        </section>

        <section class="darlla-block" style="padding-top: 28px;">
            <div class="container">
                <div class="darlla-collage">
                    <img class="darlla-gal-main" src="{{ template_asset('img/content/25090209542868b6bed44f097tn-gallery1-2997356053.webp') }}" alt="" width="553" height="553">
                    <div class="darlla-stack">
                        <img src="{{ template_asset('img/content/25090209543268b6bed87eb15tn-gallery5-1666776931.webp') }}" alt="" width="553" height="272">
                        <img src="{{ template_asset('img/content/25090209543068b6bed68ad92tn-gallery3-1167643817.webp') }}" alt="" width="553" height="272">
                    </div>
                </div>
            </div>
        </section>

        <section class="darlla-block" id="discounts" style="padding-top: 10px;">
            <div class="container">
                <h2>Discounts and Presents</h2>
            </div>
            @php
                $darllaFeel = 'I had a very troubled skin, and when i went for a consultation i was asked to do some procedures with the clinicians. After just 5 visits, the results are fantastic, visible and i feel geat. Thanks!';
                $darllaBirth = 'Your birthday is the most important day in your life. We give you a discount voucher valid for a week before and a week after your birth date.';
                $darllaSlides = [
                    ['img' => '4.jpg', 'title' => '15 % Voucher', 'text' => $darllaBirth, 'clone' => true],
                    ['img' => 'tn-k4pdapa82x4-1600-3923111738.webp', 'title' => 'Adriana Lima', 'text' => $darllaFeel, 'clone' => false],
                    ['img' => '2.jpg', 'title' => 'Santa Doe', 'text' => $darllaFeel, 'clone' => false],
                    ['img' => '3.jpg', 'title' => '15 % Birthday Discount', 'text' => $darllaBirth, 'clone' => false],
                    ['img' => '4.jpg', 'title' => '15 % Voucher', 'text' => $darllaBirth, 'clone' => false],
                    ['img' => 'tn-k4pdapa82x4-1600-3923111738.webp', 'title' => 'Adriana Lima', 'text' => $darllaFeel, 'clone' => true],
                ];
            @endphp
            <div class="darlla-slider">
                <div class="darlla-track" id="darlla-track">
                    @foreach ($darllaSlides as $darllaSlide)
                        <article class="darlla-slide" @if($darllaSlide['clone']) aria-hidden="true" @endif>
                            <div class="darlla-photo">
                                <img class="portrait" src="{{ template_asset('img/testimonials/'.$darllaSlide['img']) }}" alt="">
                                <img class="quote" src="{{ template_asset('img/layouts/action/action-blog-quote.png') }}" alt="">
                            </div>
                            <div class="darlla-copy">
                                <p>{{ $darllaSlide['text'] }}</p>
                                <img class="stars" src="{{ template_asset('img/layouts/action/action-blog-stars.png') }}" alt="">
                                <h5 class="darlla-slide-title">{{ $darllaSlide['title'] }}</h5>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="darlla-arrows">
                    <button type="button" class="darlla-prev" aria-label="Previous"><i class="mdi mdi-chevron-left"></i></button>
                    <button type="button" class="darlla-next" aria-label="Next"><i class="mdi mdi-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <section class="darlla-block" id="team" style="padding-top: 10px;">
            <div class="container">
                <h2>Our beauty specialists</h2>
                <div class="darlla-team-row">
                    <img src="{{ template_asset('img/clinic/team-1.png') }}" alt="">
                    <img src="{{ template_asset('img/clinic/team-2.png') }}" alt="">
                    <img src="{{ template_asset('img/clinic/team-3.png') }}" alt="">
                </div>
                <ul class="darlla-list">
                    <li>choose the right skincare and makeup products that best suit your skin type</li>
                    <li>develop a regimen that can help you achieve your skin goals</li>
                    <li>identify signs of skin aging and how to treat them</li>
                    <li>understand the ingredients found in skincare and makeup products</li>
                    <li>provide advice on how to properly use skincare and makeup products</li>
                    <li>give tips on how to keep your skin healthy and looking its best</li>
                </ul>
            </div>
        </section>

        <section class="darlla-block" id="clients" style="background:#fafafa;">
            <div class="container">
                <h2>What the clients say</h2>
                <article class="darlla-quote">
                    <p>I had a very troubled skin, and when i went for a consultation i was asked to do some procedures with the clinicians. After just 5 visits, the results are fantastic, visible and i feel geat. Thanks!</p>
                    <p class="darlla-person">Adriana Lima</p>
                </article>
                <article class="darlla-quote">
                    <p>I had a very troubled skin, and when i went for a consultation i was asked to do some procedures with the clinicians. After just 5 visits, the results are fantastic, visible and i feel geat. Thanks!</p>
                    <p class="darlla-person">Santa Doe</p>
                </article>
            </div>
        </section>

        <section class="darlla-book" id="book">
            <img class="darlla-book-bg" src="{{ template_asset('img/clinic/nails.jpg') }}" alt="">
            <div class="darlla-book-card">
                <h2>Book a consultation</h2>
                <p>Leave your name and picture and we'll call you a few minutes to confirm</p>
                <form action="#contacts" method="get">
                    <label class="visually-hidden" for="darlla-name">Name</label>
                    <input id="darlla-name" name="name" type="text" placeholder="Your Name">
                    <label class="visually-hidden" for="darlla-phone">Phone</label>
                    <input id="darlla-phone" name="phone" type="text" placeholder="Your Phone">
                    <button class="darlla-btn" type="submit">Send</button>
                </form>
            </div>
        </section>

        <section class="darlla-ig" id="instagram">
            <h2>Our Instagram</h2>
            <div class="darlla-ig-grid">
                <img src="{{ template_asset('img/clinic/facial.jpg') }}" alt="">
                <img src="{{ template_asset('img/clinic/nails.jpg') }}" alt="">
                <img src="{{ template_asset('img/clinic/room-1.jpg') }}" alt="">
                <img src="{{ template_asset('img/clinic/room-2.jpg') }}" alt="">
                <img src="{{ template_asset('img/clinic/room-3.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/b2bxkspl5my-1600.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/0mof-fe0w0a-1600.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/xwm61tpmlyk-1600.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/cewgsmd8rvq-1600.jpg') }}" alt="">
            </div>
        </section>

        <section class="darlla-contact" id="contacts">
            <div class="darlla-contact-grid">
                <div class="darlla-contact-copy">
                    <h2>Contact us:</h2>
                    <p>+12 345 6789</p>
                    <a class="darlla-mail" href="mailto:{{ 'email@yourwebsite.com' }}">{{ 'email@yourwebsite.com' }}</a>
                    <p>www.yourwebsite.com</p>
                    <p>Address: Sofia, Bulgaria Tzar Asen 2, floor 2, office 3</p>
                    <p>We love to place promotions on our social networks.</p>
                    <p>To follow them and know about them follow us.</p>
                    <div class="darlla-social-links">
                        <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook mdi-40px"></i></a>
                        <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter mdi-40px"></i></a>
                        <a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin mdi-40px"></i></a>
                    </div>
                </div>
                <iframe class="darlla-map" title="Map" src="https://maps.google.com/maps?q=One+Infinite+Loop,+Cupertino,+CA+95014&amp;z=14&amp;output=embed"></iframe>
            </div>
        </section>

        <footer class="darlla-foot">
            <img src="{{ template_asset('img/clinic/logo.png') }}" alt="" width="200" height="128">
            <small>© All Rights Reserved.</small>
        </footer>
    </div>
    <script>
        document.querySelector('.darlla-menu').addEventListener('click', function () {
            var header = document.querySelector('.darlla-header');
            var open = header.classList.toggle('is-open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        (function () {
            var track = document.getElementById('darlla-track');
            if (!track || track.children.length < 3) return;
            var index = 1;
            function place(animate) {
                var slide = track.children[0];
                var pitch = slide.offsetWidth + Math.round(parseFloat(getComputedStyle(slide).marginRight) || 0);
                var narrow = window.matchMedia('(max-width: 1024px)').matches;
                var offset = narrow ? 0 : Math.round((document.documentElement.clientWidth - 921) / 2);
                track.style.transition = animate ? 'transform .35s ease' : 'none';
                track.style.transform = 'translateX(' + (offset - index * pitch) + 'px)';
            }
            document.querySelector('.darlla-prev').addEventListener('click', function () {
                if (index > 0) index -= 1;
                place(true);
            });
            document.querySelector('.darlla-next').addEventListener('click', function () {
                if (index < track.children.length - 1) index += 1;
                place(true);
            });
            track.addEventListener('transitionend', function (event) {
                if (event.propertyName !== 'transform') return;
                var last = track.children.length - 1;
                if (index === 0) index = last - 1;
                else if (index === last) index = 1;
                else return;
                place(false);
            });
            window.addEventListener('resize', function () { place(false); });
            place(false);
        })();
    </script>

<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.darlla-header');
    var btn = document.querySelector('.darlla-menu');
    var nav = document.querySelector('.darlla-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
