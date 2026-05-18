# Assignment 1: Geospatial API Development

A comprehensive PHP-based REST API for managing geospatial data with PostgreSQL/PostGIS backend.

## Project Overview

This project implements a full-stack geospatial data management system with the following components:

1. **Database Layer**: PostgreSQL with PostGIS extension
2. **API Layer**: PHP-based REST endpoints with CRUD operations
3. **Data Integration**: CSV and Shapefile data preparation and integration
4. **Response Format**: GeoJSON-compatible spatial responses

## Key Requirements

### 1. Data Preparation & Integration
- [ ] Load CSV datasets into PostgreSQL
- [ ] Import shapefiles using PostGIS
- [ ] Correct data types (currency, numeric, date fields)
- [ ] Validate data integrity

### 2. API Design
- [ ] Define RESTful endpoints
- [ ] Design data structures aligned with datasets
- [ ] Plan spatial response formats
- [ ] Document API specifications

### 3. CRUD Implementation
- **Create**: Insert new records with validation
- **Read**: 
  - Retrieve all records
  - Fetch single record by ID
  - Filter by attributes (locality code, zone code, parcel identifier, etc.)
  - Return spatial coordinates and GeoJSON structures
- **Update**: Modify existing records with validation
- **Delete**: Safe deletion with referential integrity checks

### 4. PHP Backend
- [ ] Implement API request handlers
- [ ] Data validation layer
- [ ] Structured JSON responses
- [ ] Error handling and logging

### 5. Security & Error Handling
- [ ] Input validation (whitelist/sanitization)
- [ ] Prepared statements via PDO
- [ ] SQL injection prevention
- [ ] Clear exception responses
- [ ] Authentication/Authorization (if required)

### 6. AI-Assisted Development
- [ ] Document prompts used for development
- [ ] Capture refinement iterations
- [ ] Record vibe-based vs refinement-based prompting approaches

### 7. Testing & Validation
- [ ] Unit tests for API endpoints
- [ ] Integration tests with database
- [ ] Security vulnerability testing
- [ ] Performance testing
- [ ] Edge case validation

## Project Structure

```
ass1/
├── README.md
├── config/
│   ├── database.php
│   └── constants.php
├── src/
│   ├── Controllers/
│   │   └── APIController.php
│   ├── Models/
│   │   └── DataModel.php
│   ├── Middleware/
│   │   ├── Validation.php
│   │   └── ErrorHandler.php
│   └── Utils/
│       ├── Database.php
│       └── GeoJSON.php
├── data/
│   ├── imports/
│   │   ├── *.csv
│   │   └── *.shp
│   └── migrations/
│       └── initial_schema.sql
├── tests/
│   ├── unit/
│   └── integration/
├── docs/
│   ├── API.md
│   ├── PROMPTS.md
│   └── DATABASE.md
├── public/
│   └── index.php
├── .gitignore
└── composer.json

```

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: PostgreSQL 12+ with PostGIS extension
- **API Format**: REST with JSON/GeoJSON responses
- **Data Formats**: CSV, Shapefiles
- **Security**: PDO prepared statements, input validation

## Getting Started

### Prerequisites
- PHP 7.4 or higher
- PostgreSQL 12+ with PostGIS extension
- Composer

### Setup Instructions
1. Clone the repository
2. Install dependencies: `composer install`
3. Configure database connection in `config/database.php`
4. Run migrations: `php migrations/run.php`
5. Load sample data: `php scripts/import_data.php`
6. Start development server: `php -S localhost:8000`

## API Endpoints (Example Structure)

### Base URL
```
http://localhost:8000/api/v1
```

### Endpoints
```
GET    /records                    - List all records
GET    /records/{id}               - Get single record
GET    /records/filter             - Filter records by attributes
POST   /records                    - Create new record
PUT    /records/{id}               - Update record
DELETE /records/{id}               - Delete record
GET    /records/geometry/{id}      - Get spatial geometry
GET    /records/geojson            - Get all records as GeoJSON
```

## Response Format Example

### GeoJSON Response
```json
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "id": 1,
      "geometry": {
        "type": "Point",
        "coordinates": [103.8198, 1.3521]
      },
      "properties": {
        "locality_code": "LOCAL001",
        "zone_code": "Z001",
        "parcel_id": "PARCEL001",
        "name": "Sample Parcel",
        "area": 1500.50
      }
    }
  ]
}
```

## Error Handling

All API responses follow a consistent error format:

```json
{
  "success": false,
  "error": "Error message",
  "code": 400,
  "timestamp": "2026-05-18T16:50:15Z"
}
```

## Documentation

- **API Documentation**: See [docs/API.md](docs/API.md)
- **Database Schema**: See [docs/DATABASE.md](docs/DATABASE.md)
- **AI Prompts Used**: See [docs/PROMPTS.md](docs/PROMPTS.md)

## Author

limjiajun

## Status

🚀 In Development - Phase 1: Project Setup and Planning
