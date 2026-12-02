# Weekboard

Weekboard is a card on a weekday column, with a lane for now, next, or done.

![List of Weekly Task Board records in Weekboard](docs/screenshots/list.svg)

![New Board form in Weekboard](docs/screenshots/form.svg)

![Pocket view of Weekboard](docs/screenshots/pocket.svg)

Weekboard is the Weekly Task Board for a person in Chattogram. The only working list in the admin is **Board**. Records live in `week_cards`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Weekboard when they need card written down before the day moves on. Weekboard is a card on a weekday column, with a lane for now, next, or done. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Board, and add a row. Each row is one weekly task board entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Weekboard screens, not a shared mock. The list shows saved rows. The form shows a new board entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Card, Weekday, Lane, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Card | `card` | string | free value |
| Weekday | `weekday` | select | mon, tue, wed, thu, fri |
| Lane | `lane` | select | now, next, done |
| Note | `note` | text | free value |

- **Card** (`card`) is the string a person fills when they are working in Weekboard. On the Board screen it is not optional decoration. Example: Card 1.
- **Weekday** (`weekday`) is the select a person fills when they are working in Weekboard. On the Board screen it is not optional decoration. Example: mon.
- **Lane** (`lane`) is the select a person fills when they are working in Weekboard. On the Board screen it is not optional decoration. Example: now.
- **Note** (`note`) is the text a person fills when they are working in Weekboard. On the Board screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Card | Weekday | Lane | Note |
| --- | --- | --- | --- |
| Card 1 | mon | now | Notes for note on record 1. |
| Card 2 | tue | next | Notes for note on record 2. |
| Card 3 | wed | done | Notes for note on record 3. |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many board rows exist.
3. Open **Board**.
4. Create a row. Start with **Card**.
5. Fill Weekday, Lane, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Weekboard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on weekly task board.

## Road ahead

- Export the `week_cards` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Weekday** falls due.
- Let two people share one Weekboard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open board rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

