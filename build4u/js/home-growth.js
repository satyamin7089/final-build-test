/* Homepage-only motion; fall back to the full static content without JS. */
(() => {
  const root = document.querySelector('.home-growth');
  if (!root) return;
  const one = (selector) => root.querySelector(selector);
  const all = (selector) => Array.from(root.querySelectorAll(selector));
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const fine = matchMedia('(hover: hover) and (pointer: fine)');
  const wide = matchMedia('(min-width: 1024px)');
  const pinned = matchMedia('(min-width: 1024px) and (min-height: 560px)');
  const clamp = (v, min, max) => Math.min(max, Math.max(min, v));

  const hero = one('.hg-hero');
  const wrap = one('.hg-diagram-wrap');
  const tip = one('.hg-diagram-tip');
  const zone = one('.hg-command-zone');
  const svg = one('.hg-diagram svg');
  const nodes = all('.hg-node');
  const pulses = all('.hg-pulse-dot').map((dot) => {
    const path = one(`#${dot.dataset.path}`);
    return { dot, path, length: path.getTotalLength() };
  });
  const particleLayer = one('.hg-layer-particles');
  const ticker = one('.hg-ticker-msg');
  const tickerText = one('.hg-ticker-text');
  const tickerIcon = ticker.querySelector('use');
  const stories = [
    ['zap', 'New lead from Website4U → CRM'],
    ['user-check', 'Auto-assigned to Riya (Sales)'],
    ['chat', 'Follow-up sent on WhatsApp • 42s'],
    ['star', 'Deal won • ₹85,000'],
  ];

  // SVG nodes support mouse, keyboard and taps without relying on the animation.
  let activeNode;
  const highlight = (node) => {
    activeNode = node;
    nodes.forEach((item) => {
      const selected = item === node;
      item.classList.toggle('is-highlighted', selected);
      item.classList.toggle('is-dimmed', Boolean(node) && !selected);
      one(`#hg-conn-${item.dataset.node}`).classList.toggle('is-highlighted', selected);
    });
    tip.classList.toggle('show', Boolean(node));
    if (!node) return;
    tip.textContent = node.dataset.tip;
    const target = node.getBoundingClientRect();
    const bounds = wrap.getBoundingClientRect();
    const half = tip.offsetWidth / 2;
    tip.style.left = `${clamp(target.left + target.width / 2 - bounds.left, half, bounds.width - half)}px`;
    tip.style.top = `${Math.max(0, target.top - bounds.top - tip.offsetHeight - 8)}px`;
  };
  nodes.forEach((node) => {
    node.addEventListener('pointerenter', (event) => { if (event.pointerType !== 'touch') highlight(node); });
    node.addEventListener('pointerleave', () => highlight(nodes.includes(document.activeElement) ? document.activeElement : null));
    node.addEventListener('focus', () => highlight(node));
    node.addEventListener('blur', () => highlight(null));
    node.addEventListener('pointerup', (event) => { if (event.pointerType === 'touch') highlight(node); });
    node.addEventListener('keydown', (event) => { if (event.key === 'Escape') highlight(null); });
  });
  document.addEventListener('pointerdown', (event) => {
    if (activeNode && !svg.contains(event.target)) highlight(null);
  });
  const tilt = (x, y) => {
    zone.style.setProperty('--hg-rx', `${-y * 6}deg`);
    zone.style.setProperty('--hg-ry', `${x * 6}deg`);
    zone.style.setProperty('--hg-x', `${x * 4}px`);
    zone.style.setProperty('--hg-y', `${y * 4}px`);
  };
  zone.addEventListener('pointermove', (event) => {
    if (!fine.matches || reduced.matches) return;
    const r = zone.getBoundingClientRect();
    tilt((event.clientX - r.left) / r.width * 2 - 1, (event.clientY - r.top) / r.height * 2 - 1);
  });
  zone.addEventListener('pointerleave', () => tilt(0, 0));
  const audit = one('.hg-magnetic');
  audit.addEventListener('pointermove', (event) => {
    if (!fine.matches || reduced.matches) return;
    const bounds = audit.getBoundingClientRect();
    const x = (event.clientX - bounds.left - bounds.width / 2) * .12;
    const y = (event.clientY - bounds.top - bounds.height / 2) * .18;
    audit.style.translate = `${x}px ${y}px`;
  });
  audit.addEventListener('pointerleave', () => { audit.style.translate = ''; });

  // Run counters once, and pause the continuous diagram and ticker offscreen.
  const counters = all('.hg-stat-num [data-count]').map((el) => ({ el, final: el.textContent.trim() }));
  const particles = Array.from({ length: 6 }, (_, index) => {
    const dot = document.createElementNS(svg.namespaceURI, 'circle');
    dot.setAttribute('class', 'hg-particle');
    dot.setAttribute('r', '2.5');
    particleLayer.append(dot);
    return { dot, index };
  });
  let heroVisible = false;
  let countersDone = false;
  let start = null;
  let frame = 0;
  let story = 0;
  let tick = 0;
  const point = (dot, x, y) => {
    dot.setAttribute('cx', x);
    dot.setAttribute('cy', y);
  };
  const animateHero = (now) => {
    frame = 0;
    if (!heroVisible || reduced.matches) return;
    if (start === null) start = now;
    const elapsed = now - start;
    if (!countersDone) {
      const progress = clamp(elapsed / 1100, 0, 1);
      counters.forEach(({ el, final }) => {
        el.textContent = progress === 1 ? final : `${el.dataset.prefix || ''}${Math.round(Number(el.dataset.count) * (1 - (1 - progress) ** 3))}${el.dataset.suffix || ''}`;
      });
      countersDone = progress === 1;
    }
    pulses.forEach(({ dot, path, length }, index) => {
      const p = ((elapsed + index * 760) % 3500) / 3500;
      const position = path.getPointAtLength(p * length);
      point(dot, position.x, position.y);
      dot.style.opacity = Math.sin(p * Math.PI);
    });
    particles.forEach(({ dot, index }) => {
      const time = elapsed + index * 810;
      const p = (time % 4800) / 4800;
      const { path, length } = pulses[(Math.floor(time / 4800) + index) % pulses.length];
      const origin = path.getPointAtLength(0);
      if (p < .32) {
        const ratio = p / .32;
        point(dot, origin.x + (origin.x - 360) * .2 * (1 - ratio), origin.y + (origin.y - 260) * .2 * (1 - ratio));
      } else {
        const position = path.getPointAtLength((p - .32) / .68 * length);
        point(dot, position.x, position.y);
      }
      dot.style.opacity = .75 * Math.sin(p * Math.PI);
    });
    if (elapsed - tick >= 2500) {
      tick = elapsed;
      story = (story + 1) % stories.length;
      tickerIcon.setAttribute('href', `#hg-i-${stories[story][0]}`);
      tickerText.textContent = stories[story][1];
      ticker.animate([{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'none' }], { duration: 300 });
    }
    frame = requestAnimationFrame(animateHero);
  };
  const syncHero = () => {
    if (heroVisible && !reduced.matches && !frame) frame = requestAnimationFrame(animateHero);
    if (reduced.matches) {
      tilt(0, 0);
      counters.forEach(({ el, final }) => { el.textContent = final; });
      countersDone = true;
    }
  };

  // One nine-second loop, including the final CRM confirmation hold.
  const chat = one('.hg-visual-card');
  const messages = all('.hg-wa-msg');
  const typing = one('.hg-wa-typing');
  let chatVisible = false;
  let chatTimers = [];
  const resetChat = () => {
    chatTimers.forEach(clearTimeout);
    chatTimers = [];
    chat.classList.remove('hg-chat-playing');
    typing.classList.add('is-hidden');
    messages.forEach((message) => message.classList.remove('is-visible'));
  };
  const playChat = () => {
    resetChat();
    if (!chatVisible || reduced.matches) return;
    chat.classList.add('hg-chat-playing');
    messages[0].classList.add('is-visible');
    [700, 2300, 4000].forEach((time, index) => {
      chatTimers.push(setTimeout(() => typing.classList.remove('is-hidden'), time));
      chatTimers.push(setTimeout(() => {
        typing.classList.add('is-hidden');
        messages[index + 1].classList.add('is-visible');
      }, time + 700));
    });
    chatTimers.push(setTimeout(playChat, 9000));
  };

  // Keep the mobile track aligned to the actual first and last step centers.
  const workflow = one('.growth-workflow');
  const flow = one('.hg-flow');
  const steps = all('.hg-flow-node');
  const dot = one('.hg-flow-dot');
  const tracks = [one('#hg-flowPathH'), one('#hg-flowPathV')];
  const vertical = one('.hg-flow-track--v');
  let flowFrame = 0;
  const updateFlow = () => {
    flowFrame = 0;
    const enabled = !reduced.matches;
    workflow.classList.toggle('hg-flow-enhanced', enabled);
    const centers = steps.map((step) => step.offsetTop + step.querySelector('.hg-flow-circle').offsetHeight / 2);
    const first = centers[0];
    const distance = centers[centers.length - 1] - first;
    const rect = workflow.getBoundingClientRect();
    const progress = !enabled ? 1 : pinned.matches
      ? clamp(-rect.top / 1200, 0, 1)
      : clamp((innerHeight * .7 - rect.top) / (rect.height + innerHeight * .1), 0, 1);
    vertical.style.top = `${first}px`;
    vertical.style.height = `${Math.max(0, distance)}px`;
    if (wide.matches) {
      dot.style.left = `${8.33 + progress * 83.33}%`;
      dot.style.top = '28px';
    } else {
      dot.style.left = '28px';
      dot.style.top = `${first + distance * progress}px`;
    }
    tracks.forEach((path) => {
      path.style.strokeDasharray = '100';
      path.style.strokeDashoffset = `${100 * (1 - progress)}`;
    });
    steps.forEach((step, index) => {
      const threshold = wide.matches || !distance ? index / (steps.length - 1) : (centers[index] - first) / distance;
      step.classList.toggle('active', progress >= threshold - .02);
    });
  };
  const scheduleFlow = () => { if (!flowFrame) flowFrame = requestAnimationFrame(updateFlow); };
  addEventListener('scroll', scheduleFlow, { passive: true });
  addEventListener('resize', scheduleFlow);
  if ('ResizeObserver' in window) new ResizeObserver(scheduleFlow).observe(flow);
  updateFlow();

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.target === hero) {
          heroVisible = entry.isIntersecting;
          syncHero();
        } else {
          chatVisible = entry.isIntersecting;
          playChat();
        }
      });
    }, { threshold: 0.15 });
    observer.observe(hero);
    observer.observe(chat);
  }
  reduced.addEventListener('change', () => {
    syncHero();
    playChat();
    scheduleFlow();
  });
})();
