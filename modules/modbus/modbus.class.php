<?php
/**
 * Modbus
 *
 * Modbus
 *
 * @package project
 * @author Serge J. <jey@tut.by>
 * @copyright http://www.atmatic.eu/ (c)
 * @version 0.1 (wizard, 17:07:34 [Jul 24, 2014])
 */
Define('DEF_REQUEST_TYPE_OPTIONS', 'FC1=FC1 Read coils|FC2=FC2 Read input discretes|FC3=FC3 Read holding registers|FC4=FC4 Read input registers|FC5=FC5 Write single coil|FC6=FC6 Write single register|FC15=FC15 Write multiple coils|FC16=FC16 Write multiple registers'); // options for 'REQUEST_TYPE' |FC23=FC23 Read/Write multiple registers
Define('DEF_RESPONSE_CONVERT_OPTIONS', '0=None (bytes array)|hex=None (HEX)|r2f=REAL to Float (low word first, CDAB)|r2fs=REAL to Float (swap regs: high word first, ABCD)|d2i=DINT to integer (low word first, CDAB)|d2is=DINT to integer (swap regs: high word first, ABCD)|dw2i=DWORD to integer (low word first, CDAB)|dw2is=DWORD to integer (swap regs: high word first, ABCD)|i2i=INT to integer (signed 16-bit)|w2i=WORD to integer (unsigned 16-bit)|s=String'); // options for 'RESPONSE_CONVERT'
//
//
class modbus extends module
{
    // devices that did not answer: host:port unit => array('until', 'error')
    var $offline = array();
    // devices with a reported failure
    var $reported = array();

    /**
     * modbus
     *
     * Module class constructor
     *
     * @access private
     */
    function __construct()
    {
        $this->name = "modbus";
        $this->title = "<#LANG_MODULE_MODBUS#>";
        $this->module_category = "<#LANG_SECTION_DEVICES#>";
        $this->checkInstalled();
    }

    /**
     * saveParams
     *
     * Saving module parameters
     *
     * @access public
     */
    function saveParams($data = 0)
    {
        $p = array();
        if (isset($this->id)) {
            $p["id"] = $this->id;
        }
        if (isset($this->view_mode)) {
            $p["view_mode"] = $this->view_mode;
        }
        if (isset($this->edit_mode)) {
            $p["edit_mode"] = $this->edit_mode;
        }
        if (isset($this->tab)) {
            $p["tab"] = $this->tab;
        }
        return parent::saveParams($p);
    }

    /**
     * getParams
     *
     * Getting module parameters from query string
     *
     * @access public
     */
    function getParams()
    {
        global $id;
        global $mode;
        global $view_mode;
        global $edit_mode;
        global $tab;
        if (isset($id)) {
            $this->id = $id;
        }
        if (isset($mode)) {
            $this->mode = $mode;
        }
        if (isset($view_mode)) {
            $this->view_mode = $view_mode;
        }
        if (isset($edit_mode)) {
            $this->edit_mode = $edit_mode;
        }
        if (isset($tab)) {
            $this->tab = $tab;
        }
    }

    /**
     * Run
     *
     * Description
     *
     * @access public
     */
    function run()
    {
        global $session;
        $out = array();
        if ($this->action == 'admin') {
            $this->admin($out);
        } else {
            $this->usual($out);
        }
        if (isset($this->owner->action)) {
            $out['PARENT_ACTION'] = $this->owner->action;
        }
        if (isset($this->owner->name)) {
            $out['PARENT_NAME'] = $this->owner->name;
        }
        $out['VIEW_MODE'] = $this->view_mode;
        $out['EDIT_MODE'] = $this->edit_mode;
        $out['MODE'] = $this->mode;
        $out['ACTION'] = $this->action;
        $out['TAB'] = $this->tab;
        if ($this->single_rec) {
            $out['SINGLE_REC'] = 1;
        }
        $this->data = $out;
        $p = new parser(DIR_TEMPLATES . $this->name . "/" . $this->name . ".html", $this->data, $this);
        $this->result = $p->result;
    }

    /**
     * BackEnd
     *
     * Module backend
     *
     * @access public
     */
    function admin(&$out)
    {
        $this->loadLanguage();
        if (isset($this->data_source) && !$_GET['data_source'] && !$_POST['data_source']) {
            $out['SET_DATASOURCE'] = 1;
        }
        if ($this->data_source == 'modbusdevices' || $this->data_source == '') {
            if ($this->view_mode == '' || $this->view_mode == 'search_modbusdevices') {
                $this->search_modbusdevices($out);
            }
            if ($this->view_mode == 'edit_modbusdevices') {
                $this->edit_modbusdevices($out, $this->id);
            }
            if ($this->view_mode == 'poll_device') {
                $this->poll_device($this->id);
                $this->redirect(gr('back') == 'edit' ? "?view_mode=edit_modbusdevices&id=" . (int)$this->id : "?");
            }

            if ($this->view_mode == 'delete_modbusdevices') {
                $this->delete_modbusdevices($this->id);
                $this->redirect("?");
            }
        }
    }

    /**
     * FrontEnd
     *
     * Module frontend
     *
     * @access public
     */
    function usual(&$out)
    {
        $this->admin($out);
    }

    function propertySetHandle($object, $property, $value)
    {
        $modbusdevices = SQLSelect("SELECT ID FROM modbusdevices WHERE LINKED_OBJECT='" . DBSafe($object) . "' AND LINKED_PROPERTY='" . DBSafe($property) . "' AND (REQUEST_TYPE IN ('FC5', 'FC6', 'FC15', 'FC16'))");
        $total = count($modbusdevices);
        if ($total) {
            for ($i = 0; $i < $total; $i++) {
                $this->poll_device($modbusdevices[$i]['ID']);
            }
        }
    }

    /**
     * Title
     *
     * Description
     *
     * @access public
     */
    function readAll()
    {
        $devices = SQLSelect("SELECT ID FROM modbusdevices WHERE CHECK_NEXT<NOW() AND POLLPERIOD>0");
        $total = count($devices);
        for ($i = 0; $i < $total; $i++) {
            $this->poll_device($devices[$i]['ID']);
        }
    }

    /**
     * Title
     *
     * Description
     *
     * @access public
     */
    function poll_device($id)
    {
        $rec = SQLSelectOne("SELECT * FROM modbusdevices WHERE ID='" . (int)$id . "'");
        if (empty($rec['ID'])) {
            return;
        }

        // only the polling fields are written back: a full-row update would revert settings edited meanwhile
        $upd = array('ID' => $rec['ID']);
        $upd['CHECK_LATEST'] = date('Y-m-d H:i:s');
        $upd['CHECK_NEXT'] = date('Y-m-d H:i:s', (time() + (int)$rec['POLLPERIOD']));
        SQLUpdate('modbusdevices', $upd);

        $type = $rec['REQUEST_TYPE'];
        $convert = $rec['RESPONSE_CONVERT'];
        $writing_request = in_array($type, array('FC5', 'FC6', 'FC15', 'FC16'));
        $linked = ($rec['LINKED_OBJECT'] && $rec['LINKED_PROPERTY']);
        $multiplier = str_replace(',', '.', trim((string)$rec['MULTIPLIER']));
        $multiplier = is_numeric($multiplier) ? (float)$multiplier : 0;

        if ($linked && $writing_request) {
            $rec['DATA'] = getGlobal($rec['LINKED_OBJECT'] . '.' . $rec['LINKED_PROPERTY']);
        }

        require_once dirname(__FILE__) . '/ModbusMaster.php';
        $modbus = new ModbusMaster($rec['HOST'], $rec['PROTOCOL']);
        if ($rec['PORT']) {
            $modbus->port = $rec['PORT'];
        }

        $recData = null;
        $result = '';
        $error = '';
        // a device that has just failed to answer is not asked again for a while, so that it does not hold up the others
        $host_key = $rec['HOST'] . ':' . ($rec['PORT'] ? $rec['PORT'] : 502) . ' unit ' . $rec['DEVICE_ID'];
        $skipped = (isset($this->offline[$host_key]) && $this->offline[$host_key]['until'] > time());
        try {
            if ($skipped) {
                throw new Exception($this->offline[$host_key]['error']);
            }
            if ($type == 'FC1') {
                //FC1 Read coils
                $recData = array_map('intval', $modbus->readCoils($rec['DEVICE_ID'], $rec['REQUEST_START'], $rec['REQUEST_TOTAL']));
            } elseif ($type == 'FC2') {
                //FC2 Read input discretes
                $recData = array_map('intval', $modbus->readInputDiscretes($rec['DEVICE_ID'], $rec['REQUEST_START'], $rec['REQUEST_TOTAL']));
            } elseif ($type == 'FC3') {
                //FC3 Read holding registers
                $recData = $modbus->readMultipleRegisters($rec['DEVICE_ID'], $rec['REQUEST_START'], $rec['REQUEST_TOTAL']);
            } elseif ($type == 'FC4') {
                //FC4 Read input registers
                $recData = $modbus->readMultipleInputRegisters($rec['DEVICE_ID'], $rec['REQUEST_START'], $rec['REQUEST_TOTAL']);
            } elseif ($type == 'FC5') {
                //FC5 Write single coil
                $modbus->writeSingleCoil($rec['DEVICE_ID'], $rec['REQUEST_START'], array($this->toBool($rec['DATA'])));
            } elseif ($type == 'FC6') {
                //FC6 Write single register: always exactly one 16-bit value
                if ($convert == 'r2f' || $convert == 'r2fs') {
                    throw new Exception('FC6 writes a single 16-bit register and cannot carry a REAL value, use FC16 instead');
                }
                $value = $this->toRegisterValue(str_replace(',', '.', (string)$rec['DATA']), $multiplier, 'INT');
                $modbus->writeSingleRegister($rec['DEVICE_ID'], $rec['REQUEST_START'], array($value), array('INT'), false);
            } elseif ($type == 'FC15') {
                //FC15 Write multiple coils
                $data_set = array_map(array($this, 'toBool'), explode(',', (string)$rec['DATA']));
                $modbus->writeMultipleCoils($rec['DEVICE_ID'], $rec['REQUEST_START'], $data_set);
            } elseif ($type == 'FC16') {
                //FC16 Write multiple registers
                if ($convert == 'r2f' || $convert == 'r2fs') {
                    $dataType = 'REAL';
                } elseif (in_array($convert, array('d2i', 'd2is', 'dw2i', 'dw2is'))) {
                    $dataType = 'DINT';
                } else {
                    $dataType = 'INT';
                }
                // "swap regs" conversions put the high word first
                $swapregs = in_array($convert, array('r2fs', 'd2is', 'dw2is'));
                $data_set = array();
                $dataTypes = array();
                foreach (explode(',', (string)$rec['DATA']) as $v) {
                    $data_set[] = $this->toRegisterValue($v, $multiplier, $dataType);
                    $dataTypes[] = $dataType;
                }
                $modbus->writeMultipleRegister($rec['DEVICE_ID'], $rec['REQUEST_START'], $data_set, $dataTypes, $swapregs);
            } else {
                throw new Exception('request type is not supported');
            }

            if (!$writing_request) {
                if (!is_array($recData)) {
                    throw new Exception('no data received');
                }
                $rec['DATA_ORIGINAL'] = bin2hex(join(array_map('chr', $recData)));
                $result = $this->convertResponse($recData, $convert, $multiplier);
                if ($convert == 'hex') {
                    $result = $rec['DATA_ORIGINAL'];
                }
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
            // no answer at all (not a Modbus exception code)
            if (!$skipped && preg_match('/^(socket_|Watchdog|Connection closed)/', $error)) {
                $this->offline[$host_key] = array('until' => time() + 30, 'error' => $error);
            }
        }

        $upd = array('ID' => $rec['ID']);
        if ($error !== '' || $writing_request) {
            $rec['DATA_ORIGINAL'] = '';
        }
        if ($error !== '') {
            $this->addLog($rec, $type . ' Error: ' . $error);
            $rec['STATUS'] = 2;
            $rec['ERRORS'] = (int)$rec['ERRORS'] + 1;
            $rec['LAST_ERROR'] = substr($error, 0, 255);
            if ($rec['ERRORS'] == 3 && empty($this->reported[$host_key])) {
                // one report per device and failure series, not one per record
                $this->reported[$host_key] = 1;
                registerError('modbus', $rec['TITLE'] . ' (' . $host_key . '): ' . $error);
            }
            if ($rec['ERRORS'] >= 3 && $rec['POLLPERIOD'] > 0 && $rec['POLLPERIOD'] < 60) {
                // a failing record is polled once a minute at most
                $upd['CHECK_NEXT'] = date('Y-m-d H:i:s', time() + 60);
            }
        } else {
            unset($this->reported[$host_key]);
            $rec['STATUS'] = 1;
            $rec['ERRORS'] = 0;
            $rec['LAST_ERROR'] = '';
            $rec['LAST_SUCCESS'] = date('Y-m-d H:i:s');
            if ($writing_request) {
                $this->addLog($rec, $type . ' sent: ' . $rec['DATA']);
                // the device has acknowledged the write: confirm the command for "delivery confirmation" of simple devices
                $confirmation = DIR_MODULES . 'devices/delivery_confirmation_check.php';
                if ($linked && getGlobal($rec['LINKED_OBJECT'] . '.isConfirmationRequired') && file_exists($confirmation)) {
                    require_once($confirmation);
                    if (function_exists('devicesConfirmationDelivered')) {
                        devicesConfirmationDelivered($rec['LINKED_OBJECT'], $rec['LINKED_PROPERTY'], $rec['DATA'], $this->name);
                    }
                }
            } else {
                if ($result !== '' && $result !== (string)$rec['DATA']) {
                    $this->addLog($rec, $result);
                }
                $rec['DATA'] = $result;
            }
        }

        foreach (array('DATA', 'DATA_ORIGINAL', 'LOG', 'STATUS', 'ERRORS', 'LAST_ERROR', 'LAST_SUCCESS') as $field) {
            $upd[$field] = $rec[$field];
        }
        SQLUpdate('modbusdevices', $upd);

        if ($linked && !$writing_request && $error === '') {
            setGlobal($rec['LINKED_OBJECT'] . '.' . $rec['LINKED_PROPERTY'], $rec['DATA'], array($this->name => '0'), $this->name);
        }
    }

    /**
     * Converts received bytes to the stored value (comma separated when there are several)
     *
     * @access public
     */
    function convertResponse($recData, $convert, $multiplier = 0)
    {
        $wide = array('r2f', 'r2fs', 'd2i', 'd2is', 'dw2i', 'dw2is');
        $size = in_array($convert, $wide) ? 4 : (($convert == 'i2i' || $convert == 'w2i') ? 2 : 0);
        if ($convert == 's') {
            return (string)PhpType::bytes2string($recData);
        }
        if (!$size) {
            // bytes array as is
            return implode(',', $recData);
        }
        if (count($recData) % $size) {
            throw new Exception('selected conversion needs ' . ($size / 2) . ' register(s) per value, got ' . count($recData) . ' byte(s)');
        }
        $values = array();
        foreach (array_chunk($recData, $size) as $bytes) {
            if ($convert == 'r2f' || $convert == 'r2fs') {
                $value = PhpType::bytes2float($bytes, $convert == 'r2fs');
            } elseif ($convert == 'dw2i' || $convert == 'dw2is' || $convert == 'w2i') {
                $value = PhpType::bytes2unsignedInt($bytes, $convert == 'dw2is');
            } else {
                $value = PhpType::bytes2signedInt($bytes, $convert == 'd2is');
            }
            // the multiplier applies to every value
            $values[] = $multiplier ? round($value * $multiplier, 4) : $value;
        }
        return implode(',', $values);
    }

    /**
     * Loads module strings (LANG_MODBUS_*)
     *
     * @access public
     */
    function loadLanguage()
    {
        $languages = array('default');
        if (defined('SETTINGS_SITE_LANGUAGE')) {
            array_unshift($languages, SETTINGS_SITE_LANGUAGE);
        }
        foreach ($languages as $language) {
            if (file_exists(ROOT . 'languages/' . $this->name . '_' . $language . '.php')) {
                include_once(ROOT . 'languages/' . $this->name . '_' . $language . '.php');
            }
        }
    }

    /**
     * "5 min ago" for a database datetime
     *
     * @access public
     */
    function timeAgo($datetime)
    {
        $time = $datetime ? strtotime($datetime) : 0;
        if ($time <= 0) {
            return '';
        }
        $passed = max(0, time() - $time);
        if ($passed < 90) {
            return sprintf(LANG_MODBUS_AGO_S, $passed);
        } elseif ($passed < 5400) {
            return sprintf(LANG_MODBUS_AGO_M, round($passed / 60));
        } elseif ($passed < 129600) {
            return sprintf(LANG_MODBUS_AGO_H, round($passed / 3600));
        }
        return sprintf(LANG_MODBUS_AGO_D, round($passed / 86400));
    }

    /**
     * Fills template fields describing the link state of a record
     *
     * @access public
     */
    function describeStatus(&$rec)
    {
        $rec['CHECKED_AGO'] = $this->timeAgo($rec['CHECK_LATEST']);
        if ($rec['STATUS'] == 2) {
            $rec['STATUS_CLASS'] = 'danger';
            $rec['STATUS_TITLE'] = LANG_MODBUS_STATUS_ERROR;
            $success = $this->timeAgo($rec['LAST_SUCCESS']);
            $rec['STATUS_NOTE'] = $success ? LANG_MODBUS_NO_ANSWER_SINCE . ' ' . $rec['LAST_SUCCESS'] : LANG_MODBUS_NEVER_ANSWERED;
        } elseif ($rec['STATUS'] == 1) {
            $rec['STATUS_CLASS'] = 'success';
            $rec['STATUS_TITLE'] = LANG_MODBUS_STATUS_OK;
            $rec['STATUS_NOTE'] = '';
        } else {
            $rec['STATUS_CLASS'] = 'default';
            $rec['STATUS_TITLE'] = LANG_MODBUS_STATUS_NONE;
            $rec['STATUS_NOTE'] = '';
        }
        // matches the option title as well
        $writing = preg_match('/^FC(5|6|15|16)\b/', $rec['REQUEST_TYPE']);
        if ($rec['POLLPERIOD'] > 0) {
            $rec['PERIOD_TITLE'] = (int)$rec['POLLPERIOD'] . ' ' . LANG_MODBUS_SEC;
        } else {
            $rec['PERIOD_TITLE'] = ($writing && $rec['LINKED_OBJECT'] && $rec['LINKED_PROPERTY']) ? LANG_MODBUS_PERIOD_ON_CHANGE : LANG_MODBUS_PERIOD_MANUAL;
        }
    }

    /**
     * Coil state from a property value: 0, empty, "off" and "false" mean OFF
     *
     * @access public
     */
    function toBool($value)
    {
        $value = strtolower(trim((string)$value));
        if (is_numeric($value)) {
            return (float)$value != 0;
        }
        return !($value === '' || $value === 'false' || $value === 'off');
    }

    /**
     * Number to write into a register; refuses values a device would get wrong
     *
     * @access public
     */
    function toRegisterValue($value, $multiplier, $dataType)
    {
        $value = trim((string)$value);
        if ($value === '') {
            throw new Exception('no value to send');
        }
        if (!is_numeric($value)) {
            throw new Exception('value "' . $value . '" is not a number');
        }
        $value = (float)$value;
        if ($multiplier) {
            $value = $value * $multiplier;
        }
        if ($dataType == 'REAL') {
            return $value;
        }
        $value = round($value);
        // signed and unsigned values are both accepted
        $min = ($dataType == 'DINT') ? -2147483648 : -32768;
        $max = ($dataType == 'DINT') ? 4294967295 : 65535;
        if ($value < $min || $value > $max) {
            throw new Exception('value ' . $value . ' does not fit ' . ($dataType == 'DINT' ? 'two 16-bit registers' : 'a 16-bit register'));
        }
        return (int)$value;
    }

    /**
     * Adds a line to the record log (newest first, 30 lines); a repeated message only gets a counter
     *
     * @access public
     */
    function addLog(&$rec, $message)
    {
        $message = trim(preg_replace('/\s+/', ' ', strip_tags((string)$message)));
        $lines = ((string)$rec['LOG'] !== '') ? explode("\n", $rec['LOG']) : array();
        $count = 1;
        if (isset($lines[0]) && preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d (.*?)(?: \(x(\d+)\))?$/', $lines[0], $m) && $m[1] === $message) {
            $count = (empty($m[2]) ? 1 : (int)$m[2]) + 1;
            array_shift($lines);
        }
        array_unshift($lines, date('Y-m-d H:i:s') . ' ' . $message . ($count > 1 ? ' (x' . $count . ')' : ''));
        $rec['LOG'] = substr(implode("\n", array_slice($lines, 0, 30)), 0, 50000);
    }

    /**
     * modbusdevices search
     *
     * @access public
     */
    function search_modbusdevices(&$out)
    {
        require(DIR_MODULES . $this->name . '/modbusdevices_search.inc.php');
    }

    /**
     * modbusdevices edit/add
     *
     * @access public
     */
    function edit_modbusdevices(&$out, $id)
    {
        require(DIR_MODULES . $this->name . '/modbusdevices_edit.inc.php');
    }

    /**
     * modbusdevices delete record
     *
     * @access public
     */
    function delete_modbusdevices($id)
    {
        $rec = SQLSelectOne("SELECT * FROM modbusdevices WHERE ID='" . (int)$id . "'");
        if (empty($rec['ID'])) {
            return;
        }
        SQLExec("DELETE FROM modbusdevices WHERE ID='" . (int)$rec['ID'] . "'");
        $this->unlinkProperty($rec['LINKED_OBJECT'], $rec['LINKED_PROPERTY'], $rec['ID']);
    }

    /**
     * Removes property link unless another record still uses it
     *
     * @access public
     */
    function unlinkProperty($object, $property, $exclude_id = 0)
    {
        if (!$object || !$property) {
            return;
        }
        $other = SQLSelectOne("SELECT ID FROM modbusdevices WHERE LINKED_OBJECT='" . DBSafe($object) . "' AND LINKED_PROPERTY='" . DBSafe($property) . "' AND ID!=" . (int)$exclude_id);
        if (empty($other['ID'])) {
            removeLinkedProperty($object, $property, $this->name);
        }
    }

    /**
     * Install
     *
     * Module installation routine
     *
     * @access private
     */
    function install($data = '')
    {
        parent::install();
    }

    /**
     * Uninstall
     *
     * Module uninstall routine
     *
     * @access public
     */
    function uninstall()
    {
        // release linked properties before the table is gone
        $links = SQLSelect("SELECT DISTINCT LINKED_OBJECT, LINKED_PROPERTY FROM modbusdevices WHERE LINKED_OBJECT!='' AND LINKED_PROPERTY!=''");
        foreach ($links as $link) {
            removeLinkedProperty($link['LINKED_OBJECT'], $link['LINKED_PROPERTY'], $this->name);
        }
        SQLExec('DROP TABLE IF EXISTS modbusdevices');
        parent::uninstall();
    }

    /**
     * dbInstall
     *
     * Database installation routine
     *
     * @access private
     */
    function dbInstall($data)
    {
        /*
        modbusdevices - Modbus devices
        */
        $data = <<<EOD
 modbusdevices: ID int(10) unsigned NOT NULL auto_increment
 modbusdevices: TITLE varchar(255) NOT NULL DEFAULT ''
 modbusdevices: HOST varchar(255) NOT NULL DEFAULT ''
 modbusdevices: PROTOCOL char(5) NOT NULL DEFAULT 'UDP'
 modbusdevices: PORT int(10) NOT NULL DEFAULT '0'
 modbusdevices: DEVICE_ID int(10) NOT NULL DEFAULT '0'
 modbusdevices: REQUEST_TYPE varchar(10) NOT NULL DEFAULT ''
 modbusdevices: REQUEST_START int(10) NOT NULL DEFAULT '0'
 modbusdevices: REQUEST_TOTAL int(10) NOT NULL DEFAULT '0'
 modbusdevices: MULTIPLIER varchar(50) NOT NULL DEFAULT ''
 modbusdevices: RESPONSE_CONVERT varchar(10) NOT NULL DEFAULT ''
 modbusdevices: DATA text
 modbusdevices: DATA_ORIGINAL text
 modbusdevices: CHECK_LATEST datetime
 modbusdevices: CHECK_NEXT datetime
 modbusdevices: POLLPERIOD int(10) NOT NULL DEFAULT '0'
 modbusdevices: LINKED_OBJECT varchar(255) NOT NULL DEFAULT ''
 modbusdevices: LINKED_PROPERTY varchar(255) NOT NULL DEFAULT ''
 modbusdevices: LOG text
 modbusdevices: STATUS int(3) NOT NULL DEFAULT '0'
 modbusdevices: ERRORS int(10) NOT NULL DEFAULT '0'
 modbusdevices: LAST_ERROR varchar(255) NOT NULL DEFAULT ''
 modbusdevices: LAST_SUCCESS datetime
EOD;
        parent::dbInstall($data);
    }
// --------------------------------------------------------------------
}

/*
*
* TW9kdWxlIGNyZWF0ZWQgSnVsIDI0LCAyMDE0IHVzaW5nIFNlcmdlIEouIHdpemFyZCAoQWN0aXZlVW5pdCBJbmMgd3d3LmFjdGl2ZXVuaXQuY29tKQ==
*
*/
?>
