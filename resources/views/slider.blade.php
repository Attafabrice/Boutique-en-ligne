<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slider Auto + Manuel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Style supplémentaire pour le slider */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
        }

        .slider-wrapper {
            position: relative;
        }

        .cs-hidden {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 20px;
            scrollbar-width: none; /* Firefox */
        }

        .cs-hidden::-webkit-scrollbar {
            display: none; /* Chrome, Safari */
        }

        .item-a {
            flex: 0 0 calc(33.333% - 14px);
            scroll-snap-align: start;
            list-style: none;
        }

        .box {
            position: relative;
            width: 100%;
            height: 280px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .box:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(102,126,234,0.3);
        }

        .slide-img {
            width: 100%;
            height: 100%;
        }

        .slide-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s;
        }

        .box:hover .slide-img img {
            transform: scale(1.1);
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(102,126,234,0.2) 0%, 
                rgba(118,75,162,0.2) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .box:hover .overlay {
            opacity: 1;
        }

        /* Boutons de navigation */
        .slider-controls {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            pointer-events: none;
            z-index: 10;
        }

        .slider-btn {
            position: absolute;
            width: 45px;
            height: 45px;
            background: white;
            border: none;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            cursor: pointer;
            font-size: 24px;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            pointer-events: auto;
        }

        .slider-btn:hover {
            background: #667eea;
            color: white;
            transform: scale(1.1);
        }

        .slider-btn.prev {
            left: -20px;
        }

        .slider-btn.next {
            right: -20px;
        }

        /* Pagination */
        .slider-pagination {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
            list-style: none;
            padding: 0;
        }

        .slider-pagination li {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            cursor: pointer;
            transition: all 0.3s;
        }

        .slider-pagination li.active {
            background: #667eea;
            transform: scale(1.2);
            width: 25px;
            border-radius: 12px;
        }

        .slider-pagination li:hover {
            background: #764ba2;
        }

        @media (max-width: 992px) {
            .item-a { flex: 0 0 calc(50% - 10px); }
            .box { height: 240px; }
        }

        @media (max-width: 576px) {
            .item-a { flex: 0 0 calc(100% - 0px); }
            .box { height: 200px; }
            .slider-btn { width: 35px; height: 35px; font-size: 18px; }
            .slider-btn.prev { left: 10px; }
            .slider-btn.next { right: 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- <h2 class="section-title">Nos Collections</h2> --}}
        
        <div class="slider-wrapper">
            <ul id="autoWidth" class="cs-hidden">
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/1.jpeg') }}" alt="Slide 1">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/5.jpeg') }}" alt="Slide 2">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/22.jpeg') }}" alt="Slide 3">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/18.png') }}" alt="Slide 4">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/15.png') }}" alt="Slide 5">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/14.jfif') }}" alt="Slide 6">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/24.jfif') }}" alt="Slide 7">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/21.png') }}" alt="Slide 8">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/25.png') }}" alt="Slide 8">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
                      <li class="item-a">
                    <div class="box">
                        <div class="slide-img">
                            <img src="{{ asset('img/slider/17.jpeg') }}" alt="Slide 8">
                        </div>
                        <div class="overlay"></div>
                    </div>
                </li>
            </ul>
            
            <!-- Boutons de navigation -->
            <div class="slider-controls">
                <button class="slider-btn prev" id="prevBtn">‹</button>
                <button class="slider-btn next" id="nextBtn">›</button>
            </div>
        </div>
        
        <!-- Pagination -->
        <ul class="slider-pagination" id="pagination">
            <!-- Les points seront générés par JavaScript -->
        </ul>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Éléments du slider
            const slider = document.querySelector('.cs-hidden');
            const slides = document.querySelectorAll('.item-a');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const pagination = document.getElementById('pagination');
            
            const totalSlides = slides.length;
            let currentIndex = 0;
            let autoPlayInterval;
            const slideWidth = 300 + 20; // Largeur slide + gap
            
            // Générer les points de pagination
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('li');
                if (i === 0) dot.classList.add('active');
                dot.setAttribute('data-index', i);
                pagination.appendChild(dot);
            }
            
            const dots = document.querySelectorAll('.slider-pagination li');
            
            // Fonction pour mettre à jour les points actifs
            function updateActiveDot() {
                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }
            
            // Fonction pour aller à un slide spécifique
            function goToSlide(index) {
                if (index < 0) {
                    index = totalSlides - 1;
                } else if (index >= totalSlides) {
                    index = 0;
                }
                
                currentIndex = index;
                
                slider.scrollTo({
                    left: currentIndex * slideWidth,
                    behavior: 'smooth'
                });
                
                updateActiveDot();
            }
            
            // Fonction pour le slide suivant
            function nextSlide() {
                goToSlide(currentIndex + 1);
            }
            
            // Fonction pour le slide précédent
            function prevSlide() {
                goToSlide(currentIndex - 1);
            }
            
            // Démarrer le défilement automatique
            function startAutoPlay() {
                autoPlayInterval = setInterval(nextSlide, 3000); // Change toutes les 3 secondes
            }
            
            // Arrêter le défilement automatique (temporairement)
            function pauseAutoPlay() {
                clearInterval(autoPlayInterval);
            }
            
            // Réinitialiser le défilement automatique
            function resetAutoPlay() {
                pauseAutoPlay();
                startAutoPlay();
            }
            
            // Event listeners pour les boutons
            prevBtn.addEventListener('click', function() {
                prevSlide();
                resetAutoPlay(); // Réinitialise le timer après action manuelle
            });
            
            nextBtn.addEventListener('click', function() {
                nextSlide();
                resetAutoPlay(); // Réinitialise le timer après action manuelle
            });
            
            // Event listeners pour les points
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    goToSlide(index);
                    resetAutoPlay(); // Réinitialise le timer après action manuelle
                });
            });
            
            // Détecter le slide actif au scroll
            slider.addEventListener('scroll', function() {
                const scrollPosition = slider.scrollLeft;
                const newIndex = Math.round(scrollPosition / slideWidth);
                
                if (newIndex !== currentIndex && newIndex >= 0 && newIndex < totalSlides) {
                    currentIndex = newIndex;
                    updateActiveDot();
                }
            });
            
            // Pause auto quand la souris est sur le slider
            slider.addEventListener('mouseenter', pauseAutoPlay);
            
            // Reprendre auto quand la souris quitte le slider
            slider.addEventListener('mouseleave', startAutoPlay);
            
            // Démarrer le défilement automatique
            startAutoPlay();
            
            // Ajuster la largeur des slides au redimensionnement
            window.addEventListener('resize', function() {
                // Recalculer la largeur si nécessaire
                location.reload(); // Option simple, ou recalculez slideWidth
            });
        });
    </script>
</body>
</html>