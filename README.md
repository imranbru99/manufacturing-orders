# Makeorder

Makeorder is an order to make something: the item, the quantity, and the due date.

![List of Manufacturing Orders records in Makeorder](docs/screenshots/list.svg)

![New Make orders form in Makeorder](docs/screenshots/form.svg)

![Pocket view of Makeorder](docs/screenshots/pocket.svg)

Makeorder is the Manufacturing Orders for a person in Colombo. The only working list in the admin is **Make orders**. Records live in `make_orders`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Makeorder when they need item written down before the day moves on. Makeorder is an order to make something: the item, the quantity, and the due date. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Make orders, and add a row. Each row is one manufacturing orders entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Makeorder screens, not a shared mock. The list shows saved rows. The form shows a new make orders entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Item, Quantity, Due, Released.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Item | `item` | string | free value |
| Quantity | `qty` | int | free value |
| Due | `due_on` | date | free value |
| Released | `released` | bool | free value |

- **Item** (`item`) is the string a person fills when they are working in Makeorder. On the Make orders screen it is not optional decoration. Example: Item 1.
- **Quantity** (`qty`) is the int a person fills when they are working in Makeorder. On the Make orders screen it is not optional decoration. Example: 3.
- **Due** (`due_on`) is the date a person fills when they are working in Makeorder. On the Make orders screen it is not optional decoration. Example: 2026-12-02.
- **Released** (`released`) is the bool a person fills when they are working in Makeorder. On the Make orders screen it is not optional decoration. Example: yes.

## Sample entries

| Item | Quantity | Due | Released |
| --- | --- | --- | --- |
| Item 1 | 3 | 2026-12-02 | yes |
| Item 2 | 7 | 2026-12-03 | no |
| Item 3 | 11 | 2026-12-04 | yes |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many make orders rows exist.
3. Open **Make orders**.
4. Create a row. Start with **Item**.
5. Fill Quantity, Due, Released.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Makeorder does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on manufacturing orders.

## Later

- Export the `make_orders` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Quantity** falls due.
- Let two people share one Makeorder login without overwriting each other's last edit.
- Add a quiet weekly email that lists open make orders rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

