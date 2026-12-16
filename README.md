# blog.albo.ar

Static blog generator written in PHP that turns Markdown posts into HTML, deployed to [blog.albo.ar](https://blog.albo.ar).

[![Deploy site](https://github.com/4lb0/blog/actions/workflows/build.yml/badge.svg)](https://github.com/4lb0/blog/actions/workflows/build.yml)
[![License](https://img.shields.io/github/license/4lb0/blog)](LICENSE)

## Requirements

- PHP 8.4 (the version used by CI and the `Dockerfile`)
- [Composer](https://getcomposer.org/)

## Installation

```bash
composer install
cp .env.example .env
```

## Usage

Generate the static site into `public/`:

```bash
php build.php
```

Expected output starts with lines like:

```text
Writing index from template home
Writing <post-file> from template post
Writing sitemap
```

Run the development server locally:

```bash
php -S 127.0.0.1:8000 -t public app.php
```

Then open `http://127.0.0.1:8000` in a browser.

Write a new post by copying the template:

```bash
cp src/template-post.md pages/my-post-url.md
```

The filename without `.md` becomes the post URL. See `SKILL.md` for the frontmatter fields.

Build with Docker instead of a local PHP install:

```bash
docker build -t blog-build .
docker run --rm -v "$PWD/public:/app/public" blog-build
```

## Configuration

Environment variables are read from `.env` (see `.env.example`) in `common.php`:

| Variable | Default | Purpose |
| --- | --- | --- |
| `BLOG_TITLE` | `My Blog` | Site title |
| `BLOG_AUTHOR` | `Anonymous` | Default post author |
| `BLOG_URL` | `http://localhost:8000` | Canonical URL for sitemap, RSS and links |
| `BLOG_LOGO` | `💡` | Emoji used as favicon |

## Development and deployment

There is no test suite; `php build.php` exiting 0 is the check. Every push to `main` builds and deploys the site via GitHub Actions (`.github/workflows/build.yml`). See [DEPLOY.md](DEPLOY.md) for deployment and Cloudflare caching details.

Backup/helper scripts live in `scripts/`.

## License

[MIT](LICENSE) © Rodrigo Arce
