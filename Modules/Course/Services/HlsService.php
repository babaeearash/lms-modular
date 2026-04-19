<?php

namespace Modules\Course\Services;

use Symfony\Component\Process\Process;

class HlsService
{
    public function convert(string $relativeInputPath, string $relativeOutputFolder): string
    {
        $input = storage_path('app/private/' . $relativeInputPath);
        $outputFolder = storage_path('app/private/' . $relativeOutputFolder);

        if (!is_dir($outputFolder)) {
            mkdir($outputFolder, 0755, true);
        }

        // کیفیت‌ها:
        $qualities = [
            '1080p' => 8000,
            '720p'  => 5000,
            '480p'  => 2500,
            '360p'  => 1000,
        ];

        foreach ($qualities as $folder => $bitrate) {

            $path = $outputFolder . '/' . $folder;

            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            $cmd = [
                'ffmpeg',
                '-i', $input,
                '-vf', "scale=-2:" . str_replace('p','',$folder),
                '-c:a', 'aac',
                '-ar', '48000',
                '-b:a', '128k',
                '-c:v', 'h264',
                '-b:v', $bitrate . 'k',
                '-hls_time', '6',
                '-hls_playlist_type', 'vod',
                $path . '/index.m3u8',
            ];

            $process = new Process($cmd);
            $process->setTimeout(0);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \RuntimeException($process->getErrorOutput());
            }
        }

        // ساخت master.m3u8
        $master = "#EXTM3U\n";

        foreach ($qualities as $folder => $bitrate) {
            $master .= "#EXT-X-STREAM-INF:BANDWIDTH=" . ($bitrate * 1000) . "\n";
            $master .= "$folder/index.m3u8\n";
        }

        file_put_contents($outputFolder . '/master.m3u8', $master);

        return $relativeOutputFolder . '/master.m3u8';
    }
}
