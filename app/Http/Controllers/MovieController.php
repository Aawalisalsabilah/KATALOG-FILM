<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class MovieController extends Controller
{
    private function fetchMovies(string $endpoint, array $params = []): array
    {
        $response = Http::timeout(30)
            ->withoutVerifying()
            ->get('https://api.themoviedb.org/3' . $endpoint, array_merge([
                'api_key'  => env('TMDB_API_KEY'),
                'language' => 'en-US', // Menggunakan bahasa Inggris untuk sinopsis lengkap
            ], $params));

        if ($response->successful()) {
            $results = $response->json()['results'] ?? [];

            // Filter film yang tidak memiliki sinopsis
            $filtered = array_filter($results, function($movie) {
                return !empty(trim($movie['overview'] ?? ''));
            });

            return array_values($filtered);
        }

        return [];
    }

    public function index()
    {
        $nowPlaying = $this->fetchMovies('/movie/now_playing');
        $trending = array_slice($this->fetchMovies('/trending/movie/week'), 0, 9);
        $action   = array_slice($this->fetchMovies('/discover/movie', [
            'with_genres' => '28',
            'sort_by'     => 'popularity.desc',
        ]), 0, 9);
        $topRated = array_slice($this->fetchMovies('/movie/top_rated'), 0, 9);

        $hero = $nowPlaying[0] ?? ($trending[0] ?? null);

        return view('welcome', compact(
            'hero',
            'trending',
            'action',
            'topRated'
        ));
    }
}
