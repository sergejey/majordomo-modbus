<?php
/*
 * Russian language file for modbus module
 */

$dictionary = array(
    'MODBUS_STATUS' => 'Статус',
    'MODBUS_STATUS_OK' => 'На связи',
    'MODBUS_STATUS_ERROR' => 'Ошибка',
    'MODBUS_STATUS_NONE' => 'Нет данных',
    'MODBUS_NO_ANSWER_SINCE' => 'нет ответа с',
    'MODBUS_NEVER_ANSWERED' => 'ответа ещё не было',
    'MODBUS_AGO_S' => '%d с назад',
    'MODBUS_AGO_M' => '%d мин назад',
    'MODBUS_AGO_H' => '%d ч назад',
    'MODBUS_AGO_D' => '%d дн назад',
    'MODBUS_ALL_RECORDS' => 'Все записи',
    'MODBUS_ONLY_ERRORS' => 'С ошибками',
    'MODBUS_NO_RECORDS' => 'Записей нет',
    'MODBUS_REQUEST' => 'Запрос',
    'MODBUS_ADDRESS' => 'адрес',
    'MODBUS_PERIOD' => 'Период',
    'MODBUS_PERIOD_MANUAL' => 'вручную',
    'MODBUS_PERIOD_ON_CHANGE' => 'при изменении свойства',
    'MODBUS_SEC' => 'с',
    'MODBUS_POLL_NOW' => 'Выполнить запрос сейчас',
    'MODBUS_GROUP_CONNECTION' => 'Подключение',
    'MODBUS_GROUP_REQUEST' => 'Запрос',
    'MODBUS_GROUP_VALUE' => 'Преобразование значения',
    'MODBUS_GROUP_POLLING' => 'Опрос и привязка',
    'MODBUS_GROUP_STATE' => 'Состояние',
    'MODBUS_PROTOCOL' => 'Протокол',
    'MODBUS_MULTIPLIER' => 'Множитель',
    'MODBUS_VALUE_TO_SEND' => 'Значение для записи',
    'MODBUS_LAST_VALUE' => 'Последнее значение',
    'MODBUS_LAST_SUCCESS' => 'Последний успешный ответ',
    'MODBUS_ERRORS_IN_ROW' => 'Ошибок подряд',
    'MODBUS_LAST_ERROR' => 'Последняя ошибка',
    'MODBUS_EVENT' => 'Событие',
    'MODBUS_LOG_EMPTY' => 'Журнал пуст',
    'MODBUS_HINT_PORT' => '0 или пусто: стандартный порт 502',
    'MODBUS_HINT_UNIT' => 'Unit ID (адрес ведомого устройства), 0–255',
    'MODBUS_HINT_START' => 'Адрес протокола с нуля, 0–65535 (регистр 40001 = адрес 0)',
    'MODBUS_HINT_TOTAL' => 'FC1, FC2: до 2000; FC3, FC4: до 125. Для 32-битных типов нужно чётное число регистров',
    'MODBUS_HINT_CONVERT' => '32-битные типы занимают 2 регистра на значение. FC6 всегда пишет одно 16-битное значение',
    'MODBUS_HINT_MULTIPLIER' => 'Например 0.1 или 1000. Чтение: значение устройства × множитель. Запись: в устройство уходит значение × множитель',
    'MODBUS_HINT_PERIOD' => '0: без периодического опроса. Запросы записи также выполняются при каждом изменении связанного свойства',
    'MODBUS_HINT_SEND' => 'Для FC15 и FC16 несколько значений через запятую. Если задано связанное свойство, значение берётся из него',
    'MODBUS_HINT_SAVE' => 'После сохранения запрос выполняется сразу, результат появится в блоке «Состояние»',
    'MODBUS_ERR_REQUIRED' => 'Заполните поле',
    'MODBUS_ERR_PORT' => 'Порт: число от 0 до 65535',
    'MODBUS_ERR_UNIT' => 'Unit ID: число от 0 до 255',
    'MODBUS_ERR_TYPE' => 'Выберите тип запроса',
    'MODBUS_ERR_START' => 'Адрес: число от 0 до 65535',
    'MODBUS_ERR_TOTAL' => 'Количество вне допустимых пределов или нечётное для 32-битного типа',
    'MODBUS_ERR_MULTIPLIER' => 'Множитель должен быть числом, например 0.1',
    'MODBUS_ERR_PERIOD' => 'Период: 0 или больше',
);

foreach ($dictionary as $key => $value) {
    if (!defined('LANG_' . $key)) {
        define('LANG_' . $key, $value);
    }
}
