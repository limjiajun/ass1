# Assignment 1: Geospatial API

A RESTful API built with PHP and PostgreSQL for managing city, locality, and parcel geospatial data with GeoJSON support.

## Overview

This project provides a modular API architecture for CRUD operations on geospatial datasets. It supports three main resource types:
- **Cities** (`LY_MK7_MK8`) - City/Mukah District layer data
- **Localities** - Locality zone information
- **Parcels** - Parcel polygon datasets

The API returns standardized JSON responses and supports geometry data as GeoJSON through PostGIS integration.

## Project Structure

```
ass1/
├── api/
│   ├── index.php                 # Main API entry point and request router
│   ├── config/
│   │   └── database.php          # Environment-based database credentials
│   └── src/
│       ├── Database.php          # PDO PostgreSQL singleton connection
│       ├── Response.php          # Standardized JSON response formatter
│       ├── Validator.php         # Input validation and sanitization
│       ├── CityHandler.php       # CRUD operations for city dataset
│       ├── LocalityHandler.php   # CRUD operations for locality dataset
│       └── ParcelHandler.php     # CRUD operations for parcel polygon dataset
├── api_tester.php                # Web-based API testing interface
└── README.md                      # This file
```

## Architecture

### Core Components

| Component | Purpose |
|-----------|---------|
| **index.php** | RESTful router that dispatches requests to appropriate handlers based on HTTP method and resource type |
| **Database.php** | Singleton PDO wrapper for PostgreSQL connections with consistent error handling |
| **Response.php** | Standardized JSON response formatter with CORS headers |
| **Validator.php** | Input validation and sanitization utilities |
| **Handlers** | Resource-specific CRUD operation implementations |

## API Endpoints

### Cities Resource
```
GET    /api/city              # List all cities (paginated, filterable)
GET    /api/city/{id}         # Retrieve single city record
POST   /api/city              # Create new city
PUT    /api/city/{id}         # Update existing city
DELETE /api/city/{id}         # Delete city record
```

### Localities Resource
```
GET    /api/locality              # List all localities (paginated, filterable)
GET    /api/locality/{id}         # Retrieve single locality record
POST   /api/locality              # Create new locality
PUT    /api/locality/{id}         # Update existing locality
DELETE /api/locality/{id}         # Delete locality record
```

### Parcels Resource
```
GET    /api/parcel              # List all parcels (paginated, filterable)
GET    /api/parcel/{id}         # Retrieve single parcel record
POST   /api/parcel              # Create new parcel
PUT    /api/parcel/{id}         # Update existing parcel
DELETE /api/parcel/{id}         # Delete parcel record
```

## Request/Response Format

### Success Response
```json
{
  "status": "success",
  "code": 200,
  "message": "OK",
  "data": { /* response data */ }
}
```

### Error Response
```json
{
  "status": "error",
  "code": 400,
  "message": "Error description",
  "details": { /* optional error details */ }
}
```

### GeoJSON Feature Response
When retrieving resources with geometry:
```json
{
  "type": "Feature",
  "geometry": { /* GeoJSON geometry object */ },
  "properties": { /* record attributes */ }
}
```

## Query Parameters

### Pagination
- `limit` (default: 50, max: 200) - Number of records to return
- `offset` (default: 0) - Number of records to skip

### Filtering
Filter by allowed columns using query parameters:
```
GET /api/city?Locality_C=value&Zone_Code=123
```

Supported filters vary by resource type. See handler classes for allowed filter columns.

## Setup

### Prerequisites
- PHP 8.0+
- PostgreSQL 10+
- PostGIS extension (for geometry support)

### Database Configuration

Edit `api/config/database.php`:
```php
return [
    'host'     => 'localhost',
    'port'     => '5432',
    'dbname'   => 'your_database',
    'user'     => 'your_user',
    'password' => 'your_password',
];
```

### Running Locally

```bash
# Using PHP built-in server
cd api
php -S localhost:8000

# API accessible at http://localhost:8000/city, etc.
```

## Usage Examples

### Get all cities with pagination
```bash
curl "http://localhost:8000/api/city?limit=10&offset=0"
```

### Get specific city
```bash
curl "http://localhost:8000/api/city/42"
```

### Create new city
```bash
curl -X POST http://localhost:8000/api/city \
  -H "Content-Type: application/json" \
  -d '{
    "Locality_C": "Downtown",
    "Zone_Code": "Z001",
    "Residential": 500,
    "Commercial": 200,
    "Vacant_Land": 100
  }'
```

### Update city
```bash
curl -X PUT http://localhost:8000/api/city/42 \
  -H "Content-Type: application/json" \
  -d '{
    "Residential": 550,
    "Commercial": 225
  }'
```

### Delete city
```bash
curl -X DELETE "http://localhost:8000/api/city/42"
```

### Geometry Support
Include geometry in create/update requests:
```bash
curl -X POST http://localhost:8000/api/parcel \
  -H "Content-Type: application/json" \
  -d '{
    "Locality_C": "Area1",
    "geometry": {
      "type": "Polygon",
      "coordinates": [[
        [100.0, 0.0], [101.0, 0.0], [101.0, 1.0], [100.0, 1.0], [100.0, 0.0]
      ]]
    }
  }'
```

## Testing

Use the included `api_tester.php` web interface for interactive API testing:
```
http://localhost:8000/api_tester.php
```

## Features

- ✅ RESTful API with standard HTTP methods
- ✅ GeoJSON/PostGIS geometry support
- ✅ Pagination and filtering
- ✅ Input validation and sanitization
- ✅ Standardized JSON responses
- ✅ CORS enabled
- ✅ Error handling with descriptive messages
- ✅ Prepared statements for SQL injection prevention
- ✅ Modular architecture for easy maintenance

## Error Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 400 | Bad request (invalid input/JSON) |
| 404 | Resource not found |
| 405 | Method not allowed |
| 422 | Validation failed |
| 500 | Server/database error |

## Development

### Adding a New Handler
1. Create a new handler class in `src/` extending the base handler pattern
2. Define `$table`, `$schema`, `$allowedFilters`, and `$writableCols` properties
3. Implement CRUD methods: `getAll()`, `getOne()`, `create()`, `update()`, `delete()`
4. Register the handler in `index.php` handlers array

## Technologies

- **Language**: PHP 8+
- **Database**: PostgreSQL with PostGIS
- **Architecture**: Singleton pattern (Database), Handler pattern (Resource management)
- **API Style**: RESTful with JSON
- **Security**: Prepared statements, input validation, CORS

## License

Assignment 1 - Educational Project

## Author

limjiajun
