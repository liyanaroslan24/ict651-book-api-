<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GoogleBooksController extends Controller
{
    public function search(Request $request)
    {
        // Validate the search query
        $request->validate([
            'query' => 'required|string'
        ]);

        $query = $request->input('query');

        // Get API key from config/app.php
        $apiKey = config('app.google_books_api_key');

        // Make request to Google Books API
        $response = Http::get('https://www.googleapis.com/books/v1/volumes', [
            'q' => $query,
            'key' => $apiKey
        ]);

        // Check for API errors
        if ($response->failed()) {
            return response()->json([
                'error' => 'Failed to fetch data from Google Books API.'
            ], 500);
        }

        $booksData = $response->json();
        $simplifiedBooks = [];

        // Process results
        if (isset($booksData['items'])) {
            foreach ($booksData['items'] as $item) {
                $volumeInfo = $item['volumeInfo'] ?? [];

                $simplifiedBooks[] = [
                    'title' => $volumeInfo['title'] ?? 'N/A',
                    'author' => $volumeInfo['authors'][0] ?? 'N/A',
                    'published_year' => isset($volumeInfo['publishedDate'])
                        ? substr($volumeInfo['publishedDate'], 0, 4)
                        : 'N/A',
                    'genre' => $volumeInfo['categories'][0] ?? 'General'
                ];
            }
        }

        return response()->json($simplifiedBooks);
    }
}