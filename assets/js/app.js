(function(){
  'use strict';

  window.toggleNav = function(){
    const nav = document.getElementById('navLinks');
    const btn = document.querySelector('.menu-toggle');
    if(!nav) return;
    const isOpen = nav.classList.toggle('show');
    if(btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  };

  window.stepQty = function(btn, delta){
    const input = btn && btn.parentElement ? btn.parentElement.querySelector('input') : null;
    if(!input) return;
    const value = Number.parseInt(input.value || '1', 10) + delta;
    input.value = Math.max(1, Number.isFinite(value) ? value : 1);
  };

  document.addEventListener('DOMContentLoaded', function(){
    const nav = document.getElementById('navLinks');
    const toggle = document.querySelector('.menu-toggle');

    if(toggle) toggle.setAttribute('aria-expanded','false');

    document.addEventListener('click', function(e){
      if(nav && nav.classList.contains('show') && !e.target.closest('.nav') && !e.target.closest('.menu-toggle')){
        nav.classList.remove('show');
        if(toggle) toggle.setAttribute('aria-expanded','false');
      }
    });

    document.querySelectorAll('.payment-options input:checked').forEach(function(input){
      const label = input.closest('label');
      if(label) label.classList.add('selected');
    });

    document.addEventListener('change', function(e){
      const option = e.target.closest('.payment-options input');
      if(option){
        document.querySelectorAll('.payment-options label').forEach(function(label){ label.classList.remove('selected'); });
        const selected = option.closest('label');
        if(selected) selected.classList.add('selected');
      }
    });

    const revealItems = document.querySelectorAll('.food-card,.special-card,.quote,.info-card,.stat-card,.experience-card,.showcase-block');
    revealItems.forEach(function(el){ el.classList.add('reveal'); });

    if('IntersectionObserver' in window){
      const observer = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
          if(entry.isIntersecting){
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
          }
        });
      }, {rootMargin:'0px 0px -60px 0px', threshold:0.08});
      revealItems.forEach(function(el){ observer.observe(el); });
    }else{
      revealItems.forEach(function(el){ el.classList.add('show'); });
    }
  });
})();
