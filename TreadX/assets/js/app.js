(function(){
  'use strict';

  document.addEventListener('DOMContentLoaded', function(){
    if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches){ document.documentElement.classList.add('reduce-motion'); }
    /* Mobile navigation */
    const toggle=document.getElementById('menuToggle');
    const nav=document.getElementById('mainNav');
    if(toggle && nav){
      toggle.addEventListener('click',function(){
        const open=nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded',open?'true':'false');
      });
      nav.querySelectorAll('a').forEach(function(a){
        a.addEventListener('click',function(){nav.classList.remove('open');toggle.setAttribute('aria-expanded','false');});
      });
    }

    /* Scroll reveal - also show content if JS/observer is unavailable */
    const reveal=[].slice.call(document.querySelectorAll('.reveal,.stagger'));
    if('IntersectionObserver' in window){
      const io=new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){entry.target.classList.add('visible');io.unobserve(entry.target);}
        });
      },{threshold:.08});
      reveal.forEach(function(el){io.observe(el);});
      setTimeout(function(){reveal.forEach(function(el){el.classList.add('visible');});},1800);
    }else{
      reveal.forEach(function(el){el.classList.add('visible');});
    }

    /* Active navigation */
    const current=location.pathname.split('/').filter(Boolean).pop() || 'index.php';
    document.querySelectorAll('#mainNav a').forEach(function(a){
      const href=a.getAttribute('href')||'';
      if(href && !href.startsWith('#') && href.split('/').pop()===current){a.classList.add('active');}
    });

    /* Confirm buttons */
    document.querySelectorAll('[data-confirm]').forEach(function(btn){
      btn.addEventListener('click',function(e){
        if(!window.confirm(btn.dataset.confirm)) e.preventDefault();
      });
    });

    /* Global toast */
    window.treadxToast=function(message){
      const old=document.querySelector('.toast');if(old)old.remove();
      const t=document.createElement('div');t.className='toast';t.textContent=message;document.body.appendChild(t);
      setTimeout(function(){t.remove();},2600);
    };

    /* Lesson slider */
    const slides=[].slice.call(document.querySelectorAll('.learning-slides .slide'));
    const dots=document.getElementById('slideDots');
    if(slides.length && dots){
      let index=0;
      slides.forEach(function(_,n){
        const b=document.createElement('button');
        b.type='button';b.className='slide-dot'+(n===0?' active':'');
        b.setAttribute('aria-label','Lesson '+(n+1));
        b.addEventListener('click',function(){showSlide(n);});
        dots.appendChild(b);
      });
      function showSlide(n){
        index=(n+slides.length)%slides.length;
        slides.forEach(function(s,k){s.classList.toggle('active',k===index);});
        [].slice.call(dots.children).forEach(function(d,k){d.classList.toggle('active',k===index);});
      }
      const prev=document.getElementById('prevSlide'),next=document.getElementById('nextSlide');
      if(prev)prev.addEventListener('click',function(){showSlide(index-1);});
      if(next)next.addEventListener('click',function(){showSlide(index+1);});
      let timer=setInterval(function(){showSlide(index+1);},6500);
      document.addEventListener('visibilitychange',function(){if(document.hidden){clearInterval(timer);}else{timer=setInterval(function(){showSlide(index+1);},6500);}});
    }

    /* Hero slider */
    const heroSlides=[].slice.call(document.querySelectorAll('.hero-slide'));
    const heroDots=document.getElementById('heroDots');
    if(heroSlides.length && heroDots){
      let index=0;
      heroSlides.forEach(function(_,n){
        const b=document.createElement('button');b.type='button';b.className='hero-dot'+(n===0?' active':'');
        b.setAttribute('aria-label','Hero slide '+(n+1));
        b.addEventListener('click',function(){showHero(n);});heroDots.appendChild(b);
      });
      function showHero(n){
        index=(n+heroSlides.length)%heroSlides.length;
        heroSlides.forEach(function(s,k){s.classList.toggle('active',k===index);});
        [].slice.call(heroDots.children).forEach(function(d,k){d.classList.toggle('active',k===index);});
      }
      setInterval(function(){showHero(index+1);},5000);
    }
  });
})();
