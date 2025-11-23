<?php

declare(strict_types=1);

namespace App\Tests;

use App\TextFilter;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TextFilterTest extends TestCase
{
    private TextFilter $filter;

    protected function setUp(): void
    {
        $this->filter = new TextFilter();
    }

    public function testFilterBadWordsReplacesCaseInsensitiveMatches(): void
    {
        $text = 'This text has a Bad word and another BAD one.';
        $result = $this->filter->filterBadWords($text, ['bad']);

        $this->assertSame('This text has a *** word and another *** one.', $result);
    }

    public function testFilterBadWordsHandlesMultipleEntriesAndPunctuation(): void
    {
        $text = 'Mean words: nasty, rude!';
        $result = $this->filter->filterBadWords($text, ['nasty', 'rude']);

        $this->assertSame('Mean words: *****, ****!', $result);
    }

    public function testFilterBadWordsReturnsOriginalTextWhenListEmpty(): void
    {
        $text = 'No filtering here.';
        $result = $this->filter->filterBadWords($text, []);

        $this->assertSame($text, $result);
    }

    public function testFilterBadWordsRejectsInvalidEntries(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->filter->filterBadWords('bad input', ['', 123]);
    }

    public function testCensorEmailMasksLocalPartKeepingDomain(): void
    {
        $text = 'Contact me at user.name+tag@example.com for details.';
        $result = $this->filter->censorEmail($text);

        $this->assertSame('Contact me at u***********g@example.com for details.', $result);
    }

    public function testCensorEmailHandlesShortLocalParts(): void
    {
        $text = 'Short email: a@b.com and two letters: ab@c.net';
        $result = $this->filter->censorEmail($text);

        $this->assertSame('Short email: *@b.com and two letters: **@c.net', $result);
    }

    public function testCensorEmailMasksMultipleEmailsInOneText(): void
    {
        $text = 'Send to admin@example.org or support-team@service.io.';
        $result = $this->filter->censorEmail($text);

        $this->assertSame('Send to a***n@example.org or s**********m@service.io.', $result);
    }
}
