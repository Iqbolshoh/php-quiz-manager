<?php include './header.php' ?>

<div class="bg-white rounded-2xl shadow-sm p-8">

    <?php if (isset($_GET['created'])): ?>
        <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            <i class="fa-solid fa-circle-check"></i>
            Quiz muvaffaqiyatli qöşildi.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['updated'])): ?>
        <div class="mb-6 bg-blue-100 border border-blue-300 text-blue-700 px-4 py-3 rounded-lg">
            <i class="fa-solid fa-pen-to-square"></i>
            Quiz muvaffaqiyatli yangilandi.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
            <i class="fa-solid fa-trash"></i>
            Quiz muvaffaqiyatli öçirildi.
        </div>
    <?php endif; ?>

    <?php
    $tests = load_tests();
    ?>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Quizlar</h1>

        <a href="test-create.php"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            <i class="fa-solid fa-plus"></i>
            Quiz qöşiş
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border border-slate-200">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Savol</th>
                    <th class="p-3 text-center">Variantlar</th>
                    <th class="p-3 text-center">Ball</th>
                    <th class="p-3 text-center">Amallar</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$tests): ?>
                    <tr class="border-t">
                        <td colspan="5" class="p-6 text-center text-slate-500">Hozircha savollar yöq.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($tests as $test): ?>
                    <tr class="border-t hover:bg-slate-50">

                        <td class="p-3">
                            <?= (int) $test['id'] ?>
                        </td>

                        <td class="p-3">
                            <?= htmlspecialchars($test['question']) ?>
                        </td>

                        <td class="p-3 text-center">
                            <?= count($test['variants']) ?>
                        </td>

                        <td class="p-3 text-center">
                            <?= (int) $test['points'] ?>
                        </td>

                        <td class="p-3">
                            <div class="flex justify-center gap-2">

                                <a href="test-edit.php?id=<?= (int) $test['id'] ?>"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form action="test-delete.php" method="POST" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $test['id'] ?>">

                                    <button
                                        type="submit"
                                        onclick="return confirm('Rostdan ham öçirmoqçimisiz?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include './footer.php' ?>