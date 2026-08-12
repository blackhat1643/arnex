/* ==========================================================================
   ARNEX SOLUTIONS — Hero circuit fabric (WebGL)

   Two boards of Truchet tiles — quarter-arcs and straight buses — with vias at
   the junctions and data packets running the traces. Every tile meets the cell
   edges only at their midpoints, so however each cell's coin lands the copper
   connects to its neighbours: continuous routing with no routing logic to run.
   Raw WebGL, no library: one fullscreen triangle and a fragment shader.

   Exposes window.ATS.heroGL.init(canvas). Returns true when it has taken over
   the canvas; main.js hides the canvas when it returns false (no WebGL,
   reduced motion, or a touch device).
   ========================================================================== */

(function () {
  'use strict';

  window.ATS = window.ATS || {};

  const VERT = `
    attribute vec2 aPos;
    void main() { gl_Position = vec4(aPos, 0.0, 1.0); }
  `;

  const FRAG = `
    precision highp float;

    uniform vec2  uRes;
    uniform float uTime;
    uniform vec2  uMouse;     /* pointer in 0..1 uv, y up */
    uniform float uVel;       /* 0..1 smoothed pointer speed */
    uniform float uFade;      /* intro ramp */

    const float QUARTER = 1.5707963;

    float hash21(vec2 p) {
      p = fract(p * vec2(123.34, 345.45));
      p += dot(p, p + 34.345);
      return fract(p.x * p.y);
    }

    float noise(vec2 p) {
      vec2 i = floor(p);
      vec2 f = fract(p);
      vec2 u = f * f * (3.0 - 2.0 * f);
      return mix(mix(hash21(i), hash21(i + vec2(1.0, 0.0)), u.x),
                 mix(hash21(i + vec2(0.0, 1.0)), hash21(i + vec2(1.0, 1.0)), u.x), u.y);
    }

    /* One board of routed traces.

       lw    trace half-width, in cell units
       busP  share of cells that route straight through instead of turning
       rate  tile-lengths a packet travels per second
       out   trace = copper, node = vias, pulse/glow = light on the wire */
    void board(vec2 p, float seed, float lw, float busP, float rate, float t,
               out float trace, out float node, out float pulse, out float glow) {
      vec2 id = floor(p);
      vec2 gv = fract(p) - 0.5;

      /* Vias sit on edge midpoints, hashed by their own global position so the
         two cells sharing an edge always agree on whether one is there. */
      vec2 m = abs(gv.x) > abs(gv.y) ? vec2(sign(gv.x) * 0.5, 0.0)
                                     : vec2(0.0, sign(gv.y) * 0.5);
      float dm = length(gv - m);
      float nr = lw * 3.2;
      node = (1.0 - smoothstep(nr, nr + fwidth(dm) + 0.003, dm))
           * step(hash21((id + 0.5 + m) * 1.7 + seed), 0.17);

      float hh = hash21(id + seed);

      /* Bus tile: both centre lines, straight through. */
      float dBus = min(abs(gv.x), abs(gv.y));
      float sBus = abs(gv.x) < abs(gv.y) ? gv.y + 0.5 : gv.x + 0.5;

      /* Arc tile: quarter-arcs hugging one pair of corners; mirroring x picks
         the pair. Both variants still land on the edge midpoints. */
      vec2 av    = vec2(mix(gv.x, -gv.x, step(hh, mix(busP, 1.0, 0.5))), gv.y);
      vec2 rel   = av - vec2(sign(av.x + av.y + 1e-5)) * 0.5;
      float dArc = abs(length(rel) - 0.5);
      float sArc = fract(atan(rel.y, rel.x) / QUARTER);

      /* Selected by mix rather than a branch: fwidth() below needs its input
         defined the same way for every pixel it samples. */
      float bus = step(hh, busP);
      float d   = mix(dArc, dBus, bus);
      float s   = mix(sArc, sBus, bus);

      trace = 1.0 - smoothstep(lw, lw + fwidth(d) * 1.1 + 0.003, d);

      /* Position along the tile is a packet coordinate, so a moving window on
         it is data running the wire. Per-cell phase and direction keep the
         board busy without every trace firing in lockstep. */
      float dir = hash21(id + seed + 7.31) < 0.5 ? -1.0 : 1.0;
      float u   = fract(s * dir + t * rate + hash21(id + seed + 3.17)) - 0.5;
      pulse = exp(-u * u * 220.0) * step(hash21(id + seed + 11.7), 0.4);
      glow  = (1.0 - smoothstep(lw, lw + 0.06, d)) * pulse;
    }

    void main() {
      vec2 uv0 = (gl_FragCoord.xy - 0.5 * uRes) / uRes.y;
      vec2 asp = vec2(uRes.x / uRes.y, 1.0);
      float t  = uTime;

      /* Pointer. The board swirls around the cursor, bulges away from it, and
         the whole fabric leans that way. Swirl and bulge scale with pointer
         speed, so it reacts to how you move rather than only where you are. */
      vec2  m    = (uMouse - 0.5) * asp;
      vec2  dm   = uv0 - m;
      float infl = exp(-dot(dm, dm) * 3.2);
      float ang  = infl * (0.5 + uVel * 1.7);
      float sa   = sin(ang), ca = cos(ang);
      dm = mat2(ca, -sa, sa, ca) * dm;
      vec2 uv = m + dm + normalize(dm + 1e-5) * infl * (0.10 + uVel * 0.18);
      uv += (uMouse - 0.5) * 0.16;

      float tr1, nd1, pu1, gw1;
      board(uv * 11.0 + vec2(t * 0.03, t * 0.012), 0.0, 0.008, 0.30, 0.5, t, tr1, nd1, pu1, gw1);

      /* A second, finer board rotated off-axis: depth without a parallax rig. */
      float a = 0.62;
      mat2 rot = mat2(cos(a), -sin(a), sin(a), cos(a));
      float tr2, nd2, pu2, gw2;
      board(rot * uv * 15.0 - vec2(t * 0.018, t * 0.026), 19.7, 0.009, 0.44, 0.65, t, tr2, nd2, pu2, gw2);

      /* Blue along one diagonal, violet along the other, nudged by slow noise
         so the split never reads as a straight gradient ramp. */
      float g = smoothstep(-0.55, 0.75,
                           uv.x * 0.7 + uv.y * 0.5 + noise(uv * 0.9 + t * 0.02) * 0.5);
      vec3 accent = mix(vec3(0.145, 0.388, 0.922), vec3(0.486, 0.227, 0.929), g);

      /* Clear through the middle so the centred headline never fights the
         board, then a wide visible band before it dissolves at the frame. The
         two ramps must not meet: overlapping them cancels the field to a thin
         ring. Measured on the UNWARPED coordinate, so dragging the pointer
         never sweeps the clear zone off the type. */
      float rad  = length(uv0 * vec2(0.52, 1.0));
      float open = smoothstep(0.12, 0.56, rad);
      float edge = 1.0 - smoothstep(1.05, 1.65, rad);
      float mask = open * edge * uFade;

      float ink  = tr1 * 0.30 + nd1 * 0.66 + tr2 * 0.10 + nd2 * 0.22;
      float lit  = tr1 * pu1 * 0.90 + gw1 * 0.20 + tr2 * pu2 * 0.45 + gw2 * 0.10;

      /* A whisper of wash gives the traces something to sit on. */
      float wash = smoothstep(0.52, 1.0, noise(uv * 1.3 + vec2(t * 0.03, -t * 0.02))) * 0.05;

      gl_FragColor = vec4(accent, (ink + lit + wash) * mask);
    }
  `;

  function compile(gl, type, src) {
    const sh = gl.createShader(type);
    gl.shaderSource(sh, src);
    gl.compileShader(sh);
    if (!gl.getShaderParameter(sh, gl.COMPILE_STATUS)) {
      gl.deleteShader(sh);
      return null;
    }
    return sh;
  }

  function init(canvas) {
    if (!canvas) return false;

    const root = document.documentElement;
    if (root.classList.contains('reduced-motion')) return false;

    /* Heavy WebGL stays off touch devices and small screens, per the
       performance rules — the CSS gradient is the fallback there. */
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return false;
    if (window.innerWidth < 1024) return false;

    let gl;
    try {
      gl = canvas.getContext('webgl', { alpha: true, antialias: false, premultipliedAlpha: false, powerPreference: 'low-power' })
        || canvas.getContext('experimental-webgl', { alpha: true, antialias: false });
    } catch (e) {
      return false;
    }
    if (!gl) return false;

    /* fwidth() lives in an extension on WebGL1; without it the traces alias. */
    if (!gl.getExtension('OES_standard_derivatives')) return false;

    const vs = compile(gl, gl.VERTEX_SHADER, VERT);
    const fs = compile(gl, gl.FRAGMENT_SHADER,
      '#extension GL_OES_standard_derivatives : enable\n' + FRAG);
    if (!vs || !fs) return false;

    const prog = gl.createProgram();
    gl.attachShader(prog, vs);
    gl.attachShader(prog, fs);
    gl.linkProgram(prog);
    if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return false;
    gl.useProgram(prog);

    const buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    const aPos = gl.getAttribLocation(prog, 'aPos');
    gl.enableVertexAttribArray(aPos);
    gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 0, 0);

    const uRes   = gl.getUniformLocation(prog, 'uRes');
    const uTime  = gl.getUniformLocation(prog, 'uTime');
    const uMouse = gl.getUniformLocation(prog, 'uMouse');
    const uVel   = gl.getUniformLocation(prog, 'uVel');
    const uFade  = gl.getUniformLocation(prog, 'uFade');

    gl.enable(gl.BLEND);
    gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);

    /* Capped DPR: the shader is fill-rate bound, but the traces are hairlines,
       so unlike a smooth gradient this does need more than one device pixel. */
    const DPR = Math.min(window.devicePixelRatio || 1, 1.25);
    let raf = null;
    let start = null;
    /* x/y trail the target so the surface glides; speed decays on its own so
       the swirl relaxes when the pointer stops rather than sticking. */
    const mouse = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5, vel: 0, speed: 0 };

    function size() {
      const r = canvas.getBoundingClientRect();
      const w = Math.max(1, Math.floor(r.width * DPR));
      const h = Math.max(1, Math.floor(r.height * DPR));
      if (canvas.width !== w || canvas.height !== h) {
        canvas.width = w;
        canvas.height = h;
      }
      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.uniform2f(uRes, canvas.width, canvas.height);
    }

    function frame(now) {
      if (start === null) start = now;
      const t = (now - start) / 1000;

      mouse.x += (mouse.tx - mouse.x) * 0.10;
      mouse.y += (mouse.ty - mouse.y) * 0.10;
      mouse.vel += (mouse.speed - mouse.vel) * 0.12;
      mouse.speed *= 0.90;

      gl.uniform1f(uTime, t);
      gl.uniform2f(uMouse, mouse.x, mouse.y);
      gl.uniform1f(uVel, mouse.vel);
      gl.uniform1f(uFade, Math.min(1, t / 1.2));

      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.drawArrays(gl.TRIANGLES, 0, 3);

      raf = requestAnimationFrame(frame);
    }

    function play() { if (!raf) raf = requestAnimationFrame(frame); }
    function pause() { if (raf) { cancelAnimationFrame(raf); raf = null; } }

    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(size, 180);
    });

    window.addEventListener('pointermove', (e) => {
      const r = canvas.getBoundingClientRect();
      const nx = (e.clientX - r.left) / r.width;
      const ny = 1 - (e.clientY - r.top) / r.height;   /* y up, to match gl_FragCoord */
      mouse.speed = Math.min(1, Math.max(mouse.speed, Math.hypot(nx - mouse.tx, ny - mouse.ty) * 16));
      mouse.tx = nx;
      mouse.ty = ny;
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) pause(); else play();
    });

    /* Stop drawing once the hero has scrolled away. */
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((entries) => {
        entries.forEach((entry) => { entry.isIntersecting ? play() : pause(); });
      }, { threshold: 0 }).observe(canvas);
    }

    /* A lost context would leave a blank canvas; hide it rather than show one. */
    canvas.addEventListener('webglcontextlost', (e) => {
      e.preventDefault();
      pause();
      canvas.removeAttribute('data-hero-gl');
      canvas.style.display = 'none';
    });

    size();
    play();
    canvas.setAttribute('data-hero-gl', 'on');
    return true;
  }

  window.ATS.heroGL = { init };
})();
