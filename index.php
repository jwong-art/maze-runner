<?php
$appVersion = '0.1.0';
$seed = random_int(1, PHP_INT_MAX);
?>
<!doctype html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>迷宫寻路</title>
  <style>
    :root {
      color-scheme: dark;
      --bg: #121414;
      --panel: rgba(22, 26, 25, 0.86);
      --panel-strong: rgba(15, 18, 17, 0.94);
      --line: rgba(255, 255, 255, 0.14);
      --text: #f4f1e9;
      --muted: #b9b4aa;
      --accent: #7be0b2;
      --accent-2: #f7c66b;
      --danger: #ff8c7a;
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      width: 100%;
      height: 100%;
      margin: 0;
      overflow: hidden;
      background:
        radial-gradient(circle at 18% 18%, rgba(123, 224, 178, 0.14), transparent 28%),
        radial-gradient(circle at 82% 78%, rgba(247, 198, 107, 0.14), transparent 30%),
        linear-gradient(135deg, #141716, #0d0f10 58%, #171514);
      color: var(--text);
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      letter-spacing: 0;
    }

    button {
      font: inherit;
    }

    .app {
      position: fixed;
      inset: 0;
      display: grid;
      grid-template-rows: auto 1fr auto;
      gap: 12px;
      padding: 16px;
    }

    .topbar {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: center;
      gap: 12px;
      min-height: 64px;
      padding: 12px 14px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: var(--panel);
      backdrop-filter: blur(16px);
      box-shadow: 0 16px 42px rgba(0, 0, 0, 0.24);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .mark {
      width: 42px;
      height: 42px;
      flex: 0 0 auto;
      border-radius: 8px;
      display: grid;
      place-items: center;
      background:
        linear-gradient(135deg, rgba(123, 224, 178, 0.95), rgba(247, 198, 107, 0.96));
      color: #121414;
      box-shadow: 0 0 28px rgba(123, 224, 178, 0.24);
      font-size: 25px;
      font-weight: 900;
    }

    h1 {
      margin: 0;
      font-size: 22px;
      line-height: 1.1;
      letter-spacing: 0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .subline {
      margin-top: 4px;
      color: var(--muted);
      font-size: 13px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .stats {
      display: flex;
      gap: 8px;
      align-items: center;
      justify-content: flex-end;
      flex-wrap: wrap;
    }

    .stat {
      min-width: 84px;
      padding: 8px 10px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.06);
    }

    .stat span {
      display: block;
      color: var(--muted);
      font-size: 11px;
      line-height: 1.2;
    }

    .stat strong {
      display: block;
      margin-top: 3px;
      font-size: 18px;
      line-height: 1;
      font-variant-numeric: tabular-nums;
    }

    .new-game {
      width: 42px;
      height: 42px;
      border: 1px solid rgba(123, 224, 178, 0.36);
      border-radius: 8px;
      cursor: pointer;
      display: grid;
      place-items: center;
      color: #10221b;
      background: var(--accent);
      box-shadow: 0 10px 26px rgba(123, 224, 178, 0.2);
      transition: transform 150ms ease, filter 150ms ease;
    }

    .new-game:hover {
      filter: brightness(1.06);
      transform: translateY(-1px);
    }

    .new-game:active {
      transform: translateY(1px);
    }

    .game-wrap {
      position: relative;
      min-height: 0;
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 8px;
      overflow: hidden;
      background: #0f1212;
      box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.03), 0 22px 70px rgba(0, 0, 0, 0.35);
    }

    canvas {
      width: 100%;
      height: 100%;
      display: block;
      touch-action: none;
      image-rendering: auto;
    }

    .toast {
      position: absolute;
      left: 50%;
      top: 16px;
      transform: translateX(-50%);
      max-width: calc(100% - 32px);
      padding: 10px 13px;
      border: 1px solid rgba(247, 198, 107, 0.35);
      border-radius: 8px;
      background: rgba(20, 18, 14, 0.88);
      color: #ffe4a5;
      font-size: 13px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 180ms ease, transform 180ms ease;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .toast.show {
      opacity: 1;
      transform: translate(-50%, 4px);
    }

    .footer {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      gap: 12px;
      align-items: center;
      min-height: 54px;
      padding: 10px 12px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: var(--panel);
      backdrop-filter: blur(16px);
    }

    .hint {
      color: var(--muted);
      font-size: 13px;
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
    }

    .keys {
      display: grid;
      grid-template-columns: repeat(3, 42px);
      grid-template-rows: repeat(2, 36px);
      gap: 6px;
    }

    .key {
      border: 1px solid var(--line);
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.07);
      color: var(--text);
      cursor: pointer;
      display: grid;
      place-items: center;
      user-select: none;
    }

    .key:hover {
      background: rgba(255, 255, 255, 0.11);
    }

    .key.up {
      grid-column: 2;
    }

    .key.left {
      grid-column: 1;
      grid-row: 2;
    }

    .key.down {
      grid-column: 2;
      grid-row: 2;
    }

    .key.right {
      grid-column: 3;
      grid-row: 2;
    }

    .win {
      position: absolute;
      inset: 0;
      display: none;
      place-items: center;
      padding: 18px;
      background: rgba(7, 9, 9, 0.64);
      backdrop-filter: blur(8px);
    }

    .win.open {
      display: grid;
    }

    .win-panel {
      width: min(420px, 100%);
      border: 1px solid rgba(123, 224, 178, 0.38);
      border-radius: 8px;
      background: var(--panel-strong);
      box-shadow: 0 26px 80px rgba(0, 0, 0, 0.42);
      padding: 18px;
      text-align: center;
    }

    .win-panel h2 {
      margin: 0 0 10px;
      font-size: 25px;
    }

    .win-panel p {
      margin: 0 0 16px;
      color: var(--muted);
      line-height: 1.55;
    }

    .win-actions {
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .primary,
    .secondary {
      min-width: 118px;
      height: 42px;
      border-radius: 8px;
      border: 1px solid var(--line);
      cursor: pointer;
      color: var(--text);
      background: rgba(255, 255, 255, 0.08);
    }

    .primary {
      color: #10221b;
      border-color: rgba(123, 224, 178, 0.42);
      background: var(--accent);
      font-weight: 700;
    }

    @media (max-width: 760px) {
      .app {
        padding: 10px;
        gap: 10px;
      }

      .topbar {
        grid-template-columns: 1fr;
        min-height: auto;
      }

      .brand {
        gap: 10px;
      }

      .mark {
        width: 36px;
        height: 36px;
        font-size: 21px;
      }

      h1 {
        font-size: 19px;
      }

      .stats {
        justify-content: stretch;
      }

      .stat {
        min-width: 0;
        flex: 1;
      }

      .footer {
        grid-template-columns: 1fr;
      }

      .hint {
        white-space: normal;
      }

      .keys {
        justify-self: center;
      }
    }

    @media (max-width: 430px) {
      .stat strong {
        font-size: 16px;
      }

      .stat {
        padding: 7px 8px;
      }
    }
  </style>
</head>
<body>
  <main class="app">
    <header class="topbar">
      <div class="brand">
        <div class="mark" aria-hidden="true">迷</div>
        <div>
          <h1>迷宫寻路</h1>
          <div class="subline" id="mazeMeta">本局迷宫</div>
        </div>
      </div>
      <div class="stats" aria-live="polite">
        <div class="stat"><span>倒计时</span><strong id="time">01:40</strong></div>
        <div class="stat"><span>步数</span><strong id="steps">0</strong></div>
        <div class="stat"><span>最佳</span><strong id="best">--</strong></div>
        <button class="new-game" id="newGame" title="刷新新迷宫" aria-label="刷新新迷宫">↻</button>
      </div>
    </header>

    <section class="game-wrap" id="gameWrap">
      <canvas id="game" aria-label="迷宫游戏画布"></canvas>
      <div class="toast" id="toast">这里走不通</div>
      <div class="win" id="win">
        <div class="win-panel">
          <h2 id="winTitle">到达出口</h2>
          <p id="winText"></p>
          <div class="win-actions">
            <button class="primary" id="again">新迷宫</button>
            <button class="secondary" id="closeWin">看看地图</button>
          </div>
        </div>
      </div>
    </section>

    <footer class="footer">
      <div class="hint">目标：抵达金色出口 · 按住方向键可连续移动</div>
      <div class="keys" aria-label="移动按钮">
        <button class="key up" data-dir="0,-1" aria-label="向上">↑</button>
        <button class="key left" data-dir="-1,0" aria-label="向左">←</button>
        <button class="key down" data-dir="0,1" aria-label="向下">↓</button>
        <button class="key right" data-dir="1,0" aria-label="向右">→</button>
      </div>
    </footer>
  </main>

  <script>
    (() => {
      const seed = <?php echo json_encode((string) $seed); ?>;
      const appVersion = <?php echo json_encode($appVersion); ?>;
      const canvas = document.getElementById("game");
      const ctx = canvas.getContext("2d");
      const wrap = document.getElementById("gameWrap");
      const timeEl = document.getElementById("time");
      const stepsEl = document.getElementById("steps");
      const bestEl = document.getElementById("best");
      const metaEl = document.getElementById("mazeMeta");
      const toast = document.getElementById("toast");
      const win = document.getElementById("win");
      const winTitle = document.getElementById("winTitle");
      const winText = document.getElementById("winText");
      const bestKey = "maze-runner-best-v1";
      const timeLimitSeconds = 100;
      const timeLimitMs = timeLimitSeconds * 1000;

      const WALL_N = 1;
      const WALL_E = 2;
      const WALL_S = 4;
      const WALL_W = 8;
      const DIRS = [
        { dx: 0, dy: -1, wall: WALL_N, opposite: WALL_S },
        { dx: 1, dy: 0, wall: WALL_E, opposite: WALL_W },
        { dx: 0, dy: 1, wall: WALL_S, opposite: WALL_N },
        { dx: -1, dy: 0, wall: WALL_W, opposite: WALL_E }
      ];

      function hashString(value) {
        let h = 2166136261 >>> 0;
        for (let i = 0; i < value.length; i += 1) {
          h ^= value.charCodeAt(i);
          h = Math.imul(h, 16777619);
        }
        return h >>> 0;
      }

      function makeRng(seedText) {
        let state = hashString(seedText) || 1;
        return () => {
          state += 0x6D2B79F5;
          let t = state;
          t = Math.imul(t ^ (t >>> 15), t | 1);
          t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
          return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
        };
      }

      const rng = makeRng(seed);
      const randInt = (min, max) => Math.floor(rng() * (max - min + 1)) + min;
      const shuffle = (arr) => {
        for (let i = arr.length - 1; i > 0; i -= 1) {
          const j = Math.floor(rng() * (i + 1));
          [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
      };

      const isSmall = Math.min(window.innerWidth, window.innerHeight) < 720;
      const cols = randInt(isSmall ? 12 : 17, isSmall ? 16 : 24);
      const rows = randInt(isSmall ? 12 : 13, isSmall ? 17 : 19);
      const maze = generateMaze(cols, rows);
      const player = { x: 0, y: 0, px: 0, py: 0, targetX: 0, targetY: 0 };
      const exit = findFarthestCell(maze, 0, 0);
      const sparkle = Array.from({ length: 36 }, () => ({
        x: rng(),
        y: rng(),
        r: 0.5 + rng() * 1.8,
        phase: rng() * Math.PI * 2
      }));

      let cell = 20;
      let ox = 0;
      let oy = 0;
      let startedAt = performance.now();
      let won = false;
      let steps = 0;
      let lastToastAt = 0;
      let lastFrame = performance.now();
      let heldDir = null;
      let heldMoveTimer = null;
      const holdMoveMs = 105;
      const keyMap = {
        ArrowUp: [0, -1],
        ArrowDown: [0, 1],
        ArrowLeft: [-1, 0],
        ArrowRight: [1, 0],
        w: [0, -1],
        s: [0, 1],
        a: [-1, 0],
        d: [1, 0],
        W: [0, -1],
        S: [0, 1],
        A: [-1, 0],
        D: [1, 0]
      };

      metaEl.textContent = `${cols} × ${rows} 随机迷宫 · v${appVersion} · 种子 ${seed.slice(-6)}`;
      bestEl.textContent = formatBest(localStorage.getItem(bestKey));

      function generateMaze(width, height) {
        const cells = Array.from({ length: width * height }, () => ({
          walls: WALL_N | WALL_E | WALL_S | WALL_W,
          seen: false
        }));
        const index = (x, y) => y * width + x;
        const stack = [{ x: 0, y: 0 }];
        cells[index(0, 0)].seen = true;

        while (stack.length > 0) {
          const current = stack[stack.length - 1];
          const choices = shuffle(DIRS.slice()).filter((dir) => {
            const nx = current.x + dir.dx;
            const ny = current.y + dir.dy;
            return nx >= 0 && nx < width && ny >= 0 && ny < height && !cells[index(nx, ny)].seen;
          });

          if (choices.length === 0) {
            stack.pop();
            continue;
          }

          const dir = choices[0];
          const next = { x: current.x + dir.dx, y: current.y + dir.dy };
          cells[index(current.x, current.y)].walls &= ~dir.wall;
          cells[index(next.x, next.y)].walls &= ~dir.opposite;
          cells[index(next.x, next.y)].seen = true;
          stack.push(next);
        }

        const extraPassages = Math.floor(width * height * 0.08);
        for (let i = 0; i < extraPassages; i += 1) {
          const x = randInt(0, width - 1);
          const y = randInt(0, height - 1);
          const dirs = shuffle(DIRS.slice()).filter((dir) => {
            const nx = x + dir.dx;
            const ny = y + dir.dy;
            return nx >= 0 && nx < width && ny >= 0 && ny < height;
          });
          if (!dirs.length) continue;
          const dir = dirs[0];
          const nx = x + dir.dx;
          const ny = y + dir.dy;
          cells[index(x, y)].walls &= ~dir.wall;
          cells[index(nx, ny)].walls &= ~dir.opposite;
        }

        return { width, height, cells, index };
      }

      function findFarthestCell(map, sx, sy) {
        const q = [{ x: sx, y: sy, d: 0 }];
        const visited = new Set([`${sx},${sy}`]);
        let farthest = q[0];

        for (let head = 0; head < q.length; head += 1) {
          const node = q[head];
          if (node.d > farthest.d) farthest = node;
          const current = map.cells[map.index(node.x, node.y)];
          for (const dir of DIRS) {
            if (current.walls & dir.wall) continue;
            const nx = node.x + dir.dx;
            const ny = node.y + dir.dy;
            const key = `${nx},${ny}`;
            if (visited.has(key)) continue;
            visited.add(key);
            q.push({ x: nx, y: ny, d: node.d + 1 });
          }
        }

        return farthest;
      }

      function resize() {
        const rect = wrap.getBoundingClientRect();
        const scale = window.devicePixelRatio || 1;
        canvas.width = Math.max(320, Math.floor(rect.width * scale));
        canvas.height = Math.max(260, Math.floor(rect.height * scale));
        ctx.setTransform(scale, 0, 0, scale, 0, 0);

        const w = rect.width;
        const h = rect.height;
        cell = Math.floor(Math.min((w - 32) / maze.width, (h - 32) / maze.height));
        cell = Math.max(12, cell);
        ox = Math.round((w - cell * maze.width) / 2);
        oy = Math.round((h - cell * maze.height) / 2);
      }

      function canMove(dx, dy) {
        const dir = DIRS.find((item) => item.dx === dx && item.dy === dy);
        if (!dir) return false;
        const nx = player.x + dx;
        const ny = player.y + dy;
        if (nx < 0 || nx >= maze.width || ny < 0 || ny >= maze.height) return false;
        const current = maze.cells[maze.index(player.x, player.y)];
        return (current.walls & dir.wall) === 0;
      }

      function move(dx, dy) {
        if (won) return;
        if (isTimeUp()) {
          fail();
          return;
        }
        if (!canMove(dx, dy)) {
          showToast();
          return;
        }
        player.x += dx;
        player.y += dy;
        player.targetX = player.x;
        player.targetY = player.y;
        steps += 1;
        stepsEl.textContent = String(steps);
        if (player.x === exit.x && player.y === exit.y) finish();
      }

      function finish() {
        won = true;
        const elapsed = Math.floor((performance.now() - startedAt) / 1000);
        const best = Number(localStorage.getItem(bestKey) || "0");
        if (!best || elapsed < best) {
          localStorage.setItem(bestKey, String(elapsed));
          bestEl.textContent = formatBest(String(elapsed));
        }
        winTitle.textContent = "到达出口";
        winText.textContent = `用时 ${formatTime(elapsed)}，共走 ${steps} 步。`;
        win.classList.add("open");
      }

      function fail() {
        if (won) return;
        won = true;
        stopHeldMove();
        timeEl.textContent = "00:00";
        winTitle.textContent = "任务失败";
        winText.textContent = `100 秒倒计时结束，未能走出迷宫。本局共走 ${steps} 步。`;
        win.classList.add("open");
      }

      function getRemainingMs() {
        return Math.max(0, timeLimitMs - (performance.now() - startedAt));
      }

      function isTimeUp() {
        return getRemainingMs() <= 0;
      }

      function showToast() {
        const now = performance.now();
        if (now - lastToastAt < 180) return;
        lastToastAt = now;
        toast.classList.add("show");
        clearTimeout(showToast.timer);
        showToast.timer = setTimeout(() => toast.classList.remove("show"), 620);
      }

      function formatBest(value) {
        const seconds = Number(value || "0");
        return seconds > 0 ? formatTime(seconds) : "--";
      }

      function formatTime(seconds) {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return `${String(m).padStart(2, "0")}:${String(s).padStart(2, "0")}`;
      }

      function sameDir(left, right) {
        return Boolean(left && right && left[0] === right[0] && left[1] === right[1]);
      }

      function stopHeldMove(dir = null) {
        if (dir && !sameDir(dir, heldDir)) return;
        heldDir = null;
        if (heldMoveTimer) {
          clearInterval(heldMoveTimer);
          heldMoveTimer = null;
        }
      }

      function startHeldMove(dir) {
        if (won) return;
        if (sameDir(dir, heldDir)) return;
        stopHeldMove();
        heldDir = dir;
        move(dir[0], dir[1]);
        heldMoveTimer = setInterval(() => {
          if (!heldDir || won) {
            stopHeldMove();
            return;
          }
          move(heldDir[0], heldDir[1]);
        }, holdMoveMs);
      }

      function draw(now) {
        const dt = Math.min(32, now - lastFrame) / 1000;
        lastFrame = now;
        if (!won) {
          const remaining = Math.ceil(getRemainingMs() / 1000);
          timeEl.textContent = formatTime(remaining);
          if (remaining <= 0) {
            fail();
          }
        }

        player.px += (player.targetX - player.px) * Math.min(1, dt * 15);
        player.py += (player.targetY - player.py) * Math.min(1, dt * 15);

        const rect = wrap.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width, rect.height);
        drawBackground(rect.width, rect.height, now);
        drawMaze(now);
        drawExit(now);
        drawPlayer(now);
        requestAnimationFrame(draw);
      }

      function drawBackground(width, height, now) {
        const g = ctx.createLinearGradient(0, 0, width, height);
        g.addColorStop(0, "#121817");
        g.addColorStop(0.58, "#0c1010");
        g.addColorStop(1, "#19140f");
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, width, height);

        ctx.save();
        ctx.globalAlpha = 0.35;
        for (const star of sparkle) {
          const pulse = 0.45 + Math.sin(now / 700 + star.phase) * 0.25;
          ctx.fillStyle = star.x < 0.5 ? "#7be0b2" : "#f7c66b";
          ctx.beginPath();
          ctx.arc(star.x * width, star.y * height, Math.max(0.3, star.r * pulse), 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.restore();
      }

      function drawMaze(now) {
        ctx.save();
        ctx.translate(ox, oy);
        ctx.fillStyle = "rgba(255, 255, 255, 0.035)";
        ctx.fillRect(0, 0, maze.width * cell, maze.height * cell);

        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            const shade = (x + y) % 2 === 0 ? "rgba(255,255,255,0.032)" : "rgba(255,255,255,0.018)";
            ctx.fillStyle = shade;
            ctx.fillRect(x * cell + 1, y * cell + 1, cell - 2, cell - 2);
          }
        }

        const pathGlow = ctx.createRadialGradient(
          (player.px + 0.5) * cell,
          (player.py + 0.5) * cell,
          cell * 0.5,
          (player.px + 0.5) * cell,
          (player.py + 0.5) * cell,
          cell * 4.2
        );
        pathGlow.addColorStop(0, "rgba(123,224,178,0.20)");
        pathGlow.addColorStop(1, "rgba(123,224,178,0)");
        ctx.fillStyle = pathGlow;
        ctx.fillRect(0, 0, maze.width * cell, maze.height * cell);

        ctx.lineWidth = Math.max(2, Math.floor(cell * 0.12));
        ctx.lineCap = "round";
        ctx.strokeStyle = "#dfd6c4";
        ctx.shadowColor = "rgba(255, 245, 215, 0.24)";
        ctx.shadowBlur = 8;

        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            const walls = maze.cells[maze.index(x, y)].walls;
            const left = x * cell;
            const top = y * cell;
            ctx.beginPath();
            if (walls & WALL_N) {
              ctx.moveTo(left, top);
              ctx.lineTo(left + cell, top);
            }
            if (walls & WALL_E) {
              ctx.moveTo(left + cell, top);
              ctx.lineTo(left + cell, top + cell);
            }
            if (walls & WALL_S) {
              ctx.moveTo(left + cell, top + cell);
              ctx.lineTo(left, top + cell);
            }
            if (walls & WALL_W) {
              ctx.moveTo(left, top + cell);
              ctx.lineTo(left, top);
            }
            ctx.stroke();
          }
        }

        ctx.restore();
      }

      function drawExit(now) {
        const cx = ox + (exit.x + 0.5) * cell;
        const cy = oy + (exit.y + 0.5) * cell;
        const pulse = 0.5 + Math.sin(now / 260) * 0.5;

        ctx.save();
        ctx.shadowColor = "rgba(247,198,107,0.8)";
        ctx.shadowBlur = 20 + pulse * 14;
        ctx.fillStyle = "#f7c66b";
        roundRect(cx - cell * 0.31, cy - cell * 0.31, cell * 0.62, cell * 0.62, Math.max(3, cell * 0.12));
        ctx.fill();
        ctx.fillStyle = "rgba(48,34,12,0.86)";
        ctx.fillRect(cx - cell * 0.08, cy - cell * 0.2, cell * 0.16, cell * 0.4);
        ctx.restore();
      }

      function drawPlayer(now) {
        const cx = ox + (player.px + 0.5) * cell;
        const cy = oy + (player.py + 0.5) * cell;
        const bob = Math.sin(now / 110) * Math.min(2.2, cell * 0.06);

        ctx.save();
        ctx.translate(cx, cy + bob);
        ctx.shadowColor = "rgba(123,224,178,0.55)";
        ctx.shadowBlur = 16;
        ctx.fillStyle = "rgba(0,0,0,0.28)";
        ctx.beginPath();
        ctx.ellipse(0, cell * 0.33, cell * 0.25, cell * 0.08, 0, 0, Math.PI * 2);
        ctx.fill();

        ctx.shadowBlur = 0;
        ctx.strokeStyle = "#121414";
        ctx.lineWidth = Math.max(1.5, cell * 0.08);
        ctx.lineCap = "round";
        ctx.beginPath();
        ctx.moveTo(0, -cell * 0.03);
        ctx.lineTo(0, cell * 0.22);
        ctx.moveTo(-cell * 0.18, cell * 0.08);
        ctx.lineTo(cell * 0.18, cell * 0.08);
        ctx.moveTo(0, cell * 0.22);
        ctx.lineTo(-cell * 0.16, cell * 0.35);
        ctx.moveTo(0, cell * 0.22);
        ctx.lineTo(cell * 0.16, cell * 0.35);
        ctx.stroke();

        ctx.fillStyle = "#7be0b2";
        ctx.beginPath();
        ctx.arc(0, -cell * 0.18, cell * 0.16, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillStyle = "#10221b";
        ctx.beginPath();
        ctx.arc(-cell * 0.05, -cell * 0.2, Math.max(1, cell * 0.025), 0, Math.PI * 2);
        ctx.arc(cell * 0.05, -cell * 0.2, Math.max(1, cell * 0.025), 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
      }

      function roundRect(x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
      }

      window.addEventListener("resize", resize);
      window.addEventListener("keydown", (event) => {
        const dir = keyMap[event.key];
        if (!dir) return;
        event.preventDefault();
        startHeldMove(dir);
      }, { passive: false });

      window.addEventListener("keyup", (event) => {
        const dir = keyMap[event.key];
        if (!dir) return;
        event.preventDefault();
        stopHeldMove(dir);
      }, { passive: false });

      window.addEventListener("blur", () => stopHeldMove());

      document.querySelectorAll("[data-dir]").forEach((button) => {
        button.addEventListener("pointerdown", (event) => {
          event.preventDefault();
          const [dx, dy] = button.dataset.dir.split(",").map(Number);
          startHeldMove([dx, dy]);
          button.setPointerCapture?.(event.pointerId);
        }, { passive: false });
        button.addEventListener("pointerup", () => stopHeldMove());
        button.addEventListener("pointercancel", () => stopHeldMove());
        button.addEventListener("pointerleave", () => stopHeldMove());
      });

      document.getElementById("newGame").addEventListener("click", () => {
        window.location.href = `${window.location.pathname}?r=${Date.now()}`;
      });
      document.getElementById("again").addEventListener("click", () => {
        window.location.href = `${window.location.pathname}?r=${Date.now()}`;
      });
      document.getElementById("closeWin").addEventListener("click", () => {
        win.classList.remove("open");
      });

      resize();
      requestAnimationFrame(draw);
    })();
  </script>
</body>
</html>
