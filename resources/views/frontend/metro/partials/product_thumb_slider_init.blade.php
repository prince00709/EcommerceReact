<script>
    window.metroProductThumbSliderInit = window.metroProductThumbSliderInit || function() {
        if (window.__metroProductThumbSliderBound) return;
        window.__metroProductThumbSliderBound = true;

        function getSlideIndex(swiper) {
            var width = swiper.clientWidth || 1;
            return Math.round(swiper.scrollLeft / width);
        }

        function setActiveDot(card, index) {
            card.querySelectorAll('.product-thumb-dot').forEach(function(dot) {
                dot.classList.remove('active');
            });
            var dots = card.querySelectorAll('.product-thumb-dot');
            if (dots[index]) dots[index].classList.add('active');

            var swiper = card.querySelector('.product-thumb-swiper');
            if (swiper) {
                swiper.querySelectorAll('.product-thumb-slide').forEach(function(slide) {
                    slide.classList.remove('is-active');
                });
                var slides = swiper.querySelectorAll('.product-thumb-slide');
                if (slides[index]) slides[index].classList.add('is-active');
            }
        }

        function goToSlide(card, nextIndex) {
            var swiper = card.querySelector('.product-thumb-swiper');
            if (!swiper) return;
            var count = parseInt(swiper.getAttribute('data-slide-count') || '0', 10);
            if (!count) return;
            var index = nextIndex;
            if (index < 0) index = count - 1;
            if (index >= count) index = 0;
            swiper.scrollTo({ left: swiper.clientWidth * index, behavior: 'smooth' });
            setActiveDot(card, index);
        }

        document.addEventListener('click', function(event) {
            var prevBtn = event.target.closest('.product-thumb-nav.prev');
            var nextBtn = event.target.closest('.product-thumb-nav.next');
            var dotBtn = event.target.closest('.product-thumb-dot');
            if (!prevBtn && !nextBtn && !dotBtn) return;
            event.preventDefault();
            event.stopPropagation();
            var card = event.target.closest('.position-relative.img-cover');
            if (!card) return;
            var swiper = card.querySelector('.product-thumb-swiper');
            if (!swiper) return;
            var current = getSlideIndex(swiper);
            if (prevBtn) goToSlide(card, current - 1);
            else if (nextBtn) goToSlide(card, current + 1);
            else if (dotBtn) goToSlide(card, parseInt(dotBtn.getAttribute('data-slide-index') || '0', 10));
        });

        document.addEventListener('scroll', function(event) {
            var swiper = event.target;
            if (!swiper || !swiper.classList || !swiper.classList.contains('product-thumb-swiper')) return;
            var card = swiper.closest('.position-relative.img-cover');
            if (!card) return;
            setActiveDot(card, getSlideIndex(swiper));
        }, true);

        document.querySelectorAll('.position-relative.img-cover').forEach(function(card) {
            if (!card.querySelector('.product-thumb-swiper')) return;
            setActiveDot(card, getSlideIndex(card.querySelector('.product-thumb-swiper')));
        });
    };
    window.metroProductThumbSliderInit();
</script>
