# FGM Studios

Webanwendung für das Musiklabel **FGM Studios** – ein digitaler Musikkatalog für Single-Releases mit Genres, Hörproben, Kaufabwicklung und geschützten Master-Downloads.

## Features
- [x] Datenbankschema & Models (`Genre`, `Release`, `Track`, `Order`, `OrderItem`, `User`)
- [x] Factories & getrennte Seeder-Architektur (`DatabaseSeeder` für Admin, `CatalogSeeder` für Katalog)
- [ ] Katalog-Übersicht, Genre-Filter & Detailansichten
- [ ] Audio-Player für Hörproben
- [ ] Warenkorb & Checkout-Prozess für Single-Releases
- [ ] Zahlungsabwicklung via Stripe (inkl. Bestell- & Positionsstatus in `orders` / `order_items`)
- [ ] Geschützter Download für Master-Dateien nach erfolgreichem Kauf

## Tech-Stack
- **Backend:** PHP / Laravel
- **Datenbank:** SQLite (lokal entwickelt & geprüft mit TablePlus)
- **Frontend / Build:** Blade, TypeScript, Vite
- **Payment (geplant):** Stripe

## Lokales Setup (für einen frischen Klon)
1. Abhängigkeiten installieren:
   ```bash
   composer install
   npm install