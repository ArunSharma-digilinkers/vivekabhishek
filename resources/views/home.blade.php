<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vivek | Abhishek — Atelier</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Marcellus&family=Work+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>

{{-- =====================================================================
     HEADER
     ===================================================================== --}}
<header class="site-header">
    <div class="site-header__inner">
        <a href="/" class="site-logo">
            Vivek<span class="site-logo__sep">|</span>Abhishek
        </a>

        <nav class="site-nav" aria-label="Primary navigation">
            <a href="#t-about"   class="nav-link">About</a>
            <a href="#t-work"    class="nav-link">Work</a>
            <a href="#t-events"  class="nav-link">Events</a>
            <a href="#t-contact" class="nav-link">Contact</a>
        </nav>

        <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

{{-- =====================================================================
     HERO
     ===================================================================== --}}
<section class="hero">
    <div class="hero__inner">

        <p class="hero__eyebrow">Music Producers · Composers · Songwriters</p>

        <h1 class="hero__title">
            Vivek<span class="hero__title__sep">|</span>Abhishek
        </h1>

        <div class="hero__frame">
            <div class="hero__image-wrap">
                <div class="hero__image" role="img" aria-label="Vivek and Abhishek in the studio" style="background-image: url('{{ asset('images/hero.png') }}')"></div>
                <div class="hero__overlay"></div>
            </div>
        </div>

        <p class="hero__tagline">
            A composer-producer duo scoring Indian cinema and crafting songs that travel — feature films, brand films, and original records.
        </p>

        <div class="hero__cta">
            <a href="#t-release" class="btn btn--primary">Latest release</a>
            <a href="#t-contact" class="btn btn--outline">Work with us</a>
        </div>

    </div>
</section>

{{-- =====================================================================
     ABOUT
     ===================================================================== --}}
<section class="about" id="t-about">
    <div class="about__inner">

        <span class="about__eyebrow">The Artists</span>

        <p class="about__pull-quote js-fade">
            Music producers, additional composers, programmers and arrangers — building records that sit between <em>cinema</em> and <em>song</em>.
        </p>

        <p class="about__body js-fade">
            With production and additional-composition credits across major Hindi films and original albums of their own, the duo work from studios in Delhi and Mumbai.
        </p>

        <div class="about__stats js-fade-children">
            <div class="stat">
                <span class="stat__number">8+</span>
                <span class="stat__label">Feature films</span>
            </div>
            <div class="stat">
                <span class="stat__number">2</span>
                <span class="stat__label">Studios</span>
            </div>
            <div class="stat">
                <span class="stat__number">15+</span>
                <span class="stat__label">Years</span>
            </div>
        </div>

    </div>
</section>

{{-- =====================================================================
     NEW RELEASE
     ===================================================================== --}}
<section class="release" id="t-release">
    <div class="release__inner">

        <span class="release__eyebrow">New Release</span>

        <div class="release__grid js-fade">

            {{-- Album cover placeholder --}}
            <div class="album-cover">
                <span class="album-cover__label">[ cover art — 1:1 ]</span>
                <span class="album-cover__play">▶</span>
            </div>

            {{-- Release info --}}
            <div class="release-info">
                <span class="release-info__meta">Original Score · 2026</span>

                <h2 class="release-info__title">Adbhut</h2>

                <p class="release-info__desc">
                    Our newest feature score — atmospheric, refined and cinematic. Stream the first single as the full record releases.
                </p>

                <div class="btn-group">
                    <a href="https://www.youtube.com/user/VivEKhsihbA" class="btn btn--primary btn--sm" target="_blank" rel="noopener">
                        ▶&nbsp; Listen
                    </a>
                    <a href="https://www.youtube.com/user/VivEKhsihbA" class="btn btn--outline btn--sm" target="_blank" rel="noopener">
                        Save
                    </a>
                </div>

                <div class="release-info__also">
                    <div class="pill-group">
                        <span class="pill-group__label">Also out now</span>
                        <a href="https://www.youtube.com/user/VivEKhsihbA" class="pill" target="_blank" rel="noopener">Fairytales</a>
                        <a href="https://www.youtube.com/user/VivEKhsihbA" class="pill" target="_blank" rel="noopener">Moksh to Maya</a>
                        <a href="https://www.youtube.com/user/VivEKhsihbA" class="pill" target="_blank" rel="noopener">Khuli Khidki</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- =====================================================================
     FILMOGRAPHY
     ===================================================================== --}}
<section class="filmography" id="t-work">
    <div class="filmography__inner">

        <div class="filmography__header section-header">
            <span class="section-header__eyebrow">Selected Work</span>
            <h2 class="section-header__heading">Filmography</h2>
        </div>

        <div class="film-list js-fade-children">

            <div class="film-row film-row--upcoming">
                <span class="film-row__year">2026</span>
                <span class="film-row__title">
                    Adbhut
                    <span class="badge">Upcoming</span>
                </span>
                <span class="film-row__role">Original Score</span>
                <span class="film-row__type">Feature</span>
            </div>

            <div class="film-row">
                <span class="film-row__year">2023</span>
                <span class="film-row__title">Shehzada</span>
                <span class="film-row__role">Music Production · Dir. David Dhawan</span>
                <span class="film-row__type">Feature</span>
            </div>

            <div class="film-row">
                <span class="film-row__year">2022</span>
                <span class="film-row__title">Cuttputlli</span>
                <span class="film-row__role">Music Production · Akshay Kumar</span>
                <span class="film-row__type">Feature</span>
            </div>

            <div class="film-row">
                <span class="film-row__year">2021</span>
                <span class="film-row__title">Tandav</span>
                <span class="film-row__role">Score · Programming</span>
                <span class="film-row__type">Series</span>
            </div>

            <div class="film-row">
                <span class="film-row__year">2020</span>
                <span class="film-row__title">Baaghi 3</span>
                <span class="film-row__role">Music Production · Tiger Shroff</span>
                <span class="film-row__type">Feature</span>
            </div>

            <div class="film-row">
                <span class="film-row__year">2019</span>
                <span class="film-row__title">Amma Meri</span>
                <span class="film-row__role">Original Songs · Arrangement</span>
                <span class="film-row__type">Feature</span>
            </div>

        </div>

        <div class="filmography__brands js-fade">
            <div class="pill-group">
                <span class="pill-group__label">Brand &amp; collaboration work</span>
                <span class="pill">Colgate Sensitive</span>
                <span class="pill">Adani Group</span>
                <span class="pill">Legadore</span>
                <span class="pill">Ashish Chanchlani</span>
            </div>
        </div>

    </div>
</section>

{{-- =====================================================================
     EVENTS
     ===================================================================== --}}
<section class="events" id="t-events">
    <div class="events__inner">

        <div class="events__header section-header">
            <span class="section-header__eyebrow">Upcoming</span>
            <h2 class="section-header__heading">Live &amp; in session</h2>
        </div>

        <div class="events__list js-fade-children">

            <div class="event-row">
                <div class="event-date">
                    <span class="event-date__day">12</span>
                    <span class="event-date__month">JUL 2026</span>
                </div>
                <div class="event-info">
                    <p class="event-info__title">Live Studio Session</p>
                    <p class="event-info__venue">VA Music Studio · Mumbai</p>
                </div>
                <a href="#t-contact" class="btn btn--outline btn--sm">RSVP</a>
            </div>

            <div class="event-row">
                <div class="event-date">
                    <span class="event-date__day">04</span>
                    <span class="event-date__month">AUG 2026</span>
                </div>
                <div class="event-info">
                    <p class="event-info__title">Adbhut — Listening Launch</p>
                    <p class="event-info__venue">Delhi · Invite only</p>
                </div>
                <a href="#t-contact" class="btn btn--outline btn--sm">RSVP</a>
            </div>

            <div class="event-row">
                <div class="event-date">
                    <span class="event-date__day">TBA</span>
                    <span class="event-date__month">2026</span>
                </div>
                <div class="event-info">
                    <p class="event-info__title">Songwriters' Night</p>
                    <p class="event-info__venue">Date &amp; venue to be announced</p>
                </div>
                <span class="event-row__soon">Soon</span>
            </div>

        </div>
    </div>
</section>

{{-- =====================================================================
     VIDEO GALLERY
     ===================================================================== --}}
<section class="video-gallery">
    <div class="video-gallery__inner">

        <div class="video-gallery__header section-header js-fade">
            <span class="section-header__eyebrow">Watch</span>
            <h2 class="section-header__heading">Video gallery</h2>
        </div>

        <div class="video-gallery__grid js-fade-children">

            {{-- Featured tile --}}
            <a href="https://www.youtube.com/user/VivEKhsihbA" class="video-tile video-tile--featured" target="_blank" rel="noopener" aria-label="Watch Moksh to Maya">
                <div class="video-tile__inner">
                    <div class="video-tile__overlay"></div>
                    <span class="video-tile__play">▶</span>
                    <span class="video-tile__label">Featured · Moksh to Maya</span>
                </div>
            </a>

            <a href="https://www.youtube.com/user/VivEKhsihbA" class="video-tile" target="_blank" rel="noopener" aria-label="Watch Khuli Khidki">
                <div class="video-tile__inner">
                    <span class="video-tile__label video-tile__label--mono">Khuli Khidki</span>
                </div>
            </a>

            <a href="https://www.youtube.com/user/VivEKhsihbA" class="video-tile" target="_blank" rel="noopener" aria-label="Watch Fairytales">
                <div class="video-tile__inner">
                    <span class="video-tile__label video-tile__label--mono">Fairytales</span>
                </div>
            </a>

            <a href="https://www.youtube.com/user/VivEKhsihbA" class="video-tile" target="_blank" rel="noopener" aria-label="Watch Live Session">
                <div class="video-tile__inner">
                    <span class="video-tile__label video-tile__label--mono">Live Session</span>
                </div>
            </a>

            <a href="https://www.youtube.com/user/VivEKhsihbA" class="video-tile" target="_blank" rel="noopener" aria-label="Watch Colgate Sensitive Ad">
                <div class="video-tile__inner">
                    <span class="video-tile__label video-tile__label--mono">Colgate Sensitive · Ad</span>
                </div>
            </a>

        </div>
    </div>
</section>

{{-- =====================================================================
     PHOTO GALLERY
     ===================================================================== --}}
<section class="photo-gallery">
    <div class="photo-gallery__inner">

        <div class="photo-gallery__header section-header js-fade">
            <span class="section-header__eyebrow">Behind the music</span>
            <h2 class="section-header__heading">From the studio &amp; sets</h2>
        </div>

        <div class="photo-gallery__grid js-fade-children">

            <div class="photo-tile photo-tile--tall">
                <div class="photo-tile__inner photo-tile__inner--portrait"></div>
                <span class="photo-tile__caption">With David Dhawan — Shehzada</span>
            </div>

            <div class="photo-tile">
                <div class="photo-tile__inner photo-tile__inner--landscape"></div>
                <span class="photo-tile__caption">Ranveer Singh — 83</span>
            </div>

            <div class="photo-tile">
                <div class="photo-tile__inner photo-tile__inner--landscape"></div>
                <span class="photo-tile__caption">Akshay Kumar — Cuttputlli</span>
            </div>

            <div class="photo-tile photo-tile--tall">
                <div class="photo-tile__inner photo-tile__inner--portrait"></div>
                <span class="photo-tile__caption">Live recording — Theog singers</span>
            </div>

            <div class="photo-tile">
                <div class="photo-tile__inner photo-tile__inner--landscape"></div>
                <span class="photo-tile__caption">Tiger Shroff — Baaghi 3</span>
            </div>

            <div class="photo-tile">
                <div class="photo-tile__inner photo-tile__inner--landscape"></div>
                <span class="photo-tile__caption">Amma Meri film team</span>
            </div>

        </div>
    </div>
</section>

{{-- =====================================================================
     CONTACT
     ===================================================================== --}}
<section class="contact" id="t-contact">
    <div class="contact__inner">

        <span class="contact__eyebrow">Contact</span>

        <h2 class="contact__heading js-fade">
            Let's make <em>something</em>.
        </h2>

        <p class="contact__tagline js-fade">
            For film, brand and original-music enquiries, reach the studio directly.
        </p>

        <a href="mailto:vivek.abhishek.music@gmail.com" class="contact__email js-fade">
            vivek.abhishek.music@gmail.com
        </a>

        <div class="studios js-fade-children">

            <div class="studio-card">
                <span class="studio-card__label">Delhi Studio</span>
                <p class="studio-card__address">
                    E-41, 2nd Floor, Satyawati Colony,<br>
                    Ashok Vihar-III, Delhi-110052
                </p>
                <span class="studio-card__phone">+91 99909 65265 · 011-42273811</span>
            </div>

            <div class="studio-card">
                <span class="studio-card__label">Mumbai Studio</span>
                <p class="studio-card__address">
                    D-5 Kanya, Nofra, Colaba,<br>
                    Mumbai-400005
                </p>
                <span class="studio-card__phone">+91 96196 76011 · +91 83682 50692</span>
            </div>

        </div>

        <div class="social-icons js-fade">
            <a href="https://www.instagram.com/vivek.abhishek.music/" class="social-icon" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
            <a href="https://www.youtube.com/user/VivEKhsihbA" class="social-icon" target="_blank" rel="noopener" aria-label="YouTube">YT</a>
            <a href="https://www.facebook.com/VivekEKhsihbA/" class="social-icon" target="_blank" rel="noopener" aria-label="Facebook">FB</a>
        </div>

    </div>

    <footer class="site-footer">
        <div class="site-footer__inner">
            <span class="site-footer__copy">© 2026 Vivek Abhishek Music Studio</span>
            <span class="site-footer__atelier">Atelier</span>
        </div>
    </footer>

</section>

</body>
</html>
