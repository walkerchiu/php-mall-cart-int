<?php

namespace WalkerChiu\MallCart;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use WalkerChiu\MallCart\Models\Entities\Channel;
use WalkerChiu\MallCart\Models\Entities\Item;

class ItemTest extends \Orchestra\Testbench\TestCase
{
    use RefreshDatabase;

    /**
     * Setup the test environment.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ .'/../migrations');
        $this->withFactories(__DIR__ .'/../../src/database/factories');
    }

    /**
     * To load your package service provider, override the getPackageProviders.
     *
     * @param \Illuminate\Foundation\Application  $app
     * @return Array
     */
    protected function getPackageProviders($app)
    {
        return [\WalkerChiu\Core\CoreServiceProvider::class,
                \WalkerChiu\MallCart\MallCartServiceProvider::class];
    }

    /**
     * Define environment setup.
     *
     * @param \Illuminate\Foundation\Application  $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
    }

    /**
     * A basic functional test on Item.
     *
     * For WalkerChiu\MallCart\Models\Entities\Item
     * 
     * @return void
     */
    public function testItem()
    {
        // Config
        Config::set('wk-core.onoff.core-lang_core', 0);
        Config::set('wk-mall-cart.onoff.core-lang_core', 0);
        Config::set('wk-core.lang_log', 1);
        Config::set('wk-mall-cart.lang_log', 1);
        Config::set('wk-core.soft_delete', 1);
        Config::set('wk-mall-cart.soft_delete', 1);

        $faker = \Faker\Factory::create();

        DB::table(config('wk-core.table.user'))->insert([
            'name'     => $faker->username,
            'email'    => $faker->email,
            'password' => $faker->password
        ]);
        DB::table(config('wk-core.table.mall-shelf.stocks'))->insert([
            'quantity' => 10
        ]);
        DB::table(config('wk-core.table.mall-shelf.stocks'))->insert([
            'quantity' => 10
        ]);
        $db_channel = factory(Channel::class)->create();

        // Give
        $db_morph_1 = factory(Item::class)->create(['channel_id' => $db_channel->id, 'stock_id' => 1, 'nums' => 1]);
        $db_morph_2 = factory(Item::class)->create(['channel_id' => $db_channel->id, 'stock_id' => 1, 'nums' => 1]);
        $db_morph_3 = factory(Item::class)->create(['channel_id' => $db_channel->id, 'stock_id' => 2, 'nums' => 1]);

        // Get records after creation
            // When
            $records = Item::all();
            // Then
            $this->assertCount(2, $records);

        // Delete someone
            // When
            $record_2 = Item::find($db_morph_2->id);
            $record_2->delete();
            $records = Item::all();
            // Then
            $this->assertCount(1, $records);
    }
}
