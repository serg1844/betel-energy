/**
 * aslogistics — service-page form step navigation.
 *
 * Each service page has a 2-step form with prefixed onclick handlers:
 *   seaNext/seaPrev/seaSubmit, airNext/..., fwdNext/..., cstNext/..., delNext/delPrev/delSubmit/delSkip, insNext/insPrev/insSubmit.
 *
 * These were lost when static HTML was migrated to chte-section widgets (<script> tags stripped),
 * so we define them globally here and enqueue via child theme.
 */
(function(){
  if (typeof window.gtag_event !== 'function') {
    window.gtag_event = function(a,l){ if(window.dataLayer) window.dataLayer.push({event:a,event_label:l}); };
  }

  function $(id){ return document.getElementById(id); }
  function alertFill(){
    alert( (window.i18n && window.i18n.t && window.i18n.t('js.alert.fill_all')) || 'Будь ласка, заповніть усі поля' );
  }

  /**
   * Generic 2-step form controller.
   *   pfx    — form id prefix (sea, air, fwd, cst, del, ins)
   *   dotPfx — step-dot id prefix (sd, ad, fd, cd, d, id)
   *   gaTag  — value for gtag event labels
   *   step1  — array of required field ids (without prefix)
   *   step2  — array of required field ids (without prefix)
   */
  function wire(pfx, dotPfx, gaTag, step1, step2){
    window[pfx + 'Next'] = function(){
      for (var i=0; i<step1.length; i++) {
        var el = $(pfx + '-' + step1[i]);
        if (!el) continue;
        var v = (el.value || '').trim();
        if (!v) { alertFill(); return; }
      }
      window.gtag_event('form_step2', gaTag);
      var s1=$(pfx+'-s1'), s2=$(pfx+'-s2');
      if (s1) s1.classList.remove('active');
      if (s2) s2.classList.add('active');
      var d0=$(dotPfx+'0'), d1=$(dotPfx+'1');
      if (d0) d0.classList.replace('active','done');
      if (d1) d1.classList.add('active');
      var step=$(pfx+'-step-n'); if (step) step.textContent='2';
    };
    window[pfx + 'Prev'] = function(){
      var s1=$(pfx+'-s1'), s2=$(pfx+'-s2');
      if (s2) s2.classList.remove('active');
      if (s1) s1.classList.add('active');
      var d0=$(dotPfx+'0'), d1=$(dotPfx+'1');
      if (d1) d1.classList.remove('active');
      if (d0) d0.classList.replace('done','active');
      var step=$(pfx+'-step-n'); if (step) step.textContent='1';
    };
    window[pfx + 'Submit'] = function(){
      for (var i=0; i<step2.length; i++) {
        var el = $(pfx + '-' + step2[i]);
        if (!el) continue;
        var v = (el.value || '').trim();
        if (!v) { alertFill(); return; }
      }
      var data = {};
      step1.concat(step2).forEach(function(k){
        var el = $(pfx + '-' + k);
        if (el) data[k] = el.value;
      });
      data.service = gaTag;
      console.log('Lead:', data);
      window.gtag_event('form_submit', gaTag);
      var body=$(pfx+'-form-body'), ty=$(pfx+'-ty');
      if (body) body.style.display='none';
      if (ty) ty.classList.add('active');
    };
  }

  // Wire each service page's form — IDs mirror the source HTML exactly.
  wire('sea','sd','sea',      ['name','phone','type'],   ['direction','volume']);
  wire('air','ad','air',      ['name','phone','type'],   ['route','urgency']);
  wire('fwd','fd','forwarding',['name','phone','type'],  ['route','stage']);
  wire('cst','cd','customs',   ['name','phone','type'],  ['goods','docs']);
  wire('del','d', 'delivery',  ['name','phone','origin'],['goods','weight']);
  wire('ins','id','insurance', ['name','phone','value'], ['transport','route']);

  // delSkip — fast-track path on delivery page
  window.delSkip = function(){
    var name=$('del-name'), phone=$('del-phone');
    if (!name || !phone || !name.value.trim() || !phone.value.trim()) { alertFill(); return; }
    console.log('Lead (skip):', { name:name.value, phone:phone.value, service:'delivery' });
    window.gtag_event('form_skip','delivery');
    var body=$('del-form-body'), ty=$('del-ty');
    if (body) body.style.display='none';
    if (ty) ty.classList.add('active');
  };

  // Menu toggle (burger)
  if (typeof window.toggleMenu !== 'function') {
    window.toggleMenu = function(){
      var m=$('mMenu'), b=document.querySelector('.burger');
      if (!m) return;
      var open = m.classList.toggle('open');
      if (b) b.classList.toggle('open', open);
      m.setAttribute('aria-hidden', !open);
      document.body.style.overflow = open ? 'hidden' : '';
    };
  }
})();
