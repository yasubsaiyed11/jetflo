```blade
@extends('layouts.public')

@section('title', 'Gallery')

@section('content')

{{-- Page Header --}}
<div class="pagehead">
    <div class="wrap">
        <h1>Gallery</h1>
        <p>Our Products, Manufacturing Facilities & Industrial Solutions</p>
    </div>
</div>

{{-- Gallery Section --}}
<section class="sec">
    <div class="wrap">

        <div class="gallery-grid">

            {{-- Image 1 --}}
            <div class="gallery-item">
                <img
                    src="https://tse2.mm.bing.net/th/id/OIP.zoDJLM7mviKncg4K0S8QvQHaEK?r=0&pid=Api&h=220&P=0"
                    alt="Industrial engineering and manufacturing"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Manufacturing Facilities</h3>
                    <p>Industrial engineering and production</p>
                </div>
            </div>

            {{-- Image 2 --}}
            <div class="gallery-item">
                <img
                    src="https://tse2.mm.bing.net/th/id/OIP.Isig4Li_mYYxc1nkG29VmAHaE7?r=0&pid=Api&h=220&P=0"
                    alt="Industrial machinery"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Industrial Machinery</h3>
                    <p>Precision equipment and machinery</p>
                </div>
            </div>

            {{-- Image 3 --}}
            <div class="gallery-item">
                <img
                    src="https://tse2.mm.bing.net/th/id/OIP.2Fj7yycbUt73lpNyiUDFZAHaHa?r=0&pid=Api&h=220&P=0"
                    alt="Engineering workshop"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Engineering Workshop</h3>
                    <p>Modern industrial operations</p>
                </div>
            </div>

            {{-- Image 4 --}}
            <div class="gallery-item">
                <img
                    src="https://tse4.mm.bing.net/th/id/OIP.NJmn0P1kGIRC4_sfrYjsBgHaE8?r=0&pid=Api&h=220&P=0"
                    alt="Industrial equipment and tools"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Quality Equipment</h3>
                    <p>Reliable industrial components</p>
                </div>
            </div>

            {{-- Image 5 --}}
            <div class="gallery-item">
                <img
                    src="https://tse4.mm.bing.net/th/id/OIP.59Z7RyKC0j7DyET4XOJ4wgHaFj?r=0&pid=Api&h=220&P=0"
                    alt="Factory production equipment"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Factory Operations</h3>
                    <p>Efficient production processes</p>
                </div>
            </div>

            {{-- Image 6 --}}
            <div class="gallery-item">
                <img
                    src="https://tse3.mm.bing.net/th/id/OIP.GvSIDjqgW3gg7qDHYYEtVQHaEC?r=0&pid=Api&h=220&P=0"
                    alt="Industrial technical work"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Technical Excellence</h3>
                    <p>Professional engineering solutions</p>
                </div>
            </div>

            {{-- Image 7 --}}
            <div class="gallery-item">
                <img
                    src="https://tse1.mm.bing.net/th/id/OIP.bQbyzGrjOxc7VGP8mNf7pAHaE8?r=0&pid=Api&h=220&P=0"
                    alt="Industrial production and engineering"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Industrial Solutions</h3>
                    <p>Supporting diverse industries</p>
                </div>
            </div>

            {{-- Image 8 --}}
            <div class="gallery-item">
                <img
                    src="https://tse1.mm.bing.net/th/id/OIP.f6KpN26-J7A08BQiNLG2gQHaEK?r=0&pid=Api&h=220&P=0"
                    alt="Industrial manufacturing equipment"
                    loading="lazy">
                <div class="gallery-caption">
                    <h3>Our Infrastructure</h3>
                    <p>Committed to quality and reliability</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Gallery CSS --}}
<style>
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 24px;
    }

    .gallery-item {
        position: relative;
        overflow: hidden;
        aspect-ratio: 1 / 1;
        border-radius: 12px;
        background: #f1f5f9;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.10);
        transition: transform 0.3s ease,
                    box-shadow 0.3s ease;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
    }

    .gallery-item:hover img {
        transform: scale(1.08);
    }

    .gallery-caption {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 35px 16px 16px;
        color: #fff;
        background: linear-gradient(
            transparent,
            rgba(0, 0, 0, 0.85)
        );
    }

    .gallery-caption h3 {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 700;
        color: #fff;
    }

    .gallery-caption p {
        margin: 0;
        font-size: 13px;
        line-height: 1.5;
        color: #f1f5f9;
    }

    /* Tablet */
    @media (max-width: 992px) {
        .gallery-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
    }

    /* Mobile */
    @media (max-width: 480px) {
        .gallery-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .gallery-item {
            aspect-ratio: 4 / 3;
        }
    }
</style>

@endsection
```