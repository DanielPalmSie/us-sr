<?php

return [

    /*
    |-----------------------------------------------------------------------------
    | Sharding status
    |-----------------------------------------------------------------------------
    |
    | Enable / Disable sharding.
    |
    */
    'sharding_status' => true,

    /*
    |-----------------------------------------------------------------------------
    | Explicit sharding
    |-----------------------------------------------------------------------------
    |
    | This is used to specify if the shards should be explicitly set
    | When this value is false, mod shards_count will be used to
    | automatically register the shards nodes
    |
    */
    'explicit_sharding' => true,

    /*
    |-----------------------------------------------------------------------------
    | Number of shards
    |-----------------------------------------------------------------------------
    |
    | Only used when explicit_sharding is set to false.
    |
    */
    'shards_count' => $shard_count = count(phiveConfig('SQL.shards')),

    /*
    |-----------------------------------------------------------------------------
    | Sync shard to master
    |-----------------------------------------------------------------------------
    |
    | The reason for this one is not really clear for now.
    |
    */
    'sync_shard_to_master' => false,

    /*
    |-----------------------------------------------------------------------------
    | Enable query logs
    |-----------------------------------------------------------------------------
    */
    'enable_query_logs' => phiveConfig('SQL.enable_query_logs', true),

    /*
    |-----------------------------------------------------------------------------
    | Nodes prefix
    |-----------------------------------------------------------------------------
    |
    | Will be used when explicit_sharding is set to true.
    |
    */
    'nodes_prefix' => $nodes_prefix = env('NODES_PREFIX', 'node'),

    /*
    |-----------------------------------------------------------------------------
    | Default database
    |-----------------------------------------------------------------------------
    */
    'default_database' => 'mysql',


    /*
    |-----------------------------------------------------------------------------
    | Tables configuration
    |-----------------------------------------------------------------------------
    |
    */
    'tables' => [
        'global' => phiveConfig('SQL.global_tables', []),
        'sharded' => phiveConfig('SQL.sharded_tables', []),
        'master_sharded' => phiveConfig('SQL.master_sharded', [])
    ],

    'key_resolvers' => [
        'users' => 'id',
        'actions' => 'target',
        'ip_log' => 'target',
        'personal_access_tokens' => 'tokenable_id',
    ],
    /*
    |-----------------------------------------------------------------------------
    | Sharding status
    |-----------------------------------------------------------------------------
    |
    | Will be used when explicit_sharding is set to true.
    |
    */
    'nodes' => collect(range(0, ($shard_count-1)))->map(fn($index) => [
        'username' => phiveConfig("SQL.shards.{$index}.username", 'lxcuser'),
        'password' => phiveConfig("SQL.shards.{$index}.password", 'lxcpass'),
        'host' => phiveConfig("SQL.shards.{$index}.hostname", 'localhost'),
        'database' => phiveConfig("SQL.shards.{$index}.database", 'devshard' . $index),
        'node' => "{$nodes_prefix}{$index}"
    ])->toArray(),

    /*
    |-----------------------------------------------------------------------------
    | Caching prefix
    |-----------------------------------------------------------------------------
    |
    | Cache key prefix if the query caching is being used.
    |
    */
    "cache_prefix" => "videoslots_",

    /*
    |-----------------------------------------------------------------------------
    | Caching
    |-----------------------------------------------------------------------------
    |
    | Cache default handler.
    |
    */
    "cache_interface" => \Videoslots\Sharded\Cache\Redis::class,

    /*
    |-----------------------------------------------------------------------------
    | Should the cache keys be hashed
    |-----------------------------------------------------------------------------
    |
    | Used md5 to hash the cache keys.
    |
    */
    "hash_cache_keys" => true

];
