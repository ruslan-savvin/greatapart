**English** | [Українська](README.uk.md)

# GreatApart

A full-featured apartment rental, booking management, and property administration system. GreatApart combines a public booking interface with a modular administrative panel, channel manager synchronization, payment gateway processing, and multi-channel guest notifications.

## Key Features

### Public Booking & Guest Experience

- **Online Reservations:** Real-time availability checking, dynamic price calculation (based on base rates, guest counts, children age rules, cleaning fees, and length-of-stay discounts), and instant booking creation.
- **Multi-Language & Multi-Currency Support:** Dynamic interface localization (`data-translate` engine) and automatic currency conversion based on configured exchange rates.
- **Bot Protection:** Integrated Google reCAPTCHA Enterprise verification for public requests and authentication.

### Administrative Panel

- **Reservation Management:** Full lifecycle management of bookings (creating, editing, canceling with reasons), tracking balances, holds, and reservation sources.
- **Interactive Availability Calendar:** Visual multi-month calendar displaying check-ins, check-outs, active stays, daily rates, minimum stay rules, and blocked dates with bulk editing capabilities.
- **Financials, Invoicing & Payments:** Nested management of invoices and payments, support for cash and online transactions, payment holds, and PDF fiscal receipt generation/dispatch.
- **Automated & Custom Guest Messaging:** Built-in email/messenger notification engine with localized templates for booking confirmations, payment invoices, check-in instructions, welcome messages, check-out reminders, and feedback requests.
- **Apartment & Media Settings:** Granular configuration of apartment parameters (check-in/out times, bed linen change intervals, free cancellation windows, pricing rules, discounts) and gallery management with automated WebP resizing and localized `alt` tags.
- **System & Reference Management:** Management of currencies, languages, users, scheduled background tasks, and system logs.

### External Integrations

- **Channel Manager (Beds24):** Two-way synchronization of bookings, availability, and rates with platforms like Booking.com and Airbnb.
- **Payment Gateway (WayForPay):** Online invoice generation, payment processing, hold management, and fiscalization callbacks.
- **Messengers (WhatsApp Telegram Viber):** Webhook handlers and bot notifications for staff and guests.

## Screenshots

<details>
<summary><b>Guest Booking Interface (Desktop & Mobile)</b> — <i>click to expand</i></summary>
<br>

|                                         Desktop View                                         |                                         Mobile Calendar                                         |                                    Mobile Booking Form                                     |
| :------------------------------------------------------------------------------------------: | :---------------------------------------------------------------------------------------------: | :----------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/booking-desktop.png" alt="Desktop Booking Interface" width="460"> | <img src="docs/screenshots/booking-mobile-calendar.png" alt="Mobile Calendar View" width="210"> | <img src="docs/screenshots/booking-mobile-form.png" alt="Mobile Booking Form" width="210"> |

</details>

<details>
<summary><b>Administrative Panel — Financials, Invoicing & Payments</b> — <i>click to expand</i></summary>
<br>

|                                       Invoice Configuration                                        |                                    Payment Type Selection                                    |                                    Nested Invoices & Transactions                                     |
| :------------------------------------------------------------------------------------------------: | :------------------------------------------------------------------------------------------: | :---------------------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/admin-invoice-modal.png" alt="Invoice Configuration Modal" width="300"> | <img src="docs/screenshots/admin-payment-type.png" alt="Payment Type Selection" width="300"> | <img src="docs/screenshots/admin-payments-nested.png" alt="Nested Invoices and Payments" width="300"> |

</details>

<details>
<summary><b>Administrative Panel — Calendar & Apartment Settings</b> — <i>click to expand</i></summary>
<br>

|                                    Bulk Calendar Management                                     |                                            Apartment Rules & Pricing                                             |
| :---------------------------------------------------------------------------------------------: | :--------------------------------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/admin-calendar-bulk.png" alt="Bulk Calendar Management" width="230"> | <img src="docs/screenshots/admin-apartment-settings.png" alt="Apartment Rules and Pricing Settings" width="520"> |

</details>

<details>
<summary><b>Administrative Panel — Media Gallery & System References</b> — <i>click to expand</i></summary>
<br>

|                                     Media & WebP Gallery Manager                                      |                         System References (Currencies, Languages, Users)                         |
| :---------------------------------------------------------------------------------------------------: | :----------------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/admin-media-gallery.png" alt="Media and WebP Gallery Manager" width="420"> | <img src="docs/screenshots/admin-references.png" alt="System References Management" width="420"> |

</details>

<details>
<summary><b>Automated Guest Notifications — Email & PDF Booking Confirmation</b> — <i>click to expand</i></summary>
<br>

|                                      Guest Booking Confirmation                                      |                                            Admin Email Templates                                            |
| :--------------------------------------------------------------------------------------------------: | :---------------------------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/booking-success-modal.png" alt="Guest Booking Success Modal" width="380"> | <img src="docs/screenshots/admin-email-templates.png" alt="Admin Email Notification Templates" width="460"> |

|                                         Email Header & Preview                                         |                                         Stay & Guest Details                                         |                                         Cost Breakdown & Messengers                                         |
| :----------------------------------------------------------------------------------------------------: | :--------------------------------------------------------------------------------------------------: | :---------------------------------------------------------------------------------------------------------: |
| <img src="docs/screenshots/email-confirmation-header.png" alt="Email Confirmation Header" width="280"> | <img src="docs/screenshots/email-confirmation-details.png" alt="Stay and Guest Details" width="280"> | <img src="docs/screenshots/email-confirmation-pricing.png" alt="Cost Breakdown and Messengers" width="280"> |

📄 **[View generated PDF confirmation sample (`confirmation.pdf`)](docs/screenshots/confirmation.pdf)**

</details>

## Architecture & Project Structure

### System Data Flow

```mermaid
graph TD
    OTA[Booking.com & Airbnb]
    Beds24[Beds24 Channel Manager]
    WayForPay[WayForPay Payment Gateway]
    Server[Server Core - PHP Backend]
    ClientUI[Guest Booking Interface]
    AdminUI[Admin Panel Interface]
    Notify[Client Notifications: WhatsApp, Telegram, Viber, Email]

    OTA <--> Beds24
    Beds24 <--> Server
    WayForPay <--> Server
    Server <--> ClientUI
    Server <--> AdminUI
    Server --> Notify
```

### Directory Overview

The project is built with **PHP** on the backend and **Vanilla ES6+ JavaScript** on the frontend, utilizing a custom data-gateway architecture.

- **`index.php` / `booking.php` / `admin.php` / `viber.php`** — Entry points for the public website, booking flow, administrative dashboard, and Viber webhook.
- **`src/` (Backend Core):**
  - `GatewayPublicData.php` & `GatewayAuthorizedData.php` — Unified API gateways routing public and authenticated frontend requests.
  - `Authorization.php` — Two-step OTP/email authentication with reCAPTCHA Enterprise validation.
  - `BookingManager.php` — Core reservation logic, pricing calculations, invoice generation, and PDF receipt handling.
  - `Bed24.php` — Integration client for Beds24 channel manager.
  - `WayForPay.php` — Payment processing, holds, and webhook signature verification.
  - `MessengerBotHandler.php` — Telegram and Viber bot communication handler.
  - `Localization.php` — Server-side translation and template rendering engine.
- **`js/` (Frontend Modules):**
  - `js/common/` — Reusable UI and core utilities (`ApiClient.js`, `DynamicForm.js`, `TableManagement.js`, `ModalWindow.js`, `Localization.js`).
  - `js/admin/` — Administrative views (`Authorization.js`, `BookingCalendar.js`, `BookingSettings.js`, `ReservationTableManager.js`, `Image.js`, `Reference.js`, `SystemManager.js`).
- **`config/` & `deploy/`** — Environment configurations and deployment scripts.
- **`css/` & `images/`** — Stylesheets and apartment media assets (including WebP gallery storage).

## Installation & Deployment

A step-by-step guide for deploying **GreatApart** on a clean Ubuntu/Debian server (Apache, MySQL, PHP, Composer, Headless Chrome, SSL, and initial admin setup) is available in the [docs/INSTALL.md](docs/INSTALL.md) file.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
