Pour sendGrid:

    Overview
    Integrate
    Verify

    ‹ All languages 

How to send email using PHP

    Make sure you have the prerequisites

    Our library requires PHP 5.6 or 7.0.
    Create an API key

    This allows your application to authenticate to our API and send mail. You can enable or disable additional permissions on the API keys page.
    "mysendgridapikey" was successfully created and added to the next step.
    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
    Create an environment variable

    Update your development environment with your SENDGRID_API_KEY. Run the following in your shell:
    echo "export SENDGRID_API_KEY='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'" > sendgrid.env
echo "sendgrid.env" >> .gitignore
source ./sendgrid.env


    Install the package
    {
  "require": {
    "sendgrid/sendgrid": "~7"
  }
}


EU Data Residency

For EU Data Resident sending (via an EU-pinned subuser), in the following step you must include setDataResidency:
$sendgrid->setDataResidency("eu");


Code will be auto-enabled below if EU subuser detected. For more information on sending in the EU, visit our docs.


Send your first email

The following is the minimum needed code to send an email:
<?php
require 'vendor/autoload.php'; // If you're using Composer (recommended)
// Comment out the above line if not using Composer
// require("<PATH TO>/sendgrid-php.php");
// If not using Composer, uncomment the above line and
// download sendgrid-php.zip from the latest release here,
// replacing <PATH TO> with the path to the sendgrid-php.php file,
// which is included in the download:
// https://github.com/sendgrid/sendgrid-php/releases

$email = new \SendGrid\Mail\Mail(); 
$email->setFrom("test@example.com", "Example User");
$email->setSubject("Sending with SendGrid is Fun");
$email->addTo("test@example.com", "Example User");
$email->addContent("text/plain", "and easy to do anywhere, even with PHP");
$email->addContent(
    "text/html", "<strong>and easy to do anywhere, even with PHP</strong>"
);
$sendgrid = new \SendGrid(getenv('SENDGRID_API_KEY'));
// $sendgrid->setDataResidency("eu");
// uncomment the above line if you are sending mail using a regional EU subuser
try {
    $response = $sendgrid->send($email);
    print $response->statusCode() . "\n";
    print_r($response->headers());
    print $response->body() . "\n";
} catch (Exception $e) {
    echo 'Caught exception: '. $e->getMessage() ."\n";
}








































Pour twilio :
<?php
    // Update the path below to your autoload.php,
    // see https://getcomposer.org/doc/01-basic-usage.md
    require_once '/path/to/vendor/autoload.php';
    use Twilio\Rest\Client;
    $sid    = "AC4e62c41069d669c502673716145b0078";
    $token  = "bd21403fd9c0eae6b924cf3993fc9b90";
    $twilio = new Client($sid, $token);
    $message = $twilio->messages
      ->create("+18777804236", // to
        array(
          "from" => "+14059774464",
          "body" => "Your Message"
        )
      );
print($message->sid);
?>