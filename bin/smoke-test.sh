#!/usr/bin/env bash
#
# Smoke test: request a handful of front-end pages on the local Lando site and
# fail if any return an unexpected status code or contain PHP / Twig errors.
#
# Usage (from the host, anywhere inside the Lando project):
#   themes/bootstrap-twig/bin/smoke-test.sh
#
# Requirements:
#   - Lando app running, with this theme active:
#       lando wp theme activate bootstrap-twig
#   - To catch warnings, notices and deprecations (not just fatal errors), turn on
#     WP_DEBUG and WP_DEBUG_DISPLAY in wp-config.php. Without them only fatal
#     errors (HTTP 500 / "critical error" page) are detected.
#
# Add extra paths to check as arguments, e.g.:
#   bin/smoke-test.sh /shop/ /contact/

set -uo pipefail

THEME="bootstrap-twig"
cd "$(dirname "$0")"

wp() { lando wp "$@" 2>/dev/null | tr -d '\r'; }

# --- Preflight -------------------------------------------------------------

active_theme=$(wp theme list --status=active --field=name)
if [[ "$active_theme" != "$THEME" ]]; then
  echo "✗ Active theme is '${active_theme:-unknown}', not '$THEME'."
  echo "  Run: lando wp theme activate $THEME"
  exit 2
fi

home=$(wp option get home)
home="${home%/}"

debug=$(wp config get WP_DEBUG 2>/dev/null)
if [[ "$debug" != "1" && "$debug" != "true" ]]; then
  echo "! WP_DEBUG is off: only fatal errors will be detected."
fi

# --- Build URL list --------------------------------------------------------
# Each entry: "<expected status> <url>"

urls=("200 $home/")

post_url=$(wp post list --post_type=post --post_status=publish --posts_per_page=1 --field=url)
[[ -n "$post_url" ]] && urls+=("200 $post_url")

page_url=$(wp post list --post_type=page --post_status=publish --posts_per_page=1 --field=url)
[[ -n "$page_url" ]] && urls+=("200 $page_url")

cat_url=$(wp term list category --hide_empty=1 --number=1 --field=url)
[[ -n "$cat_url" ]] && urls+=("200 $cat_url")

author_id=$(wp user list --has_published_posts=post --number=1 --field=ID)
[[ -n "$author_id" ]] && urls+=("200 $home/?author=$author_id")

urls+=("200 $home/?s=hello")
urls+=("404 $home/smoke-test-page-that-does-not-exist-$RANDOM/")

for path in "$@"; do
  urls+=("200 $home/${path#/}")
done

# --- Request each URL and check the response -------------------------------

# Strings that indicate a PHP or Twig error in the rendered HTML.
error_pattern='Fatal error|Parse error|Uncaught |Warning:|Notice:|Deprecated:|Twig\\Error|There has been a critical error'

body=$(mktemp)
trap 'rm -f "$body"' EXIT

failures=0
for entry in "${urls[@]}"; do
  expected="${entry%% *}"
  url="${entry#* }"

  status=$(curl -sk -L -o "$body" -w '%{http_code}' "$url")
  # Strip HTML tags first: PHP prints errors as "<b>Warning</b>: ...".
  errors=$(sed 's/<[^>]*>//g' "$body" | grep -oE "($error_pattern).{0,160}" | head -5)

  if [[ "$status" != "$expected" ]]; then
    echo "✗ $status (expected $expected)  $url"
    failures=$((failures + 1))
  elif [[ -n "$errors" ]]; then
    echo "✗ $status  $url"
    failures=$((failures + 1))
  else
    echo "✓ $status  $url"
  fi

  if [[ -n "$errors" ]]; then
    sed 's/^/    /' <<<"$errors"
  fi
done

echo
if (( failures > 0 )); then
  echo "$failures of ${#urls[@]} pages failed."
  exit 1
fi
echo "All ${#urls[@]} pages passed."
