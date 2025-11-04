# Cities Module - Quick Reference Card

## 🌐 Web Interface

**URL:** `index.php?module=cities`  
**Access:** Admin only (`$auth->ADMIN = true`)

| Action | How To |
|--------|--------|
| View cities | Navigate to module URL |
| Search | Use search fields at top of list |
| Create | Click "Add" button |
| Edit | Click on city row |
| Delete | Select cities → Delete button |
| Toggle status | Click active/inactive switch |

---

## 🔌 REST API Endpoints

**Base URL:** `/api/cities`

### Read Operations (No admin required)

```bash
# Get all cities
GET /api/cities/index

# Get all cities with filters
GET /api/cities/index?country=USA&is_active=Y

# Get single city
GET /api/cities/index/id/1

# Get statistics
GET /api/cities/statistics

# Get countries
GET /api/cities/countries
```

### Write Operations (🔒 Admin required)

```bash
# Create city
POST /api/cities/index
Content-Type: application/json
{
  "name": "New York",
  "country": "USA",
  "region": "New York",
  "population": 8336817,
  "is_active_sw": "Y"
}

# Update city
PUT /api/cities/index/id/1
Content-Type: application/json
{
  "population": 8400000
}

# Delete city
DELETE /api/cities/index/id/1
```

---

## 📊 Response Format

### Success Response
```json
{
  "status": "success",
  "data": { ... }
}
```

### Error Response
```json
{
  "error": "Error message"
}
```

---

## 🔑 HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK |
| 201 | Created |
| 400 | Bad Request |
| 403 | Forbidden (Admin required) |
| 404 | Not Found |
| 405 | Method Not Allowed |
| 500 | Server Error |

---

## 🗃️ Database Fields

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| id | int | Auto | Primary key |
| name | varchar(255) | ✅ Yes | City name |
| country | varchar(100) | No | Country name |
| region | varchar(100) | No | Region/state |
| population | int | No | Population count |
| is_active_sw | enum('Y','N') | No | Active status (default: Y) |
| lastuser | int | Auto | Last modifier |

---

## 🔒 Security

### Admin Required For:
- ✅ Web interface access
- ✅ Creating cities (Web & API)
- ✅ Updating cities (Web & API)
- ✅ Deleting cities (Web & API)

### Public Access (with auth):
- ✅ Reading city lists
- ✅ Getting city details
- ✅ Statistics
- ✅ Countries list

---

## 🧪 Quick Test

```bash
# Test GET
curl http://localhost/api/cities/index

# Test POST (requires admin)
curl -X POST http://localhost/api/cities/index \
  -H "Content-Type: application/json" \
  -d '{"name":"Test City","country":"USA"}'

# Test PUT (requires admin)
curl -X PUT http://localhost/api/cities/index/id/1 \
  -H "Content-Type: application/json" \
  -d '{"population":1000000}'

# Test DELETE (requires admin)
curl -X DELETE http://localhost/api/cities/index/id/1
```

---

## 📁 File Structure

```
core2/mod/cities/
├── Controller.php          # Web interface
├── ModAjax.php            # AJAX handler
├── ModCitiesApi.php       # REST API ⭐ NEW
├── Model/Cities.php       # Database model
├── classes/Cities.php     # Business logic
├── API_DOCUMENTATION.md   # Full API docs ⭐ NEW
├── README.md              # Module overview ⭐ NEW
├── QUICK_REFERENCE.md     # This file ⭐ NEW
└── test_api.sh           # Test script ⭐ NEW
```

---

## 🚀 Common Use Cases

### 1. Get all US cities
```bash
curl "http://localhost/api/cities/index?country=USA"
```

### 2. Get only active cities
```bash
curl "http://localhost/api/cities/index?is_active=Y"
```

### 3. Search by name
```bash
curl "http://localhost/api/cities/index?name=New"
```

### 4. Create and activate
```bash
curl -X POST http://localhost/api/cities/index \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Chicago",
    "country": "USA",
    "population": 2700000,
    "is_active_sw": "Y"
  }'
```

### 5. Deactivate city
```bash
curl -X PUT http://localhost/api/cities/index/id/5 \
  -H "Content-Type: application/json" \
  -d '{"is_active_sw": "N"}'
```

### 6. Get city count by country
```bash
curl "http://localhost/api/cities/countries"
```

---

## 💡 Tips

1. **Always set Content-Type** for POST/PUT requests
2. **Check HTTP status codes** for error handling
3. **Use filters** to reduce response size
4. **Admin auth required** for write operations
5. **Test with test_api.sh** before integration
6. **Check API_DOCUMENTATION.md** for details

---

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| 404 Not Found | Check module is active, verify URL |
| 403 Forbidden | Ensure admin privileges |
| 400 Bad Request | Validate JSON, check required fields |
| 500 Server Error | Check logs, verify database connection |

---

## 📚 Documentation Files

- **README.md** - Module overview and features
- **API_DOCUMENTATION.md** - Complete API reference
- **QUICK_REFERENCE.md** - This quick reference
- **test_api.sh** - Automated test script

---

**Need more details?** See [API_DOCUMENTATION.md](API_DOCUMENTATION.md)

