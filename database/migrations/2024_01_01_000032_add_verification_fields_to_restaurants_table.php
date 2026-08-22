<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('user_id');
            $table->string('business_registration_number')->nullable()->after('status');
            $table->string('tax_number')->nullable()->after('business_registration_number');
            $table->string('business_certificate')->nullable()->after('tax_number');
            $table->string('owner_photo')->nullable()->after('business_certificate');
            $table->json('restaurant_photos')->nullable()->after('owner_photo');
            $table->text('rejection_reason')->nullable()->after('restaurant_photos');
            $table->timestamp('verified_at')->nullable()->after('rejection_reason');
            $table->timestamp('submitted_at')->nullable()->after('verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'business_registration_number',
                'tax_number',
                'business_certificate',
                'owner_photo',
                'restaurant_photos',
                'rejection_reason',
                'verified_at',
                'submitted_at',
            ]);
        });
    }
};
