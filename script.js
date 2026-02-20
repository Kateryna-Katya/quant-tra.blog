document.addEventListener('DOMContentLoaded', () => {
    // 1. AOS Animations
    AOS.init({ duration: 1000, once: true });

    // 2. Hero Canvas Animation
    const initHeroAnimation = () => {
        const canvas = document.getElementById('hero-canvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let particles = [];
        let mouse = { x: null, y: null, radius: 150 };

        const resize = () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        };
        window.addEventListener('resize', resize);
        window.addEventListener('mousemove', (e) => { mouse.x = e.x; mouse.y = e.y; });
        resize();

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = (Math.random() - 0.5) * 0.8;
                this.speedY = (Math.random() - 0.5) * 0.8;
            }
            update() {
                this.x += this.speedX; this.y += this.speedY;
                if (this.x > canvas.width || this.x < 0) this.speedX *= -1;
                if (this.y > canvas.height || this.y < 0) this.speedY *= -1;
            }
            draw() {
                ctx.fillStyle = 'rgba(0, 98, 255, 0.4)';
                ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fill();
            }
        }

        const init = () => {
            particles = [];
            for (let i = 0; i < (canvas.width * canvas.height) / 9000; i++) particles.push(new Particle());
        };
        const animate = () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update(); p.draw();
                particles.forEach(p2 => {
                    let dx = p.x - p2.x, dy = p.y - p2.y, dist = Math.sqrt(dx*dx + dy*dy);
                    if (dist < 120) {
                        ctx.strokeStyle = `rgba(0, 98, 255, ${1 - dist/120})`;
                        ctx.lineWidth = 0.5; ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(p2.x, p2.y); ctx.stroke();
                    }
                });
            });
            requestAnimationFrame(animate);
        };
        init(); animate();
    };
    initHeroAnimation();

    // 3. Mobile Menu Toggle
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuLinks = document.querySelectorAll('.mobile-menu__link');

    const toggleMenu = () => {
        burger.classList.toggle('burger--active');
        mobileMenu.classList.toggle('mobile-menu--active');
        document.body.style.overflow = mobileMenu.classList.contains('mobile-menu--active') ? 'hidden' : '';
    };

    burger.addEventListener('click', toggleMenu);
    menuLinks.forEach(link => link.addEventListener('click', toggleMenu));

    // 4. Form Validation & Captcha
    const form = document.getElementById('ai-form');
    const phoneInput = document.getElementById('phone-input');
    const captchaText = document.getElementById('captcha-question');
    const captchaInput = document.getElementById('captcha-answer');
    let captchaResult;

    const generateCaptcha = () => {
        const a = Math.floor(Math.random() * 10) + 1;
        const b = Math.floor(Math.random() * 10) + 1;
        captchaResult = a + b;
        captchaText.innerText = `${a} + ${b} =`;
    };
    generateCaptcha();

    // Only numbers for phone
    phoneInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^\d+]/g, '');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const status = document.getElementById('form-status');

        if (parseInt(captchaInput.value) !== captchaResult) {
            status.innerText = "Неверный ответ капчи!";
            status.className = "form__status error";
            return;
        }

        status.innerText = "Отправка...";
        status.className = "form__status success";

        // Симуляция AJAX
        await new Promise(res => setTimeout(res, 1500));
        
        status.innerText = "Спасибо! Ваша заявка принята. Мы свяжемся с вами в течение 15 минут.";
        form.reset();
        generateCaptcha();
    });

    // 5. Cookie Popup
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieBtn = document.getElementById('cookie-accept');

    if (!localStorage.getItem('cookies-accepted')) {
        setTimeout(() => cookiePopup.style.display = 'block', 2000);
    }

    cookieBtn.addEventListener('click', () => {
        localStorage.setItem('cookies-accepted', 'true');
        cookiePopup.style.display = 'none';
    });
});