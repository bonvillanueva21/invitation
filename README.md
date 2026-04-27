# ✦ Christening Digital Invitation

A PHP-based digital christening invitation system with a slide-deck style front end. Guests authenticate with their name
and a unique 4-digit code, then progress through an animated presentation. Godparent invitees receive an additional step
to confirm or decline their role, and all responses are persisted server-side.

---

## Features

- 🔐 Name + 4-digit code login gate
- 🎞️ Animated slide-deck experience with keyboard & swipe navigation
- 👼 Separate flows for **guests** and **godparent** invitees
- 💌 Godparent RSVP captured server-side with duplicate detection
- 🖨️ Downloadable PDF invitation card (client-side, via html2canvas + jsPDF)
- ⚙️ Single-variable configuration — change the baby name in one place

---

## File Structure

```
📦 invitation/
 ┣ 📂 assets/
 ┃ ┣ 📂 css/
 ┃ ┃ ┗ 📜 app.css          # All styles: deck, login, animations, print card
 ┃ ┗ 📂 js/
 ┃   ┗ 📜 app.js           # All client-side logic
 ┣ 📂 data/
 ┃ ┣ 📜 invitee.json       # Guest registry (edit to add guests)
 ┃ ┗ 📜 final_god_parent.json  # Auto-created; stores godparent RSVPs
 ┣ 📜 index.php            # Main entry point
 ┗ 📜 save_response.php    # Godparent RSVP API endpoint
```

---

## Requirements

- PHP **7.4+** (with the `json` extension, bundled by default)
- Apache or Nginx web server
- The `data/` directory must be **writable** by the web server process
- Browser internet access for Google Fonts and CDN scripts

---

## Quick Start

**1. Upload** the `invitation/` folder to your web server's public HTML root.

**2. Make `data/` writable:**

```bash
chmod 755 data/
```

**3. Set the baby's name** in `index.php`:

```php
$babyName = "Your Baby's Name";   // ← change this
```

**4. Populate the guest list** in `data/invitee.json` (see [Managing the Guest List](#managing-the-guest-list)).

**5. Open `index.php`** in a browser and test a login using a code from the guest list.

---

## Configuration

### Baby Name

The only required change. Edit the top of `index.php`:

```php
$babyName = "Baby Name";
```

This propagates automatically to every slide, the page title, and the printable PDF card.

### Event Details

Date, time, church, and reception venue appear in **two places** — update both to keep them in sync:

- **Slide 4** (`s-venue`) — the `venue-grid` div in `index.php`
- **Printable card** — the `pi-grid` block further down in the same file

### Dress Code

Edit the `pi-dresscode` block in `index.php`. Each colour swatch is a `div` with an inline `background` hex value.

### Gift Suggestions

Edit the two `gc` (gift card) divs in Slide 5 (`s-gifts`). The `gc-img` div uses an Unsplash URL; replace with a local
image path if needed.

### Colours & Fonts

CSS custom properties are defined in `:root` inside `app.css`. Update the palette tokens there (e.g. `--blue-dk`,
`--gold-lt`) to retheme the entire deck at once.

---

## Managing the Guest List

Edit `data/invitee.json`. Each entry must follow this structure:

```json
{
  "firstName": "Maria",
  "lastName": "Santos",
  "type": "GUEST",
  "code": "4827"
}
```

| Field       | Description                                                  |
| ----------- | ------------------------------------------------------------ |
| `firstName` | First name — case-insensitive during login                   |
| `lastName`  | Last name — case-insensitive during login                    |
| `type`      | `GUEST` or `GOD_PARENT` — controls which slide flow is shown |
| `code`      | Unique 4-digit numeric string (e.g. `"4827"`)                |

> **Tip:** Generate codes with a spreadsheet formula like `=TEXT(RANDBETWEEN(1000,9999),"0000")`. Share each code
> privately with the invitee.

---

## Slide Flows

After login, the app routes users into one of three ordered slide sequences:

| #   | Slide ID      | Shown To                       | Description                  |
| --- | ------------- | ------------------------------ | ---------------------------- |
| 1   | `s-login`     | Everyone                       | Login form                   |
| 2   | `s-welcome`   | Everyone                       | Personalised welcome         |
| 3   | `s-story`     | Everyone                       | Baptism narrative            |
| 4   | `s-venue`     | Everyone                       | Date, time, venue            |
| 5   | `s-gifts`     | Everyone                       | Gift suggestions             |
| 6   | `s-godparent` | GOD_PARENT (not yet responded) | Yes / Decline question       |
| 7   | `s-response`  | GOD_PARENT                     | Confirmation of their answer |
| 8   | `s-thankyou`  | GUEST                          | Thank-you + Save as PDF      |

### Navigation

| Method        | Action                                                                    |
| ------------- | ------------------------------------------------------------------------- |
| Arrow buttons | `←` prev / `→` next (shown in the bottom nav bar)                         |
| Keyboard      | `ArrowRight` / `ArrowDown` to advance; `ArrowLeft` / `ArrowUp` to go back |
| Touch swipe   | Swipe left to advance, right to go back (threshold: 48 px)                |

> The Next button is **disabled** on the godparent question slide to force an explicit choice.

---

## Godparent RSVP

### Flow

1. Godparent logs in → app **checks** `save_response.php` for a prior response
2. **Already responded** → skip the question; show `s-response` with an "already responded" notice
3. **Not yet responded** → show `s-godparent` question slide
4. On button tap → **POST** to `save_response.php` with `{ firstName, lastName, accepted }`
5. `s-response` renders with personalised text and a Save as PDF button

### API Reference — `save_response.php`

#### `GET` — Check existing response

```
GET save_response.php?firstName={first}&lastName={last}
```

**Response:**

```json
{
  "found": true,
  "entry": {
    "firstName": "Ramon",
    "lastName": "Flores",
    "accepted": true,
    "respondedAt": "2025-08-10T10:00:00+08:00"
  }
}
```

#### `POST` — Save a response

```
POST save_response.php
Content-Type: application/json
```

**Body:**

```json
{ "firstName": "Ramon", "lastName": "Flores", "accepted": true }
```

**Response:**

```json
{ "success": true }
```

> If the person has already responded, their record is **overwritten** with the new answer and an updated `respondedAt`
> timestamp.

### Reading Responses

All godparent RSVPs are stored in `data/final_god_parent.json`:

```json
[
  {
    "firstName": "Angelo",
    "lastName": "Villanueva",
    "accepted": true,
    "respondedAt": "2025-08-10T10:22:00+08:00"
  }
]
```

---

## PDF Invitation Card

The **Save as PDF** button (on both the guest thank-you slide and the godparent response slide) calls
`downloadInvitation()` in `app.js`, which:

1. Populates the hidden `#print-invitation` div with the guest's name and role
2. Clones and appends it off-screen for capture
3. Rasterises it at 2× scale using **html2canvas**
4. Embeds the image in a **jsPDF** document sized to match
5. Triggers a browser download: `{FirstName}_{LastName}_Invitation.pdf`

To customise the card layout, edit the `#print-invitation` block in `index.php` and the `pi-*` CSS classes in `app.css`.

> **Note:** If running without internet access, replace Unsplash image URLs with locally hosted images — html2canvas
> requires CORS-accessible images to render correctly.

---

## Troubleshooting

| Problem                     | Solution                                                                                                        |
| --------------------------- | --------------------------------------------------------------------------------------------------------------- |
| Login always fails          | Check that `data/invitee.json` is accessible. Open the browser console and look for a 404 on the fetch request. |
| Godparent RSVP not saving   | Ensure `data/` is writable (`chmod 755 data/`). Check the PHP error log for permission errors.                  |
| PDF is blank or cropped     | Replace Unsplash URLs with locally hosted images if running without internet access.                            |
| Slides appear out of order  | Confirm `type` in `invitee.json` is exactly `GUEST` or `GOD_PARENT` (uppercase).                                |
| Baby name shows "Baby Name" | Update `$babyName` in `index.php` and clear the browser cache.                                                  |
| Swipe not working           | Check for `event.stopPropagation()` calls in any custom JS that may be consuming touch events.                  |

---

## Customisation

### Adding More Slides

1. Add a `div.slide` with a unique `id` and optional `data-chapter` attribute in `index.php`
2. Register the ID in the appropriate order array (`GUEST_ORDER` or `GP_ORDER`) in `app.js`

### Hosting Without PHP

For static hosting, replace the `fetch("data/invitee.json")` call with inline JSON and remove the `save_response.php`
calls. The PDF export remains fully client-side.

### Extending the RSVP Form

Add fields to the `s-godparent` slide → pass the extra values in the POST body in `handleGP()` → update
`save_response.php` to persist them in the JSON record.

---

## Dependencies

All loaded via CDN — no npm install required.

| Library                                         | Version | Use                       |
| ----------------------------------------------- | ------- | ------------------------- |
| [html2canvas](https://html2canvas.hertzen.com/) | 1.4.1   | PDF screenshot capture    |
| [jsPDF](https://github.com/parallax/jsPDF)      | 2.5.1   | PDF generation            |
| [Google Fonts](https://fonts.google.com/)       | —       | Playfair Display, DM Sans |

---

_With love, for every sacred beginning. ✦_
