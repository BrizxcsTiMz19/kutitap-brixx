<?php
// Reads news items from data/news.json.
//
// HOW THE OWNER ADDS NEWS: open data/news.json and copy one { ... } block
// to the top of the list, then change the date, title, summary and body.
// Keep the commas between blocks. Dates are YYYY-MM-DD.

/**
 * Returns news items, newest first.
 * @param int|null $limit  how many to return (null = all)
 */
function getNews(?int $limit = null): array
{
    $file = dirname(__DIR__) . '/data/news.json';
    if (!is_file($file)) {
        return [];
    }

    $items = json_decode(file_get_contents($file), true);

    // If the JSON is broken (e.g. a missing comma), show no news instead of crashing.
    if (!is_array($items)) {
        error_log('news.json could not be read: ' . json_last_error_msg());
        return [];
    }

    // Keep only items that have a valid date and a title
    $items = array_filter($items, function ($item) {
        return is_array($item)
            && !empty($item['title'])
            && isset($item['date'])
            && DateTime::createFromFormat('Y-m-d', $item['date']) !== false;
    });

    // Newest first ("2026-12-01" sorts after "2026-11-15" as plain text)
    usort($items, fn($a, $b) => strcmp($b['date'], $a['date']));

    return $limit === null ? $items : array_slice($items, 0, $limit);
}

/** Turns "2026-12-01" into "1 December 2026". */
function formatNewsDate(string $date): string
{
    return DateTime::createFromFormat('Y-m-d', $date)->format('j F Y');
}
