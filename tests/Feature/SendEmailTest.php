<?php

namespace Tests\Feature;

use App\Mail\AdminSendMail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendEmailTest extends TestCase
{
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
}
