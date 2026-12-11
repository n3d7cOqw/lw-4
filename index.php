<?php
$contentDir = __DIR__ . '/content';

if (!is_dir($contentDir)) {
    mkdir($contentDir, 0775, true);
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $pageToSave = $_POST['page'] ?? '';
    $newText = $_POST['content'] ?? '';
    $filePath = $contentDir . '/' . $pageToSave . '.txt';

    if ($pageToSave !== '' && file_exists($filePath)) {
        file_put_contents($filePath, $newText);
        header("Location: ?page=" . urlencode($pageToSave) . "&saved=1");
        exit;
    } else {
        $message = 'Помилка: файл не знайдено.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $newSlug = trim($_POST['new_page']) ?? '';
    $initialText = $_POST['new_content'] ?? '';

    if ($newSlug === '') {
        $message = 'Введіть коректну назву файлу (лише латинські літери, цифри, "-" або "_").';
    } else {
        $newFilePath = $contentDir . '/' . $newSlug . '.txt';
        if (file_exists($newFilePath)) {
            $message = 'Сторінка з такою назвою вже існує.';
        } else {
            file_put_contents($newFilePath, $initialText);
            header("Location: ?page=" . urlencode($newSlug) . "&created=1");
            exit;
        }
    }
}

$files = glob($contentDir . '/*.txt');
$pages = [];
foreach ($files as $file) {
    $pages[] = basename($file, '.txt');
}

$currentPage = $_GET['page'] ?? ($pages[0] ?? '');
$currentFile = $contentDir . '/' . $currentPage . '.txt';
$pageContent = '';

if ($currentPage !== '' && file_exists($currentFile)) {
    $pageContent = file_get_contents($currentFile);
} else {
    $currentPage = '';
}

$isEditMode = isset($_GET['edit']) && $currentPage !== '';
$isCreateMode = isset($_GET['create']);

if (isset($_GET['saved'])) {
    $message = 'Зміни успішно збережено у файл!';
} elseif (isset($_GET['created'])) {
    $message = 'Новий текстовий файл та сторінку успішно створено!';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сайт на текстових файлах</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Всі файли .txt</h1>
        <nav>
            <?php foreach ($pages as $p): ?>
                <a href="?page=<?= urlencode($p) ?>" class="<?= ($p === $currentPage && !$isCreateMode) ? 'active' : '' ?>">
                    <?= htmlspecialchars(ucfirst($p)) ?>
                </a>
            <?php endforeach; ?>
            <a href="?create=1" class="btn-new <?= $isCreateMode ? 'active' : '' ?>">+ Нова сторінка</a>
        </nav>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <main>
        <?php if ($isCreateMode): ?>
            <h2>Створити нову сторінку</h2>
            <form method="POST" action="index.php">
                <input type="hidden" name="action" value="create">
                <label for="new_page">Назва файлу (латиницею, без .txt):</label>
                <input type="text" id="new_page" name="new_page" placeholder="наприклад: contacts" required pattern="[a-zA-Z0-9_-]+">

                <label for="new_content">Текст абзацу:</label>
                <textarea id="new_content" name="new_content" rows="6" placeholder="Введіть текст для нової сторінки..." required></textarea>

                <div class="actions">
                    <button type="submit" class="btn-primary">Створити файл</button>
                    <a href="index.php" class="btn-secondary">Скасувати</a>
                </div>
            </form>

        <?php elseif ($currentPage !== ''): ?>
            <div class="page-header">
                <h2>Сторінка: <code><?= htmlspecialchars($currentPage) ?>.txt</code></h2>
                <?php if (!$isEditMode): ?>
                    <a href="?page=<?= urlencode($currentPage) ?>&edit=1" class="btn-secondary">Редагувати текст</a>
                <?php endif; ?>
            </div>

            <?php if ($isEditMode): ?>
                <form method="POST" action="index.php">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="page" value="<?= htmlspecialchars($currentPage) ?>">

                    <label for="content">Вміст файлу <code><?= htmlspecialchars($currentPage) ?>.txt</code>:</label>
                    <textarea id="content" name="content" rows="8" required><?= htmlspecialchars($pageContent) ?></textarea>

                    <div class="actions">
                        <button type="submit" class="btn-primary">Зберегти зміни</button>
                        <a href="?page=<?= urlencode($currentPage) ?>" class="btn-secondary">Скасувати</a>
                    </div>
                </form>
            <?php else: ?>
                <div class="content-box">
                    <p><?= nl2br(htmlspecialchars($pageContent)) ?></p>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p>Сторінок поки немає. Натисніть «+ Нова сторінка», щоб створити перший текстовий файл.</p>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
