@extends('layouts.app')

@section('title', 'Gulrenbu — Beranda')

@section('content')

<header class="navbar">
    <div class="container nav-container">

        <a href="#home" class="brand">
            GULRENBU<span>.</span>
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            ☰
        </button>

        <nav class="nav-menu" id="navMenu">
            <a href="#home" class="active">Home</a>
            <a href="#about">About Us</a>
            <a href="#product">Products</a>
            <a href="#contact">Contact</a>
        </nav>

        <a href="#product" class="nav-button">
            Explore Product
        </a>

    </div>
</header>

<main>

    <section class="hero" id="home">
        <div class="container hero-container">

            <div class="hero-content">

                <span class="eyebrow">
                    WELCOME TO GULRENBU
                </span>

                <h1>
                    Discover the
                    <span>Gulrenbu</span>
                    Experience.
                </h1>

                <p>
                    Kenali Gulrenbu lebih dekat.
                    Temukan informasi produk, keunggulan,
                    manfaat, dan cara mendapatkannya.
                </p>

                <div class="hero-actions">
                    <a href="#product" class="primary-button">
                        Explore Now
                        <span>→</span>
                    </a>

                    <a href="#about" class="secondary-button">
                        Learn More
                    </a>
                </div>

            </div>

            <div class="hero-visual">
                <div class="visual-circle"></div>

                <div class="visual-card">
                    <span class="visual-label">INTRODUCING</span>
                    <h2>GULRENBU</h2>
                    <p>A closer look at our product.</p>
                    <div class="visual-decoration">G.</div>
                </div>

                <span class="visual-caption">
                    SIMPLE. NATURAL. MEANINGFUL.
                </span>
            </div>

        </div>
    </section>

</main>

@endsection
