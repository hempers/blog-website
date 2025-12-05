<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phaedra by Jean Racine - Complete Literary Analysis</title>
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Playfair Display', serif;
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-pattern {
            background-color: #667eea;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .quote-mark {
            font-size: 4rem;
            line-height: 0;
            color: #667eea;
            opacity: 0.3;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Fade in animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out forwards;
        }

        .animate-scale-in {
            animation: scaleIn 0.6s ease-out forwards;
        }

        /* Stagger animations */
        .stagger-1 { animation-delay: 0.1s; opacity: 0; }
        .stagger-2 { animation-delay: 0.2s; opacity: 0; }
        .stagger-3 { animation-delay: 0.3s; opacity: 0; }
        .stagger-4 { animation-delay: 0.4s; opacity: 0; }
        .stagger-5 { animation-delay: 0.5s; opacity: 0; }
        .stagger-6 { animation-delay: 0.6s; opacity: 0; }

        /* Hover transitions */
        a, button, .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* Smooth image transitions */
        img {
            transition: transform 0.4s ease, filter 0.4s ease;
        }

        img:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        /* Nav link underline animation */
        nav a {
            position: relative;
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #667eea;
            transition: width 0.3s ease;
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Button pulse effect */
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .btn-pulse:hover {
            animation: pulse 1s infinite;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- HEADER -->
    <header class="bg-white shadow-lg sticky top-0 z-50 border-b-4 border-indigo-600 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="animate-slide-left">
                <h1 class="text-3xl font-black gradient-text">Phaedra</h1>
                <p class="text-xs text-gray-600 mt-1">A Tragedy by Jean Racine</p>
            </div>
            <nav class="space-x-8 hidden md:flex items-center text-sm font-semibold">
                <a href="#home" class="hover:text-indigo-600 transition-colors duration-300">Home</a>
                <a href="#author" class="hover:text-indigo-600 transition-colors duration-300">Author</a>
                <a href="#summary" class="hover:text-indigo-600 transition-colors duration-300">Summary</a>
                <a href="#characters" class="hover:text-indigo-600 transition-colors duration-300">Characters</a>
                <a href="#themes" class="hover:text-indigo-600 transition-colors duration-300">Themes</a>
                <a href="#analysis" class="hover:text-indigo-600 transition-colors duration-300">Analysis</a>
                <a href="#context" class="hover:text-indigo-600 transition-colors duration-300">Historical Context</a>
                <a href="#quotes" class="hover:text-indigo-600 transition-colors duration-300">Quotes</a>
            </nav>
            <button class="md:hidden text-indigo-600 transition-transform duration-300 hover:scale-110">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="home" class="hero-pattern text-white py-32 px-6 text-center relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 opacity-90 transition-opacity duration-700"></div>
        <div class="relative z-10 max-w-5xl mx-auto">
            <h2 class="text-5xl md:text-7xl font-black mb-6 leading-tight animate-fade-in">Jean Racine's<br><span
                    class="text-yellow-300">Phaedra</span></h2>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto mb-8 leading-relaxed font-light animate-fade-in stagger-2">A Masterpiece of French
                Classical Tragedy: Exploring the depths of forbidden passion, divine fate, and the tragic nature of
                humanity</p>
            <div class="flex gap-4 justify-center flex-wrap animate-fade-in stagger-3">
                <a href="#summary"
                    class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-yellow-300 hover:text-indigo-900 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:scale-105 btn-pulse">Explore
                    the Story</a>
                <a href="#analysis"
                    class="bg-transparent border-2 border-white px-8 py-3 rounded-full font-bold hover:bg-white hover:text-indigo-600 transition-all duration-300 transform hover:scale-105">Read
                    Analysis</a>
            </div>
        </div>
    </section>

    <!-- AUTHOR SECTION -->
    <section id="author" class="max-w-7xl mx-auto px-6 py-20 bg-white">
        <div class="text-center mb-12">
            <h3 class="text-5xl font-black mb-4 gradient-text">About Jean Racine</h3>
            <p class="text-gray-600 text-lg">Master of French Classical Tragedy</p>
        </div>
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 animate-slide-left">
                <img src="/images/phaedra.jpg" alt="Jean Racine" class="rounded-2xl shadow-2xl w-full transition-transform duration-500 hover:scale-105 hover:shadow-3xl">
                <div class="bg-indigo-50 p-6 rounded-xl transition-all duration-300 hover:bg-indigo-100 hover:shadow-lg">
                    <h4 class="font-bold text-xl mb-3 text-indigo-900">Key Facts</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li><strong>Born:</strong> December 22, 1639, La Ferté-Milon, France</li>
                        <li><strong>Died:</strong> April 21, 1699, Paris, France</li>
                        <li><strong>Occupation:</strong> Playwright, Poet</li>
                        <li><strong>Notable Works:</strong> Andromaque, Britannicus, Phèdre, Athalie</li>
                        <li><strong>Literary Movement:</strong> French Classicism</li>
                    </ul>
                </div>
            </div>
            <div class="space-y-6 text-lg leading-relaxed text-gray-700 animate-slide-right">
                <p class="text-xl font-semibold text-gray-900 animate-fade-in">
                    Jean Racine (1639–1699) stands as one of the greatest playwrights in the history of French
                    literature and world drama.
                </p>
                <p>
                    Known for his masterful command of poetic language and profound psychological insight, Racine
                    revolutionized French tragedy by creating works that explore the darkest corners of human passion,
                    the inescapability of fate, and the moral dilemmas faced by noble characters trapped within their
                    circumstances.
                </p>
                <p>
                    Educated by the Jansenists at Port-Royal, Racine developed a deep understanding of human nature's
                    capacity for both greatness and destruction. His tragedies are characterized by their adherence to
                    the classical unities (time, place, and action), elegant alexandrine verse, and intense
                    psychological drama.
                </p>
                <p class="bg-yellow-50 border-l-4 border-yellow-400 p-4 italic">
                    <strong>Phaedra (Phèdre, 1677)</strong> is widely considered Racine's masterpiece. Inspired by
                    Euripides' Hippolytus and Seneca's Phaedra, Racine transformed the ancient myth into a devastating
                    exploration of forbidden love, guilt, and divine retribution. The play showcases his unparalleled
                    ability to portray complex emotions and moral conflict.
                </p>
                <p>
                    After writing Phaedra, Racine largely retired from the theater, serving as historiographer to Louis
                    XIV. His influence on French literature and theater remains immeasurable, with his works continuing
                    to be performed and studied worldwide.
                </p>
            </div>
        </div>
    </section>

    <!-- SUMMARY SECTION -->
    <section id="summary" class="bg-gradient-to-br from-purple-50 to-indigo-50 py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-5xl font-black mb-4 gradient-text">Plot Summary</h3>
                <p class="text-gray-600 text-lg">The Tragic Tale of Forbidden Love and Divine Curse</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 space-y-8 animate-scale-in transition-all duration-500 hover:shadow-3xl">
                <div class="prose prose-lg max-w-none">
                    <h4 class="text-3xl font-bold text-indigo-900 mb-4">The Setup</h4>
                    <p class="text-lg leading-relaxed text-gray-700">
                        Set in the ancient Greek city of Troezen, the play opens with Hippolytus, son of King Theseus,
                        preparing to search for his father, who has been absent and is rumored to be dead. Hippolytus is
                        devoted to the goddess Artemis and has sworn a life of chastity, rejecting the advances of
                        women, particularly his stepmother Phaedra.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-700">
                        Phaedra, the wife of Theseus and daughter of the cursed lineage of Minos and Pasiphaë, has been
                        suffering from a mysterious illness. Her nurse Oenone finally extracts the truth: Phaedra has
                        fallen desperately in love with her stepson Hippolytus—a passion she considers shameful and
                        criminal.
                    </p>
                </div>

                <div class="bg-indigo-50 p-6 rounded-xl">
                    <h4 class="text-2xl font-bold text-indigo-900 mb-4">The Confession</h4>
                    <p class="text-lg leading-relaxed text-gray-700">
                        Believing Theseus to be dead, and encouraged by Oenone, Phaedra confesses her forbidden love to
                        Hippolytus. The young prince reacts with horror and revulsion, considering her confession an
                        unspeakable crime against his father and against divine law. Humiliated and desperate, Phaedra
                        wishes for death.
                    </p>
                </div>

                <div class="prose prose-lg max-w-none">
                    <h4 class="text-3xl font-bold text-indigo-900 mb-4">The Catastrophe</h4>
                    <p class="text-lg leading-relaxed text-gray-700">
                        Suddenly, news arrives that Theseus is alive and returning to Troezen. Phaedra is consumed with
                        shame and terror. Her nurse Oenone, desperate to protect her mistress's honor, concocts a lie:
                        she tells Theseus that Hippolytus attempted to seduce Phaedra and threatened her with violence.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-700">
                        Enraged and believing the false accusation, Theseus banishes his son and calls upon Poseidon
                        (who owed him three wishes) to destroy Hippolytus. Despite his son's protestations of innocence,
                        Theseus refuses to believe him.
                    </p>
                </div>

                <div class="bg-red-50 p-6 rounded-xl border-l-4 border-red-500">
                    <h4 class="text-2xl font-bold text-red-900 mb-4">The Tragic Resolution</h4>
                    <p class="text-lg leading-relaxed text-gray-700">
                        As Hippolytus flees Troezen, a sea monster sent by Poseidon emerges from the waves, terrifying
                        his horses. The young prince is thrown from his chariot and dragged to his death, his body
                        broken and mangled.
                    </p>
                    <p class="text-lg leading-relaxed text-gray-700 mt-4">
                        When news of Hippolytus's death reaches the palace, Phaedra, overwhelmed by guilt and unable to
                        bear the weight of her crime, confesses the truth to Theseus. She reveals that Hippolytus was
                        innocent and that she was the one consumed by forbidden passion. Taking poison, Phaedra dies,
                        leaving Theseus to grieve the loss of his innocent son and face the consequences of his hasty
                        judgment.
                    </p>
                </div>

                <div class="bg-purple-50 p-6 rounded-xl text-center transition-all duration-500 hover:bg-purple-100 hover:shadow-lg transform hover:scale-105">
                    <p class="text-xl font-semibold text-purple-900 italic">
                        "The tragedy culminates in a cascade of deaths driven by passion, lies, divine intervention, and
                        the inescapable nature of fate—leaving no character untouched by suffering."
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CHARACTERS SECTION -->
    <section id="characters" class="max-w-7xl mx-auto px-6 py-20 bg-white">
        <div class="text-center mb-12">
            <h3 class="text-5xl font-black mb-4 gradient-text">Main Characters</h3>
            <p class="text-gray-600 text-lg">The Players in This Tragic Drama</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-1">
                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">P</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-purple-900">Phaedra (Phèdre)</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    The tragic protagonist. Wife of Theseus and stepmother to Hippolytus. Descended from a cursed
                    lineage (daughter of Minos and Pasiphaë, granddaughter of the Sun god Helios), she is consumed by an
                    illicit passion for her stepson. Her internal struggle between desire and duty forms the heart of
                    the tragedy.
                </p>
                <p class="text-sm font-semibold text-purple-700">Role: Tragic Heroine</p>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-2">
                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">H</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-blue-900">Hippolytus (Hippolyte)</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    Son of Theseus and the Amazon queen Antiope. A virtuous young prince devoted to the goddess Artemis
                    and sworn to chastity. He is horrified by Phaedra's confession and becomes the innocent victim of
                    false accusations. His unwavering moral integrity leads to his tragic death.
                </p>
                <p class="text-sm font-semibold text-blue-700">Role: Innocent Victim</p>
            </div>

            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-3">
                <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">T</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-indigo-900">Theseus (Thésée)</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    King of Athens and Troezen. Legendary hero known for his conquests and adventures. His absence sets
                    the tragedy in motion, and his hasty judgment upon returning leads to his son's death. He represents
                    authority and the consequences of rash decisions made in anger.
                </p>
                <p class="text-sm font-semibold text-indigo-700">Role: Tragic Father/Judge</p>
            </div>

            <div class="bg-gradient-to-br from-green-50 to-teal-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-4">
                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">A</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-green-900">Aricia (Aricie)</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    Princess of Athens, sole survivor of a rival royal family. She and Hippolytus are secretly in love.
                    Her presence adds another layer to the tragedy, as she represents the love that could have been and
                    witnesses the destruction of her beloved through no fault of their own.
                </p>
                <p class="text-sm font-semibold text-green-700">Role: Innocent Love Interest</p>
            </div>

            <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-5">
                <div class="w-16 h-16 bg-amber-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">O</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-amber-900">Oenone</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    Phaedra's nurse and confidante. Out of devotion to her mistress, she convinces Phaedra to confess
                    her love and later fabricates the lie that destroys Hippolytus. Her well-intentioned but misguided
                    actions set the catastrophe in motion.
                </p>
                <p class="text-sm font-semibold text-amber-700">Role: Devoted Servant/Catalyst</p>
            </div>

            <div class="bg-gradient-to-br from-cyan-50 to-blue-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 card animate-fade-in stagger-6">
                <div class="w-16 h-16 bg-cyan-600 rounded-full flex items-center justify-center mb-4 transition-transform duration-300 hover:rotate-12">
                    <span class="text-white text-2xl font-bold">T</span>
                </div>
                <h4 class="text-2xl font-bold mb-3 text-cyan-900">Theramenes</h4>
                <p class="text-gray-700 leading-relaxed mb-3">
                    Hippolytus's tutor and loyal companion. He provides counsel and support to the young prince and
                    ultimately delivers the devastating account of Hippolytus's death. He represents wisdom and serves
                    as a narrative witness to the tragedy.
                </p>
                <p class="text-sm font-semibold text-cyan-700">Role: Confidant/Messenger</p>
            </div>
        </div>
    </section>

    <!-- THEMES SECTION -->
    <section id="themes" class="bg-gray-50 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-5xl font-black mb-4 gradient-text">Major Themes</h3>
                <p class="text-gray-600 text-lg">Core Ideas Explored in Phaedra</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition border-t-4 border-purple-500">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">💔</div>
                    <h4 class="font-bold text-2xl mb-4 text-purple-700">Forbidden Desire</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Phaedra's uncontrollable passion for her stepson represents the destructive power of desire that
                        violates social, moral, and divine laws. Her love is simultaneously genuine and transgressive,
                        highlighting the tragedy of emotions beyond rational control.
                    </p>
                </div>

                <div
                    class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-indigo-500 transform hover:-translate-y-2 card animate-fade-in stagger-2">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">⚡</div>
                    <h4 class="font-bold text-2xl mb-4 text-indigo-700">Fate and Divine Will</h4>
                    <p class="text-gray-700 leading-relaxed">
                        The characters are trapped by destiny and divine forces. Phaedra's curse stems from her family's
                        offenses against the gods. The sea monster sent by Poseidon represents the inescapable nature of
                        divine retribution and predetermined doom.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-pink-500 transform hover:-translate-y-2 card animate-fade-in stagger-3">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">😔</div>
                    <h4 class="font-bold text-2xl mb-4 text-pink-700">Guilt and Shame</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Phaedra is tormented by shame over her forbidden feelings. The play explores how guilt can be
                        both a moral restraint and a destructive force, leading characters to desperate acts of
                        concealment that result in greater tragedy.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-blue-500 transform hover:-translate-y-2 card animate-fade-in stagger-4">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">⚖️</div>
                    <h4 class="font-bold text-2xl mb-4 text-blue-700">Honor and Reputation</h4>
                    <p class="text-gray-700 leading-relaxed">
                        The preservation of honor drives characters to lie, conceal, and make catastrophic decisions.
                        Oenone's false accusation attempts to protect Phaedra's reputation, while Hippolytus's devotion
                        to honor prevents him from fully defending himself.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-red-500 transform hover:-translate-y-2 card animate-fade-in stagger-5">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">☠️</div>
                    <h4 class="font-bold text-2xl mb-4 text-red-700">Death and Mortality</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Death pervades the play from the rumored death of Theseus to the actual deaths of Hippolytus and
                        Phaedra. Characters view death as escape, punishment, or inevitable destiny, reflecting the
                        Greek tragic tradition of mortality as the ultimate human condition.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-green-500 transform hover:-translate-y-2 card animate-fade-in stagger-6">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">🎭</div>
                    <h4 class="font-bold text-2xl mb-4 text-green-700">Truth vs. Deception</h4>
                    <p class="text-gray-700 leading-relaxed">
                        The contrast between hidden truth and spoken lies drives the tragedy. Phaedra's concealed
                        passion, Oenone's false accusation, and Theseus's misguided belief in appearances demonstrate
                        how deception—even well-intentioned—leads to catastrophe.
                    </p>
                </div>

                <div
                    class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-yellow-500 transform hover:-translate-y-2 card">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">👑</div>
                    <h4 class="font-bold text-2xl mb-4 text-yellow-700">Hereditary Curse</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Phaedra's lineage carries divine punishment—her mother Pasiphaë was cursed to fall in love with
                        a bull, resulting in the Minotaur. This hereditary curse emphasizes the Greek concept of family
                        sins passing through generations.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-cyan-500 transform hover:-translate-y-2 card">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">🗡️</div>
                    <h4 class="font-bold text-2xl mb-4 text-cyan-700">Innocence and Virtue</h4>
                    <p class="text-gray-700 leading-relaxed">
                        Hippolytus represents pure virtue and chastity, yet his very innocence makes him vulnerable. The
                        play questions whether virtue alone can protect against the forces of passion, lies, and fate.
                    </p>
                </div>

                <div
                    class="bg-white p-8 shadow-xl rounded-2xl hover:shadow-2xl transition-all duration-500 border-t-4 border-purple-500 transform hover:-translate-y-2 card">
                    <div class="text-4xl mb-4 transition-transform duration-300 hover:scale-125">🌊</div>
                    <h4 class="font-bold text-2xl mb-4 text-purple-700">Reason vs. Passion</h4>
                    <p class="text-gray-700 leading-relaxed">
                        The play epitomizes the classical struggle between rational control and overwhelming emotion.
                        Despite Phaedra's awareness of her sin, she cannot overcome her passion—a central tension in
                        neoclassical tragedy.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ANALYSIS SECTION -->
    <section id="analysis" class="bg-white py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-5xl font-black mb-4 gradient-text">Literary Analysis</h3>
                <p class="text-gray-600 text-lg">Understanding Racine's Masterpiece</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <div class="space-y-6">
                    <div class="bg-indigo-50 p-8 rounded-2xl border-l-4 border-indigo-600 transition-all duration-500 hover:bg-indigo-100 hover:shadow-xl transform hover:scale-105 animate-slide-left">
                        <h4 class="text-2xl font-bold mb-4 text-indigo-900">Classical Structure</h4>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Racine's <em>Phaedra</em> exemplifies French neoclassical tragedy by strictly adhering to
                            the three classical unities:
                        </p>
                        <ul class="space-y-3 text-gray-700">
                            <li class="flex items-start">
                                <span class="font-bold text-indigo-600 mr-3">•</span>
                                <div><strong>Unity of Time:</strong> The entire action occurs within a single day,
                                    intensifying the dramatic tension.</div>
                            </li>
                            <li class="flex items-start">
                                <span class="font-bold text-indigo-600 mr-3">•</span>
                                <div><strong>Unity of Place:</strong> All events unfold in or near the palace of
                                    Troezen, maintaining spatial focus.</div>
                            </li>
                            <li class="flex items-start">
                                <span class="font-bold text-indigo-600 mr-3">•</span>
                                <div><strong>Unity of Action:</strong> The plot centers exclusively on Phaedra's passion
                                    and its consequences, with no subplots to distract.</div>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-purple-50 p-8 rounded-2xl border-l-4 border-purple-600 transition-all duration-500 hover:bg-purple-100 hover:shadow-xl transform hover:scale-105 animate-slide-left stagger-2">
                        <h4 class="text-2xl font-bold mb-4 text-purple-900">Psychological Depth</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Racine revolutionized French tragedy by creating psychologically complex characters. Phaedra
                            is not a villain but a deeply conflicted woman torn between her overwhelming passion and her
                            moral consciousness. Her internal struggle—wanting to resist her desire yet unable to
                            control it—makes her one of literature's most compelling tragic figures.
                        </p>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            Unlike earlier versions of the myth, Racine emphasizes Phaedra's awareness of her sin and
                            her profound guilt, transforming her into a sympathetic character despite her transgression.
                        </p>
                    </div>

                    <div class="bg-pink-50 p-8 rounded-2xl border-l-4 border-pink-600 transition-all duration-500 hover:bg-pink-100 hover:shadow-xl transform hover:scale-105 animate-slide-left stagger-3">
                        <h4 class="text-2xl font-bold mb-4 text-pink-900">Poetic Language</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Written in alexandrine verse (twelve-syllable lines), Racine's poetry achieves remarkable
                            elegance and emotional power. His use of metaphor, particularly imagery of fire, darkness,
                            and the sea, creates a haunting atmosphere that mirrors the characters' inner turmoil.
                        </p>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            The formal beauty of the language contrasts sharply with the violent emotions expressed,
                            creating a tension characteristic of French classical tragedy.
                        </p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-blue-50 p-8 rounded-2xl border-l-4 border-blue-600 transition-all duration-500 hover:bg-blue-100 hover:shadow-xl transform hover:scale-105 animate-slide-right">
                        <h4 class="text-2xl font-bold mb-4 text-blue-900">Moral Ambiguity</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Racine presents a morally complex world where no character is entirely innocent or guilty.
                            Phaedra's passion is both her crime and her curse. Oenone's lies stem from devotion.
                            Theseus's anger is understandable yet unjust. This ambiguity reflects a sophisticated
                            understanding of human nature.
                        </p>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            The play raises questions about moral responsibility: Can Phaedra be blamed for feelings
                            imposed by divine curse? Is Oenone's loyalty misguided? Should Theseus have investigated
                            further?
                        </p>
                    </div>

                    <div class="bg-red-50 p-8 rounded-2xl border-l-4 border-red-600 transition-all duration-500 hover:bg-red-100 hover:shadow-xl transform hover:scale-105 animate-slide-right stagger-2">
                        <h4 class="text-2xl font-bold mb-4 text-red-900">Tragic Irony</h4>
                        <p class="text-gray-700 leading-relaxed">
                            The play is filled with dramatic irony. Phaedra confesses her love believing Theseus
                            dead—only for him to return alive. Theseus believes the lie about his son to preserve his
                            wife's honor—but this destroys his son. Every attempt to prevent disaster accelerates it,
                            embodying the essence of Greek tragedy.
                        </p>
                    </div>

                    <div class="bg-green-50 p-8 rounded-2xl border-l-4 border-green-600 transition-all duration-500 hover:bg-green-100 hover:shadow-xl transform hover:scale-105 animate-slide-right stagger-3">
                        <h4 class="text-2xl font-bold mb-4 text-green-900">Jansenist Influence</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Racine's Jansenist education influences the play's theology. Like Jansenist doctrine, the
                            tragedy presents humans as fundamentally weak and subject to forces beyond their control.
                            Grace and salvation seem absent; characters are doomed by hereditary sin and divine
                            indifference, reflecting a pessimistic view of human agency.
                        </p>
                    </div>

                    <div class="bg-yellow-50 p-8 rounded-2xl border-l-4 border-yellow-600 transition-all duration-500 hover:bg-yellow-100 hover:shadow-xl transform hover:scale-105 animate-slide-right stagger-4">
                        <h4 class="text-2xl font-bold mb-4 text-yellow-900">Universal Themes</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Despite its classical setting, <em>Phaedra</em> addresses timeless human concerns: the
                            conflict between desire and duty, the consequences of concealment, the danger of hasty
                            judgment, and the limits of human control over passion. This universality ensures its
                            continued relevance.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-12 bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-10 rounded-2xl shadow-2xl transition-all duration-500 hover:shadow-3xl animate-scale-in">
                <h4 class="text-3xl font-bold mb-6 text-center">Why Phaedra Endures</h4>
                <div class="grid md:grid-cols-3 gap-8 text-center">
                    <div class="transition-all duration-300 hover:scale-110">
                        <div class="text-5xl mb-3 transition-transform duration-300 hover:scale-125">📚</div>
                        <h5 class="font-bold text-xl mb-2">Literary Excellence</h5>
                        <p class="text-indigo-100">Masterful verse, perfect structure, and profound characterization
                            make it a technical masterpiece.</p>
                    </div>
                    <div class="transition-all duration-300 hover:scale-110">
                        <div class="text-5xl mb-3 transition-transform duration-300 hover:scale-125">🎭</div>
                        <h5 class="font-bold text-xl mb-2">Theatrical Power</h5>
                        <p class="text-indigo-100">Intense emotions, dramatic revelations, and a gripping plot ensure it
                            remains compelling on stage.</p>
                    </div>
                    <div class="transition-all duration-300 hover:scale-110">
                        <div class="text-5xl mb-3 transition-transform duration-300 hover:scale-125">💭</div>
                        <h5 class="font-bold text-xl mb-2">Psychological Truth</h5>
                        <p class="text-indigo-100">Its exploration of inner conflict, forbidden desire, and human
                            weakness resonates across centuries.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HISTORICAL CONTEXT SECTION -->
    <section id="context" class="bg-gradient-to-br from-indigo-50 to-purple-50 py-20 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-5xl font-black mb-4 gradient-text">Historical & Cultural Context</h3>
                <p class="text-gray-600 text-lg">Understanding the World of Racine and Phaedra</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-10">
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <h4 class="text-3xl font-bold mb-6 text-indigo-900">17th Century France</h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            <strong>The Age of Louis XIV:</strong> Phaedra premiered in 1677 during the reign of Louis
                            XIV, the "Sun King." This was the height of French cultural and political power, known as
                            the Grand Siècle (Great Century).
                        </p>
                        <p>
                            <strong>Court Culture:</strong> Theater was a refined entertainment for the aristocracy.
                            Plays were performed at Versailles and the Hôtel de Bourgogne in Paris, with strict
                            conventions about propriety and decorum.
                        </p>
                        <p>
                            <strong>Neoclassicism:</strong> The dominant literary movement emphasized reason, order, and
                            adherence to classical Greek and Roman models. Rules derived from Aristotle's Poetics
                            governed tragic composition.
                        </p>
                        <p>
                            <strong>Religious Climate:</strong> France was predominantly Catholic, but Jansenism—a
                            strict, austere interpretation of Christianity—influenced intellectuals including Racine.
                            Jansenist views on predestination and human sinfulness permeate the play.
                        </p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <h4 class="text-3xl font-bold mb-6 text-purple-900">Ancient Greek Mythology</h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            <strong>The Myth of Hippolytus:</strong> The story originates from Greek mythology and was
                            dramatized by Euripides in <em>Hippolytus</em> (428 BCE) and Seneca in <em>Phaedra</em> (1st
                            century CE).
                        </p>
                        <p>
                            <strong>The Curse of Phaedra's Family:</strong> Phaedra is descended from Helios (the Sun
                            god) through her father Minos. Her mother Pasiphaë was cursed by Aphrodite to fall in love
                            with a bull, resulting in the birth of the Minotaur. This hereditary curse of illicit
                            passion marks Phaedra's fate.
                        </p>
                        <p>
                            <strong>Theseus the Hero:</strong> In Greek myth, Theseus is a great hero who slew the
                            Minotaur, defeated the Amazons, and undertook many adventures. His heroic past contrasts
                            with his tragic failure as a father and judge.
                        </p>
                        <p>
                            <strong>Divine Intervention:</strong> Greek tragedies often involve gods directly
                            influencing human fate. In Phaedra, Aphrodite/Venus curses Phaedra with forbidden love,
                            while Poseidon/Neptune destroys Hippolytus at Theseus's request.
                        </p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <h4 class="text-3xl font-bold mb-6 text-pink-900">Literary Sources</h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            <strong>Euripides' Hippolytus (428 BCE):</strong> The original Greek tragedy focuses on
                            Hippolytus's devotion to Artemis and Aphrodite's revenge. Phaedra dies midway through, and
                            the focus is on Hippolytus's virtue.
                        </p>
                        <p>
                            <strong>Seneca's Phaedra (1st century CE):</strong> The Roman version emphasizes Phaedra's
                            passion more explicitly and includes more graphic descriptions. It influenced Renaissance
                            and early modern dramatists.
                        </p>
                        <p>
                            <strong>Racine's Innovation:</strong> Racine made Phaedra the central character, increased
                            her psychological complexity, added the character Aricia to create a rival love interest,
                            and emphasized the themes of guilt and moral struggle aligned with Christian theology.
                        </p>
                        <p>
                            <strong>Contemporary Reception:</strong> The play premiered on January 1, 1677, but faced
                            competition from a rival version by Pradon. Despite initial controversy, Racine's version
                            quickly became recognized as the definitive treatment of the myth.
                        </p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <h4 class="text-3xl font-bold mb-6 text-blue-900">Theatrical Conventions</h4>
                    <div class="space-y-4 text-gray-700 leading-relaxed">
                        <p>
                            <strong>Five Acts:</strong> French classical tragedy followed a five-act structure, with
                            each act advancing the dramatic action systematically toward catastrophe.
                        </p>
                        <p>
                            <strong>Alexandrine Verse:</strong> Plays were written in rhyming couplets of
                            twelve-syllable lines, a demanding poetic form that required exceptional skill.
                        </p>
                        <p>
                            <strong>Bienséances (Decorum):</strong> Violence and death occurred offstage to maintain
                            propriety. Theramenes' long narrative describing Hippolytus's death (the "récit de
                            Théramène") is one of French theater's most famous speeches.
                        </p>
                        <p>
                            <strong>Noble Characters:</strong> Tragedies featured kings, queens, and heroes—never common
                            people. The elevated social status of characters matched the elevated language and themes.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-12 bg-white p-10 rounded-2xl shadow-2xl border-t-4 border-indigo-600">
                <h4 class="text-3xl font-bold mb-6 text-center text-indigo-900">Racine's Place in Literature</h4>
                <p class="text-lg text-gray-700 leading-relaxed text-center max-w-4xl mx-auto">
                    Along with Pierre Corneille and Molière, Jean Racine formed the triumvirate of great French
                    classical dramatists. While Corneille emphasized heroic virtue and political conflict, Racine
                    focused on psychological realism and the destructive power of passion. His influence extends through
                    French literature to modern drama, inspiring playwrights and adaptations across centuries.
                    <em>Phaedra</em> remains one of the most frequently performed classical French plays worldwide.
                </p>
            </div>
        </div>
    </section>

    <!-- QUOTES SECTION -->
    <section id="quotes" class="bg-white py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h3 class="text-5xl font-black mb-4 gradient-text">Memorable Quotes</h3>
                <p class="text-gray-600 text-lg">Powerful Lines from Racine's Masterpiece</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-1">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "My illness does not come from where you think. I languish, I burn for Hippolytus; I love him."
                    </blockquote>
                    <p class="text-sm font-semibold text-purple-700">— Phaedra (Act 1, Scene 3)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra's agonizing confession to her nurse reveals the
                        forbidden passion consuming her.</p>
                </div>

                <div class="bg-gradient-to-br from-indigo-50 to-blue-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-2">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "It is Venus entire and whole fastening on her prey."
                    </blockquote>
                    <p class="text-sm font-semibold text-indigo-700">— Phaedra (Act 1, Scene 3)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra describes herself as victim of the goddess of love,
                        emphasizing the divine curse.</p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-3">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "Each of my sighs, each of my tears longed for a Hippolytus; yet even then I saw only his
                        father."
                    </blockquote>
                    <p class="text-sm font-semibold text-blue-700">— Phaedra (Act 2, Scene 5)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra explains to Hippolytus that she loved him from the
                        moment she met Theseus.</p>
                </div>

                <div class="bg-gradient-to-br from-red-50 to-pink-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-4">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "My crimes do not leave me a moment's rest. They pursue me everywhere."
                    </blockquote>
                    <p class="text-sm font-semibold text-red-700">— Phaedra (Act 4, Scene 6)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra's overwhelming guilt and self-awareness of her moral
                        transgression.</p>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-teal-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-5">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "I have said too much not to say more."
                    </blockquote>
                    <p class="text-sm font-semibold text-green-700">— Phaedra (Act 2, Scene 5)</p>
                    <p class="text-sm text-gray-600 mt-2">The point of no return in Phaedra's confession to
                        Hippolytus—once begun, the truth must be told.</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card animate-fade-in stagger-6">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "The gods have lit a baleful fire in my veins."
                    </blockquote>
                    <p class="text-sm font-semibold text-yellow-700">— Phaedra (Act 1, Scene 3)</p>
                    <p class="text-sm text-gray-600 mt-2">Fire imagery represents Phaedra's burning passion—both literal
                        fever and metaphorical desire.</p>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "My mouth has told you what it ought to have concealed forever."
                    </blockquote>
                    <p class="text-sm font-semibold text-purple-700">— Phaedra (Act 2, Scene 5)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra's regret at revealing her forbidden love—the tragedy
                        of truth spoken.</p>
                </div>

                <div class="bg-gradient-to-br from-pink-50 to-red-50 p-8 rounded-2xl shadow-lg relative transition-all duration-500 hover:shadow-2xl transform hover:-translate-y-2 card">
                    <div class="quote-mark absolute top-4 left-4">"</div>
                    <blockquote class="text-lg italic text-gray-800 leading-relaxed mt-8 mb-4">
                        "I leave this world with regrets, and I leave it with infamy."
                    </blockquote>
                    <p class="text-sm font-semibold text-pink-700">— Phaedra (Act 5, Scene 7)</p>
                    <p class="text-sm text-gray-600 mt-2">Phaedra's final words acknowledge both her suffering and the
                        dishonor of her actions.</p>
                </div>
            </div>

            <div class="mt-12 bg-indigo-600 text-white p-8 rounded-2xl text-center">
                <p class="text-xl italic font-light">
                    "Racine's verse achieves what seems impossible: expressing the most violent passions in the most
                    elegant language, creating beauty from tragedy."
                </p>
                <p class="text-sm mt-4 text-indigo-200">— Literary Analysis</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-indigo-700 text-white text-center py-6 mt-10 transition-all duration-500">
        <p class="text-sm mt-2 animate-fade-in">A C O S T A &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; B U B A N
            &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; M A L L O</p>
        <p class="text-sm animate-fade-in stagger-2">© 2025 Phaedra Blog | Created for Academic Purposes</p>
    </footer>

</body>

</html>