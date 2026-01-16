<?php

namespace App\Channels\FCM;

use Illuminate\Support\Traits\Macroable;

class Message implements \Kreait\Firebase\Messaging\Message
{
    use Macroable;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public ?string $title = null,
        public ?string $body = null,
        public ?string $image = null,
        public ?string $token = null,
        public ?string $name = null,
        public ?string $topic = null,
        public ?string $condition = null,
        public ?array $data = [],
        public array $custom = [],
    ) {
        //
    }

    /**
     * Create a new message instance.
     */
    public static function create(...$args): static
    {
        return new static(...$args);
    }

    /**
     * Set the notification title.
     */
    public function title(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Set the notification body.
     */
    public function body(?string $body): self
    {
        $this->body = $body;

        return $this;
    }

    /**
     * Set the message token.
     */
    public function token(?string $token): self
    {
        $this->token = $token;

        return $this;
    }

    /**
     * Set the notification image.
     */
    public function image(?string $image): self
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Set the message name.
     */
    public function name(?string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Set the message topic.s
     */
    public function topic(?string $topic): self
    {
        $this->topic = $topic;

        return $this;
    }

    /**
     * Set the message condition.
     */
    public function condition(?string $condition): self
    {
        $this->condition = $condition;

        return $this;
    }

    /**
     * Set the message data, or throw exception if data is not an array of strings.
     */
    public function data(?array $data): self
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Set additional custom message data.
     */
    public function custom(?array $custom): self
    {
        $this->custom = $custom;

        return $this;
    }

    public function toArray()
    {
        return array_filter([
            'notification' => [
                'title' => $this->title,
                'body' => $this->body,
                'image' => $this->image,
            ],
            'token' => $this->token,
            'name' => $this->name,
            'data' => $this->data,
            'topic' => $this->topic,
            'condition' => $this->condition,
            ...$this->custom,
        ]);
    }

    /**
     * @return mixed
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return $this->toArray();
    }
}
