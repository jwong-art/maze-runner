# Changelog

All notable changes to this project will be documented in this file.

## [0.7.0] - 2026-06-06

### Added
- Dual game modes: Adventure Mode (sequential play from Level 1) and Level Select Mode (choose any level)
- Adventure Mode: must complete levels in order, progresses to next level on completion
- Level Select Mode: free choice of all 60 levels
- Back-to-home navigation from game screen and level select screen
- Context-aware result dialogs (Adventure: "Back to Home", Level Select: "Back to Levels")
- Windows desktop packaging with Electron and electron-builder
- NSIS installer with uninstall.exe for complete removal

## [0.6.0] - 2026-06-06

### Added
- Levels 31-60 with monsters
- Levels 31-40: Day mode + monsters
- Levels 41-50: Night mode + monsters
- Levels 51-60: Fog mode + monsters
- Monsters move along maze corridors
- Monster-player collision detection (both directions)
- Monster quantity scales with maze size (~1 at 15×10, ~4 at 24×19)
- Monster death triggers game over with "Killed by monster!" message

## [0.5.0] - 2026-06-06

### Added
- Levels 21-30: Fog mode
- Torch only illuminates a circular area around the player
- Areas outside torch range are hidden by fog
- Previously explored areas do NOT stay visible (unlike night mode)
- Exit only visible when within torch range

## [0.4.0] - 2026-06-06

### Added
- Levels 11-20: Night mode
- Player carries a torch that illuminates surrounding walls
- Explored areas remain permanently visible
- Exit only visible after being explored
- Maze size and complexity match corresponding levels 1-10

## [0.3.0] - 2026-06-06

### Added
- Welcome/level selection screen
- 10 levels with increasing difficulty
- Level 1: 15×10, Level 10: 24×19 (size increases by 1 each level)
- Extra path ratio decreases with higher levels
- Next level button on completion
- Retry button on failure
- Best scores saved per level in localStorage

## [0.1.0] - 2026-06-06

### Added
- 100-second countdown timer
- Timeout triggers mission failure
- Timer stops on win or timeout
- Continuous movement stops on failure

## [0.0.1] - 2026-06-06

### Added
- Initial maze game
- Random maze generation (DFS backtracking + ~8% extra wall removal)
- BFS-based exit placement (farthest from start)
- Player movement with arrow keys and on-screen buttons
- Step counter and elapsed time display
- Best score tracking via localStorage
- Mobile-responsive design
