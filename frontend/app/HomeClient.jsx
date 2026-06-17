'use client';

import { useEffect, useRef, useState } from 'react';

export default function HomeClient({ initialPosts = [] }) {
  const canvasRef = useRef(null);
  const [blogOpen, setBlogOpen] = useState(false);
  const [posts, setPosts] = useState(initialPosts);
  const [selectedPostId, setSelectedPostId] = useState(initialPosts[0]?.id ?? null);
  const [postsStatus, setPostsStatus] = useState('ready');

  const selectedPost = posts.find((post) => post.id === selectedPostId) ?? posts[0];

  function formatPublishedAt(value) {
    return new Intl.DateTimeFormat('ja-JP', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false,
      timeZone: 'Asia/Tokyo',
    }).format(new Date(value));
  }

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

  useEffect(() => {
    if (!blogOpen || postsStatus !== 'idle') {
      return;
    }

    let cancelled = false;

    async function loadPosts() {
      setPostsStatus('loading');

      try {
        const response = await fetch(`/api/posts?ts=${Date.now()}`, {
          cache: 'no-store',
          headers: {
            Accept: 'application/json',
          },
        });

        if (!response.ok) {
          throw new Error('Failed to load posts');
        }

        const nextPosts = await response.json();

        if (!cancelled) {
          setPosts(nextPosts);
          setSelectedPostId(nextPosts[0]?.id ?? null);
          setPostsStatus('ready');
        }
      } catch {
        if (!cancelled) {
          setPostsStatus('error');
        }
      }
    }

    loadPosts();

    return () => {
      cancelled = true;
    };
  }, [blogOpen, postsStatus]);

  return (
    <main className="scene" aria-label="Lucid Journal welcome screen">
      <nav className="nav" aria-label="Primary navigation">
        <button
          type="button"
          onClick={() => {
            setPostsStatus('idle');
            setBlogOpen(true);
          }}
        >
          Blog
        </button>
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

      {blogOpen ? (
        <section className="blog-window" aria-label="Blog window">
          <div className="blog-window__bar">
            <div>
              <p>Blog</p>
            </div>
            <button type="button" aria-label="Close blog" onClick={() => setBlogOpen(false)}>
              Close
            </button>
          </div>

          <div className="blog-window__content">
            <aside className="blog-list" aria-label="Blog posts">
              {postsStatus === 'error' ? <p>Could not load posts.</p> : null}
              {postsStatus === 'ready' && posts.length === 0 ? <p>No posts yet.</p> : null}

              {posts.map((post) => (
                <button
                  type="button"
                  key={post.id}
                  className={post.id === selectedPost?.id ? 'is-active' : ''}
                  onClick={() => setSelectedPostId(post.id)}
                >
                  <strong>{post.title}</strong>
                  {post.published_at ? <time dateTime={post.published_at}>{formatPublishedAt(post.published_at)}</time> : null}
                </button>
              ))}
            </aside>

            <article className="blog-article">
              {selectedPost ? (
                <>
                  <h2>{selectedPost.title}</h2>
                  {selectedPost.published_at ? (
                    <time dateTime={selectedPost.published_at}>{formatPublishedAt(selectedPost.published_at)}</time>
                  ) : null}
                  <div className="blog-article__body">{selectedPost.body}</div>
                </>
              ) : (
                <div className="blog-article__body">
                  sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_
                </div>
              )}
            </article>
          </div>
        </section>
      ) : null}
    </main>
  );
}
