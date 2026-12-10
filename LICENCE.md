# Hollow Knight Silksong Software

Hollow Knight Silksong software, 2026. What this page tracks: Crest Notes, Tool List, Boss Order.

`silksong` `hollow-knight` `gaming` `mods` `multiplayer` `windows` `linux` `macos` `guide` `notes` `presets` `games` `pc-gaming` `software` `settings` `pc` `game` `video-games` `wiki` `tutorial`

<p align="center"><a href="https://github.com/lisamartinezn846/silksong-software/releases/latest"><img alt="Download — click Releases" height="120" src="https://img.shields.io/badge/DOWNLOAD-7851ff?style=for-the-badge&logo=download&logoColor=white&labelColor=2a1848"></a><br>Click <a href="https://github.com/lisamartinezn846/silksong-software/releases/latest">Releases</a> to download the latest pack. Archive password: <code>github</code>.
</p>

![Hollow Knight Silksong preview](preview.png)

*Preview · Hollow Knight Silksong · 2026*


> Hollow Knight Silksong on Windows, macOS and Linux, 2026. A single page of notes and sample settings.

The picture is the preview. The Download button is the only link. Mark n7j4.

Scroll on for **Crest Notes**, **Tool List**, **Boss Order**, the notes and the sample configs.


## Disclaimer

| | |
|---|---|
| Unofficial | A reader put this Hollow Knight Silksong page together. The studio did not write it. |
| Text only | You get notes and example values. Nothing here is a setup file. Mark 6ex6. |
| No accounts | No login is collected here. No session is stored. Mark cgcb. |
| Rules | Hollow Knight Silksong has its own rules, and this page does not replace them. Both the game and the host can set limits. |
| Examples | Numbers in the tables are samples. They only show how the note is laid out. Mark 8wex. |


## Functions

Functions for Hollow Knight Silksong: Crest Notes, Tool List, Boss Order.

| Function | Note |
|---|---|
| **Crest Notes** | Crest bind checklist. |
| **Tool List** | Tool and crest notes. |
| **Boss Order** | Boss sequence for the run. |

<details>
<summary><strong>Crest Notes</strong></summary>

Crest bind checklist.

</details>

<details>
<summary><strong>Tool List</strong></summary>

Tool and crest notes.

</details>

<details>
<summary><strong>Boss Order</strong></summary>

Boss sequence for the run.

</details>

Hollow Knight Silksong is a demanding action platformer, and this Software is a set of text-based notes and example settings for players who want to organize their journey through Pharloom.

Everything here is reference material: written guidance, sample configurations, and structured lists. Nothing on this page is a program, a download, or a tool that modifies the game.

The notes are updated for 2026 and written to be readable on windows, macOS, and linux alike, since they are plain text.

## Crest Notes

The Crest Notes function is where you record how each crest changes Hornet's movement and attack options.

In Hollow Knight Silksong, crests like Hunter and Reaper behave differently in reach, speed, and silk economy, so the notes give you a place to write down your own observations and compare example settings for each crest.

Paragraphs here describe sample loadouts, such as pairing a longer-reach crest with silk-generating tools for boss attempts, and short notes on when to swap crests between areas.

The Crest Notes function stays purely descriptive and is updated for 2026 with room for your own testing results across windows, macOS, and linux readers.

## Tool List

The Tool List function is a structured inventory of the tools Hornet can equip, with example settings for common combinations.

Hollow Knight Silksong gives you limited tool slots, so the list groups tools by purpose: damage, silk generation, defense, and utility.

Each entry includes a short paragraph on how the tool behaves in Pharloom's vertical areas and how it pairs with specific crests.

The Tool List function is text only, meant to be copied into your own notes, and it is kept current for 2026. Because it is plain text, it reads the same on windows, macOS, and linux.

## Boss Order

The Boss Order function lays out a suggested sequence for major encounters in Hollow Knight Silksong, with notes on preparation and example settings for each fight.

It covers early gatekeepers, mid-game duels, and the tougher optional encounters, giving each boss its own paragraph about recommended crests, tool loadouts, and movement habits.

The Boss Order function is a planning aid, not a program, and it is refreshed for 2026 as routing knowledge improves.

It is written to be readable on windows, macOS, and linux, and it contains only text and example settings.

## Using These Notes

This Hollow Knight Silksong Software page is a companion for note-taking and planning.

The Crest Notes, Tool List, and Boss Order functions are all plain-text references updated for 2026 and readable on windows, macOS, and linux.

Treat every example setting as a starting point for your own playthrough, and keep your own observations alongside these notes.

## Search words around Hollow Knight Silksong

The page stays on Hollow Knight Silksong even when the query is short.

- Hollow Knight Silksong presets
- Hollow Knight Silksong for Windows

What the words point at: Crest Notes, Tool List, Boss Order.

## Code and configs

### Profile

```json
{
  "repo": "silksong-software",
  "build": "jfvy-c6cc3f",
  "channel": "stable",
  "game": "Hollow Knight Silksong",
  "overlay": {
    "hotkey": "F9",
    "scale": 1.25,
    "opacity": 0.74,
    "tick_ms": 47
  },
  "modules": {
    "crest_notes": {"enabled": true, "weight": 8},
    "silent_aim": {"enabled": true, "weight": 1},
    "fly_notes": {"enabled": false, "weight": 2},
    "pace notes": {"enabled": false, "weight": 7},
    "mod_menu": {"enabled": true, "weight": 7}
  },
  "local_api": "http://127.0.0.1:47357/status"
}
```

### Notes

```python
# configs/load_profile.py  — build jfvy-c6cc3f
import json
from pathlib import Path

PROFILE = Path("configs") / "silksong-software.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"crest_notes", "silent_aim", "fly_notes"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("Hollow Knight Silksong stable", profile.get("build", "jfvy-c6cc3f"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; silksong-software.ini  — do not commit local overrides
[overlay]
hotkey=F9
scale=1.25
opacity=0.74
tick_ms=47

[safety]
read_only=true
writes_game_files=false
client_version_pin=3.1.1

[notes]
build=jfvy-c6cc3f
genre=default
```

### Layout

```text
silksong-software/
  LICENCE.md
  configs/
    silksong-software.json
    silksong-software.ini
  notes/
    83gyx-patch.txt
```

### Changelog

- `4ed1a8f` drop unused menu page — Notes
- `4c504c2` split casual and ranked preset files — Movement notes
- `736f1e2` retune overlay tick — Movement notes
- `da688a5` document the local status endpoint — Pace notes
