<?php
// page1.php
$page_title = "Створення меню (Варіант 13)";
$block_3_content = <<<HTML
    <div class="task-block-content">
        <h3>🛠️ Генератор Dropdown Меню</h3>
        
        <div id="menu-generator-form">
            <label for="main-items-count">Кількість основних пунктів:</label>
            <input type="number" id="main-items-count" value="3" min="1" max="10" style="width: 50px;">
            <button onclick="generateMenuInputs()">Створити поля</button>
            <hr>
            
            <div id="menu-inputs-container">
                </div>

            <button onclick="saveMenuData()" style="margin-top: 20px; padding: 10px 20px;">💾 Зберегти меню</button>
            <p id="save-status" style="margin-top: 10px; color: green;"></p>
        </div>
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
    <style>
        /* Додаткові стилі для форми на сторінці 1 */
        .menu-item-group { border: 1px solid #ccc; padding: 15px; margin-bottom: 10px; }
        .submenu-item { margin-left: 20px; margin-top: 5px; }
        input[type="text"], input[type="url"] { width: 90%; padding: 5px; margin-bottom: 5px; border: 1px solid #ddd; }
        button { cursor: pointer; }
    </style>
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
// JAVASCRIPT ДЛЯ СТОРІНКИ 1 (Крок 2b)
// ===================================================================

const container = document.getElementById('menu-inputs-container');
let mainItemIndex = 0; // Для унікальних ID
let subItemIndex = 0;

// Функція для додавання поля вводу підпункту
function addSubItemInput(mainItemId) {
    const subContainer = document.getElementById('submenu-container-' + mainItemId);
    const id = subItemIndex++;
    
    const div = document.createElement('div');
    div.className = 'submenu-item';
    div.id = 'sub-item-' + id;
    div.innerHTML = `
        <label>Підпункт (Текст/URL):</label><br>
        <input type="text" placeholder="Текст підпункту" data-type="text" data-main="${mainItemId}" data-sub="${id}">
        <input type="url" placeholder="URL підпункту" value="#" data-type="url" data-main="${mainItemId}" data-sub="${id}">
        <button onclick="removeInput('sub-item-${id}')" type="button" style="margin-left: 5px;">-</button>
    `;
    subContainer.appendChild(div);
}

// Функція для видалення елемента
function removeInput(elementId) {
    document.getElementById(elementId).remove();
}

// Функція для генерації полів для створення меню
function generateMenuInputs() {
    const count = parseInt(document.getElementById('main-items-count').value);
    if (isNaN(count) || count < 1) return;

    container.innerHTML = '';
    mainItemIndex = 0;

    for (let i = 0; i < count; i++) {
        const id = mainItemIndex++;
        
        const group = document.createElement('div');
        group.className = 'menu-item-group';
        group.id = 'main-item-' + id;
        group.innerHTML = `
            <h4>Основний пункт ${i + 1}</h4>
            <label>Текст:</label><br>
            <input type="text" placeholder="Текст пункту" data-type="main-text" data-main="${id}"><br>
            <label>URL:</label><br>
            <input type="url" placeholder="URL пункту" value="#" data-type="main-url" data-main="${id}"><br>
            
            <p style="margin-top: 10px;">Підпункти:</p>
            <div id="submenu-container-${id}">
                </div>
            <button onclick="addSubItemInput(${id})" type="button">+ Додати підпункт</button>
        `;
        container.appendChild(group);
    }
}

// Завантажити поля при старті
document.addEventListener('DOMContentLoaded', generateMenuInputs);


// ===================================================================
// AJAX ЗБЕРЕЖЕННЯ ДАНИХ (Крок 2c)
// ===================================================================

async function saveMenuData() {
    const mainItems = [];
    const statusElement = document.getElementById('save-status');
    statusElement.style.color = 'blue';
    statusElement.innerText = 'Збереження...';

    // 1. Збір даних з усіх полів
    const mainGroups = document.querySelectorAll('.menu-item-group');
    
    mainGroups.forEach(group => {
        const mainId = group.id.split('-')[2];
        
        const mainText = group.querySelector(`input[data-type="main-text"]`).value;
        const mainUrl = group.querySelector(`input[data-type="main-url"]`).value;

        const subItems = [];
        const subItemInputs = group.querySelectorAll('.submenu-item');
        
        subItemInputs.forEach(subItem => {
            const textInput = subItem.querySelector('input[data-type="text"]');
            const urlInput = subItem.querySelector('input[data-type="url"]');
            
            if (textInput.value) { // Зберігаємо лише не порожні підпункти
                 subItems.push({
                    text: textInput.value,
                    url: urlInput.value
                });
            }
        });

        mainItems.push({
            text: mainText,
            url: mainUrl,
            submenu: subItems
        });
    });

    // 2. Відправка даних на сервер (api.php)
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(mainItems)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            statusElement.style.color = 'green';
            statusElement.innerText = '✅ Збережено успішно! ' + new Date().toLocaleTimeString();
        } else {
            statusElement.style.color = 'red';
            statusElement.innerText = '❌ Помилка збереження: ' + (result.message || response.statusText);
        }
    } catch (error) {
        statusElement.style.color = 'red';
        statusElement.innerText = '❌ Помилка мережі: ' + error.message;
    }
}
</script>
</body>
</html>