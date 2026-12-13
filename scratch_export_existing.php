<?php
require __DIR__ . '/PDT/vendor/autoload.php';
$app = require_once __DIR__ . '/PDT/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$books = App\Models\Book::select('id', 'title', 'grade', 'course_subject_id', 'book_category_id', 'external_pdf_url')->get()->toArray();
file_put_contents(__DIR__ . '/scratch_existing_books.json', json_encode($books, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Exported " . count($books) . " existing books.\n";
