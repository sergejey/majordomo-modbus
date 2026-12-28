<?php

$dictionary = array(
	'MODULE_MODBUS' => 'Modbus',
	'MODBUS_REQUEST_FC1' => 'FC1 Read coils',
	'MODBUS_REQUEST_FC2' => 'FC2 Read input discretes',
	'MODBUS_REQUEST_FC3' => 'FC3 Read holding registers',
	'MODBUS_REQUEST_FC4' => 'FC4 Read input registers',
	'MODBUS_REQUEST_FC5' => 'FC5 Write single coil',
	'MODBUS_REQUEST_FC6' => 'FC6 Write single register',
	'MODBUS_REQUEST_FC15' => 'FC15 Write multiple coils',
	'MODBUS_REQUEST_FC16' => 'FC16 Write multiple registers',
	'MODBUS_CONVERT_NONE' => 'None (bytes array)',
	'MODBUS_CONVERT_HEX' => 'None (HEX)',
	'MODBUS_CONVERT_R2F' => 'REAL to Float (low word first, CDAB)',
	'MODBUS_CONVERT_R2FS' => 'REAL to Float (swap regs: high word first, ABCD)',
	'MODBUS_CONVERT_D2I' => 'DINT to integer (low word first, CDAB)',
	'MODBUS_CONVERT_D2IS' => 'DINT to integer (swap regs: high word first, ABCD)',
	'MODBUS_CONVERT_DW2I' => 'DWORD to integer (low word first, CDAB)',
	'MODBUS_CONVERT_DW2IS' => 'DWORD to integer (swap regs: high word first, ABCD)',
	'MODBUS_CONVERT_I2I' => 'INT to integer (signed 16-bit)',
	'MODBUS_CONVERT_W2I' => 'WORD to integer (unsigned 16-bit)',
	'MODBUS_CONVERT_STRING' => 'String',
	'MODBUS_UNIT_ID_HINT' => 'Unit ID (slave address), 0-255',
	'MODBUS_REQUEST_START_HINT' => 'Zero-based protocol address, 0-65535 (register 40001 = address 0)',
	'MODBUS_REQUEST_TOTAL_HINT' => 'Coils/registers to read: FC1, FC2 up to 2000; FC3, FC4 up to 125. 32-bit types need an even number of registers. Write requests take the quantity from the data.',
	'MODBUS_RESPONSE_CONVERT_HINT' => 'Applies to registers (FC3, FC4, FC16). 32-bit types take 2 registers per value. FC6 always writes one 16-bit value.',
	'MODBUS_MULTIPLIER' => 'Value multiplier',
	'MODBUS_MULTIPLIER_HINT' => 'Ex: 0.001, 1000, etc. Read: device value &times; multiplier. Write: value &times; multiplier is sent to the device.',
	'MODBUS_POLLPERIOD_HINT' => '0 - no periodic polling. Write requests are also sent on every change of the linked property.',
	'MODBUS_SEC' => 'sec',
	'MODBUS_DATA_HINT' => 'Read requests: last received value. Write requests: value to send (comma separated for FC15, FC16), taken from the linked property when it is set.',
	'MODBUS_COPY_SUFFIX' => 'copy',
	'MODBUS_LOG_ERROR' => 'Error:',
	'MODBUS_LOG_SENT' => 'sent:',
	'MODBUS_ERR_FC6_REAL' => 'FC6 writes a single 16-bit register and cannot carry a REAL value, use FC16 instead',
	'MODBUS_ERR_UNSUPPORTED_REQUEST' => 'request type is not supported',
	'MODBUS_ERR_NO_DATA' => 'no data received',
	'MODBUS_ERR_CONVERSION_SIZE' => 'selected conversion needs {registers} register(s) per value, got {bytes} byte(s)',
	'MODBUS_ERR_NO_VALUE' => 'no value to send',
	'MODBUS_ERR_NOT_NUMBER' => 'value "{value}" is not a number',
	'MODBUS_ERR_OUT_OF_RANGE' => 'value {value} does not fit {target}',
	'MODBUS_ERR_TARGET_DINT' => 'two 16-bit registers',
	'MODBUS_ERR_TARGET_INT' => 'a 16-bit register',
	'MODBUS_LOG_CYCLE_START' => 'running',
	'MODBUS_LOG_CYCLE_CLOSED' => 'Unexpected close of cycle: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
