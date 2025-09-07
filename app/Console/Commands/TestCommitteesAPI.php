<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Committee;

class TestCommitteesAPI extends Command
{
    protected $signature = 'test:committees-api';
    protected $description = 'Test the committees API endpoint';

    public function handle()
    {
        $this->info('Testing Committees API...');
        
        $committees = Committee::with(['folders.documents'])->get();
        
        $result = $committees->map(function($committee) {
            $icon = match($committee->type ?? 'audit') {
                'audit' => 'shield',
                'governance' => 'settings', 
                'strategic' => 'target',
                'board' => 'crown',
                default => 'folder',
            };
            
            $color = match($committee->type ?? 'audit') {
                'audit' => 'text-blue-600',
                'governance' => 'text-green-600',
                'strategic' => 'text-purple-600',
                'board' => 'text-amber-600',
                default => 'text-gray-600',
            };

            $totalDocuments = $committee->folders->sum(function($folder) {
                return $folder->documents->count();
            });

            $folders = $committee->folders->map(function($folder) {
                return [
                    'id' => $folder->id,
                    'name' => $folder->name,
                    'count' => $folder->documents->count(),
                ];
            });

            return [
                'id' => $committee->id,
                'name' => $committee->name,
                'type' => $committee->type,
                'icon' => $icon,
                'color' => $color,
                'totalDocuments' => $totalDocuments,
                'folders' => $folders,
            ];
        });
        
        $this->info('API Response:');
        $this->line(json_encode($result, JSON_PRETTY_PRINT));
        
        $this->info('✅ API test completed successfully!');
        
        return 0;
    }
}
