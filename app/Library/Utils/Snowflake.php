<?php
/**
 * @copyright Copyright (c) 2024 深圳市酷瓜软件有限公司
 * @license https://www.koogua.net/wuwei/pro-license
 * @link https://www.koogua.net
 */

namespace App\Library\Utils;

use Godruoyi\Snowflake\RedisSequenceResolver;
use Godruoyi\Snowflake\Snowflake as SnowflakeManager;
use Phalcon\Config\Config;
use Phalcon\Di\Di;
use Redis;

class Snowflake
{

    public static function id(): string
    {
        /**
         * @var Redis $redis
         */
        $redis = Di::getDefault()->getShared('redis');

        /**
         * @var Config $config
         */
        $config = Di::getDefault()->getShared('config');

        $datacenterId = $config->path('snowflake.datacenter_id', 1);
        $workerId = $config->path('snowflake.worker_id', 1);

        $snowflake = new SnowflakeManager($datacenterId, $workerId);

        $snowflake->setSequenceResolver(new RedisSequenceResolver($redis));

        return $snowflake->id();
    }

}
