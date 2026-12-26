<?php

namespace Tests\Feature;

use App\Mail\NewMessage;
use App\Models\DailyCount;
use App\Models\Message;
use App\Support\SpamFilter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private const GOOD = ['name' => 'Mona Adel', 'email' => 'mona@example.com', 'phone' => '+20 100 000 0000', 'body' => 'We need a booking system for our clinic.'];

    /** @param array<string, string> $change */
    private function send(array $change = [], int $seconds = 20): TestResponse
    {
        $stamp = SpamFilter::stamp();
        $this->travel($seconds)->seconds();

        return $this->post('/contact', ['opened' => $stamp, ...self::GOOD, ...$change]);
    }

    public function test_a_message_is_saved_and_mailed_with_the_visitor_as_reply_to(): void
    {
        Mail::fake();

        $this->send()->assertRedirect(route('home').'#contact')->assertSessionHas('sent');

        $this->assertDatabaseHas('messages', ['email' => 'mona@example.com', 'read_at' => null]);
        Mail::assertQueued(NewMessage::class, fn (NewMessage $mail) => $mail->hasTo(config('portfolio.email')) && $mail->hasReplyTo('mona@example.com'));
        $this->assertSame(1, DailyCount::firstWhere('action', 'message')?->total);
    }

    public function test_the_mail_escapes_what_the_visitor_wrote(): void
    {
        $message = Message::create([...self::GOOD, 'body' => 'Hello <script>alert(1)</script>']);

        (new NewMessage($message))->assertSeeInHtml('Mona Adel')->assertDontSeeInHtml('<script>alert(1)</script>', false);
    }

    public function test_a_bot_that_fills_the_hidden_field_is_ignored(): void
    {
        Mail::fake();

        $this->send(['website' => 'https://spam.example'])->assertSessionHas('sent');

        $this->assertDatabaseEmpty('messages');
        Mail::assertNothingQueued();
    }

    public function test_bad_input_goes_back_to_the_form(): void
    {
        $this->post('/contact', ['name' => "A\r\nBcc: x@example.com", 'email' => 'nope', 'phone' => 'abc', 'body' => 'Hi'])
            ->assertRedirect(route('home').'#contact')->assertSessionHasErrors(['name', 'email', 'phone', 'body']);

        $this->assertDatabaseEmpty('messages');
    }

    public function test_the_sixth_message_in_ten_minutes_is_held_back(): void
    {
        Mail::fake();

        for ($i = 0; $i < 6; $i++) {
            $response = $this->send(['body' => "Message number {$i} about our clinic"]);
        }

        $response->assertSessionHasErrors('body');
        $this->assertDatabaseCount('messages', 5);
    }

    /** @param array<string, string> $change */
    #[DataProvider('spam')]
    public function test_spam_waits_in_its_own_list_and_sends_no_mail(array $change, int $seconds = 20): void
    {
        Mail::fake();

        $this->send($change, $seconds)->assertSessionHas('sent');

        $this->assertSame(1, Message::spam()->count());
        $this->assertSame(0, Message::inbox()->count());
        Mail::assertNothingQueued();
    }

    /** @return array<string, array{0: array<string, string>, 1?: int}> */
    public static function spam(): array
    {
        return [
            'sent in one second' => [[], 1],
            'sent without the form' => [['opened' => '']],
            'made up time' => [['opened' => '1700000000']],
            'three links' => [['body' => 'See http://a.example and http://b.example and http://c.example']],
            'link code' => [['body' => 'Hello <a href="http://a.example">click here</a>']],
            'link in the name' => [['name' => 'Win at www.a.example']],
            'spam words' => [['body' => 'We offer the best SEO services for your site.']],
            'another script' => [['body' => 'Здравствуйте, предлагаем услуги для вашего сайта']],
        ];
    }

    public function test_arabic_and_a_message_with_a_link_get_through(): void
    {
        Mail::fake();

        $this->send(['body' => 'السلام عليكم، محتاجين سيستم حجز للعيادة']);
        $this->send(['body' => 'Our current site is https://clinic.example, can you improve it?']);

        $this->assertSame(2, Message::inbox()->count());
        Mail::assertQueued(NewMessage::class, 2);
    }

    public function test_the_same_text_sent_again_and_again_becomes_spam(): void
    {
        Mail::fake();

        foreach (['a@example.com', 'b@example.com', 'c@example.com'] as $email) {
            $this->send(['email' => $email]);
        }

        $this->assertSame(1, Message::spam()->count());
    }

    public function test_the_page_does_not_show_the_email_address_to_collectors(): void
    {
        $this->get('/')->assertDontSee(config('portfolio.email'))->assertDontSee('mailto:');
    }
}
