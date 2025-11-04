<?php
require_once("core2/inc/ajax.func.php");

use Laminas\Session\Container as SessionContainer;

/**
 * Cities Module AJAX Handler
 * @property \Core2\Mod\Cities\Model\Cities $dataCities
 */
class ModAjax extends ajaxFunc {

    /**
     * Constructor
     * @param xajaxResponse $res
     */
    public function __construct(xajaxResponse $res) {
        parent::__construct($res);
        $this->module = 'cities';
    }


    /**
     * Save city
     * @param array $data
     * @return xajaxResponse
     * @throws Exception
     */
    public function saveCity(array $data): xajaxResponse {

        if (!$this->auth->ADMIN) {
            throw new Exception("Access denied", 403);
        }

        $fields = [
            'name' => 'req',
        ];

        if ($this->ajaxValidate($data, $fields)) {
            return $this->response;
        }

        $refid = $this->getSessFormField($data['class_id'], 'refid');

        if ($refid == 0) {
            $data['control']['lastuser'] = $this->auth->ID;
        } else {
            $data['control']['lastuser'] = $this->auth->ID;
        }

        if (!$this->saveData($data)) {
            return $this->response;
        }

        $this->done($data);
        return $this->response;
    }
}

