<?php
declare(strict_types=1);

session_start();

header('X-Content-Type-Options: nosniff');

const AREAS = ['Nutricion Animal', 'Pharma', 'VetPharma', 'Suplementos'];
// En este orden se muestran en el filtro de Nutrición Animal.
const ESPECIES = ['Ganadería', 'Lechería', 'Aves', 'Porcinos', 'Mascotas', 'Equinos', 'Ovinos'];

// Sólo para mostrar en inglés en el sitio público — el valor que se guarda
// y se usa como filtro (?especie=...) sigue siendo siempre el de ESPECIES.
const ESPECIES_EN = [
    'Aves' => 'Poultry',
    'Porcinos' => 'Swine',
    'Ganadería' => 'Cattle',
    'Mascotas' => 'Pets',
    'Lechería' => 'Dairy',
    'Equinos' => 'Equine',
    'Ovinos' => 'Sheep',
];

// Cómo se MUESTRA cada área (ej. la categoría de una noticia, el área de un
// producto). El valor que se guarda en la base es siempre el de AREAS, sin
// acento; estos mapas sólo definen la etiqueta que ve el usuario, así que
// "Nutricion Animal" se escribe bien en pantalla en los dos idiomas.
const AREAS_ES = [
    'Nutricion Animal' => 'Nutrición Animal',
    'Pharma' => 'Pharma',
    'VetPharma' => 'VetPharma',
    'Suplementos' => 'Suplementos',
];

const AREAS_EN = [
    'Nutricion Animal' => 'Animal Nutrition',
    'Pharma' => 'Pharma',
    'VetPharma' => 'VetPharma',
    'Suplementos' => 'Supplements',
];

/* ------------------------------------- catálogo Pharma / VetPharma / Suplementos */

/** Áreas que usan el catálogo por país + categoría (no por especie). */
const AREAS_PHARMA = ['Pharma', 'VetPharma', 'Suplementos'];

/** Países donde se comercializa. "TODOS" en la planilla = los tres. */
const PAISES = ['Uruguay', 'Argentina', 'Paraguay'];

/** Código ISO de cada país, para la bandera (flagcdn.com). */
const PAISES_ISO = ['Uruguay' => 'uy', 'Argentina' => 'ar', 'Paraguay' => 'py'];

const PHARMA_EMAIL = 'pharma@insalcor.com';

/** WhatsApp para consultas por productos de Nutrición Animal (095 536 347). */
const NUTRICION_WHATSAPP = '59895536347';

/**
 * Categorías del filtro lateral, por área, en el orden en que se muestran
 * (el del documento "Filtros Pharma"). Es el valor que se guarda en
 * `productos.categoria`; se valida en PHP (no con CHECK) para poder sumar
 * categorías sin reconstruir la tabla. Nutrición no usa categoría.
 */
const CATEGORIAS_PHARMA = [
    'Excipientes', 'APIs', 'Cápsulas', 'Material de empaque',
    'Recubrimiento', 'Nutrición celular', 'Vitaminas',
];
const CATEGORIAS_POR_AREA = [
    'Nutricion Animal' => [],
    'Pharma' => CATEGORIAS_PHARMA,
    'VetPharma' => CATEGORIAS_PHARMA,
    'Suplementos' => [
        'Activos', 'Proteínas', 'Creatinas', 'Aminoácidos', 'Extractos',
        'Hidratos de carbono', 'Grasas', 'Minerales', 'Vitaminas',
    ],
];

/**
 * Cómo se agrupan los productos dentro de cada categoría: bajo un encabezado
 * por marca (`representada`) o por `subgrupo` (grupo terapéutico de los APIs,
 * tipo de vitamina). Las categorías que no figuran acá se listan sin agrupar.
 */
const CATEGORIAS_AGRUPAR_POR = [
    'Excipientes' => 'representada',
    'Cápsulas' => 'representada',
    'Material de empaque' => 'representada',
    'APIs' => 'subgrupo',
    'Vitaminas' => 'subgrupo',
];

/**
 * Categorías que, además del encabezado, tienen un tercer filtro en el
 * sidebar (marca o grupo terapéutico, según CATEGORIAS_AGRUPAR_POR). Pedido
 * del cliente: las cuatro primeras de Pharma; el resto se lista sin filtrar.
 */
const CATEGORIAS_CON_SUBFILTRO = ['Excipientes', 'APIs', 'Cápsulas', 'Material de empaque'];

// Sólo para mostrar en inglés: lo que se guarda es siempre el valor en español.
const CATEGORIAS_EN = [
    'Excipientes' => 'Excipients',
    'APIs' => 'APIs',
    'Cápsulas' => 'Capsules',
    'Material de empaque' => 'Packaging materials',
    'Recubrimiento' => 'Coatings',
    'Nutrición celular' => 'Cell nutrition',
    'Vitaminas' => 'Vitamins',
    'Activos' => 'Actives',
    'Proteínas' => 'Proteins',
    'Creatinas' => 'Creatines',
    'Aminoácidos' => 'Amino acids',
    'Extractos' => 'Extracts',
    'Hidratos de carbono' => 'Carbohydrates',
    'Grasas' => 'Fats',
    'Minerales' => 'Minerals',
];

// Subgrupos conocidos (los de la planilla). Uno nuevo que no esté acá se
// muestra en español, sin romper nada.
const SUBGRUPOS_EN = [
    'Analgésicos y antiinflamatorios (AINE)' => 'Analgesics and anti-inflammatories (NSAIDs)',
    'Anestésicos locales' => 'Local anesthetics',
    'Antibióticos' => 'Antibiotics',
    'Antifúngicos' => 'Antifungals',
    'Antiparasitarios internos' => 'Internal antiparasitics',
    'Antisépticos y dermatológicos' => 'Antiseptics and dermatologicals',
    'Antivirales' => 'Antivirals',
    'Articulares y nutracéuticos' => 'Joint health and nutraceuticals',
    'Cardiovasculares y metabólicos' => 'Cardiovascular and metabolic',
    'Corticoides' => 'Corticosteroids',
    'Digestivos' => 'Digestive',
    'Ectoparasiticidas e insecticidas' => 'Ectoparasiticides and insecticides',
    'Endectocidas (lactonas macrocíclicas)' => 'Endectocides (macrocyclic lactones)',
    'Excipientes y auxiliares' => 'Excipients and auxiliaries',
    'Hormonas y reproducción' => 'Hormones and reproduction',
    'Laxante' => 'Laxatives',
    'Minerales y electrolitos' => 'Minerals and electrolytes',
    'Oftalmológicos' => 'Ophthalmics',
    'Otros' => 'Others',
    'Parenteral' => 'Parenteral',
    'Psicotrópicos y SNC' => 'Psychotropics and CNS',
    'Respiratorios y antialérgicos' => 'Respiratory and antiallergics',
    'Vitamina liposoluble' => 'Fat-soluble vitamins',
    'Vitamina hidrosoluble' => 'Water-soluble vitamins',
    'Vitaminoide' => 'Vitamin-like compounds',
];

const ESTADOS = ['draft', 'published'];

/**
 * Alta de usuarios desde el sitio. Está cerrada: las cuentas se crean a mano.
 * Poner en true vuelve a habilitar /admin/register.php y la acción `register`
 * de la API; no hace falta tocar nada más.
 */
const REGISTRO_HABILITADO = false;

function root_path(): string
{
    return dirname(__DIR__);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dataDir = root_path() . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }

    $dbFile = $dataDir . '/insalcor.sqlite';
    $isNew = !file_exists($dbFile);

    $pdo = new PDO('sqlite:' . $dbFile, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    if ($isNew || needs_schema($pdo)) {
        $schema = file_get_contents($dataDir . '/schema.sql');
        $pdo->exec($schema);
    }

    return $pdo;
}

function needs_schema(PDO $pdo): bool
{
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
    return $stmt->fetch() === false;
}

function json_response(mixed $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(string $message, int $status = 400): void
{
    json_response(['ok' => false, 'error' => $message], $status);
}

function read_json_body(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, username, created_at FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function require_auth(): array
{
    $user = current_user();
    if (!$user) {
        json_error('No autenticado', 401);
    }
    return $user;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function require_csrf(?array $body = null): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($body['csrf_token'] ?? ($_POST['csrf_token'] ?? ''));
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $token)) {
        json_error('CSRF inválido', 403);
    }
}

function sanitize_html(?string $html): string
{
    if ($html === null || $html === '') {
        return '';
    }

    $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><a><h1><h2><h3><h4><blockquote><span>';
    $clean = strip_tags($html, $allowed);

    // Strip event handlers and javascript: URLs
    $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
    $clean = preg_replace('/href\s*=\s*("|\')\s*javascript:[^"\']*\1/i', 'href="#"', $clean) ?? $clean;

    return $clean;
}

function sanitize_text(?string $value): string
{
    return trim(strip_tags((string) $value));
}

function now_sql(): string
{
    return gmdate('Y-m-d H:i:s');
}

/**
 * Extrae el ID de un video de YouTube desde cualquier formato de URL usual:
 * youtube.com/watch?v=ID, youtu.be/ID, youtube.com/embed/ID, youtube.com/shorts/ID.
 * Devuelve null si no se pudo reconocer.
 */
function extraer_youtube_id(?string $url): ?string
{
    $url = trim((string) $url);
    if ($url === '') {
        return null;
    }
    $patrones = [
        '~youtu\.be/([A-Za-z0-9_-]{11})~',
        '~[?&]v=([A-Za-z0-9_-]{11})~',
        '~youtube\.com/embed/([A-Za-z0-9_-]{11})~',
        '~youtube\.com/shorts/([A-Za-z0-9_-]{11})~',
    ];
    foreach ($patrones as $patron) {
        if (preg_match($patron, $url, $m)) {
            return $m[1];
        }
    }
    // Por si ya viene solo el ID (11 caracteres, sin espacios ni barras).
    if (preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) {
        return $url;
    }
    return null;
}

/* ------------------------------------------------------ traducción automática */

/**
 * Cuánto puede durar la traducción dentro de un guardado. En Windows, PHP corta
 * a los 30 segundos reales, contando la espera a MyMemory: una noticia larga no
 * llegaba y se perdía el guardado entero. Ahora primero se guarda y después se
 * traduce hasta este límite; si falta, el panel pide seguir (ver app.js).
 */
const TRADUCCION_SEGUNDOS = 15;

/** Estado de la traducción en este pedido: hora límite y si algo la cortó. */
function traduccion_estado(?string $corte = null): array
{
    static $e = null;
    $e ??= ['limite' => microtime(true) + TRADUCCION_SEGUNDOS, 'corte' => ''];
    if ($corte !== null) {
        $e['corte'] = $corte;
    }
    return $e;
}

/**
 * Tablas auxiliares, se crean solas la primera vez:
 *  - traducciones_cache: cada fragmento ya traducido, para no volver a pedirlo
 *    (MyMemory tiene un cupo diario de caracteres) y para poder retomar.
 *  - traducciones_auto: qué textos en inglés puso la traducción automática. Si
 *    alguien los cambia, dejan de coincidir y no se vuelven a pisar.
 */
function traduccion_tablas(): PDO
{
    static $listo = false;
    if (!$listo) {
        db()->exec('CREATE TABLE IF NOT EXISTS traducciones_cache (hash TEXT PRIMARY KEY, en TEXT NOT NULL)');
        db()->exec('CREATE TABLE IF NOT EXISTS traducciones_auto (
            tabla TEXT NOT NULL, registro_id INTEGER NOT NULL, campo TEXT NOT NULL, hash_en TEXT NOT NULL,
            PRIMARY KEY (tabla, registro_id, campo))');
        $listo = true;
    }
    return db();
}

/** Traduce un fragmento, usando primero lo ya traducido. null si no se pudo. */
function traducir_fragmento(string $texto): ?string
{
    $hash = sha1($texto);
    $stmt = traduccion_tablas()->prepare('SELECT en FROM traducciones_cache WHERE hash = ?');
    $stmt->execute([$hash]);
    $en = $stmt->fetchColumn();
    $stmt->closeCursor();
    if ($en !== false) {
        return (string) $en;
    }

    $estado = traduccion_estado();
    if ($estado['corte'] !== '') {
        return null;
    }
    if (microtime(true) > $estado['limite']) {
        traduccion_estado('sigue');
        return null;
    }
    $en = traducir_mymemory_fragmento($texto);
    if ($en === null) {
        traduccion_estado('pendiente');
        return null;
    }
    db()->prepare('INSERT OR REPLACE INTO traducciones_cache (hash, en) VALUES (?, ?)')->execute([$hash, $en]);
    return $en;
}

/**
 * Traduce un fragmento de texto plano (sin HTML) del español al inglés
 * usando la API pública y gratuita de MyMemory (no requiere API key).
 * Devuelve null si falla (sin conexión, límite superado, respuesta rara,
 * etc.) — nunca lanza una excepción, para no cortar el guardado del
 * contenido si la traducción automática no está disponible en el momento.
 *
 * MyMemory acepta un máximo razonable de caracteres por consulta; los
 * textos largos hay que partirlos antes de llamar a esta función
 * (ver auto_traducir_fragmentos()).
 */
function traducir_mymemory_fragmento(string $texto, string $de = 'es', string $a = 'en'): ?string
{
    $texto = trim($texto);
    if ($texto === '') {
        return '';
    }

    $url = 'https://api.mymemory.translated.net/get?' . http_build_query([
        'q' => $texto,
        'langpair' => "$de|$a",
    ]);

    $context = stream_context_create([
        'http' => ['timeout' => 7, 'ignore_errors' => true],
        'https' => ['timeout' => 7, 'ignore_errors' => true],
    ]);

    $respuesta = @file_get_contents($url, false, $context);
    if ($respuesta === false) {
        return null;
    }

    $json = json_decode($respuesta, true);
    $estado = (int) ($json['responseStatus'] ?? 0);
    $traduccion = $json['responseData']['translatedText'] ?? null;

    if ($estado !== 200 || !is_string($traduccion) || $traduccion === '') {
        return null;
    }
    // MyMemory a veces devuelve un aviso de cuota como si fuera la traducción.
    if (stripos($traduccion, 'MYMEMORY WARNING') !== false) {
        return null;
    }

    return html_entity_decode($traduccion, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Parte un texto en fragmentos de a lo sumo $max bytes (MyMemory acepta 500
 * bytes por consulta, y cada letra con acento ocupa dos), cortando en
 * límites de oración cuando se puede (para no cortar una idea a la mitad).
 *
 * @return string[]
 */
function dividir_en_fragmentos(string $texto, int $max = 480): array
{
    $texto = trim($texto);
    if ($texto === '') {
        return [];
    }
    if (strlen($texto) <= $max) {
        return [$texto];
    }

    $oraciones = preg_split('/(?<=[.!?])\s+/u', $texto) ?: [$texto];
    $fragmentos = [];
    $actual = '';
    foreach ($oraciones as $oracion) {
        if ($actual !== '' && strlen($actual . ' ' . $oracion) > $max) {
            $fragmentos[] = trim($actual);
            $actual = $oracion;
        } else {
            $actual = $actual === '' ? $oracion : $actual . ' ' . $oracion;
        }
    }
    if ($actual !== '') {
        $fragmentos[] = trim($actual);
    }

    // Si una oración sola ya supera el límite, la cortamos a la fuerza.
    $final = [];
    foreach ($fragmentos as $f) {
        if (strlen($f) <= $max) {
            $final[] = $f;
            continue;
        }
        foreach (mb_str_split($f, intdiv($max, 2)) as $trozo) {
            $final[] = $trozo;
        }
    }
    return $final;
}

/**
 * Traduce un texto plano (título, extracto, nombre de producto...) del
 * español al inglés. Devuelve '' si no se pudo traducir (sin conexión,
 * límite superado, etc.) — el llamador debe tratar '' como "dejar vacío,
 * ya se completará a mano o en un guardado posterior".
 */
function auto_traducir(?string $texto): string
{
    $texto = trim((string) $texto);
    if ($texto === '') {
        return '';
    }

    $fragmentos = dividir_en_fragmentos($texto);
    $traducidos = [];
    foreach ($fragmentos as $fragmento) {
        $t = traducir_fragmento($fragmento);
        if ($t === null) {
            return ''; // preferimos no guardar una traducción a medias
        }
        $traducidos[] = $t;
    }
    return implode(' ', $traducidos);
}

/** Traduce un texto respetando los espacios de los bordes. null si no se pudo. */
function auto_traducir_tramo(string $texto): ?string
{
    preg_match('/^([\s\x{2060}\x{200B}]*)(.*?)([\s\x{2060}\x{200B}]*)$/us', $texto, $m);
    $centro = trim($m[2] ?? $texto);
    if (!preg_match('/\pL/u', $centro)) {
        return $texto;
    }
    $en = auto_traducir($centro);
    if ($en === '') {
        return null;
    }
    return (preg_match('/\s/u', $m[1] ?? '') ? ' ' : '') . $en . (preg_match('/\s/u', $m[3] ?? '') ? ' ' : '');
}

/**
 * Junta el texto de un párrafo o ítem en tramos con el mismo formato.
 * @return array<int, array{0: string, 1: string, 2: string}> [etiquetas de apertura, cierre, texto]
 */
function html_tramos(DOMNode $nodo, string $abre = '', string $cierra = '', array $tramos = []): array
{
    foreach ($nodo->childNodes as $hijo) {
        if ($hijo instanceof DOMText) {
            $n = count($tramos);
            if ($n && $tramos[$n - 1][0] === $abre) {
                $tramos[$n - 1][2] .= $hijo->data;
            } elseif ($hijo->data !== '') {
                $tramos[] = [$abre, $cierra, $hijo->data];
            }
            continue;
        }
        if (!$hijo instanceof DOMElement) {
            continue;
        }
        $tag = ['b' => 'strong', 'i' => 'em'][$hijo->tagName] ?? $hijo->tagName;
        if ($tag === 'a') {
            $href = htmlspecialchars($hijo->getAttribute('href'), ENT_QUOTES, 'UTF-8');
            $tramos = html_tramos($hijo, $abre . '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">', '</a>' . $cierra, $tramos);
        } elseif (in_array($tag, ['strong', 'em', 'u'], true)) {
            $tramos = html_tramos($hijo, $abre . "<$tag>", "</$tag>" . $cierra, $tramos);
        } elseif ($tag === 'br') {
            $tramos[] = ['<br>', '', ''];
        } else {
            $tramos = html_tramos($hijo, $abre, $cierra, $tramos);
        }
    }
    return $tramos;
}

/**
 * Traduce contenido HTML simple (el que genera el editor Quill) del español al
 * inglés, párrafo por párrafo, conservando títulos, listas, links y negritas.
 * Una negrita suelta en medio de una oración se pierde: traducir la oración
 * partida daría un inglés peor. Devuelve '' si no se pudo completar.
 */
function auto_traducir_html(?string $html): string
{
    $html = trim((string) $html);
    if ($html === '' || trim(strip_tags($html)) === '') {
        return '';
    }

    $doc = new DOMDocument();
    $previo = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>');
    libxml_clear_errors();
    libxml_use_internal_errors($previo);

    $traducir = function (DOMNode $nodo) use (&$traducir): ?string {
        $salida = '';
        $suelto = null; // texto fuera de todo párrafo
        $cerrar = function () use (&$suelto, &$salida): bool {
            if ($suelto !== null && trim($suelto) !== '') {
                $en = auto_traducir_tramo(trim($suelto));
                if ($en === null) {
                    return false;
                }
                $salida .= '<p>' . htmlspecialchars($en, ENT_QUOTES, 'UTF-8') . '</p>';
            }
            $suelto = null;
            return true;
        };
        foreach ($nodo->childNodes as $hijo) {
            $tag = $hijo instanceof DOMElement ? $hijo->tagName : '';
            if (in_array($tag, ['ul', 'ol', 'blockquote', 'div'], true)
                && ($tag !== 'blockquote' || $hijo->getElementsByTagName('p')->length)) {
                $dentro = $cerrar() ? $traducir($hijo) : null;
                if ($dentro === null) {
                    return null;
                }
                $salida .= $tag === 'div' ? $dentro : "<$tag>$dentro</$tag>";
            } elseif (in_array($tag, ['p', 'li', 'h1', 'h2', 'h3', 'h4', 'blockquote'], true)) {
                $dentro = $cerrar() ? auto_traducir_bloque($hijo) : null;
                if ($dentro === null) {
                    return null;
                }
                $lista = $hijo->getAttribute('data-list');
                $attr = in_array($lista, ['bullet', 'ordered'], true) ? " data-list=\"$lista\"" : '';
                $salida .= "<$tag$attr>$dentro</$tag>";
            } elseif ($tag === 'br') {
                if (!$cerrar()) {
                    return null;
                }
            } else {
                $suelto .= $hijo->textContent;
            }
        }
        return $cerrar() ? $salida : null;
    };

    return $traducir($doc->getElementsByTagName('body')->item(0)) ?? '';
}

/** Traduce el interior de un párrafo o ítem de lista. null si no se pudo. */
function auto_traducir_bloque(DOMNode $bloque): ?string
{
    $tramos = array_values(array_filter(html_tramos($bloque), fn ($t) => $t[0] === '<br>' || trim($t[2]) !== ''));
    if (!$tramos) {
        return '<br>';
    }
    // Formato en medio de la oración: se traduce entera, sin ese formato.
    $especial = array_filter($tramos, fn ($t) => str_contains($t[0], '<a ') || $t[0] === '<br>');
    $titulo = count($tramos) === 2 && $tramos[0][0] !== '' && $tramos[1][0] === '';
    if (count($tramos) > 1 && !$especial && !$titulo) {
        $tramos = [['', '', implode('', array_column(html_tramos($bloque), 2))]];
    }
    $salida = '';
    foreach ($tramos as [$abre, $cierra, $texto]) {
        $en = auto_traducir_tramo($texto);
        if ($en === null) {
            return null;
        }
        $salida .= $abre . htmlspecialchars($en, ENT_QUOTES, 'UTF-8') . $cierra;
    }
    return trim($salida);
}

/** Sólo el texto, para saber si cambió lo escrito y no el formato. */
function texto_comparable(?string $html): string
{
    $plano = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $plano) ?? $plano);
}

/**
 * Pone al día el inglés de un registro YA guardado. Un campo se traduce si:
 *  - está vacío;
 *  - el español cambió y el inglés lo había puesto la traducción automática;
 *  - se pidió desde el panel ("Volver a traducir todo").
 * Un inglés cargado o corregido a mano no se toca.
 *
 * @param array<string,string> $campos   campo en español => 'texto' | 'html'
 * @param array|null           $antes    la fila antes de guardar (null si es nueva)
 * @param array                $body     lo que mandó el panel
 * @return string 'ok' | 'sigue' (faltó tiempo) | 'pendiente' (el servicio no
 *                respondió o se agotó el cupo) | 'manual' (hay inglés viejo que
 *                no se tocó por no saber si lo corrigió alguien)
 */
function completar_traducciones(string $tabla, int $id, array $campos, ?array $antes, array $body): string
{
    $pdo = traduccion_tablas();
    @set_time_limit(60);
    traduccion_estado();
    $forzar = !empty($body['retraducir']);

    $stmt = $pdo->prepare("SELECT * FROM $tabla WHERE id = ?");
    $stmt->execute([$id]);
    $fila = $stmt->fetch();
    $stmt->closeCursor();
    $stmt = $pdo->prepare('SELECT campo, hash_en FROM traducciones_auto WHERE tabla = ? AND registro_id = ?');
    $stmt->execute([$tabla, $id]);
    $autos = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    $pendientes = [];
    $manual = false;
    foreach ($campos as $campo => $tipo) {
        $en = (string) $fila[$campo . '_en'];
        if (trim((string) ($body[$campo . '_en'] ?? '')) !== '') {
            continue; // vino escrito a mano en este guardado
        }
        $esAuto = $en !== '' && ($autos[$campo] ?? '') === sha1($en);
        $cambio = $antes !== null && (string) $antes[$campo] !== (string) $fila[$campo];
        if ($en === '' || $forzar || ($cambio && $esAuto)) {
            // Se vacía primero: mientras falte, el sitio muestra el español y
            // no una traducción de un texto que ya no está.
            if ($en !== '') {
                $pdo->prepare("UPDATE $tabla SET {$campo}_en = '' WHERE id = ?")->execute([$id]);
            }
            if (texto_comparable($fila[$campo]) !== '') {
                $pendientes[$campo] = $tipo;
            }
        } elseif ($cambio && texto_comparable($antes[$campo]) !== texto_comparable($fila[$campo])) {
            $manual = true;
        }
    }

    foreach ($pendientes as $campo => $tipo) {
        $en = $tipo === 'html' ? auto_traducir_html($fila[$campo]) : auto_traducir($fila[$campo]);
        if ($en === '') {
            return traduccion_estado()['corte'] ?: 'pendiente';
        }
        // Sólo si nadie cambió el español mientras tanto.
        $stmt = $pdo->prepare("UPDATE $tabla SET {$campo}_en = ? WHERE id = ? AND $campo = ?");
        $stmt->execute([$en, $id, $fila[$campo]]);
        if ($stmt->rowCount()) {
            $pdo->prepare('INSERT OR REPLACE INTO traducciones_auto (tabla, registro_id, campo, hash_en) VALUES (?, ?, ?, ?)')
                ->execute([$tabla, $id, $campo, sha1($en)]);
        }
    }
    return $manual ? 'manual' : 'ok';
}
