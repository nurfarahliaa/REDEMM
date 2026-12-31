<?php
require '../includes/functions.php';
require_role(['admin']);
if (!class_exists('ZipArchive')) exit('Aktifkan extension=zip dalam php.ini, kemudian restart Apache.');

$rows = [['Rujukan','Email','Nama','IC','Pas Smart AI','Produk','Pax','Status','Tarikh daftar','Tarikh redeem','Program']];
$q = $db->query('SELECT reference_no,email,full_name,ic_number,smart_ai_pass_no,product_name,pax,redemption_status,r.created_at,redeemed_at,g.name program_name FROM redemptions r JOIN products p USING (product_id) JOIN programs g USING (program_id) ORDER BY r.created_at');
foreach ($q as $r) {
    $r['redemption_status'] = $r['redemption_status'] === 'redeemed' ? 'Redeemed' : 'Belum Redeem';
    $rows[] = array_values($r);
}

$xml = function ($v) {
    $v = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string)$v);
    return htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
};
$data = '';
foreach ($rows as $i => $row) {
    $data .= '<row>';
    foreach ($row as $c => $v) {
        if ($i > 0 && $c === 6) $data .= '<c><v>' . (int)$v . '</v></c>';          // Pax sebagai nombor
        else $data .= '<c t="inlineStr"' . ($i === 0 ? ' s="1"' : '') . '><is><t>' . $xml($v) . '</t></is></c>'; // IC kekal sebagai teks
    }
    $data .= '</row>';
}
$cols = '';
foreach ([18,30,34,18,20,30,8,15,21,21,30] as $i => $w) { $n = $i + 1; $cols .= "<col min=\"$n\" max=\"$n\" width=\"$w\" customWidth=\"1\"/>"; }

$main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
$rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
$pkg = 'http://schemas.openxmlformats.org/package/2006/relationships';
$type = 'application/vnd.openxmlformats-officedocument.spreadsheetml';
$files = [
 '[Content_Types].xml' => "<Types xmlns=\"http://schemas.openxmlformats.org/package/2006/content-types\"><Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/><Default Extension=\"xml\" ContentType=\"application/xml\"/><Override PartName=\"/xl/workbook.xml\" ContentType=\"$type.sheet.main+xml\"/><Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"$type.worksheet+xml\"/><Override PartName=\"/xl/styles.xml\" ContentType=\"$type.styles+xml\"/></Types>",
 '_rels/.rels' => "<Relationships xmlns=\"$pkg\"><Relationship Id=\"rId1\" Type=\"$rel/officeDocument\" Target=\"xl/workbook.xml\"/></Relationships>",
 'xl/workbook.xml' => "<workbook xmlns=\"$main\" xmlns:r=\"$rel\"><sheets><sheet name=\"Redemption\" sheetId=\"1\" r:id=\"rId1\"/></sheets></workbook>",
 'xl/_rels/workbook.xml.rels' => "<Relationships xmlns=\"$pkg\"><Relationship Id=\"rId1\" Type=\"$rel/worksheet\" Target=\"worksheets/sheet1.xml\"/><Relationship Id=\"rId2\" Type=\"$rel/styles\" Target=\"styles.xml\"/></Relationships>",
 'xl/styles.xml' => "<styleSheet xmlns=\"$main\"><fonts count=\"2\"><font><sz val=\"11\"/><name val=\"Calibri\"/></font><font><b/><sz val=\"11\"/><color rgb=\"FFFFFFFF\"/><name val=\"Calibri\"/></font></fonts><fills count=\"3\"><fill><patternFill patternType=\"none\"/></fill><fill><patternFill patternType=\"gray125\"/></fill><fill><patternFill patternType=\"solid\"><fgColor rgb=\"FF0B5D5E\"/></patternFill></fill></fills><borders count=\"1\"><border/></borders><cellStyleXfs count=\"1\"><xf/></cellStyleXfs><cellXfs count=\"2\"><xf xfId=\"0\"/><xf xfId=\"0\" fontId=\"1\" fillId=\"2\" applyFont=\"1\" applyFill=\"1\"/></cellXfs></styleSheet>",
 'xl/worksheets/sheet1.xml' => "<worksheet xmlns=\"$main\"><sheetViews><sheetView workbookViewId=\"0\"><pane ySplit=\"1\" topLeftCell=\"A2\" state=\"frozen\"/></sheetView></sheetViews><cols>$cols</cols><sheetData>$data</sheetData><autoFilter ref=\"A1:K" . count($rows) . "\"/></worksheet>",
];

$tmp = tempnam(sys_get_temp_dir(), 'xlsx');
$zip = new ZipArchive();
if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) exit('Gagal membuat fail Excel.');
foreach ($files as $name => $body) $zip->addFromString($name, '<?xml version="1.0" encoding="UTF-8"?>' . $body);
$zip->close();

header("Content-Type: $type.sheet");
header('Content-Disposition: attachment; filename="redemption_' . date('Ymd') . '.xlsx"');
header('Content-Length: ' . filesize($tmp));
readfile($tmp);
unlink($tmp);
