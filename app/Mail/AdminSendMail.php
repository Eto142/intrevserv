<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectLine;
    public $bodyMessage;
    protected ?UploadedFile $uploadedFile;

    public function __construct($subjectLine, $bodyMessage, ?UploadedFile $uploadedFile = null)
    {
        $this->subjectLine = $subjectLine;
        $this->bodyMessage = $bodyMessage;
        $this->uploadedFile = $uploadedFile;
    }

    public function build()
    {
        $mail = $this->subject($this->subjectLine)
                     ->view('emails.admin-send')
                     ->with([
                         'bodyMessage' => $this->bodyMessage
                     ]);

        if ($this->uploadedFile) {
            $mail->attach($this->uploadedFile->getRealPath(), [
                'as' => $this->uploadedFile->getClientOriginalName(),
                'mime' => $this->uploadedFile->getMimeType(),
            ]);
        }

        return $mail;
    }
}
