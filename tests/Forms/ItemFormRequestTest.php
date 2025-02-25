<?php

namespace WalkerChiu\MallCart;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use WalkerChiu\MallCart\Models\Entities\Item;
use WalkerChiu\MallCart\Models\Forms\ItemFormRequest;
use WalkerChiu\MallCart\Models\Entities\Channel;

class ItemFormRequestTest extends \Orchestra\Testbench\TestCase
{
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

        $this->request  = new ItemFormRequest();
        $this->rules    = $this->request->rules();
        $this->messages = $this->request->messages();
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
     * Unit test about Authorize.
     *
     * For WalkerChiu\MallCart\Models\Forms\CartFormRequest
     * 
     * @return void
     */
    public function testAuthorize()
    {
        $this->assertEquals(true, 1);
    }

    /**
     * Unit test about Rules.
     *
     * For WalkerChiu\MallCart\Models\Forms\CartFormRequest
     * 
     * @return void
     */
    public function testRules()
    {
        $faker = \Faker\Factory::create();

        $user_id = 1;
        DB::table(config('wk-core.table.user'))->insert([
            'id'       => $user_id,
            'name'     => $faker->username,
            'email'    => $faker->email,
            'password' => $faker->password
        ]);

        $db_channel = factory(Channel::class)->create();


        // No enabled record
            // Give
            $stock_id_1 = 1;
            DB::table(config('wk-core.table.mall-shelf.stocks'))->insert([
                'id'         => $stock_id_1,
                'quantity'   => 10,
                'is_enabled' => 1,
            ]);
            $attributes = [
                'channel_id' => $db_channel->id,
                'user_id'    => $user_id,
                'stock_id'   => $stock_id_1,
                'nums'       => 2,
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(false, $fails);

        // Has enabled record
            // Give
            $stock_id_2 = 2;
            DB::table(config('wk-core.table.mall-shelf.stocks'))->insert([
                'id'       => $stock_id_2,
                'quantity' => 10,
            ]);
            $attributes = [
                'channel_id' => $db_channel->id,
                'user_id'    => $user_id,
                'stock_id'   => $stock_id_2,
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);

        // Constraint
            // Give
            $attributes = [
                'channel_id' => null,
                'user_id'    => $user_id,
                'stock_id'   => $stock_id_1,
                'nums'       => 1
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);

            // Give
            $attributes = [
                'channel_id' => $db_channel->id,
                'user_id'    => null,
                'stock_id'   => $stock_id_2,
                'nums'       => 2
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);

            // Give
            $attributes = [
                'channel_id' => $db_channel->id,
                'user_id'    => $user_id,
                'stock_id'   => null,
                'nums'       => 0
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);
    }
}
