<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\CourseSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LibraryBaciiGradeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    protected function actingAsAdmin(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-' . uniqid() . '@test.com',
            'password' => 'secret',
            'status' => 'active',
            'is_approved' => true,
        ]);
        $admin->assignRole('admin');

        $this->actingAs($admin);
        $this->withSession([
            'session_version' => (int) Cache::get('session_version:' . $admin->id, 0),
        ]);
    }

    public function test_book_can_be_created_with_science_grade_and_cover_image_url(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        $response = $this->postJson('/api/library/books', [
            'title' => 'រូបវិទ្យា ថ្នាក់ទី ១១',
            'author' => 'ក្រសួងអប់រំ',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/book.pdf',
            'cover_image_url' => 'https://example.com/cover.jpg',
            'quantity' => 5,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Verify via list endpoint that the book is formatted correctly
        $listResponse = $this->getJson('/api/library?paginate=1');
        $listResponse->assertStatus(200);
        $book = collect($listResponse->json('books'))->firstWhere('title', 'រូបវិទ្យា ថ្នាក់ទី ១១');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('science', $book['grade_value']);
        $this->assertSame('https://example.com/cover.jpg', $book['cover_image_url']);
        $this->assertSame('https://example.com/cover.jpg', $book['cover_image']);
    }

    public function test_book_can_be_created_with_social_grade(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $response = $this->postJson('/api/library/books', [
            'title' => 'ប្រវត្តិវិទ្យា ថ្នាក់ទី ១១',
            'author' => 'ក្រសួងអប់រំ',
            'grade' => 'social',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/book.pdf',
            'quantity' => 3,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Verify via list endpoint that the book is formatted correctly
        $listResponse = $this->getJson('/api/library?paginate=1');
        $listResponse->assertStatus(200);
        $book = collect($listResponse->json('books'))->firstWhere('title', 'ប្រវត្តិវិទ្យា ថ្នាក់ទី ១១');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('social', $book['grade_value']);
    }

    public function test_filter_by_science_grade_returns_only_science_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);
        $mathSubject = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Math Book',
            'author' => 'Author',
            'grade' => '11',
            'course_subject_id' => $mathSubject->id,
            'external_pdf_url' => 'https://example.com/m1.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=science');
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Science Book', $titles);
        $this->assertNotContains('Social Book', $titles);
        $this->assertNotContains('Math Book', $titles);
    }

    public function test_filter_by_social_grade_returns_only_social_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=social');
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Social Book', $titles);
        $this->assertNotContains('Science Book', $titles);
    }

    public function test_filter_by_bacii_includes_science_and_social_books(): void
    {
        $this->actingAsAdmin();
        $scienceSubject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $socialSubject = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $scienceSubject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $this->postJson('/api/library/books', [
            'title' => 'Social Book',
            'author' => 'Author',
            'grade' => 'social',
            'course_subject_id' => $socialSubject->id,
            'external_pdf_url' => 'https://example.com/s2.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1&grade=' . rawurlencode('បាក់ឌុប'));
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertContains('Science Book', $titles);
        $this->assertContains('Social Book', $titles);
    }

    public function test_filter_by_bacii_science_and_social_identifiers_returns_matching_books(): void
    {
        $this->actingAsAdmin();
        $phy = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $mth = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);
        $his = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', ['title' => 'Sci Phy', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/p.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Sci Math', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $mth->id, 'external_pdf_url' => 'https://example.com/m.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Soc Hist', 'author' => 'A', 'grade' => 'social', 'course_subject_id' => $his->id, 'external_pdf_url' => 'https://example.com/h.pdf', 'quantity' => 1]);

        // bacii_science alias returns science books (all subjects), not social
        $sci = $this->getJson('/api/library?paginate=1&grade=bacii_science');
        $sci->assertStatus(200);
        $sciTitles = collect($sci->json('books'))->pluck('title')->all();
        $this->assertContains('Sci Phy', $sciTitles);
        $this->assertContains('Sci Math', $sciTitles);
        $this->assertNotContains('Soc Hist', $sciTitles);
        // display grade is បាក់ឌុប while raw grade_value stays science (data contract)
        foreach (collect($sci->json('books'))->whereIn('title', ['Sci Phy', 'Sci Math']) as $b) {
            $this->assertSame('បាក់ឌុប', $b['grade']);
            $this->assertSame('science', $b['grade_value']);
        }

        // bacii_social alias returns social books only, preserving raw grade_value
        $soc = $this->getJson('/api/library?paginate=1&grade=bacii_social');
        $soc->assertStatus(200);
        $socTitles = collect($soc->json('books'))->pluck('title')->all();
        $this->assertContains('Soc Hist', $socTitles);
        $this->assertNotContains('Sci Phy', $socTitles);
        $this->assertSame('social', collect($soc->json('books'))->firstWhere('title', 'Soc Hist')['grade_value']);
    }

    public function test_non_paginated_books_by_grade_counts_khmer_digits_and_separates_science_social(): void
    {
        $this->actingAsAdmin();
        $mth = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);
        $phy = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $his = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        // Khmer-digit grade (៧) must still land in the arabic '7' bucket, not be dropped
        $this->postJson('/api/library/books', ['title' => 'Khmer Digit Book', 'author' => 'A', 'grade' => '៧', 'course_subject_id' => $mth->id, 'external_pdf_url' => 'https://example.com/kd.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Sci Book', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/sci.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Soc Book', 'author' => 'A', 'grade' => 'social', 'course_subject_id' => $his->id, 'external_pdf_url' => 'https://example.com/soc.pdf', 'quantity' => 1]);

        $response = $this->getJson('/api/library'); // non-paginated
        $response->assertStatus(200);
        $byGrade = $response->json('stats.books_by_grade');
        $this->assertSame(1, $byGrade['science'] ?? null);
        $this->assertSame(1, $byGrade['social'] ?? null);
        $this->assertGreaterThanOrEqual(1, $byGrade['7'] ?? 0);
    }

    public function test_edit_book_preserves_grade_value(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        $createResponse = $this->postJson('/api/library/books', [
            'title' => 'Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);
        $bookId = $createResponse->json('book.id');

        $response = $this->postJson('/api/library/books', [
            'id' => $bookId,
            'title' => 'Updated Science Book',
            'author' => 'Author',
            'grade' => 'science',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/s1.pdf',
            'quantity' => 1,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('books', [
            'id' => $bookId,
            'grade' => 'science',
        ]);
    }

    public function test_existing_book_with_khmer_bacii_grade_is_unchanged(): void
    {
        $this->actingAsAdmin();
        $subject = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);

        Book::create([
            'title' => 'Old Bacii Book',
            'author' => 'Author',
            'grade' => 'បាក់ឌុប',
            'course_subject_id' => $subject->id,
            'external_pdf_url' => 'https://example.com/old.pdf',
            'quantity' => 1,
        ]);

        $response = $this->getJson('/api/library?paginate=1');
        $response->assertStatus(200);
        $book = collect($response->json('books'))->firstWhere('title', 'Old Bacii Book');
        $this->assertNotNull($book);
        $this->assertSame('បាក់ឌុប', $book['grade']);
        $this->assertSame('បាក់ឌុប', $book['grade_value']);
    }

    public function test_facets_count_science_and_social_separately(): void
    {
        $this->actingAsAdmin();
        $phy = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $mth = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);
        $his = CourseSubject::create(['name' => 'ប្រវត្តិវិទ្យា', 'code' => 'HIS-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', ['title' => 'Sci Phy', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/p.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Sci Math', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $mth->id, 'external_pdf_url' => 'https://example.com/m.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Soc Hist', 'author' => 'A', 'grade' => 'social', 'course_subject_id' => $his->id, 'external_pdf_url' => 'https://example.com/h.pdf', 'quantity' => 1]);

        $response = $this->getJson('/api/library?paginate=1');
        $response->assertStatus(200);
        $facets = $response->json('facets');
        $this->assertSame(2, $facets['by_grade']['science'] ?? null);
        $this->assertSame(1, $facets['by_grade']['social'] ?? null);
        $this->assertSame(1, $facets['by_grade_subject']['science|' . $phy->id] ?? null);
        $this->assertSame(1, $facets['by_grade_subject']['science|' . $mth->id] ?? null);
        $this->assertSame(1, $facets['by_grade_subject']['social|' . $his->id] ?? null);
    }

    public function test_combined_grade_and_subject_filter_returns_only_matching_books(): void
    {
        $this->actingAsAdmin();
        $phy = CourseSubject::create(['name' => 'រូបវិទ្យា', 'code' => 'PHY-01', 'grade_level' => '7-12']);
        $mth = CourseSubject::create(['name' => 'គណិតវិទ្យា', 'code' => 'MTH-01', 'grade_level' => '7-12']);

        $this->postJson('/api/library/books', ['title' => 'Sci Phy 1', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/pp1.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Sci Phy 2', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/pp2.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Sci Math', 'author' => 'A', 'grade' => 'science', 'course_subject_id' => $mth->id, 'external_pdf_url' => 'https://example.com/sm.pdf', 'quantity' => 1]);
        $this->postJson('/api/library/books', ['title' => 'Soc Phy', 'author' => 'A', 'grade' => 'social', 'course_subject_id' => $phy->id, 'external_pdf_url' => 'https://example.com/sp.pdf', 'quantity' => 1]);

        $response = $this->getJson('/api/library?paginate=1&grade=science&subject_id=' . $phy->id);
        $response->assertStatus(200);
        $titles = collect($response->json('books'))->pluck('title')->all();
        $this->assertCount(2, $titles);
        $this->assertContains('Sci Phy 1', $titles);
        $this->assertContains('Sci Phy 2', $titles);
        $this->assertNotContains('Sci Math', $titles);
        $this->assertNotContains('Soc Phy', $titles);
    }
}
