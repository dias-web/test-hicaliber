# Property Search Application

A Laravel 12 + Vue.js 3 application for searching properties with filtering capabilities.

## Tech Stack

- **Backend:** PHP 8.4, Laravel 12
- **Frontend:** Vue.js 3, Element Plus
- **Database:** SQLite
- **Build:** Vite 7

## Requirements

- PHP 8.4+
- Composer
- Node.js 20.19+ (22 LTS recommended)
- npm

## Setup

```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Create SQLite database and run migrations with seed data
touch database/database.sqlite
php artisan migrate --seed

# Install frontend dependencies
npm install

# Build frontend assets
npm run build

# Start the development server
php artisan serve
```

For frontend development with hot reload:

```bash
# In a separate terminal
npm run dev
```

Then open http://localhost:8000 in your browser.

## API

### GET /api/properties

Search properties with optional filters:

| Parameter   | Type    | Description              |
|-------------|---------|--------------------------|
| `name`      | string  | Partial name match       |
| `bedrooms`  | integer | Exact match              |
| `bathrooms` | integer | Exact match              |
| `storeys`   | integer | Exact match              |
| `garages`   | integer | Exact match              |
| `price_min` | numeric | Minimum price (>=)       |
| `price_max` | numeric | Maximum price (<=)       |

All parameters are optional. Returns JSON array of matching properties.

**Examples:**

```bash
# All properties
curl http://localhost:8000/api/properties

# 4-bedroom homes
curl http://localhost:8000/api/properties?bedrooms=4

# 3-bed, 2-bath homes under $600k
curl "http://localhost:8000/api/properties?bedrooms=3&bathrooms=2&price_max=600000"

# Search by name
curl "http://localhost:8000/api/properties?name=victoria"
```

## Project Structure

```
app/
  Http/Controllers/Api/
    PropertyController.php    # API controller with search filters
  Models/
    Property.php              # Eloquent model
database/
  data/
    properties.csv            # Source CSV data (30 records)
  migrations/
    ..._create_properties_table.php
  seeders/
    PropertySeeder.php        # Reads CSV and seeds database
resources/
  js/
    app.js                    # Vue.js entry point
    components/
      PropertySearch.vue      # Search form + results table
  views/
    welcome.blade.php         # SPA entry point
routes/
  api.php                     # API routes
```

## Notes

- The CSV data is stored in `database/data/properties.csv` and loaded via the `PropertySeeder`
- The API returns clean numeric JSON data without any HTML content
- All search parameters are optional and can be combined freely
- The frontend uses Element Plus components (el-table, el-form, el-select, etc.) for a polished UI
- A loading spinner is displayed during API requests
- An empty state message appears when no results match the search criteria