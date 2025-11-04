# Cities Module API Documentation

## Overview
The Cities module provides a RESTful API for managing cities data. All endpoints require authentication and admin privileges for write operations.

## Base URL
```
/api/cities
```

## Authentication
All API requests require authentication. The API uses the same authentication mechanism as the main application.

## Endpoints

### 1. Get All Cities
Get a list of all cities with optional filtering.

**Endpoint:** `GET /api/cities/index`

**Query Parameters:**
- `name` (optional): Filter by city name (partial match)
- `country` (optional): Filter by country (partial match)
- `region` (optional): Filter by region (partial match)
- `is_active` (optional): Filter by active status (`Y` or `N`)

**Example Request:**
```bash
curl -X GET "http://your-domain/api/cities/index?country=USA&is_active=Y"
```

**Example Response:**
```json
{
  "status": "success",
  "data": [
    {
      "id": "1",
      "name": "New York",
      "country": "USA",
      "region": "New York",
      "population": "8336817",
      "is_active_sw": "Y"
    },
    {
      "id": "2",
      "name": "Los Angeles",
      "country": "USA",
      "region": "California",
      "population": "3979576",
      "is_active_sw": "Y"
    }
  ]
}
```

---

### 2. Get Single City
Get details of a specific city by ID.

**Endpoint:** `GET /api/cities/index/id/{id}`

**Path Parameters:**
- `id` (required): City ID

**Example Request:**
```bash
curl -X GET "http://your-domain/api/cities/index/id/1"
```

**Example Response:**
```json
{
  "status": "success",
  "data": {
    "id": "1",
    "name": "New York",
    "country": "USA",
    "region": "New York",
    "population": "8336817",
    "is_active_sw": "Y"
  }
}
```

**Error Response (404):**
```json
{
  "error": "City not found"
}
```

---

### 3. Create City
Create a new city. **Requires admin privileges.**

**Endpoint:** `POST /api/cities/index`

**Request Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "Chicago",
  "country": "USA",
  "region": "Illinois",
  "population": 2693976,
  "is_active_sw": "Y"
}
```

**Required Fields:**
- `name`: City name (required)

**Optional Fields:**
- `country`: Country name
- `region`: Region name
- `population`: Population (integer)
- `is_active_sw`: Active status (`Y` or `N`, default: `Y`)

**Example Request:**
```bash
curl -X POST "http://your-domain/api/cities/index" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Chicago",
    "country": "USA",
    "region": "Illinois",
    "population": 2693976,
    "is_active_sw": "Y"
  }'
```

**Success Response (201):**
```json
{
  "status": "success",
  "message": "City created successfully",
  "id": 3
}
```

**Error Response (403):**
```json
{
  "error": "Access denied"
}
```

**Error Response (400):**
```json
{
  "error": "City name is required"
}
```

---

### 4. Update City
Update an existing city. **Requires admin privileges.**

**Endpoint:** `PUT /api/cities/index/id/{id}`

**Path Parameters:**
- `id` (required): City ID

**Request Headers:**
```
Content-Type: application/json
```

**Request Body:**
All fields are optional. Only include fields you want to update.
```json
{
  "name": "Chicago",
  "country": "USA",
  "region": "Illinois",
  "population": 2700000,
  "is_active_sw": "Y"
}
```

**Example Request:**
```bash
curl -X PUT "http://your-domain/api/cities/index/id/3" \
  -H "Content-Type: application/json" \
  -d '{
    "population": 2700000
  }'
```

**Success Response (200):**
```json
{
  "status": "success",
  "message": "City updated successfully"
}
```

**Error Response (404):**
```json
{
  "error": "City not found"
}
```

**Error Response (403):**
```json
{
  "error": "Access denied"
}
```

---

### 5. Delete City
Delete a city. **Requires admin privileges.**

**Endpoint:** `DELETE /api/cities/index/id/{id}`

**Path Parameters:**
- `id` (required): City ID

**Example Request:**
```bash
curl -X DELETE "http://your-domain/api/cities/index/id/3"
```

**Success Response (200):**
```json
{
  "status": "success",
  "message": "City deleted successfully"
}
```

**Error Response (404):**
```json
{
  "error": "City not found"
}
```

**Error Response (403):**
```json
{
  "error": "Access denied"
}
```

---

### 6. Get Statistics
Get statistics about cities.

**Endpoint:** `GET /api/cities/statistics`

**Example Request:**
```bash
curl -X GET "http://your-domain/api/cities/statistics"
```

**Example Response:**
```json
{
  "status": "success",
  "data": {
    "total_cities": "150",
    "active_cities": "145",
    "inactive_cities": "5",
    "total_countries": "25",
    "total_population": "500000000"
  }
}
```

---

### 7. Get Countries
Get a list of countries with city counts and total population.

**Endpoint:** `GET /api/cities/countries`

**Example Request:**
```bash
curl -X GET "http://your-domain/api/cities/countries"
```

**Example Response:**
```json
{
  "status": "success",
  "data": [
    {
      "country": "USA",
      "city_count": "50",
      "total_population": "100000000"
    },
    {
      "country": "Canada",
      "city_count": "20",
      "total_population": "15000000"
    }
  ]
}
```

---

## Error Codes

| Code | Description |
|------|-------------|
| 200  | Success |
| 201  | Created |
| 400  | Bad Request - Invalid input |
| 403  | Forbidden - Access denied (admin privileges required) |
| 404  | Not Found - Resource not found |
| 405  | Method Not Allowed |
| 500  | Internal Server Error |

## Notes

1. **Admin Privileges**: Create, Update, and Delete operations require admin privileges (`$auth->ADMIN = true`)
2. **Content Type**: All POST and PUT requests must include `Content-Type: application/json` header
3. **Response Format**: All responses are in JSON format
4. **Filtering**: The GET list endpoint supports multiple filters that can be combined
5. **Population**: Population values are stored and returned as integers

## OpenAPI/Swagger Documentation

The API includes OpenAPI annotations for automatic documentation generation. The endpoints are tagged with `Cities` for easy grouping in Swagger UI.

