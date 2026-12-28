<?php
/*
* @version 0.1 (wizard)
*/
global $session;
if ($this->owner->name == 'panel') {
    $out['CONTROLPANEL'] = 1;
}
$qry = "1";
// search filters
//searching 'TITLE' (varchar)
global $title;
if ($title != '') {
    $qry .= " AND TITLE LIKE '%" . DBSafe($title) . "%'";
    $out['TITLE'] = $title;
}
// QUERY READY
global $save_qry;
if ($save_qry) {
    $qry = $session->data['modbusdevices_qry'];
} else {
    $session->data['modbusdevices_qry'] = $qry;
}
if (!$qry) $qry = "1";
// FIELDS ORDER
global $sortby_modbusdevices;
if (!$sortby_modbusdevices) {
    $sortby_modbusdevices = $session->data['modbusdevices_sort'];
} else {
    if ($session->data['modbusdevices_sort'] == $sortby_modbusdevices) {
        if (Is_Integer(strpos($sortby_modbusdevices, ' DESC'))) {
            $sortby_modbusdevices = str_replace(' DESC', '', $sortby_modbusdevices);
        } else {
            $sortby_modbusdevices = $sortby_modbusdevices . " DESC";
        }
    }
    $session->data['modbusdevices_sort'] = $sortby_modbusdevices;
}
// only known columns may get into ORDER BY
if (!in_array($sortby_modbusdevices, array('ID', 'ID DESC', 'TITLE', 'TITLE DESC'))) $sortby_modbusdevices = "TITLE";
$out['SORTBY'] = $sortby_modbusdevices;

$only_errors = (gr('filter') == 'errors');
$out['ONLY_ERRORS'] = (int)$only_errors;

$type_titles = array();
foreach (explode('|', DEF_REQUEST_TYPE_OPTIONS) as $v) {
    $v = explode('=', $v, 2);
    $type_titles[$v[0]] = isset($v[1]) ? $v[1] : $v[0];
}

// SEARCH RESULTS: records of one device (host, port, unit) go together
$res = SQLSelect("SELECT * FROM modbusdevices WHERE $qry ORDER BY HOST, PORT, DEVICE_ID, " . $sortby_modbusdevices);
$out['TOTAL'] = count($res);
$out['TOTAL_ERRORS'] = 0;
$result = array();
$group = null;
foreach ($res as $rec) {
    if ($rec['STATUS'] == 2) {
        $out['TOTAL_ERRORS']++;
    } elseif ($only_errors) {
        continue;
    }
    $this->describeStatus($rec);
    $rec['TYPE_TITLE'] = isset($type_titles[$rec['REQUEST_TYPE']]) ? $type_titles[$rec['REQUEST_TYPE']] : $rec['REQUEST_TYPE'];
    $rec['LINKED'] = ($rec['LINKED_OBJECT'] && $rec['LINKED_PROPERTY']) ? $rec['LINKED_OBJECT'] . '.' . $rec['LINKED_PROPERTY'] : '';
    $rec['SHOW_HEX'] = (int)($rec['DATA_ORIGINAL'] != '' && $rec['RESPONSE_CONVERT'] != 'hex' && $rec['RESPONSE_CONVERT'] != '0');
    foreach (array('TITLE', 'HOST', 'DATA', 'DATA_ORIGINAL', 'LAST_ERROR', 'LINKED', 'TYPE_TITLE') as $k) {
        $rec[$k] = htmlspecialchars((string)$rec[$k]);
    }
    $key = $rec['HOST'] . ':' . $rec['PORT'] . ':' . $rec['DEVICE_ID'];
    if ($key !== $group) {
        $group = $key;
        $rec['NEW_GROUP'] = 1;
    }
    $result[] = $rec;
}
if ($result) {
    $out['RESULT'] = $result;
}
