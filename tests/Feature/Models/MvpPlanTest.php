<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->painPoint = PainPoint::factory()->create();
});

describe('MvpPlan Model', function () {
    it('can create an mvp plan', function () {
        $plan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => [
                'vision' => ['overview' => 'Test vision'],
                'functionalities' => [],
                'flows' => [],
                'architecture' => [],
            ],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        expect($plan->id)->toBeInt();
        expect($plan->status)->toBe(MvpPlan::STATUS_PENDING);
    });

    it('casts plan_content to array', function () {
        $plan = MvpPlan::create([
            'pain_point_id' => $this->painPoint->id,
            'user_id' => $this->user->id,
            'plan_content' => ['vision' => ['overview' => 'Test']],
            'status' => MvpPlan::STATUS_COMPLETED,
        ]);

        expect($plan->plan_content)->toBeArray();
        expect($plan->plan_content['vision']['overview'])->toBe('Test');
    });

    describe('relationships', function () {
        it('belongs to pain point', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [],
                'status' => MvpPlan::STATUS_PENDING,
            ]);

            expect($plan->painPoint->id)->toBe($this->painPoint->id);
        });

        it('belongs to user', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [],
                'status' => MvpPlan::STATUS_PENDING,
            ]);

            expect($plan->user->id)->toBe($this->user->id);
        });
    });

    describe('status constants', function () {
        it('has correct status constants', function () {
            expect(MvpPlan::STATUS_PENDING)->toBe('pending');
            expect(MvpPlan::STATUS_GENERATING)->toBe('generating');
            expect(MvpPlan::STATUS_COMPLETED)->toBe('completed');
            expect(MvpPlan::STATUS_FAILED)->toBe('failed');
        });
    });

    describe('is_completed method', function () {
        it('returns true when status is completed', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [],
                'status' => MvpPlan::STATUS_COMPLETED,
            ]);

            expect($plan->isCompleted())->toBeTrue();
        });

        it('returns false when status is not completed', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [],
                'status' => MvpPlan::STATUS_PENDING,
            ]);

            expect($plan->isCompleted())->toBeFalse();
        });
    });

    describe('accessors', function () {
        it('gets vision from plan content', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [
                    'vision' => ['overview' => 'My startup idea'],
                ],
                'status' => MvpPlan::STATUS_COMPLETED,
            ]);

            expect($plan->vision)->toBe('My startup idea');
        });

        it('gets functionalities from plan content', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [
                    'functionalities' => [
                        ['name' => 'Feature 1'],
                        ['name' => 'Feature 2'],
                    ],
                ],
                'status' => MvpPlan::STATUS_COMPLETED,
            ]);

            expect($plan->functionalities)->toBeArray();
            expect($plan->functionalities)->toHaveCount(2);
        });

        it('gets architecture diagram from plan content', function () {
            $plan = MvpPlan::create([
                'pain_point_id' => $this->painPoint->id,
                'user_id' => $this->user->id,
                'plan_content' => [
                    'architecture' => [
                        'mermaid_diagram' => 'graph TD; A-->B;',
                    ],
                ],
                'status' => MvpPlan::STATUS_COMPLETED,
            ]);

            expect($plan->architectureDiagram)->toBe('graph TD; A-->B;');
        });
    });
});
