/* Grupo CNL — interacciones y animaciones (GSAP) */
(function () {
  'use strict';

  var WA_PHONE = '541130913102';
  var MAIL = 'ventas@grupocnl.com.ar';
  var nav = document.getElementById('nav');
  var burger = document.getElementById('burger');
  var year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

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
  var form = document.getElementById('form');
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

  // Hero
  function heroIntro() {
    var tl = gsap.timeline({ defaults: { ease: ease } });
    var title = document.getElementById('hero-title');
    if (window.SplitText) {
      var split = SplitText.create(title, { type: 'lines', linesClass: 'line-in' });
      split.lines.forEach(function (line) {
        var w = document.createElement('div');
        w.className = 'line';
        line.parentNode.insertBefore(w, line);
        w.appendChild(line);
      });
      tl.from(split.lines, { yPercent: 110, duration: 1.1, stagger: 0.1 }, 0.1);
    } else {
      tl.from(title, { y: 40, autoAlpha: 0, duration: 1 }, 0.1);
    }
    tl.from('[data-hero]', { y: 26, autoAlpha: 0, duration: 0.9, stagger: 0.1 }, 0.35)
      .from('[data-hero-media] .frame', { clipPath: 'inset(100% 0% 0% 0%)', duration: 1.3, ease: 'power4.inOut' }, 0.15)
      .from('[data-hero-media] img', { scale: 1.3, duration: 1.8 }, 0.15)
      .from('.hero .frame__corner', { autoAlpha: 0, x: -20, y: -20, duration: 0.8 }, 1.1)
      .from('.hero__tag', { autoAlpha: 0, y: 24, scale: 0.94, duration: 0.8, ease: 'back.out(1.6)' }, 1.15)
      .from('[data-hero-card]', { autoAlpha: 0, y: 30, duration: 0.8, stagger: 0.1 }, 0.9);

    gsap.utils.toArray('.circuit').forEach(function (p, i) {
      var len = p.getTotalLength();
      gsap.fromTo(p, { strokeDasharray: len, strokeDashoffset: len }, { strokeDashoffset: 0, duration: 2.4, delay: 0.3 + i * 0.25, ease: 'power2.inOut' });
    });
  }
  (document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(heroIntro);

  // Parallax suave del hero
  gsap.to('[data-hero-media] img', { yPercent: 8, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.hero__glow', { yPercent: 25, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });

  // Reveals
  gsap.utils.toArray('[data-reveal]').forEach(function (el) {
    gsap.from(el, { y: 36, autoAlpha: 0, duration: 1, ease: ease, scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
  });
  gsap.utils.toArray('[data-stagger]').forEach(function (group) {
    gsap.from(group.children, { y: 26, autoAlpha: 0, duration: 0.7, ease: ease, stagger: 0.055, scrollTrigger: { trigger: group, start: 'top 85%', once: true } });
  });

  // Imágenes: cortina + parallax interno
  gsap.utils.toArray('[data-img]').forEach(function (frame) {
    var img = frame.querySelector('img');
    gsap.from(frame, { clipPath: 'inset(0% 0% 100% 0%)', duration: 1.3, ease: 'power4.inOut', scrollTrigger: { trigger: frame, start: 'top 82%', once: true } });
    gsap.fromTo(img, { scale: 1.18, yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
