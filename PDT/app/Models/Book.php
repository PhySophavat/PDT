<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Book extends Model
{
    use LogsActivity;

    protected string $activityModule = 'បណ្ណាល័យ';

    protected $fillable = [
        'book_category_id',
        'course_subject_id',
        'isbn',
        'grade',
        'level',
        'title',
        'author',
        'publisher',
        'edition',
        'publication_year',
        'cover_image',
        'cover_image_url',
        'external_pdf_url',
        'quantity',
        'available_copies',
        'views_count',
        'allow_download',
        'is_broken_link',
    ];

    protected $casts = [
        'views_count' => 'integer',
        'allow_download' => 'boolean',
        'is_broken_link' => 'boolean',
        'publication_year' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function subject()
    {
        return $this->belongsTo(CourseSubject::class, 'course_subject_id');
    }

    public function borrows()
    {
        return $this->hasMany(BookBorrow::class);
    }

    /**
     * Resolve the public URL for the book cover image.
     *
     * Supports the following input formats:
     *   covers/book.jpg                 -> /storage/covers/book.jpg
     *   storage/covers/book.jpg         -> /storage/covers/book.jpg
     *   /storage/covers/book.jpg        -> /storage/covers/book.jpg
     *   public/covers/book.jpg          -> /storage/covers/book.jpg
     *   https://example.com/book.jpg    -> https://example.com/book.jpg
     *   saladigital.org URLs            -> /api/library/image-proxy?url=...
     *
     * Returns null when no cover_image is set.
     */
    public function getCoverUrlAttribute(): ?string
    {
        $cover = trim((string) ($this->cover_image ?? ''));
        if ($cover === '') {
            return null;
        }

        // External URLs: pass through directly (or via proxy for saladigital.org)
        if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
            if (str_contains($cover, 'saladigital.org')) {
                return '/api/library/image-proxy?url=' . urlencode($cover);
            }
            return $cover;
        }

        // Already a storage URL
        if (str_starts_with($cover, '/storage/')) {
            return $cover;
        }

        // storage/ prefix without leading slash
        if (str_starts_with($cover, 'storage/')) {
            return '/' . $cover;
        }

        // public/ prefix -> convert to storage/
        if (str_starts_with($cover, 'public/')) {
            return '/storage/' . ltrim($cover, 'public/');
        }

        // Relative path like covers/book.jpg
        return '/storage/' . ltrim($cover, '/');
    }

    /**
     * Check if the book has a real (non-placeholder) cover image.
     *
     * A real cover is a local file that exists, passes the minimum size
     * check, and is not confirmed generated SALA cover content.
     */
    public function hasRealCover(): bool
    {
        $cover = trim((string) ($this->cover_image ?? ''));
        if ($cover === '') {
            return false;
        }
        if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
            return false;
        }
        $relative = $cover;
        if (str_starts_with($relative, '/storage/')) {
            $relative = substr($relative, 9);
        } elseif (str_starts_with($relative, 'storage/')) {
            $relative = substr($relative, 8);
        } elseif (str_starts_with($relative, 'public/')) {
            $relative = substr($relative, 7);
        }
        $path = storage_path('app/public/' . ltrim($relative, '/'));
        if (!file_exists($path)) {
            return false;
        }
        if (filesize($path) < 5000) {
            return false;
        }

        return !$this->isGeneratedSalaCover($path);
    }

    /**
     * Detect the generated 480x720 SALA cover content.
     *
     * Generated covers have a 29-pixel near-black left border. The check
     * uses image pixels instead of filenames or file extensions.
     */
    protected function isGeneratedSalaCover(string $path): bool
    {
        $dimensions = @getimagesize($path);
        if (
            !$dimensions
            || (int) $dimensions[0] !== 480
            || (int) $dimensions[1] !== 720
        ) {
            return false;
        }

        $image = @imagecreatefromstring((string) @file_get_contents($path));
        if (!$image) {
            return false;
        }

        $nearBlackPixels = 0;
        $borderPixels = 29 * 720;
        for ($y = 0; $y < 720; $y++) {
            for ($x = 0; $x < 29; $x++) {
                $color = imagecolorat($image, $x, $y);
                $red = ($color >> 16) & 0xff;
                $green = ($color >> 8) & 0xff;
                $blue = $color & 0xff;

                if ($red <= 20 && $green <= 20 && $blue <= 20) {
                    $nearBlackPixels++;
                }
            }
        }
        imagedestroy($image);

        return $nearBlackPixels >= (int) ($borderPixels * 0.6);
    }

    /**
     * Check whether resolveCoverUrl() produces a usable real cover.
     */
    public function hasUsableCover(): bool
    {
        $resolved = $this->resolveCoverUrl();
        if ($resolved === null) {
            return false;
        }

        if ($this->hasRealCover()) {
            return true;
        }

        return str_starts_with($resolved, 'http://')
            || str_starts_with($resolved, 'https://')
            || str_starts_with($resolved, '/api/library/image-proxy?url=');
    }

    /**
     * Resolve a Google Drive thumbnail URL from external_pdf_url.
     */
    protected function resolveDriveThumbnailUrl(): ?string
    {
        $url = trim((string) ($this->external_pdf_url ?? ''));
        if ($url === '' || !str_contains($url, 'drive.google.com')) {
            return null;
        }
        if (preg_match('/drive\.google\.com.*\/d\/([a-zA-Z0-9_-]{20,})/', $url, $m) || preg_match('/id=([a-zA-Z0-9_-]{20,})/', $url, $m)) {
            return 'https://drive.google.com/thumbnail?id=' . $m[1] . '&sz=w600';
        }
        return null;
    }

    /**
     * Extract a Google Drive file ID from a sharing URL.
     */
    public function extractDriveFileId(string $url): ?string
    {
        if (preg_match('/drive\.google\.com.*\/d\/([a-zA-Z0-9_-]{20,})/', $url, $m)) {
            return $m[1];
        }
        if (preg_match('/drive\.google\.com.*[?&]id=([a-zA-Z0-9_-]{20,})/', $url, $m)) {
            return $m[1];
        }
        if (preg_match('/drive\.google\.com.*\/uc\?.*id=([a-zA-Z0-9_-]{20,})/', $url, $m)) {
            return $m[1];
        }
        // Already a thumbnail URL
        if (preg_match('/drive\.google\.com.*thumbnail.*[?&]id=([a-zA-Z0-9_-]{20,})/', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    /**
     * Resolve the best cover URL, preferring cover_image_url (with Google Drive
     * thumbnail conversion), then cover_image, then Drive thumbnail from PDF.
     */
    public function resolveCoverUrl(): ?string
    {
        $coverImageUrl = trim((string) ($this->cover_image_url ?? ''));
        if ($coverImageUrl !== '') {
            // Google Drive sharing link → convert to thumbnail URL
            if (str_contains($coverImageUrl, 'drive.google.com')) {
                $fileId = $this->extractDriveFileId($coverImageUrl);
                if ($fileId !== null) {
                    return 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w1000';
                }
            }
            // Direct image URL
            return $coverImageUrl;
        }

        $coverUrl = $this->cover_url;

        if ($coverUrl !== null && $this->hasRealCover()) {
            return $coverUrl;
        }

        $driveUrl = $this->resolveDriveThumbnailUrl();
        if ($driveUrl !== null) {
            return $driveUrl;
        }

        return $coverUrl;
    }
}
