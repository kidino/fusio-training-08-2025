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

$data = $request->getPayload();

$data = [
    'name'      => $data->name,
    'address_1' => $data->address_1,
    'address_2' => $data->address_2,
    'district'  => $data->district,
    'postcode'  => $data->postcode,
    'state'     => $data->state,
    'phone_no'  => $data->phone_no,
];

$connection->insert('offices', $data);
$officeId = $connection->lastInsertId();

if($officeId === false) {
    return $response->build(500, [], [
        'success' => false,
        'error' => 'Failed to create office'
    ]);
}

return $response->build(200, [], [ 
    'succes' =>  true, 
    'data' =>  $data,
    'id' => $officeId
]);
