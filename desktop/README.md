# Desktop Packaging

This directory contains the Electron-based Windows desktop version of Maze Runner.

## Prerequisites

- Node.js 18+
- npm

## Build

```bash
cd desktop
npm install
npm run build
```

The Windows installer will be generated in `dist/`.

## How It Works

1. `scripts/prepare-renderer.mjs` extracts the game HTML from `../index.php`, replaces the PHP seed with a JS-generated one, and saves it as `renderer.html`
2. Electron's `main.js` loads `renderer.html` in a BrowserWindow
3. `electron-builder` packages everything into an NSIS installer

## Project Structure

```
desktop/
├── main.js              # Electron main process
├── package.json         # Build config & dependencies
├── scripts/
│   └── prepare-renderer.mjs  # Pre-build script
├── build/
│   └── installer.nsh    # NSIS custom installer script (creates uninstall.exe)
└── dist/                # Build output (gitignored)
```
