// v2 p5 sketches — drawn in the theme accent on a transparent canvas
// (so the black ground shows through). Colors read from CSS variables,
// so flipping --accent recolors the art automatically.

function qiAccent() {
  const root = getComputedStyle(document.documentElement);
  return (root.getPropertyValue('--accent').trim() || '#e8ff00');
}

window.QI_SKETCHES = {

  // 1. Soft overlapping rings
  quietRings: (p) => {
    let t = 0, parent;
    p.setup = () => { parent = p._userNode || document.body; const s = parent.clientWidth || 320; p.createCanvas(s, s); p.smooth(); };
    p.windowResized = () => { if (parent) { const s = parent.clientWidth || 320; p.resizeCanvas(s, s); } };
    p.draw = () => {
      p.clear();
      p.translate(p.width / 2, p.height / 2);
      p.noFill();
      p.stroke(qiAccent());
      p.strokeWeight(1.1);
      const rings = 16;
      for (let i = 0; i < rings; i++) {
        const r = p.map(i, 0, rings - 1, 10, p.width * 0.6);
        const phase = t * 0.6 + i * 0.35;
        p.beginShape();
        for (let a = 0; a < 120; a++) {
          const angle = (p.TWO_PI * a) / 120;
          const wob = p.sin(angle * 3 + phase) * 4;
          p.vertex((r + wob) * p.cos(angle), (r - wob) * p.sin(angle));
        }
        p.endShape(p.CLOSE);
      }
      t += 0.01;
    };
  },

  // 2. Breathing concentric circle
  breathingCircle: (p) => {
    let t = 0, parent;
    p.setup = () => { parent = p._userNode || document.body; const s = parent.clientWidth || 320; p.createCanvas(s, s); p.smooth(); };
    p.windowResized = () => { if (parent) { const s = parent.clientWidth || 320; p.resizeCanvas(s, s); } };
    p.draw = () => {
      p.clear();
      p.translate(p.width / 2, p.height / 2);
      p.noFill();
      p.stroke(qiAccent());
      p.strokeWeight(1.1);
      const layers = 20, base = p.width * 0.1, amp = p.width * 0.18;
      for (let i = 0; i < layers; i++) {
        const n = p.map(i, 0, layers - 1, 0, 1);
        const radius = base + amp * n + p.sin(t + n * p.TWO_PI) * 6;
        p.ellipse(0, 0, radius * 2, radius * 2);
      }
      t += 0.015;
    };
  },

  // 3. Minimal shoreline / towers
  shorelineGrid: (p) => {
    let t = 0, parent;
    p.setup = () => { parent = p._userNode || document.body; const s = parent.clientWidth || 320; p.createCanvas(s, s); p.smooth(); };
    p.windowResized = () => { if (parent) { const s = parent.clientWidth || 320; p.resizeCanvas(s, s); } };
    p.draw = () => {
      p.clear();
      const acc = qiAccent();
      p.noFill();
      p.stroke(acc);
      p.strokeWeight(1);
      const lines = 14;
      for (let i = 0; i < lines; i++) {
        const y = p.height * 0.55 + i * 6;
        p.beginShape();
        for (let x = 0; x <= p.width; x += 8) {
          p.vertex(x, y + p.sin(0.03 * x + t + i * 0.4) * 4);
        }
        p.endShape();
      }
      p.stroke(acc);
      p.strokeWeight(3);
      const towers = 5;
      for (let i = 0; i < towers; i++) {
        const x = p.map(i, 0, towers - 1, p.width * 0.1, p.width * 0.9);
        p.line(x, p.height * 0.5, x, p.height * 0.5 - 50);
      }
      t += 0.02;
    };
  }

};

// Auto-mount: any element with data-qi-sketch="<name>"
document.addEventListener('DOMContentLoaded', function () {
  if (typeof p5 === 'undefined' || !window.QI_SKETCHES) return;
  document.querySelectorAll('[data-qi-sketch]').forEach(function (el) {
    if (el.dataset.qiMounted) return;
    const sketch = window.QI_SKETCHES[el.getAttribute('data-qi-sketch')];
    if (typeof sketch !== 'function') return;
    el.dataset.qiMounted = '1';
    new p5(sketch, el);
  });
});
