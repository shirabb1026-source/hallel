#!/usr/bin/env bash
# Rebuild style-ltr.css (English pages) from style.css.
# Needs node + rtlcss: npm install rtlcss@4.3.0 inside $RTLCSS_DIR (default ~/rtltool).
set -euo pipefail
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
RTLCSS_DIR="${RTLCSS_DIR:-$HOME/rtltool}"
TMP="$(mktemp)"
"$RTLCSS_DIR/node_modules/.bin/rtlcss" "$THEME_DIR/style.css" "$TMP" >/dev/null
python3 "$THEME_DIR/tools/ltr-postprocess.py" "$TMP" "$THEME_DIR/tools/ltr-extra.css" "$THEME_DIR/style-ltr.css"
rm -f "$TMP" 2>/dev/null || true
