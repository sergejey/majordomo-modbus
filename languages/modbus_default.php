<?php
/*
 * Default language file for modbus module
 */

$dictionary = array(
    'MODBUS_STATUS' => 'Status',
    'MODBUS_STATUS_OK' => 'Online',
    'MODBUS_STATUS_ERROR' => 'Error',
    'MODBUS_STATUS_NONE' => 'No data',
    'MODBUS_NO_ANSWER_SINCE' => 'no answer since',
    'MODBUS_NEVER_ANSWERED' => 'never answered',
    'MODBUS_AGO_S' => '%d s ago',
    'MODBUS_AGO_M' => '%d min ago',
    'MODBUS_AGO_H' => '%d h ago',
    'MODBUS_AGO_D' => '%d d ago',
    'MODBUS_ALL_RECORDS' => 'All records',
    'MODBUS_ONLY_ERRORS' => 'With errors',
    'MODBUS_NO_RECORDS' => 'No records',
    'MODBUS_REQUEST' => 'Request',
    'MODBUS_ADDRESS' => 'address',
    'MODBUS_PERIOD' => 'Period',
    'MODBUS_PERIOD_MANUAL' => 'manual',
    'MODBUS_PERIOD_ON_CHANGE' => 'on property change',
    'MODBUS_SEC' => 's',
    'MODBUS_POLL_NOW' => 'Run the request now',
    'MODBUS_GROUP_CONNECTION' => 'Connection',
    'MODBUS_GROUP_REQUEST' => 'Request',
    'MODBUS_GROUP_VALUE' => 'Value conversion',
    'MODBUS_GROUP_POLLING' => 'Polling and link',
    'MODBUS_GROUP_STATE' => 'State',
    'MODBUS_PROTOCOL' => 'Protocol',
    'MODBUS_MULTIPLIER' => 'Multiplier',
    'MODBUS_VALUE_TO_SEND' => 'Value to write',
    'MODBUS_LAST_VALUE' => 'Last value',
    'MODBUS_LAST_SUCCESS' => 'Last successful answer',
    'MODBUS_ERRORS_IN_ROW' => 'Errors in a row',
    'MODBUS_LAST_ERROR' => 'Last error',
    'MODBUS_EVENT' => 'Event',
    'MODBUS_LOG_EMPTY' => 'The log is empty',
    'MODBUS_HINT_PORT' => '0 or empty: default port 502',
    'MODBUS_HINT_UNIT' => 'Unit ID (slave address), 0-255',
    'MODBUS_HINT_START' => 'Zero-based protocol address, 0-65535 (register 40001 = address 0)',
    'MODBUS_HINT_TOTAL' => 'FC1, FC2: up to 2000; FC3, FC4: up to 125. 32-bit types need an even number of registers',
    'MODBUS_HINT_CONVERT' => '32-bit types take 2 registers per value. FC6 always writes one 16-bit value',
    'MODBUS_HINT_MULTIPLIER' => 'E.g. 0.1 or 1000. Read: device value x multiplier. Write: value x multiplier is sent to the device',
    'MODBUS_HINT_PERIOD' => '0: no periodic polling. Write requests are also sent on every change of the linked property',
    'MODBUS_HINT_SEND' => 'Several comma separated values for FC15 and FC16. Taken from the linked property when it is set',
    'MODBUS_HINT_SAVE' => 'The request runs right after saving, see the result in the State block',
    'MODBUS_ERR_REQUIRED' => 'Fill in this field',
    'MODBUS_ERR_PORT' => 'Port: a number from 0 to 65535',
    'MODBUS_ERR_UNIT' => 'Unit ID: a number from 0 to 255',
    'MODBUS_ERR_TYPE' => 'Select the request type',
    'MODBUS_ERR_START' => 'Address: a number from 0 to 65535',
    'MODBUS_ERR_TOTAL' => 'The quantity is out of limits or odd for a 32-bit type',
    'MODBUS_ERR_MULTIPLIER' => 'The multiplier must be a number, e.g. 0.1',
    'MODBUS_ERR_PERIOD' => 'Period: 0 or more',
);

foreach ($dictionary as $key => $value) {
    if (!defined('LANG_' . $key)) {
        define('LANG_' . $key, $value);
    }
}
