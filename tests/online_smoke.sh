#!/usr/bin/env bash
# Public, read-only checks against a deployed site. Signs in to nothing and
# changes nothing: every URL here is served to anonymous visitors.
#   bash tests/online_smoke.sh https://goloviana.fraezyl.com
set -u
SITE="${1:-https://goloviana.fraezyl.com}"
SITE="${SITE%/}"
PASS=0; FAIL=0
chk() { # chk <label> <expected> <actual>
  if [ "$2" = "$3" ]; then echo "  PASS  $1"; PASS=$((PASS+1));
  else echo "  FAIL  $1 (wanted $2, got $3)"; FAIL=$((FAIL+1)); fi
}
echo "=== $SITE ==="
echo "build.txt:"; curl -s -m 20 "$SITE/build.txt?nocache=$(date +%s)" | sed 's/^/    /'

code=$(curl -s -o /dev/null -w '%{http_code}' -m 20 "$SITE/rexlio-sw.js")
chk "the service worker is served" "200" "$code"

ctype=$(curl -s -o /dev/null -w '%{content_type}' -m 20 "$SITE/rexlio-sw.js" | cut -d';' -f1)
case "$ctype" in *javascript*) chk "served as javascript" "ok" "ok";;
                 *) chk "served as javascript" "ok" "$ctype";; esac

# The worker must be at the ROOT, or it cannot control the whole site.
body=$(curl -s -m 20 "$SITE/rexlio-sw.js" | head -c 200)
case "$body" in *"service worker"*|*"addEventListener"*) chk "it is the real worker, not a 404 page" "ok" "ok";;
                 *) chk "it is the real worker, not a 404 page" "ok" "unexpected body";; esac

code=$(curl -s -o /dev/null -w '%{http_code}' -m 20 "$SITE/frequent_changing/js/rexlio_notify.js")
chk "the bell script is served" "200" "$code"

# Signed out, the bell endpoint must refuse - and say so, not return an empty body.
out=$(curl -s -m 20 "$SITE/notification/bell")
code=$(curl -s -o /dev/null -w '%{http_code}' -m 20 "$SITE/notification/bell")
chk "the bell refuses an anonymous caller" "401" "$code"
case "$out" in *"not signed in"*) chk "and says why rather than returning nothing" "ok" "ok";;
                 *) chk "and says why rather than returning nothing" "ok" "${out:0:40}";; esac

# Nothing here may be reachable without signing in.
for p in notification/latest notification/vapid notification/subscribe; do
  c=$(curl -s -o /dev/null -w '%{http_code}' -m 20 "$SITE/$p")
  chk "$p is closed to anonymous callers" "401" "$c"
done

# The migration folder and docs must not be on the web.
for p in db/migrations/preflight_status.sql doc/NOTIFICATIONS_RUNBOOK.md tests/run_channels.sh; do
  c=$(curl -s -o /dev/null -w '%{http_code}' -m 20 "$SITE/$p")
  if [ "$c" = "404" ] || [ "$c" = "403" ]; then echo "  PASS  $p is not on the web ($c)"; PASS=$((PASS+1));
  else echo "  FAIL  $p IS REACHABLE ($c)"; FAIL=$((FAIL+1)); fi
done

echo "-----------------------------------------"
echo "TOTAL: $PASS passed, $FAIL failed"
[ "$FAIL" -eq 0 ] || exit 1
