# tests/ — order-write path

A focused regression suite for the **order-write path only**: placement,
`push_online`, adoption, the sale-number clash cases, and the notification
hooks that hang off them.

It is **not** a full suite. The wider notification suites (settings screen,
acknowledge, escalation, heartbeat, digests) are not here.

## Rules this suite obeys

- **CLI only.** `OrderPathProbe` refuses to run under a web request.
- **`rexlio_scratch` only.** It checks the connected database by name and exits
  if it is anything else. It will not run against `rexlio`, and it could not
  reach a live database even if asked.
- **Excluded from deploys.** `.cpanel.yml` excludes `tests/`, so nothing here
  reaches a docroot.
- **It fixes up after itself**, and every scenario is re-runnable: a suite that
  only passes on a clean database is one you stop believing.

## Running it

From the repository root, with WampServer running (the suite drives real HTTP
requests, because CodeIgniter will not start a session under CLI and these
controllers are all behind one):

    bash tests/run_order_path.sh

Expect `TOTAL: n passed, 0 failed`. Any failure prints what it got.

The suite points `application/config/database.php` at `rexlio_scratch` for the
duration and puts it back afterwards, including if it is interrupted.

## Where the second copy lives

A copy outside any temp folder, so losing a session cannot lose the suite:

    C:\Users\FRAEZYL\Desktop\APP DEV\rexlio_backups\tests\

That is a plain directory, not a scratchpad. The in-repo copy is the one that
counts; the other is insurance.

## Why these scenarios

They are the ones that have actually gone wrong:

| Scenario | What it would have caught |
|---|---|
| `placement_rejects_completed_number` | 30 Oct VIP Bar: placement only checked open orders, never completed sales |
| `placement_same_code_already_completed` | a till re-sending a completed order, retrying for ever |
| `placement_unsafe_missing_code` | a missing `random_code` waved past the guard |
| `push_refuses_unprovable` | `push_online` updating a completed sale it could not prove was the same one |
| `push_retry_same_code_updates` | the legitimate retry still working |
| `adoption_scoped` | adopting another company's or another order's row |
| `hooks_still_fire` | the notification hooks surviving all of the above |

## The channel suite

    bash tests/run_channels.sh

Covers the in-app bell and browser push: the master switch, per-channel
switches, role and permission targeting, the bell row, dedupe across till
retries, VAPID key generation, the JWT it signs, and what happens when a
browser unsubscribes. Expect `27 passed, 0 failed`.

| Scenario | What it would have caught |
|---|---|
| master off queues nothing | a channel switch overriding the master switch |
| addressed to a user id | the bell being handed an email address it cannot use |
| three retries, one alert | the till's 7-second re-post alerting the owner per retry |
| raw 64-byte R\|\|S signature | a DER signature, which every push server answers with a bare 401 |
| key pair not regenerated | a new key pair per call, silently unsubscribing every browser |
| a retired browser | a dead endpoint retried for ever, filling the queue |

### One trap when running these locally

Both suites repoint `application/config/database.php` at `rexlio_scratch` and
put it back afterwards. Apache's opcache revalidates every 2 seconds, so for a
moment after a suite finishes a web request can still be served against
`rexlio_scratch`. If a browser check straight after a suite run shows the wrong
data, wait two seconds and reload - nothing is broken.

## Two traps when testing a signed-in page by hand

Both of these cost an hour today and neither announces itself.

**The suite leaves Apache pointed at the scratch database.** `run_channels.sh`
and `run_order_path.sh` swap `application/config/database.php` to
`rexlio_scratch` and restore it when they finish. Apache's opcache keeps the
swapped copy for longer than the documented two seconds - long enough that a
page fetched minutes later still reads `rexlio_scratch`. The symptom is not an
error: a minted session row in `rexlio` is simply not found, CI decides nobody
is signed in, and the page answers `307 -> Authentication/index.html` with an
empty body, which reads exactly like a fatal. If it has already happened, every
module switch on the page renders OFF, because the scratch database has them
all off - that is the tell. `touch application/config/database.php` bumps the
mtime and forces the revalidation.

**Use `localhost`, not `127.0.0.1`.** The vhost is bound to the name. Fetching
`http://127.0.0.1/rexlio/...` reaches Apache's default vhost and serves
WampServer's own homepage with a 200 - `<title>localhost</title>`, about 7 KB,
no Rexlio in it at all. It looks like the application returned a stub page.
