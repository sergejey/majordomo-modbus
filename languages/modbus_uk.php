<?php

$dictionary = array(
	'MODULE_MODBUS' => 'Modbus',
	'MODBUS_REQUEST_FC1' => 'FC1 Читання котушок',
	'MODBUS_REQUEST_FC2' => 'FC2 Читання дискретних входів',
	'MODBUS_REQUEST_FC3' => 'FC3 Читання регістрів зберігання',
	'MODBUS_REQUEST_FC4' => 'FC4 Читання вхідних регістрів',
	'MODBUS_REQUEST_FC5' => 'FC5 Запис однієї котушки',
	'MODBUS_REQUEST_FC6' => 'FC6 Запис одного регістра',
	'MODBUS_REQUEST_FC15' => 'FC15 Запис кількох котушок',
	'MODBUS_REQUEST_FC16' => 'FC16 Запис кількох регістрів',
	'MODBUS_CONVERT_NONE' => 'Немає (масив байтів)',
	'MODBUS_CONVERT_HEX' => 'Немає (HEX)',
	'MODBUS_CONVERT_R2F' => 'REAL у Float (молодше слово першим, CDAB)',
	'MODBUS_CONVERT_R2FS' => 'REAL у Float (перестановка регістрів: старше слово першим, ABCD)',
	'MODBUS_CONVERT_D2I' => 'DINT у ціле (молодше слово першим, CDAB)',
	'MODBUS_CONVERT_D2IS' => 'DINT у ціле (перестановка регістрів: старше слово першим, ABCD)',
	'MODBUS_CONVERT_DW2I' => 'DWORD у ціле (молодше слово першим, CDAB)',
	'MODBUS_CONVERT_DW2IS' => 'DWORD у ціле (перестановка регістрів: старше слово першим, ABCD)',
	'MODBUS_CONVERT_I2I' => 'INT у ціле (знакове 16-біт)',
	'MODBUS_CONVERT_W2I' => 'WORD у ціле (беззнакове 16-біт)',
	'MODBUS_CONVERT_STRING' => 'Рядок',
	'MODBUS_UNIT_ID_HINT' => 'ID пристрою (адреса slave), 0–255',
	'MODBUS_REQUEST_START_HINT' => 'Адреса протоколу з нуля, 0–65535 (регістр 40001 = адреса 0)',
	'MODBUS_REQUEST_TOTAL_HINT' => 'Скільки читати котушок/регістрів: FC1, FC2 до 2000; FC3, FC4 до 125. 32-бітні типи потребують парної кількості регістрів. Для запитів на запис кількість береться з даних.',
	'MODBUS_RESPONSE_CONVERT_HINT' => 'Застосовується до регістрів (FC3, FC4, FC16). 32-бітні типи займають 2 регістри на значення. FC6 завжди записує одне 16-бітне значення.',
	'MODBUS_MULTIPLIER' => 'Множник значення',
	'MODBUS_MULTIPLIER_HINT' => 'Наприклад: 0,001, 1000 тощо. Читання: значення пристрою × множник. Запис: на пристрій надсилається значення × множник.',
	'MODBUS_POLLPERIOD_HINT' => '0 — без періодичного опитування. Запити на запис також надсилаються за кожної зміни повʼязаної властивості.',
	'MODBUS_SEC' => 'с',
	'MODBUS_DATA_HINT' => 'Для читання: останнє отримане значення. Для запису: значення для надсилання (через кому для FC15, FC16), береться з повʼязаної властивості, коли її задано.',
	'MODBUS_COPY_SUFFIX' => 'копія',
	'MODBUS_LOG_ERROR' => 'Помилка:',
	'MODBUS_LOG_SENT' => 'надіслано:',
	'MODBUS_ERR_FC6_REAL' => 'FC6 записує один 16-бітний регістр і не може передати значення REAL — використайте FC16',
	'MODBUS_ERR_UNSUPPORTED_REQUEST' => 'тип запиту не підтримується',
	'MODBUS_ERR_NO_DATA' => 'дані не отримано',
	'MODBUS_ERR_CONVERSION_SIZE' => 'вибране перетворення потребує {registers} регістр(ів) на значення, отримано байт: {bytes}',
	'MODBUS_ERR_NO_VALUE' => 'немає значення для надсилання',
	'MODBUS_ERR_NOT_NUMBER' => 'значення «{value}» не є числом',
	'MODBUS_ERR_OUT_OF_RANGE' => 'значення {value} не поміщається в {target}',
	'MODBUS_ERR_TARGET_DINT' => 'два 16-бітних регістри',
	'MODBUS_ERR_TARGET_INT' => 'один 16-бітний регістр',
	'MODBUS_LOG_CYCLE_START' => 'запущено',
	'MODBUS_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
