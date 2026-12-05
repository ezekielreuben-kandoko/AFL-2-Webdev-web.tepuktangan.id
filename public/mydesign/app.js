function initNavigation() {
    document.querySelectorAll('.nav').forEach((navigation) => {
        const toggle = navigation.querySelector('.nav__toggle');
        const menu = navigation.querySelector('.nav__menu');

        if (!toggle || !menu) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

            toggle.setAttribute('aria-expanded', String(!isExpanded));
            toggle.setAttribute('aria-label', isExpanded ? 'Buka menu navigasi' : 'Tutup menu navigasi');
            menu.classList.toggle('is-open', !isExpanded);
        });

        menu.addEventListener('click', (event) => {
            if (event.target instanceof HTMLAnchorElement) {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka menu navigasi');
                menu.classList.remove('is-open');
            }
        });
    });
}

function initHero() {
    document.querySelectorAll('.home-hero').forEach((hero) => {
        const track = hero.querySelector('.home-hero-track');
        const slides = [...hero.querySelectorAll('.home-hero-slide')];
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeSlide = 1;
        let startX = null;
        let autoAdvance;
        let loopResetTimeout;
        let isHeroVisible = true;

        if (!track || slides.length === 0) {
            return;
        }

        const createClone = (slide) => {
            const clone = slide.cloneNode(true);

            clone.setAttribute('aria-hidden', 'true');
            clone.querySelectorAll('img').forEach((image) => {
                image.alt = '';
                image.removeAttribute('fetchpriority');
            });

            return clone;
        };

        track.prepend(createClone(slides[slides.length - 1]));
        track.append(createClone(slides[0]));
        track.style.setProperty('--home-slide-index', activeSlide);

        const resetToRealSlide = () => {
            if (activeSlide !== 0 && activeSlide !== slides.length + 1) {
                return;
            }

            window.clearTimeout(loopResetTimeout);
            activeSlide = activeSlide === 0 ? slides.length : 1;
            track.style.transition = 'none';
            track.style.setProperty('--home-slide-index', activeSlide);
            void track.offsetWidth;
            track.style.transition = '';
        };

        const showSlide = (index) => {
            window.clearTimeout(loopResetTimeout);
            activeSlide = index;
            track.style.setProperty('--home-slide-index', activeSlide);

            if (reducedMotion) {
                resetToRealSlide();
            } else if (activeSlide === 0 || activeSlide === slides.length + 1) {
                loopResetTimeout = window.setTimeout(resetToRealSlide, 1200);
            }
        };

        track.addEventListener('transitionend', (event) => {
            if (event.target === track && event.propertyName === 'transform') {
                resetToRealSlide();
            }
        });

        const restartAutoAdvance = () => {
            window.clearInterval(autoAdvance);

            if (!reducedMotion && isHeroVisible) {
                autoAdvance = window.setInterval(() => {
                    if (!document.hidden) {
                        showSlide(activeSlide + 1);
                    }
                }, 5000);
            }
        };

        if ('IntersectionObserver' in window) {
            const visibilityObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    isHeroVisible = entry.isIntersecting;
                    restartAutoAdvance();
                });
            }, { threshold: 0.05 });

            visibilityObserver.observe(hero);
        }

        hero.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button, a')) {
                return;
            }

            startX = event.clientX;
        });

        hero.addEventListener('pointerup', (event) => {
            if (startX === null) {
                return;
            }

            const distance = event.clientX - startX;
            startX = null;

            if (Math.abs(distance) > 48) {
                showSlide(activeSlide + (distance < 0 ? 1 : -1));
                restartAutoAdvance();
            }
        });

        hero.addEventListener('pointercancel', () => {
            startX = null;
        });

        restartAutoAdvance();
    });
}

function initLazyImages() {
    document.querySelectorAll('.client-detail__photos').forEach((gallery) => {
        const images = [...gallery.querySelectorAll('.client-detail__photo[data-src]')];

        if (images.length === 0 || !('IntersectionObserver' in window)) {
            return;
        }

        const placeholder = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
        const loadedClass = 'is-loaded';

        gallery.classList.add('is-lazy');

        const loadImage = (image) => {
            if (image.dataset.lazyLoaded === 'true') {
                return;
            }

            image.dataset.lazyLoaded = 'true';

            const source = image.dataset.src;

            if (!source) {
                image.classList.add(loadedClass);

                return;
            }

            const reveal = () => image.classList.add(loadedClass);

            image.addEventListener('load', reveal, { once: true });
            image.addEventListener('error', reveal, { once: true });
            image.src = source;
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                loadImage(entry.target);
                observer.unobserve(entry.target);
            });
        }, {
            rootMargin: '400px 0px',
            threshold: 0.01,
        });

        images.forEach((image) => {
            if (image.complete && image.naturalWidth > 0) {
                image.classList.add(loadedClass);

                return;
            }

            image.src = placeholder;
            observer.observe(image);
        });
    });
}

function initPhotoLightbox() {
    const dialog = document.getElementById('photo-lightbox');

    if (!dialog) {
        return;
    }

    const image = dialog.querySelector('.photo-lightbox__image');
    const download = dialog.querySelector('.photo-lightbox__download');
    const close = dialog.querySelector('.photo-lightbox__close');
    const buttons = document.querySelectorAll('.client-detail__photo-button');

    if (!image || !download || !close || buttons.length === 0) {
        return;
    }

    const closeDialog = () => dialog.close();

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const preview = button.dataset.previewSrc;
            const downloadUrl = button.dataset.downloadUrl;

            if (!preview || !downloadUrl) {
                return;
            }

            const thumbnail = button.querySelector('img');

            image.src = preview;
            image.alt = thumbnail ? thumbnail.alt : '';
            download.href = downloadUrl;
            document.body.classList.add('has-photo-lightbox');
            dialog.showModal();
            close.focus();
        });
    });

    close.addEventListener('click', closeDialog);

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeDialog();
        }
    });

    dialog.addEventListener('close', () => {
        image.removeAttribute('src');
        image.alt = '';
        download.removeAttribute('href');
        document.body.classList.remove('has-photo-lightbox');
    });
}

function initInquiryForm() {
    document.querySelectorAll('.inquiry-form').forEach((form) => {
        const number = form.dataset.whatsappNumber;

        if (!number) {
            return;
        }

        const getValue = (name) => form.elements[name]?.value?.trim() ?? '';

        const getPillLabels = (name) => [...form.querySelectorAll(`input[name="${name}"]`)]
            .filter((input) => input.checked)
            .map((input) => input.nextElementSibling?.textContent.trim() || input.value);

        const formatDate = (value) => {
            if (!value) {
                return '';
            }

            const [year, month, day] = value.split('-').map(Number);

            if (!year || !month || !day) {
                return value;
            }

            return new Date(year, month - 1, day).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            });
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const vision = getValue('vision');
            const lines = ['Halo, saya ingin melakukan inquiry.', ''];

            const addLine = (label, value) => {
                if (value) {
                    lines.push(`${label}: ${value}`);
                }
            };

            addLine('Nama', getValue('name'));
            addLine('Partner / Brand', getValue('partner_or_brand'));
            addLine('Email', getValue('email'));
            addLine('WhatsApp', getValue('whatsapp'));
            addLine('Instagram', getValue('instagram'));
            addLine('Jenis Session', getPillLabels('session_types').join(', '));
            addLine('Tanggal Shoot', formatDate(getValue('shoot_date')));
            addLine('Lokasi', getValue('location'));
            if (vision) {
                lines.push('', 'Cerita / moodboard:', vision);
            }

            const url = `https://wa.me/${number}?text=${encodeURIComponent(lines.join('\n'))}`;

            try {
                await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json' },
                });
            } catch (error) {

            }

            const opened = window.open(url, '_blank');

            if (opened) {
                opened.opener = null;
            } else {
                window.location.href = url;
            }
        });
    });
}

initNavigation();
initHero();
initLazyImages();
initPhotoLightbox();
initInquiryForm();
