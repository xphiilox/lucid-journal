'use client';

import { useEffect, useRef } from 'react';

export default function Home() {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    const ctx = canvas.getContext('2d');
    const ripples = [
      { x: 0.48, y: 0.58, delay: 0, speed: 0.118, alpha: 0.76 },
      { x: 0.62, y: 0.50, delay: 0.21, speed: 0.094, alpha: 0.58 },
      { x: 0.36, y: 0.66, delay: 0.43, speed: 0.108, alpha: 0.54 },
      { x: 0.52, y: 0.44, delay: 0.68, speed: 0.086, alpha: 0.46 },
      { x: 0.72, y: 0.72, delay: 0.78, speed: 0.102, alpha: 0.36 },
    ];

    let width = 0;
    let height = 0;
    let frameId = 0;
    const start = performance.now();

    function resize() {
      const dpr = Math.min(window.devicePixelRatio || 1, 2);
      width = window.innerWidth;
      height = window.innerHeight;
      canvas.width = Math.floor(width * dpr);
      canvas.height = Math.floor(height * dpr);
      canvas.style.width = `${width}px`;
      canvas.style.height = `${height}px`;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function draw(now) {
      const elapsed = (now - start) / 1000;
      const maxRadius = Math.hypot(width, height) * 0.72;

      ctx.clearRect(0, 0, width, height);
      ctx.lineWidth = Math.max(2, Math.min(width, height) * 0.006);
      ctx.shadowColor = 'rgba(212, 255, 232, 0.52)';
      ctx.shadowBlur = Math.max(12, Math.min(width, height) * 0.03);

      for (const ripple of ripples) {
        const cycle = ((elapsed * ripple.speed) + ripple.delay) % 1;
        const radius = 30 + cycle * maxRadius;
        const fade = Math.sin(cycle * Math.PI);
        const wobble = Math.sin(elapsed * 2.4 + ripple.delay * 7) * 18;
        const cx = width * ripple.x;
        const cy = height * ripple.y;

        for (let i = 0; i < 7; i += 1) {
          const ringRadius = radius + i * 34 + wobble;
          const alpha = ripple.alpha * fade * (1 - i * 0.11);
          const gradient = ctx.createRadialGradient(cx, cy, ringRadius * 0.92, cx, cy, ringRadius);
          gradient.addColorStop(0, 'rgba(255,255,255,0)');
          gradient.addColorStop(0.42, `rgba(255,255,255,${alpha * 0.72})`);
          gradient.addColorStop(0.58, `rgba(120,242,255,${alpha})`);
          gradient.addColorStop(1, 'rgba(255,255,255,0)');

          ctx.beginPath();
          ctx.strokeStyle = gradient;
          ctx.ellipse(
            cx,
            cy,
            ringRadius * (1 + Math.sin(elapsed + i) * 0.04),
            ringRadius * (0.78 + Math.cos(elapsed * 0.7 + i) * 0.05),
            Math.sin(elapsed * 0.5 + i) * 0.18,
            0,
            Math.PI * 2,
          );
          ctx.stroke();
        }
      }

      frameId = requestAnimationFrame(draw);
    }

    resize();
    window.addEventListener('resize', resize);
    frameId = requestAnimationFrame(draw);

    return () => {
      window.removeEventListener('resize', resize);
      cancelAnimationFrame(frameId);
    };
  }, []);

  return (
    <main className="scene" aria-label="Lucid Journal welcome screen">
      <nav className="nav" aria-label="Primary navigation">
        <span>Blog</span>
        <a href="https://github.com/xphiilox" target="_blank" rel="noopener noreferrer">
          Github
        </a>
        <span>Music</span>
      </nav>
      <canvas ref={canvasRef} className="ripples" aria-hidden="true" />
      <div className="shockwave" aria-hidden="true" />
      <div className="grain" aria-hidden="true" />
      <section className="title">
        <h1>Lucid Journal</h1>
        <p>Clarify my thoughts, one day at a time.</p>
      </section>
    </main>
  );
}
