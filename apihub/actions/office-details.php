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

$id = (int) $request->get('id');
$test = $request->get('test');

$office = $connection->fetchAssociative(
    'SELECT * FROM offices WHERE id = ?', [$id]);

if(!$office) {
    return $response->build(404, [], [
        'success' => false,
        'error' => 'Office not found'
    ]);
}

$to_return = [
    'success' => true,
    'entry' => $office
];

if($test) {
    $to_return['test'] = $test;
}

return $response->build(200, [] , $to_return);
