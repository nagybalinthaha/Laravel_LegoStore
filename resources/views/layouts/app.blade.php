<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff9e9">
    @vite('resources/css/style.css')
    <title>Brick &amp; Build — Welcome</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #20243a;
            background: #fff9e9;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        a {
            color: inherit;
        }

        .page {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 88px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.15rem;
            font-weight: 850;
            letter-spacing: -0.04em;
            text-decoration: none;
        }

        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 3px solid #20243a;
            border-radius: 12px;
            background: #ffcf38;
            box-shadow: 3px 3px 0 #20243a;
            font-size: 1.2rem;
        }

        .nav-link {
            padding: 11px 18px;
            border: 2px solid #20243a;
            border-radius: 999px;
            background: #fff;
            font-size: 0.95rem;
            font-weight: 750;
            text-decoration: none;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .nav-link:hover,
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 4px 5px 0 #20243a;
        }

        .hero {
            display: grid;
            min-height: 560px;
            grid-template-columns: 1.05fr 0.95fr;
            align-items: center;
            gap: 44px;
            padding: 52px 0 76px;
        }

        .eyebrow {
            display: inline-block;
            margin: 0 0 18px;
            padding: 8px 13px;
            border: 2px solid #20243a;
            border-radius: 999px;
            background: #b8e4ff;
            font-size: 0.76rem;
            font-weight: 850;
            letter-spacing: 0.09em;
            text-transform: uppercase;
        }

        h1 {
            max-width: 570px;
            margin: 0;
            font-size: clamp(3rem, 6vw, 5.3rem);
            line-height: 0.98;
            letter-spacing: -0.075em;
        }

        h1 span {
            color: #ef4b3f;
        }

        .intro {
            max-width: 460px;
            margin: 24px 0 30px;
            color: #55596a;
            font-size: 1.08rem;
            line-height: 1.7;
        }

        .button {
            display: inline-flex;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            padding: 0 22px;
            border: 2px solid #20243a;
            border-radius: 14px;
            background: #ef4b3f;
            box-shadow: 3px 3px 0 #20243a;
            color: #fff;
            font-weight: 800;
            text-decoration: none;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .brick-scene {
            position: relative;
            display: grid;
            min-height: 380px;
            place-items: center;
            overflow: hidden;
            border: 2px solid #20243a;
            border-radius: 34px;
            background-color: #b8e4ff;
            background-image: radial-gradient(#ffffff99 2px, transparent 2px);
            background-position: 0 0;
            background-size: 24px 24px;
            box-shadow: 8px 8px 0 #20243a;
        }

        .brick-pile {
            position: relative;
            width: 290px;
            height: 245px;
            transform: rotate(-8deg);
        }

        .brick {
            position: absolute;
            display: flex;
            height: 74px;
            align-items: flex-start;
            justify-content: space-evenly;
            padding: 0 12px;
            border: 3px solid #20243a;
            border-radius: 14px;
            box-shadow: 0 8px 0 #20243a;
        }

        .brick::before {
            position: absolute;
            top: -17px;
            right: 12px;
            left: 12px;
            height: 23px;
            background: radial-gradient(ellipse at center, currentColor 0 8px, #20243a 8.5px 10px, transparent 10.5px) space;
            background-size: 42px 23px;
            content: "";
        }

        .brick-red {
            z-index: 3;
            top: 24px;
            left: 22px;
            width: 205px;
            background: #ef4b3f;
            color: #ff766b;
        }

        .brick-yellow {
            z-index: 2;
            top: 105px;
            left: 82px;
            width: 190px;
            background: #ffcf38;
            color: #ffe27c;
        }

        .brick-blue {
            z-index: 1;
            top: 165px;
            left: 7px;
            width: 180px;
            background: #3978e8;
            color: #78a5ff;
        }

        .sparkle {
            position: absolute;
            color: #20243a;
            font-size: 2rem;
            font-weight: 900;
        }

        .sparkle-one {
            top: 54px;
            right: 48px;
            color: #ef4b3f;
        }

        .sparkle-two {
            bottom: 45px;
            left: 44px;
            color: #ffcf38;
            font-size: 2.7rem;
        }

        .welcome-note {
            margin: 0;
            padding: 24px 0 36px;
            border-top: 1px solid #e8dfcb;
            color: #777989;
            font-size: 0.9rem;
            text-align: center;
        }

        @media (max-width: 760px) {
            .page {
                width: min(100% - 36px, 560px);
            }

            .navbar {
                min-height: 76px;
            }

            .hero {
                min-height: auto;
                grid-template-columns: 1fr;
                gap: 52px;
                padding: 48px 0 58px;
            }

            .brick-scene {
                min-height: 320px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <nav class="navbar" aria-label="Main navigation">
            <a class="brand" href="{{ url('anyad') }}" aria-label="Brick and Build home">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>Brick &amp; Build</span>
            </a>
            <a class="nav-link" href="{{ url('/legos') }}">Legos</a>
        </nav>

        <main>
            <section class="hero" aria-labelledby="welcome-heading">
                <div>
                    <p class="eyebrow">Big ideas start small</p>
                    <h1 id="welcome-heading">Welcome to a world of <span>building.</span></h1>
                    <p class="intro">
                        Find your next favorite build, bring your imagination to the table,
                        and make something wonderfully your own. There’s always room for one more brick.
                    </p>
                    <a class="button" href="{{ url('/legos') }}">Explore the Legos <span aria-hidden="true">&nbsp;→</span></a>
                </div>

                <div class="brick-scene" role="img" aria-label="A playful stack of colorful building bricks">
                    <span class="sparkle sparkle-one" aria-hidden="true">✦</span>
                    <span class="sparkle sparkle-two" aria-hidden="true">✳</span>
                    <div class="brick-pile" aria-hidden="true">
                        <div class="brick brick-red"></div>
                        <div class="brick brick-yellow"></div>
                        <div class="brick brick-blue"></div>
                    </div>
                </div>
            </section>
        </main>
        <main>
            @yield('content')
        </main>

        
        <footer class="welcome-note">A little imagination can build a lot.</footer>
    </div>
</body>
</html>
