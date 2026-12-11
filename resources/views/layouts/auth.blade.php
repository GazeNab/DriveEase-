<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Sign in') | DriveEase</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui-polish.css') }}">
    <link rel="stylesheet" href="{{ asset('css/figma.css') }}">
    <style>
      .hero { position: relative; height: 100%; min-height: 100vh; box-sizing: border-box; padding: 48px 56px; display: flex; flex-direction: column; background: #0b1120; color: #e2e8f0; overflow: hidden; }
      .hero-logo { font-size: 22px; font-weight: 700; color: #fff; letter-spacing: -0.01em; }
      .hero-sub { margin-top: 4px; font-size: 10px; letter-spacing: 0.14em; color: #60a5fa; }
      .hero-stage { position: relative; flex: 1; min-height: 360px; margin: 40px 0 32px; }
      .hero-slide { position: absolute; inset: 0; margin: 0; opacity: 0; transform: translateY(10px); transition: opacity 0.9s ease, transform 0.9s ease; }
      .hero-slide.is-active { opacity: 1; transform: none; }
      .hero-text { display: flex; flex-direction: column; justify-content: center; }
      .hero-text h1 { margin: 0; max-width: 520px; font-size: 42px; line-height: 1.12; font-weight: 700; color: #fff; }
      .hero-text p { margin: 18px 0 0; max-width: 440px; font-size: 16px; line-height: 1.6; color: #94a3b8; }
      .hero-slide img { display: block; width: 100%; height: 100%; object-fit: cover; border-radius: 16px; border: 1px solid #1e293b; }
      .hero-slide figcaption { position: absolute; left: 16px; bottom: 16px; display: flex; flex-direction: column; gap: 2px; padding: 10px 14px; border-radius: 10px; background: rgba(11, 17, 32, 0.85); color: #fff; font-size: 14px; }
      .hero-slide figcaption span { font-size: 12px; color: #94a3b8; }
      .hero-checks { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; font-size: 14px; color: #cbd5e1; }
      .hero-checks li::before { content: "\2713"; color: #60a5fa; margin-right: 10px; }
      .hero-dots { display: flex; gap: 8px; margin-top: 28px; }
      .hero-dot { width: 24px; height: 3px; border-radius: 2px; background: #334155; transition: background 0.4s; }
      .hero-dot.is-active { background: #3b82f6; }
      @media (max-width: 900px) {
        .hero { padding: 32px 24px; }
        .hero-text h1 { font-size: 30px; }
      }
    </style>
  </head>
  <body>
    @php
        $slides = [
            ['type' => 'text', 'duration' => 6000],
            ['type' => 'car', 'file' => 'car1.jpg', 'name' => 'Mitsubishi Montero Sport GLS', 'meta' => 'SUV', 'duration' => 4000],
            ['type' => 'car', 'file' => 'car2.jpg', 'name' => 'Toyota Innova 2.8 E', 'meta' => 'MPV', 'duration' => 4000],
            ['type' => 'car', 'file' => 'car3.jpg', 'name' => 'Toyota Vios 1.3 XLE', 'meta' => 'Sedan', 'duration' => 4000],
            ['type' => 'car', 'file' => 'car4.jpg', 'name' => 'Toyota Hiace', 'meta' => 'Van', 'duration' => 4000],
        ];
    @endphp

    <div class="auth">
      <section class="auth-brand">
        <div class="hero" id="hero">
          <div>
            <div class="hero-logo">DriveEase</div>
            <div class="hero-sub">VEHICLE RENTAL MANAGEMENT</div>
          </div>

          <div class="hero-stage">
            @foreach ($slides as $index => $slide)
              @if ($slide['type'] === 'text')
                <section class="hero-slide hero-text {{ $index === 0 ? 'is-active' : '' }}" data-duration="{{ $slide['duration'] }}">
                  <h1>Rent smarter. Manage everything in one place.</h1>
                  <p>Vehicles, reservations, rentals and payments — all in one simple dashboard.</p>
                </section>
              @else
                <figure class="hero-slide" data-duration="{{ $slide['duration'] }}">
                  <img src="{{ asset('images/login/' . $slide['file']) }}" alt="{{ $slide['name'] }}">
                  <figcaption>
                    <b>{{ $slide['name'] }}</b>
                    <span>{{ $slide['meta'] }}</span>
                  </figcaption>
                </figure>
              @endif
            @endforeach
          </div>

          <ul class="hero-checks">
            <li>Real-time vehicle availability</li>
            <li>Reservations and rental tracking</li>
            <li>Payments and revenue reports</li>
          </ul>

          <div class="hero-dots">
            @foreach ($slides as $index => $slide)
              <span class="hero-dot {{ $index === 0 ? 'is-active' : '' }}"></span>
            @endforeach
          </div>
        </div>
      </section>

      <section class="auth-panel">
        <div class="auth-card">
          @yield('content')
        </div>
      </section>
    </div>

    <script>
      (function () {
        var root = document.getElementById('hero');
        if (!root) return;
        var slides = root.querySelectorAll('.hero-slide');
        var dots = root.querySelectorAll('.hero-dot');
        var current = 0;

        function show(index) {
          slides[current].classList.remove('is-active');
          dots[current].classList.remove('is-active');
          current = index;
          slides[current].classList.add('is-active');
          dots[current].classList.add('is-active');
        }

        function tick() {
          show((current + 1) % slides.length);
          setTimeout(tick, Number(slides[current].dataset.duration) || 4000);
        }

        setTimeout(tick, Number(slides[0].dataset.duration) || 6000);
      })();
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
  </body>
</html>