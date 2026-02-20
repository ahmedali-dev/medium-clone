<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Medium – Where good ideas find you</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&family=Source+Serif+4:ital,opsz,wght@0,8..60,300;0,8..60,400;1,8..60,300;1,8..60,400&display=swap"
        rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"DM Sans"', 'sans-serif'],
                        body: ['"Source Serif 4"', 'Georgia', 'serif'],
                    },
                    colors: {
                        cream: '#faf8f4',
                        'cream-dark': '#f2ede4',
                        'medium-green': '#1a8917',
                        'medium-green-dark': '#0f6010',
                        muted: '#6b6457',
                        border: '#d4c9b7',
                        ink: '#0c0c0c',
                    },
                    animation: {
                        'fade-up': 'fadeUp 0.7s ease both',
                        'fade-in': 'fadeIn 0.9s ease both',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                    },
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #faf8f4;
        }

        .delay-100 {
            animation-delay: 0.1s;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-300 {
            animation-delay: 0.3s;
        }

        .card-tilt-left {
            transform: rotate(-1.5deg);
        }

        .card-tilt-right {
            transform: rotate(1deg);
        }

        .card-tilt-mini {
            transform: rotate(-0.4deg);
        }

        .card-tilt-left:hover,
        .card-tilt-right:hover,
        .card-tilt-mini:hover {
            transform: rotate(0deg) translateY(-6px);
        }
    </style>
</head>

<body class="font-sans text-ink overflow-x-hidden">

    <!-- Reading progress bar -->
    <div id="readingBar" class="fixed top-0 left-0 h-0.5 bg-medium-green z-[200] transition-all duration-100"
        style="width:0%"></div>

    <!-- ───────────── NAV ───────────── -->
    <nav class="sticky top-0 z-50 bg-cream border-b border-border">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between h-14">
            <a href="#" class="font-serif text-3xl font-bold tracking-tight text-ink leading-none">FreeCodeCamp Clone
                Medium</a>
            <div class="flex items-center gap-5">

                <a href="{{ route('login') }}" class="text-sm text-ink hover:opacity-60 transition-opacity">Sign in</a>
                <a href="{{ route('register') }}"
                    class="text-sm bg-ink text-cream rounded-full px-5 py-2 font-medium hover:bg-neutral-700 transition-colors">Get
                    started</a>
            </div>
        </div>
    </nav>

    <!-- ───────────── HERO ───────────── -->
    <section class="border-b border-border">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-end pt-20 overflow-hidden">

            <!-- Text -->
            <div class="pb-20 animate-fade-up">
                <h1 class="font-serif text-[clamp(52px,8vw,92px)] font-bold leading-[1.02] tracking-[-3px] mb-6">
                    Human<br />stories &amp;<br /><em class="text-medium-green not-italic font-normal">ideas</em>
                </h1>
                <p class="font-body text-xl leading-relaxed text-muted max-w-sm mb-8">
                    A place to read, write, and deepen your understanding of the things that matter most to you.
                </p>
                <div class="flex items-center gap-4 flex-wrap">
                    <a href="#"
                        class="bg-medium-green text-white rounded-full px-7 py-3 font-medium text-sm hover:bg-medium-green-dark transition-colors">Start
                        reading</a>
                    <a href="#"
                        class="text-sm text-muted hover:text-ink underline underline-offset-4 transition-colors">Learn
                        more about membership →</a>
                </div>
            </div>

            <!-- Stacked cards -->
            <div class="relative flex flex-col gap-3 pb-12 animate-fade-in delay-300">
                <div
                    class="card-tilt-left bg-cream-dark border border-border rounded p-6 transition-all duration-300 cursor-pointer z-30 relative shadow-sm">
                    <span
                        class="text-[10px] font-bold tracking-widest uppercase text-medium-green mb-2 block">Technology
                        · 5 min read</span>
                    <h3 class="font-serif text-lg font-bold leading-snug mb-2">The Quiet Death of the Attention Economy
                    </h3>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <img src="https://i.pravatar.cc/24?img=11" alt="" class="w-5 h-5 rounded-full" />
                        <span>Sarah Chen · Mar 14</span>
                        <span class="ml-auto">🔖</span>
                    </div>
                </div>
                <div
                    class="card-tilt-right bg-cream-dark border border-border rounded p-6 transition-all duration-300 cursor-pointer z-20 relative shadow-sm -mt-3">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-muted mb-2 block">Science · 8 min
                        read</span>
                    <h3 class="font-serif text-lg font-bold leading-snug mb-2">Why Your Brain Prefers Stories Over
                        Statistics</h3>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <img src="https://i.pravatar.cc/24?img=32" alt="" class="w-5 h-5 rounded-full" />
                        <span>Dr. Marcus Webb · Mar 12</span>
                        <span class="ml-auto">🔖</span>
                    </div>
                </div>
                <div
                    class="card-tilt-mini bg-cream-dark border border-border rounded p-6 transition-all duration-300 cursor-pointer z-10 relative shadow-sm -mt-3">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-muted mb-2 block">Culture · 6 min
                        read</span>
                    <h3 class="font-serif text-lg font-bold leading-snug mb-2">The Art of Doing Absolutely Nothing</h3>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <img src="https://i.pravatar.cc/24?img=47" alt="" class="w-5 h-5 rounded-full" />
                        <span>Lena Kovacs · Mar 10</span>
                        <span class="ml-auto">🔖</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ───────────── TRENDING TOPICS ───────────── -->
    <div class="border-b border-border">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center gap-3 flex-wrap">
            <span class="text-[11px] font-bold tracking-widest uppercase text-muted whitespace-nowrap mr-2">Trending
                in</span>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Programming</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Self
                Improvement</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Data
                Science</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Writing</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Relationships</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Technology</a>
            <a href="#"
                class="text-sm border border-border rounded-full px-4 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Psychology</a>
            <a href="#" class="text-sm text-muted hover:text-ink transition-colors ml-1">See more →</a>
        </div>
    </div>

    <!-- ───────────── MAIN CONTENT ───────────── -->
    <main class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-14">

        <!-- Articles Feed -->
        <div>
            <h2 class="font-serif text-lg font-bold mb-8 pb-4 border-b border-border flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-medium-green inline-block"></span>
                Recommended for you
            </h2>

            <!-- Articles -->
            <article class="group grid grid-cols-[1fr_auto] gap-6 py-6 border-b border-border cursor-pointer">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="https://i.pravatar.cc/20?img=11" alt="" class="w-5 h-5 rounded-full" />
                        <span class="text-xs text-muted font-medium">Sarah Chen</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold leading-snug mb-2 group-hover:text-medium-green transition-colors">
                        The Quiet Death of the Attention Economy</h3>
                    <p class="font-body text-sm text-muted leading-relaxed mb-4 line-clamp-2">The platforms that built
                        their empires on our distraction are now quietly pivoting. What happens when engagement is no
                        longer the goal?</p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        <span class="bg-cream-dark px-2 py-0.5 rounded-full">Technology</span>
                        <span>Mar 14</span>
                        <span>5 min read</span>
                        <span class="ml-auto">👏 847</span>
                    </div>
                </div>
                <div class="w-24 h-24 lg:w-28 lg:h-28 flex-shrink-0 rounded overflow-hidden">
                    <div
                        class="w-full h-full bg-gradient-to-br from-emerald-100 to-teal-200 flex items-center justify-center text-3xl">
                        📱</div>
                </div>
            </article>

            <article class="group grid grid-cols-[1fr_auto] gap-6 py-6 border-b border-border cursor-pointer">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="https://i.pravatar.cc/20?img=32" alt="" class="w-5 h-5 rounded-full" />
                        <span class="text-xs text-muted font-medium">Dr. Marcus Webb</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold leading-snug mb-2 group-hover:text-medium-green transition-colors">
                        Why Your Brain Prefers Stories Over Statistics</h3>
                    <p class="font-body text-sm text-muted leading-relaxed mb-4 line-clamp-2">Neuroscience reveals why a
                        single story moves us more than a thousand data points — and how communicators can use this
                        knowledge ethically.</p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        <span class="bg-cream-dark px-2 py-0.5 rounded-full">Science</span>
                        <span>Mar 12</span>
                        <span>8 min read</span>
                        <span class="ml-auto">👏 1.2k</span>
                    </div>
                </div>
                <div class="w-24 h-24 lg:w-28 lg:h-28 flex-shrink-0 rounded overflow-hidden">
                    <div
                        class="w-full h-full bg-gradient-to-br from-violet-100 to-purple-200 flex items-center justify-center text-3xl">
                        🧠</div>
                </div>
            </article>

            <article class="group grid grid-cols-[1fr_auto] gap-6 py-6 border-b border-border cursor-pointer">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="https://i.pravatar.cc/20?img=47" alt="" class="w-5 h-5 rounded-full" />
                        <span class="text-xs text-muted font-medium">Lena Kovacs</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold leading-snug mb-2 group-hover:text-medium-green transition-colors">
                        The Art of Doing Absolutely Nothing</h3>
                    <p class="font-body text-sm text-muted leading-relaxed mb-4 line-clamp-2">Niksen — the Dutch
                        practice of purposeful idleness — might be the productivity hack you didn't know you needed. A
                        personal essay on learning to stop.</p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        <span class="bg-cream-dark px-2 py-0.5 rounded-full">Culture</span>
                        <span>Mar 10</span>
                        <span>6 min read</span>
                        <span class="ml-auto">👏 2.3k</span>
                    </div>
                </div>
                <div class="w-24 h-24 lg:w-28 lg:h-28 flex-shrink-0 rounded overflow-hidden">
                    <div
                        class="w-full h-full bg-gradient-to-br from-amber-100 to-orange-200 flex items-center justify-center text-3xl">
                        ☁️</div>
                </div>
            </article>

            <article class="group grid grid-cols-[1fr_auto] gap-6 py-6 border-b border-border cursor-pointer">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="https://i.pravatar.cc/20?img=58" alt="" class="w-5 h-5 rounded-full" />
                        <span class="text-xs text-muted font-medium">James Park</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold leading-snug mb-2 group-hover:text-medium-green transition-colors">
                        I Spent 30 Days Writing Every Morning. Here's What Happened.</h3>
                    <p class="font-body text-sm text-muted leading-relaxed mb-4 line-clamp-2">A software engineer's
                        experiment in morning pages led to unexpected clarity, a side project, and one very
                        uncomfortable truth about his career.</p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        <span class="bg-cream-dark px-2 py-0.5 rounded-full">Writing</span>
                        <span>Mar 8</span>
                        <span>10 min read</span>
                        <span class="ml-auto">👏 3.1k</span>
                    </div>
                </div>
                <div class="w-24 h-24 lg:w-28 lg:h-28 flex-shrink-0 rounded overflow-hidden">
                    <div
                        class="w-full h-full bg-gradient-to-br from-sky-100 to-blue-200 flex items-center justify-center text-3xl">
                        ✍️</div>
                </div>
            </article>

            <article class="group grid grid-cols-[1fr_auto] gap-6 py-6 border-b border-border cursor-pointer">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <img src="https://i.pravatar.cc/20?img=23" alt="" class="w-5 h-5 rounded-full" />
                        <span class="text-xs text-muted font-medium">Aisha Thornton</span>
                    </div>
                    <h3
                        class="font-serif text-xl font-bold leading-snug mb-2 group-hover:text-medium-green transition-colors">
                        The Invisible Labor of Being Likeable at Work</h3>
                    <p class="font-body text-sm text-muted leading-relaxed mb-4 line-clamp-2">We've quantified
                        productivity and measured output. But no one's tracking the enormous cost of managing
                        impressions in the modern workplace.</p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        <span class="bg-cream-dark px-2 py-0.5 rounded-full">Work</span>
                        <span>Mar 6</span>
                        <span>7 min read</span>
                        <span class="ml-auto">👏 4.7k</span>
                    </div>
                </div>
                <div class="w-24 h-24 lg:w-28 lg:h-28 flex-shrink-0 rounded overflow-hidden">
                    <div
                        class="w-full h-full bg-gradient-to-br from-rose-100 to-pink-200 flex items-center justify-center text-3xl">
                        💼</div>
                </div>
            </article>

            <div class="pt-6 text-center">
                <a href="#"
                    class="text-sm text-medium-green hover:text-medium-green-dark underline underline-offset-4 transition-colors font-medium">Load
                    more stories →</a>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="hidden lg:block">
            <!-- Membership CTA -->
            <div class="bg-cream-dark border border-border rounded-lg p-6 mb-8">
                <h3 class="font-serif text-xl font-bold mb-2">Membership</h3>
                <p class="font-body text-sm text-muted leading-relaxed mb-4">Get unlimited access to the best stories on
                    Medium — and support writers while you're at it.</p>
                <a href="#"
                    class="block w-full text-center bg-medium-green text-white rounded-full py-2.5 text-sm font-medium hover:bg-medium-green-dark transition-colors mb-3">Become
                    a member</a>
                <a href="#"
                    class="block w-full text-center border border-border rounded-full py-2.5 text-sm font-medium hover:bg-ink hover:text-cream hover:border-ink transition-all">Learn
                    more</a>
            </div>

            <!-- Trending -->
            <div class="mb-8">
                <h3 class="text-xs font-bold tracking-widest uppercase text-muted mb-5">📈 Trending on Medium</h3>
                <ol class="space-y-5">
                    <li class="flex gap-4 cursor-pointer group">
                        <span class="text-3xl font-bold text-border font-serif leading-none mt-1">01</span>
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <img src="https://i.pravatar.cc/16?img=11" alt="" class="w-4 h-4 rounded-full" />
                                <span class="text-xs text-muted">Sarah Chen</span>
                            </div>
                            <h4
                                class="text-sm font-semibold leading-snug group-hover:text-medium-green transition-colors">
                                The Quiet Death of the Attention Economy</h4>
                            <span class="text-xs text-muted">Mar 14 · 5 min read</span>
                        </div>
                    </li>
                    <li class="flex gap-4 cursor-pointer group">
                        <span class="text-3xl font-bold text-border font-serif leading-none mt-1">02</span>
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <img src="https://i.pravatar.cc/16?img=23" alt="" class="w-4 h-4 rounded-full" />
                                <span class="text-xs text-muted">Aisha Thornton</span>
                            </div>
                            <h4
                                class="text-sm font-semibold leading-snug group-hover:text-medium-green transition-colors">
                                The Invisible Labor of Being Likeable at Work</h4>
                            <span class="text-xs text-muted">Mar 6 · 7 min read</span>
                        </div>
                    </li>
                    <li class="flex gap-4 cursor-pointer group">
                        <span class="text-3xl font-bold text-border font-serif leading-none mt-1">03</span>
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <img src="https://i.pravatar.cc/16?img=58" alt="" class="w-4 h-4 rounded-full" />
                                <span class="text-xs text-muted">James Park</span>
                            </div>
                            <h4
                                class="text-sm font-semibold leading-snug group-hover:text-medium-green transition-colors">
                                I Spent 30 Days Writing Every Morning. Here's What Happened.</h4>
                            <span class="text-xs text-muted">Mar 8 · 10 min read</span>
                        </div>
                    </li>
                    <li class="flex gap-4 cursor-pointer group">
                        <span class="text-3xl font-bold text-border font-serif leading-none mt-1">04</span>
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <img src="https://i.pravatar.cc/16?img=32" alt="" class="w-4 h-4 rounded-full" />
                                <span class="text-xs text-muted">Dr. Marcus Webb</span>
                            </div>
                            <h4
                                class="text-sm font-semibold leading-snug group-hover:text-medium-green transition-colors">
                                Why Your Brain Prefers Stories Over Statistics</h4>
                            <span class="text-xs text-muted">Mar 12 · 8 min read</span>
                        </div>
                    </li>
                    <li class="flex gap-4 cursor-pointer group">
                        <span class="text-3xl font-bold text-border font-serif leading-none mt-1">05</span>
                        <div>
                            <div class="flex items-center gap-1.5 mb-1">
                                <img src="https://i.pravatar.cc/16?img=47" alt="" class="w-4 h-4 rounded-full" />
                                <span class="text-xs text-muted">Lena Kovacs</span>
                            </div>
                            <h4
                                class="text-sm font-semibold leading-snug group-hover:text-medium-green transition-colors">
                                The Art of Doing Absolutely Nothing</h4>
                            <span class="text-xs text-muted">Mar 10 · 6 min read</span>
                        </div>
                    </li>
                </ol>
                <a href="#" class="text-xs text-medium-green hover:underline mt-5 block transition-colors">See the full
                    list →</a>
            </div>

            <!-- Topics -->
            <div>
                <h3 class="text-xs font-bold tracking-widest uppercase text-muted mb-4">Discover more topics</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Self
                        Improvement</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Machine
                        Learning</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Relationships</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Mental
                        Health</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Productivity</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Design</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Poetry</a>
                    <a href="#"
                        class="text-xs border border-border rounded-full px-3 py-1.5 hover:bg-ink hover:text-cream hover:border-ink transition-all duration-200">Cryptocurrency</a>
                </div>
                <a href="#" class="text-xs text-medium-green hover:underline mt-4 block transition-colors">See more
                    topics →</a>
            </div>
        </aside>
    </main>

    <!-- ───────────── CTA SECTION ───────────── -->
    <section class="border-t border-border bg-cream-dark">
        <div class="max-w-7xl mx-auto px-6 py-20 text-center">
            <h2 class="font-serif text-[clamp(32px,5vw,56px)] font-bold leading-tight tracking-tight mb-6">
                Everyone has a story to tell.<br /><em class="text-medium-green">Medium is where yours belongs.</em>
            </h2>
            <p class="font-body text-lg text-muted max-w-xl mx-auto mb-10">
                Write and grow your readership. Earn money from your writing. Read anything that matters, without the
                ads.
            </p>
            <a href="#"
                class="inline-block bg-ink text-cream rounded-full px-8 py-3.5 font-medium hover:bg-neutral-700 transition-colors">Start
                writing today</a>
        </div>
    </section>

    <!-- ───────────── FOOTER ───────────── -->
    <footer class="border-t border-border">
        <div
            class="max-w-7xl mx-auto px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-6 text-xs text-muted">
            <a href="#" class="font-serif text-xl font-bold text-ink">Medium</a>
            <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
                <a href="#" class="hover:text-ink transition-colors">Help</a>
                <a href="#" class="hover:text-ink transition-colors">Status</a>
                <a href="#" class="hover:text-ink transition-colors">About</a>
                <a href="#" class="hover:text-ink transition-colors">Careers</a>
                <a href="#" class="hover:text-ink transition-colors">Blog</a>
                <a href="#" class="hover:text-ink transition-colors">Privacy</a>
                <a href="#" class="hover:text-ink transition-colors">Terms</a>
                <a href="#" class="hover:text-ink transition-colors">Teams</a>
            </div>
        </div>
    </footer>

    <script>
        window.addEventListener('scroll', () => {
            const scrollTop = document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
            document.getElementById('readingBar').style.width = pct + '%';
        });
    </script>
</body>

</html>