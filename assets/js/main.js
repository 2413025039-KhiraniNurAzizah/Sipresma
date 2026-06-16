// SIPRESMA-PTI - scene timeline + interactions
(function(){
  document.addEventListener('DOMContentLoaded', () => {

    /* ---- Splash hide (only show ONCE per browser session) ---- */
    const splashEl = document.getElementById('splash');
    var splashShown = false;
    try { splashShown = sessionStorage.getItem('sipresma_splash_shown') === '1'; } catch(e){}
    if (splashEl) {
      if (splashShown) {
        // Sudah pernah lihat splash: skip total
        splashEl.style.display = 'none';
      } else {
        try { sessionStorage.setItem('sipresma_splash_shown','1'); } catch(e){}
        setTimeout(() => { splashEl.style.display = 'none'; }, 3600);
      }
    }
    window.__SIPRESMA_SPLASH_SKIP = splashShown;

    /* ---- Navbar scroll state + burger ---- */
    const nav = document.querySelector('.site-nav');
    if (nav) {
      const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 60);
      onScroll();
      window.addEventListener('scroll', onScroll, {passive:true});
      const burger = nav.querySelector('.nav-burger');
      if (burger) burger.addEventListener('click', () => nav.classList.toggle('open'));
    }

    /* ---- Cinematic stage (only on home) ---- */
    const stage  = document.getElementById('stage');
    const scenes = document.querySelectorAll('.scene');
    const dots   = document.querySelectorAll('.sd');

    if (stage && scenes.length){
      let current = 0;
      let timer   = null;
      const SCENE_MS = [6000, 6000, 8000];

      function go(i){
        current = i % scenes.length;
        scenes.forEach((s, idx) => s.classList.toggle('is-active', idx === current));
        dots.forEach((d, idx) => d.classList.toggle('active', idx === current));
        schedule();
      }
      function schedule(){
        clearTimeout(timer);
        // pause auto-rotation when stage scrolled out
        const r = stage.getBoundingClientRect();
        if (r.bottom < 100) return;
        timer = setTimeout(() => go(current + 1), SCENE_MS[current]);
      }
      setTimeout(() => go(0), window.__SIPRESMA_SPLASH_SKIP ? 50 : 3700);
      window.addEventListener('scroll', schedule, {passive:true});

      dots.forEach((d, idx) => d.addEventListener('click', () => go(idx)));

      document.querySelectorAll('.pill-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
        });
      });
      document.querySelectorAll('.s3-menu li').forEach(li => {
        li.addEventListener('click', () => {
          document.querySelectorAll('.s3-menu li').forEach(x => x.classList.remove('active'));
          li.classList.add('active');
        });
      });
      document.querySelectorAll('.s3-chips .chip').forEach(c => {
        c.addEventListener('click', () => {
          document.querySelectorAll('.s3-chips .chip').forEach(x => x.classList.remove('on'));
          c.classList.add('on');
        });
      });

      // parallax
      const bigType = document.querySelector('.scene-1 .big-type');
      const floater = document.querySelector('.scene-1 .floater');
      document.addEventListener('mousemove', (e) => {
        const x = (e.clientX / window.innerWidth - 0.5);
        const y = (e.clientY / window.innerHeight - 0.5);
        if (bigType) bigType.style.transform = `translate(calc(-50% + ${x*-20}px), calc(-46% + ${y*-10}px))`;
        if (floater) floater.style.translate = `${x*18}px ${y*12}px`;
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') go(current + 1);
        if (e.key === 'ArrowLeft')  go((current - 1 + scenes.length) % scenes.length);
      });
    }

    /* ---- Reveal-on-scroll for landing blocks ---- */
    const io = ('IntersectionObserver' in window) ? new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, {threshold:.12}) : null;
    if (io){
      document.querySelectorAll('.intro-block, .features .f-card, .gallery-block, .cta-block, .panel, .ds').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity .8s ease, transform .8s ease';
        io.observe(el);
      });
      const css = document.createElement('style');
      css.textContent = '.in{opacity:1!important;transform:none!important}';
      document.head.appendChild(css);
      // mark when added later
      const mo = new MutationObserver(() => {});
      mo.observe(document.body, {attributes:true, subtree:true, attributeFilter:['class']});
    }
  });
})();
