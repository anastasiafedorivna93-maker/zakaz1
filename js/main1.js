// Hero Slider Functionality
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slider-slide');
    const prevBtn = document.querySelector('.slider-prev');
    const nextBtn = document.querySelector('.slider-next');
    const heroBgImage = document.querySelector('.hero-bg-image');
    const mobilePhotoImg = document.querySelector('.mobile-photo-img');
    const mobilePrevBtn = document.querySelector('.mobile-slider-prev');
    const mobileNextBtn = document.querySelector('.mobile-slider-next');
    const mobileDotsContainer = document.querySelector('.mobile-slider-dots');
    let currentSlide = 0;

    // Create mobile dots
    if (mobileDotsContainer) {
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.classList.add('mobile-slider-dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
            mobileDotsContainer.appendChild(dot);
        });
    }

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        // Update hero background with the active slide's image
        const slideImg = slides[index]?.querySelector('img');
        if (slideImg) {
            if (heroBgImage) {
                heroBgImage.src = slideImg.src;
            }
            // Update mobile photo
            if (mobilePhotoImg) {
                mobilePhotoImg.src = slideImg.src;
            }
        }

        // Update mobile dots
        const dots = document.querySelectorAll('.mobile-slider-dot');
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    // Event listeners for desktop
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);

    // Event listeners for mobile
    if (mobileNextBtn) mobileNextBtn.addEventListener('click', nextSlide);
    if (mobilePrevBtn) mobilePrevBtn.addEventListener('click', prevSlide);

    // Click on slides
    slides.forEach((slide, index) => {
        slide.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });

    // Initialize with first slide
    showSlide(0);

    // Auto-play slider (optional)
    setInterval(nextSlide, 5000);
});

// Burger Menu Functionality
document.addEventListener('DOMContentLoaded', function() {
    const burgerMenu = document.querySelector('.burger-menu');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

    if (burgerMenu && mobileMenu) {
        burgerMenu.addEventListener('click', function() {
            burgerMenu.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
        });

        // Close menu when clicking a link
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                burgerMenu.classList.remove('active');
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }
});

// Reviews Gallery Functionality
document.addEventListener('DOMContentLoaded', function() {
    const galleryTrack = document.querySelector('.gallery-track');
    const gallerySlides = document.querySelectorAll('.gallery-slide');
    const prevBtn = document.querySelector('.gallery-prev');
    const nextBtn = document.querySelector('.gallery-next');
    
    if (!galleryTrack || !gallerySlides.length) return;
    
    let currentIndex = 0;
    const slideWidth = 252; // 240px + 12px gap
    const visibleSlides = Math.floor(galleryTrack.parentElement.offsetWidth / slideWidth);
    const maxIndex = Math.max(0, gallerySlides.length - visibleSlides);
    
    function updateGallery() {
        const translateX = -currentIndex * slideWidth;
        galleryTrack.style.transform = `translateX(${translateX}px)`;
        
        // Update button states
        prevBtn.style.opacity = currentIndex === 0 ? '0.5' : '1';
        nextBtn.style.opacity = currentIndex >= maxIndex ? '0.5' : '1';
    }
    
    function nextGallery() {
        if (currentIndex < maxIndex) {
            currentIndex++;
            updateGallery();
        }
    }
    
    function prevGallery() {
        if (currentIndex > 0) {
            currentIndex--;
            updateGallery();
        }
    }
    
    // Event listeners
    nextBtn.addEventListener('click', nextGallery);
    prevBtn.addEventListener('click', prevGallery);
    
    // Initialize
    updateGallery();
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const newVisibleSlides = Math.floor(galleryTrack.parentElement.offsetWidth / slideWidth);
        const newMaxIndex = Math.max(0, gallerySlides.length - newVisibleSlides);
        
        if (currentIndex > newMaxIndex) {
            currentIndex = newMaxIndex;
        }
        
        updateGallery();
    });
});

// Contact Form Functionality
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;

    const phoneInput = document.getElementById('phone');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');

    // Initialize intl-tel-input
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: 'ru',
        preferredCountries: ['ru', 'ua', 'by', 'kz', 'uz', 'tj', 'kg', 'md', 'am', 'ge', 'az', 'gb', 'de', 'pl', 'tr'],
        separateDialCode: true,
        formatAsYouType: true,
        countrySearch: true,
        i18n: {
            searchPlaceholder: 'Поиск страны...'
        },
        loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/utils.js"
    });

    // UTM params extraction
    function getUtmParams() {
        var params = new URLSearchParams(window.location.search);
        return {
            user_id: params.get('user_id') || params.get('utm_term') || '',
            source: params.get('source') || params.get('utm_source') || ''
        };
    }

    // Validation helpers
    function showError(field, message) {
        var errorEl = document.getElementById(field + '-error');
        var input = document.getElementById(field);
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.classList.add('visible');
        }
        if (input) {
            input.classList.add('error');
        }
    }

    function clearError(field) {
        var errorEl = document.getElementById(field + '-error');
        var input = document.getElementById(field);
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.classList.remove('visible');
        }
        if (input) {
            input.classList.remove('error');
        }
    }

    // Clear errors on input
    nameInput.addEventListener('input', function() { clearError('name'); });
    emailInput.addEventListener('input', function() { clearError('email'); });
    phoneInput.addEventListener('input', function() { clearError('phone'); });
    phoneInput.addEventListener('countrychange', function() { clearError('phone'); });

    function validateForm() {
        var isValid = true;

        // Name validation
        var nameVal = nameInput.value.trim();
        if (!nameVal) {
            showError('name', 'Введите ваше имя');
            isValid = false;
        } else if (nameVal.length < 2) {
            showError('name', 'Имя должно содержать минимум 2 символа');
            isValid = false;
        }

        // Phone validation via intl-tel-input
        var phoneDigits = phoneInput.value.replace(/\D/g, '');
        if (!phoneDigits) {
            showError('phone', 'Введите номер телефона');
            isValid = false;
        } else if (!iti.isValidNumber()) {
            showError('phone', 'Введите корректный номер телефона');
            isValid = false;
        }

        // Email validation
        var emailVal = emailInput.value.trim();
        var emailRegex = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;
        if (!emailVal) {
            showError('email', 'Введите e-mail');
            isValid = false;
        } else if (!emailRegex.test(emailVal)) {
            showError('email', 'Введите корректный e-mail');
            isValid = false;
        }

        return isValid;
    }

    // Get user IP
    function getUserIP() {
        return fetch('https://api.ipify.org?format=json')
            .then(function(r) { return r.json(); })
            .then(function(data) { return data.ip; })
            .catch(function() { return '0.0.0.0'; });
    }

    // Get country name from ISO code
    function getCountryName(iso2) {
        var names = {
            'ru': 'Russia', 'ua': 'Ukraine', 'by': 'Belarus', 'kz': 'Kazakhstan',
            'uz': 'Uzbekistan', 'tj': 'Tajikistan', 'kg': 'Kyrgyzstan', 'md': 'Moldova',
            'am': 'Armenia', 'ge': 'Georgia', 'az': 'Azerbaijan', 'gb': 'United Kingdom',
            'de': 'Germany', 'pl': 'Poland', 'tr': 'Turkey'
        };
        return names[iso2] || iso2.toUpperCase();
    }

    // Form submit
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (!validateForm()) return;

        var submitBtn = contactForm.querySelector('.btn-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправка...';

        var utmParams = getUtmParams();
        var fullPhone = iti.getNumber();
        var countryData = iti.getSelectedCountryData();
        var country = getCountryName(countryData.iso2);

        getUserIP().then(function(ip) {
            var payload = {
                full_name: nameInput.value.trim(),
                country: country,
                email: emailInput.value.trim(),
                landing: window.location.hostname,
                phone: fullPhone,
                user_id: utmParams.user_id,
                ip: ip,
                source: utmParams.source,
                landing_name: 'atlas',
                description: ''
            };

            console.log('%c[LEAD] Отправка данных:', 'color: #FFC107; font-weight: bold;');
            console.table(payload);

            return fetch('submit.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
        }).then(function(response) {
            console.log('%c[LEAD] Ответ сервера:', 'color: #4CAF50; font-weight: bold;', 'HTTP', response.status);
            return response.text().then(function(body) {
                console.log('%c[LEAD] Тело ответа:', 'color: #4CAF50;', body);
                window.location.href = 'thanks.php';
            });
        }).catch(function(err) {
            console.error('%c[LEAD] Ошибка отправки:', 'color: #ff4444; font-weight: bold;', err);
            window.location.href = 'thanks.php';
        });
    });
});

// Smooth scrolling for navigation links
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                // Remove active class from all nav links
                // navLinks.forEach(navLink => navLink.classList.remove('active'));
                // Add active class to clicked link
                // this.classList.add('active');
                
                // Smooth scroll to target
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Update active nav link on scroll
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('section[id]');
        const scrollPos = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    // link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        // link.classList.add('active');
                    }
                });
            }
        });
    });
});
