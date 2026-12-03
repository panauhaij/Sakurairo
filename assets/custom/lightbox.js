(function () {
  if (window.__lightboxInited) return;
  window.__lightboxInited = true;

  var EXT = /\.(avif|bmp|gif|jpe?g|png|webp)$/i;
  var SCOPE = '.post-content, .entry-content, .comment-content, article, #main';
  var EASE = 'cubic-bezier(.22,.61,.36,1)';
  var st = { items: [], i: 0, scale: 1, tx: 0, ty: 0, from: null, flying: false };
  var box, stage, zoomEl, imgEl, capEl, cntEl, prevBtn, nextBtn, lastFocus, dragMoved = false;

  function rectOf(el) { var r = el.getBoundingClientRect(); return { x: r.left, y: r.top, w: r.width, h: r.height }; }

  function isImgLink(a) {
    if (!a || !a.href || a.target === '_blank') return false;
    if (a.dataset.noLightbox !== undefined) return false;
    var u; try { u = new URL(a.href, location.href); } catch (e) { return false; }
    return /^https?:$/.test(u.protocol) && EXT.test(u.pathname);
  }

  function collect(a) {
    var scope = a.closest(SCOPE) || document.body;
    var list = [].slice.call(scope.querySelectorAll('a')).filter(isImgLink);
    var seen = {}, out = [];
    list.forEach(function (l) { if (!seen[l.href]) { seen[l.href] = 1; out.push(l); } });
    if (out.indexOf(a) === -1) out.push(a);
    return out.map(function (l) {
      var im = l.querySelector('img');
      return { href: l.href, cap: (l.getAttribute('title') || (im && im.alt) || '').trim() };
    });
  }

  function apply() { zoomEl.style.transform = 'translate(' + st.tx + 'px,' + st.ty + 'px) scale(' + st.scale + ')'; }
  function resetZoom() { st.scale = 1; st.tx = 0; st.ty = 0; if (zoomEl) apply(); }

  function zoomAt(cx, cy, factor) {
    var ns = Math.min(6, Math.max(1, st.scale * factor));
    if (ns === st.scale) return;
    var r = ns / st.scale;
    st.tx = cx - (cx - st.tx) * r;
    st.ty = cy - (cy - st.ty) * r;
    st.scale = ns;
    if (st.scale === 1) { st.tx = 0; st.ty = 0; }
    apply();
  }

  // 从缩略图位置放大到居中（FLIP）
  function flyIn() {
    if (!st.from) { imgEl.style.transition = 'opacity .2s ease'; imgEl.style.opacity = '1'; return; }
    var to = rectOf(imgEl);
    if (!to.w) { imgEl.style.opacity = '1'; return; }
    var s = Math.max(0.08, Math.min(1, st.from.w / to.w));
    var dx = (st.from.x + st.from.w / 2) - (to.x + to.w / 2);
    var dy = (st.from.y + st.from.h / 2) - (to.y + to.h / 2);
    imgEl.style.transition = 'none';
    imgEl.style.opacity = '1';
    imgEl.style.transform = 'translate(' + dx + 'px,' + dy + 'px) scale(' + s + ')';
    void imgEl.offsetWidth;
    st.flying = true;
    requestAnimationFrame(function () {
      imgEl.style.transition = 'transform .34s ' + EASE;
      imgEl.style.transform = 'translate(0,0) scale(1)';
      setTimeout(function () { st.flying = false; imgEl.style.transition = ''; }, 360);
    });
  }

  function flyOut(done) {
    if (st.scale > 1.02 || !st.from) { done(); return; }
    var to = rectOf(imgEl);
    if (!to.w) { done(); return; }
    var s = Math.max(0.08, Math.min(1, st.from.w / to.w));
    var dx = (st.from.x + st.from.w / 2) - (to.x + to.w / 2);
    var dy = (st.from.y + st.from.h / 2) - (to.y + to.h / 2);
    imgEl.style.transition = 'transform .28s ' + EASE + ', opacity .2s ease';
    imgEl.style.transform = 'translate(' + dx + 'px,' + dy + 'px) scale(' + s + ')';
    imgEl.style.opacity = '0';
    setTimeout(done, 280);
  }

  function show(i, animate) {
    var n = st.items.length;
    if (!n) return;
    st.i = ((i % n) + n) % n;
    var it = st.items[st.i];
    resetZoom();
    imgEl.style.transition = 'none';
    imgEl.style.transform = 'translate(0,0) scale(1)';
    imgEl.style.opacity = '0';
    capEl.textContent = it.cap || '';
    capEl.style.display = it.cap ? '' : 'none';
    cntEl.textContent = (st.i + 1) + ' / ' + n;
    var many = n > 1;
    prevBtn.style.display = nextBtn.style.display = many ? '' : 'none';

    var loader = new Image();
    loader.onload = function () {
      imgEl.src = it.href;
      if (animate) { flyIn(); }
      else {
        imgEl.style.transition = 'opacity .18s ease, transform .18s ' + EASE;
        imgEl.style.transform = 'scale(.96)';
        imgEl.style.opacity = '1';
        requestAnimationFrame(function () { imgEl.style.transform = 'scale(1)'; });
      }
    };
    loader.onerror = function () { imgEl.src = it.href; imgEl.style.opacity = '1'; };
    loader.src = it.href;

    if (many) {
      [1, -1].forEach(function (d) { var pre = new Image(); pre.src = st.items[((st.i + d) % n + n) % n].href; });
    }
  }
  function go(d) { show(st.i + d, false); }

  function bindGestures(el) {
    var pinch = null, panS = null, swipeS = null;
    function dist(t) { var dx = t[0].clientX - t[1].clientX, dy = t[0].clientY - t[1].clientY; return Math.sqrt(dx * dx + dy * dy) || 1; }

    el.addEventListener('wheel', function (e) {
      e.preventDefault();
      var r = el.getBoundingClientRect();
      zoomAt(e.clientX - (r.left + r.width / 2), e.clientY - (r.top + r.height / 2), e.deltaY < 0 ? 1.15 : 1 / 1.15);
    }, { passive: false });

    el.addEventListener('touchstart', function (e) {
      if (e.touches.length === 2) { pinch = { d: dist(e.touches), s: st.scale }; }
      else if (e.touches.length === 1) {
        var t = e.touches[0];
        if (st.scale > 1.02) panS = { x: t.clientX, y: t.clientY, tx: st.tx, ty: st.ty };
        else swipeS = { x: t.clientX, y: t.clientY, t: Date.now() };
      }
    }, { passive: true });

    el.addEventListener('touchmove', function (e) {
      if (e.touches.length === 2 && pinch) {
        var d = dist(e.touches), ns = Math.min(6, Math.max(1, pinch.s * (d / pinch.d)));
        var mx = (e.touches[0].clientX + e.touches[1].clientX) / 2;
        var my = (e.touches[0].clientY + e.touches[1].clientY) / 2;
        var r = el.getBoundingClientRect();
        st.scale = ns; apply();
        zoomAt(mx - (r.left + r.width / 2), my - (r.top + r.height / 2), 1);
        e.preventDefault();
      } else if (e.touches.length === 1 && panS) {
        var t = e.touches[0];
        st.tx = panS.tx + (t.clientX - panS.x);
        st.ty = panS.ty + (t.clientY - panS.y);
        apply(); e.preventDefault();
      }
    }, { passive: false });

    el.addEventListener('touchend', function (e) {
      if (pinch && e.touches.length < 2) { pinch = null; if (st.scale <= 1.02) resetZoom(); }
      if (panS) panS = null;
      if (swipeS && e.changedTouches.length) {
        var t = e.changedTouches[0];
        var dx = t.clientX - swipeS.x, dy = t.clientY - swipeS.y, dt = Date.now() - swipeS.t;
        if (Math.abs(dx) > 50 && Math.abs(dy) < 80 && dt < 700) go(dx < 0 ? 1 : -1);
        swipeS = null;
      }
    }, { passive: true });

    el.addEventListener('mousedown', function (e) {
      if (st.scale <= 1) return;
      var s = { x: e.clientX, y: e.clientY, tx: st.tx, ty: st.ty };
      dragMoved = false;
      function mv(ev) { dragMoved = true; st.tx = s.tx + (ev.clientX - s.x); st.ty = s.ty + (ev.clientY - s.y); apply(); }
      function up() { document.removeEventListener('mousemove', mv); document.removeEventListener('mouseup', up); }
      document.addEventListener('mousemove', mv);
      document.addEventListener('mouseup', up);
      e.preventDefault();
    });
  }

  function build() {
    box = document.createElement('div');
    box.className = 'iro-lb';
    box.setAttribute('role', 'dialog');
    box.setAttribute('aria-modal', 'true');
    box.setAttribute('aria-label', '图片查看');
    box.tabIndex = -1;

    stage = document.createElement('div'); stage.className = 'iro-lb-stage';
    zoomEl = document.createElement('div'); zoomEl.className = 'iro-lb-zoom';
    imgEl = document.createElement('img'); imgEl.className = 'iro-lb-img'; imgEl.alt = ''; imgEl.decoding = 'async';
    zoomEl.appendChild(imgEl);
    stage.appendChild(zoomEl);

    var closeBtn = document.createElement('button');
    closeBtn.className = 'iro-lb-close'; closeBtn.type = 'button';
    closeBtn.innerHTML = '&times;'; closeBtn.setAttribute('aria-label', '关闭');
    closeBtn.addEventListener('click', function (e) { e.stopPropagation(); hide(); });

    prevBtn = document.createElement('button');
    prevBtn.className = 'iro-lb-nav iro-lb-prev'; prevBtn.type = 'button';
    prevBtn.innerHTML = '&#10094;'; prevBtn.setAttribute('aria-label', '上一张');
    prevBtn.addEventListener('click', function (e) { e.stopPropagation(); go(-1); });

    nextBtn = document.createElement('button');
    nextBtn.className = 'iro-lb-nav iro-lb-next'; nextBtn.type = 'button';
    nextBtn.innerHTML = '&#10095;'; nextBtn.setAttribute('aria-label', '下一张');
    nextBtn.addEventListener('click', function (e) { e.stopPropagation(); go(1); });

    var bar = document.createElement('div'); bar.className = 'iro-lb-bar';
    capEl = document.createElement('div'); capEl.className = 'iro-lb-cap';
    cntEl = document.createElement('div'); cntEl.className = 'iro-lb-count';
    bar.appendChild(capEl); bar.appendChild(cntEl);

    box.appendChild(stage); box.appendChild(closeBtn);
    box.appendChild(prevBtn); box.appendChild(nextBtn); box.appendChild(bar);

    box.addEventListener('click', function (e) {
      if (e.target === closeBtn || e.target === prevBtn || e.target === nextBtn) return;
      if (dragMoved) { dragMoved = false; return; }
      if (st.flying) return;
      if (st.scale > 1.02) { resetZoom(); return; }
      hide();
    });

    bindGestures(stage);
    document.body.appendChild(box);
    requestAnimationFrame(function () { box.classList.add('is-open'); });
  }

  function open(a) {
    var inner = a.querySelector('img');
    st.from = inner ? rectOf(inner) : (function () { var r = rectOf(a); return r.w > 20 ? r : null; })();
    st.items = collect(a);
    st.i = Math.max(0, st.items.findIndex(function (x) { return x.href === a.href; }));
    if (!box) build();
    else if (!box.parentNode) { document.body.appendChild(box); requestAnimationFrame(function () { box.classList.add('is-open'); }); }
    lastFocus = document.activeElement;
    document.body.style.overflow = 'hidden';
    show(st.i, true);
    box.focus();
  }

  function hide() {
    if (!box || !box.parentNode) return;
    box.classList.remove('is-open');
    flyOut(function () {
      resetZoom();
      if (box.parentNode) box.parentNode.removeChild(box);
      document.body.style.overflow = '';
      if (lastFocus && lastFocus.focus) lastFocus.focus();
      imgEl.removeAttribute('src');
    });
  }

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented) return;
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.button) return;
    var a = e.target.closest('a');
    if (!isImgLink(a)) return;
    e.preventDefault(); e.stopPropagation();
    open(a);
  }, true);

  document.addEventListener('keydown', function (e) {
    if (!box || !box.parentNode) return;
    if (e.key === 'Escape') { hide(); }
    else if (e.key === 'ArrowLeft') { go(-1); }
    else if (e.key === 'ArrowRight') { go(1); }
    else if (e.key === '+' || e.key === '=') { zoomAt(0, 0, 1.2); }
    else if (e.key === '-') { zoomAt(0, 0, 1 / 1.2); }
    else if (e.key === '0') { resetZoom(); }
  });

  document.addEventListener('pjax:complete', function () { if (box && box.parentNode) hide(); });
})();
