# Maze Runner 🏃‍♂️

A maze adventure game with 60 levels, featuring day, night, fog, and monster modes.

## Play Online

Visit the game at your hosted URL, or open `index.php` with a PHP-enabled web server.

## Game Modes

- **Adventure Mode**: Start from Level 1 and progress through all 60 levels sequentially
- **Level Select Mode**: Choose any level freely

## Levels (60 Total)

| Levels | Mode | Size Range | Description |
|--------|------|-----------|-------------|
| 1-10 | Day | 15×10 → 24×19 | Standard maze, increasing difficulty |
| 11-20 | Night | 15×10 → 24×19 | Torch illuminates surroundings, explored areas stay visible |
| 21-30 | Fog | 15×10 → 24×19 | Torch only shows current range, areas re-hide when left |
| 31-40 | Day + Monsters | 15×10 → 24×19 | Monsters patrol corridors, touching one means failure |
| 41-50 | Night + Monsters | 15×10 → 24×19 | Night mode with monsters |
| 51-60 | Fog + Monsters | 15×10 → 24×19 | Fog mode with monsters |

## Game Mechanics

- **100-second countdown**: Timeout = mission failed
- **Monsters**: Move along corridors; quantity scales with maze size (~1 at 15×10, ~4 at 24×19)
- **Best scores**: Each level independently tracks your best time and steps
- **Controls**: Arrow keys (keyboard) or on-screen direction buttons (mobile)

## Windows Desktop Version

See the [`desktop/`](desktop/) directory for building the Windows installer.

Download the latest Windows installer from the [Releases](https://github.com/jwong-art/maze-runner/releases) page.

The installer includes `uninstall.exe` for complete removal.

## Version Management

This project uses Git with semantic versioning tags.

```bash
# View all versions
git tag -l

# Rollback to a specific version
git checkout v0.7.0

# Restore main branch to a specific version
git restore --source v0.7.0 -- .
git commit -m "Rollback to v0.7.0"
```

## Tech Stack

- **Backend**: PHP (single file, generates random maze seed)
- **Frontend**: HTML5 Canvas + vanilla JavaScript
- **Desktop**: Electron + electron-builder (Windows packaging)
- **Maze Generation**: DFS backtracking with ~8% extra wall removal
- **Exit Placement**: BFS finds the cell farthest from start

## License

MIT
