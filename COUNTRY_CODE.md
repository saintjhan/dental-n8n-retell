# International Phone Number Support

Normalizes every phone number to E.164 at the point of booking, using
`libphonenumber` (Google's phone-parsing library, PHP port) — instead of
guessing a country from digit patterns downstream. Works for any country,
not just PH.

## Files in this patch

- `app/Services/PhoneNormalizer.php` — new. Parses a raw phone number +
  ISO country code (e.g. "PH", "US", "GB") into E.164 ("+639774072532").
- `app/Http/Controllers/Api/AppointmentWebhookController.php` — modified.
  `store()` now accepts an optional `country_code` field (defaults to
  "PH") and normalizes `phone` before saving. `search()` normalizes the
  incoming phone the same way before matching, so a returning caller who
  says their number in local format again still matches the stored
  E.164 record.
- `app/Models/Appointment.php` — modified. Added `country_code` to
  `$fillable`.
- `database/migrations/2026_08_27_020000_add_country_code_to_appointments_table.php`
  — new. Adds the `country_code` column (default "PH") **and** backfills
  every existing appointment's `phone` to E.164 in the same migration, so
  the table never ends up with two phone formats mixed together.

## Deploy steps

```bash
# 1. Add the library
composer require giggsey/libphonenumber-for-php

# 2. Copy these 4 files into your project at the same paths, then:
git add .
git commit -m "Add international phone number support (libphonenumber, E.164 storage)"
git push
```

On the VPS:

```bash
git pull
docker compose up -d --build app   # rebuild — code is baked into the image
```

The entrypoint already runs `php artisan migrate --force` on every start,
so the backfill migration runs automatically — no extra step needed.

## What changed for Arianna / the booking flow

Right now, `country_code` defaults to `"PH"` if not sent — so nothing
breaks for existing PH-only bookings. To actually demo international
bookings, the n8n side needs one small addition: the "Book Appointment"
MCP tool's schema needs a `country_code` parameter, and Arianna's system
prompt needs a line telling her to ask for the patient's country when it's
not obviously PH (e.g. the patient mentions a foreign area code, or you
just want her to always ask). Want me to make that change in the MCP
server workflow directly?

## n8n side (already done)

The `Appointment Reminder (1hr SMS)` workflow's `Send SMS Reminder` node
now does `{{ $json.phone.replace('+', '') }}` instead of guessing a
country prefix — since `phone` is always E.164 now, this is all that's
needed for Vonage (which wants digits only, no leading `+`).

The `Recall Outreach (Email + SMS)` workflow's SMS node still has the old
guess-based logic — update it the same way once you've deployed this
patch and confirmed a booking round-trips correctly.
