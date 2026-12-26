/**
 * Hero scene: the Rank Metric Media mark cast in orange-gold, standing on a
 * lit stage in front of a dotted globe. Arcs leave Delhi for client regions.
 * Pauses off screen, caps pixel ratio, renders one still for reduced motion.
 */
import {
  ACESFilmicToneMapping, AdditiveBlending, AmbientLight, BufferAttribute, BufferGeometry, CanvasTexture, Color, CubicBezierCurve3, CylinderGeometry,
  DirectionalLight, DoubleSide, EllipseCurve, ExtrudeGeometry, Group, InstancedMesh, Line, LineBasicMaterial, MathUtils, Mesh, MeshBasicMaterial,
  MeshStandardMaterial, Object3D, PerspectiveCamera, PlaneGeometry, PMREMGenerator, PointLight, Points, PointsMaterial, Scene, Shape, SphereGeometry,
  Sprite, SpriteMaterial, SRGBColorSpace, TorusGeometry, TubeGeometry, Vector3, WebGLRenderer,
} from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';
import { LAND_H, LAND_HEX, LAND_W } from './land-mask.js';

const ORANGE = 0xf97316, GOLD = 0xfacc15, TEAL = 0x5cc9d0;

/* ---- the brand mark, same geometry as components/mark.blade.php ---- */
function markShapes() {
  const S = (x) => (x - 400) / 100, T = (y) => (648 - y) / 100;
  const r = new Shape();
  r.moveTo(S(192), T(152)); r.lineTo(S(485), T(152));
  r.bezierCurveTo(S(568), T(152), S(632), T(226), S(632), T(320));
  r.bezierCurveTo(S(632), T(400), S(588), T(460), S(520), T(487));
  [[642, 648], [572, 648], [505, 563], [505, 648], [445, 648], [445, 332], [422, 332], [475, 260], [527, 332], [505, 332], [505, 428]].forEach(([x, y]) => r.lineTo(S(x), T(y)));
  r.bezierCurveTo(S(545), T(415), S(572), T(372), S(572), T(322));
  r.bezierCurveTo(S(572), T(258), S(535), T(212), S(485), T(212));
  [[250, 212], [250, 458], [192, 550], [192, 152]].forEach(([x, y]) => r.lineTo(S(x), T(y)));
  const poly = (pts) => { const s = new Shape(); pts.forEach(([x, y], i) => (i ? s.lineTo(S(x), T(y)) : s.moveTo(S(x), T(y)))); s.closePath(); return s; };
  return [r, poly([[365, 352], [425, 352], [425, 648], [365, 648]]), poly([[302, 416], [345, 416], [345, 648], [287, 648], [287, 550], [228, 648], [158, 648]])];
}
function markMesh(shape, material) {
  const g = new ExtrudeGeometry(shape, { depth: 0.62, bevelEnabled: true, bevelThickness: 0.07, bevelSize: 0.05, bevelSegments: 4, curveSegments: 28 });
  g.translate(0, 0, -0.31);
  const p = g.attributes.position, c = new Float32Array(p.count * 3), a = new Color(0xd9480f), b = new Color(ORANGE), d = new Color(0xffd21f), t = new Color();
  for (let i = 0; i < p.count; i++) {
    const k = MathUtils.clamp((p.getX(i) + 2.4) / 4.8 * 0.45 + p.getY(i) / 5 * 0.6, 0, 1);
    k < 0.5 ? t.lerpColors(a, b, k * 2) : t.lerpColors(b, d, (k - 0.5) * 2);
    c.set([t.r, t.g, t.b], i * 3);
  }
  g.setAttribute('color', new BufferAttribute(c, 3));
  return new Mesh(g, material);
}

const canvasTexture = (w, h, draw) => { const c = document.createElement('canvas'); c.width = w; c.height = h; draw(c.getContext('2d')); const t = new CanvasTexture(c); t.colorSpace = SRGBColorSpace; t.anisotropy = 4; return t; };
const glow = canvasTexture(128, 128, (x) => { const g = x.createRadialGradient(64, 64, 0, 64, 64, 64); g.addColorStop(0, 'rgba(255,255,255,1)'); g.addColorStop(0.25, 'rgba(255,255,255,.42)'); g.addColorStop(1, 'rgba(255,255,255,0)'); x.fillStyle = g; x.fillRect(0, 0, 128, 128); });
const glowSprite = (color, s, o = 1) => { const m = new Sprite(new SpriteMaterial({ map: glow, color, transparent: true, opacity: o, blending: AdditiveBlending, depthWrite: false })); m.scale.setScalar(s); return m; };

/* Glass tiles carry the four things the agency is hired for. */
const ICONS = {
  search: ['M21 21l-4.34-4.34', 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16'],
  chart: ['M3 3v16a2 2 0 0 0 2 2h16', 'm19 9-5 5-4-4-3 3'],
  code: ['m18 16 4-4-4-4', 'm6 8-4 4 4 4', 'm14.5 4-5 16'],
  play: ['M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2', 'm10 8.5 6 3.5-6 3.5z'],
};
const tile = (paths) => {
  const map = canvasTexture(256, 256, (x) => {
    x.beginPath(); x.roundRect(10, 10, 236, 236, 34);
    const g = x.createLinearGradient(0, 0, 256, 256); g.addColorStop(0, 'rgba(120,190,225,.42)'); g.addColorStop(1, 'rgba(28,62,104,.5)');
    x.fillStyle = g; x.fill(); x.lineWidth = 4; x.strokeStyle = 'rgba(178,226,245,.78)'; x.stroke();
    x.translate(68, 68); x.scale(5, 5); x.lineWidth = 1.7; x.lineCap = x.lineJoin = 'round'; x.strokeStyle = '#e9f8ff'; x.shadowColor = '#8fe1ff'; x.shadowBlur = 16;
    paths.forEach((d) => x.stroke(new Path2D(d)));
  });
  return new Mesh(new PlaneGeometry(1, 1), new MeshBasicMaterial({ map, transparent: true, side: DoubleSide, depthWrite: false }));
};

const onSphere = (lon, lat, r) => { const a = lat * MathUtils.DEG2RAD, b = lon * MathUtils.DEG2RAD; return new Vector3(Math.cos(a) * Math.sin(b), Math.sin(a), Math.cos(a) * Math.cos(b)).multiplyScalar(r); };

function buildGlobe() {
  const R = 2.75, globe = new Group();
  globe.add(new Mesh(new SphereGeometry(R * 0.985, 48, 32), new MeshStandardMaterial({ color: 0x0d2542, roughness: 0.6, metalness: 0.3, transparent: true, opacity: 0.9 })));
  const land = (x, y) => (parseInt(LAND_HEX[(y * LAND_W + x) >> 2], 16) >> (3 - ((y * LAND_W + x) & 3))) & 1;
  const spots = [], N = 9000;
  for (let i = 0; i < N; i++) {
    const v = 1 - 2 * (i + 0.5) / N, lat = Math.asin(v) * MathUtils.RAD2DEG, lon = ((i * 137.50776) % 360) - 180;
    if (land(Math.min(LAND_W - 1, Math.floor((lon + 180) / 360 * LAND_W)), Math.min(LAND_H - 1, Math.floor((90 - lat) / 180 * LAND_H)))) spots.push(onSphere(lon, lat, R));
  }
  const dots = new InstancedMesh(new SphereGeometry(0.02, 5, 4), new MeshBasicMaterial({ color: 0xffa95c }), spots.length), o = new Object3D();
  spots.forEach((p, i) => { o.position.copy(p); o.updateMatrix(); dots.setMatrixAt(i, o.matrix); });
  globe.add(dots);
  const rim = new Mesh(new SphereGeometry(R * 1.015, 48, 32), new MeshBasicMaterial({ color: 0x7fc8dc, transparent: true, opacity: 0.09, blending: AdditiveBlending, depthWrite: false }));
  globe.add(rim);
  const home = onSphere(77.2, 28.6, R);
  const arcs = [[-113.5, 53.5], [-79.4, 43.7], [-0.1, 51.5], [55.3, 25.2], [151, -33.9]].map(([lon, lat], i) => {
    const end = onSphere(lon, lat, R), lift = 1 + home.distanceTo(end) / R * 0.42;
    const curve = new CubicBezierCurve3(home, home.clone().lerp(end, 0.25).normalize().multiplyScalar(R * lift), home.clone().lerp(end, 0.75).normalize().multiplyScalar(R * lift), end);
    globe.add(new Mesh(new TubeGeometry(curve, 48, 0.011, 5), new MeshBasicMaterial({ color: ORANGE, transparent: true, opacity: 0.75 })));
    const pin = glowSprite(GOLD, 0.3); pin.position.copy(end); globe.add(pin);
    const runner = glowSprite(0xffe9b0, 0.34); globe.add(runner);
    return { curve, runner, offset: i * 0.21 };
  });
  const hub = glowSprite(ORANGE, 0.7); hub.position.copy(home); globe.add(hub);
  return { globe, arcs };
}

function buildStage() {
  const stage = new Group();
  [[3.55, 0.26, -0.13], [4.35, 0.26, -0.43], [5.2, 0.22, -0.7]].forEach(([r, h, y], i) => {
    const m = new Mesh(new CylinderGeometry(r, r * 1.015, h, 96), new MeshStandardMaterial({ color: 0x15213d, metalness: 0.75, roughness: 0.32 }));
    m.position.y = y; stage.add(m);
    const ring = new Mesh(new TorusGeometry(r, i === 0 ? 0.03 : 0.02, 8, 140), new MeshBasicMaterial({ color: i === 0 ? 0xffb347 : ORANGE }));
    ring.rotation.x = Math.PI / 2; ring.position.y = y + h / 2; stage.add(ring);
  });
  const pool = new Mesh(new PlaneGeometry(19, 19), new MeshBasicMaterial({ map: glow, color: 0xff7a1f, transparent: true, opacity: 0.38, blending: AdditiveBlending, depthWrite: false }));
  pool.rotation.x = -Math.PI / 2; pool.position.y = -0.8; stage.add(pool);
  const top = pool.clone(); top.material = pool.material.clone(); top.material.opacity = 0.5; top.scale.setScalar(0.36); top.position.y = 0.012; stage.add(top);
  return stage;
}

export async function mount(host, { reduced = false } = {}) {
  const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  const small = innerWidth < 860;
  renderer.setPixelRatio(Math.min(devicePixelRatio, small ? 1.5 : 1.75));
  renderer.toneMapping = ACESFilmicToneMapping; renderer.toneMappingExposure = 1.12;
  renderer.domElement.setAttribute('aria-hidden', 'true');

  const scene = new Scene(), camera = new PerspectiveCamera(30, 1, 0.1, 80);
  const pmrem = new PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture; scene.environmentIntensity = 0.62;
  scene.add(new AmbientLight(0x9fc4ff, 0.35));
  const key = new DirectionalLight(0xfff0d8, 2.3); key.position.set(-4, 7, 7); scene.add(key);
  const back = new PointLight(TEAL, 70, 22); back.position.set(5, 5, -5); scene.add(back);
  const under = new PointLight(ORANGE, 30, 14); under.position.set(-0.6, 1.2, 5); scene.add(under);

  const world = new Group(); scene.add(world);
  const metal = new MeshStandardMaterial({ vertexColors: true, metalness: 0.42, roughness: 0.27, emissive: 0x5a1a00, emissiveIntensity: 0.4 });
  const mark = new Group();
  const parts = markShapes().map((s) => { const m = markMesh(s, metal); mark.add(m); return m; });
  mark.scale.setScalar(0.88); mark.position.y = 0.09; world.add(mark);
  world.add(buildStage());
  const { globe, arcs } = buildGlobe(); globe.position.set(0.55, 3.75, -3.3); globe.rotation.set(0.26, -1.05, 0); world.add(globe);
  const halo = glowSprite(0x3aa7c4, 11, 0.42); halo.position.set(0.55, 3.7, -5.6); world.add(halo);

  const orbits = [[4.7, 1.5, 0.22, 0.34], [5.1, 2.1, -0.38, -0.24], [4.3, 2.7, 0.75, 0.2]].map(([a, b, rz, sp], i) => {
    const curve = new EllipseCurve(0, 0, a, b), g = new BufferGeometry().setFromPoints(curve.getPoints(140)), grp = new Group();
    grp.add(new Line(g, new LineBasicMaterial({ color: i ? 0xd98a4a : 0xffb35c, transparent: true, opacity: 0.55 })));
    const dot = glowSprite(0xffd08a, 0.55); grp.add(dot);
    grp.position.set(0.5, 3.5, -2.1); grp.rotation.z = rz; world.add(grp);
    return { curve, dot, sp, off: i * 0.33 };
  });

  const tiles = [['code', -2.5, 4.95, -0.4, 1.08], ['search', -1.25, 6.75, -0.8, 1.12], ['chart', 3.95, 5.5, -0.4, 1.28], ['play', 4.75, 2.75, 0.5, 1.2]].map(([k, x, y, z, s], i) => {
    const m = tile(ICONS[k]); m.position.set(x, y, z); m.scale.setScalar(s); world.add(m); return { m, y, i };
  });

  const n = small ? 90 : 200, pos = new Float32Array(n * 3), rnd = (a, b) => a + Math.random() * (b - a);
  for (let i = 0; i < n; i++) pos.set([rnd(-7, 7), rnd(-0.6, 7.5), rnd(-4, 3)], i * 3);
  const pg = new BufferGeometry(); pg.setAttribute('position', new BufferAttribute(pos, 3));
  world.add(new Points(pg, new PointsMaterial({ map: glow, color: 0xffb05c, size: 0.11, transparent: true, opacity: 0.8, blending: AdditiveBlending, depthWrite: false })));

  const pointer = { x: 0, y: 0, tx: 0, ty: 0 };
  const resize = () => {
    const w = host.clientWidth, h = host.clientHeight; if (!w || !h) return;
    renderer.setSize(w, h, false); camera.aspect = w / h;
    // Keep the 11-unit-wide composition in frame at any aspect.
    const fit = Math.max(8.7 / (2 * Math.tan(15 * MathUtils.DEG2RAD)), 11.6 / (2 * Math.tan(15 * MathUtils.DEG2RAD) * camera.aspect));
    camera.userData.z = fit; camera.updateProjectionMatrix();
  };
  const frame = (t) => {
    const intro = reduced ? 1 : MathUtils.smootherstep(t, 0, 1.9), leave = reduced ? 0 : MathUtils.clamp(scrollY / innerHeight, 0, 1);
    pointer.x += (pointer.tx - pointer.x) * 0.05; pointer.y += (pointer.ty - pointer.y) * 0.05;
    camera.position.set(pointer.x * 0.9, 3.9 + pointer.y * 0.45 + leave * 1.6, camera.userData.z + (1 - intro) * 3); camera.lookAt(0, 2.72 - leave * 0.8, 0);
    world.rotation.y = pointer.x * 0.09 + leave * 0.5;
    mark.rotation.y = -0.2 + Math.sin(t * 0.55) * 0.13 + pointer.x * 0.2;
    // Bars rise first, then the R lands around them, like a chart climbing.
    [parts[2], parts[1], parts[0]].forEach((p, i) => { const k = reduced ? 1 : MathUtils.clamp((t - 0.15 - i * 0.2) / 0.95, 0, 1), e = 1 - (1 - k) ** 4; p.scale.y = Math.max(0.001, e); });
    globe.rotation.y = -1.05 + t * 0.055;
    arcs.forEach((a) => { const k = (t * 0.2 + a.offset) % 1; a.curve.getPoint(k, a.runner.position); a.runner.material.opacity = Math.sin(k * Math.PI); });
    orbits.forEach((o) => { const p = o.curve.getPoint(((t * o.sp * 0.18 + o.off) % 1 + 1) % 1); o.dot.position.set(p.x, p.y, 0); });
    tiles.forEach(({ m, y, i }) => { m.position.y = y + Math.sin(t * 0.85 + i * 1.7) * 0.13; m.rotation.y = Math.sin(t * 0.5 + i) * 0.22 - m.position.x * 0.04; m.rotation.x = Math.cos(t * 0.6 + i) * 0.07; });
    if (!reduced) { for (let i = 1; i < pos.length; i += 3) { pos[i] += 0.0045; if (pos[i] > 7.5) pos[i] = -0.6; } pg.attributes.position.needsUpdate = true; }
    renderer.render(scene, camera);
  };

  resize();
  if (renderer.compileAsync) await renderer.compileAsync(scene, camera);
  host.append(renderer.domElement);
  frame(reduced || host.classList.contains('is-poster') ? 3.2 : 0);
  host.classList.add('is-live');

  // Test and poster hook: draw an exact moment on demand.
  host.__renderAt = (t) => { frame(t); return renderer.domElement.toDataURL('image/png'); };
  if (reduced) { new ResizeObserver(() => { resize(); frame(3); }).observe(host); return; }

  // If the poster is already on screen, continue from the moment it shows.
  let run = true, raf = 0, prev = 0, t = host.classList.contains('is-poster') ? 3.2 : 0;
  const loop = (now) => { raf = 0; if (!run || document.hidden) { prev = 0; return; } t += prev ? Math.min((now - prev) / 1000, 0.06) : 0.016; prev = now; frame(t); raf = requestAnimationFrame(loop); };
  const wake = () => { if (!raf && run && !document.hidden) raf = requestAnimationFrame(loop); };
  new IntersectionObserver(([e]) => { run = e.isIntersecting; wake(); }).observe(host);
  document.addEventListener('visibilitychange', wake);
  host.__stop = () => { run = false; };
  new ResizeObserver(resize).observe(host);
  if (matchMedia('(hover: hover)').matches) addEventListener('pointermove', (e) => { pointer.tx = e.clientX / innerWidth * 2 - 1; pointer.ty = 1 - e.clientY / innerHeight * 2; }, { passive: true });
  renderer.domElement.addEventListener('webglcontextlost', (e) => { e.preventDefault(); run = false; host.classList.remove('is-live'); host.classList.add('is-poster'); });
  wake();
}
