<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Sakura
 */

$reception_background = iro_opt('reception_background');
?>
  </div><!-- #content -->
  <?php comments_template('', true); ?>
</div><!-- #page Pjax container-->
  <footer id="colophon" class="site-footer" role="contentinfo">
    <div class="site-info" theme-info="Sakurairo v<?php echo esc_html(IRO_VERSION); ?>">
      <div class="img-preload" style="display:none">
        <img alt="loading_svg" src="<?php echo esc_url(iro_opt('load_nextpage_svg')); ?>">
      </div>
      <div class="footer-content">
          <?php if (iro_opt('footer_yiyan')): ?>
            <p id="footer_yiyan" class="hitokoto"></p>
          <?php endif; ?>
          <?php if (!empty(iro_opt('footer_info', ''))): ?>
            <p class="footer_info"><?php echo iro_opt('footer_info', ''); ?></p>
          <?php endif; ?>
            <?php if (iro_opt('footer_load_occupancy', 'true')): ?>
              <p class="site-stats">
                <?php printf(
                  esc_html__('Load Time %.3f seconds | %d Query | RAM Usage %.2f MB ', 'sakurairo'),
                  timer_stop(0, 3), get_num_queries(), memory_get_peak_usage() / 1024 / 1024
                ); ?>
              </p>
          <?php endif; ?>  
		  
          <?php if (iro_opt('footer_upyun', 'true')): ?>
            <p class="cdn-provider">
              <span>本网站由</span>
              <a href="https://www.upyun.com/?utm_source=lianmeng&utm_medium=referral" target="_blank">
                <img alt="upyun-logo" src="https://s.nmxc.ltd/sakurairo_vision/@3.0/options/upyun_logo.webp" />
              </a>
              <span>提供 CDN 加速 / 云存储 服务</span>
            </p>
          <?php endif; ?>
        </div>
      
      <div class="theme-info">
          <?php if (iro_opt('footer_sakura', 'true')): ?>
            <div class="sakura-icon">
              <svg width="30px" height="30px" t="1682340134496" class="sakura-svg" viewBox="0 0 1049 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="5240">
                <path d="M525.58396628 573.34694353s268.83106938-2.62915481 309.36387092 193.24287089l-76.46458293 21.90962291 12.92667757 84.13295086a214.05701289 214.05701289 0 0 1-96.84053193-4.82011663A224.79272784 224.79272784 0 0 1 525.58396628 578.38615666z" fill="#EE9ca7" p-id="5241"></path>
                <path d="M552.75189802 512.4381922s131.45773592-233.7756732 321.63325979-170.89505575L854.2283053 418.66500728l79.31283344 30.89256828a215.59068679 215.59068679 0 0 1-52.58309388 81.50379604 224.57363215 224.57363215 0 0 1-325.35789552-14.67944718z" fill="#EE9ca7" p-id="5242"></path>
                <path d="M508.49446078 494.0341093S317.00435871 306.48774025 426.77156822 139.31731943l69.4535037 38.78003191L547.4935884 109.30113636a214.05701289 214.05701289 0 0 1 65.72886796 71.86356201 225.01182435 225.01182435 0 0 1-98.37420505 310.67844912z" fill="#EE9ca7" p-id="5243"></path>
                <path d="M473.21996809 525.58396628S242.2925454 661.64272234 109.30113636 512.4381922l55.43134521-57.18411482-53.45947909-65.72886795a213.61882069 213.61882069 0 0 1 86.32391269-43.81924506 224.79272784 224.79272784 0 0 1 274.527572 175.27698099z" fill="#EE9ca7" p-id="5244"></path>
                <path d="M481.76472043 566.55496s72.0826585 258.31445093-106.4807652 348.14390364l-40.31370582-68.13892627-78.21735252 34.17901099a212.30424328 212.30424328 0 0 1-20.15685331-94.64956933 224.57363215 224.57363215 0 0 1 241.00584894-219.09622602z" fill="#EE9ca7" p-id="5245"></path>
              </svg>
            </div>
          <?php endif; ?>
        <a href="https://github.com/mirai-mamori/Sakurairo" rel="noopener" target="_blank">Theme Sakurairo</a>
        <a href="https://docs.fuukei.org/" rel="noopener" target="_blank">by Fuukei</a>
      </div>
    </div><!-- .site-info -->
  </footer><!-- #colophon -->
  </section><!-- #section -->
  
  <button id="moblieGoTop" title="<?php esc_attr_e('Go to top', 'sakurairo'); ?>"><i class="fa-solid fa-caret-up fa-lg"></i></button>
  <button id="changskin" title="<?php esc_attr_e('Control Panel', 'sakurairo'); ?>"><i class="fa-solid fa-compass-drafting fa-lg fa-flip"></i></button>
  <!-- search start -->
  <form class="js-search search-form search-form--modal" method="get" action="<?php echo esc_url(home_url()); ?>" role="search">
    <div class="search-form__inner">
      <?php if (iro_opt('live_search')): ?>
        <div class="micro">
          <input id="search-input" class="text-input" type="search" name="s" placeholder="<?php esc_attr_e('Want to find something?', 'sakurairo'); ?>" required>
        </div>
        <div class="ins-section-wrapper">
          <a id="Ty" href="#"></a>
          <div class="ins-section-container" id="PostlistBox"></div>
        </div>
      <?php else: ?>
        <div class="micro">
          <p class="micro mb-"><?php esc_html_e('Want to find something?', 'sakurairo'); ?></p>
          <input class="text-input" type="search" name="s" placeholder="<?php esc_attr_e('Search', 'sakurairo'); ?>" required>
        </div>
      <?php endif; ?>
    </div>
    <div class="search_close"></div>
  </form>
  <!-- search end -->
<?php wp_footer(); ?>
<div class="skin-menu no-select">
  <?php if (iro_opt('sakura_widget')): ?>
    <aside id="iro-widget" class="widget-area" role="complementary">
      <div class="sakura_widget">
        <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('sakura_widget')): endif; ?>
      </div>
    </aside>
  <?php endif; ?>
  <div class="theme-controls row-container">
    <?php if (iro_opt('widget_daynight', 'true')): ?>
      <ul class="menu-list">
        <li id="white-bg" title="<?php esc_attr_e('Light Mode', 'sakurairo'); ?>">
          <i class="fa-regular fa-sun"></i>
        </li><!--Default-->
        <li id="dark-bg" title="<?php esc_attr_e('Dark Mode', 'sakurairo'); ?>">
          <i class="fa-regular fa-moon"></i>
        </li><!--Night-->
      </ul>
    <?php endif; ?>
    <?php if (array_search(1, $reception_background) !== false): ?>
      <ul class="menu-list" title="<?php esc_attr_e('Toggle Page Background Image', 'sakurairo'); ?>">
        <?php
        $bgIcons = [
          ['heart_shaped', 'fa-regular fa-heart', 'diy1-bg'],
          ['star_shaped', 'fa-regular fa-star', 'diy2-bg'],
          ['square_shaped', 'fa-brands fa-delicious', 'diy3-bg'],
          ['lemon_shaped', 'fa-regular fa-lemon', 'diy4-bg']
        ];
        
        foreach ($bgIcons as $bgIcon) {
          if ($reception_background[$bgIcon[0]] == '1') {
            echo '<li id="' . esc_attr($bgIcon[2]) . '">';
            echo '<i class="' . esc_attr($bgIcon[1]) . '"></i>';
            echo '</li>';
          }
        }
        ?>
      </ul>
    <?php endif; ?>
    <?php if (iro_opt('widget_font', 'true')): ?>  
      <div class="font-family-controls row-container">
        <button type="button" class="control-btn-serif selected" title="<?php esc_attr_e('Switch To Font A', 'sakurairo'); ?>" data-name="serif">
          <i class="fa-solid fa-font fa-lg"></i>
        </button>
        <button type="button" class="control-btn-sans-serif" title="<?php esc_attr_e('Switch To Font B', 'sakurairo'); ?>" data-name="sans-serif">
          <i class="fa-solid fa-bold fa-lg"></i>
        </button>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php if (iro_opt('aplayer_server') != 'off'): ?>
  <div id="aplayer-float" style="z-index: 100;" class="aplayer"
    data-id="<?php echo esc_attr(iro_opt('aplayer_playlistid', '')); ?>"
    data-server="<?php echo esc_attr(iro_opt('aplayer_server')); ?>"
    data-preload="<?php echo esc_attr(iro_opt('aplayer_preload')); ?>"
    data-type="playlist"
    data-fixed="true"
    data-order="<?php echo esc_attr(iro_opt('aplayer_order')); ?>"
    data-volume="<?php echo esc_attr(iro_opt('aplayer_volume', '')); ?>"
    data-theme="<?php echo esc_attr(iro_opt('theme_skin')); ?>">
  </div>
<?php endif; ?>

<?php echo iro_opt('footer_addition', ''); ?>
</body>
<?php if (iro_opt("reception_background_blur",false)): // 使用独立遮罩，防止大面积子元素fixed等定位方式失效?>
  <div class="background_blur current_blur"></div>
  <style>
    .background_blur {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 100vw;
      transition: none;
      pointer-events: none;
      z-index: 0;
    }
    .current_blur {
      -webkit-backdrop-filter: saturate(120%) blur(8px);
      backdrop-filter: saturate(120%) blur(8px);
    }
  </style>
  <?php //site wrapper会被pjax刷新导致目标丢失，所以放function?>
    <script>
      let blur_object_on_page = document.querySelector(".background_blur");
      function switch_blur_object (){
        let blur_object_at_home = document.querySelector(".site.wrapper");
        if (_iro.land_at_home) {
          blur_object_on_page.classList.remove("current_blur");
          blur_object_at_home.classList.add("current_blur");
        } else {
          blur_object_on_page.classList.add("current_blur");
          blur_object_at_home.classList.remove("current_blur");
        }
      }
      switch_blur_object();
      document.addEventListener("pjax:complete",switch_blur_object);
    </script>
<?php endif; ?>


<!-- ========== 灯箱：FLIP 缩放 / 多图翻页 / 滚轮与双指缩放 / 图片说明 ========== -->
<style>
.iro-lb{position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,.72);
  backdrop-filter:blur(2px);-webkit-backdrop-filter:blur(2px);
  display:flex;flex-direction:column;opacity:0;transition:opacity .2s ease;
  overscroll-behavior:contain;touch-action:none;user-select:none;-webkit-user-select:none}
.iro-lb.is-open{opacity:1}
.iro-lb-stage{position:relative;flex:1;display:flex;align-items:center;justify-content:center;overflow:hidden}
.iro-lb-zoom{display:flex;align-items:center;justify-content:center;will-change:transform;transform-origin:center center}
.iro-lb-img{display:block;max-width:92vw;max-height:85vh;border-radius:8px;
  box-shadow:0 10px 40px rgba(0,0,0,.5);opacity:0;will-change:transform;cursor:zoom-out;
  transform-origin:center center;backface-visibility:hidden}
.iro-lb-close{position:absolute;top:14px;right:16px;width:42px;height:42px;border:0;border-radius:50%;
  background:rgba(255,255,255,.14);color:#fff;font-size:24px;line-height:1;cursor:pointer;z-index:3}
.iro-lb-close:hover{background:rgba(255,255,255,.28)}
.iro-lb-nav{position:absolute;top:50%;transform:translateY(-50%);width:46px;height:72px;border:0;
  background:rgba(255,255,255,.10);color:#fff;font-size:24px;cursor:pointer;border-radius:10px;z-index:3;
  opacity:0;transition:opacity .2s ease,background .2s ease}
.iro-lb:hover .iro-lb-nav{opacity:1}
.iro-lb-nav:hover{background:rgba(255,255,255,.26)}
.iro-lb-prev{left:12px}.iro-lb-next{right:12px}
.iro-lb-bar{display:flex;align-items:center;justify-content:center;gap:14px;padding:10px 18px 18px;
  color:#eee;font-size:14px;min-height:46px}
.iro-lb-cap{max-width:70vw;text-align:center;opacity:.92;line-height:1.4}
.iro-lb-count{opacity:.55;white-space:nowrap;font-variant-numeric:tabular-nums}
@media (max-width:640px){.iro-lb-nav{display:none}.iro-lb-img{max-width:96vw;max-height:78vh}}
</style>
<script>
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
</script>
<!-- ========== 灯箱结束 ========== -->



<!-- Particles动效 -->
<?php if (iro_opt('particles_effects', 'true')): ?>
  <style>
    #particles-js {
      width: 100%;
      height: 100%;
      position: fixed;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
      z-index: 0;
    }
    #main-container {
      position: relative;
      z-index: 1;
    }
  </style>
  <div id="particles-js"></div>
  <script type="application/json" id="particles-js-cfg"><?php echo iro_opt('particles_json', ''); ?></script>
  <?php endif; ?>
</html>