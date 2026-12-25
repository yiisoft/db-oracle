<?php

declare(strict_types=1);

namespace Yiisoft\Db\Oracle;

use Yiisoft\Db\Driver\Pdo\PdoServerInfo;

final class ServerInfo extends PdoServerInfo
{
    private string $timezone;

    public function getTimezone(bool $refresh = false): string
    {
        if (!isset($this->timezone) || $refresh) {
            // @phpstan-ignore assign.propertyType
            $this->timezone = $this->db->createCommand('SELECT SESSIONTIMEZONE FROM DUAL')->queryScalar();
        }

        return $this->timezone;
    }
}
