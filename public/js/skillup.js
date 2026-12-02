(() => {
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Theme Toggle (Light / Dark saved in localStorage)
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('skillup_theme') || 'light';
  if (savedTheme === 'dark') root.setAttribute('data-theme', 'dark');

  const themeBtn = document.getElementById('theme-toggle');
  if (themeBtn) {
    themeBtn.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('skillup_theme', next);
      const sun = themeBtn.querySelector('.icon-sun');
      const moon = themeBtn.querySelector('.icon-moon');
      if (sun && moon) {
        sun.style.display = next === 'dark' ? 'block' : 'none';
        moon.style.display = next === 'dark' ? 'none' : 'block';
      }
    });
    const isDark = root.getAttribute('data-theme') === 'dark';
    const sun = themeBtn.querySelector('.icon-sun');
    const moon = themeBtn.querySelector('.icon-moon');
    if (sun && moon) {
      sun.style.display = isDark ? 'block' : 'none';
      moon.style.display = isDark ? 'none' : 'block';
    }
  }

  // Mobile Menu Drawer
  const mobileBtn = document.getElementById('mobile-menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });
  }

  // 2. Shrinking Floating Navbar on Scroll
  const navWrap = document.getElementById('navbar-wrap');
  if (navWrap) {
    const onScroll = () => navWrap.classList.toggle('scrolled', window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 3. Smooth Reveal on Scroll + Counter Up
  const reveals = document.querySelectorAll('[data-reveal]');
  if (!prefersReduced && 'IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    reveals.forEach((el) => obs.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('revealed'));
  }

  document.querySelectorAll('[data-counter]').forEach((el) => {
    const target = parseInt(el.dataset.counter || '0', 10);
    const suffix = el.dataset.suffix || '';
    if (prefersReduced) {
      el.textContent = target.toLocaleString() + suffix;
      return;
    }
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const start = performance.now();
        const duration = 1100;
        const step = (now) => {
          const p = Math.min(1, (now - start) / duration);
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased).toLocaleString() + suffix;
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        obs.unobserve(el);
      });
    }, { threshold: 0.25 });
    obs.observe(el);
  });

  // 4. Interactive Particle Silhouette Canvas (Graduation Cap / Open Book)
  const pCanvas = document.getElementById('hero-particles');
  if (pCanvas && !prefersReduced) {
    const ctx = pCanvas.getContext('2d');
    let width = 0, height = 0;
    const mouse = { x: -9999, y: -9999 };
    const isMobile = window.innerWidth < 768;
    const count = isMobile ? 42 : 96;
    const particles = [];

    const resize = () => {
      width = pCanvas.width = pCanvas.offsetWidth;
      height = pCanvas.height = pCanvas.offsetHeight;
      particles.length = 0;
      const cx = width * (isMobile ? 0.5 : 0.74);
      const cy = height * 0.48;
      for (let i = 0; i < count; i++) {
        // Arrange targets in a stylized graduation cap + book silhouette
        const t = i / count;
        let tx, ty;
        if (t < 0.65) {
          // Diamond cap top
          const angle = (t / 0.65) * Math.PI * 2;
          const r = 70 + (i % 3) * 18;
          tx = cx + Math.cos(angle) * r * 1.45;
          ty = cy - 30 + Math.sin(angle) * r * 0.55;
        } else {
          // Open book curve below
          const u = ((t - 0.65) / 0.35) * 2 - 1;
          tx = cx + u * 110;
          ty = cy + 48 + Math.abs(u) * 24;
        }
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          tx, ty,
          vx: 0, vy: 0,
          r: 2 + (i % 3),
          color: i % 4 === 0 ? '#10B981' : (i % 2 === 0 ? '#6D5DF6' : '#A78BFA')
        });
      }
    };

    window.addEventListener('resize', resize);
    pCanvas.parentElement.addEventListener('mousemove', (e) => {
      const rect = pCanvas.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
    });
    pCanvas.parentElement.addEventListener('mouseleave', () => {
      mouse.x = -9999; mouse.y = -9999;
    });

    resize();
    const tick = () => {
      ctx.clearRect(0, 0, width, height);
      for (const p of particles) {
        const dx = p.x - mouse.x;
        const dy = p.y - mouse.y;
        const dist = Math.hypot(dx, dy);
        if (dist < 100 && dist > 0) {
          const force = (100 - dist) / 100;
          p.vx += (dx / dist) * force * 3.5;
          p.vy += (dy / dist) * force * 3.5;
        }
        p.vx += (p.tx - p.x) * 0.035;
        p.vy += (p.ty - p.y) * 0.035;
        p.vx *= 0.86;
        p.vy *= 0.86;
        p.x += p.vx;
        p.y += p.vy;

        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = p.color;
        ctx.globalAlpha = 0.55;
        ctx.fill();
      }
      requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  // 5. Lightweight Three.js 3D Stylized Open Book / Graduation Gem (with SVG fallback)
  const stage3d = document.getElementById('hero-3d-canvas');
  const fallback3d = document.getElementById('hero-3d-fallback');
  if (stage3d && !prefersReduced && window.THREE) {
    try {
      const renderer = new THREE.WebGLRenderer({ canvas: stage3d, alpha: true, antialias: true });
      renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
      const scene = new THREE.Scene();
      const camera = new THREE.PerspectiveCamera(42, stage3d.clientWidth / stage3d.clientHeight, 0.1, 100);
      camera.position.z = 5.2;

      const ambient = new THREE.AmbientLight(0xffffff, 0.85);
      const dir = new THREE.DirectionalLight(0xa78bfa, 1.4);
      dir.position.set(4, 6, 5);
      const rim = new THREE.DirectionalLight(0x10b981, 0.9);
      rim.position.set(-4, -3, 3);
      scene.add(ambient, dir, rim);

      const group = new THREE.Group();
      const pageMat = new THREE.MeshStandardMaterial({ color: 0x6d5df6, roughness: 0.25, metalness: 0.2 });
      const leftPage = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1.9, 0.14), pageMat);
      leftPage.position.x = -0.78;
      leftPage.rotation.y = 0.36;

      const rightPage = new THREE.Mesh(new THREE.BoxGeometry(1.5, 1.9, 0.14), new THREE.MeshStandardMaterial({ color: 0xa78bfa, roughness: 0.25, metalness: 0.2 }));
      rightPage.position.x = 0.78;
      rightPage.rotation.y = -0.36;

      const ring = new THREE.Mesh(
        new THREE.TorusGeometry(1.95, 0.05, 16, 80),
        new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.2, metalness: 0.4 })
      );
      ring.rotation.x = Math.PI / 2.6;

      group.add(leftPage, rightPage, ring);
      scene.add(group);

      let targetRx = 0.15, targetRy = 0;
      window.addEventListener('mousemove', (e) => {
        targetRy = ((e.clientX / window.innerWidth) - 0.5) * 0.85;
        targetRx = ((e.clientY / window.innerHeight) - 0.5) * 0.45 + 0.15;
      });

      const resize3d = () => {
        const w = stage3d.parentElement.clientWidth;
        const h = stage3d.parentElement.clientHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
      };
      resize3d();
      window.addEventListener('resize', resize3d);

      if (fallback3d) fallback3d.style.display = 'none';

      const animate3d = (t) => {
        group.rotation.y += ((t * 0.0005 + targetRy) - group.rotation.y) * 0.06;
        group.rotation.x += (targetRx - group.rotation.x) * 0.06;
        group.position.y = Math.sin(t * 0.002) * 0.12;
        ring.rotation.z = t * 0.0007;
        renderer.render(scene, camera);
        requestAnimationFrame(animate3d);
      };
      requestAnimationFrame(animate3d);
    } catch (_) {
      if (fallback3d) fallback3d.style.display = 'flex';
    }
  }

  // 6. Scroll-Velocity Reactive Giant Marquee
  const marqueeTrack = document.getElementById('marquee-track');
  if (marqueeTrack && !prefersReduced) {
    let offset = 0;
    let speedBoost = 0;
    let lastY = window.scrollY;

    window.addEventListener('scroll', () => {
      const delta = Math.abs(window.scrollY - lastY);
      lastY = window.scrollY;
      speedBoost = Math.min(8, speedBoost + delta * 0.12);
    }, { passive: true });

    const loopMarquee = () => {
      const half = marqueeTrack.scrollWidth / 2;
      offset -= (0.9 + speedBoost);
      speedBoost *= 0.94;
      if (half > 0 && Math.abs(offset) >= half) offset = 0;
      marqueeTrack.style.transform = `translate3d(${offset}px, 0, 0)`;
      requestAnimationFrame(loopMarquee);
    };
    requestAnimationFrame(loopMarquee);
  }

  // 7. Glassmorphism Featured Courses Carousel (Arrows + Drag + Swipe)
  const cTrack = document.getElementById('glass-carousel-track');
  if (cTrack) {
    const slides = Array.from(cTrack.querySelectorAll('.carousel-slide'));
    let activeIdx = Math.min(1, slides.length - 1);
    const updateCarousel = () => {
      if (!slides.length) return;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === activeIdx));
      const slideW = slides[0].offsetWidth + 24;
      const containerW = cTrack.parentElement.offsetWidth;
      const shift = (containerW / 2) - (slideW / 2) - (activeIdx * slideW);
      cTrack.style.transform = `translate3d(${shift}px, 0, 0)`;
      document.querySelectorAll('.carousel-dot').forEach((d, i) => {
        d.style.background = i === activeIdx ? 'var(--primary)' : 'var(--border)';
      });
    };

    const prev = document.getElementById('carousel-prev');
    const next = document.getElementById('carousel-next');
    if (prev) prev.addEventListener('click', () => { activeIdx = (activeIdx - 1 + slides.length) % slides.length; updateCarousel(); });
    if (next) next.addEventListener('click', () => { activeIdx = (activeIdx + 1) % slides.length; updateCarousel(); });

    let startX = null;
    cTrack.addEventListener('pointerdown', (e) => { startX = e.clientX; });
    window.addEventListener('pointerup', (e) => {
      if (startX === null) return;
      const diff = e.clientX - startX;
      if (Math.abs(diff) > 45) {
        activeIdx = diff < 0 ? Math.min(slides.length - 1, activeIdx + 1) : Math.max(0, activeIdx - 1);
        updateCarousel();
      }
      startX = null;
    });

    slides.forEach((s, i) => s.addEventListener('click', () => { activeIdx = i; updateCarousel(); }));
    window.addEventListener('resize', updateCarousel);
    setTimeout(updateCarousel, 50);
  }

  // 8. Micro-interactions: 3D Tilt, Magnetic Buttons, Custom Cursor, Sliding Pill Tabs
  if (!prefersReduced && window.matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('[data-tilt]').forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const r = card.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform = `perspective(700px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg) translateY(-4px)`;
      });
      card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });

    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => {
        const r = btn.getBoundingClientRect();
        const dx = (e.clientX - (r.left + r.width / 2)) * 0.18;
        const dy = (e.clientY - (r.top + r.height / 2)) * 0.18;
        btn.style.transform = `translate(${dx}px, ${dy}px)`;
      });
      btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
    });

    const cursor = document.createElement('div');
    cursor.className = 'custom-cursor';
    document.body.appendChild(cursor);
    window.addEventListener('mousemove', (e) => {
      cursor.classList.add('active');
      cursor.style.left = e.clientX + 'px';
      cursor.style.top = e.clientY + 'px';
    });
    document.querySelectorAll('a, button').forEach((el) => {
      el.addEventListener('mouseenter', () => cursor.classList.add('hovering'));
      el.addEventListener('mouseleave', () => cursor.classList.remove('hovering'));
    });
  }

  // Sliding Category Filter Pill Indicator
  const tabWrap = document.getElementById('cat-tabs');
  if (tabWrap) {
    const indicator = tabWrap.querySelector('.tab-pill-indicator');
    const btns = Array.from(tabWrap.querySelectorAll('.tab-pill-btn'));
    const moveIndicator = (btn) => {
      if (!indicator || !btn) return;
      indicator.style.width = btn.offsetWidth + 'px';
      indicator.style.transform = `translateX(${btn.offsetLeft - 6}px)`;
    };
    const active = tabWrap.querySelector('.tab-pill-btn.active') || btns[0];
    if (active) setTimeout(() => moveIndicator(active), 30);

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        btns.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        moveIndicator(btn);

        // Filter category preview cards on landing page with brief skeleton pulse
        const slug = btn.dataset.cat;
        const grid = document.getElementById('landing-courses-grid');
        if (grid) {
          grid.style.opacity = '0.55';
          setTimeout(() => {
            grid.querySelectorAll('[data-course-cat]').forEach((item) => {
              item.style.display = (slug === 'all' || item.dataset.courseCat === slug) ? '' : 'none';
            });
            grid.style.opacity = '1';
          }, 140);
        }
      });
    });
    window.addEventListener('resize', () => {
      const cur = tabWrap.querySelector('.tab-pill-btn.active');
      if (cur) moveIndicator(cur);
    });
  }
})();
