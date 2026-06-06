<?php
$appVersion = '0.7.0';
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

    .welcome {
      position: fixed;
      inset: 0;
      z-index: 5;
      display: none;
      place-items: center;
      padding: 18px;
      background:
        radial-gradient(circle at 22% 20%, rgba(123, 224, 178, 0.18), transparent 30%),
        radial-gradient(circle at 78% 76%, rgba(247, 198, 107, 0.16), transparent 32%),
        rgba(8, 10, 10, 0.86);
      backdrop-filter: blur(10px);
    }

    .welcome.open {
      display: grid;
    }

    .welcome-panel {
      width: min(720px, 100%);
      max-height: calc(100vh - 36px);
      overflow: auto;
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 8px;
      background: var(--panel-strong);
      box-shadow: 0 30px 90px rgba(0, 0, 0, 0.48);
      padding: 22px;
    }

    .welcome-head {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      align-items: end;
      gap: 12px;
      margin-bottom: 16px;
    }

    .welcome h2 {
      margin: 0;
      font-size: 28px;
      line-height: 1.1;
    }

    .welcome p {
      margin: 8px 0 0;
      color: var(--muted);
      line-height: 1.5;
    }

    .version-badge {
      justify-self: end;
      padding: 6px 9px;
      border: 1px solid var(--line);
      border-radius: 8px;
      color: var(--muted);
      font-size: 12px;
      font-variant-numeric: tabular-nums;
    }

    .welcome-view {
      display: none;
    }

    .welcome-view.open {
      display: block;
    }

    .mode-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-top: 18px;
    }

    .mode-card {
      min-height: 128px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.06);
      color: var(--text);
      cursor: pointer;
      padding: 16px;
      text-align: left;
      transition: border-color 150ms ease, background 150ms ease, transform 150ms ease;
    }

    .mode-card:hover {
      border-color: rgba(123, 224, 178, 0.48);
      background: rgba(123, 224, 178, 0.12);
      transform: translateY(-1px);
    }

    .mode-card strong,
    .mode-card span {
      display: block;
    }

    .mode-card strong {
      font-size: 21px;
      line-height: 1.2;
    }

    .mode-card span {
      margin-top: 10px;
      color: var(--muted);
      line-height: 1.5;
      font-size: 13px;
    }

    .level-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 8px;
      margin: 18px 0;
    }

    .level-card {
      min-height: 72px;
      border: 1px solid var(--line);
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.06);
      color: var(--text);
      cursor: pointer;
      text-align: left;
      padding: 10px;
      transition: border-color 150ms ease, background 150ms ease, transform 150ms ease;
    }

    .level-card:hover,
    .level-card.active {
      border-color: rgba(123, 224, 178, 0.48);
      background: rgba(123, 224, 178, 0.12);
    }

    .level-card.night {
      border-color: rgba(247, 198, 107, 0.22);
      background: rgba(247, 198, 107, 0.055);
    }

    .level-card.night:hover,
    .level-card.night.active {
      border-color: rgba(247, 198, 107, 0.5);
      background: rgba(247, 198, 107, 0.12);
    }

    .level-card.fog {
      border-color: rgba(164, 211, 224, 0.24);
      background: rgba(164, 211, 224, 0.055);
    }

    .level-card.fog:hover,
    .level-card.fog.active {
      border-color: rgba(164, 211, 224, 0.52);
      background: rgba(164, 211, 224, 0.12);
    }

    .level-card.monster {
      box-shadow: inset 0 0 0 1px rgba(255, 140, 122, 0.1);
    }

    .level-card.monster em {
      color: var(--danger);
    }

    .level-card:hover {
      transform: translateY(-1px);
    }

    .level-card strong,
    .level-card span {
      display: block;
    }

    .level-card strong {
      font-size: 16px;
      line-height: 1.2;
    }

    .level-card span {
      margin-top: 6px;
      color: var(--muted);
      font-size: 12px;
      font-variant-numeric: tabular-nums;
    }

    .level-card em {
      display: block;
      margin-top: 5px;
      color: var(--accent-2);
      font-size: 11px;
      font-style: normal;
    }

    .welcome-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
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

      .welcome-panel {
        max-height: calc(100vh - 28px);
        overflow: auto;
        padding: 16px;
      }

      .welcome-head {
        grid-template-columns: 1fr;
        align-items: start;
      }

      .version-badge {
        justify-self: start;
      }

      .level-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .mode-grid {
        grid-template-columns: 1fr;
      }

      .welcome-actions {
        justify-content: stretch;
      }

      .welcome-actions button {
        flex: 1;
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
        <div class="stat"><span>关卡</span><strong id="level">--</strong></div>
        <div class="stat"><span>倒计时</span><strong id="time">01:40</strong></div>
        <div class="stat"><span>步数</span><strong id="steps">0</strong></div>
        <div class="stat"><span>最佳</span><strong id="best">--</strong></div>
        <button class="new-game" id="newGame" title="返回首页" aria-label="返回首页">↻</button>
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
            <button class="primary" id="again">下一关</button>
            <button class="secondary" id="closeWin">返回关卡</button>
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

    <section class="welcome open" id="welcome" aria-label="关卡选择">
      <div class="welcome-panel">
        <div class="welcome-head">
          <div>
            <h2>迷宫寻路</h2>
            <p id="welcomeText">选择一种挑战方式。</p>
          </div>
          <div class="version-badge" id="welcomeVersion">v0.7.0</div>
        </div>
        <div class="welcome-view open" id="modeView">
          <div class="mode-grid">
            <button class="mode-card" id="adventureMode" type="button">
              <strong>冒险模式</strong>
              <span>从第 1 关开始，必须一关一关通过。</span>
            </button>
            <button class="mode-card" id="selectMode" type="button">
              <strong>选关模式</strong>
              <span>自由选择任意关卡，直接开始挑战。</span>
            </button>
          </div>
        </div>
        <div class="welcome-view" id="levelSelectView">
          <div class="level-grid" id="levelGrid"></div>
          <div class="welcome-actions">
            <button class="secondary" id="backToModes" type="button">返回首页</button>
            <button class="primary" id="startGame" type="button">开始游戏</button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    (() => {
      const seed = <?php echo json_encode((string) $seed); ?>;
      const appVersion = <?php echo json_encode($appVersion); ?>;
      const canvas = document.getElementById("game");
      const ctx = canvas.getContext("2d");
      const wrap = document.getElementById("gameWrap");
      const levelEl = document.getElementById("level");
      const timeEl = document.getElementById("time");
      const stepsEl = document.getElementById("steps");
      const bestEl = document.getElementById("best");
      const metaEl = document.getElementById("mazeMeta");
      const toast = document.getElementById("toast");
      const win = document.getElementById("win");
      const winTitle = document.getElementById("winTitle");
      const winText = document.getElementById("winText");
      const welcome = document.getElementById("welcome");
      const welcomeText = document.getElementById("welcomeText");
      const welcomeVersion = document.getElementById("welcomeVersion");
      const modeView = document.getElementById("modeView");
      const levelSelectView = document.getElementById("levelSelectView");
      const levelGrid = document.getElementById("levelGrid");
      const adventureModeButton = document.getElementById("adventureMode");
      const selectModeButton = document.getElementById("selectMode");
      const backToModesButton = document.getElementById("backToModes");
      const startGameButton = document.getElementById("startGame");
      const bestKeyPrefix = "maze-runner-best-v3-level-";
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

      let rng = makeRng(seed);
      const randInt = (min, max) => Math.floor(rng() * (max - min + 1)) + min;
      const shuffle = (arr) => {
        for (let i = arr.length - 1; i > 0; i -= 1) {
          const j = Math.floor(rng() * (i + 1));
          [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
      };

      const levels = Array.from({ length: 60 }, (_, index) => {
        const level = index + 1;
        const tierIndex = index % 10;
        const modeIndex = Math.floor(index / 10) % 3;
        const cols = 15 + tierIndex;
        const rows = 10 + tierIndex;
        const hasMonsters = level > 30;
        return {
          level,
          cols,
          rows,
          extraRatio: Math.max(0.015, 0.095 - tierIndex * 0.008),
          mode: modeIndex === 2 ? "fog" : (modeIndex === 1 ? "night" : "day"),
          hasMonsters,
          monsterCount: hasMonsters ? Math.max(1, Math.floor((cols * rows) / 110)) : 0
        };
      });
      const player = { x: 0, y: 0, px: 0, py: 0, targetX: 0, targetY: 0 };
      let selectedLevel = 1;
      let currentLevel = 1;
      let currentConfig = levels[0];
      let playMode = "select";
      let maze = null;
      let exit = { x: 0, y: 0, d: 0 };
      let discovered = [];
      let monsters = [];
      const torchRadius = 2;
      const sparkleRng = makeRng(`${seed}-sparkle`);
      const sparkle = Array.from({ length: 36 }, () => ({
        x: sparkleRng(),
        y: sparkleRng(),
        r: 0.5 + sparkleRng() * 1.8,
        phase: sparkleRng() * Math.PI * 2
      }));

      let cell = 20;
      let ox = 0;
      let oy = 0;
      let startedAt = performance.now();
      let gameActive = false;
      let won = false;
      let completed = false;
      let steps = 0;
      let lastToastAt = 0;
      let lastFrame = performance.now();
      let heldDir = null;
      let heldMoveTimer = null;
      const holdMoveMs = 105;
      let monsterMoveTimer = null;
      const monsterMoveMs = 560;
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

      welcomeVersion.textContent = `v${appVersion}`;

      function generateMaze(width, height, extraRatio) {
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

        const extraPassages = Math.floor(width * height * extraRatio);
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

      function bestKey(level) {
        return `${bestKeyPrefix}${level}`;
      }

      function renderLevelGrid() {
        levelGrid.innerHTML = "";
        for (const config of levels) {
          const button = document.createElement("button");
          button.className = `level-card ${config.mode}${config.hasMonsters ? " monster" : ""}`;
          button.type = "button";
          button.dataset.level = String(config.level);
          const dangerText = config.hasMonsters ? ` · 怪物 ${config.monsterCount}` : "";
          button.innerHTML = `<strong>第 ${config.level} 关</strong><span>${config.cols} × ${config.rows}</span><em>${modeName(config.mode)}${dangerText}</em>`;
          button.addEventListener("click", () => selectLevel(config.level));
          levelGrid.appendChild(button);
        }
      }

      function selectLevel(level) {
        selectedLevel = Math.max(1, Math.min(levels.length, level));
        buildLevel(selectedLevel);
        updateLevelCards();
      }

      function updateLevelCards() {
        document.querySelectorAll(".level-card").forEach((button) => {
          button.classList.toggle("active", Number(button.dataset.level) === selectedLevel);
        });
      }

      function modeName(mode) {
        if (mode === "night") return "黑夜";
        if (mode === "fog") return "迷雾";
        return "白天";
      }

      function isNightLevel() {
        return currentConfig.mode === "night";
      }

      function isFogLevel() {
        return currentConfig.mode === "fog";
      }

      function isTorchLit(x, y) {
        const dx = x - player.x;
        const dy = y - player.y;
        return Math.hypot(dx, dy) <= torchRadius + 0.45;
      }

      function isCellVisible(x, y) {
        if (!isNightLevel() && !isFogLevel()) return true;
        if (isFogLevel()) return isTorchLit(x, y);
        return Boolean(discovered[maze.index(x, y)]);
      }

      function getOpenNeighbors(x, y) {
        const current = maze.cells[maze.index(x, y)];
        return DIRS
          .filter((dir) => (current.walls & dir.wall) === 0)
          .map((dir) => ({ x: x + dir.dx, y: y + dir.dy }));
      }

      function createMonsters(count) {
        const spawned = [];
        const blocked = new Set([`0,0`, `${exit.x},${exit.y}`]);
        const minDistance = Math.max(5, Math.floor((maze.width + maze.height) / 5));

        for (let i = 0; i < count; i += 1) {
          let cellPos = null;
          for (let attempt = 0; attempt < 240; attempt += 1) {
            const x = randInt(0, maze.width - 1);
            const y = randInt(0, maze.height - 1);
            const key = `${x},${y}`;
            const distance = Math.abs(x - player.x) + Math.abs(y - player.y);
            if (blocked.has(key) || distance < minDistance) continue;
            cellPos = { x, y };
            blocked.add(key);
            break;
          }
          if (!cellPos) break;
          spawned.push({
            x: cellPos.x,
            y: cellPos.y,
            px: cellPos.x,
            py: cellPos.y,
            targetX: cellPos.x,
            targetY: cellPos.y,
            phase: rng() * Math.PI * 2
          });
        }

        return spawned;
      }

      function stopMonsters() {
        if (monsterMoveTimer) {
          clearInterval(monsterMoveTimer);
          monsterMoveTimer = null;
        }
      }

      function startMonsters() {
        stopMonsters();
        if (!monsters.length) return;
        monsterMoveTimer = setInterval(moveMonsters, monsterMoveMs);
      }

      function moveMonsters() {
        if (!gameActive || won) return;
        for (const monster of monsters) {
          const options = getOpenNeighbors(monster.x, monster.y);
          if (!options.length) continue;
          const next = options[randInt(0, options.length - 1)];
          monster.x = next.x;
          monster.y = next.y;
          monster.targetX = next.x;
          monster.targetY = next.y;
        }
        checkMonsterCollision();
      }

      function checkMonsterCollision() {
        if (!gameActive || won) return false;
        const hit = monsters.some((monster) => monster.x === player.x && monster.y === player.y);
        if (hit) {
          fail("monster");
          return true;
        }
        return false;
      }

      function updateDiscovered() {
        if (!maze) return;
        if (!isNightLevel() && !isFogLevel()) {
          discovered = Array.from({ length: maze.width * maze.height }, () => true);
          return;
        }
        if (isFogLevel()) return;

        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            if (isTorchLit(x, y)) {
              discovered[maze.index(x, y)] = true;
            }
          }
        }
      }

      function buildLevel(level) {
        currentLevel = level;
        currentConfig = levels[level - 1];
        rng = makeRng(`${seed}-level-${level}`);
        maze = generateMaze(currentConfig.cols, currentConfig.rows, currentConfig.extraRatio);
        exit = findFarthestCell(maze, 0, 0);
        discovered = Array.from({ length: maze.width * maze.height }, () => false);
        Object.assign(player, { x: 0, y: 0, px: 0, py: 0, targetX: 0, targetY: 0 });
        monsters = createMonsters(currentConfig.monsterCount);
        updateDiscovered();
        steps = 0;
        completed = false;
        gameActive = false;
        won = true;
        stopHeldMove();
        stopMonsters();
        win.classList.remove("open");
        levelEl.textContent = String(currentLevel);
        timeEl.textContent = formatTime(timeLimitSeconds);
        stepsEl.textContent = "0";
        bestEl.textContent = formatBest(localStorage.getItem(bestKey(currentLevel)));
        const currentModeName = modeName(currentConfig.mode);
        const monsterText = currentConfig.hasMonsters ? ` · 怪物 ${currentConfig.monsterCount}` : "";
        metaEl.textContent = `第 ${currentLevel} 关 · ${currentModeName}${monsterText} · ${currentConfig.cols} × ${currentConfig.rows} · v${appVersion} · 种子 ${seed.slice(-6)}`;
        welcomeText.textContent = `第 ${currentLevel} 关 · ${currentModeName}${monsterText} · ${currentConfig.cols} × ${currentConfig.rows}`;
        resize();
      }

      function startSelectedLevel() {
        buildLevel(selectedLevel);
        startedAt = performance.now();
        gameActive = true;
        won = false;
        completed = false;
        welcome.classList.remove("open");
        startMonsters();
        checkMonsterCollision();
      }

      function stopCurrentGame() {
        gameActive = false;
        won = true;
        completed = false;
        stopHeldMove();
        stopMonsters();
        win.classList.remove("open");
      }

      function showModeMenu() {
        stopCurrentGame();
        modeView.classList.add("open");
        levelSelectView.classList.remove("open");
        welcomeText.textContent = "选择一种挑战方式。";
        welcome.classList.add("open");
      }

      function showLevelSelect() {
        playMode = "select";
        stopCurrentGame();
        modeView.classList.remove("open");
        levelSelectView.classList.add("open");
        const selectedConfig = levels[selectedLevel - 1];
        const selectedModeName = modeName(selectedConfig.mode);
        const monsterText = selectedConfig.hasMonsters ? ` · 怪物 ${selectedConfig.monsterCount}` : "";
        welcomeText.textContent = `第 ${selectedLevel} 关 · ${selectedModeName}${monsterText} · ${selectedConfig.cols} × ${selectedConfig.rows}`;
        welcome.classList.add("open");
        updateLevelCards();
      }

      function startAdventureMode() {
        playMode = "adventure";
        selectLevel(1);
        startSelectedLevel();
      }

      function resize() {
        if (!maze) return;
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
        if (!maze) return false;
        const dir = DIRS.find((item) => item.dx === dx && item.dy === dy);
        if (!dir) return false;
        const nx = player.x + dx;
        const ny = player.y + dy;
        if (nx < 0 || nx >= maze.width || ny < 0 || ny >= maze.height) return false;
        const current = maze.cells[maze.index(player.x, player.y)];
        return (current.walls & dir.wall) === 0;
      }

      function move(dx, dy) {
        if (!gameActive || won) return;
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
        updateDiscovered();
        steps += 1;
        stepsEl.textContent = String(steps);
        if (checkMonsterCollision()) return;
        if (player.x === exit.x && player.y === exit.y) finish();
      }

      function finish() {
        won = true;
        completed = true;
        gameActive = false;
        stopHeldMove();
        stopMonsters();
        const elapsed = Math.floor((performance.now() - startedAt) / 1000);
        const best = Number(localStorage.getItem(bestKey(currentLevel)) || "0");
        if (!best || elapsed < best) {
          localStorage.setItem(bestKey(currentLevel), String(elapsed));
          bestEl.textContent = formatBest(String(elapsed));
        }
        winTitle.textContent = `第 ${currentLevel} 关通过`;
        winText.textContent = `用时 ${formatTime(elapsed)}，共走 ${steps} 步。`;
        document.getElementById("again").textContent = currentLevel < levels.length ? "下一关" : "再玩一次";
        document.getElementById("closeWin").textContent = playMode === "adventure" ? "返回首页" : "返回选关";
        win.classList.add("open");
      }

      function fail(reason = "timeout") {
        if (won) return;
        won = true;
        completed = false;
        gameActive = false;
        stopHeldMove();
        stopMonsters();
        if (reason === "timeout") {
          timeEl.textContent = "00:00";
        }
        winTitle.textContent = `第 ${currentLevel} 关失败`;
        winText.textContent = reason === "monster"
          ? `碰到了怪物，任务失败。本局共走 ${steps} 步。`
          : `100 秒倒计时结束，未能走出迷宫。本局共走 ${steps} 步。`;
        document.getElementById("again").textContent = "重试";
        document.getElementById("closeWin").textContent = playMode === "adventure" ? "返回首页" : "返回选关";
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
        if (!gameActive || won) return;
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
        if (gameActive && !won) {
          const remaining = Math.ceil(getRemainingMs() / 1000);
          timeEl.textContent = formatTime(remaining);
          if (remaining <= 0) {
            fail();
          }
        }

        player.px += (player.targetX - player.px) * Math.min(1, dt * 15);
        player.py += (player.targetY - player.py) * Math.min(1, dt * 15);
        for (const monster of monsters) {
          monster.px += (monster.targetX - monster.px) * Math.min(1, dt * 10);
          monster.py += (monster.targetY - monster.py) * Math.min(1, dt * 10);
        }

        const rect = wrap.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width, rect.height);
        drawBackground(rect.width, rect.height, now);
        if (maze) {
          drawMaze(now);
          drawExit(now);
          drawMonsters(now);
          drawPlayer(now);
        }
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
        ctx.fillStyle = isNightLevel() || isFogLevel() ? "rgba(255, 255, 255, 0.012)" : "rgba(255, 255, 255, 0.035)";
        ctx.fillRect(0, 0, maze.width * cell, maze.height * cell);

        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            if (!isCellVisible(x, y)) continue;
            const shade = isNightLevel() || isFogLevel()
              ? ((x + y) % 2 === 0 ? "rgba(255,242,198,0.04)" : "rgba(255,242,198,0.025)")
              : ((x + y) % 2 === 0 ? "rgba(255,255,255,0.032)" : "rgba(255,255,255,0.018)");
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
        pathGlow.addColorStop(0, isNightLevel() || isFogLevel() ? "rgba(247,198,107,0.28)" : "rgba(123,224,178,0.20)");
        pathGlow.addColorStop(1, isNightLevel() || isFogLevel() ? "rgba(247,198,107,0)" : "rgba(123,224,178,0)");
        ctx.fillStyle = pathGlow;
        ctx.fillRect(0, 0, maze.width * cell, maze.height * cell);

        ctx.lineWidth = Math.max(2, Math.floor(cell * 0.12));
        ctx.lineCap = "round";
        ctx.strokeStyle = isNightLevel() || isFogLevel() ? "#f0dbab" : "#dfd6c4";
        ctx.shadowColor = isNightLevel() || isFogLevel() ? "rgba(247, 198, 107, 0.3)" : "rgba(255, 245, 215, 0.24)";
        ctx.shadowBlur = isNightLevel() || isFogLevel() ? 12 : 8;

        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            if (!isCellVisible(x, y)) continue;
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

        if (isNightLevel() || isFogLevel()) {
          drawObscuringLayer();
        }

        ctx.restore();
      }

      function drawObscuringLayer() {
        ctx.save();
        ctx.globalCompositeOperation = "source-over";
        for (let y = 0; y < maze.height; y += 1) {
          for (let x = 0; x < maze.width; x += 1) {
            if (isCellVisible(x, y)) continue;
            ctx.fillStyle = isFogLevel() ? "rgba(170, 190, 194, 0.82)" : "#030506";
            ctx.fillRect(x * cell, y * cell, cell, cell);
          }
        }
        if (isFogLevel()) {
          const cx = (player.px + 0.5) * cell;
          const cy = (player.py + 0.5) * cell;
          const radius = (torchRadius + 0.95) * cell;
          const fogEdge = ctx.createRadialGradient(cx, cy, radius * 0.58, cx, cy, radius);
          fogEdge.addColorStop(0, "rgba(170,190,194,0)");
          fogEdge.addColorStop(1, "rgba(170,190,194,0.62)");
          ctx.fillStyle = fogEdge;
          ctx.fillRect(0, 0, maze.width * cell, maze.height * cell);
        }
        ctx.restore();
      }

      function drawExit(now) {
        if (!isCellVisible(exit.x, exit.y)) return;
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

      function drawMonsters(now) {
        if (!monsters.length) return;
        for (const monster of monsters) {
          if (!isCellVisible(monster.x, monster.y)) continue;
          const cx = ox + (monster.px + 0.5) * cell;
          const cy = oy + (monster.py + 0.5) * cell;
          const wobble = Math.sin(now / 160 + monster.phase) * Math.min(2, cell * 0.06);
          ctx.save();
          ctx.translate(cx, cy + wobble);
          ctx.shadowColor = "rgba(255, 140, 122, 0.7)";
          ctx.shadowBlur = 14;
          ctx.fillStyle = "#ff8c7a";
          ctx.beginPath();
          ctx.arc(0, -cell * 0.03, cell * 0.22, 0, Math.PI * 2);
          ctx.fill();
          ctx.fillStyle = "#3a1010";
          ctx.beginPath();
          ctx.arc(-cell * 0.07, -cell * 0.08, Math.max(1.2, cell * 0.035), 0, Math.PI * 2);
          ctx.arc(cell * 0.07, -cell * 0.08, Math.max(1.2, cell * 0.035), 0, Math.PI * 2);
          ctx.fill();
          ctx.strokeStyle = "#3a1010";
          ctx.lineWidth = Math.max(1.4, cell * 0.055);
          ctx.lineCap = "round";
          ctx.beginPath();
          ctx.moveTo(-cell * 0.12, cell * 0.1);
          ctx.lineTo(-cell * 0.24, cell * 0.25);
          ctx.moveTo(cell * 0.12, cell * 0.1);
          ctx.lineTo(cell * 0.24, cell * 0.25);
          ctx.stroke();
          ctx.restore();
        }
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

        if (isNightLevel() || isFogLevel()) {
          ctx.save();
          ctx.shadowColor = "rgba(247,198,107,0.85)";
          ctx.shadowBlur = 18;
          ctx.strokeStyle = "#3a2a13";
          ctx.lineWidth = Math.max(1.2, cell * 0.06);
          ctx.beginPath();
          ctx.moveTo(cell * 0.14, cell * 0.08);
          ctx.lineTo(cell * 0.32, -cell * 0.08);
          ctx.stroke();
          ctx.fillStyle = "#f7c66b";
          ctx.beginPath();
          ctx.ellipse(cell * 0.36, -cell * 0.14, cell * 0.1, cell * 0.16, -0.2, 0, Math.PI * 2);
          ctx.fill();
          ctx.fillStyle = "#fff0b4";
          ctx.beginPath();
          ctx.ellipse(cell * 0.36, -cell * 0.15, cell * 0.045, cell * 0.08, -0.2, 0, Math.PI * 2);
          ctx.fill();
          ctx.restore();
        }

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
        showModeMenu();
      });
      document.getElementById("again").addEventListener("click", () => {
        if (completed && currentLevel < levels.length) {
          selectLevel(currentLevel + 1);
        }
        startSelectedLevel();
      });
      document.getElementById("closeWin").addEventListener("click", () => {
        if (playMode === "select") {
          showLevelSelect();
        } else {
          showModeMenu();
        }
      });
      adventureModeButton.addEventListener("click", startAdventureMode);
      selectModeButton.addEventListener("click", showLevelSelect);
      backToModesButton.addEventListener("click", showModeMenu);
      startGameButton.addEventListener("click", startSelectedLevel);

      renderLevelGrid();
      selectLevel(1);
      showModeMenu();
      resize();
      requestAnimationFrame(draw);
    })();
  </script>
</body>
</html>
