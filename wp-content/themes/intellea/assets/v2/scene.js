/* Intellea v2 — WebGL scenes (Three.js). Canvases declare data-scene="logo|orb|grid|ring". */
import * as THREE from './three.module.min.js';

const PAL = [new THREE.Color('#5014ae'), new THREE.Color('#7e1bb1'), new THREE.Color('#c853c8'), new THREE.Color('#f61a98')];
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const small = innerWidth < 760;
const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
addEventListener('pointermove', (e) => { pointer.tx = e.clientX / innerWidth - 0.5; pointer.ty = e.clientY / innerHeight - 0.5; }, { passive: true });

const palette = (t) => { // t in 0..1 along indigo → pink
  const s = Math.min(0.999, Math.max(0, t)) * (PAL.length - 1), i = Math.floor(s);
  return PAL[i].clone().lerp(PAL[i + 1], s - i);
};

/* ---------- shared materials ---------- */
const glossVert = `
  attribute vec3 aColor; varying vec3 vColor; varying vec3 vN; varying vec3 vV;
  void main(){ vColor=aColor; vN=normalize(normalMatrix*normal); vec4 mv=modelViewMatrix*vec4(position,1.0); vV=normalize(-mv.xyz); gl_Position=projectionMatrix*mv; }`;
const glossFrag = `
  varying vec3 vColor; varying vec3 vN; varying vec3 vV; uniform float uTime;
  void main(){
    float fres=pow(1.0-max(dot(normalize(vN),normalize(vV)),0.0),2.4);
    vec3 L=normalize(vec3(0.5,0.8,0.7)); float d=max(dot(normalize(vN),L),0.0);
    float spec=pow(max(dot(reflect(-L,normalize(vN)),normalize(vV)),0.0),24.0);
    vec3 c=vColor*(0.62+0.55*d)+spec*0.45+fres*vec3(1.0,0.72,1.0)*0.95;
    gl_FragColor=vec4(c,1.0);
  }`;
const glossMat = () => new THREE.ShaderMaterial({ vertexShader: glossVert, fragmentShader: glossFrag, uniforms: { uTime: { value: 0 } } });

/* Colour a geometry's vertices by height (top indigo → bottom pink). */
function paintByY(geo, y0, y1, invert = true) {
  const pos = geo.attributes.position, col = new Float32Array(pos.count * 3);
  for (let i = 0; i < pos.count; i++) {
    const t = (pos.getY(i) - y0) / (y1 - y0), c = palette(invert ? 1 - t : t);
    col[i * 3] = c.r; col[i * 3 + 1] = c.g; col[i * 3 + 2] = c.b;
  }
  geo.setAttribute('aColor', new THREE.BufferAttribute(col, 3));
  return geo;
}

const pointsVert = `
  attribute vec3 aColor; attribute float aSize; varying vec3 vColor; uniform float uScale; uniform float uTime;
  void main(){ vColor=aColor; vec3 p=position; p.y+=sin(uTime*0.6+position.x*1.7)*0.06;
    vec4 mv=modelViewMatrix*vec4(p,1.0); gl_PointSize=aSize*uScale*(10.0/-mv.z); gl_Position=projectionMatrix*mv; }`;
const pointsFrag = `
  varying vec3 vColor; uniform float uOpacity;
  void main(){ float d=length(gl_PointCoord-0.5); float a=smoothstep(0.5,0.0,d); if(a<0.01) discard; gl_FragColor=vec4(vColor*1.25,a*uOpacity); }`;
function makePoints(positions, colors, sizes, opacity = 0.9) {
  const g = new THREE.BufferGeometry();
  g.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  g.setAttribute('aColor', new THREE.BufferAttribute(colors, 3));
  g.setAttribute('aSize', new THREE.BufferAttribute(sizes, 1));
  const m = new THREE.ShaderMaterial({
    vertexShader: pointsVert, fragmentShader: pointsFrag, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
    uniforms: { uScale: { value: Math.min(devicePixelRatio, 2) * 3 }, uTime: { value: 0 }, uOpacity: { value: opacity } },
  });
  return new THREE.Points(g, m);
}
function shellParticles(n, r0, r1) {
  const p = new Float32Array(n * 3), c = new Float32Array(n * 3), s = new Float32Array(n);
  for (let i = 0; i < n; i++) {
    const u = Math.random() * 2 - 1, th = Math.random() * Math.PI * 2, r = r0 + Math.random() * (r1 - r0), k = Math.sqrt(1 - u * u);
    p[i * 3] = r * k * Math.cos(th); p[i * 3 + 1] = r * u; p[i * 3 + 2] = r * k * Math.sin(th);
    const col = palette(Math.random()); c[i * 3] = col.r; c[i * 3 + 1] = col.g; c[i * 3 + 2] = col.b;
    s[i] = 0.6 + Math.random() * 1.8;
  }
  return makePoints(p, c, s);
}
function glowRing(radius, tube, color, opacity = 0.55) {
  return new THREE.Mesh(new THREE.TorusGeometry(radius, tube, 12, 180), new THREE.MeshBasicMaterial({ color, transparent: true, opacity, blending: THREE.AdditiveBlending, depthWrite: false }));
}

/* ---------- the Intellea "i" mark in 3D ---------- */
function logoMark() {
  const g = new THREE.Group(), mat = glossMat(), Y0 = -2.1, Y1 = 2.2;
  const dot = new THREE.SphereGeometry(0.46, 48, 32); dot.translate(-0.05, 1.72, 0);
  const stem = new THREE.CapsuleGeometry(0.36, 1.9, 12, 32); stem.translate(-0.05, -0.15, 0);
  const leafShape = new THREE.Shape();
  leafShape.moveTo(0, 0);
  leafShape.bezierCurveTo(0.05, 1.05, 0.75, 1.85, 1.55, 2.35);
  leafShape.bezierCurveTo(1.35, 1.25, 1.0, 0.35, 0, 0);
  const leaf = new THREE.ExtrudeGeometry(leafShape, { depth: 0.34, bevelEnabled: true, bevelThickness: 0.12, bevelSize: 0.09, bevelSegments: 6, curveSegments: 48 });
  leaf.translate(0.05, -2.05, -0.17);
  [dot, stem, leaf].forEach((geo) => g.add(new THREE.Mesh(paintByY(geo, Y0, Y1), mat)));
  g.userData.mat = mat;
  return g;
}

/* ---------- scene builders ---------- */
const builders = {
  logo(scene, camera, w) {
    const group = new THREE.Group(); scene.add(group);
    const mark = logoMark(); group.add(mark);
    const r1 = glowRing(2.9, 0.012, 0xc853c8); r1.rotation.x = 1.25; group.add(r1);
    const r2 = glowRing(3.5, 0.008, 0x7e1bb1, 0.45); r2.rotation.set(1.0, 0.4, 0); group.add(r2);
    const r3 = glowRing(2.3, 0.01, 0xf61a98, 0.4); r3.rotation.set(1.7, -0.5, 0); group.add(r3);
    const dust = shellParticles(small ? 900 : 2200, 3.2, 7.5); scene.add(dust);
    const core = shellParticles(small ? 160 : 360, 2.6, 3.0); core.material.uniforms.uOpacity.value = 1; group.add(core);
    const place = (aspect, h = 800) => { const wide = aspect > 1.15; const k = Math.min(1, Math.max(0.42, (wide ? 540 : 380) / (h * 0.66))); group.position.set(wide ? 2.6 * Math.min(1.25, aspect / 1.6) : 0, wide ? 0.2 : 0.4, 0); group.scale.setScalar(k); };
    place(w.aspect);
    return {
      resize: place,
      tick(t) {
        mark.rotation.y = Math.sin(t * 0.45) * 0.6 + pointer.x * 0.9;
        mark.rotation.x = pointer.y * 0.35;
        mark.position.y = Math.sin(t * 0.9) * 0.12;
        r1.rotation.z = t * 0.25; r2.rotation.z = -t * 0.18; r3.rotation.z = t * 0.32;
        core.rotation.y = t * 0.15; dust.rotation.y = t * 0.03; dust.rotation.x = pointer.y * 0.1;
        [dust, core].forEach((p) => { p.material.uniforms.uTime.value = t; });
      },
    };
  },
  orb(scene, camera, w, canvas) {
    const group = new THREE.Group(); scene.add(group);
    const track = canvas.getAttribute('data-track') || '';
    const shift = { 'AI & ML': 0.15, 'Cloud & DevOps': -0.1, Marketing: 0.25, Security: 0.05 }[track] || 0;
    const core = new THREE.Mesh(paintByY(new THREE.IcosahedronGeometry(1.35, 24), -1.4 - shift, 1.4 - shift), glossMat()); group.add(core);
    const wire = new THREE.LineSegments(new THREE.EdgesGeometry(new THREE.IcosahedronGeometry(2.2, 1)), new THREE.LineBasicMaterial({ color: 0xc853c8, transparent: true, opacity: 0.45, blending: THREE.AdditiveBlending }));
    group.add(wire);
    const wire2 = new THREE.LineSegments(new THREE.EdgesGeometry(new THREE.IcosahedronGeometry(2.9, 0)), new THREE.LineBasicMaterial({ color: 0x7e1bb1, transparent: true, opacity: 0.35, blending: THREE.AdditiveBlending }));
    group.add(wire2);
    const ring = glowRing(2.55, 0.01, 0xf61a98, 0.5); ring.rotation.x = 1.3; group.add(ring);
    const dust = shellParticles(small ? 600 : 1400, 2.6, 7); scene.add(dust);
    const isSmallCanvas = canvas.clientWidth < 700;
    const course = !!track; const place = (aspect, h = 800) => { const wide = aspect > 1.15 && !isSmallCanvas; const k = isSmallCanvas ? 0.8 : Math.min(1, Math.max(0.4, (course ? 380 : 470) / (h * 0.84))); group.position.set(wide ? (course ? 3.3 : 3.0) * Math.min(1.25, aspect / 1.6) : (isSmallCanvas ? 0.8 : 0), wide ? (course ? 1.4 : 0.1) : 0.6, 0); group.scale.setScalar(k); };
    place(w.aspect);
    return {
      resize: place,
      tick(t) {
        core.rotation.y = t * 0.2; wire.rotation.y = -t * 0.12 + pointer.x * 0.6; wire.rotation.x = t * 0.08 + pointer.y * 0.4;
        wire2.rotation.y = t * 0.06; wire2.rotation.z = t * 0.05; ring.rotation.z = t * 0.3;
        group.position.y += (Math.sin(t * 0.8) * 0.002);
        dust.rotation.y = t * 0.025; dust.material.uniforms.uTime.value = t;
      },
    };
  },
  grid(scene, camera) {
    const cols = small ? 70 : 130, rows = small ? 34 : 56, n = cols * rows;
    const p = new Float32Array(n * 3), c = new Float32Array(n * 3), s = new Float32Array(n);
    for (let i = 0; i < cols; i++) for (let j = 0; j < rows; j++) {
      const k = i * rows + j; p[k * 3] = (i / (cols - 1) - 0.5) * 22; p[k * 3 + 1] = 0; p[k * 3 + 2] = (j / (rows - 1) - 0.5) * 12;
      const col = palette(i / cols); c[k * 3] = col.r; c[k * 3 + 1] = col.g; c[k * 3 + 2] = col.b; s[k] = 1.1;
    }
    const field = makePoints(p, c, s, 0.85); field.position.set(0, -2.2, -2); field.rotation.x = 0.35; scene.add(field);
    const pos = field.geometry.attributes.position;
    return {
      tick(t) {
        for (let k = 0; k < n; k++) {
          const x = pos.array[k * 3], z = pos.array[k * 3 + 2];
          pos.array[k * 3 + 1] = Math.sin(x * 0.45 + t * 0.9) * 0.45 + Math.cos(z * 0.6 + t * 0.7) * 0.35 + Math.sin((x + z) * 0.25 - t * 0.5) * 0.3;
        }
        pos.needsUpdate = true;
        field.rotation.z = pointer.x * 0.08; field.rotation.x = 0.35 + pointer.y * 0.08;
      },
    };
  },
  ring(scene, camera, w, canvas) {
    const knot = new THREE.Mesh(paintByY(new THREE.TorusKnotGeometry(1.6, 0.42, 220, 28, 2, 3), -2, 2), glossMat());
    const side = canvas.closest('.final__card') ? -1 : 1; // CTA: knot on the left; elsewhere on the right
    knot.position.set(0, 0, -2); knot.scale.setScalar(0.62); scene.add(knot);
    const dust = shellParticles(small ? 300 : 700, 3, 8); scene.add(dust);
    return {
      resize(aspect) { knot.position.x = side * Math.max(2.2, 11 * 0.384 * aspect * 0.8); },
      tick(t) { knot.rotation.x = t * 0.25 + pointer.y * 0.4; knot.rotation.y = t * 0.35 + pointer.x * 0.6; dust.rotation.y = t * 0.04; dust.material.uniforms.uTime.value = t; },
    };
  },
};

/* ---------- boot each canvas when it becomes visible ---------- */
function boot(canvas) {
  const type = canvas.getAttribute('data-scene');
  if (!builders[type]) return;
  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: !small, powerPreference: 'high-performance', preserveDrawingBuffer: reduce });
  } catch (e) {
    canvas.classList.add('is-fallback');
    return;
  }
  renderer.setPixelRatio(Math.min(devicePixelRatio, small ? 1.5 : 1.75));
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(type === 'grid' ? 55 : 42, 1, 0.1, 100);
  camera.position.set(0, type === 'grid' ? 1.2 : 0, type === 'grid' ? 8 : 9);
  const world = { aspect: 1 };
  const api = builders[type](scene, camera, world, canvas);
  const size = () => {
    const w = canvas.clientWidth || 1, h = canvas.clientHeight || 1;
    renderer.setSize(w, h, false); camera.aspect = w / h; camera.updateProjectionMatrix();
    world.aspect = w / h; if (api.resize) api.resize(world.aspect, h);
    if (reduce) { api.tick(2); renderer.render(scene, camera); } // still mode: redraw after every resize
  };
  size();
  new ResizeObserver(size).observe(canvas);
  const clock = new THREE.Clock();
  let running = false, raf = 0;
  const frame = () => { try {
    const t = clock.getElapsedTime();
    pointer.x += (pointer.tx - pointer.x) * 0.05; pointer.y += (pointer.ty - pointer.y) * 0.05;
    api.tick(t);
    renderer.render(scene, camera);
    if (running) raf = requestAnimationFrame(frame);
  } catch (e) { running = false; canvas.setAttribute('data-error', String(e && e.message || e)); } };
  if (reduce) { api.tick(2); renderer.render(scene, camera); canvas.classList.add('is-live'); return; }
  new IntersectionObserver((es) => {
    es.forEach((e) => {
      if (e.isIntersecting && !running && !document.hidden) { running = true; clock.start(); raf = requestAnimationFrame(frame); }
      else if (!e.isIntersecting && running) { running = false; cancelAnimationFrame(raf); }
    });
  }).observe(canvas);
  document.addEventListener('visibilitychange', () => { if (document.hidden) { running = false; cancelAnimationFrame(raf); } });
  canvas.classList.add('is-live');
}

const safeBoot = (c) => { try { boot(c); } catch (e) { c.classList.add('is-fallback'); c.setAttribute('data-error', String(e && e.message || e)); } };
const canvases = [...document.querySelectorAll('canvas[data-scene]')];
const io = new IntersectionObserver((es) => {
  es.forEach((e) => { if (e.isIntersecting) { io.unobserve(e.target); safeBoot(e.target); } });
}, { rootMargin: '200px' });
canvases.forEach((c) => io.observe(c));
