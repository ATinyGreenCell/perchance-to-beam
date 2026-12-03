---
title: About the archive
slug: about-the-archive
kicker: Preservation
order: 8
tags: [archive, method]
blurb: What we are saving, how it is being saved, and why nearly two thirds of what the Wayback Machine holds for these domains had to be thrown away.
---

The BEAM web is mostly gone. Not corrupted, not paywalled — the hosting lapsed,
the domains dropped, and several hundred personal sites went offline. The
Wayback Machine has a great deal of it, but the Wayback Machine is a haystack:
you cannot browse it as a corpus, you cannot search inside it, and a large part
of what it holds for these domains is not BEAM content at all.

This project is a deliberate mirror of the parts that matter.

## What was found

A catalogue pass over the surviving BEAM domains turned up:

- **333 distinct hosts** under `solarbotics.net` alone, almost all of them
  personal sites hosted free for community members
- **188,415** archived URLs under that domain
- plus `beam-wiki.org`, `beam-online.com`, Terry Newton's circuit collection at
  `solorb.com`, and others

After filtering (below), **76,977 URLs** were kept as the mirror target:
roughly 31,000 HTML pages, 40,000 images — which in this field means schematics
— and **2,155 PDFs**, which is where the Los Alamos papers and the datasheet
library live.

## What was thrown away, and why

When `bftgu.solarbotics.net` was first catalogued it appeared to have 27,000
pages. BEAM From The Ground Up was a tutorial series; it did not have 27,000
pages.

Looking at the filenames explained it: `bab10657.html`, `babezeki42463.html`,
`babidi20427.html`. After the domain lapsed it was filled with machine-generated
link-farm spam, and the Wayback Machine dutifully archived all of it. Checking
the capture dates confirmed the diagnosis — the real tutorial pages have
captures from 2002 and 2003, while every spam page has exactly one capture, from
2021.

The filter is therefore twofold: a filename pattern (lowercase letters followed
by four to eight digits) *combined with* the absence of any capture before 2010.
Both conditions have to hold, which makes it safe — a real page from the heyday
cannot be caught by it. **109,039 URLs were rejected this way**, against 69,890
kept. Nearly two thirds of what the Wayback Machine holds for these domains is
squatter spam.

A second filter removes Apache directory-sort links (`?C=M;O=A`), wiki edit and
history URLs, and session-ID variants — all of which multiply a single page into
dozens of identical ones.

## How the mirror works

Captures are fetched with the Wayback `id_` modifier, which returns the original
archived bytes with no toolbar injection and no rewritten links. Provenance —
original URL, capture timestamp, content digest, SHA-256 of what we received —
lives in a database alongside the files, so the mirror can always be checked
against the source.

Three details worth recording:

**Era preference.** For each URL the crawler takes every distinct version
captured between 1996 and 2010 and keeps the largest, which is a good proxy for
the most complete capture. Only if a URL was never captured in that window does
it fall back to a later one.

**Content de-duplication.** Many `*.solarbotics.net` subdomains served identical
pages, so the same content appears under dozens of hostnames. The crawler
de-duplicates globally by the archive's own content digest, which collapses that
automatically while keeping every URL resolvable to the right file.

**Capital letters.** Solarbotics' server ran Windows, which ignores case in an
address, so `/BIOBugs/` and `/biobugs/` were one folder there, and its pages
link to files under whichever spelling their author typed. The Wayback Machine
captured each file under one spelling. Where a link into a Solarbotics site
misses, the viewer tries it again ignoring case, as the server did. Elsewhere
case mattered (on the BEAM wiki, `/wiki/skins/` held the stylesheets and
`/wiki/Skins/` was a page), so it doesn't.

## Being a good guest

The Internet Archive is a non-profit running on donations, and this is a large
request to make of it. Measurement showed it permits about **two concurrent
connections per IP** — one succeeds reliably, two gives the best throughput,
three is refused outright. The crawler is therefore fixed at two workers, which
holds the whole mirror to about a third of a file a second and makes it a
job of days rather than hours.

That constraint shapes the design: the crawl is fully resumable, it fetches
**text and PDFs before images** so that an interrupted mirror is still a
readable archive, and the canonical reference sites are fetched before the long
tail of personal pages. It parks itself entirely if the archive starts refusing
connections.

If you are running this yourself, `tools/mirror.sh start` picks up wherever it
left off, and `tools/mirror.sh status` tells you how far along it is. Please do
not raise the concurrency.

## What the site serves, and the download

The mirror itself, every file exactly as it was captured, stays on the
computer that made it. What the site serves are copies, and they differ from
the captures in one way: **email addresses are shortened to the name before
the @**. Pages of the era signed off with their author's address, and the
mailing lists' archives print every poster's at the head of each post. A site
full of them would be a harvesting ground for spammers, and most of those
people never expected their address to outlive their ISP. The lists' own
addresses, such as beam@yahoogroups.com, are left as they were. Each changed
page says so in a note at its end, as the Open Content License that much of
solarbotics.net was published under asks. The Wayback Machine's original is
a link away from every page.

GitHub Pages, which hosts this site, takes about a gigabyte, and the whole
mirror is several times that. So the site carries its own copies of what
matters most: Wilf Rigter's sites and the mailing lists whole, the video of
[his lecture at the 2001 Western Canadian Robot Games](../../archive/view.html?u=http%3A%2F%2Fdownloads.solarbotics.net%2FVideos%2Fwcrg2001_lecture_WilfRigter.mov), the reference
sites, and the pages of everyone else's. Their pictures, PDFs and videos come
from the Wayback Machine when you follow a link.

Nothing plays that lecture's files any more: one is QuickTime's Sorenson
Video with QCELP sound, the other Windows Media 8. So beside them the site
keeps a modern copy, re-encoded in 2026 as H.264 video with AAC sound so that
it plays in a browser, and says so wherever it plays it. The picture survives
only at one frame a second, as Solarbotics published it, so rather than jump
once a second the copy dissolves each frame into the next. That shows nothing
the frames themselves don't. The originals are a click away, exactly as
captured. The copy is the one thing in the archive that the Wayback Machine
didn't capture.

The whole archive is also a
[download](https://github.com/ATinyGreenCell/perchance-to-beam/releases/latest)
that runs on your own computer, with every file in it, readable offline.
Unzip the first part and run `serve.py` in it, as its README says.

## What this does not claim

The mirror is a copy of what the Wayback Machine holds, which is a sample, not a
census. Pages that were never crawled are gone for good. Pages behind forms
and most forum software are largely absent, and of the mailing lists only what
the Wayback Machine captured of their web archives survives.

Everything archived here was published openly on the public web by its authors,
and is preserved for study and for the people who made it. If something here is
yours and you would rather it were not, that is a reasonable thing to ask.
