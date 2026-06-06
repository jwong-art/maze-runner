# Windows Desktop Build

This folder packages the maze game as a Windows Electron desktop app.

## Build

```bash
npm run dist:win
```

The renderer is generated from `../index.php` before packaging.

## Uninstall

The NSIS installer creates the standard Windows uninstaller and also copies it to:

```text
uninstall.exe
```

The uninstaller removes the installed files and the app data folders used by this desktop build.
