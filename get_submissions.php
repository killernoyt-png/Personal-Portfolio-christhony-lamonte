<?php
header('Content-Type: application/json');

$file = 'contact_submissions.txt';

if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

$content = file_get_contents($file);
// Split records by one or more blank lines
$records = preg_split('/\r?\n\r?\n+/', trim($content));

$result = [];
foreach ($records as $rec) {
    $lines = preg_split('/\r?\n/', trim($rec));
    $entry = [
        'name' => '',
        'email' => '',
        'subject' => '',
        'message' => '',
    ];
    foreach ($lines as $line) {
        if (preg_match('/^Name:\s*(.*)$/i', $line, $m)) {
            $entry['name'] = trim($m[1]);
        } elseif (preg_match('/^Email:\s*(.*)$/i', $line, $m)) {
            $entry['email'] = trim($m[1]);
        } elseif (preg_match('/^Subject:\s*(.*)$/i', $line, $m)) {
            $entry['subject'] = trim($m[1]);
        } elseif (preg_match('/^Message:\s*(.*)$/i', $line, $m)) {
            // message may contain multiple lines, so append remainder if message already not empty
            $entry['message'] = trim($m[1]);
        } else {
            // Append continuation lines to message if any
            if (!empty($entry['message'])) {
                $entry['message'] .= "\n" . trim($line);
            }
        }
    }
    // Only include if at least one field set
    if (array_filter($entry)) {
        $result[] = $entry;
    }
}

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
