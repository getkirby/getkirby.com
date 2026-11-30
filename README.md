# Kirby website

This repo contains the whole <getkirby.com> website.

## Setup

Needs PHP 8.5. Kirby and its dependencies are installed with Composer into `vendor/`, which is not in git:

```
git clone git@github.com:getkirby/getkirby.com.git
cd getkirby.com
composer install
npm install && npm run build
composer start   # http://localhost:8181
```

On the server, the deploy runs `composer install --no-dev --optimize-autoloader` after pulling. The web root is `public/`.

## Metadata for search engines and social media

See [`site/plugins/meta/README.md`](/site/plugins/meta/README.md) for further information.
