# Activityline

Activityline logs a call, a visit, or a note against an account on a date.

![List of Sales Activity Log records in Activityline](docs/screenshots/list.svg)

![New Activity form in Activityline](docs/screenshots/form.svg)

![Pocket view of Activityline](docs/screenshots/pocket.svg)

Activityline is the Sales Activity Log for a person in Auckland. The only working list in the admin is **Activity**. Records live in `sales_activities`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Activityline when they need account written down before the day moves on. Activityline logs a call, a visit, or a note against an account on a date. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Activity, and add a row. Each row is one sales activity log entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Activityline screens, not a shared mock. The list shows saved rows. The form shows a new activity entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Account, Kind, Date, Summary.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Account | `account` | string | free value |
| Kind | `kind` | select | call, visit, note, email |
| Date | `on_date` | date | free value |
| Summary | `summary` | text | free value |

- **Account** (`account`) is the string a person fills when they are working in Activityline. On the Activity screen it is not optional decoration. Example: Account 1.
- **Kind** (`kind`) is the select a person fills when they are working in Activityline. On the Activity screen it is not optional decoration. Example: call.
- **Date** (`on_date`) is the date a person fills when they are working in Activityline. On the Activity screen it is not optional decoration. Example: 2026-12-02.
- **Summary** (`summary`) is the text a person fills when they are working in Activityline. On the Activity screen it is not optional decoration. Example: Notes for summary on record 1..

## A worked week

| Account | Kind | Date | Summary |
| --- | --- | --- | --- |
| Account 1 | call | 2026-12-02 | Notes for summary on record 1. |
| Account 2 | visit | 2026-12-03 | Notes for summary on record 2. |
| Account 3 | note | 2026-12-04 | Notes for summary on record 3. |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many activity rows exist.
3. Open **Activity**.
4. Create a row. Start with **Account**.
5. Fill Kind, Date, Summary.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Activityline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on sales activity log.

## Road ahead

- Export the `sales_activities` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Kind** falls due.
- Let two people share one Activityline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open activity rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

