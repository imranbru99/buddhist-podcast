# Dharmcast

Dharmcast queues a talk, the speaker, the tradition, and the minute you paused. The file itself stays with the publisher.

![List in Dharmcast](docs/screenshots/list.svg)

![Form in Dharmcast](docs/screenshots/form.svg)

![Pocket view of Dharmcast](docs/screenshots/pocket.svg)

Dharmcast is a Buddhism desk for **Buddhist Podcast**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Audio** and **Circle**.

## December 2026

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Dharmcast, that week is not a banner. You open **Audio** and write **Talk** while the date is still true. Dharmcast queues a talk, the speaker, the tradition, and the minute you paused. The file itself stays with the publisher.

## How it looks

The three pictures are this product. The list shows saved audio rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Talk | `talk_title` | string | written by the steward |
| Speaker | `speaker_name` | string | written by the steward |
| Tradition | `tradition` | select | theravada, zen, tibetan |
| Heard | `heard_on` | date | written by the steward |
| Minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Talk.** On the Audio form this is the string a steward fills for Dharmcast. A saved example from the seeder looks like: Talk 1.

**Speaker.** On the Audio form this is the string a steward fills for Dharmcast. A saved example from the seeder looks like: Speaker 1.

**Tradition.** On the Audio form this is the select a steward fills for Dharmcast. A saved example from the seeder looks like: theravada.

**Heard.** On the Audio form this is the date a steward fills for Dharmcast. A saved example from the seeder looks like: 2026-12-02.

**Minute.** On the Audio form this is the int a steward fills for Dharmcast. A saved example from the seeder looks like: 3.

**Finished.** On the Audio form this is the bool a steward fills for Dharmcast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Audio form this is the text a steward fills for Dharmcast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Talk | Speaker | Tradition | Heard | Minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Talk 1 | Speaker 1 | theravada | 2026-12-02 | 3 | yes | Notes for takeaway on record 1. |
| Talk 2 | Speaker 2 | zen | 2026-12-03 | 7 | no | Notes for takeaway on record 2. |
| Talk 3 | Speaker 3 | tibetan | 2026-12-04 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## Circle

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Audio can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts audio rows and circle.
3. Open **Audio**. Edit a seeded row or create one.
4. Fill Talk, Speaker, Tradition, Heard, Minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Boundaries

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Dharmcast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `dharma_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Speaker** falls due.
- Let two people edit the same Dharmcast row without overwriting each other’s last note.
- Keep a weekly digest that lists open audio rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

