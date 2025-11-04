# Cities Module

A comprehensive module for managing cities data with full CRUD functionality and RESTful API.

## Features

### Web Interface (AJAX-based)
- ✅ List view with search and filtering
- ✅ Create new cities
- ✅ Edit existing cities
- ✅ Delete cities
- ✅ Active/Inactive status toggle
- ✅ Admin permission checks

### RESTful API
- ✅ GET all cities with filtering
- ✅ GET single city by ID
- ✅ POST create new city
- ✅ PUT update existing city
- ✅ DELETE city
- ✅ GET statistics
- ✅ GET countries list
- ✅ OpenAPI/Swagger annotations
- ✅ Admin permission checks for write operations

## File Structure

```
core2/mod/cities/
├── Controller.php              # Main controller with admin checks
├── ModAjax.php                 # AJAX handler for web interface
├── ModCitiesApi.php           # RESTful API controller (NEW)
├── Model/
│   └── Cities.php             # Database model
├── classes/
│   └── Cities.php             # CRUD business logic
├── conf.ini                   # Module configuration
├── install.sql                # Database schema
├── uninstall.sql              # Cleanup script
├── API_DOCUMENTATION.md       # Complete API documentation (NEW)
├── test_api.sh                # API test script (NEW)
└── README.md                  # This file (NEW)
```

## Database Schema

**Table:** `mod_cities`

| Column | Type | Description |
|--------|------|-------------|
| id | int(11) | Primary key, auto-increment |
| name | varchar(255) | City name (required) |
| country | varchar(100) | Country name |
| region | varchar(100) | Region/state name |
| population | int(11) | Population count |
| is_active_sw | enum('Y','N') | Active status |
| lastuser | int(11) | Last user who modified the record |

## Installation

1. The module should be installed through the Core2 module management system
2. The database table will be created automatically using `install.sql`
3. Access the module at: `index.php?module=cities`

## Web Interface Usage

### Accessing the Module
Navigate to: `index.php?module=cities`

**Requirements:**
- User must be logged in
- User must have admin privileges (`$auth->ADMIN = true`)

### Features
1. **List View**: Displays all cities with search functionality
   - Search by: name, country, region
   - Color-coded inactive cities (yellow background)
   
2. **Create City**: Click "Add" button
   - Required: City name
   - Optional: Country, Region, Population
   - Active/Inactive toggle

3. **Edit City**: Click on any city row
   - Modify any field
   - Toggle active status

4. **Delete City**: Select cities and click delete
   - Confirmation required
   - Permanent deletion

## API Usage

### Base URL
```
/api/cities
```

### Quick Examples

**Get all cities:**
```bash
curl -X GET "http://your-domain/api/cities/index"
```

**Get cities in USA:**
```bash
curl -X GET "http://your-domain/api/cities/index?country=USA"
```

**Get single city:**
```bash
curl -X GET "http://your-domain/api/cities/index/id/1"
```

**Create city (requires admin):**
```bash
curl -X POST "http://your-domain/api/cities/index" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New York",
    "country": "USA",
    "region": "New York",
    "population": 8336817,
    "is_active_sw": "Y"
  }'
```

**Update city (requires admin):**
```bash
curl -X PUT "http://your-domain/api/cities/index/id/1" \
  -H "Content-Type: application/json" \
  -d '{"population": 8400000}'
```

**Delete city (requires admin):**
```bash
curl -X DELETE "http://your-domain/api/cities/index/id/1"
```

**Get statistics:**
```bash
curl -X GET "http://your-domain/api/cities/statistics"
```

**Get countries:**
```bash
curl -X GET "http://your-domain/api/cities/countries"
```

For complete API documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

## Testing the API

A test script is provided to test all API endpoints:

```bash
chmod +x test_api.sh
./test_api.sh
```

Edit the script to configure your base URL and authentication.

## Security

### Admin Permissions
The following operations require admin privileges:
- Creating cities (Web & API)
- Updating cities (Web & API)
- Deleting cities (Web & API)
- Accessing the web interface

### Permission Checks
- **Controller**: `action_index()` checks `$this->auth->ADMIN`
- **AJAX Handler**: `saveCity()` checks `$this->auth->ADMIN`
- **API**: `createCity()`, `updateCity()`, `deleteCity()` check `$this->auth->ADMIN`

### Read Operations
- Getting city lists and details does NOT require admin privileges
- Statistics and countries endpoints are publicly accessible (with authentication)

## API Response Format

All API responses follow this format:

**Success:**
```json
{
  "status": "success",
  "data": { ... }
}
```

**Error:**
```json
{
  "error": "Error message"
}
```

## HTTP Status Codes

| Code | Description |
|------|-------------|
| 200  | Success |
| 201  | Created |
| 400  | Bad Request |
| 403  | Forbidden (Admin required) |
| 404  | Not Found |
| 405  | Method Not Allowed |
| 500  | Internal Server Error |

## OpenAPI/Swagger

The API includes OpenAPI 3.0 annotations for automatic documentation generation. All endpoints are tagged with `Cities` for easy organization in Swagger UI.

## Development

### Adding New API Endpoints

1. Add a new public method to `ModCitiesApi.php`:
   ```php
   public function action_myendpoint() {
       // Your code here
   }
   ```

2. Access it at: `/api/cities/myendpoint`

3. Add OpenAPI annotations for documentation

### Adding New Fields

1. Update database schema in `install.sql`
2. Update the model in `Model/Cities.php`
3. Update forms in `classes/Cities.php`
4. Update API methods in `ModCitiesApi.php`
5. Update documentation

## Troubleshooting

### API Returns 404
- Check that the module is active
- Verify the URL format: `/api/cities/action`
- Check that `ModCitiesApi.php` exists

### Access Denied (403)
- Ensure you're authenticated
- Verify admin privileges for write operations
- Check `$this->auth->ADMIN` value

### Database Errors
- Verify table exists: `mod_cities`
- Check database permissions
- Review `install.sql` for schema

## License

This module is part of the Core2 framework.

## Support

For issues and questions, please refer to the Core2 framework documentation.

