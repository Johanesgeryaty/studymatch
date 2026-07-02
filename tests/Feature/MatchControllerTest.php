<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\SkillCategory;
use App\Models\UserSkill;
use App\Models\MatchRecommendation;
use App\Models\Swipe;
use App\Models\StudyMatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private SkillCategory $skillCategory;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create a skill category
        $this->skillCategory = SkillCategory::create([
            'skill_category_name' => 'Laravel',
            'deskripsi' => 'PHP Framework'
        ]);

        // 2. Create authenticated user with profile and skill completed
        $this->user = User::factory()->create([
            'role' => 'mahasiswa'
        ]);

        $this->user->mahasiswa()->create([
            'nim' => '1122334455',
            'university' => 'Universitas Indonesia',
            'major' => 'Teknik Informatika',
            'semester' => 4,
            'birth_date' => '2003-05-15',
            'bio' => 'Halo, saya mencari partner belajar Laravel!',
            'profile_completed' => true
        ]);

        // Add a skill to pass the CheckSkillMiddleware
        UserSkill::create([
            'user_id' => $this->user->id,
            'skill_category_id' => $this->skillCategory->id,
            'skill_level' => 'mastery'
        ]);
    }

    /**
     * Test discover page works and lists recommendation.
     */
    public function test_discover_page_shows_recommendation(): void
    {
        // Create another user for recommendation
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create([
            'nim' => '9988776655',
            'university' => 'Institut Teknologi Bandung',
            'major' => 'Sistem Informasi',
            'semester' => 6,
            'profile_completed' => true
        ]);

        // Create match recommendation
        MatchRecommendation::create([
            'user_id' => $this->user->id,
            'recommended_user_id' => $target->id,
            'compatibility_score' => 85,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)->get('/discover');

        $response->assertStatus(200);
        $response->assertSee($target->name);
        $response->assertSee('85% Compatibility');
        $response->assertSee('Institut Teknologi Bandung');
    }

    /**
     * Test next recommendation API.
     */
    public function test_next_recommendation_api(): void
    {
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create([
            'nim' => '9988776655',
            'university' => 'Institut Teknologi Bandung',
            'major' => 'Sistem Informasi',
            'semester' => 6,
            'profile_completed' => true
        ]);

        MatchRecommendation::create([
            'user_id' => $this->user->id,
            'recommended_user_id' => $target->id,
            'compatibility_score' => 90,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/discover/next');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'next_user' => [
                    'id' => $target->id,
                    'name' => $target->name,
                    'compatibility_score' => 90,
                    'university' => 'Institut Teknologi Bandung'
                ]
            ]);
    }

    /**
     * Test detail profile page displays correctly.
     */
    public function test_detail_profile_page(): void
    {
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create([
            'nim' => '9988776655',
            'university' => 'Institut Teknologi Bandung',
            'major' => 'Sistem Informasi',
            'semester' => 6,
            'bio' => 'Saya tertarik belajar bersama.',
            'profile_completed' => true
        ]);

        MatchRecommendation::create([
            'user_id' => $this->user->id,
            'recommended_user_id' => $target->id,
            'compatibility_score' => 95,
            'status' => 'pending'
        ]);

        UserSkill::create([
            'user_id' => $target->id,
            'skill_category_id' => $this->skillCategory->id,
            'skill_level' => 'beginner'
        ]);

        $response = $this->actingAs($this->user)->get("/discover/{$target->id}");

        $response->assertStatus(200);
        $response->assertSee($target->name);
        $response->assertSee('95% Compatibility');
        $response->assertSee('Saya tertarik belajar bersama.');
        $response->assertSee('Laravel');
    }

    /**
     * Test pass action.
     */
    public function test_swipe_pass_action(): void
    {
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create(['profile_completed' => true]);

        $response = $this->actingAs($this->user)
            ->postJson("/swipe/{$target->id}/pass");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('swipes', [
            'swiper_id' => $this->user->id,
            'target_id' => $target->id,
            'action' => 'pass'
        ]);
    }

    /**
     * Test like action and mutual match creation.
     */
    public function test_swipe_like_and_mutual_match(): void
    {
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create(['profile_completed' => true]);

        // Target likes current user first
        Swipe::create([
            'swiper_id' => $target->id,
            'target_id' => $this->user->id,
            'action' => 'like'
        ]);

        // Current user likes target
        $response = $this->actingAs($this->user)
            ->postJson("/swipe/{$target->id}/like");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'is_match' => true
            ]);

        $this->assertDatabaseHas('swipes', [
            'swiper_id' => $this->user->id,
            'target_id' => $target->id,
            'action' => 'like'
        ]);

        $this->assertDatabaseHas('matches', [
            'user1_id' => $this->user->id,
            'user2_id' => $target->id,
            'status' => 'matched'
        ]);
    }

    /**
     * Test matches and requests sidebar lists.
     */
    public function test_sidebar_matches_and_requests(): void
    {
        $target1 = User::factory()->create(['role' => 'mahasiswa']);
        $target1->mahasiswa()->create([
            'university' => 'Binus',
            'profile_completed' => true
        ]);

        $target2 = User::factory()->create(['role' => 'mahasiswa']);
        $target2->mahasiswa()->create([
            'university' => 'UNS',
            'profile_completed' => true
        ]);

        // 1. Create a match between user and target1
        StudyMatch::create([
            'user1_id' => $this->user->id,
            'user2_id' => $target1->id,
            'status' => 'matched'
        ]);

        $responseMatches = $this->actingAs($this->user)->getJson('/matches');
        $responseMatches->assertStatus(200)
            ->assertJsonCount(1, 'matches')
            ->assertJsonPath('matches.0.id', $target1->id)
            ->assertJsonPath('matches.0.university', 'Binus');

        // 2. target2 likes current user (should show in requests)
        Swipe::create([
            'swiper_id' => $target2->id,
            'target_id' => $this->user->id,
            'action' => 'like'
        ]);

        $responseRequests = $this->actingAs($this->user)->getJson('/requests');
        $responseRequests->assertStatus(200)
            ->assertJsonCount(1, 'requests')
            ->assertJsonPath('requests.0.id', $target2->id)
            ->assertJsonPath('requests.0.university', 'UNS');
    }

    /**
     * Test compatibility score generation on skill store.
     */
    public function test_automated_recommendation_algorithm_recalculates_on_skill_save(): void
    {
        // 1. Create a second skill category (Flutter)
        $flutterCategory = SkillCategory::create([
            'skill_category_name' => 'Flutter',
            'deskripsi' => 'Mobile framework'
        ]);

        // 2. Create another user with completed profile
        $target = User::factory()->create(['role' => 'mahasiswa']);
        $target->mahasiswa()->create([
            'nim' => '8877665544',
            'university' => 'UI',
            'major' => 'CS',
            'semester' => 2,
            'profile_completed' => true
        ]);

        // Target's skills: Mastery: Laravel, Beginner: Flutter
        UserSkill::create([
            'user_id' => $target->id,
            'skill_category_id' => $this->skillCategory->id, // Laravel
            'skill_level' => 'mastery'
        ]);
        UserSkill::create([
            'user_id' => $target->id,
            'skill_category_id' => $flutterCategory->id, // Flutter
            'skill_level' => 'beginner'
        ]);

        // 3. Current user submits skills via POST /skill/store
        // Current user skills: Mastery: Flutter, Beginner: Laravel
        // Rule 1: A's mastery (Flutter) matches B's beginner (Flutter) -> +40
        // Rule 2: A's beginner (Laravel) matches B's mastery (Laravel) -> +40
        // Total raw score = 80. Union of unique skills = 2. Max possible score = 80.
        // Expected compatibility score = 80/80 * 100 = 100%
        $response = $this->actingAs($this->user)
            ->post('/skill/store', [
                'mastery' => [$flutterCategory->id],
                'beginner' => [$this->skillCategory->id]
            ]);

        $response->assertRedirect(route('mahasiswa.dashboard'));

        // Assert recommendations are created in match_recommendations table
        $this->assertDatabaseHas('match_recommendations', [
            'user_id' => $this->user->id,
            'recommended_user_id' => $target->id,
            'compatibility_score' => 100,
            'status' => 'pending'
        ]);

        $this->assertDatabaseHas('match_recommendations', [
            'user_id' => $target->id,
            'recommended_user_id' => $this->user->id,
            'compatibility_score' => 100,
            'status' => 'pending'
        ]);
    }
}
