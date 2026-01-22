<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Carousel - Original Sizes</title>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-image: linear-gradient(45deg, #8B5CF6, #EC4899);
            font-family: 'Montserrat', sans-serif;
        }

        .spin-app {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
        }

        /* Carousel Styles */
        .spin-carousel {
            position: relative;
            width: 90vw;
            height: 80vh;
            /* Adjusted height */
            perspective: 500px;
            transform-style: preserve-3d;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Card Container Styles */
        .spin-card-container {
            position: absolute;
            max-width: 80vw;
            max-height: 80vh;
            transform: rotateY(calc(var(--offset) * 50deg)) scaleY(calc(1 + var(--abs-offset) * -0.4)) translateZ(calc(var(--abs-offset) * -30rem)) translateX(calc(var(--direction) * -5rem));
            filter: blur(calc(var(--abs-offset) * 1rem));
            transition: all 0.3s ease-out;
        }

        /* Card Styles */
        .spin-card {
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease-out;
            position: relative;
        }

        .spin-card img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: all 0.3s ease-out;
            /* box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); */
        }

        /* Active card indicator */
        .spin-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* background-color: rgba(0, 0, 0, 0.4); */
            transition: all 0.3s ease-out;
            opacity: calc(1 - var(--active));
            pointer-events: none;
        }

        /* Navigation Button Styles */
        .spin-nav {
            color: white;
            font-size: clamp(2rem, 5vmin, 5rem);
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            top: 50%;
            z-index: 2;
            cursor: pointer;
            user-select: none;
            background: unset;
            border: unset;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            width: 10vmin;
            height: 10vmin;
            padding: 0;
        }

        .spin-nav.spin-left {
            left: 2%;
            transform: translateY(-50%);
        }

        .spin-nav.spin-right {
            right: 2%;
            transform: translateY(-50%);
        }

        /* Media Queries for Responsive Design */
        @media (max-width: 768px) {
            .spin-carousel {
                height: 70vh;
                /* Reduced height for smaller screens */
            }

            .spin-nav.spin-left {
                transform: translateX(-110%) translateY(-50%);
            }

            .spin-nav.spin-right {
                transform: translateX(110%) translateY(-50%);
            }
        }

        @media (max-width: 480px) {
            .spin-card-container {
                max-width: 85vw;
                max-height: 70vh;
                /* Reduced max-height for smaller screens */
            }

            .spin-nav {
                font-size: 2rem;
            }

            .spin-nav.spin-left {
                left: 5%;
                transform: translateY(-50%);
            }

            .spin-nav.spin-right {
                right: 5%;
                transform: translateY(-50%);
            }

            .spin-card img {
                max-height: 60vh;
                /* Reduce image height for smaller screens */
            }
        }
    </style>
</head>

<body>
    <div class="spin-app">
        <div class="spin-carousel">
            <!-- Cards will be added dynamically via JavaScript -->
        </div>
    </div>

    <script>
        // Array of image URLs
        const images = [
            'https://plus.unsplash.com/premium_photo-1666900440561-94dcb6865554?q=80&w=2127&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'https://media.istockphoto.com/id/2161390438/photo/legal-liability-concept-law-books-and-magnifying-glass.jpg?s=2048x2048&w=is&k=20&c=rNwGfRcOJTz-tVNbGk2q70fZkv7qCdMG_58shcc1zyA=',
            'https://media.istockphoto.com/id/2027017228/photo/yellow-blue-red-and-green-lines-with-arrows-leading-through-different-ways-in-a-maze-choice.jpg?s=2048x2048&w=is&k=20&c=kBCuugT5pQLvnCcDy9-UgJ2jKMgqe5I_-1Y5k-zdMUg=',
            'https://images.unsplash.com/photo-1494253109108-2e30c049369b?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            'https://images.unsplash.com/photo-1481349518771-20055b2a7b24?q=80&w=2139&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        ];

        const MAX_VISIBILITY = 3;

        // Function to generate card with image
        const createCard = (imageUrl) => {
            const card = document.createElement('div');
            card.classList.add('spin-card');

            const img = document.createElement('img');
            img.src = imageUrl;
            img.alt = 'Carousel Image';

            // Preload the image to get its natural dimensions
            img.onload = function() {
                // Keep the natural aspect ratio but limit maximum size
                const aspectRatio = this.naturalWidth / this.naturalHeight;

                // If image is too tall or too wide, adjust accordingly
                if (this.naturalHeight > window.innerHeight * 0.8) {
                    const maxHeight = window.innerHeight * 0.8;
                    img.style.height = `${maxHeight}px`;
                    img.style.width = 'auto';
                } else if (this.naturalWidth > window.innerWidth * 0.8) {
                    const maxWidth = window.innerWidth * 0.8;
                    img.style.width = `${maxWidth}px`;
                    img.style.height = 'auto';
                } else {
                    // Use natural dimensions if they're reasonably sized
                    img.style.width = `${this.naturalWidth}px`;
                    img.style.height = `${this.naturalHeight}px`;
                }
            };

            card.appendChild(img);
            return card;
        };

        // Function to generate carousel and cards
        const createCarousel = () => {
            const carousel = document.querySelector('.spin-carousel');
            let active = Math.floor(images.length / 2);
            const count = images.length;

            // Create cards and card containers
            images.forEach((imageUrl, index) => {
                const cardContainer = document.createElement('div');
                cardContainer.classList.add('spin-card-container');
                cardContainer.style.setProperty('--active', index === active ? 1 : 0);
                cardContainer.style.setProperty('--offset', (active - index) / 3);
                cardContainer.style.setProperty('--direction', Math.sign(active - index));
                cardContainer.style.setProperty('--abs-offset', Math.abs(active - index) / 3);
                cardContainer.style.pointerEvents = active === index ? 'auto' : 'none';
                cardContainer.style.opacity = Math.abs(active - index) >= MAX_VISIBILITY ? '0' : '1';
                cardContainer.style.display = Math.abs(active - index) > MAX_VISIBILITY ? 'none' : 'block';

                const card = createCard(imageUrl);
                cardContainer.appendChild(card);
                carousel.appendChild(cardContainer);
            });

            // Create navigation buttons
            const leftNav = document.createElement('button');
            leftNav.classList.add('spin-nav', 'spin-left');
            leftNav.innerHTML = `&#8592;`;
            leftNav.addEventListener('click', () => {
                if (active > 0) {
                    active -= 1;
                    updateCarousel();
                }
            });

            const rightNav = document.createElement('button');
            rightNav.classList.add('spin-nav', 'spin-right');
            rightNav.innerHTML = `&#8594;`;
            rightNav.addEventListener('click', () => {
                if (active < count - 1) {
                    active += 1;
                    updateCarousel();
                }
            });

            carousel.appendChild(leftNav);
            carousel.appendChild(rightNav);

            // Function to update carousel (trigger updates on state change)
            function updateCarousel() {
                const cardContainers = carousel.querySelectorAll('.spin-card-container');
                cardContainers.forEach((cardContainer, index) => {
                    cardContainer.style.setProperty('--active', index === active ? 1 : 0);
                    cardContainer.style.setProperty('--offset', (active - index) / 3);
                    cardContainer.style.setProperty('--direction', Math.sign(active - index));
                    cardContainer.style.setProperty('--abs-offset', Math.abs(active - index) / 3);
                    cardContainer.style.pointerEvents = active === index ? 'auto' : 'none';
                    cardContainer.style.opacity = Math.abs(active - index) >= MAX_VISIBILITY ? '0' : '1';
                    cardContainer.style.display = Math.abs(active - index) > MAX_VISIBILITY ? 'none' : 'block';
                });
            }
        };

        // Initialize the carousel
        createCarousel();

        // Handle window resize to ensure responsiveness
        window.addEventListener('resize', () => {
            // Reload page on resize to recalculate image dimensions
            // This is a simple approach; a more sophisticated one would update dimensions on-the-fly
            if (window.innerWidth !== window.lastWidth) {
                window.lastWidth = window.innerWidth;

                // Find all images and update their dimensions
                const images = document.querySelectorAll('.spin-card img');
                images.forEach(img => {
                    // Only update loaded images
                    if (img.complete) {
                        const aspectRatio = img.naturalWidth / img.naturalHeight;

                        if (img.naturalHeight > window.innerHeight * 0.8) {
                            const maxHeight = window.innerHeight * 0.8;
                            img.style.height = `${maxHeight}px`;
                            img.style.width = 'auto';
                        } else if (img.naturalWidth > window.innerWidth * 0.8) {
                            const maxWidth = window.innerWidth * 0.8;
                            img.style.width = `${maxWidth}px`;
                            img.style.height = 'auto';
                        } else {
                            img.style.width = `${img.naturalWidth}px`;
                            img.style.height = `${img.naturalHeight}px`;
                        }
                    }
                });
            }
        });
    </script>
</body>

</html>