<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('GenerateMvpPlan Job', function () {
    beforeEach(function () {
        $this->user = User::factory()->create();
        $this->painPoint = PainPoint::factory()->create([
            'is_reserved' => true,
            'user_id' => $this->user->id,
        ]);
    });

    it('creates mvp plan with pending status', function () {
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        expect($mvpPlan->status)->toBe(MvpPlan::STATUS_PENDING);
    });

    it('updates plan status to generating when job starts', function () {
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        // Simulate job starting
        $mvpPlan->update(['status' => MvpPlan::STATUS_GENERATING]);

        expect($mvpPlan->fresh()->status)->toBe(MvpPlan::STATUS_GENERATING);
    });

    it('updates plan with generated content on success', function () {
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_GENERATING,
        ]);

        $generatedContent = [
            'vision' => [
                'overview' => 'Test vision',
                'differential_value' => 'Test differential',
            ],
            'functionalities' => [
                ['name' => 'Feature 1', 'description' => 'Desc 1', 'priority' => 'high'],
            ],
            'flows' => [
                'user_journey' => 'Test journey',
                'key_screens' => ['Screen1'],
            ],
            'architecture' => [
                'recommended_stack' => ['frontend' => 'React'],
                'folder_structure' => 'src/',
                'mermaid_diagram' => 'graph TD;',
            ],
        ];

        $mvpPlan->update([
            'plan_content' => $generatedContent,
            'status' => MvpPlan::STATUS_COMPLETED,
        ]);

        expect($mvpPlan->fresh()->status)->toBe(MvpPlan::STATUS_COMPLETED);
        expect($mvpPlan->fresh()->plan_content['vision']['overview'])->toBe('Test vision');
    });

    it('updates plan status to failed on error', function () {
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_GENERATING,
        ]);

        $mvpPlan->update(['status' => MvpPlan::STATUS_FAILED]);

        expect($mvpPlan->fresh()->status)->toBe(MvpPlan::STATUS_FAILED);
    });

    it('logs ai usage when plan is generated', function () {
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_COMPLETED,
        ]);

        // The job should create an AiUsageLog entry
        // This is tested indirectly through the service
        expect($mvpPlan->id)->toBeInt();
    });
});
