#!/usr/bin/env bash
# In-app + browser push channel suite. rexlio_scratch only. See tests/README.md.
set -u
HERE="$(cd "$(dirname "$0")" && pwd)"
APP="$(cd "$HERE/.." && pwd)"
PHP=C:/wamp64/bin/php/php8.3.28/php.exe
DB=rexlio_scratch
CFG="$APP/application/config/database.php"
PROBE_DST="$APP/application/controllers/NotifyChannelProbe.php"

cp "$CFG" "$HERE/.database.php.chan.bak"
cleanup() {
  [ -f "$HERE/.database.php.chan.bak" ] && mv -f "$HERE/.database.php.chan.bak" "$CFG"
  rm -f "$PROBE_DST"
}
trap cleanup EXIT INT TERM

perl -pi -e "s/'database' => '[^']*'/'database' => '$DB'/" "$CFG"
cp "$HERE/NotifyChannelProbe.php" "$PROBE_DST"
export RTD_CLI_PATH=rexlio/index.php

"$PHP" "$HERE/cli_runner.php" notifychannelprobe all
