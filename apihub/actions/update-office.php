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

$existingOffice = $connection->fetchAssociative(
    'SELECT * FROM offices WHERE id = ?',
    [$id]
);

if (!$existingOffice) {
    return $response->build(404, [], [
        'success' => false,
        'message' => 'Office not found',
    ]);
}

$data = $request->getPayload();

$allowedFields = [
    'name', 'address_1', 'address_2', 
    'district', 'state', 'postcode', 'phone_no'];

foreach($allowedFields as $field) {
    if (isset($data->$field)) {
        $existingOffice[$field] = $data->$field;
    }
}

$connection->update('offices', $existingOffice, ['id' => $id]);

return $response->build(200, [], [
    'success' => true,
    'message' => 'Office updated successfully',
    'data' => $existingOffice,
]);






