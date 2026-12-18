@extends('templates.base::layouts.master')

@section('head')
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
        min-height: 81px;
    }
    .darlla-logo img {
        width: 95px;
        height: 61px;
        display: block;
    }
    .darlla-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 22px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .darlla-nav a { color: rgb(0, 0, 0); font-size: 16px; font-weight: 400; }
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
    .darlla-hero { padding: 64px 0 36px; }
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
        margin-bottom: 22px;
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
    .darlla-card h3 { font-size: 16px; margin: 12px 0 6px; }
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
    .darlla-collage {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 12px;
        padding: 28px 0 10px;
    }
    .darlla-collage img { width: 100%; height: 220px; object-fit: cover; display: block; }
    .darlla-stack { display: grid; gap: 12px; }
    .darlla-block { padding: 72px 0; }
    .darlla-block h2 { text-align: center; font-size: 32px; margin-bottom: 8px; }
    .darlla-lead { text-align: center; color: #8a8a8a; margin-bottom: 28px; }
    .darlla-offer {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 22px;
        align-items: center;
        background: #fff;
        border: 1px solid #f0f0f0;
        padding: 16px;
        margin-bottom: 16px;
    }
    .darlla-offer img { width: 100%; height: 140px; object-fit: cover; display: block; }
    .darlla-offer h3 { font-size: 20px; margin-bottom: 8px; }
    .darlla-offer p, .darlla-quote p, .darlla-list { color: #777; line-height: 1.6; }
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
    .darlla-contact { padding: 64px 0 36px; }
    .darlla-contact h2 { font-size: 28px; margin-bottom: 12px; }
    .darlla-contact p, .darlla-contact a { color: #555; display: block; margin-bottom: 6px; }
    .darlla-social { padding-bottom: 48px; }
    .darlla-social p { color: #666; }
    .darlla-social-links { display: flex; gap: 10px; margin-top: 12px; }
    .darlla-social-links a {
        width: 36px;
        height: 36px;
        border-radius: 999px;
        background: #ee5a86;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }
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
    @media (max-width: 1024px) {
        .darlla-bar { min-height: 89px; }
        .darlla-menu { display: inline-flex; }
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
        .darlla-offer, .darlla-collage { display: block; }
        .darlla-hero h1 { font-size: 32px; }
        .darlla-collage img, .darlla-offer { margin-top: 12px; }
        .darlla-team-row { flex-wrap: wrap; }
    }
</style>
@endsection

@section('content')

    <div class="darlla" id="top">
        <header class="darlla-header">
            <div class="container darlla-bar">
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
                <p>For more than 10 years, we have contributed to the beauty of the world. Our clinic offers more than 40 different procedures from the best specialists. We are recently in our new clinic where we will meet you with a smile and will send you this way.</p>
            </div>
        </section>

        <section class="darlla-block" style="padding-top: 28px;">
            <div class="container">
                <div class="darlla-collage">
                    <img src="{{ template_asset('img/clinic/room-1.jpg') }}" alt="">
                    <div class="darlla-stack">
                        <img src="{{ template_asset('img/clinic/room-2.jpg') }}" alt="">
                        <img src="{{ template_asset('img/clinic/room-3.jpg') }}" alt="">
                    </div>
                </div>
                <img src="{{ template_asset('img/clinic/room-4.jpg') }}" alt="" style="width:100%; height:240px; object-fit:cover; margin-top:12px;">
            </div>
        </section>

        <section class="darlla-block" id="discounts" style="padding-top: 10px;">
            <div class="container">
                <h2>Discounts and Presents</h2>
                <p class="darlla-lead">We are always ready to surprise you with discounts and gifts.</p>
                <article class="darlla-offer">
                    <img src="{{ template_asset('img/clinic/facial.jpg') }}" alt="">
                    <div>
                        <h3>15 % Birthday Discount</h3>
                        <p>Your birthday is the most important day in your life. We give you a discount voucher valid for a week before and a week after your birth date.</p>
                        <p class="darlla-person">Adriana Lima</p>
                        <p>I had a very troubled skin, and when i went for a consultation i was asked to do some procedures with the clinicians. After just 5 visits, the results are fantastic, visible and i feel geat. Thanks!</p>
                    </div>
                </article>
                <article class="darlla-offer">
                    <img src="{{ template_asset('img/clinic/facial.jpg') }}" alt="">
                    <div>
                        <h3>15 % Voucher</h3>
                        <p>Your birthday is the most important day in your life. We give you a discount voucher valid for a week before and a week after your birth date.</p>
                        <p class="darlla-person">Santa Doe</p>
                        <p>I had a very troubled skin, and when i went for a consultation i was asked to do some procedures with the clinicians. After just 5 visits, the results are fantastic, visible and i feel geat. Thanks!</p>
                    </div>
                </article>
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

        <section class="darlla-contact" id="contacts">
            <div class="container">
                <h2>Contact us:</h2>
                <p>+12 345 6789</p>
                <a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a>
                <a href="#top">www.yourwebsite.com</a>
                <p>Address: Sofia, Bulgaria Tzar Asen 2, floor 2, office 3</p>
            </div>
        </section>

        <section class="darlla-social">
            <div class="container">
                <p>We love to place promotions on our social networks. To follow them and know about them follow us.</p>
                <div class="darlla-social-links">
                    <a href="https://facebook.com/" aria-label="Facebook">f</a>
                    <a href="https://instagram.com/" aria-label="Instagram">i</a>
                    <a href="https://twitter.com/" aria-label="Twitter">t</a>
                </div>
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
    </script>

@endsection
