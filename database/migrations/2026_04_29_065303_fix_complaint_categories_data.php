<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Complaint;

return new class extends Migration
{
    public function up()
    {
        $complaints = Complaint::all();
        foreach ($complaints as $complaint) {
            // Check if category contains JSON
            if (str_contains($complaint->category, '{') || str_contains($complaint->category, 'category_name')) {
                try {
                    $decoded = json_decode($complaint->category, true);
                    if ($decoded && isset($decoded['category_name'])) {
                        $complaint->category = $decoded['category_name'];
                        $complaint->save();
                    }
                } catch (\Exception $e) {
                    // Skip if can't decode
                }
            }
        }
    }

    public function down()
    {
        // Cannot revert this operation
    }
};