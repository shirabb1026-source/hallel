#!/usr/bin/env bash
# Rebuild style-ltr.css (English pages) from style.css.
# Needs node + rtlcss: npm install rtlcss@4.3.0 inside $RTLCSS_DIR (default ~/rtltool).
set -euo pipefail
THEME_DIR="$(cd "$(dirname "$0")/.." && pwd)"
RTLCSS_DIR="${RTLCSS_DIR:-$HOME/rtltool}"
TMP="$(mktemp)"; PREP="$(mktemp)"
python3 "$THEME_DIR/tools/ltr-prep.py" "$THEME_DIR/style.css" "$PREP"
"$RTLCSS_DIR/node_modules/.bin/rtlcss" "$PREP" "$TMP" >/dev/null
python3 "$THEME_DIR/tools/ltr-postprocess.py" "$TMP" "$THEME_DIR/tools/ltr-extra.css" "$THEME_DIR/style-ltr.css"
rm -f "$TMP" "$PREP" 2>/dev/null || true
