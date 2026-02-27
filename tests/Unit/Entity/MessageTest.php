<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Message;
use Codeception\Test\Unit;

/**
 * Unit Tests for Message Entity
 */
class MessageTest extends Unit
{
    /** @var \App\Tests\UnitTester */
    protected $tester;

    public function testConstructorWithValidData(): void
    {
        $content = 'Hello, World!';
        $author  = 'John Doe';

        $message = new Message($content, $author);

        $this->assertSame($content, $message->getContent());
        $this->assertSame($author, $message->getAuthor());
        $this->assertNull($message->getId());
        $this->assertInstanceOf(\DateTime::class, $message->getCreatedAt());
    }

    public function testCreatedAtIsAutomaticallySet(): void
    {
        $before  = new \DateTime();
        $message = new Message('Test content', 'Test author');
        $after   = new \DateTime();

        $createdAt = $message->getCreatedAt();

        $this->assertGreaterThanOrEqual($before, $createdAt);
        $this->assertLessThanOrEqual($after, $createdAt);
    }

    public function testGetIdReturnsNullForNewEntity(): void
    {
        $message = new Message('Content', 'Author');
        $this->assertNull($message->getId());
    }

    public function testGetContentReturnsCorrectValue(): void
    {
        $content = 'This is a test message';
        $message = new Message($content, 'Author');
        $this->assertSame($content, $message->getContent());
    }

    public function testGetAuthorReturnsCorrectValue(): void
    {
        $author  = 'Jane Smith';
        $message = new Message('Content', $author);
        $this->assertSame($author, $message->getAuthor());
    }

    public function testGetCreatedAtReturnsDateTime(): void
    {
        $message = new Message('Content', 'Author');
        $this->assertInstanceOf(\DateTime::class, $message->getCreatedAt());
    }

    public function testSetContentUpdatesValue(): void
    {
        $message    = new Message('Original content', 'Author');
        $newContent = 'Updated content';

        $result = $message->setContent($newContent);

        $this->assertSame($newContent, $message->getContent());
        $this->assertSame($message, $result);
    }

    public function testSetAuthorUpdatesValue(): void
    {
        $message   = new Message('Content', 'Original Author');
        $newAuthor = 'Updated Author';

        $result = $message->setAuthor($newAuthor);

        $this->assertSame($newAuthor, $message->getAuthor());
        $this->assertSame($message, $result);
    }

    public function testSetCreatedAtUpdatesValue(): void
    {
        $message = new Message('Content', 'Author');
        $newDate = new \DateTime('2024-01-01 12:00:00');

        $result = $message->setCreatedAt($newDate);

        $this->assertSame($newDate, $message->getCreatedAt());
        $this->assertSame($message, $result);
    }

    public function testJsonSerializeReturnsCorrectStructure(): void
    {
        $message = new Message('Test message', 'Test Author');
        $json    = $message->jsonSerialize();

        $this->assertIsArray($json);
        $this->assertArrayHasKey('id', $json);
        $this->assertArrayHasKey('content', $json);
        $this->assertArrayHasKey('author', $json);
        $this->assertArrayHasKey('createdAt', $json);
    }

    public function testJsonSerializeContainsCorrectValues(): void
    {
        $content = 'Serialization test';
        $author  = 'Serializer';
        $message = new Message($content, $author);
        $json    = $message->jsonSerialize();

        $this->assertNull($json['id']);
        $this->assertSame($content, $json['content']);
        $this->assertSame($author, $json['author']);
        $this->assertIsString($json['createdAt']);
    }

    public function testWithEmptyStringContent(): void
    {
        $message = new Message('', 'Author');
        $this->assertSame('', $message->getContent());
    }

    public function testWithEmptyStringAuthor(): void
    {
        $message = new Message('Content', '');
        $this->assertSame('', $message->getAuthor());
    }

    public function testWithSpecialCharactersInContent(): void
    {
        $content = 'Special chars: <>&"\'';
        $message = new Message($content, 'Author');
        $this->assertSame($content, $message->getContent());
    }

    public function testWithUnicodeCharacters(): void
    {
        $content = 'Unicode: 你好世界 🌍 émojis';
        $author  = 'Föŕěiğñ Ñämę';
        $message = new Message($content, $author);

        $this->assertSame($content, $message->getContent());
        $this->assertSame($author, $message->getAuthor());
    }

    public function testWithLongContent(): void
    {
        $content = str_repeat('a', 255);
        $message = new Message($content, 'Author');

        $this->assertSame($content, $message->getContent());
        $this->assertSame(255, strlen($message->getContent()));
    }

    public function testWithLongAuthorName(): void
    {
        $author  = str_repeat('b', 100);
        $message = new Message('Content', $author);

        $this->assertSame($author, $message->getAuthor());
        $this->assertSame(100, strlen($message->getAuthor()));
    }

    public function testCreatedAtFormattingInJsonSerialize(): void
    {
        $message = new Message('Content', 'Author');
        $message->setCreatedAt(new \DateTime('2024-12-25 15:30:45'));

        $json = $message->jsonSerialize();

        $this->assertSame('2024-12-25 15:30:45', $json['createdAt']);
    }

    public function testFluentInterfaceChaining(): void
    {
        $message = new Message('Original', 'Original Author');

        $result = $message
            ->setContent('Updated content')
            ->setAuthor('Updated Author')
            ->setCreatedAt(new \DateTime('2024-01-01'));

        $this->assertSame($message, $result);
        $this->assertSame('Updated content', $message->getContent());
        $this->assertSame('Updated Author', $message->getAuthor());
    }
}
