# Agent guidance

Follow [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidance.

## Front-end build artifacts, uploads, image transforms

There are files in `public/` that would not be committed in a typical Craft project, but they are not ignored and given dedicated commits in this project.

- After running `npm run build`, commit new or changed files in `public/build/` separately from other work, in their own commit with a message like “Rebuild”.
- Files in `public/uploads/` are committed on purpose, downscaled to at most 2560px. The image transforms Craft generates there (`_<width>x<height>_…` folders) are committed too, so hosted demos show images on the first visit. `.gitignore` ignores transforms, so after adding an image or changing a transform, render the pages that use it and add the new transform files with `git add -f`.

## Screenshots of the front-end

Images on the front-end are lazy-loaded with `lazysizes` (`.lazyload` elements with `data-srcset`), so a full-page screenshot of an unscrolled page shows blank gaps and broken-image alt text below the fold. `lazysizes` does trigger in headless browsers — but only when the page actually scrolls like a user would.

Before any screenshot (viewport or full-page), scroll through the page in steps, then return to the top and let images finish loading:

```bash
for i in $(seq 1 8); do agent-browser eval "window.scrollBy(0, 900)" > /dev/null; sleep 0.5; done
agent-browser eval "document.querySelectorAll('img.lazyload').length"   # expect 0
agent-browser eval "window.scrollTo(0, 0)" > /dev/null
sleep 2
agent-browser screenshot page.png --full
```

## Scroll-triggered content

Many blocks fade their content in when they scroll into view. `src/js/pages/index.js` adds `is-inview` to each `[data-scroll-section]` element on `scroll`, and each block's CSS reveals its content from that class. If you force styles or scroll elements into view with `scrollIntoView()`, a screenshot can show content that visitors never see.

When you check a page for yourself, not only for a screenshot someone asked for, trigger reveals the way a visitor does. Scroll with the mouse wheel until the block is in the viewport, wait for the transition, then read the revealed element's computed style before you take a viewport screenshot:

```bash
for i in $(seq 1 40); do
  top=$(agent-browser eval 'Math.round(document.querySelector(".featured-entry-block").getBoundingClientRect().top)' | tr -d '"')
  [ "$top" -lt 150 ] && break
  agent-browser mouse wheel 300 > /dev/null; sleep 0.25
done
sleep 2
agent-browser eval 'getComputedStyle(document.querySelector(".featured-entry-block .title-container")).opacity'   # expect 1
agent-browser screenshot block.png
```

Don't add classes or inline styles to make content visible. If content only shows up that way, it's a bug to fix.

## Control panel

The seeded admin's password isn't public, so create your own with `php artisan craft:users:create --admin`.

## Admin changes on the hosted demos

Hosted demos let visitors change settings, fields, and the rest of the project config in the control panel, which production Craft sites usually don't allow. Keep `allowAdminChanges` on.

Their project files are read-only, so the demos set `WRITE_PROJECT_CONFIG_YAML=false` (see `.env.bref`), which `app/Providers/AppServiceProvider.php` passes to `writeYamlAutomatically`. Changes are saved to the database only. Locally, Europa writes YAML as usual.
