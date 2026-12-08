
@extends('layouts.app')

@section('content')

<style>
    .hero {
        background: #82c8df;
        width: 100%;
        min-height: calc(100vh - 70px);
        box-sizing: border-box;
        padding: 40px 60px 110px;
        position: relative;
        overflow: hidden;
        color: #07577d;
    }

    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 40px;
        position: relative;
        z-index: 2;
    }

    .hero-left {
        width: 60%;
    }

    .hero-accent-line {
        width: 55px;
        height: 4px;
        background-color: #0369a1;
        border-radius: 2px;
        margin-bottom: 10px;
    }

    .hero-left h2 {
        color: #071c2c;
        font-size: 26px;
        font-weight: 700;
        margin: 0 0 2px;
    }

    .hero-left h1 {
        color: #071c2c;
        font-size: 46px;
        font-weight: 800;
        margin: 0 0 12px;
        line-height: 1.1;
    }

    .hero-badge {
        display: inline-block;
        background-color: #539cb7;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 20px;
        border-radius: 999px;
        margin-bottom: 18px;
    }

    .hero-desc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 24px;
    }

    .hero-left p {
        color: #065a82;
        font-weight: 700;
        font-size: 16px;
        line-height: 1.45;
        max-width: 440px;
        margin: 0;
    }

    .hero-illustration {
        display: flex;
        align-items: flex-end;
        color: #071c2c;
        flex-shrink: 0;
        padding-right: 15px;
    }

    .hero-illustration .icon-book {
        font-size: 48px;
        margin-right: -10px;
        margin-bottom: -10px;
    }

    .hero-illustration .icon-laptop {
        font-size: 62px;
    }

    .hero-image-wrapper {
        position: relative;
        z-index: 2;
    }

    .hero-left img {
        width: 320px;
        height: 250px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .hero-right {
        width: 36%;
        background: #ffffff;
        padding: 30px 28px 36px;
        margin-top: 25px;
        height: fit-content;
        box-shadow: 0 8px 20px rgba(32, 96, 120, 0.25);
        position: relative;
        z-index: 4;
    }

    .hero-right h3 {
        font-size: 19px;
        font-weight: 700;
        color: #08709a;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .hero-right h3 i {
        font-size: 28px;
    }

    .facility {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 18px;
        margin-bottom: 18px;
        background-color: #ffffff;
        border: 1px solid #d9ecf3;
        border-bottom: 2.5px solid #4fa3c7;
        border-radius: 4px;
        color: #08709a;
        font-weight: 700;
        font-size: 15px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.04);
        transition: transform 0.15s ease;
    }

    .facility:last-child {
        margin-bottom: 0;
    }

    .facility:hover {
        transform: translateY(-2px);
    }

    .facility i {
        font-size: 24px;
        color: #08709a;
        flex-shrink: 0;
    }

    /* Tombol Logout */
    .logout-form {
        position: absolute;
        top: 20px;
        right: 60px;
        z-index: 10;
    }

    .btn-logout {
        background: #168bad;
        color: white;
        padding: 10px 18px;
        border: 0;
        border-radius: 20px;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background: #07577d;
    }

    .wave-container {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        line-height: 0;
        z-index: 3;
        pointer-events: none;
    }

    .wave-container svg {
        display: block;
        width: 100%;
        height: 120px;
    }

    @media (max-width: 991.98px) {
        .hero {
            padding: 75px 24px 100px;
        }

        .logout-form {
            top: 15px;
            right: 24px;
        }

        .hero-content {
            flex-direction: column;
        }

        .hero-left,
        .hero-right {
            width: 100%;
        }

        .hero-left h1 {
            font-size: 34px;
        }

        .hero-desc-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-left img {
            width: 100%;
            height: 230px;
        }
    }
</style>

<div class="hero">

    <form action="{{ route('logout') }}"
          method="POST"
          class="logout-form">

        @csrf

        <button type="submit" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </button>

    </form>

    <div class="hero-content">

        <div class="hero-left">

            <div class="hero-accent-line"></div>

            <h2>Selamat Datang Di</h2>

            <h1>Jurusan PPLG</h1>

            <div class="hero-badge">
                Pengembangan Perangkat Lunak dan Gim
            </div>

            <div class="hero-desc-row">

                <p>
                    PPLG merupakan jurusan yang mempelajari
                    pemrograman, pembuatan aplikasi,
                    pengembangan gim, dan teknologi.
                </p>

                <div class="hero-illustration" aria-hidden="true">
                    <i class="bi bi-book icon-book"></i>
                    <i class="bi bi-laptop icon-laptop"></i>
                </div>

            </div>

            <div class="hero-image-wrapper">

                <img src="{{ asset('images/lab.jpeg') }}"
                     alt="Laboratorium PPLG">

            </div>

        </div>

        <div class="hero-right">

            <h3>
                <i class="bi bi-hourglass-split"></i>
                <span>Fasilitas Laboratorium</span>
            </h3>

            <div class="facility">
                <i class="bi bi-pc-display"></i>
                <span>Komputer</span>
            </div>

            <div class="facility">
                <i class="bi bi-wifi"></i>
                <span>Akses Internet</span>
            </div>

            <div class="facility">
                <i class="bi bi-book"></i>
                <span>Perangkat Pembelajaran</span>
            </div>

        </div>

    </div>

    <div class="wave-container">

        <svg viewBox="0 0 1440 150"
             preserveAspectRatio="none">

            <path
                fill="#3697bc"
                d="M0,45 C260,-15 540,120 820,90 C1080,60 1280,15 1440,55 L1440,150 L0,150 Z">
            </path>

        </svg>

    </div>

</div>

@endsection
