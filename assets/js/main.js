/* Grupo CNL — interacciones y animaciones (GSAP) */
(function () {
  'use strict';

  var nav = document.getElementById('nav');
  var burger = document.getElementById('burger');
  var form = document.getElementById('form');
  var year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
  if (!nav || !burger || !form) return;
  var WA_PHONE = form.getAttribute('data-wa') || '541130913102';
  var MAIL = form.getAttribute('data-mail') || 'ventas@grupocnl.com.ar';

  /* ---------- Menú mobile ---------- */
  function closeMenu() {
    nav.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Abrir menú');
  }
  burger.addEventListener('click', function () {
    var open = nav.classList.toggle('is-open');
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
  });
  document.querySelectorAll('#menu a').forEach(function (a) { a.addEventListener('click', closeMenu); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

  /* ---------- Formulario → WhatsApp / mail ---------- */
  var msg = document.getElementById('form-msg');

  function readForm() {
    var ok = true;
    var data = {};
    form.querySelectorAll('input, textarea').forEach(function (el) {
      var value = el.value.trim();
      var bad = (el.required && !value) || (el.type === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value));
      el.closest('.field').classList.toggle('is-error', bad);
      if (bad) ok = false;
      data[el.name] = value;
    });
    msg.classList.remove('is-ok');
    msg.textContent = ok ? '' : 'Revisá los campos marcados: nombre, email y consulta son obligatorios.';
    return ok ? data : null;
  }
  function compose(d) {
    var lines = ['Hola, solicito información sobre: ' + d.consulta, '', 'Nombre: ' + d.nombre];
    if (d.empresa) lines.push('Empresa: ' + d.empresa);
    lines.push('Email: ' + d.email);
    if (d.telefono) lines.push('Teléfono: ' + d.telefono);
    return lines.join('\n');
  }
  function done(text) { msg.classList.add('is-ok'); msg.textContent = text; }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var d = readForm();
    if (!d) return;
    window.open('https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(compose(d)), '_blank', 'noopener');
    done('Se abrió WhatsApp con tu consulta lista para enviar.');
  });
  document.getElementById('by-mail').addEventListener('click', function () {
    var d = readForm();
    if (!d) return;
    window.location.href = 'mailto:' + MAIL + '?subject=' + encodeURIComponent('Consulta desde la web – ' + d.nombre) + '&body=' + encodeURIComponent(compose(d));
    done('Se abrió tu programa de correo con la consulta lista para enviar.');
  });
  form.addEventListener('input', function (e) {
    var f = e.target.closest('.field');
    if (f) f.classList.remove('is-error');
  });

  /* ---------- Animaciones ---------- */
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!window.gsap || !window.ScrollTrigger) {
    window.addEventListener('scroll', function () { nav.classList.toggle('is-scrolled', window.scrollY > 40); }, { passive: true });
    return;
  }
  gsap.registerPlugin(ScrollTrigger);
  if (window.SplitText) gsap.registerPlugin(SplitText);

  // Estado del nav, progreso y link activo
  ScrollTrigger.create({ start: 40, end: 'max', onToggle: function (s) { nav.classList.toggle('is-scrolled', s.isActive); } });
  gsap.to('#progress', { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });
  var links = gsap.utils.toArray('.nav__links a');
  links.forEach(function (a) {
    var sec = document.querySelector(a.getAttribute('href'));
    if (!sec) return;
    ScrollTrigger.create({
      trigger: sec, start: 'top 45%', end: 'bottom 45%',
      onToggle: function (s) { if (s.isActive) links.forEach(function (l) { l.classList.toggle('is-active', l === a); }); }
    });
  });

  if (reduce) return;

  var ease = 'power3.out';
  var hasSplit = !!window.SplitText;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  document.documentElement.classList.add('gsap-on');

  /* Hero: entrada */
  function heroIntro() {
    var tl = gsap.timeline({ defaults: { ease: ease } });
    var title = document.getElementById('hero-title');
    if (hasSplit) {
      var split = SplitText.create(title, { type: 'lines', linesClass: 'line-in' });
      split.lines.forEach(function (line) {
        var w = document.createElement('div');
        w.className = 'line';
        line.parentNode.insertBefore(w, line);
        w.appendChild(line);
      });
      tl.from(split.lines, { yPercent: 110, rotate: 3, transformOrigin: '0% 100%', duration: 1.1, stagger: 0.1 }, 0.1);
    } else {
      tl.from(title, { y: 40, autoAlpha: 0, duration: 1 }, 0.1);
    }
    tl.from('.topbar', { yPercent: -100, duration: 0.7 }, 0)
      .from('.nav__logo, .nav__links a, .nav__cta, .nav__burger', { y: -18, autoAlpha: 0, duration: 0.6, stagger: 0.05 }, 0.1)
      .from('[data-hero]', { y: 26, autoAlpha: 0, duration: 0.9, stagger: 0.1 }, 0.35)
      .from('[data-hero-media] .frame', { clipPath: 'inset(100% 0% 0% 0%)', duration: 1.3, ease: 'power4.inOut' }, 0.15)
      .from('[data-hero-media] img', { scale: 1.3, duration: 1.8 }, 0.15)
      .from('.hero .frame__corner', { autoAlpha: 0, x: -20, y: -20, duration: 0.8 }, 1.1)
      .from('.hero__tag', { autoAlpha: 0, y: 24, scale: 0.9, duration: 0.8, ease: 'back.out(1.8)' }, 1.15)
      .from('[data-hero-card]', { autoAlpha: 0, y: 30, duration: 0.8, stagger: 0.1 }, 0.9)
      .from('.hcard__n', { scale: 0, transformOrigin: '50% 100%', duration: 0.7, stagger: 0.1, ease: 'back.out(2)' }, 1.05);

    gsap.utils.toArray('.circuit').forEach(function (p, i) {
      var len = p.getTotalLength();
      gsap.fromTo(p, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 2.4, delay: 0.3 + i * 0.25, ease: 'power2.inOut' });
    });
    // Respiración continua de la tarjeta flotante
    gsap.to('.hero__tag', { y: -8, duration: 2.4, ease: 'sine.inOut', yoyo: true, repeat: -1, delay: 2.2 });
  }

  /* Hero: parallax con scroll y con el mouse */
  gsap.to('[data-hero-media] img', { yPercent: 8, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.hero__glow', { yPercent: 25, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.hero__copy', { yPercent: -6, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  if (finePointer) {
    var hero = document.querySelector('.hero');
    var mediaX = gsap.quickTo('.hero__media', 'x', { duration: 0.9, ease: 'power3' });
    var mediaY = gsap.quickTo('.hero__media', 'y', { duration: 0.9, ease: 'power3' });
    var glowX = gsap.quickTo('.hero__glow', 'x', { duration: 1.4, ease: 'power3' });
    var gridX = gsap.quickTo('.hero__grid', 'x', { duration: 1.2, ease: 'power3' });
    var gridY = gsap.quickTo('.hero__grid', 'y', { duration: 1.2, ease: 'power3' });
    hero.addEventListener('mousemove', function (e) {
      var r = hero.getBoundingClientRect();
      var nx = (e.clientX - r.left) / r.width - 0.5;
      var ny = (e.clientY - r.top) / r.height - 0.5;
      mediaX(nx * -22); mediaY(ny * -16); glowX(nx * 60); gridX(nx * 14); gridY(ny * 14);
    });
  }

  function scrollAnims() {
    /* Títulos: líneas que suben desde una máscara */
    gsap.utils.toArray('[data-reveal]').forEach(function (el) {
      var st = { trigger: el, start: 'top 88%', once: true };
      if (hasSplit && (el.classList.contains('h2') || el.classList.contains('h3'))) {
        var sp = SplitText.create(el, { type: 'lines', mask: 'lines', linesClass: 'sl' });
        gsap.from(sp.lines, { yPercent: 115, duration: 1.1, ease: 'power4.out', stagger: 0.12, scrollTrigger: st });
      } else if (el.classList.contains('eyebrow')) {
        gsap.from(el, { x: -30, autoAlpha: 0, duration: 0.8, ease: ease, scrollTrigger: st });
        gsap.from(el.querySelector('.eyebrow__dot'), { scaleX: 0, transformOrigin: '0% 50%', duration: 0.9, delay: 0.2, ease: 'power4.out', scrollTrigger: st });
      } else {
        gsap.from(el, { y: 36, autoAlpha: 0, duration: 1, ease: ease, scrollTrigger: st });
      }
    });

    /* Nosotros: el párrafo se va iluminando palabra por palabra */
    var lead = document.querySelector('[data-words]');
    if (lead && hasSplit) {
      var words = SplitText.create(lead, { type: 'words' }).words;
      gsap.fromTo(words, { opacity: 0.14 }, { opacity: 1, ease: 'none', stagger: 0.08, scrollTrigger: { trigger: lead, start: 'top 82%', end: 'bottom 55%', scrub: 0.6 } });
    }

    /* Tarjetas: entran con giro 3D */
    gsap.utils.toArray('[data-stagger]').forEach(function (group) {
      gsap.set(group, { perspective: 900 });
      gsap.from(group.children, { y: 40, rotationX: -35, autoAlpha: 0, transformOrigin: '50% 0%', duration: 0.9, ease: 'power3.out', stagger: 0.09, scrollTrigger: { trigger: group, start: 'top 85%', once: true } });
    });

    /* Listas: cada fila entra al aparecer en pantalla */
    [['.spec li', 50], ['.checks li', -40]].forEach(function (cfg) {
      var rows = gsap.utils.toArray(cfg[0]);
      if (!rows.length) return;
      gsap.set(rows, { autoAlpha: 0, x: cfg[1] });
      ScrollTrigger.batch(rows, { start: 'top 92%', once: true, onEnter: function (els) { gsap.to(els, { autoAlpha: 1, x: 0, duration: 0.8, ease: ease, stagger: 0.07 }); } });
    });
    gsap.utils.toArray('.spec li span, .checks .i').forEach(function (el) {
      gsap.from(el, { scale: 0, duration: 0.6, ease: 'back.out(2.4)', scrollTrigger: { trigger: el, start: 'top 92%', once: true } });
    });

    /* Imágenes: cortina + parallax interno + esquina naranja */
    gsap.utils.toArray('[data-img]').forEach(function (frame) {
      var img = frame.querySelector('img');
      gsap.from(frame, { clipPath: 'inset(0% 0% 100% 0%)', duration: 1.3, ease: 'power4.inOut', scrollTrigger: { trigger: frame, start: 'top 82%', once: true } });
      gsap.fromTo(img, { scale: 1.18, yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true } });
      var corner = frame.parentNode.querySelector('.frame__corner');
      if (corner) gsap.from(corner, { autoAlpha: 0, scale: 0.4, duration: 0.9, delay: 0.7, ease: 'back.out(1.7)', scrollTrigger: { trigger: frame, start: 'top 82%', once: true } });
    });

    /* Contacto: la píldora crece con el scroll y los íconos saltan */
    gsap.fromTo('.ask', { scale: 0.82 }, { scale: 1, ease: 'none', scrollTrigger: { trigger: '.ask', start: 'top 95%', end: 'top 45%', scrub: 0.5 } });
    gsap.from('.data__ic', { scale: 0, rotate: -45, duration: 0.7, ease: 'back.out(2)', stagger: 0.12, scrollTrigger: { trigger: '.data', start: 'top 85%', once: true } });
    gsap.from('.form .field, .form__foot', { y: 24, autoAlpha: 0, duration: 0.7, ease: ease, stagger: 0.07, scrollTrigger: { trigger: '.form', start: 'top 80%', once: true } });
    gsap.from('.footer__logo, .footer__nav a', { y: 20, autoAlpha: 0, duration: 0.7, ease: ease, stagger: 0.05, scrollTrigger: { trigger: '.footer', start: 'top 95%', once: true } });

    ScrollTrigger.refresh();
  }

  /* Botones magnéticos y tarjetas con inclinación */
  if (finePointer) {
    gsap.utils.toArray('.btn, .wa-float, .topbar__wa').forEach(function (el) {
      var xTo = gsap.quickTo(el, 'x', { duration: 0.5, ease: 'power3' });
      var yTo = gsap.quickTo(el, 'y', { duration: 0.5, ease: 'power3' });
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        xTo((e.clientX - r.left - r.width / 2) * 0.28);
        yTo((e.clientY - r.top - r.height / 2) * 0.28);
      });
      el.addEventListener('mouseleave', function () {
        gsap.to(el, { x: 0, y: 0, duration: 0.9, ease: 'elastic.out(1, 0.4)' });
      });
    });
    gsap.utils.toArray('.split__media, .hero__media').forEach(function (el) {
      var frame = el.querySelector('.frame');
      gsap.set(el, { perspective: 900 });
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var nx = (e.clientX - r.left) / r.width - 0.5;
        var ny = (e.clientY - r.top) / r.height - 0.5;
        gsap.to(frame, { rotationY: nx * 8, rotationX: ny * -8, duration: 0.6, ease: 'power3', overwrite: 'auto' });
      });
      el.addEventListener('mouseleave', function () {
        gsap.to(frame, { rotationY: 0, rotationX: 0, duration: 1, ease: 'elastic.out(1, 0.5)', overwrite: 'auto' });
      });
    });
  }

  (document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(function () {
    heroIntro();
    scrollAnims();
  });
  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
