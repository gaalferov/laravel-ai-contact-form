<?php

namespace Tests\Feature;

use App\Mail\ContactAutoReply;
use App\Mail\ContactNotification;
use Illuminate\Support\Facades\Mail;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_form_page_loads(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Contact Us');
    }

    public function test_validation_rejects_empty_submission(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_sales_inquiry_routes_notification_and_sends_auto_reply(): void
    {
        Mail::fake();
        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => '{"category":"sales","urgency":"normal","reason":"Pricing inquiry"}',
                    ],
                    'finish_reason' => 'stop',
                ]],
            ]),
        ]);

        $this->post('/contact', [
            'name' => 'Jane Buyer',
            'email' => 'jane@buyer.test',
            'subject' => 'Pricing question',
            'message' => 'How much for 200 users?',
        ])->assertRedirect(route('contact.show'));

        Mail::assertSent(ContactNotification::class, fn ($mail) => $mail->hasTo(config('contact.routing.sales')) && $mail->category === 'sales'
        );
        Mail::assertSent(ContactAutoReply::class, fn ($mail) => $mail->hasTo('jane@buyer.test')
        );
    }

    public function test_spam_classification_skips_notification_and_auto_reply(): void
    {
        Mail::fake();
        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => '{"category":"spam","urgency":"low","reason":"Promotional content"}',
                    ],
                    'finish_reason' => 'stop',
                ]],
            ]),
        ]);

        $this->post('/contact', [
            'name' => 'Spammer',
            'email' => 'spammer@bad.test',
            'subject' => 'Cheap watches!!!',
            'message' => 'Buy cheap watches at discount-watches.biz',
        ])->assertRedirect(route('contact.show'));

        Mail::assertNothingSent();
    }

    public function test_unknown_category_falls_back_to_default_routing(): void
    {
        Mail::fake();
        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => '{"category":"unrecognized","urgency":"normal","reason":"Edge case"}',
                    ],
                    'finish_reason' => 'stop',
                ]],
            ]),
        ]);

        $this->post('/contact', [
            'name' => 'Alex Tester',
            'email' => 'alex@tester.test',
            'subject' => 'General feedback',
            'message' => 'Loved the docs.',
        ])->assertRedirect(route('contact.show'));

        Mail::assertSent(ContactNotification::class, fn ($mail) => $mail->hasTo(config('contact.routing.other')) && $mail->category === 'other'
        );
    }

    public function test_openai_failure_falls_back_to_default_classification(): void
    {
        Mail::fake();
        OpenAI::fake([
            new \RuntimeException('OpenAI down'),
        ]);

        $this->post('/contact', [
            'name' => 'Patty Patient',
            'email' => 'patty@example.test',
            'subject' => 'Help',
            'message' => 'I have a question',
        ])->assertRedirect(route('contact.show'));

        Mail::assertSent(ContactNotification::class, fn ($mail) => $mail->hasTo(config('contact.routing.other')) && $mail->category === 'other'
        );
        Mail::assertSent(ContactAutoReply::class);
    }
}
