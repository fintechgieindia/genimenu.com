import * as THREE from 'three';

/**
 * Generates crisp procedural CanvasTextures for signs, wood floors, QR stands, table badges, and KDS screens.
 */
function makeSignTexture(title, subtitle) {
  const c = document.createElement('canvas');
  c.width = 512;
  c.height = 160;
  const ctx = c.getContext('2d');
  ctx.fillStyle = '#180A05';
  ctx.fillRect(0, 0, c.width, c.height);
  ctx.strokeStyle = '#F2C58D';
  ctx.lineWidth = 6;
  ctx.strokeRect(8, 8, c.width - 16, c.height - 16);

  ctx.fillStyle = '#F2C58D';
  ctx.font = 'bold 54px Georgia, serif';
  ctx.textAlign = 'center';
  ctx.fillText(title, c.width / 2, 82);

  ctx.fillStyle = '#FFF8F0';
  ctx.font = '600 22px sans-serif';
  ctx.fillText(subtitle, c.width / 2, 124);

  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  return tex;
}

function makeWoodFloorTexture() {
  const c = document.createElement('canvas');
  c.width = 512;
  c.height = 512;
  const ctx = c.getContext('2d');
  ctx.fillStyle = '#2B150D';
  ctx.fillRect(0, 0, 512, 512);

  for (let row = 0; row < 8; row++) {
    const y = row * 64;
    ctx.fillStyle = row % 2 === 0 ? '#361A10' : '#28120B';
    ctx.fillRect(0, y, 512, 62);
    ctx.fillStyle = '#160904';
    ctx.fillRect(0, y + 62, 512, 2);
    for (let col = 0; col < 4; col++) {
      const x = ((col * 128) + (row % 2) * 64) % 512;
      ctx.fillRect(x, y, 2, 64);
    }
  }
  const tex = new THREE.CanvasTexture(c);
  tex.wrapS = THREE.RepeatWrapping;
  tex.wrapT = THREE.RepeatWrapping;
  tex.repeat.set(8, 18);
  tex.colorSpace = THREE.SRGBColorSpace;
  return tex;
}

function makeTableTagTexture(tableName, statusText, accentColor) {
  const c = document.createElement('canvas');
  c.width = 256;
  c.height = 110;
  const ctx = c.getContext('2d');

  ctx.fillStyle = 'rgba(24, 10, 5, 0.92)';
  ctx.fillRect(4, 4, 248, 102);
  ctx.strokeStyle = accentColor;
  ctx.lineWidth = 4;
  ctx.strokeRect(6, 6, 244, 98);

  ctx.fillStyle = '#FFF8F0';
  ctx.font = 'bold 34px Georgia, serif';
  ctx.textAlign = 'center';
  ctx.fillText(tableName, 128, 48);

  ctx.fillStyle = accentColor;
  ctx.font = 'bold 24px sans-serif';
  ctx.fillText(statusText, 128, 86);

  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  return tex;
}

function makeQrCardTexture(tableLabel) {
  const c = document.createElement('canvas');
  c.width = 256;
  c.height = 320;
  const ctx = c.getContext('2d');
  ctx.fillStyle = '#FFF8F0';
  ctx.fillRect(0, 0, 256, 320);

  ctx.strokeStyle = '#C58B50';
  ctx.lineWidth = 8;
  ctx.strokeRect(10, 10, 236, 300);

  ctx.fillStyle = '#27130D';
  ctx.font = 'bold 22px Georgia, serif';
  ctx.textAlign = 'center';
  ctx.fillText('GENI MENU', 128, 48);

  const startX = 58;
  const startY = 72;
  const cell = 14;
  for (let r = 0; r < 10; r++) {
    for (let col = 0; col < 10; col++) {
      const isCorner =
        (r < 3 && col < 3) ||
        (r < 3 && col > 6) ||
        (r > 6 && col < 3);
      const pseudo = ((r * 13 + col * 7) % 3 === 0);
      if (isCorner || pseudo) {
        ctx.fillStyle = (r === 1 && col === 1) || (r === 1 && col === 8) || (r === 8 && col === 1) ? '#C58B50' : '#27130D';
        ctx.fillRect(startX + col * cell, startY + r * cell, cell - 2, cell - 2);
      }
    }
  }

  ctx.fillStyle = '#8A5328';
  ctx.font = 'bold 20px sans-serif';
  ctx.fillText(tableLabel, 128, 256);
  ctx.fillStyle = '#27130D';
  ctx.font = '600 15px sans-serif';
  ctx.fillText('SCAN FOR MENU', 128, 286);

  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  return tex;
}

function makeKdsTexture(statusText) {
  const c = document.createElement('canvas');
  c.width = 512;
  c.height = 256;
  const ctx = c.getContext('2d');
  ctx.fillStyle = '#0F172A';
  ctx.fillRect(0, 0, 512, 256);
  ctx.strokeStyle = '#F2C58D';
  ctx.lineWidth = 6;
  ctx.strokeRect(8, 8, 496, 240);

  ctx.fillStyle = '#F2C58D';
  ctx.font = 'bold 26px sans-serif';
  ctx.fillText('KDS • KITCHEN DISPLAY', 28, 52);

  ctx.fillStyle = '#1E293B';
  ctx.fillRect(28, 76, 456, 146);

  ctx.fillStyle = '#FFF8F0';
  ctx.font = 'bold 30px sans-serif';
  ctx.fillText('KOT #104 • TABLE 04', 48, 126);

  ctx.fillStyle = '#4ADE80';
  ctx.font = 'bold 26px sans-serif';
  ctx.fillText(statusText, 48, 182);

  const tex = new THREE.CanvasTexture(c);
  tex.colorSpace = THREE.SRGBColorSpace;
  return tex;
}

/**
 * Articulated 3D Customer Man Model (head, torso, blazer, collar, arms, phone, thighs, shins, shoes).
 * Default orientation faces +Z (so rotating Math.PI faces -Z down the aisle).
 */
function createWalkingManModel() {
  const root = new THREE.Group();

  const blazerMat = new THREE.MeshStandardMaterial({ color: 0x3a241b, roughness: 0.48, metalness: 0.1 });
  const shirtMat = new THREE.MeshStandardMaterial({ color: 0xfff8f0, roughness: 0.4 });
  const trousersMat = new THREE.MeshStandardMaterial({ color: 0x1e2430, roughness: 0.65 });
  const shoeMat = new THREE.MeshStandardMaterial({ color: 0x160a05, roughness: 0.35, metalness: 0.25 });
  const skinMat = new THREE.MeshStandardMaterial({ color: 0xe6b595, roughness: 0.48 });
  const hairMat = new THREE.MeshStandardMaterial({ color: 0x1d110c, roughness: 0.68 });
  const eyeMat = new THREE.MeshStandardMaterial({ color: 0x180a05, roughness: 0.2 });

  // Body pivot for walk bounce & sitting lower
  const bodyGroup = new THREE.Group();
  root.add(bodyGroup);

  // Pelvis / Belt
  const pelvis = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.14, 0.22), trousersMat);
  pelvis.position.y = 0.86;
  bodyGroup.add(pelvis);

  // Torso (Tailored Blazer + Shirt V-Neck)
  const torsoPivot = new THREE.Group();
  torsoPivot.position.y = 0.92;
  bodyGroup.add(torsoPivot);

  const blazer = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.18, 0.62, 18), blazerMat);
  blazer.scale.set(1.08, 1, 0.72);
  blazer.position.y = 0.31;
  torsoPivot.add(blazer);

  const shirtFront = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.36, 0.04), shirtMat);
  shirtFront.position.set(0, 0.41, 0.14);
  torsoPivot.add(shirtFront);

  // Neck & Articulated Head (turns left/right when searching for tables!)
  const headPivot = new THREE.Group();
  headPivot.position.set(0, 0.65, 0);
  torsoPivot.add(headPivot);

  const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.075, 0.12, 12), skinMat);
  neck.position.y = 0.05;
  const head = new THREE.Mesh(new THREE.SphereGeometry(0.165, 22, 22), skinMat);
  head.position.y = 0.22;

  // Styled Hair
  const hairCap = new THREE.Mesh(
    new THREE.SphereGeometry(0.175, 20, 16, 0, Math.PI * 2, 0, Math.PI * 0.56),
    hairMat
  );
  hairCap.position.set(0, 0.24, -0.02);
  hairCap.rotation.x = -0.18;

  // Eyes & Nose (facing +Z locally)
  const eyeL = new THREE.Mesh(new THREE.SphereGeometry(0.018, 10, 10), eyeMat);
  eyeL.position.set(-0.055, 0.23, 0.148);
  const eyeR = new THREE.Mesh(new THREE.SphereGeometry(0.018, 10, 10), eyeMat);
  eyeR.position.set(0.055, 0.23, 0.148);
  const nose = new THREE.Mesh(new THREE.ConeGeometry(0.02, 0.05, 8), skinMat);
  nose.rotation.x = Math.PI / 2;
  nose.position.set(0, 0.20, 0.168);

  headPivot.add(neck, head, hairCap, eyeL, eyeR, nose);

  // Articulated Left & Right Arms
  function createArm(side) {
    const shoulder = new THREE.Group();
    shoulder.position.set(side * 0.26, 0.56, 0);

    const upper = new THREE.Mesh(new THREE.CapsuleGeometry(0.055, 0.24, 6, 12), blazerMat);
    upper.position.y = -0.14;
    shoulder.add(upper);

    const elbow = new THREE.Group();
    elbow.position.y = -0.28;
    shoulder.add(elbow);

    const forearm = new THREE.Mesh(new THREE.CapsuleGeometry(0.048, 0.22, 6, 12), blazerMat);
    forearm.position.y = -0.13;
    const hand = new THREE.Mesh(new THREE.SphereGeometry(0.052, 12, 12), skinMat);
    hand.position.y = -0.26;
    elbow.add(forearm, hand);

    return { shoulder, elbow, hand };
  }

  const leftArm = createArm(-1);
  const rightArm = createArm(1);
  torsoPivot.add(leftArm.shoulder, rightArm.shoulder);

  // 3D Smartphone in Right Hand (glows when scanning QR / ordering / paying)
  const phoneGroup = new THREE.Group();
  phoneGroup.position.set(0, -0.27, 0.07);
  phoneGroup.rotation.x = -0.45;
  phoneGroup.visible = false;
  const phoneBody = new THREE.Mesh(
    new THREE.BoxGeometry(0.09, 0.16, 0.015),
    new THREE.MeshStandardMaterial({ color: 0x111111, roughness: 0.2, metalness: 0.7 })
  );
  const phoneScreen = new THREE.Mesh(
    new THREE.PlaneGeometry(0.078, 0.14),
    new THREE.MeshBasicMaterial({ color: 0xfbe6ce })
  );
  phoneScreen.position.z = 0.009;
  phoneGroup.add(phoneBody, phoneScreen);
  rightArm.elbow.add(phoneGroup);

  // Articulated Left & Right Legs (Thigh -> Knee -> Shin -> Shoe)
  function createLeg(side) {
    const hip = new THREE.Group();
    hip.position.set(side * 0.11, 0.84, 0);

    const thigh = new THREE.Mesh(new THREE.CapsuleGeometry(0.075, 0.32, 6, 12), trousersMat);
    thigh.position.y = -0.19;
    hip.add(thigh);

    const knee = new THREE.Group();
    knee.position.y = -0.40;
    hip.add(knee);

    const shin = new THREE.Mesh(new THREE.CapsuleGeometry(0.064, 0.32, 6, 12), trousersMat);
    shin.position.y = -0.19;
    const shoe = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.07, 0.22), shoeMat);
    shoe.position.set(0, -0.40, 0.045);
    knee.add(shin, shoe);

    return { hip, knee };
  }

  const leftLeg = createLeg(-1);
  const rightLeg = createLeg(1);
  bodyGroup.add(leftLeg.hip, rightLeg.hip);

  return {
    root,
    bodyGroup,
    torsoPivot,
    headPivot,
    leftArm,
    rightArm,
    leftLeg,
    rightLeg,
    phoneGroup,
    updateAnimation({ walkPhase = 0, walkSpeed = 0, sitBlend = 0, lookYaw = 0, phoneHold = 0 }) {
      const stride = Math.sin(walkPhase) * walkSpeed;
      const liftL = Math.max(0, -Math.sin(walkPhase)) * walkSpeed;
      const liftR = Math.max(0, Math.sin(walkPhase)) * walkSpeed;

      // Blend walking stride <-> sitting 90° bend on Chair 04
      // Note: positive X rotation swings leg backward, negative X swings leg forward (toward +Z)
      const walkHipL = -stride * 0.52;
      const walkHipR = stride * 0.52;
      const walkKneeL = liftL * 0.65;
      const walkKneeR = liftR * 0.65;

      const sitHip = -1.48; // ~ -85 deg forward
      const sitKnee = 1.48; // ~ +85 deg downward

      leftLeg.hip.rotation.x = THREE.MathUtils.lerp(walkHipL, sitHip, sitBlend);
      rightLeg.hip.rotation.x = THREE.MathUtils.lerp(walkHipR, sitHip, sitBlend);
      leftLeg.knee.rotation.x = THREE.MathUtils.lerp(walkKneeL, sitKnee, sitBlend);
      rightLeg.knee.rotation.x = THREE.MathUtils.lerp(walkKneeR, sitKnee, sitBlend);

      // Lower body onto chair seat when sitting
      bodyGroup.position.y =
        THREE.MathUtils.lerp(Math.abs(Math.cos(walkPhase)) * 0.035 * walkSpeed, -0.26, sitBlend);

      // Arms swing naturally when walking, rest / raise phone when seated
      const walkArmL = stride * 0.45;
      const walkArmR = -stride * 0.45;
      leftArm.shoulder.rotation.x = THREE.MathUtils.lerp(walkArmL, -0.35, sitBlend);
      leftArm.elbow.rotation.x = THREE.MathUtils.lerp(-0.2, -0.7, sitBlend);

      let targetArmRX = THREE.MathUtils.lerp(walkArmR, -0.35, sitBlend);
      let targetElbowRX = THREE.MathUtils.lerp(-0.2, -0.7, sitBlend);
      targetArmRX = THREE.MathUtils.lerp(targetArmRX, -0.82, phoneHold);
      targetElbowRX = THREE.MathUtils.lerp(targetElbowRX, -1.05, phoneHold);

      rightArm.shoulder.rotation.x = targetArmRX;
      rightArm.elbow.rotation.x = targetElbowRX;
      phoneGroup.visible = phoneHold > 0.15;

      // Head turns left/right when scanning tables in aisle + subtle torso turn
      headPivot.rotation.y = lookYaw;
      torsoPivot.rotation.y = lookYaw * 0.25;
    },
  };
}

function createPersonMesh({ coatColor, skinColor, hairColor, hasHat = false, hasApron = false, seated = false }) {
  const g = new THREE.Group();
  const coatMat = new THREE.MeshStandardMaterial({ color: coatColor, roughness: 0.55 });
  const skinMat = new THREE.MeshStandardMaterial({ color: skinColor, roughness: 0.45 });
  const hairMat = new THREE.MeshStandardMaterial({ color: hairColor, roughness: 0.65 });
  const pantsMat = new THREE.MeshStandardMaterial({ color: 0x160c08, roughness: 0.7 });

  if (!seated) {
    const legs = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.14, 0.8, 14), pantsMat);
    legs.position.y = 0.4;
    g.add(legs);
  }
  const yShift = seated ? -0.32 : 0;
  const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.18, 0.65, 16), coatMat);
  torso.position.y = 1.12 + yShift;
  const head = new THREE.Mesh(new THREE.SphereGeometry(0.17, 18, 18), skinMat);
  head.position.y = 1.63 + yShift;
  const hair = new THREE.Mesh(new THREE.SphereGeometry(0.18, 16, 14, 0, Math.PI * 2, 0, Math.PI * 0.58), hairMat);
  hair.position.set(0, 1.66 + yShift, -0.02);
  g.add(torso, head, hair);

  if (hasApron) {
    const apron = new THREE.Mesh(
      new THREE.BoxGeometry(0.32, 0.55, 0.05),
      new THREE.MeshStandardMaterial({ color: 0xfff8f0, roughness: 0.4 })
    );
    apron.position.set(0, 0.96 + yShift, 0.17);
    g.add(apron);
  }

  if (hasHat) {
    const hat = new THREE.Mesh(
      new THREE.CylinderGeometry(0.16, 0.14, 0.24, 16),
      new THREE.MeshStandardMaterial({ color: 0xfff8f0, roughness: 0.35 })
    );
    hat.position.y = 1.88 + yShift;
    g.add(hat);
  }

  const rightArmPivot = new THREE.Group();
  rightArmPivot.position.set(0.26, 1.38 + yShift, 0);
  const armMesh = new THREE.Mesh(new THREE.CapsuleGeometry(0.06, 0.38, 6, 10), coatMat);
  armMesh.position.y = -0.2;
  rightArmPivot.add(armMesh);
  g.add(rightArmPivot);

  let waiterTray = null;
  if (!seated && !hasHat) {
    waiterTray = new THREE.Group();
    waiterTray.position.set(0, -0.36, 0.22);
    waiterTray.visible = false;
    const tDisk = new THREE.Mesh(
      new THREE.CylinderGeometry(0.25, 0.22, 0.03, 20),
      new THREE.MeshStandardMaterial({ color: 0xf2c58d, metalness: 0.8, roughness: 0.2 })
    );
    const tDome = new THREE.Mesh(
      new THREE.SphereGeometry(0.18, 18, 12, 0, Math.PI * 2, 0, Math.PI * 0.52),
      new THREE.MeshStandardMaterial({ color: 0xfff8f0, metalness: 0.35, roughness: 0.25 })
    );
    waiterTray.add(tDisk, tDome);
    rightArmPivot.add(waiterTray);
  }

  return { group: g, rightArmPivot, waiterTray };
}

function createDiningTable({ x, z, label, statusLabel, isHero = false, isBusy = false }) {
  const g = new THREE.Group();
  g.position.set(x, 0, z);

  const woodMat = new THREE.MeshStandardMaterial({ color: 0x4b2718, roughness: 0.38, metalness: 0.15 });
  const metalMat = new THREE.MeshStandardMaterial({ color: 0x1e0e08, roughness: 0.4, metalness: 0.6 });
  const chairMat = new THREE.MeshStandardMaterial({ color: isHero ? 0x7d4125 : 0x3b2015, roughness: 0.65 });
  const goldMat = new THREE.MeshStandardMaterial({ color: 0xf2c58d, roughness: 0.25, metalness: 0.85 });

  const ped = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.1, 0.72, 16), metalMat);
  ped.position.y = 0.36;
  const base = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.46, 0.05, 24), metalMat);
  base.position.y = 0.025;
  const top = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.06, 1.05), woodMat);
  top.position.y = 0.75;
  g.add(ped, base, top);

  [-0.92, 0.92].forEach((cx, idx) => {
    const chair = new THREE.Group();
    chair.position.set(cx, 0, 0);
    const seat = new THREE.Mesh(new THREE.BoxGeometry(0.5, 0.08, 0.5), chairMat);
    seat.position.y = 0.45;
    const back = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.55, 0.5), chairMat);
    back.position.set(idx === 0 ? -0.22 : 0.22, 0.74, 0);
    const cLeg = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 0.44, 10), metalMat);
    cLeg.position.y = 0.22;
    chair.add(seat, back, cLeg);
    g.add(chair);
  });

  // Add seated diners on occupied tables so the background feels genuinely alive!
  if (isBusy) {
    const diner1 = createPersonMesh({ coatColor: 0x262626, skinColor: 0xe3b191, hairColor: 0x1b120e, seated: true });
    diner1.group.position.set(-0.92, 0, 0);
    diner1.group.rotation.y = Math.PI / 2;
    const diner2 = createPersonMesh({ coatColor: 0x5c2c24, skinColor: 0xefc3a8, hairColor: 0x3b2216, seated: true });
    diner2.group.position.set(0.92, 0, 0);
    diner2.group.rotation.y = -Math.PI / 2;
    g.add(diner1.group, diner2.group);
  }

  // Glowing Candle
  const candle = new THREE.Mesh(
    new THREE.CylinderGeometry(0.035, 0.035, 0.14, 12),
    new THREE.MeshStandardMaterial({ color: 0xfff8f0, roughness: 0.4 })
  );
  candle.position.set(-0.35, 0.85, -0.18);
  const flame = new THREE.Mesh(
    new THREE.SphereGeometry(0.032, 10, 10),
    new THREE.MeshBasicMaterial({ color: 0xf2c58d })
  );
  flame.position.set(-0.35, 0.94, -0.18);
  g.add(candle, flame);

  // QR Stand
  const qrStand = new THREE.Mesh(
    new THREE.BoxGeometry(0.18, 0.24, 0.025),
    new THREE.MeshStandardMaterial({ map: makeQrCardTexture(label), roughness: 0.3 })
  );
  qrStand.position.set(0.24, 0.9, 0.05);
  qrStand.rotation.y = isHero ? -Math.PI / 2 : 0.25;
  g.add(qrStand);

  // Floating 3D Table Tag Sprite (visible as the 3D Man walks down the aisle checking tables!)
  const tagColor = isHero ? '#4ADE80' : isBusy ? '#F59E0B' : '#C58B50';
  const tagSpriteMat = new THREE.SpriteMaterial({
    map: makeTableTagTexture(label, statusLabel, tagColor),
    transparent: true,
    opacity: isHero ? 0.95 : 0.82,
  });
  const tagSprite = new THREE.Sprite(tagSpriteMat);
  tagSprite.position.set(0, 1.85, 0);
  tagSprite.scale.set(1.25, 0.54, 1);
  g.add(tagSprite);

  // Floor status ring
  const ringMat = new THREE.MeshBasicMaterial({
    color: isHero ? 0x4ade80 : isBusy ? 0xf59e0b : 0xc58b50,
    transparent: true,
    opacity: isHero ? 0.78 : 0.28,
    side: THREE.DoubleSide,
  });
  const statusRing = new THREE.Mesh(new THREE.RingGeometry(0.75, 0.86, 36), ringMat);
  statusRing.rotation.x = -Math.PI / 2;
  statusRing.position.y = 0.015;
  g.add(statusRing);

  let clocheGroup = null;
  let foodGroup = null;
  let qrGlowRing = null;

  if (isHero) {
    const tableLight = new THREE.PointLight(0xf2c58d, 2.5, 7);
    tableLight.position.set(0, 2.0, 0);
    g.add(tableLight);

    qrGlowRing = new THREE.Mesh(
      new THREE.RingGeometry(0.16, 0.21, 28),
      new THREE.MeshBasicMaterial({ color: 0xf2c58d, transparent: true, opacity: 0, side: THREE.DoubleSide })
    );
    qrGlowRing.position.set(0.21, 0.9, 0.05);
    qrGlowRing.rotation.y = -Math.PI / 2;
    g.add(qrGlowRing);

    foodGroup = new THREE.Group();
    foodGroup.position.set(-0.18, 0.79, 0.08);
    foodGroup.visible = false;
    const plate = new THREE.Mesh(
      new THREE.CylinderGeometry(0.24, 0.18, 0.03, 24),
      new THREE.MeshStandardMaterial({ color: 0xfff8f0, roughness: 0.2 })
    );
    const dish = new THREE.Mesh(
      new THREE.SphereGeometry(0.13, 18, 12),
      new THREE.MeshStandardMaterial({ color: 0xd4742c, emissive: 0xc58b50, emissiveIntensity: 0.25, roughness: 0.35 })
    );
    dish.scale.set(1.2, 0.55, 1.2);
    dish.position.y = 0.05;
    foodGroup.add(plate, dish);

    clocheGroup = new THREE.Group();
    const dome = new THREE.Mesh(
      new THREE.SphereGeometry(0.22, 24, 16, 0, Math.PI * 2, 0, Math.PI * 0.52),
      goldMat
    );
    const knob = new THREE.Mesh(new THREE.SphereGeometry(0.038, 12, 12), goldMat);
    knob.position.y = 0.23;
    clocheGroup.add(dome, knob);
    foodGroup.add(clocheGroup);
    g.add(foodGroup);
  }

  return { group: g, statusRing, tagSprite, clocheGroup, foodGroup, qrGlowRing };
}

/**
 * Initializes the Third-Person Real-Time 3D Restaurant Walkthrough with an Articulated Walking Man.
 */
export function initRestaurantWalkthrough(canvas) {
  if (!canvas) return null;

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: true,
      alpha: false,
      powerPreference: 'high-performance',
    });
  } catch (e) {
    return null;
  }

  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.outputColorSpace = THREE.SRGBColorSpace;
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.1;

  const scene = new THREE.Scene();
  scene.background = new THREE.Color(0x140804);
  scene.fog = new THREE.FogExp2(0x140804, 0.028);

  const camera = new THREE.PerspectiveCamera(50, 16 / 9, 0.1, 90);
  camera.position.set(1.2, 2.2, 22.8);

  // Warm Luxury Restaurant Lighting
  scene.add(new THREE.AmbientLight(0xffe6c7, 0.92));
  const dirLight = new THREE.DirectionalLight(0xf2c58d, 1.4);
  dirLight.position.set(4, 10, 9);
  scene.add(dirLight);

  // Street & Interior Floor
  const street = new THREE.Mesh(
    new THREE.PlaneGeometry(32, 16),
    new THREE.MeshStandardMaterial({ color: 0x1b110d, roughness: 0.88 })
  );
  street.rotation.x = -Math.PI / 2;
  street.position.set(0, 0, 20);
  scene.add(street);

  const woodFloor = new THREE.Mesh(
    new THREE.PlaneGeometry(16, 32),
    new THREE.MeshStandardMaterial({ map: makeWoodFloorTexture(), roughness: 0.42, metalness: 0.1 })
  );
  woodFloor.rotation.x = -Math.PI / 2;
  woodFloor.position.set(0, 0.005, -2.5);
  scene.add(woodFloor);

  // Ceiling & Warm Walls
  const wallMat = new THREE.MeshStandardMaterial({ color: 0x26120b, roughness: 0.65 });
  const ceiling = new THREE.Mesh(new THREE.PlaneGeometry(16, 32), new THREE.MeshStandardMaterial({ color: 0x170a05 }));
  ceiling.rotation.x = Math.PI / 2;
  ceiling.position.set(0, 4.9, -2.5);
  scene.add(ceiling);

  const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.9, 32), wallMat);
  leftWall.position.set(-7.6, 2.45, -2.5);
  const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.3, 4.9, 32), wallMat);
  rightWall.position.set(7.6, 2.45, -2.5);
  scene.add(leftWall, rightWall);

  // Framed Real-Time Restaurant Art & Windows along the Walls
  const texLoader = new THREE.TextureLoader();
  const goldMat = new THREE.MeshStandardMaterial({ color: 0xf2c58d, metalness: 0.8, roughness: 0.25 });
  const artAssets = [
    { x: -7.4, z: 5.5, rotY: Math.PI / 2, url: '/assets/images/paneer-tikka-sizzler.jpg' },
    { x: 7.4, z: 3.5, rotY: -Math.PI / 2, url: '/assets/images/cinnamon-swirl-latte.jpg' },
    { x: -7.4, z: -2.0, rotY: Math.PI / 2, url: '/assets/images/home/social-4.png' },
    { x: 7.4, z: -4.5, rotY: -Math.PI / 2, url: '/assets/images/home/social-5.png' },
  ];
  artAssets.forEach((art) => {
    const frame = new THREE.Mesh(new THREE.BoxGeometry(2.1, 1.4, 0.08), goldMat);
    frame.position.set(art.x, 2.45, art.z);
    frame.rotation.y = art.rotY;
    const tex = texLoader.load(art.url);
    tex.colorSpace = THREE.SRGBColorSpace;
    const canvasPlane = new THREE.Mesh(
      new THREE.PlaneGeometry(1.9, 1.2),
      new THREE.MeshBasicMaterial({ map: tex })
    );
    canvasPlane.position.set(art.x + (art.x < 0 ? 0.05 : -0.05), 2.45, art.z);
    canvasPlane.rotation.y = art.rotY;
    scene.add(frame, canvasPlane);
  });

  [-7.42, 7.42].forEach((wx) => {
    const trim = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.06, 30), goldMat);
    trim.position.set(wx, 1.3, -2.5);
    scene.add(trim);
  });

  // Entrance Facade Wall (at z = 12.2) + Marquee + Sliding Glass Doors
  const facadeMat = new THREE.MeshStandardMaterial({ color: 0x1e0d07, roughness: 0.55 });
  const facadeLeft = new THREE.Mesh(new THREE.BoxGeometry(6.2, 4.9, 0.35), facadeMat);
  facadeLeft.position.set(-4.6, 2.45, 12.2);
  const facadeRight = new THREE.Mesh(new THREE.BoxGeometry(6.2, 4.9, 0.35), facadeMat);
  facadeRight.position.set(4.6, 2.45, 12.2);
  const facadeTop = new THREE.Mesh(new THREE.BoxGeometry(3.2, 1.9, 0.35), facadeMat);
  facadeTop.position.set(0, 3.95, 12.2);
  scene.add(facadeLeft, facadeRight, facadeTop);

  const signMesh = new THREE.Mesh(
    new THREE.BoxGeometry(3.8, 1.15, 0.14),
    new THREE.MeshStandardMaterial({
      map: makeSignTexture('GENI MENU', 'FINE DINING & DIGITAL MENU'),
      emissive: 0xc58b50,
      emissiveIntensity: 0.24,
      roughness: 0.3,
    })
  );
  signMesh.position.set(0, 3.85, 12.42);
  scene.add(signMesh);

  const glassDoorMat = new THREE.MeshStandardMaterial({
    color: 0xf2c58d,
    transparent: true,
    opacity: 0.28,
    roughness: 0.12,
    metalness: 0.4,
  });
  const doorLeft = new THREE.Group();
  const dPaneL = new THREE.Mesh(new THREE.BoxGeometry(1.48, 2.95, 0.06), glassDoorMat);
  const dFrameL = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.1, 0.1), goldMat);
  dFrameL.position.set(0.55, 0, 0);
  doorLeft.add(dPaneL, dFrameL);
  doorLeft.position.set(-0.75, 1.48, 12.2);

  const doorRight = new THREE.Group();
  const dPaneR = new THREE.Mesh(new THREE.BoxGeometry(1.48, 2.95, 0.06), glassDoorMat);
  const dFrameR = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.1, 0.1), goldMat);
  dFrameR.position.set(-0.55, 0, 0);
  doorRight.add(dPaneR, dFrameR);
  doorRight.position.set(0.75, 1.48, 12.2);
  scene.add(doorLeft, doorRight);

  // Exterior Street Lamps & Olive Planters
  [-2.6, 2.6].forEach((lx) => {
    const post = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.08, 3.5, 12), new THREE.MeshStandardMaterial({ color: 0x180a05 }));
    post.position.set(lx, 1.75, 16.5);
    const bulb = new THREE.Mesh(new THREE.SphereGeometry(0.2, 14, 14), new THREE.MeshBasicMaterial({ color: 0xf2c58d }));
    bulb.position.set(lx, 3.55, 16.5);
    const lampLight = new THREE.PointLight(0xf2c58d, 2.4, 10);
    lampLight.position.set(lx, 3.4, 16.5);
    scene.add(post, bulb, lampLight);

    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.2, 0.45, 12), new THREE.MeshStandardMaterial({ color: 0x5c341d }));
    pot.position.set(lx * 0.9, 0.22, 12.9);
    const plant = new THREE.Mesh(new THREE.SphereGeometry(0.36, 12, 12), new THREE.MeshStandardMaterial({ color: 0x385732 }));
    plant.position.set(lx * 0.9, 0.65, 12.9);
    scene.add(pot, plant);
  });

  // Hanging Brass Chandeliers
  [8.5, 2.5, -3.5, -9.5].forEach((cz) => {
    const cord = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, 1.2, 8), goldMat);
    cord.position.set(0, 4.3, cz);
    const shade = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.45, 0.35, 20), goldMat);
    shade.position.set(0, 3.65, cz);
    const light = new THREE.PointLight(0xf2c58d, 2.9, 12);
    light.position.set(0, 3.3, cz);
    scene.add(cord, shade, light);
  });

  // Reception Podium & Waving Host (at z = 9.2, x = -2.0)
  const podium = new THREE.Mesh(new THREE.BoxGeometry(0.95, 1.12, 0.65), new THREE.MeshStandardMaterial({ color: 0x3b1d11, roughness: 0.45 }));
  podium.position.set(-2.0, 0.56, 9.2);
  scene.add(podium);

  const host = createPersonMesh({ coatColor: 0x2a140c, skinColor: 0xe8b99b, hairColor: 0x1e0e08 });
  host.group.position.set(-2.0, 0, 8.3);
  host.group.rotation.y = 0.5;
  scene.add(host.group);

  // 4 Dining Tables along the Aisle (3 busy/reserved + Open Table 04)
  const table1 = createDiningTable({ x: -3.2, z: 4.5, label: 'TABLE 01', statusLabel: 'OCCUPIED', isBusy: true });
  const table2 = createDiningTable({ x: 3.2, z: 1.8, label: 'TABLE 02', statusLabel: 'OCCUPIED', isBusy: true });
  const table3 = createDiningTable({ x: -3.2, z: -1.8, label: 'TABLE 03', statusLabel: 'RESERVED', isBusy: false });
  const table4 = createDiningTable({ x: 2.6, z: -6.2, label: 'TABLE 04', statusLabel: 'OPEN ✓', isHero: true });
  scene.add(table1.group, table2.group, table3.group, table4.group);

  // Open Kitchen Pass & Live KDS Screen (at z = -15.5)
  const kitchenPass = new THREE.Mesh(
    new THREE.BoxGeometry(6.8, 1.05, 0.9),
    new THREE.MeshStandardMaterial({ color: 0x32180f, roughness: 0.4 })
  );
  kitchenPass.position.set(0, 0.52, -15.5);
  const kitchenTop = new THREE.Mesh(new THREE.BoxGeometry(7.0, 0.08, 1.05), goldMat);
  kitchenTop.position.set(0, 1.08, -15.5);
  scene.add(kitchenPass, kitchenTop);

  const chef = createPersonMesh({ coatColor: 0xfff8f0, skinColor: 0xe6b89c, hairColor: 0x27130d, hasHat: true, hasApron: true });
  chef.group.position.set(-0.6, 0, -16.6);
  scene.add(chef.group);

  const kdsMesh = new THREE.Mesh(
    new THREE.BoxGeometry(2.4, 1.2, 0.08),
    new THREE.MeshStandardMaterial({ map: makeKdsTexture('WAITING FOR ORDER'), roughness: 0.25 })
  );
  kdsMesh.position.set(1.4, 2.45, -15.9);
  scene.add(kdsMesh);

  // Flying Order Ticket Orb (Table 04 -> Kitchen KDS)
  const kotOrb = new THREE.Mesh(
    new THREE.OctahedronGeometry(0.18, 0),
    new THREE.MeshBasicMaterial({ color: 0xf2c58d })
  );
  kotOrb.visible = false;
  scene.add(kotOrb);

  // Articulated 3D Walking Man Customer Model!
  const man = createWalkingManModel();
  man.root.position.set(0, 0, 18.5);
  man.root.rotation.y = Math.PI; // Facing -Z into the restaurant
  scene.add(man.root);

  // Floating Golden Dust / Candlelight Ambience Particles
  const pCount = 130;
  const pGeo = new THREE.BufferGeometry();
  const pPos = new Float32Array(pCount * 3);
  for (let i = 0; i < pCount; i++) {
    pPos[i * 3] = (Math.random() - 0.5) * 12;
    pPos[i * 3 + 1] = Math.random() * 3.8 + 0.3;
    pPos[i * 3 + 2] = Math.random() * 36 - 16;
  }
  pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
  const dust = new THREE.Points(
    pGeo,
    new THREE.PointsMaterial({ color: 0xf2c58d, size: 0.05, transparent: true, opacity: 0.55, blending: THREE.AdditiveBlending })
  );
  scene.add(dust);

  // Scrubbed State Object controlled by GSAP ScrollTrigger
  const state = {
    manX: 0,
    manY: 0,
    manZ: 18.5,
    manRotY: Math.PI,
    walkPhase: 0,
    walkSpeed: 0,
    sitBlend: 0,
    lookYaw: 0,
    phoneHold: 0,

    camX: 1.15,
    camY: 2.15,
    camZ: 22.8,
    lookX: 0,
    lookY: 1.35,
    lookZ: 13.0,
    fov: 50,

    doorOpen: 0,
    hostWave: 0,
    hostX: -2.0,
    hostZ: 8.3,
    hostRotY: 0.5,
    hostHasTray: false,

    qrGlow: 0,
    kotProg: -1,
    foodVisible: false,
    clocheLift: 0,
    mouseLookX: 0,
    mouseLookY: 0,
  };

  let lastKdsLabel = '';
  let rafId = null;
  let disposed = false;
  const clock = new THREE.Clock();

  function resize() {
    if (disposed) return;
    const w = canvas.clientWidth || window.innerWidth;
    const h = canvas.clientHeight || window.innerHeight;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h, false);
  }
  resize();
  window.addEventListener('resize', resize, { passive: true });

  function renderLoop() {
    if (disposed) return;
    rafId = window.requestAnimationFrame(renderLoop);
    const t = clock.elapsedTime;
    clock.getDelta();

    // Update Articulated 3D Walking Man Model
    man.root.position.set(state.manX, state.manY, state.manZ);
    man.root.rotation.y = state.manRotY;
    man.updateAnimation({
      walkPhase: state.walkPhase,
      walkSpeed: state.walkSpeed,
      sitBlend: state.sitBlend,
      lookYaw: state.lookYaw,
      phoneHold: state.phoneHold,
    });

    // Sliding Glass Doors
    doorLeft.position.x = -0.75 - state.doorOpen * 1.35;
    doorRight.position.x = 0.75 + state.doorOpen * 1.35;

    // Host / Waiter waving or serving
    host.group.position.set(state.hostX, 0, state.hostZ);
    host.group.rotation.y = state.hostRotY;
    if (host.waiterTray) {
      host.waiterTray.visible = state.hostHasTray;
    }
    if (state.hostHasTray) {
      host.rightArmPivot.rotation.z = 0.25;
      host.rightArmPivot.rotation.x = -0.85;
    } else {
      host.rightArmPivot.rotation.x = 0;
      host.rightArmPivot.rotation.z = state.hostWave > 0.05 ? 2.1 + Math.sin(t * 6) * 0.35 : 0.1;
    }

    // Chef cooking animation
    chef.rightArmPivot.rotation.x = Math.sin(t * 4.5) * 0.35 - 0.5;

    // Table 04 pulsing ring & QR glow
    table4.statusRing.material.opacity = 0.55 + Math.sin(t * 3.5) * 0.25;
    if (table4.qrGlowRing) {
      table4.qrGlowRing.material.opacity = state.qrGlow * (0.65 + Math.sin(t * 6) * 0.25);
      table4.qrGlowRing.scale.setScalar(1 + Math.sin(t * 4) * 0.08);
    }

    // Food & Cloche reveal
    if (table4.foodGroup && table4.clocheGroup) {
      table4.foodGroup.visible = state.foodVisible;
      table4.clocheGroup.position.y = state.clocheLift * 0.65;
      table4.clocheGroup.rotation.z = -state.clocheLift * 0.35;
      table4.clocheGroup.visible = state.clocheLift < 0.96;
    }

    // Flying KOT order orb
    if (state.kotProg >= 0 && state.kotProg <= 1) {
      kotOrb.visible = true;
      kotOrb.position.set(
        THREE.MathUtils.lerp(2.0, 1.2, state.kotProg),
        1.25 + Math.sin(state.kotProg * Math.PI) * 1.2,
        THREE.MathUtils.lerp(-6.2, -15.4, state.kotProg)
      );
      kotOrb.rotation.y += 0.12;
    } else {
      kotOrb.visible = false;
    }

    dust.rotation.y = t * 0.015;

    // Update Third-Person Follow Camera
    camera.position.set(state.camX, state.camY, state.camZ);
    if (Math.abs(camera.fov - state.fov) > 0.05) {
      camera.fov = state.fov;
      camera.updateProjectionMatrix();
    }
    camera.lookAt(
      state.lookX + state.mouseLookX * 0.4,
      state.lookY - state.mouseLookY * 0.25,
      state.lookZ
    );

    renderer.render(scene, camera);
  }
  renderLoop();

  return {
    state,
    setKdsStatus(label) {
      if (label === lastKdsLabel) return;
      lastKdsLabel = label;
      kdsMesh.material.map = makeKdsTexture(label);
      kdsMesh.material.needsUpdate = true;
    },
    setMouseTilt(nx, ny) {
      state.mouseLookX = nx;
      state.mouseLookY = ny;
    },
    destroy() {
      disposed = true;
      if (rafId) window.cancelAnimationFrame(rafId);
      window.removeEventListener('resize', resize);
      renderer.dispose();
    },
  };
}
