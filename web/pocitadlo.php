<?php
// Jednoduché počítadlo návštěv, bez cookies a bez databáze.
// POST = započítat návštěvu (volá javascript/pocitadlo.js)
// GET  = zobrazit přehled
//
// Různé návštěvníky pozná podle otisku IP adresy a prohlížeče. Otisk je solený
// náhodnou hodnotou, která se každý den mění, a po skončení dne se maže.

date_default_timezone_set('Europe/Prague');

// Soubor vzniká až na serveru. Končí na .php a začíná exit, aby nešel stáhnout.
const SOUBOR = __DIR__ . '/pocitadlo-data.php';
const HLAVICKA = "<?php exit; ?>\n";

function nacti($f)
{
    $obsah = (string) stream_get_contents($f);
    $data = json_decode(substr($obsah, strlen(HLAVICKA)), true);
    return is_array($data) ? $data : ['datum' => '', 'sul' => '', 'otisky' => [], 'dny' => []];
}

header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    http_response_code(204);

    $prohlizec = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if ($prohlizec === '' || preg_match('/bot|crawl|spider|slurp|preview|headless/i', $prohlizec)) {
        exit;
    }

    $f = fopen(SOUBOR, 'c+');
    if (!$f || !flock($f, LOCK_EX)) {
        http_response_code(500);
        exit;
    }
    $data = nacti($f);
    $dnes = date('Y-m-d');

    if ($data['datum'] !== $dnes) {
        $data['datum'] = $dnes;
        $data['sul'] = bin2hex(random_bytes(16));
        $data['otisky'] = [];
    }

    // Za proxy (např. WEDOS Global) je skutečná adresa v X-Forwarded-For.
    $ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'])[0]);
    $otisk = hash('sha256', $data['sul'] . $ip . $prohlizec);

    $data['dny'][$dnes] = $data['dny'][$dnes] ?? ['lidi' => 0, 'zobrazeni' => 0];
    $data['dny'][$dnes]['zobrazeni']++;
    if (!isset($data['otisky'][$otisk])) {
        $data['otisky'][$otisk] = 1;
        $data['dny'][$dnes]['lidi']++;
    }

    rewind($f);
    ftruncate($f, 0);
    fwrite($f, HLAVICKA . json_encode($data));
    fclose($f);
    exit;
}

$dny = [];
if (is_file(SOUBOR) && ($f = fopen(SOUBOR, 'r'))) {
    flock($f, LOCK_SH);
    $dny = nacti($f)['dny'];
    fclose($f);
}
krsort($dny);
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Návštěvnost</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        td, th { padding: .3rem 1rem; text-align: right; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Návštěvnost</h1>
    <?php if (!$dny): ?>
        <p>Zatím žádné návštěvy.</p>
    <?php else: ?>
        <table>
            <tr><th>Den</th><th>Různých lidí</th><th>Zobrazených stránek</th></tr>
            <?php foreach ($dny as $den => $pocty): ?>
                <tr>
                    <td><?= date('j. n. Y', strtotime($den)) ?></td>
                    <td><?= (int) $pocty['lidi'] ?></td>
                    <td><?= (int) $pocty['zobrazeni'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
