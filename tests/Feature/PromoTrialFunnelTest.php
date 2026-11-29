<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Module;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\PromoCode;
use App\Models\Unit;
use App\Models\User;
use App\Services\RazorpayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PromoTrialFunnelTest extends TestCase
{
    use RefreshDatabase;

    protected Course $course;
    protected Unit $premiumUnit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->course = Course::create([
            'title' => 'English Course',
            'slug' => 'english-course',
            'is_published' => true,
        ]);

        $module = Module::create([
            'course_id' => $this->course->id,
            'name' => 'Module 1',
            'slug' => 'module-1',
            'sort_order' => 1,
        ]);

        $session = CourseSession::create([
            'module_id' => $module->id,
            'title' => 'Session 1',
            'slug' => 'session-1',
            'sort_order' => 1,
        ]);

        $this->premiumUnit = Unit::create([
            'course_session_id' => $session->id,
            'title' => 'Premium Lesson 1',
            'sort_order' => 1,
            'is_published' => true,
            'is_free_sample' => false,
            'is_registered_only' => false,
        ]);
    }

    public function test_guest_visiting_promo_link_sets_session_and_redirects_to_register_with_banner(): void
    {
        $slug = config('services.promo.english_slug', 'vip-english');

        $response = $this->get('/' . $slug);

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('grant_english_trial', true);

        $registerPage = $this->withSession(['grant_english_trial' => true])->get(route('register'));
        $registerPage->assertOk();
        $registerPage->assertSee('Free Full Access Trial');
    }

    public function test_registering_with_promo_session_grants_7_day_trial_and_clears_session(): void
    {
        $response = $this->withSession(['grant_english_trial' => true])
            ->post(route('register.submit'), [
                'name' => 'Trial Student',
                'email' => 'trial@example.com',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ]);

        $response->assertRedirect(route('filament.student.pages.dashboard'));
        $response->assertSessionMissing('grant_english_trial');

        $user = User::where('email', 'trial@example.com')->firstOrFail();
        $this->assertTrue($user->hasActiveTrial());
        $this->assertTrue($user->isPaid());

        $pivot = DB::table('course_user')
            ->where('user_id', $user->id)
            ->where('course_id', $this->course->id)
            ->first();

        $this->assertNotNull($pivot);
        $this->assertNotNull($pivot->expires_at);
        $this->assertSame('trial', $pivot->payment_status);
    }

    public function test_logged_in_user_visiting_promo_link_gets_immediate_trial(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $slug = config('services.promo.english_slug', 'vip-english');

        $response = $this->actingAs($user)->get('/' . $slug);

        $response->assertRedirect(route('filament.student.pages.dashboard'));
        $this->assertTrue($user->fresh()->hasActiveTrial());
    }

    public function test_active_trial_can_access_premium_unit_and_expired_trial_is_locked_out(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $user->grantEnglishTrial(7);

        $this->assertTrue($this->premiumUnit->isAccessibleBy($user));

        $unitResponse = $this->actingAs($user)->get(route('student.units.show', $this->premiumUnit));
        $unitResponse->assertOk();
        $unitResponse->assertSee('Free Trial:');

        // Expire the trial
        DB::table('course_user')
            ->where('user_id', $user->id)
            ->update(['expires_at' => now()->subHour()]);

        $freshUser = $user->fresh();
        $this->assertFalse($freshUser->hasActiveSubscription());
        $this->assertTrue($freshUser->hasExpiredTrial());
        $this->assertFalse($this->premiumUnit->isAccessibleBy($freshUser));

        $lockedResponse = $this->actingAs($freshUser)->get(route('student.units.show', $this->premiumUnit));
        $lockedResponse->assertRedirect(route('trial.expired'));

        $expiredPage = $this->actingAs($freshUser)->get(route('trial.expired'));
        $expiredPage->assertOk();
        $expiredPage->assertSee('Pay with Razorpay to Continue');
    }

    public function test_razorpay_verification_upgrades_trial_to_permanent_paid_without_duplicate_rows(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $user->grantEnglishTrial(7);

        $plan = Plan::create([
            'name' => 'Lifetime Pro',
            'price' => 999,
            'duration_days' => 365,
            'is_active' => true,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'order_id' => 'order_test_123',
            'receipt' => 'rcpt_test_123',
            'amount' => 999,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        $mockRazorpay = $this->mock(RazorpayService::class);
        $mockRazorpay->shouldReceive('verifyPaymentSignature')
            ->once()
            ->with('order_test_123', 'pay_test_456', 'sig_test_789')
            ->andReturn(true);
        $mockRazorpay->shouldReceive('fetchPayment')
            ->once()
            ->with('pay_test_456')
            ->andReturn(['method' => 'upi']);

        $response = $this->actingAs($user)->postJson(route('payment.verify'), [
            'razorpay_order_id' => 'order_test_123',
            'razorpay_payment_id' => 'pay_test_456',
            'razorpay_signature' => 'sig_test_789',
        ]);

        $response->assertOk()->assertJson(['success' => true]);

        $rows = DB::table('course_user')->where('user_id', $user->id)->get();
        $this->assertCount(1, $rows);
        $this->assertNull($rows->first()->expires_at);
        $this->assertSame('paid', $rows->first()->payment_status);
        $this->assertTrue($user->fresh()->hasLifetimeCourseAccess());
        $this->assertFalse($user->fresh()->hasActiveTrial());
        $this->assertSame('Paid / Lifetime', $user->fresh()->enrollment_status_label);
    }

    public function test_registering_with_valid_promo_code_grants_trial_days_and_increments_uses(): void
    {
        $promo = PromoCode::create([
            'code' => 'insta10',
            'trial_days' => 10,
            'max_uses' => 5,
            'is_active' => true,
        ]);

        $response = $this->post(route('register.submit'), [
            'name' => 'Code User',
            'email' => 'codeuser@example.com',
            'password' => 'secret123',
            'promo_code' => '  INSTA10  ',
        ]);

        $response->assertRedirect(route('filament.student.pages.dashboard'));

        $user = User::where('email', 'codeuser@example.com')->firstOrFail();
        $this->assertTrue($user->hasActiveTrial());
        $this->assertSame(10, $user->trialDaysRemaining());
        $this->assertSame(1, $promo->fresh()->uses_count);
    }

    public function test_registering_with_invalid_or_expired_promo_code_fails_validation(): void
    {
        PromoCode::create([
            'code' => 'EXPIRED7',
            'trial_days' => 7,
            'expires_at' => now()->subDay(),
            'is_active' => true,
        ]);

        $response = $this->from(route('register'))
            ->post(route('register.submit'), [
                'name' => 'Bad Code User',
                'email' => 'badcode@example.com',
                'password' => 'secret123',
                'promo_code' => 'EXPIRED7',
            ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('promo_code');
        $this->assertDatabaseMissing('users', ['email' => 'badcode@example.com']);
    }
}
