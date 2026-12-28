<?php
/*
* @version 0.1 (wizard)
*/
if ($this->owner->name == 'panel') {
    $out['CONTROLPANEL'] = 1;
}
$table_name = 'modbusdevices';
if (gr('copy')) {
    $rec = SQLSelectOne("SELECT * FROM $table_name WHERE ID='" . gr('copy', 'int') . "'");
    unset($rec['ID']);
    unset($rec['LOG']);
    unset($rec['DATA']);
    unset($rec['DATA_ORIGINAL']);
    $rec['TITLE'] .= ' ' . $this->t('MODBUS_COPY_SUFFIX', 'copy');
} elseif (gr('id')) {
    $rec = SQLSelectOne("SELECT * FROM $table_name WHERE ID='" . (int)$id . "'");
}

if ($this->mode == 'update') {
    $ok = 1;
    //updating 'TITLE' (varchar, required)
    global $title;
    $rec['TITLE'] = $title;
    if ($rec['TITLE'] == '') {
        $out['ERR_TITLE'] = 1;
        $ok = 0;
    }
    //updating 'IP' (varchar)
    global $host;
    $rec['HOST'] = $host;
    if ($rec['HOST'] == '') {
        $out['ERR_HOST'] = 1;
        $ok = 0;
    }

    global $port;
    $rec['PORT'] = (int)$port;
    if ($rec['PORT'] < 0 || $rec['PORT'] > 65535) {
        $out['ERR_PORT'] = 1;
        $ok = 0;
    }


    global $protocol;
    $rec['PROTOCOL'] = ($protocol == 'UDP') ? 'UDP' : 'TCP';

    global $device_id;
    $rec['DEVICE_ID'] = (int)$device_id;
    // unit identifier is a single byte
    if ($rec['DEVICE_ID'] < 0 || $rec['DEVICE_ID'] > 255) {
        $out['ERR_DEVICE_ID'] = 1;
        $ok = 0;
    }


    //updating 'REQUEST_TYPE' (select)
    global $request_type;
    $rec['REQUEST_TYPE'] = $request_type;
    if (!preg_match('/(^|\|)' . preg_quote($rec['REQUEST_TYPE'], '/') . '=/', DEF_REQUEST_TYPE_OPTIONS)) {
        $out['ERR_REQUEST_TYPE'] = 1;
        $ok = 0;
    }
    //updating 'REQUEST_START' (int)
    global $request_start;
    $rec['REQUEST_START'] = (int)$request_start;
    if ($rec['REQUEST_START'] < 0 || $rec['REQUEST_START'] > 65535) {
        $out['ERR_REQUEST_START'] = 1;
        $ok = 0;
    }
    //updating 'REQUEST_TOTAL' (int)
    global $request_total;
    $rec['REQUEST_TOTAL'] = (int)$request_total;
    // limits from MODBUS Application Protocol V1.1b3
    if ($rec['REQUEST_TYPE'] == 'FC1' || $rec['REQUEST_TYPE'] == 'FC2') {
        $max_total = 2000;
    } elseif ($rec['REQUEST_TYPE'] == 'FC3' || $rec['REQUEST_TYPE'] == 'FC4') {
        $max_total = 125;
    } else {
        // write requests take the quantity from the data
        $max_total = 0;
        if ($rec['REQUEST_TOTAL'] < 1) $rec['REQUEST_TOTAL'] = 1;
    }
    // 32-bit types take two registers per value
    $wide_type = in_array(gr('response_convert'), array('r2f', 'r2fs', 'd2i', 'd2is', 'dw2i', 'dw2is'));
    if ($rec['REQUEST_TOTAL'] < 1 || ($max_total && $rec['REQUEST_TOTAL'] > $max_total) || ($max_total == 125 && $wide_type && $rec['REQUEST_TOTAL'] % 2)) {
        $out['ERR_REQUEST_TOTAL'] = 1;
        $ok = 0;
    }
    //updating 'RESPONSE_CONVERT' (select)
    global $response_convert;
    $rec['RESPONSE_CONVERT'] = ($response_convert == '') ? '0' : $response_convert;
    //updating 'DATA' (text)
    global $data;
    $rec['DATA'] = $data;

    // decimal comma is accepted, anything but a number is an error
    $rec['MULTIPLIER'] = str_replace(',', '.', trim((string)gr('multiplier')));
    if ($rec['MULTIPLIER'] !== '' && !is_numeric($rec['MULTIPLIER'])) {
        $out['ERR_MULTIPLIER'] = 1;
        $ok = 0;
    } elseif ((float)$rec['MULTIPLIER'] == 0) {
        $rec['MULTIPLIER'] = '';
    }

    $rec['CHECK_NEXT'] = date('Y-m-d H:i:s');
    //updating 'POLLPERIOD' (int)
    global $pollperiod;
    $rec['POLLPERIOD'] = (int)$pollperiod;
    if ($rec['POLLPERIOD'] < 0) {
        $out['ERR_POLLPERIOD'] = 1;
        $ok = 0;
    }

    $old_linked_object = isset($rec['LINKED_OBJECT']) ? $rec['LINKED_OBJECT'] : '';
    $old_linked_property = isset($rec['LINKED_PROPERTY']) ? $rec['LINKED_PROPERTY'] : '';

    //updating 'LINKED_OBJECT' (varchar)
    global $linked_object;
    $rec['LINKED_OBJECT'] = trim($linked_object);
    //updating 'LINKED_PROPERTY' (varchar)
    global $linked_property;
    $rec['LINKED_PROPERTY'] = trim($linked_property);
    //UPDATING RECORD
    if ($ok) {
        unset($rec['LOG']);
        if (!empty($rec['ID'])) {
            SQLUpdate($table_name, $rec); // update
        } else {
            $new_rec = 1;
            $rec['ID'] = SQLInsert($table_name, $rec); // adding new record
        }
        $out['OK'] = 1;

        // drop the old link first so that re-adding the same property keeps it
        if ($old_linked_object && $old_linked_property && ($old_linked_object != $rec['LINKED_OBJECT'] || $old_linked_property != $rec['LINKED_PROPERTY'])) {
            $this->unlinkProperty($old_linked_object, $old_linked_property, $rec['ID']);
        }
        if ($rec['LINKED_OBJECT'] && $rec['LINKED_PROPERTY']) {
            addLinkedProperty($rec['LINKED_OBJECT'], $rec['LINKED_PROPERTY'], $this->name);
        }

        $this->poll_device($rec['ID']);
        $this->redirect("?");

    } else {
        $out['ERR'] = 1;
    }
}
//options for 'REQUEST_TYPE' (select)
$tmp = explode('|', DEF_REQUEST_TYPE_OPTIONS);
foreach ($tmp as $v) {
    if (preg_match('/(.+)=(.+)/', $v, $matches)) {
        $value = $matches[1];
        $title = $matches[2];
    } else {
        $value = $v;
        $title = $v;
    }
    $title = $this->t('MODBUS_REQUEST_' . $value, $title);
    $out['REQUEST_TYPE_OPTIONS'][] = array('VALUE' => $value, 'TITLE' => $title);
    $request_type_opt[$value] = $title;
}
for ($i = 0; $i < count($out['REQUEST_TYPE_OPTIONS']); $i++) {
    if ($out['REQUEST_TYPE_OPTIONS'][$i]['VALUE'] == $rec['REQUEST_TYPE']) {
        $out['REQUEST_TYPE_OPTIONS'][$i]['SELECTED'] = 1;
        $out['REQUEST_TYPE'] = $out['REQUEST_TYPE_OPTIONS'][$i]['TITLE'];
        $rec['REQUEST_TYPE'] = $out['REQUEST_TYPE_OPTIONS'][$i]['TITLE'];
    }
}
//options for 'RESPONSE_CONVERT' (select)
$convert_lang_keys = array(
    '0' => 'MODBUS_CONVERT_NONE',
    'hex' => 'MODBUS_CONVERT_HEX',
    'r2f' => 'MODBUS_CONVERT_R2F',
    'r2fs' => 'MODBUS_CONVERT_R2FS',
    'd2i' => 'MODBUS_CONVERT_D2I',
    'd2is' => 'MODBUS_CONVERT_D2IS',
    'dw2i' => 'MODBUS_CONVERT_DW2I',
    'dw2is' => 'MODBUS_CONVERT_DW2IS',
    'i2i' => 'MODBUS_CONVERT_I2I',
    'w2i' => 'MODBUS_CONVERT_W2I',
    's' => 'MODBUS_CONVERT_STRING'
);
$tmp = explode('|', DEF_RESPONSE_CONVERT_OPTIONS);
foreach ($tmp as $v) {
    if (preg_match('/(.+)=(.+)/', $v, $matches)) {
        $value = $matches[1];
        $title = $matches[2];
    } else {
        $value = $v;
        $title = $v;
    }
    if (isset($convert_lang_keys[$value])) {
        $title = $this->t($convert_lang_keys[$value], $title);
    }
    $out['RESPONSE_CONVERT_OPTIONS'][] = array('VALUE' => $value, 'TITLE' => $title);
    $response_convert_opt[$value] = $title;
}
for ($i = 0; $i < count($out['RESPONSE_CONVERT_OPTIONS']); $i++) {
    if ($out['RESPONSE_CONVERT_OPTIONS'][$i]['VALUE'] == $rec['RESPONSE_CONVERT']) {
        $out['RESPONSE_CONVERT_OPTIONS'][$i]['SELECTED'] = 1;
        $out['RESPONSE_CONVERT'] = $out['RESPONSE_CONVERT_OPTIONS'][$i]['TITLE'];
        $rec['RESPONSE_CONVERT'] = $out['RESPONSE_CONVERT_OPTIONS'][$i]['TITLE'];
    }
}
if ($rec['CHECK_LATEST'] != '') {
    $tmp = explode(' ', $rec['CHECK_LATEST']);
    $out['CHECK_LATEST_DATE'] = fromDBDate($tmp[0]);
    $tmp2 = explode(':', $tmp[1]);
    $check_latest_hours = $tmp2[0];
    $check_latest_minutes = $tmp2[1];
}
for ($i = 0; $i < 60; $i++) {
    $title = $i;
    if ($i < 10) $title = "0$i";
    if ($title == $check_latest_minutes) {
        $out['CHECK_LATEST_MINUTES'][] = array('TITLE' => $title, 'SELECTED' => 1);
    } else {
        $out['CHECK_LATEST_MINUTES'][] = array('TITLE' => $title);
    }
}
for ($i = 0; $i < 24; $i++) {
    $title = $i;
    if ($i < 10) $title = "0$i";
    if ($title == $check_latest_hours) {
        $out['CHECK_LATEST_HOURS'][] = array('TITLE' => $title, 'SELECTED' => 1);
    } else {
        $out['CHECK_LATEST_HOURS'][] = array('TITLE' => $title);
    }
}
if ($rec['CHECK_NEXT'] != '') {
    $tmp = explode(' ', $rec['CHECK_NEXT']);
    $out['CHECK_NEXT_DATE'] = fromDBDate($tmp[0]);
    $tmp2 = explode(':', $tmp[1]);
    $check_next_hours = $tmp2[0];
    $check_next_minutes = $tmp2[1];
}
for ($i = 0; $i < 60; $i++) {
    $title = $i;
    if ($i < 10) $title = "0$i";
    if ($title == $check_next_minutes) {
        $out['CHECK_NEXT_MINUTES'][] = array('TITLE' => $title, 'SELECTED' => 1);
    } else {
        $out['CHECK_NEXT_MINUTES'][] = array('TITLE' => $title);
    }
}
for ($i = 0; $i < 24; $i++) {
    $title = $i;
    if ($i < 10) $title = "0$i";
    if ($title == $check_next_hours) {
        $out['CHECK_NEXT_HOURS'][] = array('TITLE' => $title, 'SELECTED' => 1);
    } else {
        $out['CHECK_NEXT_HOURS'][] = array('TITLE' => $title);
    }
}
if (is_array($rec)) {
    foreach ($rec as $k => $v) {
        if (!is_array($v)) {
            $rec[$k] = htmlspecialchars($v);
        }
    }
}
outHash($rec, $out);

$out['LOG'] = nl2br($out['LOG']);

