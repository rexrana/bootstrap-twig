/**
 * Theme JavaScript entry point, bundled by esbuild to dist/js/main.js.
 */

// Bootstrap's JavaScript (dropdowns, collapse, modals, etc., with Popper).
// Exposed as `window.bootstrap` so inline scripts and plugins can use it, as
// with Bootstrap's own bundle. To reduce size, import only the components you use,
// e.g. `import { Collapse, Dropdown } from 'bootstrap';`
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

import './form-validation';
