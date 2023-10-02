<?php

declare(strict_types=1);

namespace Codebulous\SonorosoCore\DataAccessLayer\DataMapper;

use Codebulous\SonorosoCore\DataAccessLayer\DataMapper\DataMapperInvalidArgumentException;

class DataMapperEnvironmentConfiguration
{
    /**
     * Class constructor
     *
     * @param array $credentials
     */
    public function __construct(private array $credentials = [])
    {
    }

    /**
     * Retrieve the user-defined database connection credentials array.
     *
     * @param string $driver
     * @return array
     */
    public function getDbCredentials(string $driver): array
    {
        $connectionArr = [];

        foreach ($this->credentials as $credential) {
            if (array_key_exists($driver, $credential)) {
                $connectionArr = $credential[$driver];
            }
        }

        return $connectionArr;
    }

    /**
     * Validates credentials
     *
     * @param string $driver
     * @return void
     */
    private function isValidCredentials(string $driver): void
    {
        if (empty($driver)) {
            throw new DataMapperInvalidArgumentException('Argument is empty');
        }

        if (!in_array($driver, array_keys($this->credentials[$driver]))) {
            throw new DataMapperInvalidArgumentException("Invalid or unsupported driver. Argument given: $driver");
        }
    }
}