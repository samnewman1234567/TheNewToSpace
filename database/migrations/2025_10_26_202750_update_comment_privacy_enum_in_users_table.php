<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY comment_privacy ENUM('everyone','followers_only','following_each_other','nobody') NOT NULL DEFAULT 'everyone'");
    }

   
    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY comment_privacy ENUM('everyone','followers_only','following_each_other') NOT NULL DEFAULT 'everyone'");
    }
};
