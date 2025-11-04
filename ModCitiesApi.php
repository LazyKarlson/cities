<?php
require_once __DIR__ . '/../../inc/classes/CommonApi.php';

use OpenApi\Attributes as OAT;

/**
 * Cities Module API
 * @property \Core2\Mod\Cities\Model\Cities $dataCities
 */
class ModCitiesApi extends CommonApi
{
    /**
     * Index action - handles CRUD operations
     * @return array|bool|string
     * @throws Exception
     */
    public function action_index()
    {
        $params = $this->route['params'];
        
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                if (!empty($params['id'])) {
                    return $this->getCity((int)$params['id']);
                } else {
                    return $this->getCities();
                }

            case 'POST':
                return $this->createCity($this->getInputBody());

            case 'PUT':
                if (empty($params['id'])) {
                    throw new Exception('City ID is required', 400);
                }
                return $this->updateCity((int)$params['id'], $this->getInputBody());

            case 'DELETE':
                if (empty($params['id'])) {
                    throw new Exception('City ID is required', 400);
                }
                return $this->deleteCity((int)$params['id']);

            default:
                throw new Exception('Method not allowed', 405);
        }
    }

    /**
     * Get list of cities
     * @return array
     * @throws Exception
     */
    #[OAT\Get(
        path: '/api/cities/index',
        operationId: 'getCities',
        summary: 'Get list of all cities',
        tags: ['Cities'],
        parameters: [
            new OAT\Parameter(
                name: 'name',
                description: 'Filter by city name',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'string')
            ),
            new OAT\Parameter(
                name: 'country',
                description: 'Filter by country',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'string')
            ),
            new OAT\Parameter(
                name: 'is_active',
                description: 'Filter by active status (Y/N)',
                in: 'query',
                required: false,
                schema: new OAT\Schema(type: 'string', enum: ['Y', 'N'])
            )
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'List of cities',
                content: new OAT\JsonContent(
                    type: 'array',
                    items: new OAT\Items(
                        properties: [
                            new OAT\Property(property: 'id', type: 'integer'),
                            new OAT\Property(property: 'name', type: 'string'),
                            new OAT\Property(property: 'country', type: 'string'),
                            new OAT\Property(property: 'region', type: 'string'),
                            new OAT\Property(property: 'population', type: 'integer'),
                            new OAT\Property(property: 'is_active_sw', type: 'string')
                        ]
                    )
                )
            )
        ]
    )]
    private function getCities(): array
    {
        $where = [];
        $bind = [];

        // Apply filters from query parameters
        if (!empty($this->route['query']['name'])) {
            $where[] = 'name LIKE ?';
            $bind[] = '%' . $this->route['query']['name'] . '%';
        }

        if (!empty($this->route['query']['country'])) {
            $where[] = 'country LIKE ?';
            $bind[] = '%' . $this->route['query']['country'] . '%';
        }

        if (!empty($this->route['query']['region'])) {
            $where[] = 'region LIKE ?';
            $bind[] = '%' . $this->route['query']['region'] . '%';
        }

        if (!empty($this->route['query']['is_active'])) {
            $where[] = 'is_active_sw = ?';
            $bind[] = $this->route['query']['is_active'];
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $sql = "
            SELECT id,
                   name,
                   country,
                   region,
                   population,
                   is_active_sw
            FROM mod_cities
            {$whereClause}
            ORDER BY name
        ";

        $cities = $this->db->fetchAll($sql, $bind);

        return [
            'status' => 'success',
            'data' => $cities
        ];
    }

    /**
     * Get single city by ID
     * @param int $id
     * @return array
     * @throws Exception
     */
    #[OAT\Get(
        path: '/api/cities/index/id/{id}',
        operationId: 'getCity',
        summary: 'Get city by ID',
        tags: ['Cities'],
        parameters: [
            new OAT\Parameter(
                name: 'id',
                description: 'City ID',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer')
            )
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'City details',
                content: new OAT\JsonContent(
                    properties: [
                        new OAT\Property(property: 'status', type: 'string'),
                        new OAT\Property(
                            property: 'data',
                            properties: [
                                new OAT\Property(property: 'id', type: 'integer'),
                                new OAT\Property(property: 'name', type: 'string'),
                                new OAT\Property(property: 'country', type: 'string'),
                                new OAT\Property(property: 'region', type: 'string'),
                                new OAT\Property(property: 'population', type: 'integer'),
                                new OAT\Property(property: 'is_active_sw', type: 'string')
                            ],
                            type: 'object'
                        )
                    ]
                )
            ),
            new OAT\Response(
                response: 404,
                description: 'City not found'
            )
        ]
    )]
    private function getCity(int $id): array
    {
        $city = $this->db->fetchRow("
            SELECT id,
                   name,
                   country,
                   region,
                   population,
                   is_active_sw
            FROM mod_cities
            WHERE id = ?
        ", $id);

        if (!$city) {
            throw new Exception('City not found', 404);
        }

        return [
            'status' => 'success',
            'data' => $city
        ];
    }

    /**
     * Create new city
     * @param array $data
     * @return array
     * @throws Exception
     */
    #[OAT\Post(
        path: '/api/cities/index',
        operationId: 'createCity',
        summary: 'Create a new city',
        tags: ['Cities'],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'City data',
            content: new OAT\MediaType(
                mediaType: 'application/json',
                schema: new OAT\Schema(
                    type: 'object',
                    required: ['name'],
                    properties: [
                        new OAT\Property(property: 'name', type: 'string', description: 'City name'),
                        new OAT\Property(property: 'country', type: 'string', description: 'Country name'),
                        new OAT\Property(property: 'region', type: 'string', description: 'Region name'),
                        new OAT\Property(property: 'population', type: 'integer', description: 'Population'),
                        new OAT\Property(property: 'is_active_sw', type: 'string', enum: ['Y', 'N'], description: 'Active status')
                    ]
                )
            )
        ),
        responses: [
            new OAT\Response(
                response: 201,
                description: 'City created successfully'
            ),
            new OAT\Response(
                response: 400,
                description: 'Invalid input'
            ),
            new OAT\Response(
                response: 403,
                description: 'Access denied'
            )
        ]
    )]
    private function createCity(array $data): array
    {
        // Check admin permission
        if (!$this->auth->ADMIN) {
            throw new Exception("Access denied", 403);
        }

        // Validate required fields
        if (empty($data['name'])) {
            throw new Exception('City name is required', 400);
        }

        // Prepare data for insertion
        $insertData = [
            'name' => $data['name'],
            'country' => $data['country'] ?? null,
            'region' => $data['region'] ?? null,
            'population' => isset($data['population']) ? (int)$data['population'] : null,
            'is_active_sw' => $data['is_active_sw'] ?? 'Y',
            'lastuser' => $this->auth->ID
        ];

        try {
            $this->db->insert('mod_cities', $insertData);
            $cityId = $this->db->lastInsertId();

            return [
                'status' => 'success',
                'message' => 'City created successfully',
                'id' => $cityId
            ];
        } catch (Exception $e) {
            throw new Exception('Failed to create city: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update existing city
     * @param int $id
     * @param array $data
     * @return array
     * @throws Exception
     */
    #[OAT\Put(
        path: '/api/cities/index/id/{id}',
        operationId: 'updateCity',
        summary: 'Update an existing city',
        tags: ['Cities'],
        parameters: [
            new OAT\Parameter(
                name: 'id',
                description: 'City ID',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer')
            )
        ],
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'City data to update',
            content: new OAT\MediaType(
                mediaType: 'application/json',
                schema: new OAT\Schema(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'name', type: 'string', description: 'City name'),
                        new OAT\Property(property: 'country', type: 'string', description: 'Country name'),
                        new OAT\Property(property: 'region', type: 'string', description: 'Region name'),
                        new OAT\Property(property: 'population', type: 'integer', description: 'Population'),
                        new OAT\Property(property: 'is_active_sw', type: 'string', enum: ['Y', 'N'], description: 'Active status')
                    ]
                )
            )
        ),
        responses: [
            new OAT\Response(
                response: 200,
                description: 'City updated successfully'
            ),
            new OAT\Response(
                response: 400,
                description: 'Invalid input'
            ),
            new OAT\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OAT\Response(
                response: 404,
                description: 'City not found'
            )
        ]
    )]
    private function updateCity(int $id, array $data): array
    {
        // Check admin permission
        if (!$this->auth->ADMIN) {
            throw new Exception("Access denied", 403);
        }

        // Check if city exists
        $exists = $this->db->fetchOne("SELECT 1 FROM mod_cities WHERE id = ?", $id);
        if (!$exists) {
            throw new Exception('City not found', 404);
        }

        // Prepare data for update
        $updateData = [];

        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
        }
        if (isset($data['country'])) {
            $updateData['country'] = $data['country'];
        }
        if (isset($data['region'])) {
            $updateData['region'] = $data['region'];
        }
        if (isset($data['population'])) {
            $updateData['population'] = (int)$data['population'];
        }
        if (isset($data['is_active_sw'])) {
            $updateData['is_active_sw'] = $data['is_active_sw'];
        }

        $updateData['lastuser'] = $this->auth->ID;

        if (empty($updateData)) {
            throw new Exception('No data to update', 400);
        }

        try {
            $where = $this->db->quoteInto('id = ?', $id);
            $this->db->update('mod_cities', $updateData, $where);

            return [
                'status' => 'success',
                'message' => 'City updated successfully'
            ];
        } catch (Exception $e) {
            throw new Exception('Failed to update city: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Delete city
     * @param int $id
     * @return array
     * @throws Exception
     */
    #[OAT\Delete(
        path: '/api/cities/index/id/{id}',
        operationId: 'deleteCity',
        summary: 'Delete a city',
        tags: ['Cities'],
        parameters: [
            new OAT\Parameter(
                name: 'id',
                description: 'City ID',
                in: 'path',
                required: true,
                schema: new OAT\Schema(type: 'integer')
            )
        ],
        responses: [
            new OAT\Response(
                response: 200,
                description: 'City deleted successfully'
            ),
            new OAT\Response(
                response: 403,
                description: 'Access denied'
            ),
            new OAT\Response(
                response: 404,
                description: 'City not found'
            )
        ]
    )]
    private function deleteCity(int $id): array
    {
        // Check admin permission
        if (!$this->auth->ADMIN) {
            throw new Exception("Access denied", 403);
        }

        // Check if city exists
        $exists = $this->db->fetchOne("SELECT 1 FROM mod_cities WHERE id = ?", $id);
        if (!$exists) {
            throw new Exception('City not found', 404);
        }

        try {
            $where = $this->db->quoteInto('id = ?', $id);
            $this->db->delete('mod_cities', $where);

            return [
                'status' => 'success',
                'message' => 'City deleted successfully'
            ];
        } catch (Exception $e) {
            throw new Exception('Failed to delete city: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Statistics action - get cities statistics
     * @return array
     * @throws Exception
     */
    public function action_statistics(): array
    {
        $stats = $this->db->fetchRow("
            SELECT
                COUNT(*) as total_cities,
                COUNT(CASE WHEN is_active_sw = 'Y' THEN 1 END) as active_cities,
                COUNT(CASE WHEN is_active_sw = 'N' THEN 1 END) as inactive_cities,
                COUNT(DISTINCT country) as total_countries,
                SUM(population) as total_population
            FROM mod_cities
        ");

        return [
            'status' => 'success',
            'data' => $stats
        ];
    }

    /**
     * Countries action - get list of countries
     * @return array
     * @throws Exception
     */
    public function action_countries(): array
    {
        $countries = $this->db->fetchAll("
            SELECT
                country,
                COUNT(*) as city_count,
                SUM(population) as total_population
            FROM mod_cities
            WHERE country IS NOT NULL AND country != ''
            GROUP BY country
            ORDER BY country
        ");

        return [
            'status' => 'success',
            'data' => $countries
        ];
    }
}
