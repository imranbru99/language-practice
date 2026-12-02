# Phrasebook

Phrasebook stores a phrase, the language, your attempt, and whether a speaker would accept it.

![List of Language Practice records in Phrasebook](docs/screenshots/list.svg)

![New Phrases form in Phrasebook](docs/screenshots/form.svg)

![Pocket view of Phrasebook](docs/screenshots/pocket.svg)

Phrasebook is the Language Practice for a person in Valencia. The only working list in the admin is **Phrases**. Records live in `phrase_drills`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Phrasebook when they need phrase written down before the day moves on. Phrasebook stores a phrase, the language, your attempt, and whether a speaker would accept it. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Phrases, and add a row. Each row is one language practice entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Phrasebook screens, not a shared mock. The list shows saved rows. The form shows a new phrases entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Phrase, Language, Your attempt, Would pass.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Phrase | `phrase` | string | free value |
| Language | `language` | string | free value |
| Your attempt | `attempt` | text | free value |
| Would pass | `accepted` | bool | free value |

- **Phrase** (`phrase`) is the string a person fills when they are working in Phrasebook. On the Phrases screen it is not optional decoration. Example: Phrase 1.
- **Language** (`language`) is the string a person fills when they are working in Phrasebook. On the Phrases screen it is not optional decoration. Example: Language 1.
- **Your attempt** (`attempt`) is the text a person fills when they are working in Phrasebook. On the Phrases screen it is not optional decoration. Example: Notes for your attempt on record 1..
- **Would pass** (`accepted`) is the bool a person fills when they are working in Phrasebook. On the Phrases screen it is not optional decoration. Example: yes.

## Sample entries

| Phrase | Language | Your attempt | Would pass |
| --- | --- | --- | --- |
| Phrase 1 | Language 1 | Notes for your attempt on record 1. | yes |
| Phrase 2 | Language 2 | Notes for your attempt on record 2. | no |
| Phrase 3 | Language 3 | Notes for your attempt on record 3. | yes |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many phrases rows exist.
3. Open **Phrases**.
4. Create a row. Start with **Phrase**.
5. Fill Language, Your attempt, Would pass.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Phrasebook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on language practice.

## Later

- Export the `phrase_drills` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Language** falls due.
- Let two people share one Phrasebook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open phrases rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

