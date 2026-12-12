import * as THREE from 'three';
import { createGeniCharacter } from './geni-character.js';

/**
 * Initializes the Three.js floating restaurant companion stage inside the provided canvas.
 * Gracefully returns null if WebGL is unavailable so page scrolling remains unaffected.
 */
export function initRestaurantScene(canvas) {
  if (!canvas) return null;

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      alpha: true,
      antialias: true,
      powerPreference: 'high-performance',
    });
  } catch (err) {
    return null;
  }

  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.outputColorSpace = THREE.SRGBColorSpace;

  const scene = new THREE.Scene();

  const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 40);
  camera.position.set(0, 0.55, 4.15);

  // Warm luxury bistro lighting
  const ambientLight = new THREE.AmbientLight(0xfff1dc, 1.35);
  scene.add(ambientLight);

  const keyLight = new THREE.DirectionalLight(0xf2c58d, 2.2);
  keyLight.position.set(2.8, 3.8, 3.2);
  scene.add(keyLight);

  const rimLight = new THREE.PointLight(0xc58b50, 2.6, 12);
  rimLight.position.set(-2.4, 1.4, -1.8);
  scene.add(rimLight);

  const stageGroup = new THREE.Group();
  stageGroup.position.set(0, -0.25, 0);
  scene.add(stageGroup);

  // Bistro Pedestal / Table Disc
  const tableDisc = new THREE.Mesh(
    new THREE.CylinderGeometry(1.05, 0.92, 0.1, 40),
    new THREE.MeshStandardMaterial({
      color: 0x32180f,
      roughness: 0.4,
      metalness: 0.35,
    })
  );
  tableDisc.position.y = -0.62;
  stageGroup.add(tableDisc);

  const tableGoldRim = new THREE.Mesh(
    new THREE.TorusGeometry(1.05, 0.024, 12, 48),
    new THREE.MeshStandardMaterial({
      color: 0xf2c58d,
      roughness: 0.25,
      metalness: 0.85,
    })
  );
  tableGoldRim.rotation.x = Math.PI / 2;
  tableGoldRim.position.y = -0.57;
  stageGroup.add(tableGoldRim);

  // Subtle floating QR table tent prop beside the character
  const qrStandGroup = new THREE.Group();
  qrStandGroup.position.set(-0.75, -0.44, 0.32);
  qrStandGroup.rotation.y = 0.42;
  const qrBase = new THREE.Mesh(
    new THREE.BoxGeometry(0.24, 0.04, 0.14),
    new THREE.MeshStandardMaterial({ color: 0xc58b50, metalness: 0.55, roughness: 0.3 })
  );
  const qrCard = new THREE.Mesh(
    new THREE.BoxGeometry(0.2, 0.28, 0.025),
    new THREE.MeshStandardMaterial({
      color: 0xfff8f0,
      emissive: 0xf2c58d,
      emissiveIntensity: 0.18,
      roughness: 0.3,
    })
  );
  qrCard.position.set(0, 0.15, 0);
  qrCard.rotation.x = -0.18;
  qrStandGroup.add(qrBase, qrCard);
  stageGroup.add(qrStandGroup);

  // Attach Geni Character
  const character = createGeniCharacter();
  character.group.position.set(0.05, -0.15, 0);
  character.group.scale.setScalar(0.86);
  stageGroup.add(character.group);

  // Rising warm golden steam / aroma particles
  const particleCount = 34;
  const positions = new Float32Array(particleCount * 3);
  const speeds = new Float32Array(particleCount);
  for (let i = 0; i < particleCount; i++) {
    positions[i * 3] = (Math.random() - 0.5) * 1.9;
    positions[i * 3 + 1] = Math.random() * 2.1 - 0.5;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 1.2;
    speeds[i] = 0.18 + Math.random() * 0.28;
  }

  const particleGeo = new THREE.BufferGeometry();
  particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));

  const particleMat = new THREE.PointsMaterial({
    color: 0xf2c58d,
    size: 0.045,
    transparent: true,
    opacity: 0.72,
    depthWrite: false,
    blending: THREE.AdditiveBlending,
  });

  const steamParticles = new THREE.Points(particleGeo, particleMat);
  stageGroup.add(steamParticles);

  let activeStage = 'hero';
  let scrollProgress = 0;
  let rafId = null;
  let isDisposed = false;
  let isPaused = false;
  const clock = new THREE.Clock();

  function resize() {
    if (isDisposed) return;
    const width = canvas.clientWidth || 220;
    const height = canvas.clientHeight || 220;
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
    renderer.setSize(width, height, false);
  }

  resize();
  window.addEventListener('resize', resize, { passive: true });

  function animate() {
    if (isDisposed) return;
    rafId = window.requestAnimationFrame(animate);
    if (isPaused) return;

    const delta = Math.min(clock.getDelta(), 0.05);
    const elapsed = clock.elapsedTime;

    // Update character animation & scroll pose
    character.update(elapsed, activeStage, scrollProgress);

    // Gently rotate pedestal & QR stand
    tableGoldRim.rotation.z = elapsed * 0.22;
    qrStandGroup.position.y = -0.44 + Math.sin(elapsed * 2.0 + 1.1) * 0.025;

    // Animate rising golden steam/aroma sparks
    const posAttr = particleGeo.getAttribute('position');
    for (let i = 0; i < particleCount; i++) {
      let y = posAttr.getY(i) + speeds[i] * delta;
      let x = posAttr.getX(i) + Math.sin(elapsed * 1.4 + i) * 0.0018;
      if (y > 1.65) {
        y = -0.5;
        x = (Math.random() - 0.5) * 1.8;
      }
      posAttr.setY(i, y);
      posAttr.setX(i, x);
    }
    posAttr.needsUpdate = true;

    // Subtle camera breathing
    camera.position.x = Math.sin(elapsed * 0.5) * 0.08;
    camera.position.y = 0.52 + Math.cos(elapsed * 0.6) * 0.04;
    camera.lookAt(0, 0.1, 0);

    renderer.render(scene, camera);
  }

  animate();

  function handleVisibilityChange() {
    isPaused = document.hidden;
  }
  document.addEventListener('visibilitychange', handleVisibilityChange);

  return {
    setStage(stageKey, progress = 0) {
      activeStage = stageKey || 'hero';
      scrollProgress = progress;
    },
    destroy() {
      isDisposed = true;
      if (rafId) window.cancelAnimationFrame(rafId);
      window.removeEventListener('resize', resize);
      document.removeEventListener('visibilitychange', handleVisibilityChange);
      renderer.dispose();
    },
  };
}
