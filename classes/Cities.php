<?php
namespace Core2\Mod\Cities;

require_once DOC_ROOT . 'core2/inc/classes/Common.php';
require_once DOC_ROOT . 'core2/inc/classes/class.list.php';
require_once DOC_ROOT . 'core2/inc/classes/class.edit.php';
require_once DOC_ROOT . 'core2/inc/classes/class.tab.php';

/**
 * Cities CRUD Controller
 * @property \Core2\Mod\Cities\Model\Cities $dataCities
 */
class Cities extends \Common {

    private $app = "index.php?module=cities";


    /**
     * Display cities list
     * @return false|string
     * @throws \Zend_Db_Adapter_Exception
     * @throws \Zend_Exception
     */
    public function getList() {
        $list = new \listTable('cities');

        $list->addSearch($this->translate->tr('City name'), 'name', 'TEXT');
        $list->addSearch($this->translate->tr('Country'), 'country', 'TEXT');
        $list->addSearch($this->translate->tr('Region'), 'region', 'TEXT');

        $list->SQL = "
            SELECT id,
                   name,
                   country,
                   region,
                   population,
                   is_active_sw
            FROM mod_cities
            ORDER BY name
        ";

        $list->addColumn($this->translate->tr("City name"), "30%", "TEXT");
        $list->addColumn($this->translate->tr("Country"), "20%", "TEXT");
        $list->addColumn($this->translate->tr("Region"), "20%", "TEXT");
        $list->addColumn($this->translate->tr("Population"), "15%", "TEXT");
        $list->addColumn($this->translate->tr("Active"), "1%", "STATUS");

        $list->paintCondition = "'TCOL_05' == 'N'";
        $list->paintColor     = "ffffee";

        $list->addURL    = $this->app . "&edit=0";
        $list->editURL   = $this->app . "&edit=TCOL_00";
        $list->deleteKey = "mod_cities.id";

        return $list->render();
    }


    /**
     * Display edit form
     * @param int $id
     * @return false|string
     * @throws \Zend_Db_Adapter_Exception
     * @throws \Zend_Exception
     */
    public function getEdit(int $id = 0) {
        $edit = new \editTable('cities');

        $edit->SQL = $this->db->quoteInto("
            SELECT id,
                   name,
                   country,
                   region,
                   population
            FROM mod_cities
            WHERE id = ?
        ", $id);

        $edit->addControl($this->translate->tr("City name:"), "TEXT", "maxlength=\"255\" size=\"60\"", "", "", true);
        $edit->addControl($this->translate->tr("Country:"), "TEXT", "maxlength=\"100\" size=\"60\"", "", "");
        $edit->addControl($this->translate->tr("Region:"), "TEXT", "maxlength=\"100\" size=\"60\"", "", "");
        $edit->addControl($this->translate->tr("Population:"), "NUMBER", "maxlength=\"10\" size=\"20\"", "", "");

        $is_active_sw = $id > 0
            ? $this->dataCities->exists("is_active_sw = 'Y' AND id = ?", $id)
            : '';

        $edit->addButtonSwitch('is_active_sw', $is_active_sw);

        $edit->back = $this->app;
        $edit->firstColWidth = '200px';
        $edit->addButton($this->translate->tr("Back to list"), "load('{$this->app}')");
        $edit->save("xajax_saveCity(xajax.getFormValues(this.id))");

        return $edit->render();
    }


    /**
     * Main dispatch method
     * @return false|string
     * @throws \Zend_Db_Adapter_Exception
     * @throws \Zend_Exception
     */
    public function dispatch() {
        if (isset($_GET['edit'])) {
            return $this->getEdit((int)$_GET['edit']);
        } else {
            return $this->getList();
        }
    }
}

