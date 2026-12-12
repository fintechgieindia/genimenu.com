import * as THREE from 'three';

/**
 * Pose presets for each section of the dining journey.
 * Controls character rotation, vertical float, cloche lift, and tray tilt.
 */
const CHARACTER_POSES = {
  hero: {
    rotY: 0.35,
    rotX: 0.04,
    posY: 0.0,
    clocheLift: 0.04,
    armWave: 0.45,
    tabletGlow: 0.5,
  },
  trust: {
    rotY: 0.15,
    rotX: 0.02,
    posY: 0.06,
    clocheLift: 0.08,
    armWave: 0.15,
    tabletGlow: 0.65,
  },
  why: {
    rotY: -0.25,
    rotX: 0.05,
    posY: 0.08,
    clocheLift: 0.14,
    armWave: 0.2,
    tabletGlow: 0.9,
  },
  features: {
    rotY: 0.42,
    rotX: -0.04,
    posY: 0.12,
    clocheLift: 0.38,
    armWave: 0.35,
    tabletGlow: 1.0,
  },
  integrations: {
    rotY: -0.35,
    rotX: 0.03,
    posY: 0.06,
    clocheLift: 0.22,
    armWave: 0.25,
    tabletGlow: 0.85,
  },
  how: {
    rotY: 0.28,
    rotX: 0.06,
    posY: 0.1,
    clocheLift: 0.3,
    armWave: 0.55,
    tabletGlow: 0.95,
  },
  reviews: {
    rotY: -0.18,
    rotX: 0.02,
    posY: 0.05,
    clocheLift: 0.18,
    armWave: 0.3,
    tabletGlow: 0.75,
  },
  social: {
    rotY: 0.22,
    rotX: -0.02,
    posY: 0.08,
    clocheLift: 0.25,
    armWave: 0.4,
    tabletGlow: 0.9,
  },
  faq: {
    rotY: -0.2,
    rotX: 0.04,
    posY: 0.04,
    clocheLift: 0.12,
    armWave: 0.18,
    tabletGlow: 0.7,
  },
  cta: {
    rotY: 0.0,
    rotX: -0.04,
    posY: 0.14,
    clocheLift: 0.55,
    armWave: 0.65,
    tabletGlow: 1.2,
  },
};

/**
 * Creates a stylized 3D Geni Chef/Host mascot holding a serving tray + cloche and digital menu tablet.
 */
export function createGeniCharacter() {
  const root = new THREE.Group();

  // Brand-aligned luxury hospitality materials
  const chocolateMat = new THREE.MeshStandardMaterial({
    color: 0x2a140d,
    roughness: 0.48,
    metalness: 0.12,
  });
  const coffeeMat = new THREE.MeshStandardMaterial({
    color: 0x4a291b,
    roughness: 0.45,
    metalness: 0.15,
  });
  const creamMat = new THREE.MeshStandardMaterial({
    color: 0xfff8f0,
    roughness: 0.35,
    metalness: 0.05,
  });
  const goldMat = new THREE.MeshStandardMaterial({
    color: 0xf2c58d,
    roughness: 0.25,
    metalness: 0.78,
  });
  const caramelMat = new THREE.MeshStandardMaterial({
    color: 0xc58b50,
    roughness: 0.32,
    metalness: 0.55,
  });
  const visorScreenMat = new THREE.MeshStandardMaterial({
    color: 0x1b0d08,
    emissive: 0xc58b50,
    emissiveIntensity: 0.22,
    roughness: 0.18,
    metalness: 0.35,
  });
  const eyeGlowMat = new THREE.MeshStandardMaterial({
    color: 0xf2c58d,
    emissive: 0xf2c58d,
    emissiveIntensity: 1.15,
    roughness: 0.2,
  });

  // Body / Chef Coat
  const torsoGeo = new THREE.CylinderGeometry(0.36, 0.46, 0.82, 28);
  const torso = new THREE.Mesh(torsoGeo, creamMat);
  torso.position.y = 0.05;
  root.add(torso);

  // Apron / Gold Trim Collar
  const collarGeo = new THREE.TorusGeometry(0.28, 0.045, 14, 32);
  const collar = new THREE.Mesh(collarGeo, caramelMat);
  collar.rotation.x = Math.PI / 2;
  collar.position.y = 0.44;
  root.add(collar);

  // Bowtie
  const bowtieGroup = new THREE.Group();
  bowtieGroup.position.set(0, 0.35, 0.36);
  const wingGeo = new THREE.ConeGeometry(0.08, 0.14, 4);
  const leftWing = new THREE.Mesh(wingGeo, goldMat);
  leftWing.rotation.z = -Math.PI / 2;
  leftWing.position.x = -0.07;
  const rightWing = new THREE.Mesh(wingGeo, goldMat);
  rightWing.rotation.z = Math.PI / 2;
  rightWing.position.x = 0.07;
  const knot = new THREE.Mesh(new THREE.SphereGeometry(0.04, 12, 12), chocolateMat);
  bowtieGroup.add(leftWing, rightWing, knot);
  root.add(bowtieGroup);

  // Head Group
  const headGroup = new THREE.Group();
  headGroup.position.set(0, 0.78, 0);

  const head = new THREE.Mesh(new THREE.SphereGeometry(0.34, 28, 28), coffeeMat);
  headGroup.add(head);

  // Sleek visor face plate
  const visor = new THREE.Mesh(new THREE.SphereGeometry(0.31, 24, 20, -Math.PI * 0.34, Math.PI * 0.68, Math.PI * 0.32, Math.PI * 0.36), visorScreenMat);
  visor.position.z = 0.06;
  headGroup.add(visor);

  // Expressive glowing eyes
  const eyeGeo = new THREE.SphereGeometry(0.042, 14, 14);
  const leftEye = new THREE.Mesh(eyeGeo, eyeGlowMat);
  leftEye.position.set(-0.11, 0.02, 0.34);
  const rightEye = new THREE.Mesh(eyeGeo, eyeGlowMat);
  rightEye.position.set(0.11, 0.02, 0.34);
  headGroup.add(leftEye, rightEye);

  // Chef's Toque Hat
  const hatGroup = new THREE.Group();
  hatGroup.position.set(0, 0.3, 0);
  const hatBand = new THREE.Mesh(new THREE.CylinderGeometry(0.27, 0.25, 0.16, 24), creamMat);
  const hatGoldTrim = new THREE.Mesh(new THREE.TorusGeometry(0.26, 0.022, 10, 30), goldMat);
  hatGoldTrim.rotation.x = Math.PI / 2;
  hatGoldTrim.position.y = -0.06;
  const hatPuff = new THREE.Mesh(new THREE.SphereGeometry(0.3, 24, 20), creamMat);
  hatPuff.scale.set(1.06, 0.78, 1.06);
  hatPuff.position.y = 0.16;
  hatGroup.add(hatBand, hatGoldTrim, hatPuff);
  headGroup.add(hatGroup);

  root.add(headGroup);

  // Left Arm + Digital QR Menu Tablet
  const leftArmGroup = new THREE.Group();
  leftArmGroup.position.set(-0.48, 0.28, 0.05);
  const armGeo = new THREE.CapsuleGeometry(0.08, 0.32, 8, 14);
  const leftArm = new THREE.Mesh(armGeo, chocolateMat);
  leftArm.rotation.z = 0.55;
  leftArm.rotation.x = -0.4;
  leftArmGroup.add(leftArm);

  const tabletGroup = new THREE.Group();
  tabletGroup.position.set(-0.16, -0.14, 0.25);
  tabletGroup.rotation.set(-0.35, 0.4, 0.12);
  const tabletBody = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.42, 0.035), chocolateMat);
  const tabletScreenMat = new THREE.MeshStandardMaterial({
    color: 0xfbe6ce,
    emissive: 0xc58b50,
    emissiveIntensity: 0.55,
    roughness: 0.2,
  });
  const tabletScreen = new THREE.Mesh(new THREE.PlaneGeometry(0.26, 0.34), tabletScreenMat);
  tabletScreen.position.z = 0.02;
  tabletGroup.add(tabletBody, tabletScreen);
  leftArmGroup.add(tabletGroup);
  root.add(leftArmGroup);

  // Right Arm + Serving Tray & Cloche
  const rightArmGroup = new THREE.Group();
  rightArmGroup.position.set(0.48, 0.25, 0.08);
  const rightArm = new THREE.Mesh(armGeo, chocolateMat);
  rightArm.rotation.z = -0.5;
  rightArm.rotation.x = -0.55;
  rightArmGroup.add(rightArm);

  const trayGroup = new THREE.Group();
  trayGroup.position.set(0.14, -0.05, 0.32);

  const trayPlate = new THREE.Mesh(new THREE.CylinderGeometry(0.36, 0.32, 0.035, 32), goldMat);
  trayGroup.add(trayPlate);

  // Dish inside the cloche (warm glowing entrée)
  const dishBase = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.16, 0.05, 24), creamMat);
  dishBase.position.y = 0.04;
  const entree = new THREE.Mesh(
    new THREE.SphereGeometry(0.12, 18, 14),
    new THREE.MeshStandardMaterial({
      color: 0xd48543,
      emissive: 0xc58b50,
      emissiveIntensity: 0.35,
      roughness: 0.38,
    })
  );
  entree.scale.set(1.25, 0.65, 1.25);
  entree.position.y = 0.09;
  trayGroup.add(dishBase, entree);

  // Lifting Cloche Lid
  const clocheGroup = new THREE.Group();
  clocheGroup.position.y = 0.04;
  const domeGeo = new THREE.SphereGeometry(0.25, 28, 18, 0, Math.PI * 2, 0, Math.PI * 0.52);
  const dome = new THREE.Mesh(domeGeo, goldMat);
  const domeKnob = new THREE.Mesh(new THREE.SphereGeometry(0.042, 14, 14), caramelMat);
  domeKnob.position.y = 0.26;
  clocheGroup.add(dome, domeKnob);
  trayGroup.add(clocheGroup);

  rightArmGroup.add(trayGroup);
  root.add(rightArmGroup);

  const current = {
    rotY: CHARACTER_POSES.hero.rotY,
    rotX: CHARACTER_POSES.hero.rotX,
    posY: CHARACTER_POSES.hero.posY,
    clocheLift: CHARACTER_POSES.hero.clocheLift,
    armWave: CHARACTER_POSES.hero.armWave,
    tabletGlow: CHARACTER_POSES.hero.tabletGlow,
  };

  function update(elapsed, stageKey = 'hero', scrollSpin = 0) {
    const target = CHARACTER_POSES[stageKey] || CHARACTER_POSES.hero;
    const ease = 0.065;

    current.rotY += (target.rotY - current.rotY) * ease;
    current.rotX += (target.rotX - current.rotX) * ease;
    current.posY += (target.posY - current.posY) * ease;
    current.clocheLift += (target.clocheLift - current.clocheLift) * ease;
    current.armWave += (target.armWave - current.armWave) * ease;
    current.tabletGlow += (target.tabletGlow - current.tabletGlow) * ease;

    // Gentle hover + subtle scroll-driven micro rotation
    root.position.y = current.posY + Math.sin(elapsed * 2.1) * 0.055;
    root.rotation.y = current.rotY + Math.sin(elapsed * 0.85) * 0.08 + scrollSpin * 0.25;
    root.rotation.x = current.rotX;

    // Subtle head nod & blink
    headGroup.rotation.y = Math.sin(elapsed * 1.3) * 0.08;
    headGroup.rotation.z = Math.sin(elapsed * 0.9) * 0.04;
    const blinkCycle = Math.sin(elapsed * 1.7);
    const eyeScaleY = blinkCycle > 0.97 ? 0.15 : 1.0;
    leftEye.scale.y = eyeScaleY;
    rightEye.scale.y = eyeScaleY;

    // Tray & cloche reveal animation
    rightArmGroup.rotation.x = Math.sin(elapsed * 1.9) * 0.06 * current.armWave;
    clocheGroup.position.y = 0.04 + current.clocheLift + Math.sin(elapsed * 2.4) * 0.015;
    clocheGroup.rotation.z = -current.clocheLift * 0.35;

    // Menu tablet pulse
    leftArmGroup.rotation.x = Math.cos(elapsed * 1.6) * 0.05;
    tabletScreenMat.emissiveIntensity = 0.35 + current.tabletGlow * 0.45;
  }

  return {
    group: root,
    update,
  };
}
