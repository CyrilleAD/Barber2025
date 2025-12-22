ApiKey : 916dbd93d61e1c36ce00ce01d1c2de20

Host : sandbox.api.mailtrap.io
Authorization : Bearer <YOUR_API_TOKEN>


// Looking to send emails in production? Check out our Email API/SMTP product!
<?php
# app/routes/console.php
# php artisan send-mail

use Illuminate\Support\Facades\Artisan;
use Mailtrap\Helper\ResponseHelper;
use Mailtrap\MailtrapClient;
use Mailtrap\Mime\MailtrapEmail;
use Symfony\Component\Mime\Address;

Artisan::command('send-mail', function () {
    $email = (new MailtrapEmail())
        ->from(new Address('hello@example.com', 'Mailtrap Test'))
        ->to(new Address('jeanjj030@gmail.com'))
        ->subject('You are awesome!')
        ->category('Integration Test')
        ->text('Congrats for sending test email with Mailtrap!')
    ;

    $response = MailtrapClient::initSendingEmails(
        apiKey: '<YOUR_API_TOKEN>',
        isSandbox: true,
        inboxId: 4270930
    )->send($email);

    var_dump(ResponseHelper::toArray($response));
})->purpose('Send Mail');





