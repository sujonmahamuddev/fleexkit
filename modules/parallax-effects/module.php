<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class FleexKit_Module_Parallax {

    public function __construct() {
        // Hook into all Elementor element types
        add_action( 'elementor/element/section/section_advanced/after_section_end',   [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/column/section_advanced/after_section_end',    [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/common/_section_style/after_section_end',      [ $this, 'register_controls' ], 10, 2 );
        add_action( 'elementor/element/container/section_layout/after_section_end',   [ $this, 'register_controls' ], 10, 2 );

        add_action( 'elementor/frontend/before_render', [ $this, 'before_render' ], 10, 1 );
        add_action( 'wp_enqueue_scripts',               [ $this, 'enqueue_scripts' ] );
    }

    /* ─── Controls ──────────────────────────────────────── */

    public function register_controls( $element, $args ) {

        $element->start_controls_section(
            'fk_section_parallax',
            [
                'label' => __( 'FleexKit Parallax Effects', 'fleexkit' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        /* Master switch */
        $element->add_control(
            'fk_parallax_enable',
            [
                'label'        => __( 'Enable Parallax', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'On', 'fleexkit' ),
                'label_off'    => __( 'Off', 'fleexkit' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        /* ── TYPE ── */
        $element->add_control(
            'fk_parallax_type',
            [
                'label'     => __( 'Effect Type', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'scroll'   => __( 'Scroll Parallax', 'fleexkit' ),
                    'mouse'    => __( 'Mouse Parallax', 'fleexkit' ),
                    'tilt'     => __( 'Tilt (3D)', 'fleexkit' ),
                    'zoom'     => __( 'Scroll Zoom', 'fleexkit' ),
                    'rotate'   => __( 'Scroll Rotate', 'fleexkit' ),
                    'fade'     => __( 'Scroll Fade', 'fleexkit' ),
                    'blur'     => __( 'Scroll Blur', 'fleexkit' ),
                ],
                'default'   => 'scroll',
                'condition' => [ 'fk_parallax_enable' => 'yes' ],
            ]
        );

        /* ── SCROLL PARALLAX ── */
        $element->add_control(
            'fk_parallax_direction',
            [
                'label'     => __( 'Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'vertical'   => __( 'Vertical (Y)', 'fleexkit' ),
                    'horizontal' => __( 'Horizontal (X)', 'fleexkit' ),
                    'both'       => __( 'Both X + Y', 'fleexkit' ),
                ],
                'default'   => 'vertical',
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'scroll' ],
            ]
        );

        $element->add_control(
            'fk_parallax_speed',
            [
                'label'     => __( 'Speed', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => -10, 'max' => 10, 'step' => 0.1 ] ],
                'default'   => [ 'size' => 1.5 ],
                'condition' => [
                    'fk_parallax_enable' => 'yes',
                    'fk_parallax_type'   => [ 'scroll', 'zoom', 'rotate', 'fade', 'blur' ],
                ],
                'description' => __( 'Negative values reverse the direction.', 'fleexkit' ),
            ]
        );

        /* ── ROTATE ── */
        $element->add_control(
            'fk_parallax_rotate_dir',
            [
                'label'     => __( 'Rotation Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'cw'  => __( 'Clockwise', 'fleexkit' ),
                    'ccw' => __( 'Counter Clockwise', 'fleexkit' ),
                ],
                'default'   => 'cw',
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'rotate' ],
            ]
        );

        /* ── ZOOM ── */
        $element->add_control(
            'fk_parallax_zoom_dir',
            [
                'label'     => __( 'Zoom Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'in'  => __( 'Zoom In (grows)', 'fleexkit' ),
                    'out' => __( 'Zoom Out (shrinks)', 'fleexkit' ),
                ],
                'default'   => 'in',
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'zoom' ],
            ]
        );

        /* ── BLUR ── */
        $element->add_control(
            'fk_parallax_blur_max',
            [
                'label'     => __( 'Max Blur (px)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 0, 'max' => 30, 'step' => 1 ] ],
                'default'   => [ 'size' => 10 ],
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'blur' ],
            ]
        );

        /* ── FADE direction ── */
        $element->add_control(
            'fk_parallax_fade_dir',
            [
                'label'     => __( 'Fade Direction', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'out' => __( 'Fade Out (scroll down)', 'fleexkit' ),
                    'in'  => __( 'Fade In (scroll down)', 'fleexkit' ),
                ],
                'default'   => 'out',
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'fade' ],
            ]
        );

        /* ── MOUSE PARALLAX ── */
        $element->add_control(
            'fk_parallax_mouse_strength',
            [
                'label'     => __( 'Strength', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 1, 'max' => 100, 'step' => 1 ] ],
                'default'   => [ 'size' => 20 ],
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'mouse' ],
            ]
        );

        $element->add_control(
            'fk_parallax_mouse_invert',
            [
                'label'        => __( 'Invert Direction', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'mouse' ],
            ]
        );

        /* ── TILT ── */
        $element->add_control(
            'fk_parallax_tilt_max',
            [
                'label'     => __( 'Max Tilt Angle (deg)', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SLIDER,
                'range'     => [ 'px' => [ 'min' => 1, 'max' => 45, 'step' => 1 ] ],
                'default'   => [ 'size' => 15 ],
                'condition' => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'tilt' ],
            ]
        );

        $element->add_control(
            'fk_parallax_tilt_glare',
            [
                'label'        => __( 'Glare Effect', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => 'tilt' ],
            ]
        );

        /* ── EASING ── */
        $element->add_control(
            'fk_parallax_easing',
            [
                'label'     => __( 'Easing', 'fleexkit' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => [
                    'none'        => __( 'None (instant)', 'fleexkit' ),
                    'ease'        => __( 'Ease', 'fleexkit' ),
                    'linear'      => __( 'Linear', 'fleexkit' ),
                    'spring'      => __( 'Spring (smooth follow)', 'fleexkit' ),
                ],
                'default'   => 'spring',
                'separator' => 'before',
                'condition' => [ 'fk_parallax_enable' => 'yes' ],
            ]
        );

        /* ── OFFSET / TRIGGER ── */
        $element->add_control(
            'fk_parallax_offset',
            [
                'label'       => __( 'Viewport Offset (%)', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SLIDER,
                'range'       => [ 'px' => [ 'min' => 0, 'max' => 100, 'step' => 1 ] ],
                'default'     => [ 'size' => 0 ],
                'description' => __( 'Where in the viewport the effect starts. 0 = top, 50 = center.', 'fleexkit' ),
                'condition'   => [ 'fk_parallax_enable' => 'yes', 'fk_parallax_type' => [ 'scroll', 'zoom', 'rotate', 'fade', 'blur' ] ],
            ]
        );

        /* ── RESPONSIVE — disable on breakpoints ── */
        $element->add_control(
            'fk_parallax_disable_on',
            [
                'label'       => __( 'Disable On', 'fleexkit' ),
                'type'        => \Elementor\Controls_Manager::SELECT2,
                'multiple'    => true,
                'label_block' => true,
                'options'     => [
                    'mobile'  => __( 'Mobile', 'fleexkit' ),
                    'tablet'  => __( 'Tablet', 'fleexkit' ),
                    'desktop' => __( 'Desktop', 'fleexkit' ),
                ],
                'default'     => [ 'mobile' ],
                'separator'   => 'before',
                'condition'   => [ 'fk_parallax_enable' => 'yes' ],
            ]
        );

        /* ── OVERFLOW HIDDEN ── */
        $element->add_control(
            'fk_parallax_overflow',
            [
                'label'        => __( 'Clip Overflow (overflow: hidden)', 'fleexkit' ),
                'description'  => __( 'Enable on the parent to prevent parallax content sticking out.', 'fleexkit' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
                'condition'    => [ 'fk_parallax_enable' => 'yes' ],
            ]
        );

        $element->end_controls_section();
    }

    /* ─── Before Render ─────────────────────────────────── */

    public function before_render( $element ) {
        $settings = $element->get_settings_for_display();

        if ( empty( $settings['fk_parallax_enable'] ) || $settings['fk_parallax_enable'] !== 'yes' ) return;

        $type = $settings['fk_parallax_type'] ?? 'scroll';

        $data = [
            'type'       => $type,
            'easing'     => $settings['fk_parallax_easing'] ?? 'spring',
            'disableOn'  => $settings['fk_parallax_disable_on'] ?? [ 'mobile' ],
        ];

        switch ( $type ) {
            case 'scroll':
                $data['speed']     = $settings['fk_parallax_speed']['size'] ?? 1.5;
                $data['direction'] = $settings['fk_parallax_direction'] ?? 'vertical';
                $data['offset']    = $settings['fk_parallax_offset']['size'] ?? 0;
                break;
            case 'zoom':
                $data['speed']   = $settings['fk_parallax_speed']['size'] ?? 1.5;
                $data['zoomDir'] = $settings['fk_parallax_zoom_dir'] ?? 'in';
                $data['offset']  = $settings['fk_parallax_offset']['size'] ?? 0;
                break;
            case 'rotate':
                $data['speed']     = $settings['fk_parallax_speed']['size'] ?? 1.5;
                $data['rotateDir'] = $settings['fk_parallax_rotate_dir'] ?? 'cw';
                $data['offset']    = $settings['fk_parallax_offset']['size'] ?? 0;
                break;
            case 'fade':
                $data['speed']   = $settings['fk_parallax_speed']['size'] ?? 1.5;
                $data['fadeDir'] = $settings['fk_parallax_fade_dir'] ?? 'out';
                $data['offset']  = $settings['fk_parallax_offset']['size'] ?? 0;
                break;
            case 'blur':
                $data['speed']   = $settings['fk_parallax_speed']['size'] ?? 1.5;
                $data['blurMax'] = $settings['fk_parallax_blur_max']['size'] ?? 10;
                $data['offset']  = $settings['fk_parallax_offset']['size'] ?? 0;
                break;
            case 'mouse':
                $data['strength'] = $settings['fk_parallax_mouse_strength']['size'] ?? 20;
                $data['invert']   = ( $settings['fk_parallax_mouse_invert'] ?? '' ) === 'yes';
                break;
            case 'tilt':
                $data['tiltMax'] = $settings['fk_parallax_tilt_max']['size'] ?? 15;
                $data['glare']   = ( $settings['fk_parallax_tilt_glare'] ?? '' ) === 'yes';
                break;
        }

        $element->add_render_attribute( '_wrapper', 'class', 'fk-parallax-el' );
        $element->add_render_attribute( '_wrapper', 'data-fk-parallax', wp_json_encode( $data ) );

        if ( ( $settings['fk_parallax_overflow'] ?? '' ) === 'yes' ) {
            $element->add_render_attribute( '_wrapper', 'style', 'overflow: hidden;' );
        }
    }

    /* ─── Scripts ───────────────────────────────────────── */

    public function enqueue_scripts() {
        $js = <<<'JS'
(function(){
'use strict';

/* ── Breakpoint helpers ─────────────────────────────── */
function getDevice() {
    var w = window.innerWidth;
    if (w <= 767)  return 'mobile';
    if (w <= 1024) return 'tablet';
    return 'desktop';
}
function isDisabled(cfg) {
    var dis = cfg.disableOn || [];
    return dis.indexOf(getDevice()) !== -1;
}

/* ── RAF throttle ──────────────────────────────────── */
var ticking = false;
function requestTick(fn) {
    if (!ticking) { requestAnimationFrame(function(){ fn(); ticking = false; }); ticking = true; }
}

/* ── Spring lerp (smooth follow) ───────────────────── */
var springStates = new WeakMap();
function spring(el, targetX, targetY, targetScale, targetRot, targetOpacity, targetBlur) {
    var s = springStates.get(el) || { x:0, y:0, scale:1, rot:0, opacity:1, blur:0 };
    var t = 0.08; // spring tension
    s.x       += (targetX       - s.x)       * t;
    s.y       += (targetY       - s.y)       * t;
    s.scale   += (targetScale   - s.scale)   * t;
    s.rot     += (targetRot     - s.rot)     * t;
    s.opacity += (targetOpacity - s.opacity) * t;
    s.blur    += (targetBlur    - s.blur)    * t;
    springStates.set(el, s);
    return s;
}

/* ── Element viewport progress (0 = just entered, 1 = just left) ─── */
function getProgress(el, viewportOffset) {
    var rect     = el.getBoundingClientRect();
    var vh       = window.innerHeight;
    var start    = vh * (1 - (viewportOffset || 0) / 100);
    var end      = -rect.height;
    var current  = rect.top - start;
    var range    = end - start;
    if (range === 0) return 0;
    return Math.min(1, Math.max(0, current / range));
}

/* ── Apply transforms to element ───────────────────── */
function applyTransform(el, x, y, scale, rot, opacity, blur, easing, targetX, targetY, targetScale, targetRot, targetOpacity, targetBlur) {
    var vals;
    if (easing === 'spring') {
        vals = spring(el, targetX, targetY, targetScale, targetRot, targetOpacity, targetBlur);
        // Keep animating if not settled
        var settled = (
            Math.abs(vals.x - targetX)       < 0.01 &&
            Math.abs(vals.y - targetY)       < 0.01 &&
            Math.abs(vals.scale - targetScale) < 0.001 &&
            Math.abs(vals.rot - targetRot)   < 0.01
        );
        if (!settled) requestAnimationFrame(function(){ tick(); });
        x = vals.x; y = vals.y; scale = vals.scale; rot = vals.rot;
        opacity = vals.opacity; blur = vals.blur;
    }

    var transforms = [];
    if (x !== 0 || y !== 0)   transforms.push('translate(' + x.toFixed(2) + 'px, ' + y.toFixed(2) + 'px)');
    if (scale !== 1)            transforms.push('scale(' + scale.toFixed(4) + ')');
    if (rot !== 0)              transforms.push('rotate(' + rot.toFixed(2) + 'deg)');
    if (transforms.length)      el.style.transform = transforms.join(' ');
    if (opacity !== null)       el.style.opacity = opacity.toFixed(3);
    if (blur !== null && blur >= 0) el.style.filter = blur > 0.01 ? 'blur(' + blur.toFixed(2) + 'px)' : '';
}

/* ── Collect all parallax elements ─────────────────── */
var elements = [];

function collectElements() {
    elements = [];
    document.querySelectorAll('.fk-parallax-el').forEach(function(el) {
        var raw = el.getAttribute('data-fk-parallax');
        if (!raw) return;
        try {
            var cfg = JSON.parse(raw);
            elements.push({ el: el, cfg: cfg });
        } catch(e){}
    });
}

/* ── Mouse tracking state ───────────────────────────── */
var mouseX = 0, mouseY = 0;
document.addEventListener('mousemove', function(e) {
    mouseX = e.clientX; mouseY = e.clientY;
});

/* ── Tilt effect (per-element mouse) ────────────────── */
function setupTilt(item) {
    var el  = item.el;
    var cfg = item.cfg;
    var max = cfg.tiltMax || 15;

    // Create glare element
    var glareEl = null;
    if (cfg.glare) {
        glareEl = document.createElement('div');
        glareEl.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;border-radius:inherit;overflow:hidden;';
        var glareInner = document.createElement('div');
        glareInner.className = 'fk-tilt-glare';
        glareInner.style.cssText = 'position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:linear-gradient(0deg,rgba(255,255,255,0) 0%,rgba(255,255,255,0.15) 100%);opacity:0;transform:rotate(180deg);pointer-events:none;transition:opacity 0.3s;';
        glareEl.appendChild(glareInner);
        // Prepend so it's behind content
        if (el.style.position !== 'absolute' && el.style.position !== 'fixed') {
            el.style.position = el.style.position || 'relative';
        }
        el.appendChild(glareEl);
        item.glareInner = glareInner;
    }

    el.style.transformStyle   = 'preserve-3d';
    el.style.transition        = 'transform 0.15s ease';
    el.style.willChange        = 'transform';

    el.addEventListener('mousemove', function(e) {
        if (isDisabled(cfg)) return;
        var rect   = el.getBoundingClientRect();
        var cx     = rect.left + rect.width  / 2;
        var cy     = rect.top  + rect.height / 2;
        var percentX = (e.clientX - cx) / (rect.width  / 2);
        var percentY = (e.clientY - cy) / (rect.height / 2);
        var rotY   =  percentX * max;
        var rotX   = -percentY * max;
        el.style.transform = 'perspective(1000px) rotateX(' + rotX + 'deg) rotateY(' + rotY + 'deg)';
        if (glareEl && item.glareInner) {
            var angle = Math.atan2(percentY, percentX) * (180 / Math.PI) + 180;
            item.glareInner.style.transform = 'rotate(' + angle + 'deg)';
            item.glareInner.style.opacity   = Math.min(0.3, (Math.abs(percentX) + Math.abs(percentY)) * 0.15);
        }
    });
    el.addEventListener('mouseleave', function() {
        el.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        if (item.glareInner) item.glareInner.style.opacity = 0;
    });
}

/* ── Main scroll/mouse tick ─────────────────────────── */
function tick() {
    var scrollY = window.scrollY || window.pageYOffset;
    var vh      = window.innerHeight;

    elements.forEach(function(item) {
        var el  = item.el;
        var cfg = item.cfg;

        if (isDisabled(cfg)) {
            el.style.transform = '';
            el.style.opacity   = '';
            el.style.filter    = '';
            return;
        }

        var type    = cfg.type    || 'scroll';
        var easing  = cfg.easing  || 'spring';
        var progress = getProgress(el, cfg.offset || 0); // 0–1

        var tX = 0, tY = 0, tScale = 1, tRot = 0, tOpacity = 1, tBlur = 0;

        switch(type) {

            case 'scroll': {
                var speed = cfg.speed || 1.5;
                var dir   = cfg.direction || 'vertical';
                var rect  = el.getBoundingClientRect();
                var centerY = rect.top + rect.height / 2;
                var dist  = (centerY - vh / 2) * speed * 0.1;
                if (dir === 'vertical' || dir === 'both') tY = dist;
                if (dir === 'horizontal' || dir === 'both') tX = dist;
                break;
            }

            case 'zoom': {
                var speed   = cfg.speed   || 1.5;
                var zoomDir = cfg.zoomDir || 'in';
                var amount  = progress * speed * 0.3;
                tScale = zoomDir === 'out' ? 1 + amount : Math.max(0.3, 1 - amount + 0.3);
                break;
            }

            case 'rotate': {
                var speed     = cfg.speed     || 1.5;
                var rotateDir = cfg.rotateDir || 'cw';
                var degrees   = progress * speed * 360;
                tRot = rotateDir === 'ccw' ? -degrees : degrees;
                break;
            }

            case 'fade': {
                var speed   = cfg.speed   || 1.5;
                var fadeDir = cfg.fadeDir || 'out';
                var alpha   = Math.max(0, Math.min(1, 1 - progress * speed));
                tOpacity = fadeDir === 'in' ? 1 - alpha : alpha;
                break;
            }

            case 'blur': {
                var blurMax = cfg.blurMax || 10;
                var speed   = cfg.speed   || 1.5;
                tBlur    = Math.max(0, blurMax * progress * speed);
                tOpacity = Math.max(0, 1 - progress * speed * 0.5);
                break;
            }

            case 'mouse': {
                var strength = cfg.strength || 20;
                var invert   = cfg.invert ? -1 : 1;
                var w2 = window.innerWidth  / 2;
                var h2 = window.innerHeight / 2;
                tX = ((mouseX - w2) / w2) * strength * invert;
                tY = ((mouseY - h2) / h2) * strength * invert;
                // Will animate on mousemove, not scroll
                break;
            }
        }

        applyTransform(el, tX, tY, tScale, tRot, tOpacity >= 0 ? tOpacity : null, tBlur, easing, tX, tY, tScale, tRot, tOpacity, tBlur);
    });
}

/* ── Scroll & resize listeners ──────────────────────── */
window.addEventListener('scroll',  function() { requestTick(tick); }, { passive: true });
window.addEventListener('resize',  function() { requestTick(tick); }, { passive: true });
window.addEventListener('mousemove', function() {
    // Animate mouse-type elements on mouse move
    elements.forEach(function(item) {
        if (item.cfg.type === 'mouse' && !isDisabled(item.cfg)) requestTick(tick);
    });
}, { passive: true });

/* ── Init (supports Elementor frontend re-render) ───── */
function init() {
    collectElements();
    // Setup tilt elements (event-driven, not scroll-based)
    elements.forEach(function(item) {
        if (item.cfg.type === 'tilt') setupTilt(item);
    });
    tick();
}

// Initial run
document.addEventListener('DOMContentLoaded', init);

// Re-run after Elementor frontend scripts fire (AJAX popups, template loading, etc.)
if (window.elementorFrontend) {
    elementorFrontend.hooks.addAction('frontend/element_ready/global', function() {
        setTimeout(init, 100);
    });
}

// Also re-init on dynamic DOM changes (e.g. tabs, accordions revealing sections)
if ('MutationObserver' in window) {
    var mo = new MutationObserver(function(mutations) {
        var changed = mutations.some(function(m) {
            return Array.from(m.addedNodes).some(function(n) {
                return n.nodeType === 1 && (n.classList.contains('fk-parallax-el') || n.querySelector('.fk-parallax-el'));
            });
        });
        if (changed) setTimeout(init, 50);
    });
    mo.observe(document.body, { childList: true, subtree: true });
}

})();
JS;

        wp_add_inline_script( 'elementor-frontend', $js );
    }
}
