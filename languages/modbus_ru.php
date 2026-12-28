<?php

$dictionary = array(
	'MODULE_MODBUS' => 'Modbus',
	'MODBUS_REQUEST_FC1' => 'FC1 Чтение катушек',
	'MODBUS_REQUEST_FC2' => 'FC2 Чтение дискретных входов',
	'MODBUS_REQUEST_FC3' => 'FC3 Чтение регистров хранения',
	'MODBUS_REQUEST_FC4' => 'FC4 Чтение входных регистров',
	'MODBUS_REQUEST_FC5' => 'FC5 Запись одной катушки',
	'MODBUS_REQUEST_FC6' => 'FC6 Запись одного регистра',
	'MODBUS_REQUEST_FC15' => 'FC15 Запись нескольких катушек',
	'MODBUS_REQUEST_FC16' => 'FC16 Запись нескольких регистров',
	'MODBUS_CONVERT_NONE' => 'Нет (массив байтов)',
	'MODBUS_CONVERT_HEX' => 'Нет (HEX)',
	'MODBUS_CONVERT_R2F' => 'REAL в Float (младшее слово первым, CDAB)',
	'MODBUS_CONVERT_R2FS' => 'REAL в Float (перестановка регистров: старшее слово первым, ABCD)',
	'MODBUS_CONVERT_D2I' => 'DINT в целое (младшее слово первым, CDAB)',
	'MODBUS_CONVERT_D2IS' => 'DINT в целое (перестановка регистров: старшее слово первым, ABCD)',
	'MODBUS_CONVERT_DW2I' => 'DWORD в целое (младшее слово первым, CDAB)',
	'MODBUS_CONVERT_DW2IS' => 'DWORD в целое (перестановка регистров: старшее слово первым, ABCD)',
	'MODBUS_CONVERT_I2I' => 'INT в целое (знаковое 16-бит)',
	'MODBUS_CONVERT_W2I' => 'WORD в целое (беззнаковое 16-бит)',
	'MODBUS_CONVERT_STRING' => 'Строка',
	'MODBUS_UNIT_ID_HINT' => 'ID устройства (адрес slave), 0–255',
	'MODBUS_REQUEST_START_HINT' => 'Адрес протокола с нуля, 0–65535 (регистр 40001 = адрес 0)',
	'MODBUS_REQUEST_TOTAL_HINT' => 'Сколько читать катушек/регистров: FC1, FC2 до 2000; FC3, FC4 до 125. 32-битные типы требуют чётного числа регистров. Для запросов на запись количество берётся из данных.',
	'MODBUS_RESPONSE_CONVERT_HINT' => 'Применяется к регистрам (FC3, FC4, FC16). 32-битные типы занимают 2 регистра на значение. FC6 всегда записывает одно 16-битное значение.',
	'MODBUS_MULTIPLIER' => 'Множитель значения',
	'MODBUS_MULTIPLIER_HINT' => 'Например: 0,001, 1000 и т. п. Чтение: значение устройства × множитель. Запись: на устройство отправляется значение × множитель.',
	'MODBUS_POLLPERIOD_HINT' => '0 — без периодического опроса. Запросы на запись также отправляются при каждом изменении связанного свойства.',
	'MODBUS_SEC' => 'сек',
	'MODBUS_DATA_HINT' => 'Для чтения: последнее полученное значение. Для записи: отправляемое значение (через запятую для FC15, FC16), берётся из связанного свойства, когда оно задано.',
	'MODBUS_COPY_SUFFIX' => 'копия',
	'MODBUS_LOG_ERROR' => 'Ошибка:',
	'MODBUS_LOG_SENT' => 'отправлено:',
	'MODBUS_ERR_FC6_REAL' => 'FC6 записывает один 16-битный регистр и не может передать значение REAL — используйте FC16',
	'MODBUS_ERR_UNSUPPORTED_REQUEST' => 'тип запроса не поддерживается',
	'MODBUS_ERR_NO_DATA' => 'данные не получены',
	'MODBUS_ERR_CONVERSION_SIZE' => 'выбранному преобразованию нужно {registers} рег. на значение, получено байт: {bytes}',
	'MODBUS_ERR_NO_VALUE' => 'нет значения для отправки',
	'MODBUS_ERR_NOT_NUMBER' => 'значение «{value}» не является числом',
	'MODBUS_ERR_OUT_OF_RANGE' => 'значение {value} не помещается в {target}',
	'MODBUS_ERR_TARGET_DINT' => 'два 16-битных регистра',
	'MODBUS_ERR_TARGET_INT' => 'один 16-битный регистр',
	'MODBUS_LOG_CYCLE_START' => 'запущен',
	'MODBUS_LOG_CYCLE_CLOSED' => 'Неожиданное завершение цикла: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
