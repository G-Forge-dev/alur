---
version: 1
slug: 'resources-js-pages-boards-show-vue'
primary_target: 'resources/js/pages/Boards/Show.vue'
related_targets: []
---

# Boards surface

**Mode:** Operate. Working product first; the world lends only type, palette, density, and one signature move.

**Scope:** authenticated app UI on the existing Laravel/Inertia stack — sidebar shell, boards index, kanban board, card/member dialogs, auth pages, settings pages. Keep every existing feature and Indonesian term.

**Audience and job:** a recruiter/reviewer opens the seeded demo and must understand the product, see owner/member context, move a card, and read a comment thread without instruction. Returning small teams need the same screens to stay comfortable and fast.

**Constraints:** web, 360/768/1280px, keyboard path for moving cards, no new dependencies, no invented product claims, no feature changes.

**Chosen direction:** Grid & Register. It was the top-ranked grounded direction in a field of seven; the user selected it over the assigned direction. The memorable moment is the index rule: a vermilion hairline that joins the page masthead to the data register and repeats as the board's column rule.

## Direction contract

THESIS: Alur is a working register, not a dashboard: every board, lane, and card is an entry in a precise technical document, and the data itself supplies the ornament. Refuse the starter-kit card grid and the hero-metric strip.

OWN-WORLD: Warm bone paper, near-black ink, one vermilion signal; Instrument Sans at 400/500/600 with tight display tracking; monospace only for figures, dates, and margin annotations; 1px rules, tabular numerals, 6px controls, 12px containers; flat surfaces separated by borders, not shadows. The ink navigation rail is the only large dark field.

STORY: The reviewer sees a real product with two boards, reads who owns what, enters a live kanban, notices an overdue card, opens it, and sees a working move control and comment thread. Each step feels like reading one well-made document.

FIRST VIEWPORT: A 236px ink rail with a custom Alur flow mark and one active "Papan" register entry. The paper field is split: a left masthead carrying "Papan kerja" at 56px, one short sentence, and a bordered "Board baru" action; the right side is a four-column register (Papan / Peran / Kartu / Anggota) with two full-width entries, counts in tabular mono, and an arrow that advances on hover. A vermilion rule anchors the masthead. On the board surface the same rule becomes the lane register above three lanes.

FORM: Grid & Register — position 1 of 7 grounded directions; seed:ddbb1056606a9fde.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.
