<?php
/**
 * @var \Fusio\Engine\RequestInterface $request
 * @var \Fusio\Engine\ContextInterface $context
 * @var \Fusio\Engine\ConnectorInterface $connector
 * @var \Fusio\Engine\Response\FactoryInterface $response
 * @var \Fusio\Engine\ProcessorInterface $processor
 * @var \Fusio\Engine\DispatcherInterface $dispatcher
 * @var \Psr\Log\LoggerInterface $logger
 * @var \Psr\SimpleCache\CacheInterface $cache
 */

/** @var \Doctrine\DBAL\Connection $connection */
$connection = $connector->getConnection('company-db');

$count  = $connection->fetchOne('SELECT COUNT(*) FROM offices');
$result = $connection->fetchAllAssociative('SELECT * FROM offices ORDER BY id ASC');

return $response->build(200, [], [
    'cubaan' => 'ini benar-benar kejadian',
    'data-tambahan' => [
        'contoh' => 'ini adalah contoh',
        'barang' => 'ini adalah barang',
        'kucing' => 'ini adalah kucing'
    ],
    'totalCount' => $count,
    'entries'    => $result,
]);