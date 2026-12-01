<?php

namespace Tests\Feature;

use App\Mail\AdminSendMail;
use Illuminate\Http\UploadedFile;
use App\Models\SentEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_can_be_sent_with_an_attachment(): void
    {
        $attachment = UploadedFile::fake()->createWithContent('report.txt', 'Report contents');
        $mail = new AdminSendMail('Monthly report', 'Please see the attached report.', $attachment);

        $mail->assertHasAttachment($attachment->getRealPath(), [
            'as' => $attachment->getClientOriginalName(),
            'mime' => $attachment->getMimeType(),
        ]);
    }

    public function test_attachment_larger_than_10_mb_is_rejected(): void
    {
        Mail::fake();

        $response = $this->from(route('send.email'))
            ->post(route('send.email.post'), [
                'to' => 'recipient@example.com',
                'subject' => 'Monthly report',
                'message' => 'Please see the attached report.',
                'attachment' => UploadedFile::fake()->create('large-report.pdf', 10241),
            ]);

        $response->assertRedirect(route('send.email'));
        $response->assertSessionHasErrors('attachment');
        Mail::assertNothingSent();
    }

    public function test_one_sent_email_can_be_deleted(): void
    {
        $email = SentEmail::create([
            'to' => 'recipient@example.com',
            'subject' => 'Test subject',
            'message' => 'Test message',
        ]);

        $response = $this->delete(route('sent-emails.destroy', $email));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('sent_emails', ['id' => $email->id]);
    }

    public function test_all_sent_emails_can_be_cleared(): void
    {
        SentEmail::create([
            'to' => 'recipient@example.com',
            'subject' => 'Test subject',
            'message' => 'Test message',
        ]);
        SentEmail::create([
            'to' => 'another@example.com',
            'subject' => 'Another subject',
            'message' => 'Another message',
        ]);

        $response = $this->delete(route('sent-emails.clear'));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('sent_emails', 0);
    }
}
