<?php

namespace SonorosoCore\DataAccessLayer\QueryBuilder;

<<<<<<< Updated upstream
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderInterface;
use Codebulous\SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderInvalidArgumentException;
=======
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderInterface;
use SonorosoCore\DataAccessLayer\QueryBuilder\QueryBuilderInvalidArgumentException;
>>>>>>> Stashed changes

class QueryBuilder implements QueryBuilderInterface
{
    protected array $key;

    protected string $query = '';

    protected const SQL_DEFAULT = [
        'selectors' => [],
        'conditions' => [],
        'replace' => false,
        'distinct' => false,
        'from' => [],
        'where' => null,
        'and' => [],
        'or' => [],
        'orderBy' => [],
        'fields' => [],
        'primaryKey' => '',
        'table' => '',
        'type' => '',
        'raw' => '',
    ];

    protected const QUERY_TYPES = [
        'select',
        'insert',
        'update',
        'delete',
        'raw',
    ];

    public function __construct()
    {
    }

    public function build(array $args = []): QueryBuilderInterface
    {
        if (empty($args)) {
            throw new QueryBuilderInvalidArgumentException();
        }

        $merged_args = array_merge(self::SQL_DEFAULT, $args);
        $this->key = $merged_args;

        return $this;
    }

    private function isValidQueryType(string $type): bool
    {
        return in_array($type, self::QUERY_TYPES);
    }

    public function select(): string|bool
    {
        if (!$this->isValidQueryType('select')) {
            return false;
        }

        $selectors = empty($this->key['selectors']) ? '*' : implode(', ', $this->key['selectors']);

        $this->query = "SELECT {$selectors} FROM {$this->key['table']}";
        $this->query = $this->hasConditions();

        return $this->query;
    }

    public function insert(): string|bool
    {
        if (!$this->isValidQueryType('insert')) {
            return false;
        }

        if (!is_array($this->key['fields']) || count($this->key['fields']) <= 0) {
            return false;
        }

        $index = array_keys($this->key['fields']);
        $fields = implode(', ', $index);
        $namedPlaceholders = ':' . implode(', :', $index);

        $this->query = "INSERT INTO {$this->key['table']} ({$fields}) VALUES({$namedPlaceholders})";

        return $this->query;
    }

    public function update(): string|bool
    {
        if (!$this->isValidQueryType('update')) {
            return false;
        }

        if (!is_array($this->key['fields']) || count($this->key['fields']) <= 0) {
            return false;
        }

        $fieldsAndNamedPlaceholders = '';
        foreach ($this->key['fields'] as $field) {
            if ($field !== $this->key['primaryKey']) {
                $fieldsAndNamedPlaceholders .= $field . ' = :' . $field . ', ';
            }
        }

        $values = substr_replace($fieldsAndNamedPlaceholders, '', -2);
        if (count($this->key['fields']) > 0) {
            $this->query = "UPDATE {$this->key['table']} SET {$fieldsAndNamedPlaceholders} WHERE {$this->key['primaryKey']} = :{$this->key['primaryKey']} LIMIT 1";

            if (isset($this->key['primaryKey']) && $this->key['primaryKey'] === '0') {
                unset($this->key['primaryKey']);

                $this->query = "UPDATE {$this->key['table']} SET {$values}";
            }
        }

        return $this->query;
    }

    public function delete(): string|bool
    {
        if (!$this->isValidQueryType('delete')) {
            return false;
        }

        $index = array_keys($this->key['conditions']);

        $this->query = "DELETE FROM {$this->key['table']} WHERE {$index[0]} = :{$index[0]} LIMIT 1";
        $bulkDelete = array_values($this->key['fields']);
        $bulkDeleteCount = count($bulkDelete);

        if (is_array($bulkDelete) && $bulkDeleteCount > 1) {
            for ($i = 0; $i < $bulkDeleteCount; $i++) {
                $this->query = "DELETE FROM {$this->key['table']} WHERE {$index[0]} = :{$index[0]}";
            }
        }

        return $this->query;
    }

    public function search() : string|bool
    {
        if (!$this->isValidQueryType('search')) {
            return false;
        }

        if (!is_array($this->key['selectors']) || $this->key['selectors'] == '') {
            return false;
        }

        $this->query = "SELECT * FROM {$this->key['table']} WHERE ";
        if ($this->has('selectors')) {
            $values = [];
            foreach ($this->key['selectors'] as $selector) {
                $values[] = $selector . " LIKE " . "{$selector}";
            }
            if (count($this->key['selectors']) >= 1) {
                $this->query .= implode(" OR ", $values);
            }
        }

        //$this->sqlQuery .= $this->orderByQuery();
        //$this->sqlQuery .= $this->queryOffset();

        return $this->query;
    }

    public function raw(): string
    {
        // TODO: Implement raw() method.
    }

    private function hasConditions(): string
    {
        if (empty($this->key['conditions'])) {
            $this->query = " WHERE 1 ";
        } else if (isset($this->key['conditions']) && $this->key['conditions'] != '') {
            if (is_array($this->key['conditions'])) {
                $sort = [];

                foreach (array_keys($this->key['conditions']) as $whereKey => $whereVal) {
                    if (isset($whereVal) && $whereVal != '') {
                        $sort[] = $whereVal . ' = :' . $whereVal;
                    }
                }

                if (count($this->key['conditions']) > 0) {
                    $this->query .= " WHERE " . implode(" AND ", $sort);
                }
            }
        }

        if (isset($this->key['orderBy']) && $this->key['orderBy'] != '') {
            $this->query .= " ORDER BY ". $this->key['orderBy'] . " ";
        }

        if (isset($this->key['limit']) && $this->key['offset'] != -1) {
            $this->query .= " LIMIT :offset, :limit";
        }

        return $this->query;
    }

}