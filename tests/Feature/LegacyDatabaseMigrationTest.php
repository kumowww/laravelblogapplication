<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LegacyDatabaseMigrationTest extends TestCase
{
    public function test_pending_migrations_preserve_existing_users_table_and_create_posts(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        $this->artisan('migrate', ['--force' => true])
            ->assertExitCode(0);

        $this->assertTrue(Schema::hasTable('posts'));
        $this->assertTrue(Schema::hasTable('password_reset_tokens'));
        $this->assertTrue(Schema::hasTable('sessions'));
        $this->assertFalse(Schema::hasIndex('users', ['email'], 'unique'));
    }
}
