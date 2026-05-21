<?php

declare(strict_types=1);

namespace app\components\RabbitMQ;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Channel\AMQPChannel;

final class Connection
{
    private ?AMQPStreamConnection $connection = null;
    private ?AMQPChannel $channel = null;
    private array $declaredQueues = [];

    public function __construct(
        private readonly string $host,
        private readonly int $port,
        private readonly string $user,
        private readonly string $pass,
        private readonly string $vhost,
    ) {}

    public static function fromParams(): self
    {
        $p = \Yii::$app->params['rabbitmq'];
        return new self($p['host'], $p['port'], $p['user'], $p['pass'], $p['vhost']);
    }

    public function getChannel(): AMQPChannel
    {
        if ($this->channel === null || !$this->channel->is_open()) {
            $this->connect();
        }

        return $this->channel;
    }

    public function declareQueue(string $queue): void
    {
        if (isset($this->declaredQueues[$queue])) {
            return;
        }

        $this->getChannel()->queue_declare(
            queue: $queue,
            passive: false,
            durable: true,
            exclusive: false,
            auto_delete: false,
        );

        $this->declaredQueues[$queue] = true;
    }

    public function close(): void
    {
        $this->channel?->close();
        $this->connection?->close();
        $this->channel = null;
        $this->connection = null;
    }

    private function connect(): void
    {
        $this->connection = new AMQPStreamConnection(
            host: $this->host,
            port: $this->port,
            user: $this->user,
            password: $this->pass,
            vhost: $this->vhost,
            heartbeat: 60,
        );

        $this->channel = $this->connection->channel();
        $this->channel->basic_qos(0, 1, false);
    }
}
