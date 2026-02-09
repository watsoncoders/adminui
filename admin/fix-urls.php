<?php
/**
 * Run this to fix the hardcoded URLs
 * URL: https://2.hashuk.net/wp-content/plugins/ibos-admin-ui/fix-urls.php
 */

// 1. DYNAMICALLY GET CURRENT DOMAIN
// We use the server variable so you don't have to type it manually.
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$currentDomain = $protocol . "://" . $_SERVER['HTTP_HOST']; 
// Result: "https://2.hashuk.net"

// 2. DEFINE SEARCH STRING
// This is the specific long URL you asked to find
$searchString = 'http://www.israeli-expert.co.il/3.hashuk.net/public_html';

// 3. START REPLACEMENT
$dir = __DIR__;
$count = 0;

echo "<h2>Fixing URLs</h2>";
echo "Searching for: <code>" . $searchString . "</code><br>";
echo "Replacing with: <code>" . $currentDomain . "</code><br><hr>";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
);

foreach ($iterator as $file) {
    // Only scan text-based files
    if (!in_array(pathinfo($file, PATHINFO_EXTENSION), ['php', 'html', 'js', 'css', 'sql'])) continue;
    if ($file->getFilename() == basename(__FILE__)) continue; // Skip this script

    $content = file_get_contents($file);
    
    if (strpos($content, $searchString) !== false) {
        // Perform the replacement
        $newContent = str_replace($searchString, $currentDomain, $content);
        
        if (file_put_contents($file, $newContent)) {
            echo "<div style='color:green'>Fixed: " . $file->getPathname() . "</div>";
            $count++;
        }
    }
}

if ($count == 0) {
    echo "<h3>No files found with that specific URL.</h3>";
} else {
    echo "<h3>SUCCESS! Updated $count files.</h3>";
    echo "<p>Please delete this file (fix-urls.php) now.</p>";
}
?>