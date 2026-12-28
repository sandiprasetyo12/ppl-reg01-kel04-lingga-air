<?php

namespace App\Services;

use App\Models\FeedbackPenyaluran;
use App\Models\Pengumuman;
use App\Models\User;
use App\Models\UserNotification;

class NotificationService
{
    public function notifyAnnouncement(Pengumuman $announcement): void
    {
        if (! $announcement->is_active || ! $announcement->published_at || $announcement->published_at->isFuture()) {
            return;
        }

        User::query()
            ->where('id', '!=', $announcement->created_by)
            ->select('id')
            ->chunkById(200, function ($users) use ($announcement) {
                foreach ($users as $user) {
                    UserNotification::updateOrCreate(
                        ['user_id' => $user->id, 'type' => 'announcement', 'source_id' => $announcement->id],
                        [
                            'title' => $announcement->judul,
                            'summary' => str($announcement->isi)->stripTags()->squish()->limit(150)->toString(),
                            'url' => route('pengumuman.public', [], false),
                        ],
                    );
                }
            });
    }

    public function notifyFeedbackReceived(FeedbackPenyaluran $feedback): void
    {
        User::query()
            ->whereIn('role', ['bpbd', 'admin'])
            ->select('id')
            ->chunkById(200, function ($users) use ($feedback) {
                foreach ($users as $user) {
                    UserNotification::updateOrCreate(
                        ['user_id' => $user->id, 'type' => 'feedback_received', 'source_id' => $feedback->id],
                        [
                            'title' => 'Feedback penyaluran baru',
                            'summary' => 'Desa mengirim penilaian kualitas air dan ketepatan waktu penyaluran.',
                            'url' => route('admin.feedback.show', $feedback, false),
                        ],
                    );
                }
            });
    }

    public function notifyFeedbackResponse(FeedbackPenyaluran $feedback): void
    {
        if (! $feedback->pemohon_id) {
            return;
        }

        UserNotification::updateOrCreate(
            ['user_id' => $feedback->pemohon_id, 'type' => 'feedback_response', 'source_id' => $feedback->id],
            [
                'title' => 'Feedback ditanggapi BPBD',
                'summary' => 'Admin BPBD telah memberi tanggapan pada feedback penyaluran Anda.',
                'url' => route('desa.feedback.index', [], false),
            ],
        );
    }
}
