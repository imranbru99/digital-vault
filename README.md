# Vaultshelf

Vaultshelf lists an important file, why it matters, and who else should be able to find it.

![List of Digital Vault records in Vaultshelf](docs/screenshots/list.svg)

![New Vault form in Vaultshelf](docs/screenshots/form.svg)

![Pocket view of Vaultshelf](docs/screenshots/pocket.svg)

Vaultshelf is the Digital Vault for a person in Penang. The only working list in the admin is **Vault**. Records live in `vault_items`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Vaultshelf when they need item written down before the day moves on. Vaultshelf lists an important file, why it matters, and who else should be able to find it. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Vault, and add a row. Each row is one digital vault entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Vaultshelf screens, not a shared mock. The list shows saved rows. The form shows a new vault entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Item, Why it matters, Who else, Checked.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Item | `item` | string | free value |
| Why it matters | `why` | text | free value |
| Who else | `heir` | string | free value |
| Checked | `checked_on` | date | free value |

- **Item** (`item`) is the string a person fills when they are working in Vaultshelf. On the Vault screen it is not optional decoration. Example: Item 1.
- **Why it matters** (`why`) is the text a person fills when they are working in Vaultshelf. On the Vault screen it is not optional decoration. Example: Notes for why it matters on record 1..
- **Who else** (`heir`) is the string a person fills when they are working in Vaultshelf. On the Vault screen it is not optional decoration. Example: Who else 1.
- **Checked** (`checked_on`) is the date a person fills when they are working in Vaultshelf. On the Vault screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| Item | Why it matters | Who else | Checked |
| --- | --- | --- | --- |
| Item 1 | Notes for why it matters on record 1. | Who else 1 | 2026-12-02 |
| Item 2 | Notes for why it matters on record 2. | Who else 2 | 2026-12-03 |
| Item 3 | Notes for why it matters on record 3. | Who else 3 | 2026-12-04 |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many vault rows exist.
3. Open **Vault**.
4. Create a row. Start with **Item**.
5. Fill Why it matters, Who else, Checked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Vaultshelf does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on digital vault.

## What ships next

- Export the `vault_items` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Why it matters** falls due.
- Let two people share one Vaultshelf login without overwriting each other's last edit.
- Add a quiet weekly email that lists open vault rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

