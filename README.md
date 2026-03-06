# Astroph

Astro Inspired SSG in php

you asking Why i do this?

idk man

the project structure later (still in progress can change out of nowhere)

```bash
php-ssg/
├── public/                 # Static assets (CSS, images, copied directly to dist)
│   └── style.css
├── src/
│   ├── components/         # Reusable UI chunks (e.g., header.php, card.php)
│   ├── layouts/            # Base HTML shells (e.g., base.php, blog-post.php)
│   ├── content/            # Markdown files (e.g., post-1.md)
│   └── pages/              # File-based routing (e.g., index.php, about.php)
├── dist/                   # The generated static output (ignored in git)
├── composer.json           # For pulling in a Markdown/YAML parser
└── build.php               # The core engine script
```
