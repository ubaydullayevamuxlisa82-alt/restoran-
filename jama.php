<?php
// ===== BAZAGA ULANISH =====
$pdo = new PDO("mysql:host=127.0.0.1;dbname=avtoturargoh;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$amal = $_GET['amal'] ?? 'royxat';      // royxat | create | edit | delete
id  =(int)(_GET['id'] ?? 0);
$xato = '';

$maydonlar = [
    'brand'        => 'Marka',
    'model'        => 'Model',
    'plate_number' => 'Davlat raqami',
    'color'        => 'Rangi',
    'year'         => 'Yili',
    'owner_id'     => 'Ega ID',
];
qiymat=arrayfillkeys(arraykeys(maydonlar), '');

$xabarlar = [
    'qoshildi'   => "Yangi ma'lumot muvaffaqiyatli qo'shildi!",
    'yangilandi' => "Ma'lumot muvaffaqiyatli yangilandi!",
    'ochirildi'  => "Ma'lumot o'chirildi!",
];

// ===== O'CHIRISH =====
if ($amal == 'delete') {
    pdo->prepare("DELETEFROMvehiclesWHEREid=?")->execute([id]);
    header("Location: index.php?xabar=ochirildi");
    exit;
}

// ===== TAHRIRLASH: eski ma'lumotni formaga yuklash =====
if ($amal == 'edit') {
    $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
    stmt->execute([id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) die("Ma'lumot topilmadi");
    qiymat=arrayintersectkey(row, $qiymat);
}

// ===== FORMA YUBORILGANDA (CREATE yoki EDIT) =====
if ($_SERVER['REQUEST_METHOD'] == 'POST' && in_array($amal, ['create', 'edit'])) {
    foreach ($maydonlar as $kalit => $nom) {
        qiymat[kalit] = trim($_POST[$kalit] ?? '');
    }

    if (in_array('', $qiymat, true)) {
        $xato = "Xato: barcha maydonlarni to'ldiring!";
    } else {
        try {
            if ($amal == 'create') {
                $stmt = $pdo->prepare("INSERT INTO vehicles (brand, model, plate_number, color, year, owner_id)
                                       VALUES (?, ?, ?, ?, ?, ?)");
                stmt->execute(arrayvalues(qiymat));
                header("Location: index.php?xabar=qoshildi");
            } else {
                $stmt = $pdo->prepare("UPDATE vehicles SET brand=?, model=?, plate_number=?, color=?, year=?, owner_id=?
                                       WHERE id = ?");
                stmt->execute([...arrayvalues(qiymat), $id]);
                header("Location: index.php?xabar=yangilandi");
            }
            exit;
        } catch (PDOException $e) {
            $xato = "Xato: ma'lumot saqlanmadi!";
        }
    }
}

// ===== RO'YXAT (oxirgi qo'shilgani tepada) =====
$vehicles = [];
$sahifalar = 1;
page=max(1,(int)(_GET['page'] ?? 1));
if ($amal == 'royxat') {
    $limit  = 10;
    offset=(page - 1) * $limit;
    $jami = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
    sahifalar=max(1,ceil(jami / $limit));
    $vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY id DESC LIMIT $limit OFFSET $offset")
                    ->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: "Times New Roman", serif; margin: 0; background: #fff; }
        .menu { text-align: center; padding: 14px 0; border-bottom: 1px solid #ccc; }
        .menu a { color: #222; text-decoration: none; padding: 6px 12px; margin: 0 10px; border-radius: 8px; font-size: 17px; }
        .menu a.active { background: #e6e6e6; }
        .content { padding: 20px; text-align: center; }

        .create-box { text-align: right; padding-right: 30px; margin-bottom: 20px; }
        .btn-create { display: inline-block; background: #e6e6e6; color: #222; border: 1px solid #888;
                      padding: 7px 16px; border-radius: 8px; text-decoration: none; font-size: 17px; }
        .btn-create i { margin-right: 5px; }

        table { border-collapse: collapse; margin: auto; }
        th, td { border: 1px solid #000; padding: 5px 9px; }
        .amal a { color: #222; margin: 0 3px; }

        .pagination { margin-top: 20px; }
        .pagination a { display: inline-block; padding: 7px 14px; margin: 0 6px; border: 1px solid #888;
                        border-radius: 4px; text-decoration: none; color: #222; }
        .pagination a.active { background: #e6e6e6; }

        fieldset { width: 300px; margin: 16px auto; padding: 14px; text-align: left; border: 1px solid #777; }
        label { display: block; font-size: 15px; margin-bottom: 3px; }
        input { display: block; width: 100%; box-sizing: border-box; padding: 9px; margin-bottom: 11px;
                border: 2px solid #666; border-radius: 8px; font-size: 15px; font-family: inherit; }
        button { background: #2f3fd6; color: #fff; border: 2px solid #1a2490; padding: 8px 20px;
                 border-radius: 8px; font-size: 15px; cursor: pointer; }
        .bekor { margin-left: 14px; color: #222; }
        .ok { font-size: 17px; }
        .xato { color: red; }
    </style>
</head>
<body>

<div class="menu">
    <a href="#">Home</a>
    <a href="index.php" class="active">Transportlar</a>
    <a href="#">Egalar</a>
    <a href="#">Joylar</a>
    <a href="#">Kirish-chiqish</a>
    <a href="#">Login</a>
    <a href="#">Registration</a>
</div>

<div class="content">

<?php if ($amal == 'royxat'): ?>

    <!-- ===== JADVAL ===== -->
    <div class="create-box">
        <a href="?amal=create" class="btn-create"><i class="fa-solid fa-plus"></i>Create</a>
    </div>

    <?php if (isset(xabarlar[_GET['xabar'] ?? ''])): ?>
        <p class="ok">✔ <?= xabarlar[_GET['xabar']] ?></p>
    <?php endif ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Marka</th>
            <th>Model</th>
            <th>Davlat raqami</th>
            <th>Rangi</th>
            <th>Amal</th>
        </tr>
        <?php foreach ($vehicles as $v): ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= htmlspecialchars($v['brand']) ?></td>
            <td><?= htmlspecialchars($v['model']) ?></td>
            <td><?= htmlspecialchars($v['plate_number']) ?></td>
            <td><?= htmlspecialchars($v['color']) ?></td>
            <td class="amal">
                <a href="?amal=edit&id=<?= $v['id'] ?>" title="Tahrirlash"><i class="fa-solid fa-pencil"></i></a>
                <a href="#" title="Ko'rish"><i class="fa-solid fa-eye"></i></a>
                <a href="?amal=delete&id=<?= $v['id'] ?>" title="O'chirish"
                   onclick="return confirm('O\'chirilsinmi?')"><i class="fa-solid fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach ?>
    </table>

    <div class="pagination">
        <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">«</a><?php endif ?>
        <?php for ($i = 1; $i <= $sahifalar; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor ?>
        <?php if ($page < $sahifalar): ?><a href="?page=<?= $page + 1 ?>">»</a><?php endif ?>
    </div>

<?php else: ?>

    <!-- ===== FORMA (CREATE va EDIT uchun bitta) ===== -->
    <form method="post">
        <fieldset>
            <legend><?= $amal == 'create' ? "Ma'lumotni kiriting" : "Tahrirlash oynasi (ID: $id)" ?></legend>

            <?php if ($xato): ?><p class="xato"><?= $xato ?></p><?php endif ?>

            <?php foreach ($maydonlar as $kalit => $nom): ?>
                <label><?= $nom ?></label>
                <input type="<?= in_array($kalit, ['year', 'owner_id']) ? 'number' : 'text' ?>"
                       name="<?= kalit?>"value="<?=htmlspecialchars(qiymat[$kalit]) ?>">
            <?php endforeach ?>

            <button type="submit"><?= $amal == 'create' ? 'Saqlash' : 'Yangilash' ?></button>
            <a href="index.php" class="bekor">Bekor qilish</a>
        </fieldset>
    </form>

<?php endif ?>

</div>
</body>
</html>



