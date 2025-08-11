# Laravel Chat Package

A lightweight chat package for Laravel with conversations, participants, and messages.

## Install

- Add as a path repository in your app's `composer.json`:

```json
{
  "repositories": [
    { "type": "path", "url": "../laravel-chat" }
  ]
}
```

- Require it in your app:

```bash
composer require iaa/laravel-chat:dev-main
```

- Publish config and migrations (optional):

```bash
php artisan vendor:publish --tag=chat-config
php artisan vendor:publish --tag=chat-migrations
```

- Run migrations:

```bash
php artisan migrate
```

## API

- `GET /api/chat/conversations`
- `POST /api/chat/conversations { name?, is_group?, participant_ids: [int,...] }`
- `GET /api/chat/conversations/{conversation}`
- `POST /api/chat/conversations/{conversation}/participants { user_id, role? }`
- `DELETE /api/chat/conversations/{conversation}/participants/{user}`
- `GET /api/chat/conversations/{conversation}/messages`
- `POST /api/chat/conversations/{conversation}/messages { body, type?, meta? }`

Protected by `api` and `auth:sanctum` middleware by default. Configure in `config/chat.php`.

## Events & Broadcasting (optional)

You can hook into `Message` creation to broadcast events. Add your own observers or extend controllers.

## Testing

Uses Orchestra Testbench.

```bash
composer install
vendor/bin/phpunit
```


