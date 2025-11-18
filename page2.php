<?php
// page2.php
$page_title = "Відображення меню (Варіант 13)";

// PHP функція для генерації HTML-меню
// Ця функція використовується лише для початкового рендерингу (не обов'язково, але демонструє PHP-частину)
function generate_menu_html_from_json($json_data) {
    $menu_items = json_decode($json_data, true);
    if (empty($menu_items)) {
        return "<p>Меню ще не створене або порожнє.</p>";
    }

    $html = '<div class="navbar-container"><ul class="navbar">';

    foreach ($menu_items as $item) {
        // Основний пункт меню
        $html .= '<li><a href="' . htmlspecialchars($item['url']) . '">' . htmlspecialchars($item['text']) . '</a>';

        // Випадаюче підменю
        if (!empty($item['submenu'])) {
            $html .= '<ul class="dropdown-menu">';
            foreach ($item['submenu'] as $sub_item) {
                $html .= '<li><a href="' . htmlspecialchars($sub_item['url']) . '">' . htmlspecialchars($sub_item['text']) . '</a></li>';
            }
            $html .= '</ul>';
        }

        $html .= '</li>';
    }

    $html .= '</ul></div>';
    return $html;
}

// 1. Початкове отримання даних за допомогою PHP (для першого завантаження)
$menu_data_json = file_exists('menu_data.json') ? file_get_contents('menu_data.json') : '[]';
$initial_menu_html = generate_menu_html_from_json($menu_data_json);

$block_3_content = <<<HTML
    <div class="task-block-content">
        <h3>✨ Динамічне Dropdown Меню</h3>
        <p>Меню, згенероване на сторінці <a href="page1.php">Створення меню</a>, відображається тут і періодично оновлюється з сервера.</p>
        <div id="dynamic-menu-display">
            {$initial_menu_html}
        </div>
        <p style="margin-top: 10px;">Останнє оновлення: <span id="last-update">Очікування...</span></p>
    </div>
HTML;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="base_styles.css"> 
</head>
<body>
    <table width="100%" border="1">
        <tr bgcolor="#d6e4f">
            <td colspan="4" align="left">
                <table width="100%">
                    <tr><td></td></tr>
                    <tr>
                        <td></td>
                        <td width="10%" bgcolor="white" align="center"><h2>My Library</h2></td>
                        <td></td>
                        <td align="right">
                            <a href="page1.php">Створити</a>&nbsp;
                            <a href="page2.php">Переглянути</a>
                        </td>
                    </tr>
                    <tr><td></td></tr>
                </table>
            </td>
        </tr>
        
        <tr>
            <td border="1" bgcolor="#f6ede4" width="25%" rowspan="2">
                <img src="books.jpg" alt="" style="width: 100%; height: auto;">
            </td>
            
            <td border="1" colspan="2" width="50%" align="center">
                <?php echo $block_3_content; ?>
            </td>
            
            <td border="1" bgcolor="#f6ede4" width="25%" rowspan="3">
                <p>...</p>
            </td>
        </tr>
        
        <tr>
            <td align="center" bgcolor="#f1f9f2" border="1">
                <p>Обирай свій жанр і починай читати!</p>
            </td>
        </tr>
        
        <tr>
            <td colspan="3" bgcolor="#d6e4f" border="1" align="right">
                <table width="100%">
                    <tr><td></td></tr>
                    <tr align="left">
                        <td></td>
                        <td width="30%" bgcolor="white" align="center"><h3>Thank you for visiting my library >3</h3></td>
                        <td></td>
                        <td align="right">...</td>
                    </tr>
                    <tr><td></td></tr>
                </table>
            </td>
        </tr>
    </table>
    
<script>
// ===================================================================
// JAVASCRIPT ДЛЯ СТОРІНКИ 2 (Крок 2d, 2e)
// ===================================================================

const menuDisplay = document.getElementById('dynamic-menu-display');
const updateStatus = document.getElementById('last-update');
let currentMenuJson = <?php echo $menu_data_json; ?>; // Початкові дані з PHP

// Функція для генерації HTML-коду меню з JSON-об'єкта (аналогічно PHP-функції)
function generateMenuHtml(menuData) {
    if (!Array.isArray(menuData) || menuData.length === 0) {
        return '<p>Меню ще не створене або порожнє.</p>';
    }

    let html = '<div class="navbar-container"><ul class="navbar">';

    menuData.forEach(item => {
        // Основний пункт меню
        html += `<li><a href="${item.url || '#'}">${item.text || 'Пункт'}</a>`;

        // Випадаюче підменю
        if (Array.isArray(item.submenu) && item.submenu.length > 0) {
            html += '<ul class="dropdown-menu">';
            item.submenu.forEach(sub_item => {
                html += `<li><a href="${sub_item.url || '#'}">${sub_item.text || 'Підпункт'}</a></li>`;
            });
            html += '</ul>';
        }

        html += '</li>';
    });

    html += '</ul></div>';
    return html;
}

// Функція для періодичного оновлення меню
async function checkAndUpdateMenu() {
    try {
        const response = await fetch('api.php', {
            method: 'GET',
            headers: { 'Cache-Control': 'no-cache' } // Для запобігання кешування
        });
        
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        const newMenuJsonText = await response.text();
        
        // Перевірка, чи дані змінилися
        if (JSON.stringify(currentMenuJson) !== newMenuJsonText) {
            
            // Парсинг нових даних
            const newMenuData = JSON.parse(newMenuJsonText);

            // Оновлення HTML та змінної
            const newHtml = generateMenuHtml(newMenuData);
            menuDisplay.innerHTML = newHtml;
            currentMenuJson = newMenuData; // Зберігаємо новий об'єкт для наступного порівняння
            
            updateStatus.style.color = 'green';
            updateStatus.innerText = 'Оновлено! ' + new Date().toLocaleTimeString();
        } else {
            updateStatus.style.color = 'grey';
            updateStatus.innerText = 'Без змін. Перевірено о ' + new Date().toLocaleTimeString();
        }

    } catch (error) {
        updateStatus.style.color = 'red';
        updateStatus.innerText = 'Помилка контролю змін: ' + error.message;
    }
}

// Запуск періодичного контролю змін кожні 5 секунд (5000 мс)
document.addEventListener('DOMContentLoaded', () => {
    // Перший запуск після завантаження сторінки
    checkAndUpdateMenu(); 
    // Налаштування інтервалу
    setInterval(checkAndUpdateMenu, 5000); 
});
</script>
</body>
</html>