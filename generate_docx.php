<?php
$mdPath = __DIR__ . '/Laporan_Project_Akhir.md';
$docxPath = __DIR__ . '/Laporan_Project_Akhir.docx';
$content = file_get_contents($mdPath);
if ($content === false) {
    fwrite(STDERR, "Failed to read markdown file.\n");
    exit(1);
}
$lines = preg_split('/\r?\n/', $content);

function addParagraph($text, $isBold = false)
{
    $escaped = htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $t = '<w:t xml:space="preserve">' . $escaped . '</w:t>';
    if ($isBold) {
        return '<w:p><w:r><w:rPr><w:b/></w:rPr>' . $t . '</w:r></w:p>';
    }
    return '<w:p><w:r>' . $t . '</w:r></w:p>';
}

$body = '';
foreach ($lines as $line) {
    if (trim($line) === '') {
        $body .= '<w:p/>';
        continue;
    }
    if (strpos($line, '# ') === 0) {
        $body .= addParagraph(substr($line, 2), true);
        continue;
    }
    if (strpos($line, '## ') === 0) {
        $body .= addParagraph(substr($line, 3), true);
        continue;
    }
    if (strpos($line, '### ') === 0) {
        $body .= addParagraph(substr($line, 4), true);
        continue;
    }
    $body .= addParagraph($line);
}

$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">' .
'<w:body>' . $body . '</w:body></w:document>';

$stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">' .
'<w:style w:type="paragraph" w:styleId="Normal"><w:name w:val="Normal"/></w:style>' .
'</w:styles>';

$coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">' .
'<dc:title>Laporan Project Akhir Web Forum Diskusi</dc:title>' .
'<dc:creator>Laravel Project</dc:creator>' .
'<cp:lastModifiedBy>Laravel Project</cp:lastModifiedBy>' .
'<dcterms:created xsi:type="dcterms:W3CDTF">' . date('c') . '</dcterms:created>' .
'<dcterms:modified xsi:type="dcterms:W3CDTF">' . date('c') . '</dcterms:modified>' .
'</cp:coreProperties>';

$appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">' .
'<Application>Microsoft Office Word</Application>' .
'</Properties>';

$relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' .
'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>' .
'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>' .
'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>' .
'</Relationships>';

$contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' .
'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' .
'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' .
'<Default Extension="xml" ContentType="application/xml"/>' .
'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>' .
'<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>' .
'<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>' .
'<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>' .
'</Types>';

if (file_exists($docxPath)) {
    @unlink($docxPath);
}

$tempPath = $docxPath . '.tmp';
if (file_exists($tempPath)) {
    @unlink($tempPath);
}

$zip = new ZipArchive();
if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Cannot create temporary docx file.\n");
    exit(1);
}
$zip->addFromString('_rels/.rels', $relsXml);
$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('word/document.xml', $documentXml);
$zip->addFromString('word/styles.xml', $stylesXml);
$zip->addFromString('docProps/core.xml', $coreXml);
$zip->addFromString('docProps/app.xml', $appXml);
$zip->close();

if (file_exists($docxPath)) {
    @unlink($docxPath);
}

if (!@rename($tempPath, $docxPath)) {
    $fallbackPath = __DIR__ . '/Laporan_Project_Akhir_rebuild.docx';
    if (@rename($tempPath, $fallbackPath)) {
        fwrite(STDOUT, "Created $fallbackPath\n");
        exit(0);
    }
    fwrite(STDERR, "Cannot rename temporary file to final docx file.\n");
    exit(1);
}

fwrite(STDOUT, "Created $docxPath\n");
