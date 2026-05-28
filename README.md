# Neo Learning Initiative (NLI)

Static site copy for Vercel deployment.

Files:
- `index.html` — static entry (inlined header/footer)
- `index.php`, `header.php`, `footer.php` — original PHP source (for PHP hosts)
- `style.css` — styles
- `NEO-LEARNING-INITIATIVE.png` — logo / favicon
- `site.webmanifest` — PWA manifest
- `package.json` — minimal file so Vercel's install step doesn't fail

Deployment notes:
- Vercel does not run PHP; use the static `index.html` when deploying to Vercel.
- To deploy to Vercel: push these files to your repo and create a new Vercel project pointing to this repo. Vercel will serve `index.html` as the default page.
- To host with PHP support (if you need server-side PHP includes), deploy to a PHP-capable host (cPanel, shared hosting, or a VPS with PHP + Apache/Nginx).

If you want, I can also:
- Convert all pages to static HTML files (if you plan multiple pages).
- Create optimized favicon sizes (ICO/32x32/16x16/WebP) and add `favicon.ico`.
- Add a `.gitignore`.
