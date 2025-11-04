#!/bin/bash

# Cities API Test Script
# This script demonstrates how to use the Cities API

# Configuration
BASE_URL="http://localhost/api/cities"
# Add your authentication credentials here if needed
# AUTH_HEADER="Authorization: Bearer YOUR_TOKEN"

echo "========================================="
echo "Cities Module API Test Script"
echo "========================================="
echo ""

# Test 1: Get all cities
echo "1. Testing GET all cities..."
curl -X GET "${BASE_URL}/index" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 2: Get all cities with filter
echo "2. Testing GET cities with country filter..."
curl -X GET "${BASE_URL}/index?country=USA" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 3: Create a new city
echo "3. Testing POST - Create new city..."
curl -X POST "${BASE_URL}/index" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test City",
    "country": "Test Country",
    "region": "Test Region",
    "population": 1000000,
    "is_active_sw": "Y"
  }' \
  -w "\nHTTP Status: %{http_code}\n\n"

# Note: Save the returned ID for the next tests
# For this example, we'll use ID 1
CITY_ID=1

# Test 4: Get single city
echo "4. Testing GET single city (ID: ${CITY_ID})..."
curl -X GET "${BASE_URL}/index/id/${CITY_ID}" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 5: Update city
echo "5. Testing PUT - Update city (ID: ${CITY_ID})..."
curl -X PUT "${BASE_URL}/index/id/${CITY_ID}" \
  -H "Content-Type: application/json" \
  -d '{
    "population": 1500000,
    "is_active_sw": "Y"
  }' \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 6: Get statistics
echo "6. Testing GET statistics..."
curl -X GET "${BASE_URL}/statistics" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 7: Get countries
echo "7. Testing GET countries..."
curl -X GET "${BASE_URL}/countries" \
  -H "Content-Type: application/json" \
  -w "\nHTTP Status: %{http_code}\n\n"

# Test 8: Delete city (commented out by default to avoid accidental deletion)
# echo "8. Testing DELETE city (ID: ${CITY_ID})..."
# curl -X DELETE "${BASE_URL}/index/id/${CITY_ID}" \
#   -H "Content-Type: application/json" \
#   -w "\nHTTP Status: %{http_code}\n\n"

echo "========================================="
echo "API Tests Completed"
echo "========================================="

