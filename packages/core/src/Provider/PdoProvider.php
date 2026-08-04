<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Provider;

use function count;

use Doctrine\Common\Collections\Expr\Comparison;
use Doctrine\Common\Collections\Expr\CompositeExpression;
use Doctrine\Common\Collections\Expr\Expression;
use Doctrine\Common\Collections\Expr\Value;

use function implode;
use function is_array;

use PDO;

use function serialize;

use Throwable;

use function unserialize;

use Wtfzdotnet\Nucleus\Collection\Records;
use Wtfzdotnet\Nucleus\Criteria\Criteria;

final class PdoProvider implements Provider, BatchWriter
{
    private PDO $pdo;
    private string $tableName;

    public function __construct(PDO $pdo, string $tableName = 'nucleus_settings')
    {
        $this->pdo = $pdo;
        $this->tableName = $tableName;
    }

    public function createTableSchema(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS {$this->tableName} (
            scope VARCHAR(255) NOT NULL,
            setting VARCHAR(255) NOT NULL,
            value TEXT NOT NULL,
            PRIMARY KEY (scope, setting)
        )";

        $this->pdo->exec($sql);
    }

    public function find(Criteria $criteria): Records
    {
        $params = [];
        $whereSql = $this->buildWhereSql($criteria->getWhereExpression(), $params);

        $sql = "SELECT scope, setting, value FROM {$this->tableName}";
        if ($whereSql !== '') {
            $sql .= " WHERE {$whereSql}";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        /** @var array<int, array{scope: string, setting: string, value: string}> $rows */
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];

        foreach ($rows as $row) {
            $result[] = [
                'scope' => (string) $row['scope'],
                'setting' => (string) $row['setting'],
                'value' => $this->unserializeValue((string) $row['value']),
            ];
        }

        return new Records($result);
    }

    public function save(array $record): void
    {
        if (!isset($record['scope'], $record['setting'], $record['value'])) {
            return;
        }

        $scope = (string) $record['scope'];
        $setting = (string) $record['setting'];
        $serializedValue = $this->serializeValue($record['value']);

        $this->pdo->beginTransaction();

        try {
            $delStmt = $this->pdo->prepare("DELETE FROM {$this->tableName} WHERE scope = :scope AND setting = :setting");
            $delStmt->execute([':scope' => $scope, ':setting' => $setting]);

            $insStmt = $this->pdo->prepare("INSERT INTO {$this->tableName} (scope, setting, value) VALUES (:scope, :setting, :value)");
            $insStmt->execute([
                ':scope' => $scope,
                ':setting' => $setting,
                ':value' => $serializedValue,
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * @param array<int, array<string, mixed>> $records
     */
    public function saveMultiple(array $records): void
    {
        if (empty($records)) {
            return;
        }

        $this->pdo->beginTransaction();

        try {
            $delStmt = $this->pdo->prepare("DELETE FROM {$this->tableName} WHERE scope = :scope AND setting = :setting");
            $insStmt = $this->pdo->prepare("INSERT INTO {$this->tableName} (scope, setting, value) VALUES (:scope, :setting, :value)");

            foreach ($records as $record) {
                if (!isset($record['scope'], $record['setting'], $record['value'])) {
                    continue;
                }

                $scope = (string) $record['scope'];
                $setting = (string) $record['setting'];
                $serializedValue = $this->serializeValue($record['value']);

                $delStmt->execute([':scope' => $scope, ':setting' => $setting]);
                $insStmt->execute([
                    ':scope' => $scope,
                    ':setting' => $setting,
                    ':value' => $serializedValue,
                ]);
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    public function delete(Criteria $criteria): void
    {
        $params = [];
        $whereSql = $this->buildWhereSql($criteria->getWhereExpression(), $params);

        if ($whereSql === '') {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->tableName}");
            $stmt->execute();

            return;
        }

        $stmt = $this->pdo->prepare("DELETE FROM {$this->tableName} WHERE {$whereSql}");
        $stmt->execute($params);
    }

    /**
     * @param array<string, string> $params
     */
    private function buildWhereSql(?Expression $expr, array &$params): string
    {
        if ($expr === null) {
            return '';
        }

        if ($expr instanceof Comparison) {
            $field = $expr->getField();
            $op = $expr->getOperator();
            $val = $expr->getValue();
            if ($val instanceof Value) {
                $val = $val->getValue();
            }

            if ($op === Comparison::IN && is_array($val)) {
                if (empty($val)) {
                    return '1 = 0';
                }

                $placeholders = [];
                foreach ($val as $v) {
                    $paramName = ':p' . count($params);
                    $placeholders[] = $paramName;
                    $params[$paramName] = (string) $v;
                }

                return "{$field} IN (" . implode(', ', $placeholders) . ')';
            }

            if ($op === Comparison::EQ) {
                $paramName = ':p' . count($params);
                $params[$paramName] = (string) $val;

                return "{$field} = {$paramName}";
            }

            if ($op === Comparison::CONTAINS) {
                $paramName = ':p' . count($params);
                $params[$paramName] = '%' . (string) $val . '%';

                return "{$field} LIKE {$paramName}";
            }
        }

        if ($expr instanceof CompositeExpression) {
            $type = $expr->getType();
            $parts = [];
            foreach ($expr->getExpressionList() as $child) {
                $parts[] = '(' . $this->buildWhereSql($child, $params) . ')';
            }

            return implode(" {$type} ", $parts);
        }

        return '';
    }

    /**
     * @param mixed $value
     */
    private function serializeValue($value): string
    {
        return serialize($value);
    }

    /**
     * @return mixed
     */
    private function unserializeValue(string $value)
    {
        return unserialize($value);
    }
}
