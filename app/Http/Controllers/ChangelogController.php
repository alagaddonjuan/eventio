<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ChangelogController extends Controller
{
    private const GITHUB_REPO = 'alagaddonjuan/eventio';

    /**
     * Display the Eventio changelog with live commits spooled from GitHub.
     */
    public function index(): View
    {
        $commits = Cache::remember('github_changelog_commits_v1', now()->addMinutes(30), function () {
            $githubCommits = $this->fetchFromGitHub();

            if (!empty($githubCommits)) {
                return $githubCommits;
            }

            return $this->fetchFromLocalGit();
        });

        return view('changelog', [
            'commits' => $commits,
            'repo' => self::GITHUB_REPO,
        ]);
    }

    /**
     * Fetch recent commits from the public GitHub REST API.
     */
    private function fetchFromGitHub(): array
    {
        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'Accept' => 'application/vnd.github+json',
                    'User-Agent' => 'Eventio-Changelog',
                ])
                ->get('https://api.github.com/repos/' . self::GITHUB_REPO . '/commits', [
                    'sha' => 'main',
                    'per_page' => 20,
                ]);

            if (!$response->successful() || !is_array($response->json())) {
                return [];
            }

            return collect($response->json())
                ->map(function (array $item) {
                    $message = trim((string) data_get($item, 'commit.message', ''));
                    $title = strtok($message, "\n") ?: 'Update';
                    $dateRaw = data_get($item, 'commit.author.date');

                    return [
                        'sha' => substr((string) ($item['sha'] ?? ''), 0, 7),
                        'title' => $title,
                        'date' => $dateRaw ? Carbon::parse($dateRaw)->format('M j, Y') : null,
                        'url' => $item['html_url'] ?? null,
                        'tag' => $this->detectTag($title),
                    ];
                })
                ->filter(fn (array $commit) => !empty($commit['sha']) && !empty($commit['title']))
                ->values()
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Fallback to local git log if GitHub API is unreachable.
     */
    private function fetchFromLocalGit(): array
    {
        try {
            $basePath = escapeshellarg(base_path());
            $output = @shell_exec("git -C {$basePath} log -n 20 --date=iso-strict --format=\"%H|%ad|%s\"");
            if (!$output) {
                return [];
            }

            return collect(explode("\n", trim($output)))
                ->map(function (string $line) {
                    $parts = explode('|', $line, 3);
                    if (count($parts) < 3) {
                        return null;
                    }

                    [$hash, $dateRaw, $title] = $parts;
                    $title = trim($title);

                    return [
                        'sha' => substr(trim($hash), 0, 7),
                        'title' => $title,
                        'date' => Carbon::parse(trim($dateRaw))->format('M j, Y'),
                        'url' => 'https://github.com/' . self::GITHUB_REPO . '/commit/' . trim($hash),
                        'tag' => $this->detectTag($title),
                    ];
                })
                ->filter()
                ->values()
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }

    private function detectTag(string $title): string
    {
        $lower = strtolower($title);

        if (str_starts_with($lower, 'fix') || str_contains($lower, 'fix ') || str_contains($lower, 'error') || str_contains($lower, 'escape')) {
            return 'Fix';
        }

        if (str_starts_with($lower, 'feat') || str_contains($lower, 'add ') || str_contains($lower, 'enable ')) {
            return 'Feature';
        }

        return 'Update';
    }
}
