<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\RobustOrm\DataMapper;

use Codebulous\SonorosoCore\DatabaseConnection\DatabaseConnectionInterface;
use Codebulous\SonorosoCore\RobustOrm\DataMapper\DataMapperInterface;
use Codebulous\SonorosoCore\RobustOrm\DataMapper\Exception\DataMapperException;

class DataMapper implements DataMapperInterface
{
    private \PDOStatement $stmt;

    public function __construct(private DatabaseConnectionInterface $dbh)
    {

    }

    /**
     * @param string $sqlQuery
     * @return \Codebulous\SonorosoCore\RobustOrm\DataMapper\DataMapperInterface|bool
     */
    public function prepare(string $sqlQuery): DataMapperInterface|bool
    {
        if (!empty($sqlQuery)) {
            $this->stmt = $this->dbh->open()->prepare($sqlQuery);

            return $this;
        }

        return false;
    }

    /**
     * @param mixed $value
     * @return int|mixed
     */
    public function bind(mixed $value)
    {
        try {
            return match ($value) {
                is_bool($value), intval($value) => \PDO::PARAM_INT,
                is_null($value) => \PDO::PARAM_NULL,
                default => \PDO::PARAM_STR,
            };
        } catch (DataMapperException $exception) {
            throw $exception;
        }
    }

    /**
     * Binds each value to its respective field name or `?` placeholder.
     *
     * @param array $fields
     * @return \PDOStatement
     * @throws DataMapperException
     */
    protected function bindValues(array $fields): \PDOStatement
    {
        foreach ($fields as $key => $value) {
            $this->stmt->bindValue(':' . $key, $value, $this->bind($value));
        }

        return $this->stmt;
    }

    /**
     * @param array $fields
     * @return \PDOStatement
     * @throws DataMapperException
     */
    private function bindSearchValues(array $fields): \PDOStatement
    {
        foreach ($fields as $key => $value) {
            $this->stmt->bindValue(':' . $key, '%' . $value . '%', $this->bind($value));
        }

        return $this->stmt;
    }

    /**
     * @param array $fields
     * @param bool $isSearch
     * @return $this
     * @throws DataMapperException
     */
    public function bindParams(array $fields, bool $isSearch = false): DataMapper
    {
        $type = ($isSearch === false) ? $this->bindValues($fields) : $this->bindSearchValues($fields);

        return $this;
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return $this->stmt->rowCount();
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        $this->stmt->execute();
    }

    /**
     * @return array|bool|Object[]
     */
    public function get(): array|bool
    {
        $results = [];

        while ($row = $this->stmt->fetch(\PDO::FETCH_OBJ)) {
            $results[] = $row;
        }

        return empty($results) ? false : $results;
    }

    /**
     * @return array|bool
     */
    public function getArr(): array|bool
    {
        $results = $this->stmt->fetchAll();

        return empty($results) ? false : $results;
    }

    /**
     * @return int
     * @throws \Throwable
     */
    public function lastId(): int
    {
        try {
            if ($this->dbh->open()) {
                $lastId = $this->dbh->open()->lastInsertId();
                if (!empty($lastId)) {
                    return intval($lastId);
                }
            }
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }

    public function buildParams(array $conditions = [], array $params = [])
    {
        return (!empty($params) || !empty($conditions)) ? array_merge($conditions, $params) : $params;
    }

    public function persist(string $query, array $parameters)
    {
        try {
            return $this->prepare($query)
                        ->bindParams($parameters)
                        ->execute();
        } catch (\Throwable $throwable) {
            throw $throwable;
        }
    }
}