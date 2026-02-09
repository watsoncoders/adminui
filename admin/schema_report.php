<?php
declare(strict_types=1);
/* סקירה מלאה של כל הטבלאות/עמודות (RTL) */
require_once $_SERVER['DOCUMENT_ROOT'].'/private.php'; // נדרש: $mysqli מוכן
if (!isset($mysqli) || !($mysqli instanceof mysqli)) { die('DB לא מחובר'); }
$db = 'israelidb2'; // שנה אם צריך
$mysqli->set_charset('utf8mb4');
header('Content-Type: text/html; charset=UTF-8');
function q(mysqli $m, string $sql){ $r=$m->query($sql); if(!$r){die($m->error);} return $r; }
?>
<!doctype html><meta charset="utf-8"><body dir="rtl" style="font-family:Arial">
<h1>דוח סכימה למסד: <?=htmlspecialchars($db)?></h1>
<?php
$tables = [];
$res = q($mysqli, "SHOW TABLES FROM `$db`");
while($row=$res->fetch_array()) $tables[]=$row[0];

echo "<h2>טבלאות (".count($tables).")</h2><ul>";
foreach($tables as $t) echo "<li><b>$t</b></li>";
echo "</ul>";

foreach($tables as $t){
  echo "<h3>$t</h3>";
  $cols = q($mysqli, "
    SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_KEY, EXTRA
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA='$db' AND TABLE_NAME='$t'
    ORDER BY ORDINAL_POSITION
  ");
  echo "<table border=1 cellspacing=0 cellpadding=6><tr>
    <th>עמודה</th><th>סוג</th><th>NULL?</th><th>ברירת־מחדל</th><th>KEY</th><th>EXTRA</th></tr>";
  while($c=$cols->fetch_assoc()){
    echo "<tr><td>{$c['COLUMN_NAME']}</td><td>{$c['COLUMN_TYPE']}</td>
    <td>{$c['IS_NULLABLE']}</td><td>".htmlspecialchars((string)$c['COLUMN_DEFAULT'])."</td>
    <td>{$c['COLUMN_KEY']}</td><td>{$c['EXTRA']}</td></tr>";
  }
  echo "</table>";

  $idx = q($mysqli, "
    SELECT INDEX_NAME, SEQ_IN_INDEX, COLUMN_NAME, NON_UNIQUE
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA='$db' AND TABLE_NAME='$t'
    ORDER BY INDEX_NAME, SEQ_IN_INDEX
  ");
  echo "<details style='margin-top:8px'><summary>אינדקסים</summary><table border=1 cellspacing=0 cellpadding=6>
  <tr><th>אינדקס</th><th>#</th><th>עמודה</th><th>UNI?</th></tr>";
  while($i=$idx->fetch_assoc()){
    echo "<tr><td>{$i['INDEX_NAME']}</td><td>{$i['SEQ_IN_INDEX']}</td>
    <td>{$i['COLUMN_NAME']}</td><td>".($i['NON_UNIQUE']?'לא':'כן')."</td></tr>";
  }
  echo "</table></details>";

  $sample = q($mysqli, "SELECT * FROM `$t` LIMIT 10");
  echo "<details style='margin-top:8px'><summary>דוגמית נתונים</summary><pre>";
  while($r=$sample->fetch_assoc()){ echo htmlspecialchars(json_encode($r, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT))."\n"; }
  echo "</pre></details>";
}
?>
</body>
