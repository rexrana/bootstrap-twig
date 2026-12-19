
# Bootstrap Twig

A WordPress theme framework for developers, built with [Timber 2](https://timber.github.io/docs/v2/) (Twig templates) and [Bootstrap 5](https://getbootstrap.com/). It provides the page templates, an atomic design component library and a Sass build for Bootstrap. Start a site from it, choose your Bootstrap variables (or a [Bootswatch](https://bootswatch.com/) theme), and build on it directly.

Originally based on the [Timber Starter Theme](https://github.com/timber/starter-theme).

## Requirements

- PHP 8.1 or later
- [Composer](https://getcomposer.org/), to install [Timber 2](https://timber.github.io/docs/v2/). Timber is a dependency of the theme, so you don't need the old Timber plugin. If the Timber plugin is installed, deactivate it, so that two copies of Timber don't load.
- [Node.js](https://nodejs.org/) (version in `.nvmrc`), to build the CSS and JavaScript

## Getting started

The theme is self-contained: its PHP dependencies go in its own `vendor/` folder, and its compiled assets in its own `dist/` folder. This works the same way on a traditional WordPress install and on a Composer-managed site such as [Bedrock](https://roots.io/bedrock/).

1. Copy the theme into your site's themes folder, renaming the folder if you like (for example `wp-content/themes/my-site/`, or `web/app/themes/my-site/` in Bedrock). To keep the option of pulling in later fixes from this repository, clone it rather than downloading it (see [Updating from upstream](#updating-from-upstream)).

2. Install the PHP dependencies and build the assets from inside the theme folder:

   ```bash
   composer install
   npm ci
   npm run build
   ```

3. Activate the theme in **Appearance > Themes**, or with `wp theme activate my-site`.

If Timber can't be found, the theme shows an admin notice and a placeholder page instead of a fatal error. That usually means `composer install` hasn't been run in the theme folder.

### Bedrock and other Composer-managed sites

Commit the theme to your project's repository like the rest of your site code, and treat it as a self-contained package:

- Run `composer install` inside the theme folder, not at the project root. Don't add `timber/timber` to the project's root `composer.json` as well, or two copies of Timber may load.
- The theme's `vendor/`, `node_modules/` and `dist/` folders are ignored by git, so your deploy process needs to run the build steps in the theme folder:

  ```bash
  composer install --no-dev --optimize-autoloader
  npm ci && npm run build
  ```

## Customising

### Bootstrap variables

Bootstrap is customised through Sass variables in [`src/scss/_variables.scss`](src/scss/_variables.scss). That file is imported before Bootstrap's own variables, so anything you set there carries through every component: buttons, hover states, contrast colours and so on.

```scss
$primary:                #0b7285;
$font-family-sans-serif: "Inter", system-ui, sans-serif;
$border-radius:          .5rem;
```

Bootstrap's defaults, with every variable you can set, are in `node_modules/bootstrap/scss/_variables.scss`. See also [Customize > Sass](https://getbootstrap.com/docs/5.3/customize/sass/) in the Bootstrap documentation.

### Starting from a Bootswatch theme

[Bootswatch](https://bootswatch.com/) provides ready-made Bootstrap themes. The `bootswatch` package is already installed, at the same version as Bootstrap. To use a theme, such as Flatly:

1. In `src/scss/_variables.scss`, uncomment these lines and set the theme name:

   ```scss
   $web-font-path: false;
   @import "bootswatch/dist/flatly/variables";
   ```

2. In `src/scss/styles.scss`, uncomment the matching import:

   ```scss
   @import "bootswatch/dist/flatly/bootswatch";
   ```

3. Run `npm run build`.

**Keep your own variables above the Bootswatch import.** Bootstrap and Bootswatch define their variables with `!default`, which means the first value assigned wins. A variable set above the import overrides the Bootswatch value, and one set below it has no effect.

**Fonts:** most Bootswatch themes load a font from Google Fonts. `$web-font-path: false` turns that off, which avoids a request to Google's servers on every page (a privacy issue in some jurisdictions). Host the font yourself instead, for example from the theme's `static/` folder with an `@font-face` rule in `_custom.scss`. To keep the Google Fonts request, leave the `$web-font-path` line commented out.

The theme names are the folder names in `node_modules/bootswatch/dist/`. When you upgrade Bootstrap, upgrade `bootswatch` to the same version.

### Bootstrap components

[`src/scss/_bootstrap.scss`](src/scss/_bootstrap.scss) imports only the parts of Bootstrap the theme's templates use, to keep the CSS small. To use another component, add its import there. The full list is in `node_modules/bootstrap/scss/bootstrap.scss`.

Bootstrap's JavaScript is bundled into `dist/js/main.js` (see [`src/js/main.js`](src/js/main.js)). By default all of it is included. To reduce the file size, import only the components you use.

### Your own styles and scripts

- **Styles:** put them in [`src/scss/_custom.scss`](src/scss/_custom.scss), or in partials imported from it. It's compiled after Bootstrap and Bootswatch, so it can use their variables and mixins.
- **Scripts:** import new modules from `src/js/main.js`.
- **Templates:** add or change Twig templates in `templates/` (see [What's here?](#whats-here)).

Keeping your changes in these places, rather than spread through the framework's own files, makes it easier to pull in later fixes from this repository.

### Updating from upstream

If you cloned the theme, you can merge later fixes from this repository:

```bash
git remote add upstream https://github.com/rexrana/bootstrap-twig.git   # once
git fetch upstream
git merge upstream/master
```

Conflicts are most likely in files you've changed. That's another reason to keep customisations in `_variables.scss`, `_custom.scss`, `main.js` and your own templates.

### Child themes

You can also leave the theme unchanged and customise it with a child theme. Templates in the child theme override the theme's own, including components: `templates/components/01-atoms/alert.twig` in a child theme replaces `@atoms/alert.twig` everywhere it's used. The child theme's `functions.php` runs before Timber is loaded, so put any code that uses Timber inside a hook such as `after_setup_theme` or the `timber/context` filter.

A child theme can't change the Sass variables, because they're compiled into this theme's CSS. It can override Bootstrap's CSS custom properties instead, such as `--bs-body-font-family`, `--bs-link-color` or a component's own variables like `--bs-btn-bg`.

### Optional plugins

[Advanced Custom Fields](https://www.advancedcustomfields.com/) is optional but [works well with Timber](https://timber.github.io/docs/v2/integrations/advanced-custom-fields/).

## What's here?

**PHP entry points**

- `index.php`, `single.php`, `page.php`, `archive.php`, `author.php`, `search.php`, `404.php` and `woocommerce.php` follow the WordPress template hierarchy. Each one builds the Timber context and calls `Timber::render()` with the Twig template to use.
- `header.php` and `footer.php` exist for plugins that call `get_header()` and `get_footer()` directly, such as WooCommerce and Events Calendar Pro. They capture the plugin's output and render it inside `templates/wordpress/page-plugin.twig`. If you don't use plugins like that, you can delete both files.
- `functions.php` loads the Composer autoloader, checks that Timber is available, loads the files in `inc/` and starts the theme.

**PHP code**

- `src/classes/BootstrapTwigSite.php` sets up the theme: theme supports, the primary menu, Twig namespaces for the component library, global context variables (menu, sidebars, search form) and custom Twig filters. Composer autoloads it (`RexRana\BootstrapTwig` namespace).
- `inc/enqueue.php` loads the compiled CSS and JavaScript.
- `inc/sidebars.php` registers the Blog and Footer widget areas.
- `inc/misc.php` holds helper functions and filters, such as adding Bootstrap button classes to comment reply links.
- `inc/archive-posts-pagination.php` is shared by `index.php`, `archive.php` and `author.php` to add posts and pagination to the context.
- `inc/phone.php` holds the phone number helpers behind the `clean_phone` and `format_phone` Twig filters, for example `<a href="tel:{{ phone|clean_phone }}">{{ phone|format_phone }}</a>`. They format North American numbers and pass others through unchanged.

**Twig templates**

- `templates/wordpress/` holds the page templates that the PHP entry points render (`index.twig`, `single.twig`, `page.twig` and so on). Shared pieces such as the navbar, footer and pagination are in `partial/`, and WooCommerce templates are in `woocommerce/`.
- `templates/components/` is a component library organised by [atomic design](https://atomicdesign.bradfrost.com/): `00-protons`, `01-atoms`, `02-molecules`, `03-organisms` and `04-templates`. Each folder is registered as a Twig namespace, so templates can include components with `@atoms/alert.twig`, `@molecules/card.twig` and so on.
- `templates/macros/` holds Twig macros, such as HTML attribute and responsive image helpers, available under the `@macros` namespace.

**Front-end assets**

- `src/scss/styles.scss` is the Sass entry point. In order, it imports:
  - Bootstrap's functions;
  - your variable overrides (`_variables.scss`);
  - Bootstrap (`_bootstrap.scss`);
  - optional Bootswatch styles;
  - your own styles (`_custom.scss`).
- `src/scss/blocks/` holds styles for WordPress core blocks, and `_wordpress.scss` holds WordPress alignment styles. Their imports in `styles.scss` are currently commented out.
- `src/js/main.js` is the JavaScript entry point. It imports Bootstrap's JavaScript (also available as `window.bootstrap`) and the theme's own modules, such as `form-validation.js`, which applies Bootstrap's validation styles to the comment form.
- `dist/` is the build output. It isn't committed to git.

The build uses [Dart Sass](https://sass-lang.com/dart-sass/) for the CSS and [esbuild](https://esbuild.github.io/) for the JavaScript:

| Command | What it does |
|---|---|
| `npm run build` | Compiles minified CSS and JavaScript into `dist/` |
| `npm run watch` | Rebuilds whenever a file in `src/` changes, with source maps for the JavaScript |
| `npm run build:css` / `npm run build:js` | Builds only the CSS or only the JavaScript |

**Other**

- `static/no-timber.html` is the placeholder page shown when Timber isn't installed.
- `languages/` holds the translation template (`bootstrap-twig.pot`).
- `bin/` holds development scripts, such as the smoke test described below.
- `vendor/` holds the Composer dependencies, including Timber.

## Development checks

Run these from inside the Lando project, after `lando composer install` in the theme directory.

**Static analysis (PHPStan):** checks the theme's PHP for undefined functions and classes, wrong argument types and similar mistakes. It needs no running site.

```bash
lando composer phpstan
```

**Smoke test:** requests the home page, a post, a page, a category archive, an author archive, search results and a 404 on the local site. It fails if any page returns an unexpected status code or contains PHP or Twig errors. The theme must be active, and turning on `WP_DEBUG` and `WP_DEBUG_DISPLAY` lets it catch warnings and deprecations as well as fatal errors.

```bash
lando wp theme activate bootstrap-twig
themes/bootstrap-twig/bin/smoke-test.sh            # optionally add extra paths: /shop/ /contact/
```

## Resources

* [Timber documentation](https://timber.github.io/docs/v2/)
* [Twig documentation](https://twig.symfony.com/doc/3.x/)
* [Bootstrap documentation](https://getbootstrap.com/docs/5.3/getting-started/introduction/)
* [Bootswatch](https://bootswatch.com/)
