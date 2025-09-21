<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tasks', function (Blueprint $table) {
    if (!Schema::hasColumn('tasks', 'title')) {
        $table->string('title')->after('project_id');
    }
    if (!Schema::hasColumn('tasks', 'status')) {
        $table->enum('status', ['todo','in_progress','done'])->default('todo')->after('title');
    }
    if (!Schema::hasColumn('tasks', 'due_date')) {
        $table->date('due_date')->nullable()->after('status');
    }
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tasks', function (Blueprint $table) {
            //
        });
    }
};
