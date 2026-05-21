<?php

declare(strict_types=1);

namespace app\components\RabbitMQ;

use PhpAmqpLib\Message\AMQPMessage;

final class Consumer
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    public function consume(string $queue, callable $handler): void
    {
        $this->connection->declareQueue($queue);

        $this->connection->getChannel()->basic_consume(
            queue: $queue,
            consumer_tag: '',
            no_local: false,
            no_ack: false,
            exclusive: false,
            nowait: false,
            callback: function (AMQPMessage $message) use ($handler): void {
                try {
                    $payload = json_decode($message->body, true, 512, JSON_THROW_ON_ERROR);
                    $handler($payload);
                    $message->ack();
                } catch (\Throwable $e) {
                    \Yii::error($e->getMessage(), 'rabbitmq');
                    $message->nack(requeue: false);
                }
            },
        );

        while ($this->connection->getChannel()->is_consuming()) {
            $this->connection->getChannel()->wait(
                allowed_methods: null,
                non_blocking: false,
                timeout: 10,
            );
        }
    }
}
