<?php

namespace App\Model;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Result;

class AbstractModel
{
    /**
     * @var Connection
     */
    protected $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * @param string $sql
     * @param array $parameters
     * @return Result
     * @throws Exception
     */
    protected function query(string $sql, array $parameters = []): Result
    {
        $statement = $this->connection->prepare($sql);

        foreach ($parameters as $name => $value)
        {
            $statement->bindValue($name, $value[0], $value[1]);
        }

        return $statement->executeQuery();
    }
}