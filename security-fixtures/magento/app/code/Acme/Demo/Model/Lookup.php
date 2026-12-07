<?php

// Deliberately vulnerable. Scan fixture only; never deploy.

namespace Acme\Demo\Model;

use Magento\Framework\App\ResourceConnection;

class Lookup
{
    private $resource;

    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
    }

    public function findOrder()
    {
        // Superglobal read plus SQL injection through a raw query.
        $orderId = $_GET['order_id'];
        $connection = $this->resource->getConnection();
        return $connection->query("SELECT * FROM sales_order WHERE entity_id = " . $orderId);
    }

    public function runReport($name)
    {
        // Insecure function: shell execution.
        return shell_exec('report-tool ' . $name);
    }

    public function restore($payload)
    {
        // Insecure function: unserialize.
        return unserialize($payload);
    }
}
