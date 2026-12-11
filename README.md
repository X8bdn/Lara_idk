# Notes App — Laravel From Scratch (лекції 0–6)

Файли в цій папці — це «накладка» (overlay) на свіжий проєкт Laravel.
Структура папок збігається зі структурою проєкту, тож їх просто копіюємо поверх.

## Встановлення (Laravel Herd)

1. Створи свіжий проєкт (у теці, яку бачить Herd, напр. `~/Herd`):
   ```
   laravel new notes-app
   ```
   Обери: **без starter kit**, тестовий фреймворк — **Pest**, база — **SQLite**.
2. Скопіюй весь вміст цієї папки в `notes-app`, погоджуючись на заміну файлів.
3. У теці проєкту:
   ```
   npm install
   npm install -D sass-embedded
   php artisan migrate:fresh --seed
   composer run dev
   ```
4. Відкрий `http://notes-app.test`.

Тестові акаунти (пароль `password`): `admin@example.com` (адмін), `demo@example.com`.

## Пошта і черги (лекція 6)

* За замовчуванням `MAIL_MAILER=log` — листи пишуться в `storage/logs/laravel.log`.
  Для справжньої «поштової скриньки» запусти Mailpit/Herd Mail і в `.env` вкажи
  `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=2525`.
* `QUEUE_CONNECTION=database` — `composer run dev` уже запускає обробник черги.
  Окремо: `php artisan queue:work --tries=3`. Невдалі задачі: `php artisan queue:failed`.

## Тести

```
php artisan test
```

## Що з якої лекції

| Лекція | Де у проєкті |
|---|---|
| 0 | Herd, MVC-структура |
| 1 | `routes/web.php`, `components/layout.blade.php` (slot, props, `attributes->merge`), `welcome`, `about`, форми + `@csrf` |
| 2 | міграція `notes`, `Note`, `NoteController` (7 дій), `StoreNoteRequest`/`UpdateNoteRequest`, route model binding |
| 3 | Tailwind + daisyUI через CDN у layout |
| 4 | `Auth/RegisteredUserController`, `Auth/SessionsController`, `@auth`/`@guest`, middleware `auth`/`guest`, `user_id` + зв'язки `belongsTo`/`hasMany` |
| 5 | `NotePolicy` (відповідь 404 для чужих нотаток), gate `view-admin` + сторінка `/admin` |
| 6 | `vite.config.js` + `reset.scss`, `NotePublished` (mail + database, `ShouldQueue`), `/notifications`, Pest-тести |
