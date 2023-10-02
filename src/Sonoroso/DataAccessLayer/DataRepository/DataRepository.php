<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\DataRepository;

use Codebulous\SonorosoCore\DataAccessLayer\DataRepository\DataRepositoryInterface;
use Codebulous\SonorosoCore\DataAccessLayer\EntityManager\EntityManagerInterface;

class DataRepository implements DataRepositoryInterface
{
    public function __construct(protected EntityManagerInterface $em)
    {
    }

    /**
     * @inheritDoc
     */
    public function find(int $id): array
    {
        try {
            return $this->findOneBy(
                [
                    'id' => $id
                ]
            );
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findAll(): array
    {
        try {
            return $this->em
                        ->getCrud()
                        ->read();
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findBy(array $selectors = [], array $conditions = [], array $parameters = [], array $options = []): array
    {
        try {
            return $this->em
                        ->getCrud()
                        ->read($selectors, $conditions, $parameters, $options);
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findOneBy(array $conditions): array
    {
        try {
            return $this->em
                        ->getCrud()
                        ->read([], $conditions);
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findObjectBy(array $conditions = [], array $selectors = []): object
    {
        // TODO: Implement findObjectBy() method.
    }

    /**
     * @inheritDoc
     */
    public function findBySearch(array $selectors = [], array $conditions = [], array $parameters = [], array $options = []): array
    {
        try {
            return $this->em
                        ->getCrud()
                        ->search($selectors, $conditions, $parameters, $options);
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findByIdAndDelete(array $conditions): bool
    {
        try {
            $result = $this->findOneBy($conditions);

            if ($result == null || count($result) <= 0) {
                return false;
            }

            return $this->em->getCrud()->delete($conditions);
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findByIdAndUpdate(int $id, array $fields = []): bool
    {
        try {
            $result = $this->findOneBy([
                $this->em->getCrud()->keyName() => $id,
            ]);

            if ($result == null || count($result) <= 0) {
                return false;
            }

            $params = empty($fields) ? $fields : array_merge(['id' => $id], $fields);

            return $this->em->getCrud()->update($this->em->getCrud()->keyName(), $params);
        } catch (\Throwable $throwable) {
            throw new $throwable;
        }
    }

    /**
     * @inheritDoc
     */
    public function findWithSearchAndPaging(array $args, object $request): array
    {
        // TODO: Implement findWithSearchAndPaging() method.
    }

    /**
     * @inheritDoc
     */
    public function findAndReturn(int $id, array $selectors = []): DataRepositoryInterface
    {
        // TODO: Implement findAndReturn() method.
    }
}