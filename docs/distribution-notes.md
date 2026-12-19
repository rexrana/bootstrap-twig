# Notes: distributing the theme as a zip for non-technical users

Status: **for later consideration.** For now the theme is a framework for developers, who clone it, run `composer install` and `npm run build`, and customise it through Sass (see the README). These notes collect what we'd need to also offer a ready-to-install zip that non-technical users can use directly or with a child theme.

## Goal

A user downloads a zip, uploads it in **Appearance > Themes > Add New**, and it works, with no Composer, Node.js or command line. They can then either:

- use it directly, choosing from a few preset looks, or
- customise it with a child theme, adding CSS and overriding templates.

## Building the zip

The pieces are mostly in place already:

- `.distignore` lists what to leave out: sources, tooling, tests, docs.
- The build is `composer install --no-dev --optimize-autoloader`, then `npm ci && npm run build`, then `wp dist-archive .`.
- `functions.php` loads the theme's own `vendor/` when no parent Composer project manages it.

To do:

- [ ] A GitHub Actions workflow that runs on a version tag, builds the zip and attaches it to a GitHub Release. The same workflow can run PHPStan and the build on every push, which would have caught the Dependabot update that broke Laravel Mix.
- [ ] A single source for the version number. Today it's in `style.css`, `package.json`, and the `BSTWIG_THEME_VERSION` and `BOOTSTRAP_VERSION` constants. The constants could read from `wp_get_theme()` instead, and CI could check that the tag matches `style.css`.
- [ ] Decide whether the zip includes `src/scss`. That's only needed if child themes should be able to recompile Bootstrap with their own variables. It's small.

## Choosing a look without a build step

Non-technical users can't run Sass, so any choice of style has to be precompiled. Options:

1. **Preset stylesheets chosen in the Customizer.** Compile 3–5 variants (the default plus Bootswatch themes such as Flatly, Lux, and Darkly or Cyborg) to `dist/css/variants/<name>.css`. A Customizer setting chooses which one `inc/enqueue.php` loads.
   - Pros: full Sass theming, so every component changes together; a live preview in the Customizer; only one stylesheet per page.
   - Cons:
     - build time and zip size grow with each variant (about 150–250 KB of CSS each);
     - every component template needs checking in every variant;
     - Bootswatch's Google Fonts need self-hosting (`$web-font-path: false`, plus the font files in the zip).
   - The Sass structure already supports this. Each variant would be a small entry file that sets its variables and Bootswatch import, then imports the same `_bootstrap.scss` and `_custom.scss`. `sass` can compile a whole folder in one command.
2. **CSS custom properties only.** Ship one stylesheet, and let users adjust colours and fonts with Bootstrap's `--bs-*` variables in a child theme, or through Customizer controls that print them inline. It's lighter, but limited: global variables like `--bs-primary` don't reach components such as `.btn-primary`, which carry their own compiled values.
3. **`theme.json` and style variations.** Worth investigating. Style variations (`styles/*.json`) are mainly a block-theme feature. Check what a classic Timber theme can use, and whether `theme.json` can at least keep the block editor's palette and fonts in sync with the Bootstrap variables.

The likely recommendation is option 1 for the preset choice, with option 2 for small adjustments in a child theme.

## Child themes

Already supported:
- Templates in a child theme override the theme's own, including the `@atoms`, `@molecules` and other component namespaces (`BootstrapTwigSite::register_twig_namespaces()`).
- The child theme's stylesheet can depend on the `bootstrap-twig-style` handle.

To do:
- [ ] Ship a sample child theme as its own small zip (`bootstrap-twig-child`). It would include `style.css`, a `functions.php` that enqueues it after the parent's CSS, and commented examples of CSS variable overrides and a template override.
- [ ] Once child themes exist in the wild, treat these as a public interface and change them only in major versions:
  - the theme folder name (`bootstrap-twig`), which child themes reference in their `Template:` header;
  - template paths and names;
  - Timber context keys;
  - Twig namespaces;
  - style and script handles.

## Updates

Zip installs from GitHub don't get WordPress's automatic update notices. Options:
- an update checker library, such as [YahnisElsts/plugin-update-checker](https://github.com/YahnisElsts/plugin-update-checker), which supports themes and GitHub Releases;
- listing the theme in the WordPress.org directory (see below).

## WordPress.org theme directory (if we ever want it)

The directory has requirements that would need work:

- **Bundled Timber and Twig can conflict** with a plugin that ships a different version, because whichever loads first wins. The usual fix is prefixing their namespaces with [Strauss](https://github.com/BrianHenryIE/strauss) or PHP-Scoper.
- **Output escaping.** Turn on Twig autoescaping (Timber 2 has it off by default) and mark HTML values with `|raw`.
- **No remote resources such as Google Fonts.** Fonts would need to be bundled.
- **Full translation support:** `load_theme_textdomain()`, no hard-coded English strings, and a regenerated `.pot`.
- **Accessibility basics:** a skip link, landmarks, and `wp_body_open()`.
- **Up-to-date `style.css` headers:** `Tested up to`, `Requires at least`, `Theme URI` and screenshot size.

Several of these, such as escaping, `wp_body_open()`, the duplicate `<title>` and translation, are worth doing anyway. They're in the earlier review list.
