<?php

declare(strict_types=1);

namespace app\components\RabbitMQ;

use PhpAmqpLib\Message\AMQPMessage;

final class Producer
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    public function publish(string $queue, array $payload): void
    {
        $this->connection->declareQueue($queue);

        $message = new AMQPMessage(
            body: json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            properties: [
                'content_type' => 'application/json',
                'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
            ],
        );

        $this->connection->getChannel()->basic_publish(
            msg: $message,
            exchange: '',
            routing_key: $queue,
        );
    }
}
