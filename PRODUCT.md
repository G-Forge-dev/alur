# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Primary: recruiters and reviewers evaluating a junior/mid full-stack Laravel portfolio. They arrive through a README, a live URL, or a GitHub repo, scan quickly, and need to understand the product and the engineering craft without reading documentation first.

Secondary: small teams who use the board for weekly work. They return on desktop during planning and on mobile for quick checks, so dense information and repetitive actions must stay comfortable.

## Product Purpose

Alur is a mini-kanban task manager: boards contain ordered columns, columns contain cards, and cards carry deadlines and comment threads. It exists to demonstrate a complete Laravel + Inertia + Vue product with real authorization, persistence, and drag-and-drop without feeling like a tutorial exercise. Success means a reviewer opens the demo, immediately sees a working board, and understands the owner/member model and the interaction quality.

## Positioning

Authorization and ownership live on the board pivot, not in a global role: the same person can own one board and be a regular member of another. The interface must make that per-board relationship legible while keeping the kanban interaction familiar.

## Operating Context

The demo is seeded with two accounts and two boards so a reviewer can compare owner and member views. Local development uses SQLite; production uses Neon PostgreSQL and a Docker service on Render. The app is a non-SSR Inertia SPA behind authentication. All product UI is in Indonesian. Interaction happens on desktop and mobile web; drag and drop must always have a keyboard-friendly path.

## Capabilities and Constraints

- Boards, ordered columns, cards (title, description, deadline, position), and comments.
- Owner-only rename/delete board and member management; all members can manage columns, cards, comments, and card movement.
- New boards start with three Indonesian default columns.
- Card movement uses one endpoint for drag and drop and the keyboard select alternative.
- Overdue deadlines are marked in red.
- Existing stack: Laravel 13, Fortify, Inertia 3, Vue 3.5, TypeScript, shadcn-vue, Tailwind 4, vuedraggable.
- Only `vuedraggable` may be added as a new dependency; do not add UI, icon, font, or animation packages.
- Preserve the PRD's features and the existing Indonesian terminology.
- Visual + UX polish is allowed; do not restructure the core feature set or remove working behavior.

## Brand Commitments

- Product name: **Alur**.
- The interface speaks Bahasa Indonesia.
- Redesign must prioritize readability and professionalism.
- Avoid a noisy/heavy surface and avoid a generic starter-kit or template feel.
- The product is a working app, not a marketing landing page.

## Evidence on Hand

- Working implementation, routes, seeded demo boards, and current screenshots under `docs/screenshots/`.
- Demo accounts: `owner@alur.test` and `member@alur.test` (password `password`).
- The PRD describes the target behavior and acceptance criteria.

## Product Principles

1. The board is the product: the first screen after login should prove that real work is happening.
2. Role differences must be visible without turning the UI into an admin console.
3. Every dense screen earns calm through hierarchy, spacing, and restrained color, not through decoration.
4. Craft is demonstrable: consistent components, custom identity details, and polished states matter as much as features.
5. Familiar kanban behavior wins over novelty; expression lives in the visual system and small moments.

## Accessibility & Inclusion

- Keyboard alternative for moving cards must remain visible in the card dialog.
- Responsive at 360px, 768px, and 1280px.
- Interactive controls need clear focus states and labels; color must not be the only carrier of meaning.
