<?php
require_once 'core2/inc/CoreController.php';

/**
 * Cities Module Controller
 * @property \Core2\Mod\Cities\Model\Cities $dataCities
 */
class ModCitiesController extends CoreController {

    /**
     * Index action - display cities list or edit form
     * @return void
     * @throws Exception
     */
    public function action_index() {
        if (!$this->auth->ADMIN) {
            throw new Exception("Access denied", 403);
        }

        require_once DOC_ROOT . 'core2/mod/cities/classes/Cities.php';

        $cities = new \Core2\Mod\Cities\Cities();
        echo $cities->dispatch();
    }
}

