<?php
class RemsHook {
    public static function onParserFirstCallInit(Parser $parser) {
        $parser->setHook('rems', [self::class, 'renderRems']); // класс для работы движка вики и вызова на странице
        return true;
    }

    public static function renderRems($input, array $args, Parser $parser, PPFrame $frame) {
        global $wgDBserver, $wgDBname, $wgDBuser, $wgDBpassword;
        //error_reporting(E_ALL);//логирование ошибок
        //ini_set('display_errors', 1);
        $output = ""; // Строка для накопления вывода
        $conn = new mysqli($wgDBserver, $wgDBuser, $wgDBpassword, $wgDBname);//данные для подключения берутся с locallhost.php

        if ($conn->connect_error) {
            return "Ошибка подключения: " . htmlspecialchars($conn->connect_error);
        }
          // Очистка кэша страницы перед каждым отображением таблицы
        $title = $parser->getTitle();
        $title->invalidateCache();
        // Скрипт удаления
        if (isset($_POST["id"])) {
            $conn = new mysqli($wgDBserver, $wgDBuser, $wgDBpassword, $wgDBname);
             if ($conn->connect_error) {return "Ошибка подключения: " . htmlspecialchars($conn->connect_error);}
            $id = $conn->real_escape_string($_POST["id"]);
            $sql = "DELETE FROM ms32 WHERE id = '$id'";
               if ($conn->query($sql)) {
                // Очистка кэша после удаления записи
                $title->invalidateCache();
                 
            }
        }

        $sql = "SELECT * FROM ms32 ORDER BY id DESC"; // запрос к бд
        if ($result = $conn->query($sql)) { // перемещение запроса в переменную и проверка
            $output .= "<table><tr><th>ID</th><th>ФИО</th><th>Email</th><th>Организация</th><th>Телефон</th><th>SSH ключ</th><th>Направление исследования</th><th>Тип программы</th><th>Необходимый дисковый объём</th><th>Количество часов в месяц</th><th>Дата заявки</th><th>Действие</th></tr>";

            foreach ($result as $row) { // создание массива с данными
                $output .= "<tr>";
                $output .= "<td>" . htmlspecialchars($row["id"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["user_name"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["user_email"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["organization"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["contact_phone"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["ssh_key_fingerprint"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["research_direction"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["program_type"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["required_disk_space"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["required_cpu_hours"]) . "</td>";
                $output .= "<td>" . htmlspecialchars($row["created_at"]) . "</td>";
                // кнопка с функционалом для post-запроса
                $output .= "<td><form method='post'><input type='hidden' name='id' value='" . htmlspecialchars($row["id"]) . "' /><input type='submit' value='Удалить' /></form></td>";
                $output .= "</tr>";
            }

            $output .= "</table>";
            $result->free(); // очищение результата
        } else {
            $output .= "Ошибка выполнения запроса: " . htmlspecialchars($conn->error);
        }

        $conn->close();
        return $output; // Возвращаем накопленный вывод
    }
}
// ВАЖНО! не использовать в форме GET запросы, это не безопасно, например:
// <a href="http://ЦКПВВРПГНИУ.RU/delete.php?id=1">Удалить</a>
//так-же неиспользуйте echo для вывода, расширение используется для парсинга и не должно выводить html напрямую, подробее см документацию движка.
//localhost/wikiw3/index.php?tittle=Custom:Data&action=purge только там можно обновить даннеы, как это автоматизировать я не знаю