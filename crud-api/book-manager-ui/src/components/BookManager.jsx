import React, { useState, useEffect } from 'react';
import axios from 'axios';
const API_URL = 'http://localhost:8000/api/books';
const BookManager = () => {
    // --- Existing and New State Variables ---
    const [books, setBooks] = useState([]);
    const [formData, setFormData] = useState({ title: '', author: '', published_year: '', genre: '' });
    const [editingBookId, setEditingBookId] = useState(null);
    const [searchTerm, setSearchTerm] = useState(''); // State for the search input
    const [searchResults, setSearchResults] = useState([]); // State for search results
    // --- Fetch local books (no changes here) ---
    useEffect(() => {
        axios.get(API_URL).then(response => setBooks(response.data));
    }, []);
    // --- NEW: Handle Search ---
    const handleSearch = async (e) => {
        e.preventDefault();
        if (!searchTerm) return;
        try {
            // Call our new backend search endpoint
            const response = await
                axios.get(`${API_URL}/search?query=${searchTerm}`);
            setSearchResults(response.data);
        } catch (error) {
            console.error("Error searching for books:", error);
        }
    };
    // --- NEW: Handle Selecting a Book from Search Results ---
    const handleSelectBook = (book) => {
        // Populate the main form with data from the selected book
        setFormData({
            title: book.title,
            author: book.author,
            published_year: book.published_year,
            genre: book.genre
        });
        // Clear the search results
        setSearchResults([]);
        setSearchTerm('');
    };
    // --- Existing form and CRUD functions (no changes here) ---
    const handleChange = (e) => setFormData({
        ...formData, [e.target.name]:
            e.target.value
    });
    const handleSubmit = (e) => { /* ... existing code ... */ };
    const handleDelete = (id) => { /* ... existing code ... */ };
    const handleEdit = (book) => { /* ... existing code ... */ };
    const resetForm = () => { /* ... existing code ... */ };
    return (
        <div>
            {/* --- NEW: Search Form --- */}
            <h2>Search for a Book</h2>
            <form onSubmit={handleSearch}>
                <input
                    type="text"
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                    placeholder="Search Google Books..."
                />
                <button type="submit">Search</button>
            </form>
            {/* --- NEW: Search Results List --- */}
            {searchResults.length > 0 && (
                <div>
                    <h3>Search Results</h3>
                    <ul>
                        {searchResults.map((book, index) => (
                            <li key={index}>
                                {book.title} by {book.author}
                                <button onClick={() =>
                                    handleSelectBook(book)}>Select</button>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
            {/* --- Existing Add/Edit Form (no changes here) --- */}
            <h2>{editingBookId ? 'Edit Book' : 'Add a New Book'}</h2>
            <form onSubmit={handleSubmit}>
                {/* ... existing form inputs ... */}
            </form>
            {/* --- Existing Book List (no changes here) --- */}
            <h2>Your Book Collection</h2>
            <ul>
                {/* ... existing book list rendering ... */}
            </ul>
        </div>
    );
};
export default BookManager;