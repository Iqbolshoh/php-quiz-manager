<?php
require_once __DIR__ . '/bootstrap.php';

require_login();

$testId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

$tests = load_tests();

$editTest = null;
$editIndex = null;

foreach ($tests as $index => $test) {
    if ($testId !== false && (int) $test['id'] === $testId) {
        $editTest = $test;
        $editIndex = $index;
        break;
    }
}

if (!$editTest) {
    http_response_code(404);
    include './header.php';
    echo '<div class="bg-white rounded-2xl shadow-sm p-8">'
        . '<p class="text-lg">Quiz topilmadi!</p>'
        . '<a href="test.php" class="inline-block mt-4 bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg">Orqaga</a>'
        . '</div>';
    include './footer.php';
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $data = validate_test_input($_POST, $errors);

    if (!$errors) {
        $tests[$editIndex] = ['id' => $editTest['id']] + $data;

        save_tests($tests);

        header('Location: test.php?updated=1');
        exit;
    }

    // Show the submitted values again next to the errors.
    $editTest['question'] = (string) ($_POST['question'] ?? '');
    $editTest['variants'] = array_values(array_map('strval', (array) ($_POST['variants'] ?? [])));
    while (count($editTest['variants']) < 2) {
        $editTest['variants'][] = '';
    }
    $editTest['correctIndex'] = (int) ($_POST['correctIndex'] ?? 0);
    $editTest['points'] = (string) ($_POST['points'] ?? '');
}

include './header.php';
?>

<div class="bg-white rounded-2xl shadow-sm p-8">

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold">
            Quizni tahrirlaş
        </h1>

        <a href="test.php"
            class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded-lg">
            Orqaga
        </a>
    </div>

    <?php if ($errors): ?>
        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
            <?php foreach ($errors as $error): ?>
                <p><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="space-y-6">
        <?= csrf_field() ?>

        <input type="hidden" name="id" value="<?= $editTest['id'] ?>">

        <!-- Question -->
        <div>
            <label class="block mb-2 font-medium">
                Savol
            </label>

            <textarea
                name="question"
                rows="4"
                class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required><?= htmlspecialchars($editTest['question']) ?></textarea>
        </div>

        <!-- Answer options -->
        <div>

            <div class="flex items-center justify-between mb-3">
                <label class="font-medium">
                    Variantlar
                </label>

                <button
                    type="button"
                    onclick="addVariant()"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    <i class="fa-solid fa-plus"></i>
                    Variant qöşiş
                </button>
            </div>

            <div id="variants-container">

                <?php foreach ($editTest['variants'] as $variant): ?>

                    <div class="variant-row flex gap-2 mb-3">

                        <input
                            type="text"
                            name="variants[]"
                            value="<?= htmlspecialchars($variant) ?>"
                            class="flex-1 border rounded-lg p-3"
                            required>

                        <button
                            type="button"
                            onclick="removeVariant(this)"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg">
                            <i class="fa-solid fa-trash"></i>
                        </button>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- Correct answer -->
        <div>

            <label class="block mb-2 font-medium">
                Töğri javob
            </label>

            <select
                id="correctIndex"
                name="correctIndex"
                class="w-full border rounded-lg p-3">

                <?php foreach ($editTest['variants'] as $i => $variant): ?>

                    <option
                        value="<?= $i ?>"
                        <?= (int) $editTest['correctIndex'] === $i ? 'selected' : '' ?>>
                        Variant <?= $i + 1 ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Points -->
        <div>

            <label class="block mb-2 font-medium">
                Ball
            </label>

            <input
                type="number"
                name="points"
                min="1"
                value="<?= htmlspecialchars((string) $editTest['points']) ?>"
                required
                class="w-full border rounded-lg p-3">

        </div>

        <!-- Buttons -->
        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

                <i class="fa-solid fa-floppy-disk"></i>
                Saqlaş

            </button>

            <a
                href="./test.php"
                class="bg-slate-500 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">

                Bekor qiliş

            </a>

        </div>

    </form>

</div>

<script>
    function updateCorrectOptions() {

        const rows = document.querySelectorAll('.variant-row');
        const select = document.getElementById('correctIndex');

        const selected = select.value;

        select.innerHTML = '';

        rows.forEach((row, index) => {

            const option = document.createElement('option');

            option.value = index;
            option.textContent = `Variant ${index + 1}`;

            if (selected == index) {
                option.selected = true;
            }

            select.appendChild(option);

        });
    }

    function addVariant() {

        const container = document.getElementById('variants-container');

        const div = document.createElement('div');

        div.className = 'variant-row flex gap-2 mb-3';

        div.innerHTML = `
            <input
                type="text"
                name="variants[]"
                class="flex-1 border rounded-lg p-3"
                required>

            <button
                type="button"
                onclick="removeVariant(this)"
                class="bg-red-600 hover:bg-red-700 text-white px-4 rounded-lg">
                <i class="fa-solid fa-trash"></i>
            </button>
        `;

        container.appendChild(div);

        updateCorrectOptions();
    }

    function removeVariant(button) {

        const rows = document.querySelectorAll('.variant-row');

        if (rows.length <= 2) {
            alert('Kamida 2 ta variant bölişi kerak!');
            return;
        }

        button.parentElement.remove();

        updateCorrectOptions();
    }
</script>

<?php include './footer.php' ?>