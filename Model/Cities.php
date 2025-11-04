<?php
namespace Core2\Mod\Cities\Model;

/**
 * Cities Model
 */
class Cities extends \Zend_Db_Table_Abstract {

    protected $_name = 'mod_cities';


    /**
     * Get city by ID
     * @param int $id
     * @return \Zend_Db_Table_Row_Abstract|null
     */
    public function getRowById(int $id): ?\Zend_Db_Table_Row_Abstract {
        $select = $this->select()->where("id = ?", $id);
        return $this->fetchRow($select);
    }


    /**
     * Check if city exists
     * @param string $expr
     * @param array $var
     * @return \Zend_Db_Table_Row_Abstract|null
     */
    public function exists(string $expr, $var = []) {
        $sel = $this->select();
        if ($var) {
            $sel->where($expr, $var);
        } else {
            $sel->where($expr);
        }
        return $this->fetchRow($sel->limit(1));
    }
}

