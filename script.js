const carousel = document.getElementById('carousel');
const slides = Array.from(carousel.children);
const slideCount = slides.length;
const slideWidth = slides[0].offsetWidth;

let index = 1;
let isAnimating = false;

const cloneFirst = slides[0].cloneNode(true);
const cloneLast = slides[slideCount - 1].cloneNode(true);
carousel.appendChild(cloneFirst);
carousel.insertBefore(cloneLast, slides[0]);

const allSlides = Array.from(carousel.children);

carousel.style.transform = `translateX(-${slideWidth * index}px)`;

function moveNext() {
    if (isAnimating) return;
    isAnimating = true;
    index++;
    updatePosition();
}

function updatePosition() {
    carousel.style.transition = 'transform 4s ease';
    carousel.style.transform = `translateX(-${slideWidth * index}px)`;
}

carousel.addEventListener('transitionend', () => {
    isAnimating = false;
    if (index === allSlides.length - 1) {
        carousel.style.transition = 'none';
        index = 1;
        carousel.style.transform = `translateX(-${slideWidth * index}px)`;
    } else if (index === 0) {
        carousel.style.transition = 'none';
        index = slideCount;
        carousel.style.transform = `translateX(-${slideWidth * index}px)`;
    }
});

setInterval(moveNext, 12000);
