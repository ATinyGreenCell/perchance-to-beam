# Perchance To BEAM

> *To sleep, perchance to dream.* — Hamlet, III.i

**Nervous networks, solar engines, and creatures made of almost nothing.**

Live at **https://atinygreencell.github.io/perchance-to-beam/**

Three things live in this repository:

| | |
|---|---|
| **[The Archive](archive/)** | A mirror and full-text search index of the BEAM robotics web — hundreds of personal sites that went offline when the hosting lapsed. |
| **[The Compendium](content/)** | Written explanations of how the circuits actually work, with figures measured from the simulator rather than repeated from folklore. |
| **[The Studio](studio/)** | A freeform soldering bench, a transient circuit solver, and a physics world the resulting creature roams. |

It is a static site. GitHub Pages serves it straight from the repository root,
and everything — including the simulator and the archive search — runs in the
browser with no backend.

---

## The Studio

Solder parts together on a virtual bench, press **Life**, and watch the circuit
run a creature around a world.

The simulator is not a canned animation. It is a **modified nodal analysis
transient solver** with Newton–Raphson for the nonlinear devices, backward-Euler
companion models for the reactive ones, adaptive time stepping, pn-junction
limiting and Gmin stepping. Device models include Ebers–Moll bipolars with
charge storage, level-1 MOSFETs, a single-diode photovoltaic model, behavioural
voltage detectors, CMOS inverters with a real transfer curve and input clamp
diodes, flashing LEDs, and brushed DC motors coupled to a rigid-body world with
stick–slip friction and a light field.

Everything is cross-checked against analytic results. The Nv neuron measures
0.1526 s against a predicted 0.69·RC = 0.1525 s; a motor's no-load speed matches
V/Ke; a solar cell reproduces its rated Voc and Isc.

**Feeding it real parts.** The Part Lab accepts a manufacturer `.MODEL` card —
the kind that ships with LTspice — or raw datasheet text, from which it extracts
hFE, V<sub>CE(sat)</sub>, R<sub>DS(on)</sub>, V<sub>F</sub>, output drive and
detection voltage, and inverts the device equations to recover model parameters.
Parts carry min/typ/max spreads, and the corner check re-runs your bench at the
weak and strong ends so you find out whether the design survives the components
that actually arrive.

**Build sheet.** Any bench can be turned into a bill of materials with modern
through-hole and SMD part numbers, a solder order that starts at the ground bus,
tuning notes, and a netlist.

## The Archive

The catalogue found **333 hosts** under `solarbotics.net` alone and 188,415
archived URLs. Of those, **109,039 were rejected as squatter spam** — after the
domains lapsed they were filled with machine-generated link farms, which the
Wayback Machine faithfully archived. The filter keys on filename shape *combined
with* the absence of any capture before 2010, so a real page from the heyday
cannot be caught by it.

What is left is the mirror target: 76,977 URLs across the BEAM web, and
90,209 since a second search on 1 December 2026, following the links inside
the pages already mirrored, turned up 110 more sites and the BEAM mailing-list
archives.

### Running the mirror

```sh
tools/mirror.sh start      # resumable; safe to stop and restart
tools/mirror.sh status
tools/mirror.sh stop
tools/mirror.sh install    # run it as a service that also starts at boot (uninstall undoes it)
```

Measurement showed the Internet Archive permits about **two concurrent
connections per IP**: one succeeds reliably, two gives the best throughput, three
is refused outright. The crawler is fixed at two workers and parks itself
entirely if connections start failing. Sustained, that comes to about a third of
a file a second — roughly 30,000 a day — so it is a multi-day job. **Please do
not raise the concurrency**, and pause the mirror (or run it with `--workers 1`)
while anything else is querying archive.org, such as `wb_enumerate.py`.

Where a systemd user manager is available, `start` runs the crawler as a user
unit (`beam-mirror`), so it keeps going after the terminal that launched it
closes. On its own it doesn't survive a reboot: run `start` again and it
resumes. `install` makes it a service that does. At boot it waits for the
network, then carries on with the arguments `start` was last given. A crash
is retried five minutes later, and `stop` keeps it stopped, across reboots
too, until the next `start`. To start at boot before anyone logs in, it needs
lingering (`loginctl enable-linger`).

Because an interrupted mirror should still be a readable archive, it fetches
text and PDFs before images, and the canonical reference sites before the long
tail of personal pages. The exception is Wilf Rigter's own sites and the BEAM
mailing lists: they come first and whole, schematics included, because his
articles are drawn as much as written. So does the video of his lecture at
the 2001 Western Canadian Robot Games.

### Rebuilding the index

```sh
python3 tools/extract.py          # mirrored HTML -> text, titles, links (--rebuild after changing it)
python3 tools/build_copies.py     # -> the copies the site serves, email addresses shortened
python3 tools/build_access.py     # -> modern copies of recordings no browser plays (needs ffmpeg)
python3 tools/build_archive.py    # -> host index + BM25 search index
python3 tools/build_site.py       # content/*.md -> the compendium
```

### What the site serves

The raw mirror (`archive/raw`) is never published. It holds every file exactly
as captured, email addresses and all, and comes to several GB when complete.
The site serves copies that `tools/build_copies.py` makes from it, with each
address shortened to the name before the @ (`wilf@…`). The lists' own
addresses, such as `beam@yahoogroups.com`, stay as they are. A page that
changed says so in a comment at its end, as the Open Content License that much
of solarbotics.net was published under asks. A copy that needs no change is a
hard link to the mirror's file, so it costs no disk.

GitHub Pages serves a site of at most 1 GB, so the copies are split in two:

- `archive/pub/` is committed, and is what the public site carries: Wilf
  Rigter's sites and the mailing lists whole, the video of his 2001 lecture,
  the reference sites except their other videos, and the pages of everyone
  else's sites. It is capped at 800 MB, and the finished mirror should need
  about 750 MB of it.
- `archive/local/` is gitignored, and holds everything else: mostly the
  pictures, PDFs and videos from personal sites, about 3 GB in the end.

Each host's listing marks the files in `archive/pub`. On the public site, a
link to any other file goes to the Wayback Machine. A full copy of the site
(one with `archive/local/full.json`) serves every file itself.

A few recordings are in formats no browser plays any more: Wilf Rigter's 2001
lecture is QuickTime's Sorenson Video with QCELP sound, or Windows Media 8.
`tools/build_access.py` makes a modern copy of each, H.264 and AAC by ffmpeg,
in `archive/access/`. The lecture's picture survives only at one frame a
second, so its copy dissolves each frame into the next rather than jumping;
motion interpolation, tried too, warped faces and hands. The builder records
what each copy is, how it was made and which originals it stands for in
`data/archive/access.json`. The originals stay as captured. Wherever a page or
listing links to one of them, the viewer plays the copy, says it is one, and
links the originals. A copy is made once, and again only if its recipe
changes, because each new encoding would add its whole size to the
repository's history.

Solarbotics' server ran Windows, which ignores case in addresses, so its
pages link to files under spellings the Wayback Machine didn't capture
(`/BIOBugs/` for `/biobugs/`). When a link into a `*.solarbotics.net` site
misses, the viewer tries it again ignoring case. Elsewhere case mattered, so
it doesn't.

### Reading the whole archive on your own computer

```sh
python3 tools/serve.py       # http://localhost:8000/, answering this computer only
```

This serves the site with both halves of the copies. It never serves the raw
mirror, the crawl database or the logs. A file it doesn't have, it fetches
from the Wayback Machine. It answers range requests, so a video can be
played from any point.

### The download

```sh
python3 tools/package.py             # build/package/perchance-to-beam-part*.zip
python3 tools/package.py --publish   # ...published as a GitHub release
```

This packs the site and every copy into zips of under 1.9 GB each. GitHub takes
release files of up to 2 GiB each, with no limit on their number. Whoever
downloads them unzips part 1 and runs `serve.py` inside it. That unpacks the
other parts and opens the archive in a browser. Once the mirror has finished,
the six-hourly refresh publishes the release on its own, once.

### Keeping the published site current

```sh
tools/refresh.sh run         # rebuild, check, commit the generated files, push
tools/refresh.sh install     # ...every six hours, from a systemd user timer
tools/refresh.sh status      # the timer, and what its last runs did
tools/refresh.sh uninstall
```

A refresh runs the five builders above, re-exports the URL catalogue if a
discovery run has added URLs, and checks the result with
`tools/check_index.mjs`. The check makes sure every file parses, the index
hasn't shrunk, and the search page's own code finds things in it. It also
makes sure no email address is left whole in the index, every file the
listings mark is in `archive/pub`, every modern copy they name is in
`archive/access`, and the site stays under 950 MB. Then the
refresh commits the generated files, the new copies among them, to `main` and
pushes, and the site fills in as the mirror does. Once the mirror has
finished, a refresh also starts packing the download in a unit of its own,
`beam-release`.

It publishes nothing else. It stands aside, and logs why in `data/refresh.log`,
whenever `main` isn't checked out, another tracked file has uncommitted
changes, or `main` has commits of yours that aren't on GitHub yet. It won't
push a commit whose email isn't a GitHub no-reply address. A failed run shows
a desktop notification.

Each page keeps its number in the index from one build to the next, and the
index stores document frequencies rather than idf weights, so a refresh adds
to the index files instead of rewriting them. The repository's history grows
by roughly what the mirror added, not by a fresh copy of the index each time.

## Layout

```
index.html              generated homepage
compendium/             generated articles          <- content/*.md
studio/                 the simulator (hand written)
  js/sim/               MNA engine, devices, SPICE/datasheet model import
  js/mech/              rigid-body world, light field, stick-slip friction
archive/                browser, search, viewer
  raw/                  the mirror, exactly as captured (gitignored, never published)
  pub/                  the copies GitHub Pages serves, addresses shortened
  local/                the rest of the copies (gitignored; serve.py, the download)
  access/               modern copies of recordings no browser plays (build_access.py)
content/                compendium sources, Markdown + front matter
data/                   archive.db, search index, host index
tools/                  crawler, extractor, builders, tests
site_templates/         Jinja2 templates
```

## Tests

```sh
node tools/test/test_sim.mjs        # 28 - solver vs analytic results
node tools/test/test_models.mjs     # 28 - SPICE import, datasheet inversion, corners
node tools/test/test_creature.mjs   #  7 - circuit <-> world integration
node tools/test/test_netlist.mjs    # 16 - solder joints -> netlist
node tools/test/test_presets.mjs    # 57 - every classic circuit runs and behaves
node tools/test/test_ui.mjs         # 24 - headless studio, real canvas pixels
node tools/test/test_archive.mjs    # 52 - search, viewer links, copies, case, the player
python3 tools/test/test_copies.py   # 41 - address shortening, what goes where
python3 tools/test/test_access.py   # 11 - modern copies: made once, described, dropped
tools/test/run_all.sh               # all of the above
```

The UI and archive suites need `jsdom` and `canvas`; set `BEAM_TEST_MODULES` to
a `node_modules` directory containing them, or they skip cleanly. The
modern-copy suite needs ffmpeg, and skips without it.

## Publishing

GitHub Pages serves the site from the `main` branch, root folder, so pushing to
`main` republishes it. `.nojekyll` is present, so files are served as-is, and
every internal link is relative, so a fork works at a user page or a project
page without configuration. To publish a fork, push it and turn on **Pages**
for `main` / root in the repository settings.

## Room to expand

- **Parts** are data. Add an object to `studio/js/parts.js` and it is solderable.
- **Devices** need `stamp()`, and optionally `commit()` and `syncLimits()`.
  See `studio/js/sim/devices.js`.
- **Presets** are documents built from `place` and `solder` calls in
  `studio/js/presets.js`.
- **Articles** are Markdown with front matter in `content/`.
- **Seeds** for the crawler live in `data/seeds.txt`.

## On the material

Everything archived here was published openly on the public web by its authors
and is preserved for study and for the people who made it. Where this project
states what a circuit does, it is because the solver was asked; where it states
history, it says so, and the archived pages are the authority.

Long live BEAM.
