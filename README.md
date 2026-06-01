# Proyecto 8 — "Vogone" (2015)

> A YouTube-style video upload & sharing site I built as a teenager in **2015**, before
> the AI era, before I really knew what I was doing — and that's exactly why I'm keeping it.
> This repo is a **historical artifact**, published as-is (with only light cleanup) so the
> code doesn't quietly disappear into an old Google Drive folder.

It's called *Proyecto 8* because it literally was my 8th-ish project. The product name in
the code is **Vogone** (it lived at `vogonevideo.zz.mu` / `vogonevideo.site11.com` on free
PHP hosting). The MySQL database is even named `movie` — a leftover from the original idea:
*"a YouTube, but for movies."*

---

## ⚠️ Do not deploy this

This is **not** safe, working software and it is not meant to be run on a public server.
It's preserved for sentimental and historical reasons. It contains exactly the kind of
mistakes an enthusiastic, self-taught 18-year-old makes (see [Hall of
fame](#hall-of-fame-of-teenage-bugs) below). Read it, smile, learn from it — don't host it.

---

## What it did

Vogone was a small video-hosting platform. A user could:

1. **Register** an account (name, email, security question, password).
2. **Activate** the account through an emailed link.
3. **Log in** and land on a personal **panel** showing their storage usage and a
   views-over-time chart.
4. **Upload** `.mp4` / `.flv` videos with a live AJAX progress bar.
5. Get a **public, obfuscated share URL** for each video, played back through a
   Flash **JW Player** embed.
6. Browse their **archive** with a live search box.
7. See per-video **analytics** (daily views drawn with Chart.js).

There was also an **admin** role, a **delete** tool, and the beginnings of a
monetization/"earn money with our advertising" page.

## Tech stack (very 2015)

| Layer    | What I used |
|----------|-------------|
| Backend  | **PHP** (procedural), the now-removed `mysql_*` API (+ one stray `mysqli_*`) |
| Database | **MySQL**, db name `movie`, tables `register`, `video`, `view` |
| Player   | **JW Player** (Adobe Flash `.swf` + ActionScript), embedded via `<object>/<embed>` |
| Frontend | **jQuery 1.x**, [jQuery Form](http://malsup.github.io/jquery.form.js) for AJAX upload, **Chart.js** for graphs, **allofthelights.js** (cinema "dim the lights" plugin), **Bower** for deps |
| Layout   | Hand-written inline CSS, absolute `%` positioning, and **`<iframe>`s** for the nav bar 😅 |
| Hosting  | Free tiers — Hostinger (`u957021055`), `zz.mu`, `site11.com` |

## File map

> Most pages share one trick: a navigation bar (`bar.php`) embedded into every page via an
> `<iframe>`, with separate markup for logged-out / normal-user / admin states.

| File | Role |
|------|------|
| `x.php` | Animated landing page (a bouncing **"V"** logo intro) |
| `register.php` | Sign-up form + creates the user's random storage folder + sends activation email |
| `activate.php` | Flips an account's `activation` flag `FALSE → TRUE` |
| `login.php` / `logout.php` / `cerrar.php` | Session auth (email in `$_SESSION`) |
| `bar.php` / `bar1.php` | The iframe navigation bar(s) |
| `panel.php` | User dashboard: greeting, storage used `/ 500GB`, embedded analytics chart |
| `upload.php` | Upload form with jQuery-Form AJAX progress bar (posts to `info.php`) |
| `info.php` | The real upload handler: validates type, generates codes + obfuscated URL, stores the file, writes DB rows |
| `archives.php` / `archive.php` / `ajax.js` / `proc.php` | Live video search & thumbnail grid (AJAX) |
| `embed.php` | Standalone Flash player embed for a single video |
| `favoritos.php` | "Favorites" page (currently a copy of the panel) |
| `tools.php` | Monetization / advertising placeholder |
| `delate.php` | Admin delete-video tool (note the misspelling — see below) |
| `ana.php` | Analytics: daily views for the month, rendered with Chart.js |
| `conexion.php` / `conexion1.php` | DB connection helpers (credentials blanked) |
| `dist/` | JW Player (Flash) distribution + ActionScript source |
| `img/` | UI sprites and icons |
| `usuario/` | Where each user's uploaded videos were stored (one folder per account) |

### Missing pieces

This is recovered from an old backup, so it's **not 100% complete**. A few files referenced
by the code aren't in the archive — notably `index.php`, `video.php`/`videoss.php` (the
actual watch pages the `.htaccess` rewrites point to) and `inicio.html`. The `.htaccess`
maps deliberately scrambled URLs like `0z2rg5&a3/.../{id}` onto `video.php?v={id}` — my
teenage idea of "hiding" how the routing worked.

## Hall of fame of teenage bugs

Kept intentionally — this is the whole point of the archive:

- **SQL injection everywhere** — `$_POST`/`$_GET` dropped straight into queries, unescaped.
- **Unsalted MD5 passwords**, and **plaintext security-question answers**.
- **10-levels-deep nested `if` pyramid** for form validation in `register.php`.
- **`ana.php` repeats nearly the same query 31 times** (one per day of the month) by
  copy-paste — including a real bug where day 2 accidentally reads day 12's data.
- A **hardcoded absolute server path** (`/home/u957021055/public_html/...`).
- **`mysql_*` mixed with `mysqli_*`** in the same file (`delate.php`).
- Folder names generated with `md5(rand().rand()....)` — eleven `rand()`s chained, none of
  them cryptographically secure.
- `allowDomain('*')` in the Flash glue code.
- Layout built out of **iframes** and 100%-absolute CSS.
- The register page's heading literally says **"Login"**, and the codebase is a fun mix of
  Spanish and English with typos baked into identifiers: `delate` (delete), `admmin` (admin),
  `crolling` (scrolling), `polupar` (popular), `buscador` (search).

## What I'd do differently today

Prepared statements / an ORM, `password_hash()` instead of MD5, a real router and templating
instead of iframes + inline CSS, HTML5 `<video>` instead of Flash, a framework, a build step,
and—of course—version control from day one instead of a zip in Google Drive a decade later.

## License

[MIT](LICENSE). Do whatever you like with it — though, again, please don't deploy it. 🙂

---

*Recovered from a 2015 Google Drive backup and committed to git in 2026. The first commit is
the untouched original; later commits add this README, the license, and light cleanup.*
