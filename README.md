# Envelope

Envelope names a spending category, its monthly cap, and whether it rolls leftover forward.

![List of Budget Categories records in Envelope](docs/screenshots/list.svg)

![New Envelopes form in Envelope](docs/screenshots/form.svg)

![Pocket view of Envelope](docs/screenshots/pocket.svg)

Envelope is the Budget Categories for a person in Montreal. The only working list in the admin is **Envelopes**. Records live in `envelope_cats`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Envelope when they need category written down before the day moves on. Envelope names a spending category, its monthly cap, and whether it rolls leftover forward. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Envelopes, and add a row. Each row is one budget categories entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Envelope screens, not a shared mock. The list shows saved rows. The form shows a new envelopes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Category, Monthly cap, Rolls forward, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Category | `category` | string | free value |
| Monthly cap | `cap` | decimal | free value |
| Rolls forward | `rolls` | bool | free value |
| Note | `note` | text | free value |

- **Category** (`category`) is the string a person fills when they are working in Envelope. On the Envelopes screen it is not optional decoration. Example: Category 1.
- **Monthly cap** (`cap`) is the decimal a person fills when they are working in Envelope. On the Envelopes screen it is not optional decoration. Example: 18.50.
- **Rolls forward** (`rolls`) is the bool a person fills when they are working in Envelope. On the Envelopes screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Envelope. On the Envelopes screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Category | Monthly cap | Rolls forward | Note |
| --- | --- | --- | --- |
| Category 1 | 18.50 | yes | Notes for note on record 1. |
| Category 2 | 36.50 | no | Notes for note on record 2. |
| Category 3 | 54.50 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many envelopes rows exist.
3. Open **Envelopes**.
4. Create a row. Start with **Category**.
5. Fill Monthly cap, Rolls forward, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Envelope does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on budget categories.

## Later

- Export the `envelope_cats` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Monthly cap** falls due.
- Let two people share one Envelope login without overwriting each other's last edit.
- Add a quiet weekly email that lists open envelopes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

