<?php

namespace App\Services;

use App\Enums\TemplateStatus;
use App\Enums\UserRole;
use App\Models\GeneratedDocument;
use App\Models\MasterPegawai;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{
    public function __construct(private readonly WilayahDocumentStatService $wilayahStatService)
    {
    }

    /**
     * @return array<string, int>
     */
    public function statsFor(User $user): array
    {
        if ($user->role === UserRole::Administrator) {
            return $this->administratorStats();
        }

        return $this->operatorStats($user);
    }

    /**
     * @return Collection<int, object{nama: string, total: int}>
     */
    public function topProvinsi(int $limit = 5): Collection
    {
        return $this->wilayahStatService->topProvinsiByDocumentCount($limit);
    }

    private function administratorStats(): array
    {
        return [
            'total_template' => Template::count(),
            'template_published' => Template::where('status', TemplateStatus::Published)->count(),
            'template_draft' => Template::where('status', TemplateStatus::Draft)->count(),
            'template_archived' => Template::where('status', TemplateStatus::Archived)->count(),
            'total_pegawai' => MasterPegawai::count(),
            'generate_hari_ini' => GeneratedDocument::whereDate('generated_at', Carbon::today())->count(),
            'generate_bulan_ini' => GeneratedDocument::whereMonth('generated_at', Carbon::now()->month)
                ->whereYear('generated_at', Carbon::now()->year)
                ->count(),
            'total_dokumen' => GeneratedDocument::count(),
        ];
    }

    private function operatorStats(User $user): array
    {
        return [
            'generate_hari_ini' => GeneratedDocument::where('generated_by', $user->id)
                ->whereDate('generated_at', Carbon::today())
                ->count(),
            'riwayat_saya' => GeneratedDocument::where('generated_by', $user->id)->count(),
        ];
    }
}
