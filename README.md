# FGM Studios

Laravel-Webanwendung für das Musiklabel **FGM Studios** – Katalog, Single-Releases, Hörproben und geschützte Master-Downloads.

## Aktueller Stand
- Migrationen & Models (`Genre`, `Release`, `Track`, `Order`, `OrderItem`, `User`)
- Factories (`GenreFactory`, `ReleaseFactory`, `TrackFactory`)
- Getrennte Seeder:
  - `DatabaseSeeder` (Admin-Benutzer)
  - `CatalogSeeder` (Genres, Single-Releases & Tracks, standardmäßig 15)

## Lokales Setup

1. Abhängigkeiten installieren:
   ```bash
   composer install
   npm install