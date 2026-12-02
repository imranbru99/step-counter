# Steplog

Steplog stores the step count for a date, the source of the count, and the goal.

![List of Step Counter records in Steplog](docs/screenshots/list.svg)

![New Steps form in Steplog](docs/screenshots/form.svg)

![Pocket view of Steplog](docs/screenshots/pocket.svg)

Steplog is the Step Counter for a person in Auckland. The only working list in the admin is **Steps**. Records live in `step_days`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Steplog when they need date written down before the day moves on. Steplog stores the step count for a date, the source of the count, and the goal. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Steps, and add a row. Each row is one step counter entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Steplog screens, not a shared mock. The list shows saved rows. The form shows a new steps entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Steps, Source, Goal.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Steps | `steps` | int | free value |
| Source | `source` | select | phone, watch, manual |
| Goal | `goal` | int | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Steplog. On the Steps screen it is not optional decoration. Example: 2026-12-02.
- **Steps** (`steps`) is the int a person fills when they are working in Steplog. On the Steps screen it is not optional decoration. Example: 3.
- **Source** (`source`) is the select a person fills when they are working in Steplog. On the Steps screen it is not optional decoration. Example: phone.
- **Goal** (`goal`) is the int a person fills when they are working in Steplog. On the Steps screen it is not optional decoration. Example: 3.

## Three saved records

| Date | Steps | Source | Goal |
| --- | --- | --- | --- |
| 2026-12-02 | 3 | phone | 3 |
| 2026-12-03 | 7 | watch | 7 |
| 2026-12-04 | 11 | manual | 11 |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many steps rows exist.
3. Open **Steps**.
4. Create a row. Start with **Date**.
5. Fill Steps, Source, Goal.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Steplog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on step counter.

## What ships next

- Export the `step_days` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Steps** falls due.
- Let two people share one Steplog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open steps rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

