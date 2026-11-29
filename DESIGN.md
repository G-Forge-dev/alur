---
name: Alur
description: A working register for a mini-kanban task manager.
colors:
    paper: '#F4EFE4'
    paper-soft: '#EBE4D6'
    card: '#FBF8F0'
    ink: '#1C1B17'
    ink-soft: '#575247'
    rule: '#D4CABA'
    rule-strong: '#A79C88'
    brand: '#B23A2B'
    brand-dark: '#D45543'
    brand-soft: '#EBD9D1'
    sidebar: '#1A1915'
    sidebar-foreground: '#EDE6D8'
    destructive: '#8E241B'
    sage: '#4E5F4A'
    night-paper: '#14130F'
    night-card: '#1B1A15'
typography:
    display:
        fontFamily: 'Instrument Sans, ui-sans-serif, system-ui, sans-serif'
        fontSize: '3.5rem'
        fontWeight: 600
        lineHeight: 0.94
        letterSpacing: '-0.035em'
    headline:
        fontFamily: 'Instrument Sans, ui-sans-serif, system-ui, sans-serif'
        fontSize: '3.25rem'
        fontWeight: 600
        lineHeight: 0.95
        letterSpacing: '-0.035em'
    title:
        fontFamily: 'Instrument Sans, ui-sans-serif, system-ui, sans-serif'
        fontSize: '1.625rem'
        fontWeight: 600
        lineHeight: 1.05
        letterSpacing: '-0.03em'
    body:
        fontFamily: 'Instrument Sans, ui-sans-serif, system-ui, sans-serif'
        fontSize: '0.875rem'
        fontWeight: 400
        lineHeight: 1.5
        letterSpacing: '0em'
    label:
        fontFamily: 'ui-monospace, SFMono-Regular, SF Mono, Menlo, Consolas, monospace'
        fontSize: '0.625rem'
        fontWeight: 500
        lineHeight: 1
        letterSpacing: '0.16em'
rounded:
    sm: '4px'
    md: '6px'
    lg: '8px'
    xl: '12px'
spacing:
    xs: '4px'
    sm: '8px'
    md: '12px'
    lg: '16px'
    xl: '24px'
    '2xl': '32px'
    '3xl': '48px'
components:
    button-primary:
        backgroundColor: '{colors.ink}'
        textColor: '{colors.paper}'
        rounded: '{rounded.md}'
        height: '36px'
        padding: '0 16px'
    button-primary-hover:
        backgroundColor: '{colors.brand}'
        textColor: '{colors.paper}'
        rounded: '{rounded.md}'
    button-outline:
        backgroundColor: 'transparent'
        textColor: '{colors.ink}'
        rounded: '{rounded.md}'
        height: '36px'
        padding: '0 16px'
    input:
        backgroundColor: '{colors.card}'
        textColor: '{colors.ink}'
        rounded: '{rounded.md}'
        height: '36px'
        padding: '0 12px'
    role-tag:
        backgroundColor: 'transparent'
        textColor: '{colors.ink-soft}'
        rounded: '{rounded.sm}'
        padding: '4px 8px'
    board-lane:
        backgroundColor: '{colors.paper-soft}'
        textColor: '{colors.ink}'
        rounded: '{rounded.xl}'
        padding: '0'
    register-row:
        backgroundColor: 'transparent'
        textColor: '{colors.ink}'
        rounded: '0'
        padding: '20px 0'
---

# Design System: Alur

## Overview

**Creative North Star: "The Working Register"**

Alur should read like a well-kept working document: warm paper, dense but legible entries, thin rules that carry structure, and one vermilion signal that marks the live edge. The board is the product, so the system spends its expression on hierarchy, typographic scale, and the register rule rather than on ornamental surfaces.

The interface is flat by construction. Ink navigation is the only large dark field; the working area stays paper. Cards are slips inside a lane, not nested dashboards. Metadata is set in a small monospace voice for counts, dates, and labels, while Instrument Sans carries the names and actions. The result should feel precise, calm, and unmistakably authored, not like a starter kit with a new accent color.

**Key Characteristics:**

- Warm bone paper with near-black ink.
- One vermilion signal used for active state, focus, the register rule, and overdue information.
- Hairline rules, tabular figures, and index-like alignment.
- Flat surfaces with borders; no atmospheric shadows.
- A 240px ink rail and a document-like masthead.

## Colors

The palette is a print palette: warm paper, ink, a stone rule, and a vermilion registration mark.

### Primary

- **Vermilion Registration** (`#B23A2B`, dark `#D45543`): The live signal. Used for the register rule, active navigation, focus rings, links, hover on primary actions, and the overdue state. It never becomes a background wash.

### Neutral

- **Bone Paper** (`#F4EFE4`): The page ground.
- **Soft Paper** (`#EBE4D6`): Lane grounds, muted surfaces, and the quiet empty state.
- **Sheet** (`#FBF8F0`): Cards, inputs, and dialogs that sit above the paper.
- **Ink** (`#1C1B17`): Headings, body copy, primary buttons, and the navigation rail.
- **Soft Ink** (`#575247`): Secondary copy, metadata, and labels.
- **Rule** (`#D4CABA`): Default 1px borders and dividers.
- **Strong Rule** (`#A79C88`): Hover borders and de-emphasized icon strokes.
- **Sidebar Ink** (`#1A1915`) with **Sidebar Paper** (`#EDE6D8`): The persistent navigation rail.

### Tertiary

- **Deep Oxblood** (`#8E241B`): Destructive actions and error text only.
- **Field Sage** (`#4E5F4A`): A rare success note; it never labels a board or column state.

### Named Rules

**The Red Ruling Rule.** Vermilion is a signal, not a surface: active navigation, focus, the register rule, and overdue states. A screen with vermilion fields or decorative red blocks has left the system.

**The Paper Ground Rule.** The working field stays paper. Dark ink is reserved for the rail and for type, never for whole content panels except dialogs and the auth split.

## Typography

**Display Font:** Instrument Sans (with ui-sans-serif, system-ui, sans-serif)
**Body Font:** Instrument Sans (with ui-sans-serif, system-ui, sans-serif)
**Label/Mono Font:** The platform monospace stack (SFMono-Regular, Menlo, Consolas)

**Character:** Instrument Sans gives the interface a contemporary, unsentimental voice; tight display tracking makes it feel typeset rather than assembled. The mono voice is deliberately small and secondary, like marginalia and measured figures.

### Hierarchy

- **Display** (600, 56px/0.94, -0.035em): The board index masthead; the auth statement uses the same voice at 44px. One per view.
- **Headline** (600, 52px/0.95, -0.035em): The board name on the kanban surface; wraps at 18ch on narrow screens.
- **Title** (600, 26px/1.05, -0.03em): Page and section titles in settings and dialogs.
- **Body** (400, 14px/1.5): Descriptions, comments, and form copy. Measures stay under 75ch; long prose uses 65–70ch.
- **Label** (500, 10px/1, 0.16em, uppercase): Counts, dates, role tags, breadcrumbs, and register headers. Never for paragraphs.

### Named Rules

**The Two Voice Rule.** Instrument Sans carries names, actions, and prose; monospace carries figures, dates, and index labels. A monospace heading is a costume and is not part of this system.

**The Tight Display Rule.** Display and headline tracking stop at -0.035em. Body copy never inherits display tracking.

## Layout

The app uses a 240px ink rail on desktop with a 56px paper utility bar above the working surface. The rail collapses to icons; the utility bar exposes the mobile navigation trigger and a breadcrumb. Working content is capped at 1240px on the index and settings surfaces — the kanban surface uses the full available width because horizontal lane space is the job.

The index is a two-column register: a 320px masthead on the left and a fluid data register on the right, separated by generous whitespace. Rows are full-width and border-separated; counts sit in tabular figures aligned right. On tablets the register stacks with a 32px gap; on phones it becomes a single column with a compact metadata line.

The board is a masthead plus a horizontally scrolling lane field. Lanes are 288px wide and stretch to the available height; the add-lane action sits at the start of the rail, not in a floating button. Page gutters are 20px at 360px, 40px at 768px, and 56px at 1280px. The spacing rhythm is 4, 8, 12, 16, 24, 32, 48.

**The Working Measure Rule.** Prose stays below 75ch and headings stay below 18ch on mobile; if a line runs wider than that, it is a layout bug, not density.

## Elevation & Depth

This system is flat. Depth comes from the paper/sheet relationship, 1px rules, and the dark navigation rail; it never comes from soft shadows or glows. Dialogs separate from the board through a black/60 overlay and a 1px border, not a shadow. Cards and lanes have one border and no shadow.

**The One Layer Rule.** A surface has either a border or a shadow, never both. Overlays may darken the field; they do not add ambient halos.

## Shapes

Controls use a 6px radius; sheets, dialogs, lanes, and cards use 12px; small tags use 4px. Buttons, inputs, and selects share the same compact 6px corner so the form language stays consistent. Pills are reserved for nothing in this system; even role and overdue tags are small rectangles with a crisp edge. Borders are always 1px, including the rule that closes a lane header.

**The Crisp Edge Rule.** If an element needs a status color, it gets a border or a small square marker, not a rounded capsule.

## Components

### Buttons

- **Shape:** 6px radius, 36px height (default), 13px Instrument Sans medium.
- **Primary:** Ink fill, paper text; hover changes the fill to vermilion while keeping paper text. Used for the one primary action per surface.
- **Hover / Focus:** A 3px vermilion focus ring at 20% opacity, visible only for keyboard focus. No transform or shadow.
- **Secondary / Outline:** Transparent fill, 1px rule border, ink text; hover uses the soft paper accent.
- **Ghost:** No border; used for icon-only menus and low-weight in-card actions. Hover uses the soft paper accent.

### Chips and Tags

- **Style:** 4px radius, 1px rule border, 10px mono uppercase at 0.1em tracking.
- **Role:** A 1.5px square marker denotes owner (filled vermilion) versus member (outlined). The label always repeats the meaning in text.
- **Overdue:** Deep oxblood fill, paper text, alert triangle; never color-only.

### Cards / Containers

- **Corner Style:** 12px on cards, lanes, and dialogs.
- **Background:** Sheet on paper; lane ground is soft paper at 55%.
- **Shadow Strategy:** None. See Elevation & Depth.
- **Border:** 1px rule; hover border strong rule. Cards inside lanes are slips, not nested panels.
- **Internal Padding:** 12px card padding; 14px lane header; 20px dialog body.

### Inputs / Fields

- **Style:** 36px height, 1px rule border, sheet fill, 6px radius, 13px body text.
- **Focus:** Vermilion border with a 3px 20% ring. The caret is vermilion.
- **Error / Disabled:** Deep oxblood border and a 12px medium message; disabled controls drop to 40% opacity.

### Navigation

- **Style:** 240px ink rail, paper wordmark, 9px mono “Papan kerja” descriptor, a custom three-lane flow mark in a vermilion tile.
- **Default / Hover / Active:** Muted sidebar paper for idle labels; full paper text and a vermilion icon for the active item. No active pill, no side stripe.
- **Mobile treatment:** the rail becomes a left sheet; the utility bar keeps a 32px trigger and the breadcrumb.

### Register Rule

The signature. A 1px vermilion line anchors every masthead and draws from left to right on first paint. On the board it separates the masthead from the lanes; on the index it joins the masthead to the data register; in auth it separates the form title from the fields. It is structural, never decorative.

### Board Lane

A 288px sheet with a 12px radius, 1px rule, soft paper ground, a compact two-line header, a full-width rule, a card list, and a footer add action. The column stretches to the available height; cards scroll inside it. Overdue cards use a full bordered tag, not a side stripe.

## Do's and Don'ts

### Do:

- **Do** use the warm paper ground and one vermilion signal in every new surface.
- **Do** align counts and dates to tabular figures and right-aligned data columns.
- **Do** keep sections separated by 1px rules and whitespace rather than nested cards.
- **Do** use the register rule to connect a masthead to its data; one per surface.
- **Do** use Instrument Sans for names and mono only for measurement, time, or index labels.
- **Do** keep the primary action in ink and let vermilion appear on hover, focus, and state.

### Don't:

- **Don't** add soft shadows, glows, gradients, or glass to working surfaces.
- **Don't** use vermilion as a large background field or as decoration.
- **Don't** turn role or state labels into pills; keep the 4px tag.
- **Don't** use monospace for headings or long prose.
- **Don't** add a second accent colour to distinguish boards or columns; structure and labels do that work.
- **Don't** replace the 12px lane and sheet radius with fully square panels or large pills.
