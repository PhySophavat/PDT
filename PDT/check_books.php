<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$total = \App\Models\Book::count();
echo "Total books: $total\n";

$withCover = \App\Models\Book::whereNotNull('cover_image')->where('cover_image', '!=', '')->count();
echo "Books with cover: $withCover\n";

$books = \App\Models\Book::whereNotNull('cover_image')
    ->where('cover_image', '!=', '')
    ->latest('id')
    ->take(20)
    ->get(['id', 'title', 'author', 'grade', 'cover_image']);

foreach($books as $b) {
    echo $b->id . ': ' . $b->title . ' | ' . ($b->author ?? 'N/A') . ' | Grade: ' . ($b->grade ?? 'N/A') . ' => ' . $b->cover_image . "\n";
}